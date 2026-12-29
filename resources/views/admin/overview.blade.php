@extends('layouts.admin', ['title' => 'Overview'])
@use('App\Support\Catalog')
@php($admin = auth()->user()->isAdmin())

@section('intro'){{ now()->format('l, j F Y') }}@endsection

@section('content')
<div class="ad-tiles">
  <a class="ad-tile" href="{{ route('admin.appointments') }}"><span>Sessions today</span><strong>{{ $today->count() }}</strong><small>{{ $next ? 'Next: '.$next->starts_at->format('D j M, g:i a') : 'Nothing coming up' }}</small></a>
  <a class="ad-tile" href="#week"><span>Next 7 days</span><strong>{{ $week->flatten()->count() }}</strong><small>sessions, including today</small></a>
  @if ($admin)
    <a class="ad-tile" href="{{ route('admin.payments') }}"><span>Received this month</span><strong>{{ Catalog::inr($received) }}</strong><small>{{ Catalog::inr($receivedBefore) }} in all of last month</small></a>
  @else
    <a class="ad-tile" href="{{ route('admin.appointments', ['view' => 'past']) }}"><span>Completed this month</span><strong>{{ $completed }}</strong><small>sessions marked completed</small></a>
  @endif
  <a class="ad-tile" href="{{ route('admin.clients') }}"><span>Waiting to schedule</span><strong>{{ $unscheduled }}</strong><small>{{ Str::plural('booking', $unscheduled) }} with sessions left</small></a>
</div>

<div class="ad-cols">
  <section class="bk-card"><h2>Needs your attention</h2>
    <ul class="ad-todo">
      @foreach ($todo['consent'] as $o)<li><a href="{{ route('admin.client', $o) }}"><b>!</b><span>{{ $o->client_name }} is under 18: waiting for the guardian's consent</span></a></li>@endforeach
      @if ($todo['refunds'])<li><a href="{{ route('admin.payments', ['view' => 'requests']) }}"><b>{{ $todo['refunds'] }}</b><span>refund {{ Str::plural('request', $todo['refunds']) }} to answer</span></a></li>@endif
      @if ($todo['nolink'])<li><a href="{{ route('admin.appointments', ['view' => 'nolink']) }}"><b>{{ $todo['nolink'] }}</b><span>{{ Str::plural('session', $todo['nolink']) }} by {{ today()->addDays(2)->format('l') }} without a joining link</span></a></li>@endif
      @if ($todo['tomark'])<li><a href="{{ route('admin.appointments', ['view' => 'tomark']) }}"><b>{{ $todo['tomark'] }}</b><span>past {{ Str::plural('session', $todo['tomark']) }} to mark completed or missed</span></a></li>@endif
      @foreach ($todo['nohours'] as $slug)<li><a href="{{ route('admin.hours', $slug) }}"><b>!</b><span>{{ Catalog::name($slug) }} has no weekly hours, so clients can't book</span></a></li>@endforeach
      @foreach ($todo['expiring'] as $o)<li><a href="{{ route('admin.client', $o) }}"><b>{{ $o->sessionsLeft() }}</b><span>unscheduled for {{ $o->client_name }}, package ends {{ $o->valid_until->format('j M') }}</span></a></li>@endforeach
    </ul>
    <p class="ad-clear bk-muted">All clear. Nothing needs doing right now.</p>
  </section>
  <section class="bk-card"><h2>Today</h2>
    @forelse ($today as $a)
      <div class="ad-today"><b>{{ $a->starts_at->format('g:i a') }}</b>
        <div><a class="ad-name" href="{{ route('admin.client', $a->order_id) }}">{{ $a->order->client_name }}</a><small>{{ $admin ? $a->therapistName().' · ' : '' }}{{ $a->order->format }}</small></div>
        @if ($a->status !== 'confirmed')<span class="bk-tag {{ $a->status }}">{{ $a->label() }}</span>
        @elseif ($a->starts_at->lt(now()->subHour()))<a class="bk-tag no_show" href="{{ route('admin.appointments', ['view' => 'tomark']) }}">To mark</a>
        @elseif ($a->meeting_link)<a class="btn btn-ghost sm" href="{{ $a->meeting_link }}" target="_blank" rel="noopener noreferrer">Join</a>
        @else<a class="bk-tag no_show" href="{{ route('admin.appointments', ['view' => 'nolink']) }}">No link</a>@endif</div>
    @empty
      <p class="bk-muted">No sessions today.</p>
    @endforelse
  </section>
</div>

<section class="bk-card" id="week"><h2>Next 7 days</h2>
  <div class="ad-week">
    @foreach ($days as $d)
      @php($list = $week[$d->toDateString()] ?? collect())
      <div @class(['ad-day', 'now' => $d->isToday(), 'none' => $list->isEmpty()])><h3>{{ $d->isToday() ? 'Today' : $d->format('D') }} <span>{{ $d->format('j M') }}</span></h3>
        @forelse ($list as $a)<a href="{{ route('admin.client', $a->order_id) }}"><b>{{ $a->starts_at->format('g:i a') }}</b>{{ $a->order->client_name }}@if ($admin)<small>{{ Catalog::therapist($a->therapist_slug)['short'] ?? $a->therapist_slug }}</small>@endif</a>
        @empty<p>Free</p>@endforelse</div>
    @endforeach
  </div>
</section>

@if ($admin)
@php($top = max(1, $weeks->max('amount')))
<div class="ad-cols">
  <section class="bk-card"><div><h2>Payments received per week</h2><p class="bk-muted">Last 8 weeks, before refunds</p></div>
    <div class="ad-chart" aria-hidden="true">
      @foreach ($weeks as $w)
        <div class="ad-col" tabindex="-1"><span class="ad-tip"><b>{{ Catalog::inr($w['amount']) }}</b>{{ $w['from']->format('j M') }} to {{ $w['to']->format('j M') }}</span>
          <div class="ad-plot">@if ($loop->last || ($w['amount'] && $w['amount'] === $top))<em>{{ Catalog::inr($w['amount']) }}</em>@endif<i style="height:{{ round($w['amount'] / $top * 100, 1) }}%"></i></div>
          <small>{{ $loop->last ? 'This week' : $w['from']->format('j M') }}</small></div>
      @endforeach
    </div>
    <details><summary>Show as a table</summary><table class="ad-table"><thead><tr><th>Week</th><th class="num">Received</th></tr></thead>
      <tbody>@foreach ($weeks as $w)<tr><td>{{ $w['from']->format('j M') }} to {{ $w['to']->format('j M Y') }}</td><td class="num">{{ Catalog::inr($w['amount']) }}</td></tr>@endforeach</tbody></table></details>
  </section>
  <section class="bk-card"><div><h2>Therapist calendars</h2><p class="bk-muted">Open times are what clients can book in the next {{ Catalog::get('slotDays') }} days</p></div>
    <table class="ad-table"><thead><tr><th>Therapist</th><th class="num">Sessions, 7 days</th><th class="num">Open times</th></tr></thead>
      <tbody>@foreach ($team as $t)<tr><td><a class="ad-name" href="{{ route('admin.hours', $t['slug']) }}">{{ $t['name'] }}</a></td><td class="num">{{ $t['booked'] }}</td><td class="num">@if ($t['open']){{ $t['open'] }}@else<span class="bk-tag no_show">None</span>@endif</td></tr>@endforeach</tbody></table>
  </section>
</div>
@endif
@endsection
