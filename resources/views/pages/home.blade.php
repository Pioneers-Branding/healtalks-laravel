@extends('layouts.site', [
    'title' => 'HealTalks | Warm, Confidential Online Therapy Across India',
    'description' => 'Psychologist-led online therapy for individuals and couples across India. Vetted therapists, 50-minute sessions from ₹1,499, led by RCI-registered clinical psychologist Dr. Saachi Arora.',
    'loader' => true,
    'interactive' => true,
])

@section('content')
  <main id="top">
    <!-- ================= HERO ================= -->
    <section class="hero" id="hero">
      <div class="hero-media" id="heroMedia">
        <video id="heroVideo" autoplay muted loop playsinline preload="auto" poster="{{ asset('assets/img/listen-a1.webp') }}">
          <source src="{{ asset('assets/video/a1-when-panic-rises.mp4') }}" type="video/mp4">
        </video>
      </div>


      <div class="hero-body" id="heroBody">
        <div class="wrap hero-inner">
          <h1><span id="heroLine">Warm, ethical care for every</span><span class="rot" id="rot"
              aria-hidden="true"><em>individual.</em><em>mind.</em><em>circle.</em><em>team.</em></span><span
              class="sr"> individual, across India.</span></h1>

          <div class="cta-row fade-up" style="animation-delay:2.05s">
            <a class="btn btn-primary magnet" href="{{ route('book') }}">Book a Session <svg class="ic">
                <use href="#i-arrow" />
              </svg></a>
            <a class="btn btn-glass magnet" href="{{ route('therapists') }}">Meet Our Team</a>
            <a class="btn btn-aqua magnet" href="#check-in">Take the 2 Minute Wellbeing Check In</a>
          </div>
        </div>
      </div>

      <button class="vid-toggle" id="vidToggle" aria-label="Pause background video"></button>
    </section>


    <!-- ================= MISSION / ABOUT ================= -->
    <section class="mission" id="mission">
      <div class="wrap">
        <span class="eyebrow reveal">About HealTalks</span>
        <p class="statement" id="statement">A psychologist led space making <em>mental health care</em>
          accessible, confidential, and stigma free across India</p>
        <p class="mission-sub reveal">We offer ethical, compassionate, and nonjudgmental mental health care led by
          qualified therapists, giving individuals, couples, and families a safe space to feel genuinely heard. Beyond
          1-on-1 therapy, we partner with organisations through tailored Employee Assistance Programs (EAPs) to build
          healthier workplaces, and mentor the next generation of psychologists through hands-on clinical training.</p>
        <div class="m-grid">
          <div class="m-tile t-teal tilt reveal">
            <h3>Clinical Integrity</h3><small>Every therapist is vetted for academic rigor, ethical boundaries, and
              evidence-based practice.</small>
          </div>
          <div class="m-tile tilt reveal" style="--d:.08s">
            <h3>Warm &amp; Non-Judgmental</h3><small>A safe space to share without fear of judgment.</small>
          </div>
          <div class="m-tile t-orange tilt reveal" style="--d:.16s">
            <h3>Strict Privacy (DPDP)</h3><small>Session records and client identities stay strictly confidential under
              RCI ethics and DPDP standards.</small>
          </div>
        </div>
        <div class="cta-row m-cta reveal">
          <a class="btn btn-ghost magnet" href="{{ route('about') }}">About HealTalks</a>
          <a class="btn btn-primary magnet" href="{{ route('book') }}">Book a Session <svg class="ic">
              <use href="#i-arrow" />
            </svg></a>
        </div>
      </div>
    </section>

    <div class="bigtext" id="bigtext" aria-hidden="true">
      <div class="bt-row">
        <div class="bt-track"><span class="bt-set"><b>Feel heard</b><i>✺</i><b>Feel understood</b><i>✺</i><b>Feel
              better</b><i>✺</i><b>Feel heard</b><i>✺</i><b>Feel understood</b><i>✺</i><b>Feel
              better</b><i>✺</i></span><span class="bt-set"><b>Feel heard</b><i>✺</i><b>Feel
              understood</b><i>✺</i><b>Feel better</b><i>✺</i><b>Feel heard</b><i>✺</i><b>Feel
              understood</b><i>✺</i><b>Feel better</b><i>✺</i></span></div>
      </div>
      <div class="bt-row outline">
        <div class="bt-track"><span class="bt-set"><b>Space to heal</b><i>✺</i><b>Every age</b><i>✺</i><b>Every
              family</b><i>✺</i><b>Space to heal</b><i>✺</i><b>Every age</b><i>✺</i><b>Every
              family</b><i>✺</i></span><span class="bt-set"><b>Space to heal</b><i>✺</i><b>Every
              age</b><i>✺</i><b>Every family</b><i>✺</i><b>Space to heal</b><i>✺</i><b>Every age</b><i>✺</i><b>Every
              family</b><i>✺</i></span></div>
      </div>
    </div>


    <!-- ================= SERVICES ================= -->
    <section class="services sheet" id="services">
      <div class="wrap">
        <div class="head reveal">
          <span class="eyebrow">Our core services &amp; programs</span>
          <h2>Personal &amp; community care, <em>training</em> and corporate wellbeing</h2>
          <p class="lead">100% online teletherapy, facilitated support groups, applied clinical mentorship, and
            workplace
            wellbeing programs across India.</p>
        </div>
        <div class="svc">
          <div class="svc-list" id="svcList">
            <a class="svc-row on" href="{{ route('services') }}#therapy"><span class="n">01</span>
              <div>
                <h3>Individual, Couples, and Family Therapy</h3>
                <div class="more">
                  <div>
                    <p>Reaching out for support takes courage, and you deserve care that is thoughtful, ethical, and
                      grounded in evidence. Connect with a qualified therapist over video or audio to work at your own
                      pace. Individual therapy offers a space to work through emotional distress, understand recurring
                      patterns, and build healthier ways of coping. Couples therapy helps strengthen communication,
                      rebuild trust, and deepen connection, while family therapy supports you in working through
                      conflict, understanding dynamics, and building healthier bonds. Sessions start at ₹1,499 with 20%
                      off your first session.</p>
                    <div class="tags">
                      <span>Starts at ₹1,499</span><span>WELCOME20: 20% off 1st session</span><span>15-min discovery
                        call</span><span>4, 8 &amp; 12-session plans</span>
                    </div><span class="svc-cue">View service details &rarr;</span><img src="{{ asset('assets/img/adult.webp') }}" alt="1-on-1 and couples online teletherapy" loading="lazy">
                  </div>
                </div>
              </div><span class="go"><svg class="ic">
                  <use href="#i-arrow" />
                </svg></span>
            </a>
            <a class="svc-row" href="{{ route('services') }}#groups"><span class="n">02</span>
              <div>
                <h3>Facilitated Support Groups</h3>
                <div class="more">
                  <div>
                    <p>Small, therapist-led online circles (6–10 people) designed for honest conversation and shared
                      healing. Each 60-minute weekly session gives you a confidential, structured space to connect with
                      others navigating similar life challenges, so you do not have to carry it alone.</p>
                    <div class="tags"><span>6–10 participants</span><span>60-min weekly sessions</span><span>Safe
                        space</span><span>Shared healing</span></div><span class="svc-cue">View service details &rarr;</span><img src="{{ asset('assets/img/listen-p1.webp') }}"
                      alt="Facilitated online support groups" loading="lazy">
                  </div>
                </div>
              </div><span class="go"><svg class="ic">
                  <use href="#i-arrow" />
                </svg></span>
            </a>
            <a class="svc-row" href="{{ route('services') }}#training"><span class="n">03</span>
              <div>
                <h3>Clinical Training &amp; Mentorship</h3>
                <div class="more">
                  <div>
                    <p>Practical trainings, internships, and supervision for B.A., M.A., and M.Sc. psychology students
                      and early-career therapists. We help you move from classroom theory to the therapy room with
                      real-world case formulation, intake skills, and steady guidance so you can grow as a mental
                      health professional.</p>
                    <div class="tags"><span>Case Formulation</span><span>Supervised Practice</span><span>Trainings
                        &amp; Internships</span><span>Career Readiness</span></div><span class="svc-cue">View service details &rarr;</span><img src="{{ asset('assets/img/workshop.webp') }}"
                      alt="Clinical training and mentorship" loading="lazy">
                  </div>
                </div>
              </div><span class="go"><svg class="ic">
                  <use href="#i-arrow" />
                </svg></span>
            </a>
            <a class="svc-row" href="{{ route('services') }}#corporate"><span class="n">04</span>
              <div>
                <h3>Corporate Wellbeing &amp; Employee Assistance Programs (EAP)</h3>
                <div class="more">
                  <div>
                    <p>Thoughtful mental health support and Employee Assistance Programs (EAPs) for startups and
                      growing organisations. From live interactive workshops to confidential therapy credits, we make
                      it easy for employees to get care with strict privacy so employers never see who uses the
                      service.</p>
                    <div class="tags"><span>Employee Assistance Programs (EAP)</span><span>60–90 min live
                        workshops</span><span>Shared 1-on-1 credits</span><span>Strict HR
                        privacy</span><span>Anonymised insights</span></div><span class="svc-cue">View service details &rarr;</span><img src="{{ asset('assets/img/corporate.webp') }}"
                      alt="Corporate wellbeing and Employee Assistance Programs" loading="lazy">
                  </div>
                </div>
              </div><span class="go"><svg class="ic">
                  <use href="#i-arrow" />
                </svg></span>
            </a>
          </div>
          <div class="svc-stage reveal" id="svcStage" aria-hidden="true">
            <img class="on" src="{{ asset('assets/img/adult.webp') }}" alt=""><img src="{{ asset('assets/img/listen-p1.webp') }}" alt=""
              loading="lazy"><img src="{{ asset('assets/img/workshop.webp') }}" alt="" loading="lazy"><img
              src="{{ asset('assets/img/corporate.webp') }}" alt="" loading="lazy">
            <span id="svcTag">01 / 04</span>
          </div>
        </div>
        @include('partials.concerns')
      </div>
    </section>


    <!-- ================= FEES & PACKAGES ================= -->
    <section class="bg-sand sheet" id="fees">
      <div class="wrap">
        <div class="head center reveal">
          <span class="eyebrow">Transparent fees</span>
          <h2>Therapy from <span style="white-space:nowrap"><em>₹1,499</em>,</span> with zero hidden charges</h2>
          <p class="fee-offer">Avail <b>20% OFF</b> on your First Session with Coupon Code <span
              class="fee-code">WELCOME20</span></p>
        </div>
        <div class="cta-row reveal" style="justify-content:center"><a class="btn btn-primary magnet"
            href="{{ route('fees') }}">Explore Therapy Fees and Packages <svg class="ic" aria-hidden="true">
              <use href="#i-arrow" />
            </svg></a><a class="btn btn-ghost magnet" href="{{ route('book') }}">Book a Session</a></div>
      </div>
    </section>

    <!-- ================= CARE PATHWAY ================= -->
    <section class="path sheet" id="path">
      <div class="wrap path-grid">
        <div class="path-sticky reveal">
          <span class="eyebrow">Our approach</span>
          <h2>Care that follows the <em>evidence</em></h2>
          <p class="lead">Every plan starts with understanding, and is reviewed as you grow. You always know what comes
            next.</p>
          <div class="badges"><span>RCI-registered oversight</span><span>Strict DPDP privacy</span><span>100% online
              across
              India</span></div>
        </div>
        <div class="timeline" id="timeline">
          <span class="fill" id="tlFill"></span>
          <article class="tl"><small>Step 01</small>
            <h3>Check In</h3>
            <p>Take our free 2-minute self-reflection check-in to get a sense of what you have been carrying lately.
              Not sure where to start? A 15-minute Discovery Call can help you figure that out.</p>
          </article>
          <article class="tl"><small>Step 02</small>
            <h3>Choose Your Therapist</h3>
            <p>Browse our qualified therapists with clear fees shown upfront. Pick someone who feels right for you and
              book a time that fits your week.</p>
          </article>
          <article class="tl"><small>Step 03</small>
            <h3>Begin Therapy</h3>
            <p>Show up to a safe, confidential space where you and your therapist work together, making sense of what
              is on your mind, setting goals, and using evidence-based tools as you move at your own pace.</p>
          </article>
          <article class="tl"><small>Step 04</small>
            <h3>Check In on Progress</h3>
            <p>Pause along the way to see how things are going. As your needs shift, your therapist adjusts the
              approach so the support keeps working for you.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- ================= 2-MINUTE CHECK-IN ================= -->
    <div style="background:var(--paper);padding-bottom:calc(var(--pad) + var(--r-xl))">
      <section class="assess" id="assess">
        <span class="blob a"></span><span class="blob b"></span>
        <div class="wrap" id="check-in" style="scroll-margin-top:90px">
          <div class="head center reveal" style="color:#fff">
            <span class="eyebrow" style="color:#8ad0c5">Free &middot; private &middot; no login</span>
            <h2>Not sure where to begin? <em style="color:var(--gold)">Start here.</em></h2>
            <p class="lead" style="color:rgba(255,255,255,.8)">A gentle self-reflection you can finish in two minutes.
              Your reflection shows straight away.</p>
          </div>
          <div class="quiz reveal" id="quiz">
            <div data-screen="intro">
              <span class="label">2-minute wellbeing check-in</span>
              <h3 style="margin-top:10px">Check in with how you've been feeling lately.</h3>
              <p style="color:var(--muted);margin-top:10px">12 short statements about the past 2 weeks, with no right or
                wrong answers.</p>
              <div class="quiz-trust">
                <ul class="ticks">
                  <li><b>Private &amp; anonymous:</b> No name, phone, or email needed.</li>
                  <li><b>Self-reflection only:</b> Not a clinical assessment or diagnosis.</li>
                  <li><b>In crisis?</b> Call Tele-MANAS (24&times;7) on <a class="textlink" href="tel:14416">14416</a>
                    or <a class="textlink" href="tel:18008914416">1-800-891-4416</a>.</li>
                </ul>
              </div>
              <button class="btn btn-primary quiz-start" type="button">Start check-in <svg class="ic"
                  aria-hidden="true">
                  <use href="#i-arrow" />
                </svg></button>
            </div>
            <div data-screen="q" hidden>
              <div class="quiz-meta"><span class="quiz-count"></span><span class="quiz-domain"></span></div>
              <div class="quiz-bar"><i></i></div>
              <p class="quiz-q" aria-live="polite"></p>
              <p class="quiz-scale">Over the past 2 weeks, how often has this been true for you?</p>
              <div class="quiz-opts"><button type="button">Not at all</button><button
                  type="button">Sometimes</button><button type="button">Often</button><button type="button">Almost
                  always</button></div>
              <div class="quiz-nav"><button type="button" class="quiz-back">&larr; Previous</button><span></span></div>
            </div>
            <div data-screen="result" class="quiz-result" hidden>
              <div class="qr-top">
                <span class="label">Emotional wellbeing check-in</span>
                <button type="button" class="qr-retake quiz-again"><svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                  </svg>Retake Check-In</button>
              </div>
              <div class="qr-card" aria-live="polite">
                <div class="qr-row">
                  <span class="quiz-score"></span>
                  <span class="qr-note">Past 2 weeks snapshot</span>
                </div>
                <h3 class="quiz-head"></h3>
                <p class="quiz-copy"></p>
              </div>
              <div class="qr-card">
                <h4>Your Emotional Load Across 4 Areas</h4>
                <p class="qr-sub">Each area reflects 3 check-in statements scored from 0 to 9.</p>
                <div class="qr-domains"></div>
                <div class="qr-callout"><span class="qr-i" aria-hidden="true">i</span>
                  <p class="qr-callout-text"></p>
                </div>
              </div>
              <div class="qr-card qr-next">
                <h4>Ready to Take a Gentle First Step?</h4>
                <p class="qr-sub">You do not need to have everything figured out before reaching out.</p>
                <div class="qr-cta">
                  <a class="btn btn-primary" href="{{ route('therapists') }}">Choose Your Therapist &amp; Book Your 1st Session at
                    20% OFF <svg class="ic" aria-hidden="true">
                      <use href="#i-arrow" />
                    </svg></a>
                  <div class="qr-team">
                    <a href="{{ route('therapists') }}">Coupon code<small>20% OFF First Session</small></a>
                    <button type="button" class="qr-code" title="Click to copy WELCOME20">WELCOME20<svg
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                      </svg></button>
                  </div>
                </div>
                <p class="qr-sub qr-ask">Have a few questions before booking your 1st therapy session?</p>
                <div class="qr-cta">
                  <a class="btn btn-teal quiz-call" href="{{ route('book', ['t' => 'discovery']) }}">Book a 15-Minute Discovery Call</a>
                  <a class="btn btn-teal"
                    href="https://wa.me/919619407870?text=Hi%20HealTalks%2C%20I%20have%20a%20question%20about%20starting%20therapy."
                    target="_blank" rel="noopener">Reach Out via WhatsApp</a>
                </div>
                <p class="qr-ready">We are here for you, whenever you are ready!</p>
              </div>
              <p class="qr-foot">Created by HealTalks’ clinical team led by <b>Dr. Saachi Arora</b> (RCI-Registered
                Clinical Psychologist, CRR-A72541) as an everyday self-reflection guide, not a clinical assessment or
                medical diagnosis.</p>
              <div class="qr-toast" role="status" aria-live="polite"></div>
            </div>
          </div>
        </div>
      </section>
    </div>

    <!-- ================= MEET OUR TEAM ================= -->
    <section class="bg-paper sheet" id="team" style="padding-top: 0px !important;">
      <div class="wrap">
        <div class="head split reveal">
          <div style="display:grid;gap:18px">
            <span class="eyebrow">Meet our team</span>
            <h2>Vetted therapists, <em>verified qualifications</em></h2>
            <p class="lead">Finding the right therapist matters. Look through the backgrounds, areas of focus, and
              therapeutic styles of our therapists to connect with someone who feels right for you.</p>
          </div>
          <a class="btn btn-ghost magnet" href="{{ route('therapists') }}">See all profiles</a>
        </div>
        <div class="t-grid c3 t-slide">
          <article class="t-card reveal" style="--d:0.00s"
            data-concerns="adhd,anxiety,low-mood,ocd,relationships,burnout,self-esteem,attachment,phobias,family"
            data-langs="English,Hindi,Punjabi" data-fee="1499">
            <a class="t-photo" href="{{ route('therapist', 'tanya-chadha') }}" aria-label="View Tanya Chadha's profile"><img
                src="{{ asset('assets/team/Tanya-chadha.webp') }}" alt="Tanya Chadha, Counselling Psychologist" loading="lazy"><span
                class="t-fee">₹1,499 &middot; 50 min</span></a>
            <div class="t-body">
              <h3><a href="{{ route('therapist', 'tanya-chadha') }}">Tanya Chadha</a></h3>
              <span class="t-role">Counselling Psychologist</span>
              <div class="t-actions">
                <a class="btn btn-primary" href="{{ route('book', ['t' => 'tanya-chadha']) }}">Book</a>
                <a class="btn btn-ghost" href="{{ route('therapist', 'tanya-chadha') }}">View profile</a>
              </div>
            </div>
          </article>
          <article class="t-card reveal" style="--d:0.08s"
            data-concerns="anxiety,low-mood,family,relationships,postpartum,career,burnout"
            data-langs="English,Hindi,Gujarati,French,Spanish,Italian,Portuguese,German" data-fee="1999">
            <a class="t-photo" href="{{ route('therapist', 'pavitra-somaiya') }}" aria-label="View Pavitra Somaiya's profile"><img
                src="{{ asset('assets/team/pavitra-somaiya-new.webp') }}"
                alt="Pavitra Somaiya, Psychologist , Expressive Art Therapist" loading="lazy"><span class="t-fee">₹1,999
                &middot; 50 min</span></a>
            <div class="t-body">
              <h3><a href="{{ route('therapist', 'pavitra-somaiya') }}">Pavitra Somaiya</a></h3>
              <span class="t-role">Psychologist &middot; Expressive Art Therapist</span>
              <div class="t-actions">
                <a class="btn btn-primary" href="{{ route('book', ['t' => 'pavitra-somaiya']) }}">Book</a>
                <a class="btn btn-ghost" href="{{ route('therapist', 'pavitra-somaiya') }}">View profile</a>
              </div>
            </div>
          </article>
          <article class="t-card reveal" style="--d:0.16s"
            data-concerns="anxiety,burnout,self-esteem,relationships,career,transitions,queer"
            data-langs="English,Hindi" data-fee="1999">
            <a class="t-photo" href="{{ route('therapist', 'gaurav-ramani') }}" aria-label="View Gr. Gaurav Ramani's profile"><img
                src="{{ asset('assets/team/gr-gaurav-ramani.webp') }}" alt="Gr. Gaurav Ramani, Counselling Psychologist"
                loading="lazy"><span class="t-fee">₹1,999 &middot; 50 min</span></a>
            <div class="t-body">
              <h3><a href="{{ route('therapist', 'gaurav-ramani') }}">Gr. Gaurav Ramani</a></h3>
              <span class="t-role">Counselling Psychologist &middot; Therapist &middot; Facilitator</span>
              <div class="t-actions">
                <a class="btn btn-primary" href="{{ route('book', ['t' => 'gaurav-ramani']) }}">Book</a>
                <a class="btn btn-ghost" href="{{ route('therapist', 'gaurav-ramani') }}">View profile</a>
              </div>
            </div>
          </article>
        </div>
        <p class="t-slide-hint">Swipe to meet the team &rarr;</p>
      </div>
    </section>

    <!-- ================= FOUNDER & CLINICAL LEAD ================= -->
    <section id="founder" class="has-aura sheet" style="background:var(--cream)">
      <div class="wrap">
        <div class="head reveal">
          <span class="eyebrow">Founder &amp; clinical lead</span>
          <h2>Led by <em>Dr. Saachi Arora</em></h2>
          <p class="lead">PhD, M.Phil &middot; RCI Registered Clinical Psychologist (CRR A72541)</p>
        </div>
        <div class="founder-card reveal">
          <div class="founder-aside">
            <div class="founder-portrait has-photo">
              <img src="{{ asset('assets/team/dr-saachi-arora.webp') }}" alt="Dr. Saachi Arora, Founder and Clinical Lead of HealTalks"
                loading="lazy">
              <div><strong>Dr. Saachi Arora</strong><span>PhD, M.Phil &middot; Founder and Clinical Lead</span></div>
            </div>
            <div class="founder-creds">
              <div class="founder-cred"><b>5,000+</b><small>Therapy sessions conducted</small></div>
              <div class="founder-cred"><b>15,000+</b><small>Psychology students mentored</small></div>
              <div class="founder-cred"><b>PhD in Psychology</b><small>Doctoral clinical expertise</small></div>
              <div class="founder-cred"><b>RCI Registered</b><small>CRR-A72541</small></div>
            </div>
          </div>
          <div class="founder-body">
            <span class="founder-role">Clinical Governance &middot; Therapist Vetting &middot; Applied Training</span>
            <h3>Empathy backed by doctoral rigor</h3>
            <p>Dr. Saachi Arora is an RCI-registered Clinical Psychologist, therapist, and educator who founded
              HealTalks with
              a dual mission: to deliver deeply empathetic, clinically sound teletherapy to individuals and couples
              across India, and to mentor the next generation of psychology students and early-career practitioners.</p>
            <p>She completed her M.Phil. in Clinical Psychology as a Gold Medalist from IHBAS (University of Delhi),
              holds a Ph.D. in Psychology (University of Delhi) and an M.Sc. from Christ University. In her sessions,
              she focuses on warmth, understanding life patterns clearly, collaborative goal-setting, and equipping
              people with practical coping tools for lasting change.</p>
            <p>Combining advanced doctoral training with RCI-registered clinical practice, she has conducted 5,000+
              therapy sessions and mentored 15,000+ psychology students, and personally oversees clinical governance,
              therapist vetting, peer supervision, and applied training curricula at HealTalks.</p>
            <div class="founder-mods" aria-label="Therapeutic modalities">
              <span>Cognitive Behaviour Therapy (CBT)</span><span>Trauma-Informed Care</span><span>Positive
                Psychology</span><span>Solution-Focused Brief Therapy</span><span>Clinical Hypnotherapy</span>
            </div>
            <div class="cta-row" style="margin-top:8px">
              <a class="btn btn-primary magnet" href="{{ route('founder') }}">Read her story <svg class="ic" aria-hidden="true">
                  <use href="#i-arrow" />
                </svg></a>
              <a class="btn btn-ghost magnet" href="{{ route('book', ['t' => 'saachi-arora']) }}">Book with Dr. Saachi</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================= CARRYING IT ALONE vs HEALTALKS ================= -->
    <section class="bg-paper sheet" id="compare">
      <div class="wrap">
        <div class="head center reveal">
          <span class="eyebrow">Led &amp; vetted by Dr. Saachi Arora</span>
          <h2>You don't have to carry <em>everything on your own.</em></h2>
          <p class="lead">See how a calm, confidential space at HealTalks helps you move from silent overwhelm to steady
            clarity.</p>
        </div>
        <div class="cmp reveal">
          <div class="cmp-row cmp-head">
            <div>What matters to you</div>
            <div>Carrying it alone</div>
            <div>Starting therapy at HealTalks</div>
          </div>
          <div class="cmp-row">
            <div>Emotional weight</div>
            <div data-l="Carrying it alone">Bottling up overthinking, burnout, or relationship hurt while trying to hold
              everything together silently.</div>
            <div data-l="Starting therapy at HealTalks">A safe, non-judgmental space where you don't have to pretend
              you're okay or figure everything out alone.</div>
          </div>
          <div class="cmp-row">
            <div>Clinical governance &amp; vetting</div>
            <div data-l="Carrying it alone">Relying on late-night Googling, self-help reels, or well-meaning advice from
              friends without clinical direction.</div>
            <div data-l="Starting therapy at HealTalks">Led &amp; vetted by Dr. Saachi Arora (PhD, M.Phil &middot;
              RCI-Registered Clinical Psychologist, 5,000+ sessions). Every clinician is vetted for academic rigor,
              ethics, and evidence-based care.</div>
          </div>
          <div class="cmp-row">
            <div>Clarity &amp; direction</div>
            <div data-l="Carrying it alone">Going in circles inside familiar emotional and relationship loops without
              practical coping tools.</div>
            <div data-l="Starting therapy at HealTalks">Psychologist-led guidance at your pace, helping you spot
              patterns
              clearly and build everyday emotional resilience.</div>
          </div>
          <div class="cmp-row">
            <div>Taking the first step</div>
            <div data-l="Carrying it alone">Putting off help for months because starting feels overwhelming, expensive,
              or uncertain.</div>
            <div data-l="Starting therapy at HealTalks">Low-pressure entry: browse qualifications upfront, book a 15-Min
              Discovery Call, or get 20% off your 1st session (WELCOME20).</div>
          </div>
          <div class="cmp-row">
            <div>Privacy &amp; comfort</div>
            <div data-l="Carrying it alone">Staying quiet at home out of worry that family or workplace HR might find
              out.</div>
            <div data-l="Starting therapy at HealTalks">Strict RCI &amp; DPDP confidentiality: zero recording, complete
              discretion, plus an audio-only option for home privacy.</div>
          </div>
          <div class="cmp-row">
            <div>Commitment &amp; pace</div>
            <div data-l="Carrying it alone">Feeling stuck without steady, structured support.</div>
            <div data-l="Starting therapy at HealTalks">Full 50-minute sessions starting at ₹1,499 onwards, zero
              auto-renewals, and 10%–25% savings on 4-, 8-, and 12-session packages.</div>
          </div>
        </div>
        <div class="cta-row mt reveal" style="justify-content:center"><a class="btn btn-primary magnet"
            href="{{ route('therapists') }}">Check
            Out Our Therapists' Profiles <svg class="ic" aria-hidden="true">
              <use href="#i-arrow" />
            </svg></a><a class="btn btn-ghost magnet" href="{{ route('book') }}">Book a Session</a></div>
      </div>
    </section>

    <!-- ================= LISTEN ================= -->
    <section id="listen" class="has-aura">
      <div class="wrap">
        <div class="head split reveal">
          <div style="display:grid;gap:18px">
            <span class="eyebrow">Listen</span>
            <h2>A few minutes to <em>breathe</em> and settle</h2>
            <p class="lead">Short guided practices you can play right now, to come back to yourself.</p>
          </div>
        </div>
        <div class="listen-grid reveal">
          <div class="audio" role="button" tabindex="0" aria-pressed="false" aria-label="Play 01. Pause and Reset"
            data-src="{{ asset('assets/audio/01-pause-and-reset.mp3') }}"><img src="{{ asset('assets/img/audio-01-pause-and-reset.jpg') }}"
              alt="A woman with her eyes closed in soft light by a window" loading="lazy"><span class="play"
              aria-hidden="true"><svg class="i-play" viewBox="0 0 24 24" fill="currentColor">
                <path d="M7 4v16l13-8z" />
              </svg><svg class="i-pause" viewBox="0 0 24 24" fill="currentColor">
                <path d="M6 4h4v16H6zM14 4h4v16h-4z" />
              </svg></span><span class="waves" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <div class="audio-body"><b>01. Pause and Reset</b><small><span class="dur">2:45</span> &middot; Everyday
                stress</small>
              <p>A brief posture check, jaw and shoulder release, and three slow, natural breaths.</p>
            </div><span class="prog" aria-hidden="true"><i></i></span>
          </div>
          <div class="audio" role="button" tabindex="0" aria-pressed="false" aria-label="Play 02. Slow Exhale"
            data-src="{{ asset('assets/audio/02-slow-exhale.mp3') }}"><img src="{{ asset('assets/img/audio-02-slow-exhale.jpg') }}"
              alt="A still forest lake with morning mist" loading="lazy"><span class="play" aria-hidden="true"><svg
                class="i-play" viewBox="0 0 24 24" fill="currentColor">
                <path d="M7 4v16l13-8z" />
              </svg><svg class="i-pause" viewBox="0 0 24 24" fill="currentColor">
                <path d="M6 4h4v16H6zM14 4h4v16h-4z" />
              </svg></span><span class="waves" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <div class="audio-body"><b>02. Slow Exhale</b><small><span class="dur">2:27</span> &middot; Tension and
                anger</small>
              <p>Gently lengthening the exhale past the inhale to release built-up tension.</p>
            </div><span class="prog" aria-hidden="true"><i></i></span>
          </div>
          <div class="audio" role="button" tabindex="0" aria-pressed="false" aria-label="Play 03. Steady Ground"
            data-src="{{ asset('assets/audio/03-steady-ground.mp3') }}"><img src="{{ asset('assets/img/audio-03-steady-ground.jpg') }}"
              alt="Two pairs of bare feet standing on sunlit grass" loading="lazy"><span class="play"
              aria-hidden="true"><svg class="i-play" viewBox="0 0 24 24" fill="currentColor">
                <path d="M7 4v16l13-8z" />
              </svg><svg class="i-pause" viewBox="0 0 24 24" fill="currentColor">
                <path d="M6 4h4v16H6zM14 4h4v16h-4z" />
              </svg></span><span class="waves" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <div class="audio-body"><b>03. Steady Ground</b><small><span class="dur">2:18</span> &middot; Sudden
                overwhelm</small>
              <p>Sensory grounding through sight, touch and sound to anchor attention in the room.</p>
            </div><span class="prog" aria-hidden="true"><i></i></span>
          </div>
          <div class="audio" role="button" tabindex="0" aria-pressed="false" aria-label="Play 04. Quiet the Mind"
            data-src="{{ asset('assets/audio/04-quiet-the-mind.mp3') }}"><img src="{{ asset('assets/img/audio-04-quiet-the-mind.jpg') }}"
              alt="A softly lit bed beside a small night lamp" loading="lazy"><span class="play" aria-hidden="true"><svg
                class="i-play" viewBox="0 0 24 24" fill="currentColor">
                <path d="M7 4v16l13-8z" />
              </svg><svg class="i-pause" viewBox="0 0 24 24" fill="currentColor">
                <path d="M6 4h4v16H6zM14 4h4v16h-4z" />
              </svg></span><span class="waves" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <div class="audio-body"><b>04. Quiet the Mind</b><small><span class="dur">2:17</span> &middot; Restless
                nights</small>
              <p>A gentle body release, with permission to rest without forcing sleep.</p>
            </div><span class="prog" aria-hidden="true"><i></i></span>
          </div>
        </div>
        <p class="listen-note reveal">These guided practices are written by HealTalks and voiced using AI for general
          wellbeing and grounding. They are not therapy or a medical diagnosis. Please listen in a comfortable place and
          never while driving. If you are in crisis, reach Tele MANAS at <a href="tel:14416">14416</a> or
          <a href="tel:18008914416">1&nbsp;800&nbsp;891&nbsp;4416</a>, or emergency services at <a
            href="tel:112">112</a>.
        </p>
      </div>
    </section>


    <!-- ================= REVIEWS ================= -->
    <section class="reviews sheet" id="reviews">
      <div class="wrap">
        <div class="head reveal">
          <div style="display:grid;gap:18px">
            <span class="eyebrow">Client words</span>
            <h2>What clients say <em>after their sessions</em></h2>
            <p class="lead">Shared by clients after sessions with Dr. Saachi Arora, Tanya Chadha and Pavitra Somaiya.
            </p>
          </div>
        </div>
        <div class="rev-grid" id="revGrid">
          <article class="rev feature">
            <p>&ldquo;The session went really well. She did a great job pinpointing exactly what was on my mind and
              helping me make sense of my thoughts.&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Dr. Saachi</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;Pavitra Ma'am has been really helpful. I just took 1 session with her and she cleared out a lot of
              my doubts and helped me prepare for job interviews. I definitely have a clarity about myself now.&rdquo;
            </p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Pavitra</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;It's great! It's really helping me out! My therapist is really good and very sweet. She
              understands and puts my patterns and issues in front of me, and helps me analyse things. I have started to
              feel better from the day I joined this platform.&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Dr. Saachi</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;She is very understanding and calm, and I didn't feel judged at all. She explained my feelings
              better than I could express them myself, and with her help, I am making a lot of progress.&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Dr. Saachi</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;I attended one of her sessions as an observer and I must say the way she conducts her session is
              commendable. Clients can easily open up to her due to her empathetic nature. I would highly recommend to
              book her sessions.&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Pavitra</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;It was really lovely connecting with you, Saachi. Thank you so much for the session and for all
              your help. I genuinely appreciate your time, guidance and support. Looking forward to our next
              session.&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Dr. Saachi</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;I don't know what I would have done without your sessions. Your presence and your ability to
              listen, the support you provide me is commendable. Your voice acts like a balance in my life and gives me
              a direction that has made me the person that I am today.&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Dr. Saachi</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;I've had a few sessions and let me tell you she's a wonderful counselor.&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Pavitra</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;She has given me tools and empowered me to analyse and deal with my emotions and problems
              correctly on my own. Very few therapists, I feel, are doing this: making their clients independent.&rdquo;
            </p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Tanya</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;Tanya is as amazing as she gets. I have been in therapy before, but what happened in six months
              with someone is happening with her in 1.5 months. Great win!&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Tanya</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;She's amazing! I have been speaking to her for a month now and she has changed the way I live and
              think! Thank you Tanya for making me see the beauty in life.&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Tanya</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;She is the best!! I feel so seen and heard. 5 sessions with her and I can see my life changing
              already! Thanks a lot Tanya! May God bless you.&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Tanya</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;This woman makes me feel seen and heard, and one word as simple as &lsquo;I'm here for you&rsquo;
              makes me feel so good. She is really good. Trust in her and she'll truly help you to overcome your
              battles. I am so glad I found her here.&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Tanya</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;She has great insights and is a very good listener.&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Tanya</small></div>
            </footer>
          </article>
          <article class="rev">
            <p>&ldquo;Exactly the clarity that I needed.&rdquo;</p>
            <footer><span class="av">H</span>
              <div><b>HealTalks client</b><small>After a session with Tanya</small></div>
            </footer>
          </article>
        </div>
      </div>
    </section>

    <!-- ================= FAQ ================= -->
    <section class="faq-sec sheet" id="faq">
      <div class="wrap faq-grid">
        <div class="faq-side reveal">
          <span class="eyebrow">Frequently asked questions</span>
          <h2>Questions, <em>answered</em></h2>
          <p class="lead">Have questions before booking? Read the full list, message us on WhatsApp, or start with a
            15-minute Discovery Call.</p>
          <div class="cta-row"><a class="btn btn-primary magnet" href="{{ route('faqs') }}">All FAQs <svg class="ic"
                aria-hidden="true">
                <use href="#i-arrow" />
              </svg></a><a class="btn btn-ghost magnet"
              href="https://wa.me/919619407870?text=Hi%20HealTalks%2C%20I%20have%20a%20question%20about%20starting%20therapy."><svg
                class="ic" aria-hidden="true">
                <use href="#i-chat" />
              </svg> WhatsApp us</a></div>
        </div>
        <div class="reveal" id="faqList">
          <div class="faq-item open"><button class="faq-q" aria-expanded="true">How do I choose the right therapist if
              I'm not sure who fits me best?<i></i></button>
            <div class="faq-a">
              <div>
                <p>You can browse our therapists' profiles by qualification, experience, languages, and areas of focus.
                  If you're unsure where to begin, book a standalone 15-Minute Discovery Call with our clinical
                  lead or junior psychologist. We'll listen to what you're looking for, answer your questions about how
                  therapy works, and recommend the best fit on our team.</p>
              </div>
            </div>
          </div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">Is online therapy really as effective as
              meeting in person?<i></i></button>
            <div class="faq-a">
              <div>
                <p>Yes. Clinical research consistently shows that online video therapy is just as effective as in-person
                  therapy for anxiety, low mood, burnout, and relationship concerns, with the added comfort of speaking
                  from your own safe space and zero commute stress.</p>
              </div>
            </div>
          </div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">How do online sessions work? Do I have to be
              on video?<i></i></button>
            <div class="faq-a">
              <div>
                <p>All sessions take place online via a secure, private link sent before your appointment. While video
                  sessions help build stronger connection, you are welcome to choose an audio-only session if being on
                  camera feels uncomfortable or if you need extra privacy at home.</p>
              </div>
            </div>
          </div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">Are my sessions and personal details
              completely confidential?<i></i></button>
            <div class="faq-a">
              <div>
                <p>Yes, 100%. HealTalks follows strict RCI ethical guidelines and Indian DPDP privacy standards.
                  Sessions are never recorded, your clinical notes remain strictly confidential with your therapist, and
                  no information is ever shared with your family, employer, or HR. (The only legal/ethical exceptions to
                  confidentiality are immediate risk of serious harm to yourself or others, or mandatory reporting
                  required by law.)</p>
              </div>
            </div>
          </div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">Do psychologists at HealTalks prescribe
              medication?<i></i></button>
            <div class="faq-a">
              <div>
                <p>No, counselling and clinical psychologists focus on talk therapy, evidence-based psychological tools,
                  and emotional support. If a psychiatric evaluation for medication is ever helpful, your therapist will
                  discuss it openly with you and guide you toward appropriate medical care.</p>
              </div>
            </div>
          </div>
          <div class="faq-item"><button class="faq-q" aria-expanded="false">What is your cancellation, rescheduling, and
              refund policy?<i></i></button>
            <div class="faq-a">
              <div>
                <ul class="ticks" style="padding:0 60px 26px 0">
                  <li><b>Free rescheduling:</b> Reschedule or cancel any session free of charge up to 24 hours before
                    your scheduled time.</li>
                  <li><b>Late cancellations &amp; no-shows:</b> Cancellations within 24 hours of the session, or missed
                    sessions without prior notice, are charged in full, as that clinical hour is reserved exclusively
                    for
                    you.</li>
                  <li><b>Package refunds:</b> Unused sessions within your package validity window (45 / 75 / 105 days)
                    can be refunded pro-rata after deducting completed sessions at standard single-session rates and a
                    5% gateway/administrative fee.</li>
                  <li><b>Discovery Calls:</b> The 15-Minute Discovery Call fee is standalone and not adjusted
                    against future sessions.</li>
                </ul>
              </div>
            </div>
          </div>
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
            <span class="offer-body"><b><span class="nw">Choose Your Therapist &amp;</span><br><span class="nw">Book an
                  Appointment</span></b></span>
            <span class="offer-arrow"><svg class="ic" aria-hidden="true">
                <use href="#i-arrow" />
              </svg></span>
          </a>
          <p class="final-ask">Have a few questions before booking your 1st therapy session?</p>
          <div class="final-alt">
            <a class="btn-line" href="{{ route('book', ['t' => 'discovery']) }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" aria-hidden="true">
                <rect x="3.5" y="5" width="17" height="15" rx="2.5" />
                <path d="M3.5 10h17M8 3v4M16 3v4" />
              </svg>Book a 15-Minute Discovery Call</a>
            <span class="final-or">or</span>
            <a class="btn-line"
              href="https://wa.me/919619407870?text=Hi%20HealTalks%2C%20I%20have%20a%20question%20about%20starting%20therapy."
              target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path
                  d="M12 2.2a9.7 9.7 0 0 0-8.4 14.6L2.3 21.7l5-1.3A9.7 9.7 0 1 0 12 2.2zm0 17.7a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 19.9zm4.4-6c-.2-.1-1.4-.7-1.7-.8-.2-.1-.4-.1-.5.1l-.8.9c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-3.2-2.8c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.6.3 2.7 2.7 0 0 0-.9 2c0 1.2.9 2.3 1 2.5.1.2 1.7 2.6 4.2 3.7 1.6.7 2.2.7 3 .6.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.5-.3z" />
              </svg>Reach Out via WhatsApp</a>
          </div>
          <p class="final-ready">We are here for you, whenever you are ready.</p>
        </div>
      </div>
    </section>


  </main>
@endsection
