{{-- Therapist profile. Each file in pages/therapist/ passes:
       slug, title, description      name, photo and fee come from config/healtalks.php
       role, credentials, languages  the lines in the top card
       facts                         [label, value] boxes; a third item 'wide' hides that box on phones
       concerns, approaches          lists shown as pills
       qualifications                optional list, for therapists with more than fits in the boxes
       wordsTitle, concernsTitle     optional headings
     and the sections "words" (biography) and, if needed, "more" (extra cards after the approaches). --}}
@extends('layouts.site', ['current' => 'therapists', 'interactive' => true])

@php
    $t = App\Support\Catalog::therapist($slug);
    $first = explode(' ', trim(str_replace(['Dr.', 'Gr.'], '', $t['name'])))[0];
    $whatsapp = 'https://wa.me/'.config('healtalks.public.whatsapp').'?text='.rawurlencode("Hi HealTalks, I have a question about booking a session with {$t['name']}.");
@endphp

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/profile.css') }}?v={{ filemtime(public_path('assets/css/profile.css')) }}">
@endpush

@section('content')
  <main id="top">
    <section class="tp-page">
      <div class="wrap tp">
        <div class="tp-col">
          <section class="tp-card tp-id">
            <img src="{{ asset($t['photo']) }}" alt="{{ $t['name'] }}">
            <div>
              <p class="tp-label orange">{{ $role }}</p>
              <h1>{{ $t['name'] }}</h1>
              <p>{{ $credentials }}</p>
              <p class="tp-wide">Languages: {{ $languages }}</p>
              <b class="tp-fee">{{ App\Support\Catalog::inr($t['fee']) }} per {{ config('healtalks.public.sessionMinutes') }}-minute session</b>
            </div>
          </section>

          <section class="tp-card sand">
            <h2 class="tp-label">{{ $wordsTitle ?? "In $first's own words" }}</h2>
            <div class="tp-words">@yield('words')</div>
          </section>

          <div class="tp-facts">
            @foreach ($facts as $fact)
              <div @class(['tp-card', 'tp-wide' => ($fact[2] ?? '') === 'wide'])><h2 class="tp-label">{{ $fact[0] }}</h2><b>{{ $fact[1] }}</b></div>
            @endforeach
          </div>

          @isset($qualifications)
            <section class="tp-card">
              <h2 class="tp-label">Qualifications</h2>
              <ul>@foreach ($qualifications as $q)<li>{{ $q }}</li>@endforeach</ul>
            </section>
          @endisset

          <section class="tp-card teal">
            <h2 class="tp-label">{{ $concernsTitle ?? 'Concerns I work with' }}</h2>
            <ul class="tp-pills">@foreach ($concerns as $c)<li>{{ $c }}</li>@endforeach</ul>
          </section>

          <section class="tp-card peach">
            <h2 class="tp-label orange">Therapeutic approaches</h2>
            <ul class="tp-pills">@foreach ($approaches as $a)<li>{{ $a }}</li>@endforeach</ul>
          </section>

          @yield('more')
        </div>

        <div class="tp-col tp-side">
          <section class="tp-card tp-book" id="calendar">
            <h2 class="tp-label orange">Book a session with {{ $first }}</h2>
            <p>Select a Day &amp; Time (Indian Standard Time)</p>
            <div data-cal="{{ $slug }}"></div>
            <fieldset class="tp-mode">
              <legend>Session Mode:</legend>
              <label><input type="radio" name="format" value="Video" checked> Video Call</label>
              <label><input type="radio" name="format" value="Audio-only"> Audio-Only Call</label>
            </fieldset>
            <a class="btn btn-primary" data-cal-go="{{ $slug }}" href="{{ route('book', ['t' => $slug]) }}">Book a Session With {{ $first }} <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a>
          </section>
        </div>

        <div class="tp-col tp-extra">
          <section class="tp-card sand">
            <h2 class="tp-label">Before you book</h2>
            <ul>
              <li>Every session is <b>50 minutes</b>, held online via video or audio-only call.</li>
              <li>Reschedule or cancel free of charge up to <b>24 hours</b> before your slot.</li>
              <li>Get <b>20% off your first session</b> with code <b>WELCOME20</b> (once per new client).</li>
              <li>Save <b>10%, 20%, or 25%</b> with a 4-, 8-, or 12-session package. No auto-renewals.</li>
            </ul>
          </section>

          <section class="tp-card peach">
            <h2>Have questions before booking your session?</h2>
            <p>Not sure if {{ $first }} is the right fit? We are happy to help.</p>
            <div class="tp-help">
              <a class="btn btn-teal" href="{{ route('book', ['t' => 'discovery']) }}">Book a Discovery Call</a>
              <a class="btn btn-ghost" href="{{ $whatsapp }}" target="_blank" rel="noopener">Reach Out via WhatsApp</a>
            </div>
          </section>
        </div>
      </div>
    </section>

    @include('partials.profile-end')
  </main>
@endsection
