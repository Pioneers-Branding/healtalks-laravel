<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Availability;
use App\Models\Order;
use App\Services\SlotService;
use App\Support\Catalog;
use Illuminate\Http\Request;

/** The first page after signing in: today, what needs doing, and the week ahead. */
class OverviewController extends Controller
{
    public function __invoke(Request $request, SlotService $slots)
    {
        $user = $request->user();
        $mine = fn () => Appointment::visibleTo($user);
        $toSchedule = fn () => Order::visibleTo($user)->toSchedule();

        $week = $mine()->with('order')->whereIn('status', Appointment::USES_SESSION)
            ->where('starts_at', '>=', today())->where('starts_at', '<', today()->addDays(7))->orderBy('starts_at')->get()
            ->groupBy(fn ($a) => $a->starts_at->toDateString());

        return view('admin.overview', [
            'days' => collect(range(0, 6))->map(fn ($i) => today()->addDays($i)),
            'week' => $week,
            'today' => $week[today()->toDateString()] ?? collect(),
            'next' => $mine()->with('order')->inView('upcoming')->orderBy('starts_at')->first(),
            'completed' => $mine()->where('status', 'completed')->where('starts_at', '>=', now()->startOfMonth())->count(),
            'unscheduled' => $toSchedule()->count(),
            'todo' => [
                'consent' => Order::visibleTo($user)->needsConsent()->orderBy('id')->limit(5)->get(),
                'nolink' => $mine()->inView('nolink')->where('starts_at', '<', today()->addDays(3))->count(),
                'tomark' => $mine()->inView('tomark')->count(),
                'refunds' => $user->isAdmin() ? Order::where('status', 'paid')->whereNotNull('refund_requested_at')->count() : 0,
                'expiring' => $toSchedule()->whereNotNull('valid_until')->where('valid_until', '<=', today()->addDays(14)->toDateString())->withUsed()->orderBy('valid_until')->limit(5)->get(),
                'nohours' => array_values(array_diff($user->isAdmin() ? Catalog::slugs() : [$user->therapist_slug], Availability::distinct()->pluck('therapist_slug')->all())),
            ],
        ] + ($user->isAdmin() ? $this->business($slots, $week) : []));
    }

    /** Admin only: money received and how full each calendar is. */
    private function business(SlotService $slots, $week): array
    {
        $paid = fn ($from, $to) => (int) Order::where('status', '<>', 'pending')->where('paid_at', '>=', $from)->where('paid_at', '<', $to)->sum('amount');
        $month = now()->startOfMonth();
        $monday = now()->startOfWeek();
        $booked = $week->flatten()->countBy('therapist_slug');

        return [
            'received' => $paid($month, $month->copy()->addMonth()),
            'receivedBefore' => $paid($month->copy()->subMonth(), $month),
            'weeks' => collect(range(7, 0))->map(function ($i) use ($monday, $paid) {
                $from = $monday->copy()->subWeeks($i);

                return ['from' => $from, 'to' => $from->copy()->addDays(6), 'amount' => $paid($from, $from->copy()->addWeek())];
            }),
            'team' => collect(Catalog::get('therapists'))->map(fn ($t) => $t + [
                'booked' => $booked[$t['slug']] ?? 0,
                'open' => array_sum(array_map('count', $slots->open($t['slug']))),
            ]),
        ];
    }
}
