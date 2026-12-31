<?php

namespace App\Services;

use App\Exceptions\BookingException;
use App\Models\Appointment;
use App\Models\Order;
use App\Support\Catalog;
use App\Support\Intake;
use DateTimeInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Throwable;

class BookingService
{
    public function __construct(private SlotService $slots, private Razorpay $razorpay, private BookingMailer $mail) {}

    /** Hold the slot and open a Razorpay order. With online payments off, the booking is confirmed here instead. */
    public function start(array $b, string $ip): Order
    {
        $coupon = strtoupper($b['coupon'] ?? '');
        $quote = Catalog::quote($b['who'], $b['plan'] ?? '', $coupon);
        if ((int) $b['expected'] !== $quote['amount']) {
            throw new BookingException('The fee has changed since you opened this page. Please refresh and try again.');
        }
        if ($coupon !== '' && Order::where('status', '<>', 'pending')->where('kind', 'session')
            ->where(fn ($q) => $q->where('client_email', $b['email'])->orWhere('client_phone', $b['phone']))->exists()) {
            throw new BookingException($coupon.' is for a first session only. Please remove the code to continue.');
        }
        if ($quote['kind'] === 'discovery' && $quote['amount'] === 0 && Order::where('status', '<>', 'pending')->where('kind', 'discovery')
            ->where(fn ($q) => $q->where('client_email', $b['email'])->orWhere('client_phone', $b['phone']))->exists()) {
            throw new BookingException('The free Discovery Call is for new clients, once each, and one is already booked with these details. To change it, use the link to your booking page, or message us on WhatsApp.');
        }
        $ipHash = hash_hmac('sha256', $ip, config('app.key'));
        $payOnline = config('healtalks.online_payments') && $quote['amount'] > 0;
        $minor = $quote['kind'] !== 'discovery' && Intake::isMinor($b['dob']); // the free call needs no guardian form
        $intake = array_filter(Arr::only($b, $minor ? Intake::FIELDS : array_diff(Intake::FIELDS, Intake::GUARDIAN_FIELDS)));

        $order = DB::transaction(function () use ($b, $quote, $coupon, $ipHash, $payOnline, $minor, $intake) {
            // trying again: let go of the slot held by this browser's previous attempt
            if (! empty($b['replace'])) {
                Appointment::where('status', 'held')->whereIn('order_id', Order::where('token', $b['replace'])->where('status', 'pending')->pluck('id'))->update(['status' => 'released']);
            }
            $holds = Appointment::where('status', 'held')->where('hold_expires_at', '>', now())->whereHas('order', fn ($q) => $q->where('ip_hash', $ipHash))->count();
            if ($holds >= config('healtalks.max_holds_per_ip')) {
                throw new BookingException('There are several unfinished bookings from your connection. Please wait 15 minutes and try again.', 429);
            }
            // nothing is paid, so limit how many slots one connection can fill
            if (! $payOnline && Order::where('ip_hash', $ipHash)->where('status', 'paid')->whereNull('paid_at')->where('created_at', '>', now()->subHour())->count() >= config('healtalks.max_holds_per_ip')) {
                throw new BookingException('There are several new bookings from your connection. Please try again in an hour, or message us on WhatsApp.', 429);
            }

            $slug = $this->slots->claim($quote['kind'] === 'discovery' ? Catalog::discoverySlugs() : [$b['who']], $b['date'], $b['time']);
            $order = Order::create($quote + [
                'token' => bin2hex(random_bytes(20)), 'therapist_slug' => $slug, 'format' => $b['format'], 'coupon' => $coupon,
                'client_name' => $b['name'], 'client_email' => $b['email'], 'client_phone' => $b['phone'], 'consent_at' => now(), 'ip_hash' => $ipHash,
                'intake' => $intake, 'guardian_token' => $minor ? bin2hex(random_bytes(20)) : null,
            ] + ($payOnline ? [] : [
                // 'paid' makes the booking active; the empty paid_at keeps it out of the money received
                'status' => 'paid', 'valid_until' => $quote['valid_days'] ? today()->addDays($quote['valid_days']) : null,
            ]));
            $order->appointments()->create([
                'therapist_slug' => $slug, 'starts_at' => $b['date'].' '.$b['time'].':00',
                'status' => $payOnline || $minor ? 'held' : 'confirmed',
                'hold_expires_at' => $payOnline ? now()->addMinutes(config('healtalks.hold_minutes')) : ($minor ? $this->consentDeadline(new \DateTime($b['date'].' '.$b['time'])) : null),
            ]);

            return $order;
        });

        if (! $payOnline) {
            $this->announce($order);

            return $order;
        }

        try {
            $order->update(['razorpay_order_id' => $this->razorpay->isDemo() ? 'demo_'.$order->token : $this->razorpay->createOrder($order->amount, 'HT-'.$order->id)]);
        } catch (Throwable $e) {
            $order->appointments()->update(['status' => 'released']);
            report($e);
            throw new BookingException('Online payment is not available right now. Please message us on WhatsApp to book.', 503);
        }

        return $order;
    }

