<?php

namespace App\Http\Controllers;

use App\Exceptions\BookingException;
use App\Models\Order;
use App\Services\BookingService;
use App\Services\Razorpay;
use App\Services\SlotService;
use App\Support\Catalog;
use App\Support\Intake;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class BookingApiController extends Controller
{
    public function __construct(private BookingService $bookings, private SlotService $slots, private Razorpay $razorpay) {}

    /** ?t=<therapist slug | discovery>  or  ?ref=<booking token>&move=<appointment id> */
    public function slots(Request $request)
    {
        if ($ref = $request->string('ref')->toString()) {
            $order = Order::where('token', $ref)->where('status', 'paid')->first() ?? throw new BookingException('Booking not found', 404);
            $move = (int) $order->appointments()->whereKey($request->integer('move'))->value('id');
            $days = $this->slots->openForAny($order->slugs(), $move);
            if ($order->valid_until) {
                $days = array_filter($days, fn ($d) => $d <= $order->valid_until->toDateString(), ARRAY_FILTER_USE_KEY);
            }
        } else {
            $who = $request->string('t')->toString();
            if ($who !== 'discovery' && ! Catalog::therapist($who)) {
                throw new BookingException('Therapist not found', 404);
            }
            $days = $this->slots->openForAny($who === 'discovery' ? Catalog::discoverySlugs() : [$who]);
        }

        return response()->json(['days' => (object) $days])->header('Cache-Control', 'no-store');
    }

    public function book(Request $request)
    {
        foreach (['phone', 'ec_phone', 'g_phone', 'ec2_phone'] as $f) {
            $request->merge([$f => Intake::phone($request->string($f)->toString())]);
        }
        foreach (['name', 'city', 'ec_name', 'g_name', 'ec2_name'] as $f) {
            $request->merge([$f => Intake::text($request->string($f)->toString())]);
        }
        foreach (['email', 'g_email'] as $f) {
            $request->merge([$f => $request->string($f)->trim()->lower()->toString()]);
        }
        $dob = $request->string('dob')->toString();
        $brief = $request->input('who') === 'discovery';

        $check = Validator::make($request->all(), [
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:190',
            'phone' => 'required|digits_between:8,15',
            'consent' => $brief ? 'nullable' : 'accepted',
            'consent_data' => $brief ? 'nullable' : 'accepted',
            'format' => 'required|in:Video,Audio-only',
            'who' => 'required|string',
            'plan' => 'nullable|string',
            'date' => 'required|date_format:Y-m-d',
            'time' => 'required|date_format:H:i',
            'coupon' => 'nullable|string|max:30',
            'expected' => 'required|integer',
            'replace' => 'nullable|string|size:40',
        ] + Intake::rules($dob, $brief), [
            'name.*' => 'Please enter your full name.',
            'email.*' => 'Please enter a valid email address.',
            'phone.*' => 'Please enter a valid phone number.',
            'consent.*' => 'Please tick both consent statements to continue.',
            'consent_data.*' => 'Please tick both consent statements to continue.',
            'format.*' => 'Please choose video or audio.',
            'who.*' => 'Please choose a therapist and a session again.',
            'date.*' => 'Please pick a day and time.',
            'time.*' => 'Please pick a day and time.',
        ] + Intake::messages());
        if ($check->fails()) {
            throw new BookingException($check->errors()->first());
        }

        $order = $this->bookings->start($check->validated(), (string) $request->ip());

        if ($order->status === 'paid') { // online payments are off, or the call is free: nothing to pay here
            return ['token' => $order->token, 'url' => 'booking/'.$order->token.'/thank-you'];
        }

        return [
            'token' => $order->token, 'order' => $order->razorpay_order_id, 'amount' => $order->amount * 100,
            'key' => config('healtalks.razorpay.key'), 'demo' => $this->razorpay->isDemo(), 'holdSeconds' => config('healtalks.hold_minutes') * 60,
        ];
    }

    /** The browser reports a finished payment. Trusted only if Razorpay's signature matches. */
    public function verify(Request $request)
    {
        $orderId = $request->string('razorpay_order_id')->toString();
        $paymentId = $request->string('razorpay_payment_id')->toString();

        if (str_starts_with($orderId, 'demo_') && $this->razorpay->isDemo()) {
            $paymentId = 'demo';
        } elseif (! $this->razorpay->validPayment($orderId, $paymentId, $request->string('razorpay_signature')->toString())) {
            throw new BookingException('Payment could not be verified.', 400);
        } else {
            try {
                $this->razorpay->captureIfNeeded($paymentId);
            } catch (Throwable $e) { // the signature is valid, so confirm anyway and leave a trace
                report($e);
            }
        }

        $order = $this->bookings->confirm($orderId, $paymentId) ?? throw new BookingException('Booking not found', 404);

        return ['url' => 'booking/'.$order->token.'/thank-you'];
    }

    /** Confirms bookings even if the client closes the tab right after paying. */
    public function webhook(Request $request)
    {
        if (! $this->razorpay->validWebhook($request->getContent(), (string) $request->header('X-Razorpay-Signature'))) {
            throw new BookingException('Bad signature', 400);
        }
        $payment = $request->input('payload.payment.entity');
        if (in_array($request->input('event'), ['payment.captured', 'order.paid'], true) && ! empty($payment['order_id'])) {
            $this->bookings->confirm($payment['order_id'], $payment['id']);
        }

        return ['ok' => true];
    }
}
