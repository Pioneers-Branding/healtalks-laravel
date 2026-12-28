@extends('layouts.admin', ['title' => 'Therapy notes'])
@use('App\Models\SessionNote')

@section('intro')<a class="textlink" href="{{ route('admin.client.notes', $a->order_id) }}">{{ $a->order->client_name }}: all notes</a>@endsection

@section('content')
@if ($problem)<p class="msg err" role="alert">{{ $problem }}</p>@endif
@if ($previous)
  <details class="bk-card nt-read"><summary><span>Look back at the last notes, {{ $previous->starts_at->format('j M Y') }}</span></summary>@include('admin.note-text', ['n' => $previous->note->content])</details>
@endif
<form class="bk-card nt" method="post" action="{{ route('admin.notes.update', $a) }}" autocomplete="off" data-warn @if ($problem) data-dirty @endif>@csrf @method('put')
  <input type="hidden" name="seen" value="{{ $a->note?->updated_at }}">
  <div class="nt-facts">
    <div><span>Name</span><b>{{ $a->order->client_name }}</b></div>
    <div><label for="dob">DOB</label><input id="dob" type="date" name="dob" max="{{ today()->subDay()->toDateString() }}" value="{{ $n['dob'] ?? '' }}"></div>
    <div><span>Session date</span><b>{{ $a->starts_at->format('j M Y, g:i a') }}</b></div>
    <div><span>Session #</span><b>{{ $number === false ? $a->label() : $number + 1 }}</b></div>
  </div>

  <fieldset><legend>Main points of discussion</legend>
    @for ($i = 0; $i < SessionNote::LISTS['points']; $i++)<input name="points[{{ $i }}]" maxlength="500" value="{{ $n['points'][$i] ?? '' }}" aria-label="Main point {{ $i + 1 }}">@endfor</fieldset>
  <div class="nt-box"><label for="ob">Session notes and observations</label><textarea id="ob" name="observations" rows="9" maxlength="15000">{{ $n['observations'] ?? '' }}</textarea></div>
  <div class="nt-box"><label for="sg">Safeguarding concerns</label><textarea id="sg" name="safeguarding" rows="3" maxlength="15000">{{ $n['safeguarding'] ?? '' }}</textarea></div>
  <div class="nt-two">
    @foreach (['mood_before' => 'Patient mood before', 'mood_after' => 'Patient mood after'] as $key => $label)
      <fieldset class="nt-mood"><legend>{{ $label }}</legend><div>
        @foreach (SessionNote::MOODS as $k => [$face, $name])<label><input type="radio" name="{{ $key }}" value="{{ $k }}" @checked(($n[$key] ?? '') === $k)><span><i aria-hidden="true">{{ $face }}</i>{{ $name }}</span></label>@endforeach</div></fieldset>
    @endforeach
  </div>
  <div class="nt-box"><label for="rs">Resources and techniques used in session</label><textarea id="rs" name="resources" rows="3" maxlength="15000">{{ $n['resources'] ?? '' }}</textarea></div>
  <div class="nt-box"><label for="ps">Post session notes</label><textarea id="ps" name="post_session" rows="6" maxlength="15000">{{ $n['post_session'] ?? '' }}</textarea></div>
  <fieldset><legend>Homework</legend><div class="nt-two">
    <div><label for="hp">Patient</label><textarea id="hp" name="homework_patient" rows="4" maxlength="15000">{{ $n['homework_patient'] ?? '' }}</textarea></div>
    <div><label for="ht">Therapist</label><textarea id="ht" name="homework_therapist" rows="4" maxlength="15000">{{ $n['homework_therapist'] ?? '' }}</textarea></div></div></fieldset>
  <fieldset><legend>Plan for next session</legend>
    @for ($i = 0; $i < SessionNote::LISTS['plan']; $i++)<input name="plan[{{ $i }}]" maxlength="500" value="{{ $n['plan'][$i] ?? '' }}" aria-label="Plan {{ $i + 1 }}">@endfor</fieldset>
  <p><b>Next session date:</b> {{ $next ? $next->starts_at->format('D, j M Y, g:i a') : 'not booked yet' }}</p>
  <div class="nt-foot"><button class="btn btn-primary sm">Save notes</button><small>Only you can read these notes. They are stored encrypted.</small></div>
</form>
@endsection
