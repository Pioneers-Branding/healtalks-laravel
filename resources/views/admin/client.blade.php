@extends('layouts.admin', ['title' => $client->client_name])
@use('App\Support\Catalog')
@php($admin = auth()->user()->isAdmin())

@include('admin.client-head')

@section('content')
@yield('tabs')
<div class="ad-tiles">
  <div class="ad-tile"><span>Next session</span><strong>{{ $next?->starts_at->format('j M') ?? 'None' }}</strong><small>{{ $next ? $next->starts_at->format('g:i a').' with '.$next->therapistName() : 'nothing booked' }}</small></div>
  <div class="ad-tile"><span>Completed</span><strong>{{ $done }}</strong><small>{{ $missed ? $missed.' missed' : 'none missed' }}</small></div>
  <div class="ad-tile"><span>To schedule</span><strong>{{ $left }}</strong><small>{{ Str::plural('session', $left) }} not yet booked</small></div>
</div>

@if ($o = $orders->first(fn ($o) => ! empty($o->intake['ec_name'])) ?? $orders->first(fn ($o) => $o->intake))@include('admin.intake', ['o' => $o])@endif

<section class="bk-card"><h2>Bookings</h2>
  @foreach ($orders as $o)
    <div class="ad-order"><div><b>{{ $o->plan_name }}</b> with {{ Catalog::name($o->therapist_slug) }}
        <small>{{ ($o->paid_at ?? $o->created_at)->format('j M Y') }} &middot; {{ $o->format }} &middot; {{ $o->sessionsUsed() }} of {{ $o->sessions }} used or booked{{ $o->valid_until ? ' · valid to '.$o->valid_until->format('j M Y') : '' }}</small></div>
      @if ($o->status === 'paid' && $o->awaitingConsent())<span class="bk-tag no_show">Waiting for guardian consent</span>@elseif ($o->status === 'refunded')<span class="bk-tag cancelled">Refunded</span>@elseif ($o->refund_requested_at)<span class="bk-tag no_show">Refund requested</span>@endif
      @if ($admin)<div class="ad-right"><b>{{ $o->amount ? Catalog::inr($o->amount) : 'Free' }}{{ $o->feeDue() ? ' (not collected)' : '' }}</b><a class="textlink" href="{{ route('booking.show', $o->token) }}" target="_blank" rel="noopener">Client's booking page</a>
        @if ($o->status === 'paid' && $o->awaitingConsent())<a class="textlink" href="https://wa.me/{{ (strlen($o->intake['g_phone']) === 10 ? '91' : '').$o->intake['g_phone'] }}?text={{ rawurlencode('Hello '.$o->intake['g_name'].', please read and sign the HealTalks consent form for '.$o->client_name.': '.$o->consentUrl()) }}" target="_blank" rel="noopener noreferrer">Send consent form on WhatsApp</a>@endif</div>@endif</div>
  @endforeach
  @if ($admin)<p class="bk-muted">On the client's booking page you can schedule or move a session for them. It works exactly as if the client did it, and they are emailed.</p>@endif
</section>

<section class="bk-card"><h2>Session history</h2>
  @if ($appointments->isEmpty())<p class="bk-muted">No sessions yet.</p>
  @else<table class="ad-table ad-stack"><thead><tr><th>When</th><th>Therapist</th><th>Booking</th><th>Status</th></tr></thead><tbody>
    @foreach ($appointments as $a)<tr><td><b>{{ $a->starts_at->format('D, j M Y, g:i a') }}</b></td><td data-l="Therapist">{{ $a->therapistName() }}</td><td data-l="Booking">{{ $a->order->plan_name }}</td>
      <td data-l="Status"><span class="bk-tag {{ $a->status }}">{{ $a->label() }}{{ $a->cancelled_by ? ' by '.$a->cancelled_by : '' }}</span></td></tr>@endforeach
  </tbody></table>@endif
</section>
@endsection
