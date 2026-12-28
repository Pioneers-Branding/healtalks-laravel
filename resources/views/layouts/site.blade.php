{{-- Every website page extends this. Pass: title, description, and optionally
     current (menu link to highlight), interactive (page has a form, calendar, filter or check-in), loader (home only) --}}
@php
    $current ??= '';
    // on the booking page itself, don't reload and lose what was typed
    $bookUrl = request()->routeIs('book') ? '#bookFlow' : route('book');
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title }}</title>
  <meta name="description" content="{{ $description }}">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..600&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/pages.css') }}">
  @stack('styles')
  <noscript><style>.reveal { opacity: 1; transform: none; filter: none } .loader { display: none }</style></noscript>
</head>

<body data-root="{{ request()->getBaseUrl() }}/">
  @include('partials.icons')
  @if ($loader ?? false)
  <div class="loader" id="loader">
    <div>
      <div class="brand-loader" aria-hidden="true"><img src="{{ asset('assets/img/healtalks-logo.png') }}" alt="" width="1141"
          height="331"></div>
      <i></i>
    </div>
  </div>
  @endif
  <div class="progress" id="progress"></div>
  @include('partials.header')

  @yield('content')

  @include('partials.footer')

  @if ($interactive ?? false)
  @include('partials.catalog')
  <script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
  @endif
  <script src="{{ asset('assets/js/site.js') }}"></script>
</body>

</html>
