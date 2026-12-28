@extends('layouts.admin', ['title' => 'Logins'])

@section('intro')Who can sign in to this dashboard.@endsection

@section('content')
@foreach ($users as $r)
<section class="bk-card"><div><b>{{ $r->name }}</b> &middot; {{ $r->email }}<br><span class="bk-muted">{{ $r->isAdmin() ? 'Admin' : 'Doctor: '.App\Support\Catalog::name($r->therapist_slug) }}</span></div>
  @if (! $r->is(auth()->user()))
    <details><summary>Change</summary>
      <form class="bk-row" method="post" action="{{ route('admin.team.update', $r) }}">@csrf @method('put')<div class="field"><label for="p{{ $r->id }}">New password</label><input id="p{{ $r->id }}" type="password" name="password" minlength="10" maxlength="72" autocomplete="new-password" required></div><button class="btn btn-ghost sm">Save password</button></form>
      <form method="post" action="{{ route('admin.team.destroy', $r) }}">@csrf @method('delete')<button class="bk-link" data-confirm="Remove {{ $r->name }}'s login?">Remove login</button></form>
    </details>
  @endif
</section>
@endforeach
<form class="bk-card" method="post" action="{{ route('admin.team.store') }}">@csrf<h2>Add a login</h2><div class="bk-row">
  <div class="field"><label for="r">For</label><select id="r" name="role">@foreach (config('healtalks.public.therapists') as $t)<option value="{{ $t['slug'] }}" @selected(old('role') === $t['slug'])>{{ $t['name'] }}</option>@endforeach<option value="admin" @selected(old('role') === 'admin')>Admin (sees everything)</option></select></div>
  <div class="field"><label for="n">Name</label><input id="n" name="name" maxlength="120" value="{{ old('name') }}" required></div><div class="field"><label for="e">Email</label><input id="e" name="email" type="email" autocomplete="off" value="{{ old('email') }}" required></div>
  <div class="field"><label for="p">Password</label><input id="p" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required></div><button class="btn btn-primary sm">Create login</button></div></form>
@endsection
