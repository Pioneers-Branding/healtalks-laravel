@extends('layouts.admin', ['title' => 'Clients'])
@use('App\Support\Catalog')

@section('intro'){{ $clients->total() }} {{ Str::plural('client', $clients->total()) }}{{ $search !== '' ? ' found' : ', most recent booking first' }}@endsection

@section('content')
@include('admin.search', ['label' => 'Search clients'])
@if ($clients->isEmpty())
  <p class="bk-card">{{ $search !== '' ? 'No clients match "'.$search.'".' : 'No clients yet. They appear here after their first paid booking.' }}</p>
@else
<div class="bk-card ad-flush"><table class="ad-table ad-stack"><thead><tr><th>Client</th><th>Therapist</th><th>Next session</th><th>Last session</th><th class="num">Completed</th><th class="num">To schedule</th></tr></thead>
  <tbody>
  @foreach ($clients as $c)
    <tr><td><a class="ad-name" href="{{ route('admin.client', $c['client']) }}">{{ $c['client']->client_name }}</a><small>{{ $c['client']->client_phone }}</small></td>
      <td data-l="Therapist">{{ $c['slugs']->map(fn ($s) => Catalog::name($s))->join(', ') }}</td>
      <td data-l="Next session">{{ $c['next']?->starts_at->format('j M, g:i a') ?? 'None' }}</td>
      <td data-l="Last session">{{ $c['last']?->starts_at->format('j M Y') ?? 'None' }}</td>
      <td class="num" data-l="Completed">{{ $c['done'] }}</td><td class="num" data-l="To schedule">{{ $c['left'] }}</td></tr>
  @endforeach
  </tbody></table></div>
@endif
@include('admin.pager', ['pages' => $clients])
@endsection
