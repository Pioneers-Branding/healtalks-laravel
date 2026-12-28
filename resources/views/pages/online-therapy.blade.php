@extends('layouts.site', [
    'title' => 'How Online Therapy Works | HealTalks',
    'description' => 'How online therapy works at HealTalks: choose a therapist, pick a slot, and join a secure 50-minute video or audio-only session from anywhere in India.',
    'current' => 'online-therapy',
])

@section('content')
  <main id="top">
    <section class="page-hero has-art">
      <div class="wrap">
        <div class="hero-copy">
        <span class="eyebrow">How online therapy works</span>
        <h1>From first click to <em>first session</em></h1>
        <p class="lead">Four calm steps. No long forms, no pressure, and you stay in control of your pace the whole way.</p>
        <div class="hero-facts"><span>100% Online across India</span><span>Confidential 50 Minute Sessions</span><span>Video or Audio-Only</span></div>
        </div>
        <div class="hero-art"><img src="{{ asset('assets/img/hero-online.webp') }}" alt="A phone and earbuds set up for an online session" width="1168" height="880"></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="split">
          <div class="stick reveal"><span class="eyebrow">Step by step</span><h2>What happens <em>and when</em></h2><p class="lead">Every plan starts with understanding, and is reviewed as you grow. You always know what comes next.</p><div class="cta-row"><a class="btn btn-primary magnet" href="{{ route('book') }}">Book a Session <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a></div><div class="stick-art"><img src="{{ asset('assets/img/sec-online.webp') }}" alt="A balcony chair with a tablet and earphones at dusk" loading="lazy" width="1168" height="880"></div></div>
          <div class="nsteps">
            <div class="nstep reveal"><div><h3>Choose your therapist</h3><p>Browse our therapists' profiles by qualification, experience, languages, and areas of focus. Unsure where to begin? Book a standalone 15-Minute Discovery Call with our clinical lead or counselling psychologist and we will recommend the best fit.</p><p style="margin-top:8px"><a class="textlink" href="{{ route('therapists') }}">Meet our team</a></p></div></div>
            <div class="nstep reveal"><div><h3>Pick a session and a slot</h3><p>Choose a single 50-minute session or a 4-, 8- or 12-session package, {{ config('healtalks.online_payments') ? 'pick the time that suits you, and pay securely online.' : 'and pick the time that suits you.' }} There are zero hidden charges and no auto-renewals.</p><p style="margin-top:8px"><a class="textlink" href="{{ route('fees') }}">See fees and policies</a></p></div></div>
            <div class="nstep reveal"><div><h3>Join from your own safe space</h3><p>A secure, private link is sent before your appointment. Join by video, or choose an audio-only session if being on camera feels uncomfortable or you need extra privacy at home.</p></div></div>
            <div class="nstep reveal"><div><h3>Continue at your pace</h3><p>Most clients start with weekly 50-minute sessions to build steady momentum and shift gradually to bi-weekly check-ins as they feel more grounded. Package sessions are booked one slot at a time within the validity window.</p></div></div>
          </div>
        </div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">The practical details</span>
          <h2>Everything you might <em>wonder about</em></h2>
        </div><div class="pg-grid c3"><div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-screen" /></svg></span><h3>Video or audio-only</h3><p>Video helps build a stronger connection, but you are welcome to choose audio-only if being on camera feels uncomfortable or you need extra privacy at home.</p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-clock" /></svg></span><h3>Always 50 minutes</h3><p>All standard individual and couples therapy sessions across our team are 50 minutes. Standalone Discovery Calls are 15 minutes.</p></div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-users" /></svg></span><h3>Couples can join together or apart</h3><p>Both partners can join from the same screen in one room or from two separate devices and locations. Your therapist remains completely neutral.</p></div>
          <div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-phone2" /></svg></span><h3>If the internet drops</h3><p>Your therapist will reconnect via phone or audio, or reschedule the remaining time, so you never lose out on your 50-minute session.</p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-family" /></svg></span><h3>Who can book</h3><p>Adults aged 18 and above. For adolescents aged 14–17, sessions require written parental or guardian consent and an initial parent-therapist intake consultation.</p></div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-chat" /></svg></span><h3>Between sessions</h3><p>Clinical conversations happen during scheduled sessions rather than over personal WhatsApp or text, to keep healthy therapeutic boundaries.</p></div></div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="split even" style="align-items:center">
          <div class="reveal" style="display:grid;gap:18px"><span class="eyebrow">Does it work?</span><h2>Is online therapy as effective as <em>meeting in person?</em></h2>
            <p class="lead">Yes. Clinical research consistently shows that online video therapy is just as effective as in-person therapy for anxiety, low mood, burnout, and relationship concerns, with the added comfort of speaking from your own safe space and zero commute stress.</p></div>
          <div class="card reveal"><span class="label">Before your session</span><h3>A few things that help</h3><ul class="ticks"><li>A quiet spot where you can speak freely. A parked car or a walk with earphones works too.</li><li>A phone, tablet or laptop with a steady connection.</li><li>Earphones, if you would like extra privacy.</li><li>Nothing prepared. You don't need a script.</li></ul><p><a class="textlink" href="{{ route('first-session') }}">What your first session is like</a></p></div>
        </div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="head center reveal">
          <span class="eyebrow">Private by design</span>
          <h2>Your sessions <em>stay yours</em></h2>
        </div><div class="pg-grid c3"><div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-shield" /></svg></span><h3>Never recorded</h3><p>Strict non-recording rules across all video and audio sessions.</p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-book" /></svg></span><h3>RCI ethics + DPDP privacy</h3><p>Your clinical notes remain strictly confidential with your therapist.</p></div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-heart" /></svg></span><h3>Nothing shared</h3><p>No information is ever shared with your family, employer, or HR.</p></div></div><p class="center mt reveal"><a class="textlink" href="{{ route('privacy') }}">Read how we protect your privacy</a></p>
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
