@extends('layouts.plain', ['title' => 'Staff sign in', 'width' => 'narrow'])

@section('top')<h1>Staff sign in</h1>@endsection

@section('content')
<form class="bk-card" method="post" action="{{ route('login.store') }}">@csrf
  <div class="field"><label for="e">Email</label><input id="e" name="email" type="email" autocomplete="username" value="{{ old('email') }}" required></div>
  <div class="field"><label for="p">Password</label><input id="p" name="password" type="password" autocomplete="current-password" required></div>
  <button class="btn btn-primary" type="submit">Sign in</button>
  <p class="bk-muted">Forgotten your password? Ask an admin to set a new one.</p>
</form>
@endsection
