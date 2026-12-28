@extends('layouts.admin', ['title' => 'Payments'])

@section('actions')<a class="btn btn-ghost sm" href="{{ route('admin.payments.export', array_filter(['view' => $view, 'q' => $search])) }}">Download as spreadsheet</a>@endsection

@section('content')
@use('App\Support\Catalog')
<div class="ad-tiles">
  <div class="ad-tile"><span>Received this month</span><strong>{{ Catalog::inr($received) }}</strong><small>before refunds</small></div>
  <div class="ad-tile"><span>Refunded this month</span><strong>{{ Catalog::inr($refunded) }}</strong><small>recorded on this page</small></div>
  <a class="ad-tile" href="{{ route('admin.payments', ['view' => 'requests']) }}"><span>Refund requests</span><strong>{{ $requests }}</strong><small>waiting for an answer</small></a>
</div>
<nav class="bk-tabs" aria-label="Filter">
  @foreach ($views as $k => $label)<a href="{{ route('admin.payments', array_filter(['view' => $k, 'q' => $search])) }}" @if ($k === $view) aria-current="page" @endif>{{ $label }}</a>@endforeach
</nav>
@include('admin.search', ['label' => 'Search payments', 'keep' => ['view' => $view]])
<p class="bk-muted">Send refunds from your Razorpay dashboard first, then record them here. Suggested amounts follow the refund policy on the website; please check them before paying.</p>
@forelse ($orders as $o)
<section class="bk-card bk-appt">
  <div><h2>{{ Catalog::inr($o->amount) }}</h2><p class="bk-muted">@if ($o->feeDue())Booked {{ Catalog::when($o->created_at) }}<br>Not paid on the website @else Paid {{ Catalog::when($o->paid_at) }}<br>Razorpay ID: {{ $o->razorpay_payment_id }}@endif</p>
    @if ($o->feeDue())<span class="bk-tag no_show">Fee not collected</span>@elseif ($o->status === 'refunded')<span class="bk-tag cancelled">Refunded {{ Catalog::inr($o->refund_amount) }}</span>@elseif ($o->refund_requested_at)<span class="bk-tag no_show">Refund requested</span>@endif</div>
  <div><a class="ad-name" href="{{ route('admin.client', $o) }}">{{ $o->client_name }}</a><br>{{ $o->client_phone }}<br>{{ $o->client_email }}</div>
  <div><p>{{ $o->plan_name }}, {{ Catalog::name($o->therapist_slug) }}{{ $o->coupon ? ' · '.$o->coupon : '' }}<br>{{ $o->sessionsUsed() }} of {{ $o->sessions }} sessions used or booked{{ $o->valid_until ? ' · valid to '.$o->valid_until->format('j M Y') : '' }}</p>
    @if ($o->status === 'paid' && ! $o->feeDue())
      <details @if ($o->refund_requested_at) open @endif><summary>Record a refund</summary>
        <form class="bk-row" method="post" action="{{ route('admin.payments.update', $o) }}">@csrf @method('put')
          <div class="field"><label for="a{{ $o->id }}">Amount refunded (₹)</label><input id="a{{ $o->id }}" name="amount" type="number" min="1" max="{{ $o->amount }}" value="{{ $o->suggestedRefund() ?: '' }}"></div>
          <button class="btn btn-ghost sm" name="action" value="refunded">Record refund</button>
          @if ($o->refund_requested_at)<button class="bk-link" name="action" value="decline" formnovalidate>Close request without refund</button>@endif
        </form></details>
    @endif</div>
</section>
@empty
<p class="bk-card">{{ $search !== '' ? 'No payments match "'.$search.'" here.' : ['all' => 'No payments yet.', 'requests' => 'No refund requests.', 'refunded' => 'No refunds recorded.'][$view] }}</p>
@endforelse
@include('admin.pager', ['pages' => $orders])
@endsection