    /** Mark an order paid and confirm its slot. Safe to call twice (browser and webhook both do). */
    public function confirm(string $razorpayOrderId, string $paymentId): ?Order
    {
        [$order, $fresh] = DB::transaction(function () use ($razorpayOrderId, $paymentId) {
            $order = Order::where('razorpay_order_id', $razorpayOrderId)->lockForUpdate()->first();
            if (! $order || $order->status !== 'pending') {
                return [$order, false];
            }
            $order->update(['status' => 'paid', 'razorpay_payment_id' => $paymentId, 'paid_at' => now(), 'valid_until' => $order->valid_days ? today()->addDays($order->valid_days) : null]);

            $this->settle($order);

            return [$order, true];
        });

        if ($fresh) {
            $this->announce($order);
        }

        return $order;
    }

    /** The parent or guardian of a client aged 14-17 has signed: confirm the first session. */
    public function guardianConsent(Order $order, string $name, string $ip): void
    {
        [$order, $fresh] = DB::transaction(function () use ($order, $name, $ip) {
            $order = $this->lockPaid($order);
            if (! $order->awaitingConsent()) {
                return [$order, false];
            }
            $order->update(['guardian_consent_at' => now(), 'intake' => $order->intake + ['consent' => ['name' => $name, 'ip_hash' => hash_hmac('sha256', $ip, config('app.key'))]]]);
            $this->settle($order);

            return [$order, true];
        });
        if ($fresh) {
            $this->announce($order);
        }
    }

    /** Confirm the first slot, or keep holding it while a guardian's signature is missing. */
    private function settle(Order $order): void
    {
        $a = $order->appointments()->whereIn('status', ['held', 'released'])->first();
        if (! $a) {
            return;
        }
        // the hold may have run out meanwhile: keep the slot only if nobody else has it
        $held = $a->status === 'held' && $a->hold_expires_at->isFuture();
        try {
            $this->slots->claim([$a->therapist_slug], $a->starts_at->toDateString(), $a->starts_at->format('H:i'), $a->id);
            $held = true;
        } catch (BookingException) {
        }
        $wait = $held && $order->awaitingConsent();
        $a->update(['status' => $wait ? 'held' : ($held ? 'confirmed' : 'released'), 'hold_expires_at' => $wait ? $this->consentDeadline($a->starts_at) : null]);
    }

    private function consentDeadline(DateTimeInterface $start): DateTimeInterface
    {
        return min(now()->addHours(config('healtalks.consent_hours')), now()->setTimestamp($start->getTimestamp()));
    }

    private function announce(Order $order): void
    {
        $order->awaitingConsent() ? $this->mail->consentNeeded($order) : $this->mail->paid($order);
    }

    /** Client moves an appointment ($appointmentId) or schedules another session (null). */
    public function schedule(Order $order, ?int $appointmentId, string $date, string $time): Appointment
    {
        [$a, $was] = DB::transaction(function () use ($order, $appointmentId, $date, $time) {
            $order = $this->lockPaid($order);
            if ($order->awaitingConsent()) {
                throw new BookingException('Sessions can be scheduled once the parent or guardian has signed the consent form.');
            }
            $a = $appointmentId ? $this->changeable($order, $appointmentId) : null;
            if (! $a && $order->sessionsLeft() < 1) {
                throw new BookingException('There are no sessions left to schedule on this booking.');
            }
            if ($order->valid_until && $date > $order->valid_until->toDateString()) {
                throw new BookingException('Please choose a date before your package ends.');
            }
            $new = ['therapist_slug' => $this->slots->claim($order->slugs(), $date, $time, $a->id ?? 0), 'starts_at' => "$date $time:00", 'meeting_link' => ''];
            if (! $a) {
                return [$order->appointments()->create($new + ['status' => 'confirmed']), null];
            }
            $was = $a->when();
            $a->update($new);

            return [$a, $was];
        });
        $this->mail->scheduled($order, $a, $was);

        return $a;
    }

    public function cancelByClient(Order $order, int $appointmentId): void
    {
        $a = DB::transaction(function () use ($order, $appointmentId) {
            $a = $this->changeable($this->lockPaid($order), $appointmentId);
            $a->update(['status' => 'cancelled', 'cancelled_by' => 'client']);

            return $a;
        });
        $this->mail->cancelledByClient($order, $a);
    }

    public function requestRefund(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $order = $this->lockPaid($order);
            if (! $order->paid_at) {
                throw new BookingException('No payment was made on the website for this booking. Please contact us about it.');
            }
            if ($order->sessionsLeft() < 1) {
                throw new BookingException('There are no unused sessions to refund.');
            }
            $order->update(['refund_requested_at' => now()]);
        });
        $this->mail->refundRequested($order);
    }

    private function lockPaid(Order $order): Order
    {
        $order = Order::whereKey($order->id)->lockForUpdate()->first();
        if ($order->status !== 'paid') {
            throw new BookingException('This booking can no longer be changed.');
        }

        return $order;
    }

    private function changeable(Order $order, int $id): Appointment
    {
        $a = $order->appointments()->whereKey($id)->where('status', 'confirmed')->lockForUpdate()->first();
        if (! $a) {
            throw new BookingException('That appointment can no longer be changed.');
        }
        if (! $a->canChange()) {
            throw new BookingException('This appointment is less than 24 hours away, so it can\'t be changed online. Please message us on WhatsApp.');
        }

        return $a;
    }
}
