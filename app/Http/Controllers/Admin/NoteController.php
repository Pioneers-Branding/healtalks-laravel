<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\SessionNote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/** The Therapy Notes form. Problems re-show the form directly, so notes are never kept in the session file. */
class NoteController extends Controller
{
    public function edit(Request $request, Appointment $appointment)
    {
        $this->authorizeFor($request, $appointment);

        return $this->form($appointment, $appointment->note?->content);
    }

    public function update(Request $request, Appointment $appointment)
    {
        $this->authorizeFor($request, $appointment);
        $input = $this->input($request);
        $check = Validator::make($input, [
            'dob' => 'nullable|date_format:Y-m-d|before:today',
            'mood_before' => ['nullable', Rule::in(array_keys(SessionNote::MOODS))],
            'mood_after' => ['nullable', Rule::in(array_keys(SessionNote::MOODS))],
            'points.*' => 'max:500', 'plan.*' => 'max:500',
        ] + array_fill_keys(SessionNote::TEXTS, 'max:20000'), ['dob.*' => 'Please check the date of birth.', 'max' => 'One of the boxes has too much text. Please shorten it.']);
        if ($check->fails()) {
            return $this->form($appointment, $input, $check->errors()->first());
        }
        if (! array_filter(array_diff_key($input, ['dob' => 1]), fn ($v) => is_array($v) ? array_filter($v, 'strlen') : $v !== '')) {
            return $this->form($appointment, $input, 'The notes are empty. Please fill in at least one part before saving.');
        }

        $saved = DB::transaction(function () use ($request, $appointment, $input) {
            Appointment::whereKey($appointment->id)->lockForUpdate()->first();
            $note = $appointment->note()->first() ?? $appointment->note()->make();
            // changed in another tab since this form was opened: don't silently replace it
            if ((string) $note->updated_at !== $request->string('seen')->toString()) {
                return false;
            }
            $note->fill(['content' => $input, 'author' => $request->user()->name])->save();

            return true;
        });
        if (! $saved) {
            return $this->form($appointment->unsetRelation('note'), $input, 'These notes were changed in another window after you opened this page. Your version is below and is not saved yet. Save again to replace the other version.');
        }

        return redirect()->route('admin.client.notes', $appointment->order_id, 303)->with('status', 'Notes saved.');
    }

    private function input(Request $request): array
    {
        $text = fn ($v) => is_string($v) ? $v : '';
        $out = [];
        foreach (['dob', 'mood_before', 'mood_after', ...SessionNote::TEXTS] as $key) {
            $out[$key] = $text($request->input($key));
        }
        foreach (SessionNote::LISTS as $key => $lines) {
            $out[$key] = array_map(fn ($i) => $text($request->input("$key.$i")), range(0, $lines - 1));
        }

        return $out;
    }

    private function form(Appointment $appointment, ?array $note, ?string $problem = null)
    {
        $sessions = Appointment::with('note')->where('therapist_slug', $appointment->therapist_slug)->whereIn('status', ['confirmed', 'completed'])
            ->whereHas('order', fn ($q) => $q->where('client_email', $appointment->order->client_email))->orderBy('starts_at')->get();
        $previous = $sessions->filter(fn ($a) => $a->note && $a->starts_at->lt($appointment->starts_at))->last();

        return response()->view('admin.note', [
            'a' => $appointment, 'previous' => $previous, 'problem' => $problem,
            'n' => $note ?? ['dob' => $previous?->note->content['dob'] ?? ''],
            'number' => $sessions->search(fn ($a) => $a->id === $appointment->id),
            'next' => $sessions->first(fn ($a) => $a->status === 'confirmed' && $a->starts_at->gt($appointment->starts_at)),
        ], $problem ? 422 : 200);
    }

    private function authorizeFor(Request $request, Appointment $a): void
    {
        abort_unless($a->notesOpenTo($request->user()), 404);
        abort_unless(in_array($a->status, Appointment::USES_SESSION, true) || $a->note, 404);
    }
}
