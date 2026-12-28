@extends('layouts.admin', ['title' => 'My password'])

@section('content')
<form class="bk-card" method="post" action="{{ route('admin.account.update') }}">@csrf @method('put')
  <div class="field"><label for="o">Current password</label><input id="o" name="current_password" type="password" autocomplete="current-password" required></div>
  <div class="field"><label for="p">New password (10 characters or more)</label><input id="p" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required></div>
  <div><button class="btn btn-primary sm">Change password</button></div>
</form>
@endsection
