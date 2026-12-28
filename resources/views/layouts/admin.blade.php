{{-- Staff dashboard. Pass: title. Optional sections: intro (line under the title), actions (buttons beside it) --}}
@php
    $admin = auth()->user()->isAdmin();
    $menu = [
        ['admin.overview', 'Overview', 'home', true], ['admin.appointments', 'Appointments', 'calendar', true], ['admin.clients', 'Clients', 'users', true],
        ['admin.hours', 'Hours and leave', 'clock', true], ['admin.payments', 'Payments', 'card', $admin], ['admin.team', 'Logins', 'key', $admin], ['admin.account', 'My password', 'lock', true],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title }} | HealTalks</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400..700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/pages.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/booking.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="bk ad">
<svg style="display:none" aria-hidden="true">
  <symbol id="a-home" viewBox="0 0 24 24"><path d="M4 4h7v7H4zM13 4h7v4h-7zM13 11h7v9h-7zM4 14h7v6H4z"/></symbol>
  <symbol id="a-calendar" viewBox="0 0 24 24"><path d="M4 6h16v14H4zM4 10h16M8 3v4M16 3v4"/></symbol>
  <symbol id="a-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-4 3-6 6.5-6s6.5 2 6.5 6M16 4.8a3.5 3.5 0 0 1 0 6.4M18 14.5c2.2.8 3.5 2.6 3.5 5.5"/></symbol>
  <symbol id="a-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.5 2"/></symbol>
  <symbol id="a-card" viewBox="0 0 24 24"><path d="M3 6h18v12H3zM3 10h18M7 14.5h3"/></symbol>
  <symbol id="a-key" viewBox="0 0 24 24"><circle cx="8" cy="15" r="4"/><path d="M11 12l8-8M16 7l3 3"/></symbol>
  <symbol id="a-lock" viewBox="0 0 24 24"><path d="M5 11h14v9H5zM8 11V8a4 4 0 0 1 8 0v3"/></symbol>
  <symbol id="a-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></symbol>
</svg>
<a class="ad-skip" href="#main">Skip to content</a>
<header class="ad-side">
  <div class="ad-brand"><a href="{{ route('admin.overview') }}"><img src="{{ asset('assets/img/healtalks-logo.png') }}" alt="HealTalks dashboard" width="1141" height="331"></a>
    <button class="ad-menu" type="button" aria-expanded="false" aria-controls="menu"><svg aria-hidden="true"><use href="#a-menu"/></svg>Menu</button></div>
  <div class="ad-drop" id="menu">
    <nav aria-label="Dashboard">
      @foreach ($menu as [$name, $label, $icon, $show])
        @if ($show)<a href="{{ route($name) }}" @if (request()->routeIs($name) || ($name === 'admin.clients' && request()->routeIs('admin.client'))) aria-current="page" @endif><svg aria-hidden="true"><use href="#a-{{ $icon }}"/></svg>{{ $label }}</a>@endif
      @endforeach
    </nav>
    <div class="ad-me"><b>{{ auth()->user()->name }}</b><span>{{ $admin ? 'Admin' : 'Therapist' }}</span>
      <a href="{{ route('home') }}">View website</a>
      <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="bk-link">Sign out</button></form></div>
  </div>
</header>
<main id="main" class="ad-main">
  <div class="ad-top"><div><h1>{{ $title }}</h1>@hasSection('intro')<p class="bk-muted">@yield('intro')</p>@endif</div>@yield('actions')</div>
  @if (session('status'))<p class="msg" role="status">{{ session('status') }}</p>@endif
  @if (session('error') || $errors->any())<p class="msg err" role="alert">{{ session('error') ?? $errors->first() }}</p>@endif
  @yield('content')
</main>
<script src="{{ asset('assets/js/admin.js') }}"></script>
</body>
</html>
