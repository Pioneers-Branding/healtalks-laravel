{{-- Client booking page and staff dashboard: no site header or footer. Pass: title, and optionally width (wide | narrow) --}}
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
</head>
<body data-root="{{ request()->getBaseUrl() }}/" class="bk">
<main class="bk-wrap {{ $width ?? '' }}">
  @yield('top')
  @if (session('status'))<p class="msg" role="status">{{ session('status') }}</p>@endif
  @if (session('error') || $errors->any())<p class="msg err" role="alert">{{ session('error') ?? $errors->first() }}</p>@endif
  @yield('content')
</main>
@stack('scripts')
</body>
</html>
