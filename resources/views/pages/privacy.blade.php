@extends('layouts.site', [
    'title' => 'Privacy and Confidentiality | HealTalks',
    'description' => 'How HealTalks protects your privacy: sessions are never recorded, notes stay with your therapist, and nothing is shared with family, employers or HR. RCI ethics and DPDP standards.',
])

@section('content')
  <main id="top">
    <section class="page-hero has-art">
      <div class="wrap">
        <div class="hero-copy">
        <span class="eyebrow">Privacy and confidentiality</span>
        <h1>What you share here <em>stays here</em></h1>
        <p class="lead">HealTalks follows strict RCI ethical guidelines and Indian DPDP privacy standards. This page explains, in plain words, how we protect your sessions and your personal details.</p>
        <div class="hero-facts"><span>Zero recording</span><span>RCI ethics</span><span>DPDP privacy standards</span></div>
        </div>
        <div class="hero-art"><img src="{{ asset('assets/img/hero-privacy.webp') }}" alt="A closed journal with a small brass key" width="1168" height="880"></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Our confidentiality promise</span>
          <h2>Six commitments, <em>without exception</em></h2>
        </div><div class="pg-grid c3"><div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-shield" /></svg></span><h3>Sessions are never recorded</h3><p>Strict non-recording rules apply across all video and audio sessions.</p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-book" /></svg></span><h3>Notes stay with your therapist</h3><p>Your clinical notes remain strictly confidential with your therapist.</p></div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-heart" /></svg></span><h3>Nothing goes to family, employer or HR</h3><p>No information is ever shared with your family, your employer, or HR.</p></div>
          <div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-phone2" /></svg></span><h3>Audio-only is always an option</h3><p>Choose an audio-only session if being on camera feels uncomfortable or you need extra privacy at home.</p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-spark" /></svg></span><h3>Informed consent comes first</h3><p>Every engagement follows informed consent, and a DPDP consent step is part of checkout.</p></div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-pulse" /></svg></span><h3>Your check-in is anonymous</h3><p>The 2-minute wellbeing check-in needs no name, phone number, or email, and your reflection is not stored.</p></div></div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="split even">
          <div class="reveal" style="display:grid;gap:18px"><span class="eyebrow">The limits of confidentiality</span><h2>The only <em>exceptions</em></h2>
            <p class="lead">Confidentiality is the foundation of therapy. There are only two legal and ethical exceptions, and your therapist will explain them before you begin.</p>
            <ul class="ticks"><li><b>Immediate risk of serious harm</b> to yourself or others.</li><li><b>Mandatory reporting</b> required by law.</li></ul></div>
          <div class="reveal" style="display:grid;gap:18px"><span class="eyebrow">Therapeutic boundaries</span><h2>Between <em>sessions</em></h2>
            <p class="lead">To maintain healthy therapeutic boundaries, clinical conversations happen during scheduled 50-minute sessions rather than via personal WhatsApp or text messaging.</p>
            <p class="lead">HealTalks is a non-emergency outpatient platform. In an emergency, please use the crisis numbers below.</p></div>
        </div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">For workplaces</span>
          <h2>Strict HR privacy, <em>by design</em></h2>
          <p class="lead">If your employer offers HealTalks sessions as a wellbeing benefit, your privacy is protected in exactly the same way.</p>
        </div><div class="pg-grid c3"><div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-users" /></svg></span><h3>No names</h3><p>HR receives zero individual names of employees who use therapy allowances.</p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-shield" /></svg></span><h3>No clinical data</h3><p>What you discuss in your sessions is never reported back to your employer.</p></div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-chart" /></svg></span><h3>Anonymised insights only</h3><p>Organisations see only anonymised, aggregate wellbeing insights.</p></div></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="split even" style="align-items:center">
          <div class="reveal" style="display:grid;gap:18px"><span class="eyebrow">Who we are</span><h2>The people <em>responsible</em></h2>
            <p class="lead">HealTalks is operated by S &amp; R Healtalks Psychological Services LLP. Clinical governance, therapist vetting and peer supervision are personally overseen by Dr. Saachi Arora, RCI-Registered Clinical Psychologist (CRR-A72541).</p>
            <p class="lead">Questions about your privacy or your data? Write to <a class="textlink" href="mailto:hello@healtalks.co">hello@healtalks.co</a>.</p>
            <div class="cta-row"><a class="btn btn-primary magnet" href="{{ route('privacy-policy') }}">Read the full Privacy Policy</a><a class="btn btn-ghost magnet" href="{{ route('contact') }}">Contact us</a><a class="btn btn-ghost magnet" href="{{ route('faqs') }}">Read the FAQs</a></div></div>
          <div><div class="crisis reveal">
          <span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-phone" /></svg></span>
          <div><b>Need help right now?</b><p>HealTalks is a non-emergency service. Tele-MANAS is the Government of India's free 24&times;7 mental health helpline.</p></div>
          <div class="nums"><a class="btn btn-primary" href="tel:14416">Call 14416</a><a class="btn btn-ghost" href="tel:18008914416">1-800-891-4416</a></div>
        </div></div>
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
