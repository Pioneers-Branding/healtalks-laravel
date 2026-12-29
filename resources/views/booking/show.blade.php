@extends('layouts.plain', ['title' => 'Your booking'])

@section('top')
  <a class="bk-home" href="{{ route('home') }}">HealTalks</a>
@endsection

@section('content')
@if ($order->status === 'pending')
  <h1>Payment not completed</h1>
  <p>We haven't received a payment for this booking. If you have just paid, wait a minute and refresh this page. Please don't pay twice.</p>
  <p><a class="btn btn-primary" href="{{ route('book') }}">Start a new booking</a></p>
@else
  <h1>Hello {{ $order->client_name }}</h1>
  <p>{{ $order->plan_name }} &middot; {{ $order->format }} &middot; {{ $order->status === 'refunded' ? 'Refunded' : (! $order->amount ? 'Free' : ($order->feeDue() ? 'Fee ' : 'Paid ').App\Support\Catalog::inr($order->amount)) }}
    @if ($order->feeDue())<br>Nothing has been charged yet. Our team will contact you about payment.@endif
    @if ($order->valid_until)<br>Use your sessions by {{ $order->valid_until->format('j M Y') }}.@endif</p>

  @if ($order->awaitingConsent() && $order->status === 'paid')
    <section class="bk-card">
      <span class="bk-tag no_show">Waiting for guardian consent</span>
      <h2>{{ $waiting?->when() ?? 'Time to be chosen' }}</h2>
      <p>With {{ App\Support\Catalog::name($order->therapist_slug) }}</p>
      <p>This session is <b>not confirmed yet</b>. Your parent or guardian needs to sign the consent form we send to their email.</p>
      @if ($waiting?->hold_expires_at?->isFuture())<p class="bk-muted">Your slot is kept until {{ App\Support\Catalog::when($waiting->hold_expires_at) }}.</p>
      @else<p class="bk-muted">Your slot is no longer being held. If it has been taken when the form is signed, you can choose a new time here.</p>@endif
    </section>
  @endif

  @foreach ($appointments as $a)
    @php($active = $a->status === 'confirmed' && $order->status === 'paid')
    <section class="bk-card">
      <span class="bk-tag {{ $a->status }}">{{ $a->label() }}</span>
      <h2>{{ $a->when() }}</h2>
      <p>With {{ $a->therapistName() }}</p>
      @if ($active && $a->meeting_link)
        <p><a class="btn btn-primary" href="{{ $a->meeting_link }}" target="_blank" rel="noopener noreferrer">Join session</a></p>
      @elseif ($active && $a->starts_at->isFuture())
        <p class="bk-muted">Your joining link will appear here before the session, and we will email it to you.</p>
      @endif
      @if ($active && $a->canChange())
        <details><summary>Reschedule</summary>@include('booking.slot-form', ['button' => 'Move to this time', 'id' => $a->id])</details>
        <details><summary>Cancel</summary>
          <p>Cancelling is free. You can then choose another time{{ $order->paid_at ? ' or ask for a refund' : '' }}.</p>
          <form method="post" action="{{ route('booking.cancel', $order->token) }}">@csrf<input type="hidden" name="id" value="{{ $a->id }}"><button class="btn btn-ghost" type="submit">Cancel this appointment</button></form>
        </details>
      @elseif ($active && $a->starts_at->isFuture())
        <p class="bk-muted">Less than 24 hours to go, so this can't be changed online. <a class="textlink" href="{{ route('contact') }}">Contact us</a> if something has come up.</p>
      @endif
    </section>
  @endforeach

  @if ($left)
    <section class="bk-card">
      <h2>{{ $left }} {{ Str::plural('session', $left) }} to schedule</h2>
      <details><summary>Choose a time</summary>@include('booking.slot-form', ['button' => 'Book this time', 'id' => null])</details>
      @if ($order->paid_at)
      <details><summary>Ask for a refund</summary>
        <p>Refunds follow our <a class="textlink" href="{{ route('refund-policy') }}">cancellation and refund policy</a>. Once you ask, unused sessions can't be scheduled while we review it.</p>
        <form method="post" action="{{ route('booking.refund', $order->token) }}">@csrf<button class="btn btn-ghost" type="submit">Request a refund</button></form>
      </details>
      @endif
    </section>
  @elseif ($order->refund_requested_at && $order->status === 'paid')
    <p class="note-box">Your refund request is being reviewed.</p>
  @endif
  <p class="bk-muted">Keep this page's link private: anyone who has it can manage your booking. HealTalks is not an emergency service. In a crisis, call Tele-MANAS on <a class="textlink" href="tel:14416">14416</a>, open 24x7.</p>
@endif
@endsection

@push('scripts')
  @include('partials.catalog')
  <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
@endpush
