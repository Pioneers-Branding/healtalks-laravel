<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\BookingException;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Availability;
use App\Models\TimeOff;
use App\Services\SlotService;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/** Weekly hours and leave. These decide which slots clients can book. */
class HoursController extends Controller
{
    public const DAYS = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 0 => 'Sunday'];

    public function index(Request $request, ?string $slug = null)
    {
        $slug ??= $request->user()->therapist_slug ?? Catalog::slugs()[0];
        $this->authorizeFor($request, $slug);
        $hours = [];
        foreach (Availability::where('therapist_slug', $slug)->orderBy('start_time')->get() as $r) {
            $hours[$r->weekday][] = [substr($r->start_time, 0, 5), substr($r->end_time, 0, 5)];
        }

        return view('admin.hours', [
            'slug' => $slug, 'hours' => $hours, 'days' => self::DAYS,
            'leave' => TimeOff::where('therapist_slug', $slug)->where('ends_at', '>', now())->orderBy('starts_at')->get(),
        ]);
    }

    public function update(Request $request, SlotService $slots, string $slug)
    {
        $this->authorizeFor($request, $slug);
        $min = Catalog::get('sessionMinutes');
        $rows = [];
        foreach (self::DAYS as $d => $name) {
            $previousEnd = null;
            for ($k = 0; $k < 2; $k++) {
                $s = (string) $request->input("s.$d.$k");
                $e = (string) $request->input("e.$d.$k");
                if ($s === '' && $e === '') {
                    continue;
                }
                $time = '/^([01]\d|2[0-3]):[0-5]\d$/';
                if (! preg_match($time, $s) || ! preg_match($time, $e)) {
                    throw new BookingException("$name: please fill in both a start and an end time.");
                }
                if (strtotime("2000-01-01 $e") - strtotime("2000-01-01 $s") < $min * 60) {
                    throw new BookingException("$name: the end must be at least $min minutes after the start.");
                }
                if ($previousEnd !== null && $s < $previousEnd) {
                    throw new BookingException("$name: the second period must start after the first one ends.");
                }
                $previousEnd = $e;
                $rows[] = ['therapist_slug' => $slug, 'weekday' => $d, 'start_time' => $s, 'end_time' => $e];
            }
        }
        DB::transaction(function () use ($slots, $slug, $rows) {
            $slots->lock([$slug]);
            Availability::where('therapist_slug', $slug)->delete();
            Availability::insert($rows);
        });

        return redirect()->route('admin.hours', $slug, 303)->with('status', 'Weekly hours saved. Appointments already booked stay as they are.');
    }

    public function storeLeave(Request $request, SlotService $slots, string $slug)
    {
        $this->authorizeFor($request, $slug);
        $data = $request->validate(['from' => 'required|date', 'to' => 'required|date|after:from', 'note' => 'nullable|string|max:190'], ['to.after' => 'Leave must end after it starts.']);
        $from = Carbon::parse($data['from']);
        $to = Carbon::parse($data['to']);
        $clash = DB::transaction(function () use ($slots, $slug, $from, $to, $data) {
            $slots->lock([$slug]);
            TimeOff::create(['therapist_slug' => $slug, 'starts_at' => $from, 'ends_at' => $to, 'note' => $data['note'] ?? '']);

            return Appointment::where('therapist_slug', $slug)->where('status', 'confirmed')
                ->where('starts_at', '>', $from->copy()->subMinutes(Catalog::get('sessionMinutes')))->where('starts_at', '<', $to)->count();
        });

        return redirect()->route('admin.hours', $slug, 303)->with('status', 'Leave added.'
            .($clash ? " $clash appointment(s) are already booked in this time. Please cancel them under Appointments so the clients can choose a new time." : ''));
    }

    public function destroyLeave(Request $request, string $slug, TimeOff $timeOff)
    {
        $this->authorizeFor($request, $slug);
        abort_unless($timeOff->therapist_slug === $slug, 404);
        $timeOff->delete();

        return redirect()->route('admin.hours', $slug, 303)->with('status', 'Leave removed.');
    }

    private function authorizeFor(Request $request, string $slug): void
    {
        abort_unless(Catalog::therapist($slug) && ($request->user()->isAdmin() || $request->user()->therapist_slug === $slug), 404);
    }
}
