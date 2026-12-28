@extends('layouts.site', [
    'title' => 'FAQs | Online Therapy Questions Answered | HealTalks',
    'description' => 'Answers to common questions about online therapy at HealTalks: choosing a therapist, session format, couples therapy, confidentiality, packages, cancellations and refunds.',
    'current' => 'faqs',
])

@section('content')
  <main id="top">
    <section class="page-hero has-art">
      <div class="wrap">
        <div class="hero-copy">
        <span class="eyebrow">FAQs</span>
        <h1>Frequently asked <em>questions</em></h1>
        <p class="lead">Getting started, session logistics, privacy, and booking policies, answered plainly.</p>
        
        </div>
        <div class="hero-art"><img src="{{ asset('assets/img/hero-faqs.webp') }}" alt="A reading corner with books and glasses" width="1168" height="880"></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="faq-grid"><div class="faq-side reveal"><span class="eyebrow">Part A</span><h2>Getting started &amp; choosing a therapist</h2></div><div class="reveal"><div class="faq-item open"><button class="faq-q" aria-expanded="true">How do I choose the right therapist if I'm not sure who fits me best?<i></i></button><div class="faq-a"><div><p>You can browse our therapists' profiles by qualification, experience, languages, and areas of focus. If you're unsure where to begin, book a standalone 15-Minute Discovery Call with our clinical lead or junior psychologist. We'll listen to what you're looking for, answer your questions about how therapy works, and recommend the best fit on our team.</p></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">Do I need to prepare anything or know what to say in my first session?<i></i></button><div class="faq-a"><div><p>Not at all. You don't need a script or have everything figured out. Your first session is a safe, unhurried space focused on exploration and collaborative goal setting. Your therapist will gently guide the conversation at whatever pace feels comfortable.</p></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">How often should I take sessions, and how many will I need?<i></i></button><div class="faq-a"><div><p>Most clients start with weekly 50-minute sessions to build steady momentum and shift gradually to bi-weekly check-ins as they feel more grounded. Every journey is unique. Some people gain clarity in 4 to 8 sessions, while others choose longer-term support for deeper patterns.</p></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">Is online therapy really as effective as meeting in person?<i></i></button><div class="faq-a"><div><p>Yes. Clinical research consistently shows that online video therapy is just as effective as in-person therapy for anxiety, low mood, burnout, and relationship concerns, with the added comfort of speaking from your own safe space and zero commute stress.</p></div></div></div></div></div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="faq-grid"><div class="faq-side reveal"><span class="eyebrow">Part B</span><h2>Session format, couples &amp; practical logistics</h2></div><div class="reveal"><div class="faq-item"><button class="faq-q" aria-expanded="false">How do online sessions work? Do I have to be on video?<i></i></button><div class="faq-a"><div><p>All sessions take place online via a secure, private link sent before your appointment. While video sessions help build stronger connection, you are welcome to choose an audio-only session if being on camera feels uncomfortable or if you need extra privacy at home.</p></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">How long is each therapy session?<i></i></button><div class="faq-a"><div><p>All standard individual and couples therapy sessions across our team are 50 minutes. Standalone Discovery Calls are 15 minutes.</p></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">How does online couples therapy work? Do both partners join from the same screen?<i></i></button><div class="faq-a"><div><p>Both partners can join either from the same screen in one room or from two separate devices and locations. Your therapist remains completely neutral and creates a balanced, structured space for both partners to be heard without taking sides.</p></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">What if my internet disconnects or gets interrupted mid-session?<i></i></button><div class="faq-a"><div><p>If a technical disruption occurs on your end or your therapist's end, your therapist will reconnect via phone/audio or reschedule the remaining time so you never lose out on your 50-minute session.</p></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">What is the minimum age to book therapy at HealTalks?<i></i></button><div class="faq-a"><div><p>Individual online therapy is available for adults aged 18 and above. For adolescents aged 14–17, sessions require written parental/guardian consent and an initial parent-therapist intake consultation.</p></div></div></div></div></div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="faq-grid"><div class="faq-side reveal"><span class="eyebrow">Part C</span><h2>Privacy, safety &amp; clinical boundaries</h2></div><div class="reveal"><div class="faq-item"><button class="faq-q" aria-expanded="false">Are my sessions and personal details completely confidential?<i></i></button><div class="faq-a"><div><p>Yes, 100%. HealTalks follows strict RCI ethical guidelines and Indian DPDP privacy standards. Sessions are never recorded, your clinical notes remain strictly confidential with your therapist, and no information is ever shared with your family, employer, or HR. (The only legal/ethical exceptions to confidentiality are immediate risk of serious harm to yourself or others, or mandatory reporting required by law.)</p></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">Can I reach out to my therapist between sessions or in an emergency?<i></i></button><div class="faq-a"><div><p>To maintain healthy therapeutic boundaries, clinical conversations happen during scheduled 50-minute sessions rather than via personal WhatsApp/text messaging. Because HealTalks is a non-emergency outpatient platform, if you or someone you know is in immediate distress or experiencing thoughts of self-harm, please call Tele-MANAS (Government of India 24×7 Helpline) at <a class="textlink" href="tel:14416">14416</a> or <a class="textlink" href="tel:18008914416">1-800-891-4416</a>, or visit your nearest hospital emergency room.</p></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">Do psychologists at HealTalks prescribe medication?<i></i></button><div class="faq-a"><div><p>No, counselling and clinical psychologists focus on talk therapy, evidence-based psychological tools, and emotional support. If a psychiatric evaluation for medication is ever helpful, your therapist will discuss it openly with you and guide you toward appropriate medical care.</p></div></div></div></div></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="faq-grid"><div class="faq-side reveal"><span class="eyebrow">Part D</span><h2>Packages, rescheduling &amp; refunds</h2></div><div class="reveal"><div class="faq-item"><button class="faq-q" aria-expanded="false">If I buy a 4-, 8-, or 12-session package, do I have to schedule all dates at once?<i></i></button><div class="faq-a"><div><p>No, you stay in complete control of your schedule. Once you purchase a package, you can book your sessions one slot at a time at your own pace within the validity window (45 days for 4-session, 75 days for 8-session, and 105 days for 12-session packages).</p></div></div></div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">What is your cancellation, rescheduling, and refund policy?<i></i></button><div class="faq-a"><div><ul class="ticks" style="padding:0 60px 26px 0"><li><b>Free rescheduling:</b> Reschedule or cancel any session free of charge up to 24 hours before your scheduled time.</li><li><b>Late cancellations &amp; no-shows:</b> Cancellations within 24 hours of the session, or missed sessions without prior notice, are charged in full, as that clinical hour is reserved exclusively for you.</li><li><b>Package refunds:</b> Unused sessions within your package validity window (45 / 75 / 105 days) can be refunded pro-rata after deducting completed sessions at standard single-session rates and a 5% gateway/administrative fee.</li><li><b>Discovery Calls:</b> The 15-Minute Discovery Call fee is standalone and not adjusted against future sessions.</li></ul></div></div></div></div></div>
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
