<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\BookingService;
use Illuminate\Http\Request;

/** The client's own page: view, reschedule, cancel, schedule package sessions, ask for a refund. */
class BookingController extends Controller
{
    public function __construct(private BookingService $bookings) {}

    public function show(Order $order)
    {
        return view('booking.show', [
            'order' => $order,
            'appointments' => $order->appointments()->whereNotIn('status', ['held', 'released'])->orderBy('starts_at')->get(),
            'left' => $order->sessionsLeft(),
            'waiting' => $order->awaitingConsent() ? $order->appointments()->where('status', 'held')->first() : null,
        ]);
    }

    /** Where the browser goes right after booking or paying. */
    public function thankYou(Order $order)
    {
        if ($order->status !== 'paid') {
            return redirect()->route('booking.show', $order->token);
        }
        $waiting = $order->awaitingConsent();

        return view('booking.thank-you', [
            'order' => $order,
            'waiting' => $waiting,
            'appointment' => $order->appointments()->where('status', $waiting ? 'held' : 'confirmed')->orderBy('starts_at')->first(),
        ]);
    }

    public function schedule(Request $request, Order $order)
    {
        $data = $request->validate(['id' => 'nullable|integer', 'date' => 'required|date_format:Y-m-d', 'time' => 'required|date_format:H:i']);
        $this->bookings->schedule($order, (int) ($data['id'] ?? 0) ?: null, $data['date'], $data['time']);

        return $this->done($order, empty($data['id']) ? 'Your session is booked.' : 'Your appointment has been moved.');
    }

    public function cancel(Request $request, Order $order)
    {
        $this->bookings->cancelByClient($order, $request->integer('id'));

        return $this->done($order, 'Your appointment is cancelled. You can choose a new time below.');
    }

    public function refund(Order $order)
    {
        $this->bookings->requestRefund($order);

        return $this->done($order, 'We have received your refund request and will contact you about it.');
    }

    private function done(Order $order, string $message)
    {
        return redirect()->route('booking.show', $order->token, 303)->with('status', $message);
    }
}
