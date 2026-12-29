<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Order;
use App\Models\User;
use App\Support\Catalog;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Every email the booking system sends. A mail problem is logged and never undoes a booking. */
class BookingMailer
{
    /** Client aged 14-17: the guardian gets the form, and nothing is confirmed yet. */
    public function consentNeeded(Order $o): void
    {
        $when = $o->appointments()->where('status', 'held')->first()?->when();
        $about = "\n\nWith: ".Catalog::name($o->therapist_slug)."\nBooked: $o->plan_name ($o->format)".($when ? "\nWhen: $when" : '');

        $this->send($o->intake['g_email'], 'HealTalks: your consent is needed for '.$o->client_name, "Hi {$o->intake['g_name']},\n\n$o->client_name has asked to book online therapy with HealTalks and named you as their parent or legal guardian."
            .$about."\n\nThe session will be confirmed only after you read and sign the consent form:\n".$o->consentUrl()
            ."\n\nPlease sign within ".config('healtalks.consent_hours')." hours, before the session time. After that the slot may be given to someone else.\nKeep this link private. If you were not expecting this, please don't sign and write to ".config('healtalks.public.email').".\n\nHealTalks");
        $this->client($o, 'HealTalks: waiting for your guardian\'s consent', "We have your booking request. It will be confirmed once your parent or guardian signs the consent form we sent to their email.".$about);
        $this->staff($o->therapist_slug, 'Waiting for guardian consent: '.($when ?? 'time to be chosen'), $this->about($o, $o->therapist_slug)."\nThe client is under 18. The session is not confirmed until the guardian signs.");
    }

    public function paid(Order $o): void
    {
        $a = $o->appointments()->where('status', 'confirmed')->first();
        $slug = $a->therapist_slug ?? $o->therapist_slug;
        $when = $a?->when();

        $this->client($o, $when ? 'Your HealTalks appointment is confirmed' : 'HealTalks: please choose a new time',
            ($when
                ? "Your appointment is confirmed.\n\nWith: ".Catalog::name($slug)."\nWhen: $when\nFormat: $o->format"
                : (! $o->paid_at ? 'Your booking is active, but the time you chose is no longer free. Please use the link below to choose a new time.' : 'We received your payment, but the time you chose was taken before the booking was completed. Your session is safe: please use the link below to choose a new time.'))
            ."\nBooked: $o->plan_name\n".($o->feeDue() ? 'Fee: '.Catalog::inr($o->amount).' (not paid yet: our team will contact you about payment)' : ($o->amount ? 'Paid: '.Catalog::inr($o->amount) : 'Fee: free'))
            .($o->valid_until ? "\nUse all $o->sessions sessions by: ".$o->valid_until->format('j M Y') : '')
            ."\n\nThe link to join will appear on your booking page. You can reschedule or cancel free of charge up to 24 hours before.");
        $this->staff($slug, 'New booking: '.($when ?? 'time to be chosen'), $this->about($o, $slug)."\nBooked: $o->plan_name ($o->format)\nWhen: ".($when ?? 'client will choose a new time')
            .($o->feeDue() ? "\nPayment: not collected on the website" : ''));
    }

    public function scheduled(Order $o, Appointment $a, ?string $was): void
    {
        $this->client($o, 'Your HealTalks appointment is confirmed', ($was ? "Your appointment has moved from $was." : 'Your next session is booked.')
            ."\n\nWith: ".$a->therapistName()."\nWhen: ".$a->when());
        $this->staff($a->therapist_slug, ($was ? 'Rescheduled: ' : 'New appointment: ').$a->when(), $this->about($o, $a->therapist_slug).($was ? "\nPrevious time: $was" : ''));
    }

    public function cancelledByClient(Order $o, Appointment $a): void
    {
        $this->client($o, 'Your HealTalks appointment is cancelled', 'Your appointment on '.$a->when()." is cancelled.\nYour session is still available: you can choose a new time".(! $o->paid_at ? '' : ' or ask for a refund').' from your booking page.');
        $this->staff($a->therapist_slug, 'Cancelled by client: '.$a->when(), $this->about($o, $a->therapist_slug));
    }

    public function cancelledByStaff(Order $o, Appointment $a): void
    {
        $this->client($o, 'Your HealTalks appointment needs a new time', 'We are sorry: your appointment on '.$a->when()." had to be cancelled by our team.\nYour session is still available. Please choose a new time".(! $o->paid_at ? '' : ', or ask for a refund,').' from your booking page.');
    }

    public function joiningLink(Order $o, Appointment $a): void
    {
        $this->client($o, 'Your HealTalks joining link', 'With: '.$a->therapistName()."\nWhen: ".$a->when()."\nJoin here: ".$a->meeting_link);
    }

    public function refundRequested(Order $o): void
    {
        $this->staff($o->therapist_slug, 'Refund requested', $this->about($o, $o->therapist_slug)."\nBooked: $o->plan_name, paid ".Catalog::inr($o->amount));
    }

    private function about(Order $o, string $slug): string
    {
        return "Client: $o->client_name\nPhone: $o->client_phone\nTherapist: ".Catalog::name($slug);
    }

    private function client(Order $o, string $subject, string $text): void
    {
        $this->send($o->client_email, $subject, "Hi $o->client_name,\n\n$text\n\nView or change your booking: ".$o->manageUrl()
            ."\nKeep this link private: anyone who has it can manage your booking.\n\nHealTalks is not an emergency service. In a crisis, call Tele-MANAS on 14416 (24x7).\n\nHealTalks");
    }

    private function staff(string $slug, string $subject, string $text): void
    {
        $to = User::where('role', 'doctor')->where('therapist_slug', $slug)->pluck('email')->push(config('healtalks.admin_email'))->filter()->unique();
        foreach ($to as $email) {
            $this->send($email, $subject, $text."\n\nOpen the dashboard: ".rtrim(config('app.url'), '/').'/admin');
        }
    }

    private function send(string $to, string $subject, string $text): void
    {
        try {
            Mail::raw($text, fn ($m) => $m->to($to)->subject($subject));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
