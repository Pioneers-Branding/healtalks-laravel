@extends('layouts.site', [
    'title' => 'Dr. Saachi Arora | Founder & Clinical Lead, HealTalks',
    'description' => 'Meet Dr. Saachi Arora, PhD, M.Phil, RCI-registered clinical psychologist (CRR-A72541), founder of HealTalks. 9 years of clinical practice and 5,000+ therapy sessions.',
])

@section('content')
  <main id="top">
    <section class="page-hero">
      <div class="wrap">
        <span class="eyebrow">Meet our founder &amp; clinical lead</span>
        <h1>Dr. <em>Saachi Arora</em></h1>
        <p class="lead">PhD, M.Phil &middot; RCI-Registered Clinical Psychologist (CRR-A72541) &middot; Founder, HealTalks &amp; Therapy By Saachi</p>
        <div class="cta-row"><a class="btn btn-primary magnet" href="{{ route('book', ['t' => 'saachi-arora']) }}">Book with Dr. Saachi <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a><a class="btn btn-glass magnet" href="{{ route('therapist', 'saachi-arora') }}">View profile</a></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="split">
          <div class="stick reveal">
            <div class="prof-photo"><img src="{{ asset('assets/team/dr-saachi-arora.webp') }}" alt="Dr. Saachi Arora, Founder and Clinical Lead of HealTalks"></div>
          </div>
          <div class="prose reveal">
            <span class="eyebrow">My story &amp; why I started HealTalks</span>
            <h2>One safe space, for <em>everyone</em></h2>
            <p>Starting therapy often comes with quiet hesitation: the fear of being judged, the worry of not being understood, or simply not knowing where to begin. Having worked closely with <b>over 1,000 clients across 9 years of clinical practice since 2018</b>, I founded <b>HealTalks</b> with a simple, deeply held belief:</p>
            <blockquote>Everyone deserves at least one safe, judgment-free space where they can drop the pressure of holding everything together and truly be heard.</blockquote>
            <p>Alongside my private clinical practice (<b>Therapy By Saachi</b>) and my work as a Consultant Clinical Psychologist across leading mental health organisations, my second passion has always been teaching. Over the years, I have <b>mentored more than 15,000 psychology students and early-career practitioners</b> and built an educational learning app designed to help emerging psychologists bridge the gap between textbook theory and compassionate, ethical client care.</p>
            <p>At HealTalks, I bring these two worlds together, personally vetting every therapist on our team, overseeing clinical ethics and peer supervision, and ensuring that every person who reaches out to us receives warm, grounded, psychologist-led support.</p>
          </div>
        </div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Clinical experience &amp; impact</span>
          <h2>Practice, teaching and <em>care at scale</em></h2>
        </div><div class="stats reveal">
          <div class="stat"><b>9 years</b><small>Clinical practice since 2018</small></div>
          <div class="stat"><b>5,000+</b><small>Therapy sessions conducted</small></div>
          <div class="stat"><b>1,000+</b><small>Clients supported</small></div>
          <div class="stat"><b>15,000+</b><small>Students &amp; early-career psychologists mentored</small></div>
        </div>
        <div class="pg-grid c2 mt">
          <div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-clock" /></svg></span><h3>9 years of clinical practice (since 2018)</h3><p>Extensive outpatient and online teletherapy experience across individual, couples, and family care.</p></div><div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-heart" /></svg></span><h3>1,000+ clients supported</h3><p>Helping individuals navigate complex emotional, relational, and behavioral challenges at their own pace.</p></div><div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-building" /></svg></span><h3>Consultant Clinical Psychologist</h3><p>Collaborated with multiple mental health organisations across India to deliver clinical care, assessments, and wellbeing programs.</p></div><div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-book" /></svg></span><h3>15,000+ students &amp; early-career psychologists mentored</h3><p>Educator, supervisor, and creator of an educational app dedicated to applied psychology training and clinical readiness.</p></div>
        </div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="split even">
          <div class="reveal" style="display:grid;gap:20px"><span class="eyebrow">Academic qualifications &amp; registration</span><h2>Doctoral training, <em>gold-medal</em> rigor</h2>
            <ul class="ticks"><li><b>Ph.D. in Psychology</b>, University of Delhi</li><li><b>M.Phil. in Clinical Psychology (Gold Medalist)</b>, Institute of Human Behaviour and Allied Sciences (IHBAS), University of Delhi</li><li><b>M.Sc. in Counselling &amp; Clinical Psychology</b>, Christ University</li><li><b>RCI-Registered Clinical Psychologist</b>, Rehabilitation Council of India (CRR-A72541)</li></ul></div>
          <div class="reveal" style="display:grid;gap:20px"><span class="eyebrow">Concerns I work with</span><h2>Where I can <em>help</em></h2>
            <ul class="ticks"><li><b>Anxiety, Overthinking &amp; OCD</b></li><li><b>Depression &amp; Persistent Low Mood</b></li><li><b>Trauma, Childhood Wounds &amp; Grief / Loss</b></li><li><b>Self-Confidence, Self-Worth &amp; Body Image Concerns</b></li><li><b>Relationship, Marital &amp; Family Dynamics</b></li><li><b>Workplace Burnout &amp; Major Life Transitions</b></li></ul></div>
        </div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Therapeutic approaches &amp; certifications</span>
          <h2>Integrative, collaborative, <em>tailored to you</em></h2>
          <p class="lead">Rather than relying on a single rigid method, my approach is integrative and collaborative, tailored thoughtfully to your unique emotional pace, history, and goals.</p>
        </div><div class="pg-grid c4"><div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-spark" /></svg></span><h3>Cognitive &amp; behavioral modalities</h3><p>Certified in Cognitive Behaviour Therapy (CBT), Rational Emotive Behaviour Therapy (REBT), and Dialectical Behaviour Therapy (DBT).</p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-shield" /></svg></span><h3>Trauma &amp; deeper emotional processing</h3><p>Certified in Eye Movement Desensitization and Reprocessing (EMDR), Trauma-Informed Care, and Clinical Hypnotherapy.</p></div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-users" /></svg></span><h3>Relational &amp; brief therapies</h3><p>Certified in Relationship &amp; Family Therapy, Emotionally Focused Therapy (EFT), and Solution-Focused Brief Therapy (SFBT).</p></div>
          <div class="card  reveal" style="--d:0.24s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-loop" /></svg></span><h3>Transactional Analysis</h3><p>Diploma in Transactional Analysis (TA). Also trained in Positive Psychology.</p></div></div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Collaborations &amp; institutional associations</span>
          <h2>Trusted by brands, platforms and <em>universities</em></h2>
          <p class="lead">Dr. Saachi Arora has collaborated with leading consumer wellness brands, mental health platforms, technology innovators, and academic institutions on wellbeing initiatives, expert sessions, and psychologist-led programs.</p>
        </div><div class="pg-grid c4"><div class="card reveal" style="--d:0.00s"><img class="collab-logo" src="{{ asset('assets/logos/university-of-delhi.png') }}" alt="" loading="lazy" onerror="this.remove()"><h3>University of Delhi</h3><p>Academic &amp; clinical research collaboration</p></div><div class="card reveal" style="--d:0.06s"><img class="collab-logo" src="{{ asset('assets/logos/fastandup.png') }}" alt="" loading="lazy" onerror="this.remove()"><h3>Fast&amp;Up</h3><p>Holistic wellbeing &amp; mental wellness initiatives</p></div><div class="card reveal" style="--d:0.12s"><img class="collab-logo" src="{{ asset('assets/logos/the-sleep-company.png') }}" alt="" loading="lazy" onerror="this.remove()"><h3>The Sleep Company (Sleep &amp; Co.)</h3><p>Sleep health, stress &amp; recovery awareness</p></div><div class="card reveal" style="--d:0.18s"><img class="collab-logo" src="{{ asset('assets/logos/miko.png') }}" alt="" loading="lazy" onerror="this.remove()"><h3>Miko</h3><p>Child-focused emotional &amp; behavioral insights</p></div><div class="card reveal" style="--d:0.00s"><img class="collab-logo" src="{{ asset('assets/logos/talk-to-emme.png') }}" alt="" loading="lazy" onerror="this.remove()"><h3>Talk to Emme</h3><p>Mental health &amp; wellbeing collaboration</p></div><div class="card reveal" style="--d:0.06s"><img class="collab-logo" src="{{ asset('assets/logos/parul-university.png') }}" alt="" loading="lazy" onerror="this.remove()"><h3>Parul University</h3><p>Training collaboration</p></div><div class="card reveal" style="--d:0.12s"><img class="collab-logo" src="{{ asset('assets/logos/st-xaviers-jaipur.png') }}" alt="" loading="lazy" onerror="this.remove()"><h3>St. Xavier's University, Jaipur</h3><p>Training collaboration</p></div><div class="card reveal" style="--d:0.18s"><img class="collab-logo" src="{{ asset('assets/logos/classplus.png') }}" alt="" loading="lazy" onerror="this.remove()"><h3>Classplus</h3><p>Education and mentorship</p></div></div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">In the room</span>
          <h2>A glimpse of <em>Dr. Saachi at work</em></h2>
        </div><div class="gallery reveal">
          <img src="{{ asset('assets/team/saachi-arora-office-3.webp') }}" alt="Dr. Saachi Arora at her desk" loading="lazy">
          <img src="{{ asset('assets/team/saachi-arora-office-1.webp') }}" alt="Dr. Saachi Arora in her consulting room" loading="lazy">
          <img src="{{ asset('assets/team/saachi-arora-office-2.webp') }}" alt="Dr. Saachi Arora working at her office" loading="lazy">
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
