{{-- Shown once, straight after a booking. Everything else happens on booking.show --}}
@extends('layouts.site', ['title' => 'Thank You | HealTalks', 'description' => 'Your HealTalks booking.'])

@php($manage = route('booking.show', $order->token))

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/thank-you.css') }}?v={{ filemtime(public_path('assets/css/thank-you.css')) }}">
@endpush

@section('content')
  <main id="top">
    <section class="page-hero">
      <div class="wrap">
        <span class="eyebrow">{{ $waiting ? 'Booking request received' : ($appointment ? 'Booking confirmed' : 'Booking received') }}</span>
        <h1>Thank you, <em>{{ $order->client_name }}</em></h1>
        <p class="lead">@if ($waiting)We have your request. It will be confirmed once your parent or guardian signs the consent form.@elseif ($appointment)Your {{ $order->kind === 'discovery' ? 'free Discovery Call' : 'session' }} is booked. We look forward to speaking with you.@else{{ 'Your booking is saved, but the time you picked is no longer free. Please choose a new time on your booking page.' }}@endif</p>
      </div>
    </section>
    <section class="bg-cream sheet">
      <div class="wrap ty">
        <div class="card ty-card">
          <h2>Your booking</h2>
          <dl>
            <div><dt>Session</dt><dd>{{ $order->plan_name }}</dd></div>
            <div><dt>With</dt><dd>{{ App\Support\Catalog::name(($appointment ?? $order)->therapist_slug) }}</dd></div>
            <div><dt>Date and time</dt><dd>{{ $appointment?->when() ?? 'To be chosen' }}</dd></div>
            <div><dt>Format</dt><dd>{{ $order->format }}</dd></div>
            <div><dt>{{ $order->feeDue() ? 'Fee' : 'Total' }}</dt><dd>{{ ! $order->amount ? 'Free' : App\Support\Catalog::inr($order->amount).($order->feeDue() ? ' (not charged yet)' : ' (paid)') }}</dd></div>
          </dl>
          <a class="btn btn-primary" href="{{ $manage }}">Open my booking page <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a>
          <p class="ty-small">Please save that page's link and keep it private. Anyone who has it can manage your booking.</p>
        </div>
        <div class="card ty-card">
          <h2>What happens next</h2>
          <ol>
            @if ($waiting)<li>Your parent or guardian signs the consent form. Your time is not confirmed until then.</li>@endif
            @if ($order->feeDue())<li>Our team will contact you about payment. You have not been charged.</li>@endif
            <li>Your joining link will appear on your booking page before the {{ $order->kind === 'discovery' ? 'call' : 'session' }}.</li>
            @if ($order->sessionsLeft())<li>You have {{ $order->sessionsLeft() }} more {{ Str::plural('session', $order->sessionsLeft()) }} to schedule, at your own pace, on your booking page.</li>@endif
            <li>Find a quiet, private place with a good internet connection a few minutes before you start.</li>
            <li>Need another time? Reschedule or cancel on your booking page up to 24 hours before.</li>
          </ol>
          <a class="btn btn-ghost" href="https://wa.me/{{ config('healtalks.whatsapp') }}" target="_blank" rel="noopener noreferrer"><svg class="ic" aria-hidden="true"><use href="#i-chat" /></svg> Ask us on WhatsApp</a>
        </div>
        <p class="ty-small ty-wide">HealTalks is not an emergency service. In a crisis, call Tele-MANAS on <a class="textlink" href="tel:14416">14416</a>, open 24&times;7. <a class="textlink" href="{{ route('home') }}">Back to the home page</a></p>
      </div>
    </section>
  </main>
@endsection
