<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

/** Clients are the people on paid bookings, matched by email. Doctors see only their own. */
class ClientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->toString();
        $clients = Order::visibleTo($request->user())->where('status', '<>', 'pending')->search($search)
            ->selectRaw('client_email, MAX(id) as latest_id')->groupBy('client_email')->orderByDesc('latest_id')->paginate(30)->withQueryString();

        $orders = $this->bookings($request)->whereIn('client_email', $clients->pluck('client_email'))->get()->groupBy(fn ($o) => strtolower($o->client_email));
        $clients->through(fn ($c) => $this->summary($orders[strtolower($c->client_email)]));

        return view('admin.clients', compact('clients', 'search'));
    }

    /** Addressed by one of the client's bookings, so no email ends up in the address bar. */
    public function show(Request $request, int $order)
    {
        return view('admin.client', $this->client($request, $order));
    }

    /** The Notes tab. Admins get the dates only; the text is never loaded for them. */
    public function notes(Request $request, int $order)
    {
        $data = $this->client($request, $order);
        $open = ! $request->user()->isAdmin();
        $data['appointments']->load(['note' => fn ($q) => $open ? $q : $q->select('id', 'appointment_id', 'updated_at')]);
        // session numbers count sessions with the same therapist, as on the notes form
        $numbers = $data['appointments']->whereIn('status', ['confirmed', 'completed'])->sortBy('starts_at')->groupBy('therapist_slug')
            ->flatMap(fn ($list) => $list->values()->map(fn ($a, $i) => [$a->id, $i + 1]))->pluck(1, 0);
        $without = $data['appointments']->filter(fn ($a) => ! $a->note && $a->status !== 'cancelled');

        return view('admin.client-notes', $data + [
            'open' => $open, 'numbers' => $numbers,
            'written' => $data['appointments']->filter(fn ($a) => $a->note)->values(),
            'missing' => $without->filter(fn ($a) => $a->starts_at->isPast()),
            'coming' => $without->filter(fn ($a) => $a->starts_at->isFuture())->last(),
        ]);
    }

    private function client(Request $request, int $id): array
    {
        $email = $this->bookings($request)->findOrFail($id)->client_email;
        $orders = $this->bookings($request)->where('client_email', $email)->get();

        return $this->summary($orders) + [
            'orders' => $orders,
            // a plain Eloquent collection, so relations can be loaded for all sessions at once
            'appointments' => (new Collection($orders->flatMap(fn ($o) => $o->appointments->each->setRelation('order', $o))->all()))->sortByDesc('starts_at'),
        ];
    }

    private function bookings(Request $request)
    {
        $user = $request->user();

        return Order::visibleTo($user)->where('status', '<>', 'pending')->withUsed()->orderByDesc('id')
            ->with(['appointments' => fn ($a) => $a->visibleTo($user)->whereIn('status', [...Appointment::USES_SESSION, 'cancelled'])]);
    }

    private function summary($orders): array
    {
        $all = $orders->flatMap->appointments;

        return [
            'client' => $orders->first(), // newest booking has the latest name and phone
            'done' => $all->where('status', 'completed')->count(),
            'missed' => $all->where('status', 'no_show')->count(),
            'next' => $all->filter(fn ($a) => $a->status === 'confirmed' && $a->starts_at->isFuture())->sortBy('starts_at')->first(),
            'last' => $all->filter(fn ($a) => $a->status !== 'cancelled' && $a->starts_at->isPast())->sortByDesc('starts_at')->first(),
            'left' => $orders->sum(fn ($o) => $o->sessionsLeft()),
            'slugs' => $all->pluck('therapist_slug')->merge($orders->pluck('therapist_slug'))->unique()->values(),
        ];
    }
}
