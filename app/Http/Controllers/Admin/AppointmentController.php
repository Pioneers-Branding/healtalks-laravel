<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\BookingException;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Services\BookingMailer;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Doctors see their own appointments, admins see everyone's. */
class AppointmentController extends Controller
{
    public const VIEWS = ['upcoming' => 'Upcoming', 'nolink' => 'Needs a link', 'tomark' => 'To mark', 'past' => 'Past', 'cancelled' => 'Cancelled'];

    public function index(Request $request)
    {
        $user = $request->user();
        $view = array_key_exists($request->string('view')->toString(), self::VIEWS) ? $request->query('view') : 'upcoming';
        $search = $request->string('q')->trim()->toString();
        $who = $user->isAdmin() ? (Catalog::therapist($request->string('t')->toString())['slug'] ?? '') : '';

        $list = fn (string $view) => Appointment::visibleTo($user)->inView($view)
            ->when($who, fn ($q) => $q->where('therapist_slug', $who))
            ->when($search !== '', fn ($q) => $q->whereHas('order', fn ($o) => $o->search($search)));

        return view('admin.appointments', [
            'appointments' => $list($view)->with('order')->withExists('note')->orderBy('starts_at', in_array($view, ['past', 'cancelled'], true) ? 'desc' : 'asc')->orderBy('id')->paginate(50)->withQueryString(),
            'counts' => ['nolink' => $list('nolink')->count(), 'tomark' => $list('tomark')->count()],
            'views' => self::VIEWS, 'view' => $view, 'who' => $who, 'search' => $search,
        ]);
    }

    public function update(Request $request, Appointment $appointment, BookingMailer $mail)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $appointment->therapist_slug === $user->therapist_slug, 404);
        $action = $request->string('action')->toString();
        if ($action === 'link') {
            $request->validate(['link' => 'required|url:https|max:500'], ['link.*' => 'Please paste a full link that starts with https://']);
        }

        $a = DB::transaction(function () use ($request, $appointment, $action, $user) {
            $a = Appointment::whereKey($appointment->id)->lockForUpdate()->first();
            if (in_array($action, ['link', 'cancel'], true)) {
                if ($a->status !== 'confirmed') {
                    throw new BookingException('This appointment is not active any more.');
                }
                $a->update($action === 'link' ? ['meeting_link' => $request->input('link')] : ['status' => 'cancelled', 'cancelled_by' => $user->role]);
            } elseif (in_array($action, ['completed', 'no_show'], true)) {
                if (! in_array($a->status, Appointment::USES_SESSION, true) || $a->starts_at->isFuture()) {
                    throw new BookingException('You can mark this once the appointment has started.');
                }
                $a->update(['status' => $action]);
            } else {
                throw new BookingException('Please try again.');
            }

            return $a;
        });

        if ($action === 'link') {
            $mail->joiningLink($a->order, $a);
        } elseif ($action === 'cancel') {
            $mail->cancelledByStaff($a->order, $a);
        }

        return back(303)->with('status', [
            'link' => 'Joining link saved.', 'cancel' => 'Appointment cancelled. The client can choose a new time.',
            'completed' => 'Marked as completed.', 'no_show' => 'Marked as missed.',
        ][$action]);
    }
}
