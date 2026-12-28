@extends('layouts.site', [
    'title' => 'Fees and Policies | Therapy from ₹1,499 at HealTalks',
    'description' => 'Transparent therapy fees at HealTalks: 50-minute sessions from ₹1,499, 20% off your first session with WELCOME20, and 4-, 8- and 12-session packages saving 10–25%.',
    'current' => 'fees',
])

@section('content')
  <main id="top">
    <section class="page-hero has-art">
      <div class="wrap">
        <div class="hero-copy">
        <span class="eyebrow">Fees and policies</span>
        <h1>Transparent therapy fees, built around <em>your pace &amp; comfort</em></h1>
        <p class="lead">Therapy prices start from ₹1,499 onwards, with zero hidden charges or auto-renewals. All therapists' fees are priced transparently based on their educational qualifications, RCI registration, and years of supervised clinical experience. Every session is 50 minutes.</p>
        <div class="hero-facts"><span>From ₹1,499 onwards</span><span>1st session from ₹1,199 with Code: WELCOME20</span><span>50 Minutes Online Sessions</span></div>
        </div>
        <div class="hero-art"><img src="{{ asset('assets/img/hero-fees.webp') }}" alt="An open planner and pen on a tidy desk" width="1168" height="880"></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div style="max-width:760px;margin-inline:auto;text-align:center">
          <div class="reveal" style="display:grid;gap:18px;justify-items:center"><span class="eyebrow">Your first session</span><h2>20% OFF on your <em>1st session</em></h2>
            <p class="lead">A safe, unhurried space focused on exploration and collaborative goal setting, helping you share what brings you here, feel heard without judgment, and clarify what you hope to work toward.</p>
            <small style="color:var(--muted)">Use code <b>WELCOME20</b> at checkout. Valid once per new client, on a single session.</small>
            <div class="cta-row" style="justify-content:center"><a class="btn btn-primary magnet" href="{{ route('therapists') }}">Check Out Our Therapists' Profiles <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a></div></div>
        </div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="head center reveal">
          <span class="eyebrow">Multi-session care packages</span>
          <h2>Save more as you <em>go deeper</em></h2>
          <p class="lead">Packages apply to your chosen therapist's session fee. Book your sessions one slot at a time, at your own pace, within the validity window.</p>
          <p class="fee-offer">Avail <b>20% OFF</b> on your First Session with Coupon Code <span class="fee-code">WELCOME20</span></p>
        </div><div class="pg-grid c3">
          <div class="pkg reveal"><span class="ribbon">Save 10% &middot; Valid for 45 days</span><h3>4-Session Unpack</h3><span class="sub">4 &times; 50-min sessions &middot; 10% off</span>
            <p>A gentle, focused space to pause, untangle what's weighing on you right now, and walk away with clearer perspective and practical everyday coping tools.</p><a class="pkg-btn" href="{{ route('book', ['plan' => 'p4']) }}">Choose 4-Session Plan <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a></div>
          <div class="pkg pop reveal" style="--d:.08s"><span class="pkg-flag">&#9733; Most popular &#9733;</span><span class="ribbon">Save 20% &middot; Valid for 75 days</span><h3>8-Session Rewire</h3><span class="sub">8 &times; 50-min sessions &middot; 20% off</span>
            <p>Steady, collaborative therapy to explore recurring emotional, behavioral, or relationship patterns, understand underlying triggers, and build healthier, more grounded ways of responding to life.</p><a class="pkg-btn solid" href="{{ route('book', ['plan' => 'p8']) }}">Choose 8-Session Plan <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a></div>
          <div class="pkg reveal" style="--d:.16s"><span class="pkg-flag light">&#9733; Best value &#9733;</span><span class="ribbon">Save 25% &middot; Valid for 105 days</span><h3>12-Session Deep Transform</h3><span class="sub">12 &times; 50-min sessions &middot; 25% off</span>
            <p>Consistent, unhurried therapeutic continuity for deeper inner work, giving you the safety, space, and sustained support needed for meaningful, lasting personal growth at your own pace.</p><a class="pkg-btn" href="{{ route('book', ['plan' => 'p12']) }}">Choose 12-Session Plan <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a></div>
        </div><div class="cta-row mt reveal" style="justify-content:center"><a class="btn btn-primary magnet" href="{{ route('therapists') }}">Explore Our Therapists <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a><a class="btn btn-ghost magnet" href="{{ route('book') }}">Book a Session</a></div>
      </div>
    </section>
    <section class="bg-sand sheet " id="policies">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Good to know before you book</span>
          <h2>Client <em>policies</em></h2>
        </div><div class="pg-grid c2"><div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-chat" /></svg></span><h3>Centralized 15-Minute Discovery Call</h3><p>Not sure which therapist fits best? Book a standalone 15-minute call with our Clinical Lead or Counselling Psychologist to ask questions about therapy and get matched cleanly (standalone fee; not adjusted against future sessions).</p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-screen" /></svg></span><h3>50-minute online sessions (video or audio)</h3><p>All standard sessions are 50 minutes via private link. Package sessions can be scheduled one slot at a time at your own pace within validity (45 / 75 / 105 days).</p></div>
          <div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-clock" /></svg></span><h3>24-hour reschedule &amp; cancellation policy</h3><p>Reschedule or cancel free of charge up to 24 hours before your slot; cancellations within 24 hours or missed sessions without notice are charged in full.</p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-loop" /></svg></span><h3>Package refunds</h3><p>Unused sessions within validity (45 / 75 / 105 days) are refunded pro-rata after deducting completed sessions at standard single-session rates and a 5% gateway/administrative fee.</p></div></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="faq-grid"><div class="faq-side reveal"><span class="eyebrow">Packages, rescheduling &amp; refunds</span><h2>Fee questions, <em>answered</em></h2><div><a class="btn btn-ghost magnet" href="{{ route('faqs') }}">All FAQs</a></div></div><div class="reveal"><div class="faq-item open"><button class="faq-q" aria-expanded="true">If I buy a 4-, 8-, or 12-session package, do I have to schedule all dates at once?<i></i></button><div class="faq-a"><div><p>No, you stay in complete control of your schedule. Once you purchase a package, you can book your sessions one slot at a time at your own pace within the validity window (45 days for 4-session, 75 days for 8-session, and 105 days for 12-session packages).</p></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">What is your cancellation, rescheduling, and refund policy?<i></i></button><div class="faq-a"><div><ul class="ticks" style="padding:0 60px 26px 0"><li><b>Free rescheduling:</b> Reschedule or cancel any session free of charge up to 24 hours before your scheduled time.</li><li><b>Late cancellations &amp; no-shows:</b> Cancellations within 24 hours of the session, or missed sessions without prior notice, are charged in full, as that clinical hour is reserved exclusively for you.</li><li><b>Package refunds:</b> Unused sessions within your package validity window (45 / 75 / 105 days) can be refunded pro-rata after deducting completed sessions at standard single-session rates and a 5% gateway/administrative fee.</li><li><b>Discovery Calls:</b> The 15-Minute Discovery Call fee is standalone and not adjusted against future sessions.</li></ul></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">How long is each therapy session?<i></i></button><div class="faq-a"><div><p>All standard individual and couples therapy sessions across our team are 50 minutes. Standalone Discovery Calls are 15 minutes.</p></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">How often should I take sessions, and how many will I need?<i></i></button><div class="faq-a"><div><p>Most clients start with weekly 50-minute sessions to build steady momentum and shift gradually to bi-weekly check-ins as they feel more grounded. Every journey is unique. Some people gain clarity in 4 to 8 sessions, while others choose longer-term support for deeper patterns.</p></div></div></div></div></div>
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
            <a class="btn-line" href="https://wa.me/919619407870?text=Hi%20HealTalks%2C%20I%20have%20a%20question%20about%20starting%20therapy." target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.2a9.7 9.7 0 0 0-8.4 14.6L2.3 21.7l5-1.3A9.7 9.7 0 1 0 12 2.2zm0 17.7a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 19.9zm4.4-6c-.2-.1-1.4-.7-1.7-.8-.2-.1-.4-.1-.5.1l-.8.9c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-3.2-2.8c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.6.3 2.7 2.7 0 0 0-.9 2c0 1.2.9 2.3 1 2.5.1.2 1.7 2.6 4.2 3.7 1.6.7 2.2.7 3 .6.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.5-.3z"/></svg>Reach Out via WhatsApp</a>
          </div>
          <p class="final-ready">We are here for you, whenever you are ready.</p>
        </div>
      </div>
    </section>


  </main>
@endsection
