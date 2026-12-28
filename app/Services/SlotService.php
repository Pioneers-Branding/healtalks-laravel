<?php

namespace App\Services;

use App\Exceptions\BookingException;
use App\Models\Appointment;
use App\Models\Availability;
use App\Models\TimeOff;
use App\Support\Catalog;
use Illuminate\Support\Facades\DB;

class SlotService
{
    /** Open slots of one therapist: ['2027-01-04' => ['10:00', ...], ...]. $ignore: the appointment being moved. */
    public function open(string $slug, int $ignore = 0): array
    {
        $block = Catalog::get('slotMinutes') * 60;
        $length = Catalog::get('sessionMinutes') * 60;
        $first = today()->addDay();
        $last = today()->addDays(Catalog::get('slotDays'));
        $range = [$first->copy()->subDay(), $last->copy()->addDays(2)];

        $hours = Availability::where('therapist_slug', $slug)->orderBy('start_time')->get()->groupBy('weekday');
        $busy = Appointment::where('therapist_slug', $slug)->whereBetween('starts_at', $range)->where('id', '<>', $ignore)
            ->where(fn ($q) => $q->whereIn('status', Appointment::USES_SESSION)
                ->orWhere(fn ($q) => $q->where('status', 'held')->where('hold_expires_at', '>', now())))
            ->get()->map(fn ($a) => $a->starts_at->timestamp);
        $off = TimeOff::where('therapist_slug', $slug)->where('ends_at', '>', $range[0])->where('starts_at', '<', $range[1])->get();

        $out = [];
        for ($day = $first; $day->lte($last); $day = $day->copy()->addDay()) {
            $times = [];
            foreach ($hours[$day->dayOfWeek] ?? [] as $w) {
                $end = $day->copy()->setTimeFromTimeString($w->end_time)->timestamp;
                for ($t = $day->copy()->setTimeFromTimeString($w->start_time)->timestamp; $t + $length <= $end; $t += $block) {
                    $taken = $busy->contains(fn ($b) => abs($b - $t) < $block)
                        || $off->contains(fn ($o) => $t < $o->ends_at->timestamp && $t + $length > $o->starts_at->timestamp);
                    if (! $taken) {
                        $times[] = date('H:i', $t);
                    }
                }
            }
            if ($times) {
                sort($times);
                $out[$day->toDateString()] = array_values(array_unique($times));
            }
        }

        return $out;
    }

    /** Open slots across several therapists (Discovery Calls). */
    public function openForAny(array $slugs, int $ignore = 0): array
    {
        $all = [];
        foreach ($slugs as $slug) {
            foreach ($this->open($slug, $ignore) as $day => $times) {
                $all[$day] = array_values(array_unique([...$all[$day] ?? [], ...$times]));
                sort($all[$day]);
            }
        }
        ksort($all);

        return $all;
    }

    /** Lock therapists' calendars until the current transaction ends. */
    public function lock(array $slugs): void
    {
        sort($slugs); // always in the same order, so two bookings can't deadlock
        $rows = fn () => DB::table('therapists')->whereIn('slug', $slugs)->orderBy('slug')->lockForUpdate()->pluck('slug');
        if ($rows()->count() < count($slugs)) {
            DB::table('therapists')->insertOrIgnore(array_map(fn ($s) => ['slug' => $s], $slugs));
            $rows();
        }
    }

    /** Inside a transaction: lock the calendars and return who can take this slot. */
    public function claim(array $slugs, string $date, string $time, int $ignore = 0): string
    {
        $this->lock($slugs);
        $free = array_filter($slugs, fn ($s) => in_array($time, $this->open($s, $ignore)[$date] ?? [], true));
        if (! $free) {
            throw new BookingException('Sorry, that time has just been taken. Please pick another slot.', 409);
        }

        // more than one free: give it to whoever has fewer upcoming appointments
        return collect($free)->sortBy(fn ($s) => Appointment::where('therapist_slug', $s)->where('status', 'confirmed')->where('starts_at', '>', now())->count())->first();
    }
}
