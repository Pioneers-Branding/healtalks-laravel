@extends('layouts.site', [
    'title' => 'Your First Session | What to Expect at HealTalks',
    'description' => 'What to expect in your first therapy session at HealTalks: a safe, unhurried 50 minutes of exploration and goal setting, with answers to common worries.',
])

@section('content')
  <main id="top">
    <section class="page-hero has-art">
      <div class="wrap">
        <div class="hero-copy">
        <span class="eyebrow">Your first session</span>
        <h1>You don't need to have <em>everything figured out</em></h1>
        <p class="lead">Your first session is a safe, unhurried space focused on exploration and collaborative goal setting. Here is exactly what to expect, and answers to the worries most people have before they begin.</p>
        <div class="hero-facts"><span>50 minutes</span><span>Video or audio-only</span><span>20% off with WELCOME20</span></div>
        </div>
        <div class="hero-art"><img src="{{ asset('assets/img/hero-first.webp') }}" alt="A door standing open to a sunlit room" width="1168" height="880"></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="split">
          <div class="stick reveal"><span class="eyebrow">What actually happens</span><h2>A gentle <em>first conversation</em></h2><p class="lead">No script, no test, no pressure. Just a calm space, and a psychologist who is there to understand.</p><div class="cta-row"><a class="btn btn-primary magnet" href="{{ route('therapists') }}">Choose a therapist <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a></div><div class="stick-art"><img src="{{ asset('assets/img/sec-first.webp') }}" alt="Two cups of chai on a low table between floor cushions" loading="lazy" width="1168" height="880"></div></div>
          <div class="nsteps">
            <div class="nstep reveal"><div><h3>You arrive as you are</h3><p>Join through the secure, private link sent before your appointment, by video or audio-only, from wherever you feel comfortable.</p></div></div>
            <div class="nstep reveal"><div><h3>You share what brings you here</h3><p>Start anywhere. Your therapist will gently guide the conversation at whatever pace feels comfortable, so you feel heard without judgment.</p></div></div>
            <div class="nstep reveal"><div><h3>You set goals together</h3><p>Session 1 is about exploration and collaborative goal setting, clarifying what you hope to work toward, in plain words.</p></div></div>
            <div class="nstep reveal"><div><h3>You decide what comes next</h3><p>Most clients start weekly and shift to bi-weekly check-ins as they feel more grounded. You are never locked in, and there are no auto-renewals.</p></div></div>
          </div>
        </div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Before you begin</span>
          <h2>Ten worries people have, <em>and the honest answers</em></h2>
          <p class="lead">Almost everyone feels some of these before booking. None of them mean therapy is not for you.</p>
        </div><div class="pg-grid c2"><div class="card reveal" style="--d:0.00s"><h3>“Will I be judged or lectured?”</h3><p>No. Your therapist is there to listen, not to criticize your choices. You don't have to pretend you're okay here.</p></div><div class="card reveal" style="--d:0.08s"><h3>“What if my family finds out?”</h3><p>Sessions are confidential and never recorded. Nothing is shared with your family, employer or HR, and you can choose an audio-only session for privacy at home.</p></div><div class="card reveal" style="--d:0.00s"><h3>“What if it gets too painful, too fast?”</h3><p>You set the pace. The first session is gentle exploration and goal setting. Nobody will push you to relive painful memories before you are ready.</p></div><div class="card reveal" style="--d:0.08s"><h3>“Will I be labelled or put on medication?”</h3><p>Seeking therapy does not mean something is permanently "wrong" with you. Psychologists do not prescribe medication; we work through talk therapy and practical tools.</p></div><div class="card reveal" style="--d:0.00s"><h3>“Will the therapist take sides?”</h3><p>In couples and family work, your therapist remains completely neutral and creates a balanced, structured space for everyone to be heard.</p></div><div class="card reveal" style="--d:0.08s"><h3>“Will they understand Indian families?”</h3><p>Yes. Our therapists work every day with family and cultural pressures here in India: parental guilt, marriage expectations, and boundary struggles.</p></div><div class="card reveal" style="--d:0.00s"><h3>“What if I don't know what to say?”</h3><p>You don't need a script. Crying, long pauses and "I don't know where to start" are all welcome. Your therapist will gently guide the conversation.</p></div><div class="card reveal" style="--d:0.08s"><h3>“What if we don't click and I've wasted money?”</h3><p>Read each therapist's real bio and approach first, try a 15-minute Discovery Call to get matched, or take 20% off your first session with WELCOME20.</p></div><div class="card reveal" style="--d:0.00s"><h3>“Will I be told to cut off my family?”</h3><p>No. Most people want healthier boundaries, not to abandon the people they love. We help you protect your peace while honoring your relationships.</p></div><div class="card reveal" style="--d:0.08s"><h3>“Am I signing up for endless sessions?”</h3><p>There are no lock-ins and no auto-renewals. Some people gain clarity in 4 to 8 sessions; others choose longer-term support. It is always your decision.</p></div></div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="split even" style="align-items:center">
          <div class="card peach-card reveal"><span class="label">A small checklist</span><h3>To feel ready on the day</h3><ul class="ticks"><li>Find a quiet spot where you can speak freely.</li><li>Keep earphones handy for extra privacy.</li><li>Join a couple of minutes early to settle in.</li><li>Keep water nearby. That's it, nothing to prepare.</li></ul></div>
          <div class="reveal" style="display:grid;gap:18px"><span class="eyebrow">Still unsure?</span><h2>Ask us first, <em>in 15 minutes</em></h2><p class="lead">A standalone 15-minute Discovery Call with our Clinical Lead or Counselling Psychologist lets you ask questions about therapy and get matched cleanly.</p><div class="cta-row"><a class="btn btn-primary magnet" href="{{ route('book', ['t' => 'discovery']) }}">Book a 15-Min Discovery Call</a><a class="btn btn-ghost magnet" href="{{ route('faqs') }}">Read the FAQs</a></div></div>
        </div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="offer reveal">
          <div><b>20% off your first session</b><p>Use code <code>WELCOME20</code> at checkout. Valid once per new client, on a single session.</p></div>
          <a class="btn btn-primary magnet" href="{{ route('therapists') }}">Meet Our Team <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a>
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
            <a class="btn-line" href="https://wa.me/919619407870?text=Hi%20HealTalks%2C%20I%20have%20a%20question%20about%20starting%20therapy." target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.2a9.7 9.7 0 0 0-8.4 14.6L2.3 21.7l5-1.3A9.7 9.7 0 1 0 12 2.2zm0 17.7a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 19.9zm4.4-6c-.2-.1-1.4-.7-1.7-.8-.2-.1-.4-.1-.5.1l-.8.9c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-3.2-2.8c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.6.3 2.7 2.7 0 0 0-.9 2c0 1.2.9 2.3 1 2.5.1.2 1.7 2.6 4.2 3.7 1.6.7 2.2.7 3 .6.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.5-.3z"/></svg>Reach Out via WhatsApp</a>
          </div>
          <p class="final-ready">We are here for you, whenever you are ready.</p>
        </div>
      </div>
    </section>


  </main>
@endsection
