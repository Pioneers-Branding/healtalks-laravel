@extends('layouts.site', [
    'title' => 'Resources | Mental Health Articles & Tools | HealTalks',
    'description' => 'Psychologist-led mental health articles and tools from the HealTalks clinical team. Articles coming soon; start with our 2-minute check-in and guided practices.',
])

@section('content')
  <main id="top">
    <section class="page-hero has-art">
      <div class="wrap">
        <div class="hero-copy">
        <span class="eyebrow">Resources</span>
        <h1>Gentle reading for <em>heavier days</em></h1>
        <p class="lead">Psychologist-led articles and practical tools from the HealTalks clinical team, written in plain, warm language.</p>
        
        </div>
        <div class="hero-art"><img src="{{ asset('assets/img/hero-resources.webp') }}" alt="An open book and tea on a window seat" width="1168" height="880"></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="empty reveal"><h3>Our first articles are on their way</h3><p>We are writing them with care, and they will appear here as soon as they are reviewed by our clinical team.</p></div><div class="mt"><div class="head  reveal">
          <span class="eyebrow">In the meantime</span>
          <h2>Helpful places <em>to start</em></h2>
        </div></div><div class="pg-grid c3"><div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-pulse" /></svg></span><h3>2-minute wellbeing check-in</h3><p>A private, anonymous self-reflection on how you have been feeling lately. <a class="textlink" href="{{ route('home') }}#check-in">Take the check-in</a></p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-moon" /></svg></span><h3>Guided practices</h3><p>Short audio practices to breathe and settle, for any day. <a class="textlink" href="{{ route('home') }}#listen">Listen now</a></p></div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-heart" /></svg></span><h3>Your first session</h3><p>What actually happens, and honest answers to common worries. <a class="textlink" href="{{ route('first-session') }}">Read the guide</a></p></div>
          <div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-book" /></svg></span><h3>What we help with</h3><p>The concerns and life challenges people bring to therapy. <a class="textlink" href="{{ route('what-we-help-with') }}">Explore</a></p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-screen" /></svg></span><h3>How online therapy works</h3><p>From choosing a therapist to joining your session. <a class="textlink" href="{{ route('online-therapy') }}">See the steps</a></p></div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-chat" /></svg></span><h3>FAQs</h3><p>Session logistics, privacy, packages and refunds. <a class="textlink" href="{{ route('faqs') }}">Find answers</a></p></div></div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="crisis reveal">
          <span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-phone" /></svg></span>
          <div><b>Need help right now?</b><p>HealTalks is a non-emergency service. Tele-MANAS is the Government of India's free 24&times;7 mental health helpline.</p></div>
          <div class="nums"><a class="btn btn-primary" href="tel:14416">Call 14416</a><a class="btn btn-ghost" href="tel:18008914416">1-800-891-4416</a></div>
        </div>
      </div>
    </section>

    <section class="final">
      <div class="wrap">
        <div class="final-card" id="finalCard">
          <span class="final-pill">Begin at your own pace</span>
          <h2>Ready to Take a <em>Gentle First Step?</em></h2>
          <p>You do not need to have everything figured out before reaching out.</p>
          <a class="offer-cta" href="{{ route('therapists') }}">
            <span class="offer-ribbon">&#9733; Get 20% off on your 1st session &#9733;</span>
            <span class="offer-body"><b><span class="nw">Choose Your Therapist &amp;</span><br><span class="nw">Book an Appointment</span></b></span>
            <span class="offer-arrow"><svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></span>
          </a>
          <p class="final-ask">Have a few questions before booking your 1st therapy session?</p>
          <div class="final-alt">
            <a class="btn-line" href="{{ route('book', ['t' => 'discovery']) }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><rect x="3.5" y="5" width="17" height="15" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/></svg>Book a 15-Minute Discovery Call</a>
            <span class="final-or">or</span>
            <a class="btn-line" href="https://wa.me/919702200633?text=Hi%20HealTalks%2C%20I%20have%20a%20question%20about%20starting%20therapy." target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.2a9.7 9.7 0 0 0-8.4 14.6L2.3 21.7l5-1.3A9.7 9.7 0 1 0 12 2.2zm0 17.7a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 19.9zm4.4-6c-.2-.1-1.4-.7-1.7-.8-.2-.1-.4-.1-.5.1l-.8.9c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-3.2-2.8c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.6.3 2.7 2.7 0 0 0-.9 2c0 1.2.9 2.3 1 2.5.1.2 1.7 2.6 4.2 3.7 1.6.7 2.2.7 3 .6.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.5-.3z"/></svg>Reach Out via WhatsApp</a>
          </div>
          <p class="final-ready">We are here for you, whenever you are ready.</p>
        </div>
      </div>
    </section>

  </main>
@endsection
