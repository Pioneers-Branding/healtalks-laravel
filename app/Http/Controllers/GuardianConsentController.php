<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\BookingService;
use App\Support\Intake;
use Illuminate\Http\Request;

/** The consent form for the parent or guardian of a client aged 14-17, opened with the private link from their email. */
class GuardianConsentController extends Controller
{
    public function show(Order $order)
    {
        return view('booking.consent', ['order' => $order, 'appointment' => $order->appointments()->orderBy('id')->first()]);
    }

    public function store(Request $request, Order $order, BookingService $bookings)
    {
        $request->merge(['signature' => Intake::text($request->string('signature')->toString())]);
        $data = $request->validate(['signature' => 'required|string|min:2|max:100', 'authority' => 'accepted', 'agree' => 'accepted'], [
            'signature.*' => 'Please type your full name to sign.',
            'authority.*' => 'Please confirm that you are the parent or legal guardian.',
            'agree.*' => 'Please tick the consent statement to continue.',
        ]);
        $bookings->guardianConsent($order, $data['signature'], (string) $request->ip());

        return redirect()->route('consent.show', $order->guardian_token, 303)->with('status', 'Thank you. Your consent has been recorded.');
    }
}
