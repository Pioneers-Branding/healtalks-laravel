@extends('layouts.admin', ['title' => $client->client_name])
@use('App\Models\SessionNote')
@include('admin.client-head')

@section('content')
@yield('tabs')
@if (! $open)
  <section class="bk-card"><h2>Notes are private to the therapist</h2>
    <p>The website promises clients that clinical notes stay with their therapist, so admins can see that notes exist but not read them.</p>
    @forelse ($written as $a)<div class="ad-order"><div><b>{{ $a->starts_at->format('D, j M Y') }}</b> with {{ $a->therapistName() }}<small>Notes last saved {{ $a->note->updated_at->format('j M Y, g:i a') }}</small></div></div>
    @empty<p class="bk-muted">No notes have been written for this client yet.</p>@endforelse
  </section>
@else
  @if ($missing->isNotEmpty() || $coming)
  <section class="bk-card"><h2>Sessions without notes</h2>
    @foreach ($missing->when($coming, fn ($m) => $m->prepend($coming)) as $a)
      <div class="ad-order"><div><b>{{ $a->starts_at->format('D, j M Y, g:i a') }}</b><small>{{ $a->starts_at->isFuture() ? 'Next session' : $a->label() }}{{ isset($numbers[$a->id]) ? ' · Session '.$numbers[$a->id] : '' }}</small></div>
        <a class="btn btn-ghost sm" href="{{ route('admin.notes.edit', $a) }}">{{ $a->starts_at->isFuture() ? 'Prepare notes' : 'Write notes' }}</a></div>
    @endforeach
  </section>
  @endif
  @foreach ($written as $a)
    <details class="bk-card nt-read" @if ($loop->first) open @endif>
      <summary><span>{{ $a->starts_at->format('D, j M Y') }}@isset($numbers[$a->id]) &middot; Session {{ $numbers[$a->id] }}@endisset</span>
        @if (($a->note->content['safeguarding'] ?? '') !== '')<span class="bk-tag no_show">Safeguarding concern</span>@endif</summary>
      @include('admin.note-text', ['n' => $a->note->content])
      <div class="nt-foot"><a class="btn btn-ghost sm" href="{{ route('admin.notes.edit', $a) }}">Edit notes</a><small>Last saved by {{ $a->note->author }}, {{ $a->note->updated_at->format('j M Y, g:i a') }}</small></div>
    </details>
  @endforeach
  @if ($written->isEmpty())<p class="bk-card">No notes yet. Choose a session above to write the first ones.</p>@endif
  <p class="bk-muted">Only you can read these notes. They are stored encrypted.</p>
@endif
@endsection
