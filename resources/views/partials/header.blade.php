<header class="header" id="header">
  <nav class="nav" aria-label="Main">
    <div class="nav-side nav-left">
      <button class="burger" id="burger" aria-label="Open menu" aria-expanded="false"><span></span></button>
      <a @class(['nav-link', 'cur' => $current === 'about']) href="{{ route('about') }}" @if ($current === 'about') aria-current="page" @endif>About</a>
      <a @class(['nav-link', 'cur' => $current === 'therapists']) href="{{ route('therapists') }}" @if ($current === 'therapists') aria-current="page" @endif>Therapists</a>
      <a @class(['nav-link', 'cur' => $current === 'services']) href="{{ route('services') }}" @if ($current === 'services') aria-current="page" @endif>Services</a>
      <a @class(['nav-link', 'cur' => $current === 'what-we-help-with']) href="{{ route('what-we-help-with') }}" @if ($current === 'what-we-help-with') aria-current="page" @endif>What we help with</a>
    </div>
    <a class="nav-logo" href="{{ route('home') }}" aria-label="HealTalks home"><span class="brand-badge"><img src="{{ asset('assets/img/healtalks-logo.png') }}" alt="" width="1141" height="331"></span></a>
    <div class="nav-side nav-right">
      <a @class(['nav-link', 'cur' => $current === 'online-therapy']) href="{{ route('online-therapy') }}" @if ($current === 'online-therapy') aria-current="page" @endif>How it works</a>
      <a @class(['nav-link', 'cur' => $current === 'fees']) href="{{ route('fees') }}" @if ($current === 'fees') aria-current="page" @endif>Fees</a>
      <a @class(['nav-link', 'cur' => $current === 'faqs']) href="{{ route('faqs') }}" @if ($current === 'faqs') aria-current="page" @endif>FAQs</a>
      <a @class(['nav-link', 'cur' => $current === 'contact']) href="{{ route('contact') }}" @if ($current === 'contact') aria-current="page" @endif>Contact</a>
      <a class="btn btn-primary nav-cta magnet" href="{{ $bookUrl }}">Book a Session</a>
    </div>
  </nav>
</header>

<div class="drawer" id="drawer" aria-hidden="true">
  <button class="drawer-close" id="drawerClose" aria-label="Close menu">&times;</button>
  <a href="{{ route('home') }}">Home</a><a href="{{ route('about') }}">About HealTalks</a><a href="{{ route('founder') }}">Our founder</a><a href="{{ route('therapists') }}">Our therapists</a><a href="{{ route('services') }}">Our services</a><a href="{{ route('what-we-help-with') }}">What we help with</a><a href="{{ route('online-therapy') }}">How online therapy works</a><a href="{{ route('first-session') }}">Your first session</a><a href="{{ route('fees') }}">Fees and packages</a><a href="{{ route('faqs') }}">FAQs</a><a href="{{ route('privacy') }}">Privacy and confidentiality</a><a href="{{ route('join') }}">Join as a therapist</a><a href="{{ route('resources') }}">Resources</a><a href="{{ route('contact') }}">Contact and crisis help</a>
  <a class="btn btn-primary" href="{{ $bookUrl }}">Book a Session</a>
</div>
