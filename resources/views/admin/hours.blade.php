@extends('layouts.admin', ['title' => 'Hours and leave'])

@section('content')
@if (auth()->user()->isAdmin())
  <div class="bk-tabs">@foreach (config('healtalks.public.therapists') as $t)<a href="{{ route('admin.hours', $t['slug']) }}" @if ($t['slug'] === $slug) aria-current="page" @endif>{{ $t['name'] }}</a>@endforeach</div>
@endif
<form class="bk-card" method="post" action="{{ route('admin.hours.update', $slug) }}">@csrf @method('put')
  <h2>Weekly hours</h2><p class="bk-muted">Indian time. Slots start every {{ config('healtalks.public.slotMinutes') }} minutes from the start of each period. Leave a day blank to take no bookings.</p>
  <div class="bk-hours"><b class="hd"></b><span class="hd">From</span><span class="hd">To</span><span class="hd">Second period from</span><span class="hd">To</span>
    @foreach ($days as $d => $name)<b>{{ $name }}</b>
      @for ($k = 0; $k < 2; $k++)
        <input type="time" name="s[{{ $d }}][{{ $k }}]" value="{{ old("s.$d.$k", old('s') ? '' : ($hours[$d][$k][0] ?? '')) }}" aria-label="{{ $name }}, period {{ $k + 1 }}, from">
        <input type="time" name="e[{{ $d }}][{{ $k }}]" value="{{ old("e.$d.$k", old('e') ? '' : ($hours[$d][$k][1] ?? '')) }}" aria-label="{{ $name }}, period {{ $k + 1 }}, to">
      @endfor
    @endforeach</div>
  <div><button class="btn btn-primary sm">Save hours</button></div>
</form>
<section class="bk-card"><h2>Leave</h2>
  @foreach ($leave as $r)
    <form class="bk-row" method="post" action="{{ route('admin.leave.destroy', [$slug, $r]) }}">@csrf @method('delete')<span>{{ App\Support\Catalog::when($r->starts_at) }} to {{ App\Support\Catalog::when($r->ends_at) }}{{ $r->note ? ' · '.$r->note : '' }}</span><button class="bk-link">Remove</button></form>
  @endforeach
  <form class="bk-row" method="post" action="{{ route('admin.leave.store', $slug) }}">@csrf
    <div class="field"><label for="f">From</label><input id="f" type="datetime-local" name="from" value="{{ old('from') }}" required></div><div class="field"><label for="to">To</label><input id="to" type="datetime-local" name="to" value="{{ old('to') }}" required></div><div class="field"><label for="nt">Note (staff only)</label><input id="nt" name="note" maxlength="190" value="{{ old('note') }}"></div><button class="btn btn-ghost sm">Add leave</button></form>
</section>
@endsection
