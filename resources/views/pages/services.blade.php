@extends('layouts.site', [
    'title' => 'Therapy Services | Online Therapy, Groups, Training & Corporate Wellbeing',
    'description' => 'HealTalks offers 1-on-1 and couples online therapy, facilitated support groups, clinical training and mentorship, and corporate wellbeing and Employee Assistance Programs (EAP) across India.',
    'current' => 'services',
    'interactive' => true,
])

@section('content')
  <main id="top">
    <section class="page-hero">
      <div class="wrap">
        <span class="eyebrow">Therapy services</span>
        <h1>Personal &amp; community care, <em>training</em> and corporate wellbeing</h1>
        <p class="lead">100% online teletherapy, facilitated support groups, applied clinical mentorship, and workplace
          wellbeing programs across India.</p>
        <div class="cta-row"><a class="btn btn-primary magnet" href="{{ route('book') }}">Book a Session <svg class="ic"
              aria-hidden="true">
              <use href="#i-arrow" />
            </svg></a><a class="btn btn-glass magnet" href="{{ route('therapists') }}">Meet Our Team</a></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="split even" id="therapy" style="scroll-margin-top:100px;align-items:center">
          <div class="reveal"><img src="{{ asset('assets/img/adult.webp') }}" alt="1-on-1 and couples online therapy" loading="lazy"
              style="width:100%;aspect-ratio:4/3.4;object-fit:cover;border-radius:var(--r-xl)"></div>
          <div class="reveal" style="display:grid;gap:18px"><span class="label">01 &middot; Individuals, couples &amp; families</span>
            <h2>Individual, Couples and <em>Family Therapy</em></h2>
            <p class="lead">A safe, confidential space to work through life's challenges at your own pace, with a
              qualified therapist who understands your needs.</p>
            <ul class="ticks">
              <li><b>Private 50-minute sessions:</b> Join comfortably via video or audio-only through a secure,
                encrypted link.</li>
              <li><b>Free 15-Minute Discovery Call:</b> Not sure where to begin? Chat briefly with our team before
                booking your first session.</li>
              <li><b>Transparent pricing from ₹1,499:</b> View each therapist's exact fee upfront based on their
                qualifications and experience.</li>
              <li><b>20% off on your 1st session:</b> Automatically applied at checkout, plus 10% to 25% savings on packages of 4, 8 or 12 sessions.</li>
            </ul>
            <div class="cta-row"><a class="btn btn-primary magnet" href="{{ route('therapists') }}">Explore Therapists <svg
                  class="ic" aria-hidden="true">
                  <use href="#i-arrow" />
                </svg></a><a class="btn btn-ghost magnet" href="{{ route('fees') }}">Explore Therapy Fees and Packages <svg
                  class="ic" aria-hidden="true">
                  <use href="#i-arrow" />
                </svg></a></div>
          </div>
        </div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Ways to work with us</span>
          <h2>Therapy formats <em>our team offers</em></h2>
        </div>
        <div class="pg-grid c2 formats">
          <div class="card  reveal" data-side><img class="card-thumb" src="{{ asset('assets/img/format-individual.jpg') }}"
              alt="A client talking openly with a therapist" loading="lazy" width="88" height="88"
              style="object-position:center 30%">
            <div>
              <h3>Individual Therapy</h3>
              <p>One-to-one support for adults (18+) with anxiety, stress, low mood or burnout, at your own pace.</p>
            </div>
          </div>
          <div class="card  reveal" style="--d:0.08s" data-side><img class="card-thumb"
              src="{{ asset('assets/img/format-couples.jpg') }}" alt="A couple holding hands on a sofa" loading="lazy" width="88"
              height="88" style="object-position:center">
            <div>
              <h3>Couples Counselling</h3>
              <p>Neutral, guided sessions to ease conflict, rebuild trust and reconnect, from one screen or two.</p>
            </div>
          </div>
          <div class="card  reveal" style="--d:0.16s" data-side><img class="card-thumb"
              src="{{ asset('assets/img/format-family.jpg') }}" alt="Parents playing with their young child at home" loading="lazy"
              width="88" height="88" style="object-position:center">
            <div>
              <h3>Family Therapy</h3>
              <p>A calm space to work through conflict, roles and expectations so every voice is heard.</p>
            </div>
          </div>
          <div class="card  reveal" data-side><img class="card-thumb" src="{{ asset('assets/img/format-adolescent.jpg') }}"
              alt="A smiling teenage boy" loading="lazy" width="88" height="88" style="object-position:center 30%">
            <div>
              <h3>Adolescent Therapy (14–17)</h3>
              <p>Support for teens with exam stress, self-esteem or family pressure, with parental consent.</p>
            </div>
          </div>
          <div class="card  reveal" style="--d:0.08s" data-side><img class="card-thumb"
              src="{{ asset('assets/img/format-postpartum.jpg') }}" alt="A mother holding her baby" loading="lazy" width="88"
              height="88" style="object-position:center">
            <div>
              <h3>Pre-Marital &amp; Postpartum Support</h3>
              <p>Align on values before marriage, or find steady ground through life with a new baby.</p>
            </div>
          </div>
          <div class="card  reveal" style="--d:0.16s" data-side><img class="card-thumb"
              src="{{ asset('assets/img/format-psychometric.jpg') }}" alt="A person filling in a questionnaire on a clipboard"
              loading="lazy" width="88" height="88" style="object-position:center">
            <div>
              <h3>Psychometric Assessments</h3>
              <p>Standardised assessments that clarify your concerns and shape a plan that fits you.</p>
            </div>
          </div>
        </div>
        <p class="formats-hint">Swipe to see all 6 formats &rarr;</p>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="split even media-first" id="groups" style="scroll-margin-top:100px;align-items:center">
          <div class="reveal" style="display:grid;gap:18px"><span class="label">02 &middot; Community care</span>
            <h2>Facilitated <em>Support Groups</em></h2>
            <p class="lead">Small, therapist-led online circles designed for honest conversation and shared healing, so
              you do not have to carry it alone.</p>
            <ul class="ticks">
              <li><b>6–10 participants</b> in each circle.</li>
              <li><b>Safe connection:</b> A guided, confidential space for shared healing.</li>
              <li><b>Accessible format:</b> Structured 60-minute weekly online sessions.</li>
            </ul>
            <div class="cta-row"><a class="btn btn-primary magnet"
                href="https://wa.me/919702200633?text=Hi%20HealTalks%2C%20I%20would%20like%20to%20know%20about%20your%20support%20groups.">Ask
                about the next circle <svg class="ic" aria-hidden="true">
                  <use href="#i-arrow" />
                </svg></a></div>
          </div>
          <div class="reveal"><img src="{{ asset('assets/img/listen-p1.webp') }}" alt="Facilitated online support groups"
              loading="lazy" style="width:100%;aspect-ratio:4/3.4;object-fit:cover;border-radius:var(--r-xl)"></div>
        </div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="split even" id="training" style="scroll-margin-top:100px;align-items:center">
          <div class="reveal"><img src="{{ asset('assets/img/workshop.webp') }}" alt="Clinical training and mentorship" loading="lazy"
              style="width:100%;aspect-ratio:4/3.4;object-fit:cover;border-radius:var(--r-xl)"></div>
          <div class="reveal" style="display:grid;gap:18px"><span class="label">03 &middot; Students &amp;
              early-career</span>
            <h2>Clinical Training &amp; <em>Mentorship</em></h2>
            <p class="lead">Practical trainings, internships, and supervision for B.A., M.A., and M.Sc. psychology
              students and early-career therapists, helping you move from classroom theory to the therapy room.</p>
            <ul class="ticks">
              <li><b>Trainings &amp; Internships:</b> Real-world intake skills with steady guidance.</li>
              <li><b>Certificate Courses:</b> Bridging classroom theory with real therapeutic modalities.</li>
              <li><b>Supervised Practice:</b> Live case discussions &amp; career readiness.</li>
              <li><b>Led by Qualified Mental Health Professionals.</b></li>
            </ul>
            <div class="cta-row"><a class="btn btn-primary magnet"
                href="https://wa.me/919702200633?text=Hi%20HealTalks%2C%20I%20would%20like%20to%20enquire%20about%20clinical%20training%20and%20mentorship.">Enquire
                for training <svg class="ic" aria-hidden="true">
                  <use href="#i-arrow" />
                </svg></a><a class="btn btn-ghost magnet" href="{{ route('join') }}">Join as a therapist</a></div>
          </div>
        </div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="split even media-first" id="corporate" style="scroll-margin-top:100px;align-items:center">
          <div class="reveal" style="display:grid;gap:18px"><span class="label">04 &middot; Organisations</span>
            <h2>Corporate Wellbeing &amp; <em>Employee Assistance Programs (EAP)</em></h2>
            <p class="lead">Confidential mental health support and Employee Assistance Programs (EAPs) for startups and
              growing organisations, built with strict privacy.</p>
            <ul class="ticks">
              <li><b>Interactive Team Workshops:</b> 60–90 minute live sessions tailored to your team's evolving mental
                health and workplace needs.</li>
              <li><b>Shared Company Pool:</b> Confidential 1-on-1 therapy sessions.</li>
              <li><b>Strict HR privacy:</b> HR receives zero individual names or clinical data, with anonymised insights
                only.</li>
            </ul>
            <div class="cta-row"><a class="btn btn-primary magnet" href="{{ route('corporate-inquiry') }}">Partner with us <svg class="ic"
                  aria-hidden="true">
                  <use href="#i-arrow" />
                </svg></a><a class="btn btn-ghost magnet" href="{{ route('corporate-inquiry') }}#call">Book a 15-Minute HR Discovery
                Call</a></div>
          </div>
          <div class="reveal"><img src="{{ asset('assets/img/corporate.webp') }}"
              alt="Corporate wellbeing and Employee Assistance Programs" loading="lazy"
              style="width:100%;aspect-ratio:4/3.4;object-fit:cover;border-radius:var(--r-xl)"></div>
        </div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="head center reveal">
          <span class="eyebrow">What we do not do</span>
          <h2>Clear <em>boundaries</em>, so you know what to expect</h2>
        </div>
        <div class="pg-grid c3">
          <div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-shield" />
              </svg></span>
            <h3>No medication</h3>
            <p>Psychologists do not prescribe medication. If a psychiatric evaluation would help, your therapist will
              discuss it openly and guide you toward appropriate medical care.</p>
          </div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-phone" />
              </svg></span>
            <h3>No emergency care</h3>
            <p>HealTalks is a non-emergency outpatient service. In a crisis, call Tele-MANAS on 14416 or 1-800-891-4416,
              or go to your nearest hospital.</p>
          </div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-clock" />
              </svg></span>
            <h3>No promises of quick fixes</h3>
            <p>We never promise overnight cures or guaranteed outcomes in a set number of sessions. We offer steady,
              evidence-based care at your pace.</p>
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
            <span class="offer-body"><b><span class="nw">Choose Your Therapist &amp;</span><br><span class="nw">Book an Appointment</span></b></span>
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
              href="https://wa.me/919702200633?text=Hi%20HealTalks%2C%20I%20have%20a%20question%20about%20starting%20therapy."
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
