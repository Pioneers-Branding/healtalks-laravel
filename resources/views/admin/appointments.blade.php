@extends('layouts.admin', ['title' => 'Appointments'])
@php($admin = auth()->user()->isAdmin())

@section('content')
<nav class="bk-tabs" aria-label="Filter">
  @foreach ($views as $k => $label)
    <a href="{{ route('admin.appointments', array_filter(['view' => $k, 't' => $who, 'q' => $search])) }}" @if ($k === $view) aria-current="page" @endif>{{ $label }}@if (! empty($counts[$k]))<span>{{ $counts[$k] }}</span>@endif</a>
  @endforeach
</nav>
<div class="ad-filters">
  @if ($admin)
    <form method="get"><input type="hidden" name="view" value="{{ $view }}">@if ($search !== '')<input type="hidden" name="q" value="{{ $search }}">@endif
      <select name="t" aria-label="Therapist" data-submit><option value="">All therapists</option>
        @foreach (config('healtalks.public.therapists') as $t)<option value="{{ $t['slug'] }}" @selected($t['slug'] === $who)>{{ $t['name'] }}</option>@endforeach
      </select><noscript><button class="btn btn-ghost sm">Show</button></noscript></form>
  @endif
  @include('admin.search', ['label' => 'Search appointments', 'keep' => ['view' => $view, 't' => $who]])
</div>

@forelse ($appointments->groupBy(fn ($a) => $a->starts_at->toDateString()) as $list)
<section class="ad-group"><h2>{{ $list[0]->starts_at->isToday() ? 'Today, ' : ($list[0]->starts_at->isTomorrow() ? 'Tomorrow, ' : '') }}{{ $list[0]->starts_at->format('l j F Y') }}</h2>
  <div class="ad-list">
  @foreach ($list as $a)
    <article class="ad-appt">
      <div class="ad-time"><b>{{ $a->starts_at->format('g:i a') }}</b>@if ($admin)<small>{{ $a->therapistName() }}</small>@endif</div>
      <div><a class="ad-name" href="{{ route('admin.client', $a->order_id) }}">{{ $a->order->client_name }}</a>
        <small>{{ $a->order->plan_name }} &middot; {{ $a->order->format }}@if ($a->order->status === 'refunded') &middot; Refunded @endif</small>
        <small class="ad-links"><a href="tel:{{ $a->order->client_phone }}">Call</a><a href="{{ $a->order->whatsappUrl() }}" target="_blank" rel="noopener noreferrer">WhatsApp</a><a href="mailto:{{ $a->order->client_email }}">Email</a>@if (! $admin && $a->status !== 'cancelled')<a href="{{ route('admin.notes.edit', $a) }}">{{ $a->note_exists ? 'Open notes' : 'Write notes' }}</a>@endif</small></div>
      <div class="ad-do">
        @if ($a->status !== 'confirmed')<span class="bk-tag {{ $a->status }}">{{ $a->label() }}{{ $a->cancelled_by ? ' by '.$a->cancelled_by : '' }}</span>@endif
        @if (in_array($view, ['upcoming', 'nolink'], true))
          <form class="ad-link" method="post" action="{{ route('admin.appointments.update', $a) }}">@csrf @method('put')<input type="hidden" name="action" value="link">
            <input name="link" type="url" placeholder="Paste joining link (https://)" aria-label="Joining link for {{ $a->order->client_name }}" value="{{ $a->meeting_link }}" required><button class="btn btn-ghost sm">Save and email</button></form>
        @endif
        @if ($a->status !== 'cancelled')
          <form class="ad-acts" method="post" action="{{ route('admin.appointments.update', $a) }}">@csrf @method('put')
            @if ($a->meeting_link && $a->status === 'confirmed' && in_array($view, ['upcoming', 'nolink'], true))<a class="bk-link" href="{{ $a->meeting_link }}" target="_blank" rel="noopener noreferrer">Join session</a>@endif
            @if (! $a->starts_at->isFuture())
              @if ($a->status !== 'completed')<button class="bk-link" name="action" value="completed">Mark completed</button>@endif
              @if ($a->status !== 'no_show')<button class="bk-link" name="action" value="no_show">Mark missed</button>@endif
            @endif
            @if ($a->status === 'confirmed')<button class="bk-link" name="action" value="cancel" data-confirm="Cancel {{ $a->order->client_name }}'s appointment and email them?">Cancel appointment</button>@endif
          </form>
        @endif
      </div>
    </article>
  @endforeach
  </div>
</section>
@empty
<p class="bk-card">{{ $search !== '' ? 'No appointments match "'.$search.'" here. Try another tab.' : ['upcoming' => 'No upcoming appointments.', 'nolink' => 'Every upcoming appointment has a joining link.', 'tomark' => 'Every past session has been marked.', 'past' => 'No past appointments.', 'cancelled' => 'No cancelled appointments.'][$view] }}</p>
@endforelse
@include('admin.pager', ['pages' => $appointments])
@endsection
