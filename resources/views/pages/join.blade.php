@extends('layouts.site', [
  'title' => 'Join as a Therapist | Careers at HealTalks',
  'description' => 'Apply to join HealTalks as a counselling or clinical psychologist. Ethical, evidence-based online practice with clinical supervision led by Dr. Saachi Arora.',
  'interactive' => true,
])

@section('content')
  <main id="top">
    <section class="page-hero has-art">
      <div class="wrap">
        <div class="hero-copy">
          <span class="eyebrow">Join as a therapist</span>
          <h1>Practise with a team that puts <em>clinical integrity first</em></h1>
          <p class="lead">HealTalks is a psychologist-led care ecosystem. If you share our commitment to warm, ethical,
            evidence-based care, we would love to hear from you.</p>

        </div>
        <div class="hero-art"><img src="{{ asset('assets/img/hero-join.webp') }}" alt="A psychologist's practice desk"
            width="1168" height="880"></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Why HealTalks</span>
          <h2>What you can <em>expect from us</em></h2>
        </div>
        <div class="pg-grid c3">
          <div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-shield" />
              </svg></span>
            <h3>Clinical governance you can trust</h3>
            <p>Clinical ethics, therapist vetting and peer supervision are personally overseen by Dr. Saachi Arora (PhD,
              M.Phil &middot; RCI CRR-A72541).</p>
          </div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-users" />
              </svg></span>
            <h3>Peer supervision &amp; mentorship</h3>
            <p>Live case discussions, case formulation and supervised practice, led by a clinician who has mentored
              15,000+ psychology students.</p>
          </div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-heart" />
              </svg></span>
            <h3>A warm, client-first culture</h3>
            <p>No cold call-centers, no pushy sales, and no promises of overnight cures. Just honest, steady care.</p>
          </div>
          <div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-screen" />
              </svg></span>
            <h3>Fully online practice</h3>
            <p>50-minute video or audio-only sessions with individuals and couples across India.</p>
          </div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-library" />
              </svg></span>
            <h3>Your real profile, shown clearly</h3>
            <p>Your qualifications, languages, approaches and areas of focus are presented upfront so the right clients
              find you.</p>
          </div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-building" />
              </svg></span>
            <h3>More than 1-on-1 work</h3>
            <p>Opportunities across facilitated support groups, clinical training and corporate wellbeing workshops.</p>
          </div>
        </div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="split">
          <div class="stick reveal"><span class="eyebrow">How we vet</span>
            <h2>Every clinician is vetted for <em>three things</em></h2>
            <ul class="ticks">
              <li><b>Academic rigor:</b> A recognised M.A. or M.Sc. in Psychology, or an RCI-recognised clinical
                qualification with an active CRR number.</li>
              <li><b>Ethical boundaries:</b> Informed consent, strict non-recording, and confidentiality under RCI ethics
                and DPDP standards.</li>
              <li><b>Evidence-based practice:</b> Therapeutic approaches grounded in research.</li>
            </ul>
            <p class="note-box">Clinical Psychologist is a legally protected title in India. Please share your RCI CRR
              number if you hold one.</p>
          </div>
          <form class="form reveal" id="joinForm" accept-charset="UTF-8"
            action="https://app.formester.com/forms/BqQcVxKlY/submissions" method="POST">
            <input type="hidden" name="form_name" value="Therapist application">
            <div class="full"><span class="eyebrow">Application form</span>
              <h2 style="font-size:clamp(1.7rem,3vw,2.3rem);margin-top:10px">Tell us about your practice</h2>
            </div>
            <div class="field"><label for="jName">Full name</label><input id="jName" name="name" required
                autocomplete="name"></div>
            <div class="field"><label for="jEmail">Email</label><input id="jEmail" name="email" type="email" required
                autocomplete="email"></div>
            <div class="field"><label for="jPhone">Phone / WhatsApp</label><input id="jPhone" name="phone" type="tel"
                required autocomplete="tel"></div>
            <div class="field"><label for="jCity">City</label><input id="jCity" name="city" autocomplete="address-level2">
            </div>
            <div class="field"><label for="jRole">Applying as</label><select id="jRole" name="role" required>
                <option value="">Please choose</option>
                <option>Counselling Psychologist</option>
                <option>Clinical Psychologist (RCI-registered)</option>
                <option>Psychology student / trainee</option>
                <option>Other</option>
              </select></div>
            <div class="field"><label for="jQual">Highest qualification</label><input id="jQual" name="qualification"
                placeholder="e.g. M.Sc. Counselling Psychology" required></div>
            <div class="field"><label for="jRci">RCI CRR number <span
                  style="text-transform:none;letter-spacing:0;font-weight:600">(if applicable)</span></label><input
                id="jRci" name="rci"></div>
            <div class="field"><label for="jExp">Years of experience</label><input id="jExp" name="experience"
                type="number" min="0" step="0.5" required></div>
            <div class="field full"><label for="jLang">Languages you can take sessions in</label><input id="jLang"
                name="languages" placeholder="e.g. English, Hindi, Marathi" required></div>
            <div class="field full"><label for="jFocus">Concerns you work with</label><input id="jFocus" name="concerns"
                placeholder="e.g. anxiety, relationships, grief"></div>
            <div class="field full"><label for="jAppr">Therapeutic approaches</label><input id="jAppr" name="approaches"
                placeholder="e.g. CBT, SFBT, trauma-informed"></div>
            <div class="field"><label for="jHours">Hours available per week</label><input id="jHours" name="hours"
                type="number" min="1"></div>
            <div class="field"><label for="jLink">LinkedIn or CV link</label><input id="jLink" name="link" type="url"
                placeholder="https://"></div>
            <div class="field full"><label for="jMsg">Anything else you'd like us to know</label><textarea id="jMsg"
                name="message"></textarea></div>
            <label class="check full"><input type="checkbox" name="consent" value="Yes" required><span>I consent to
                HealTalks using these details to review my application and contact me about it.</span></label>
            <div class="full cta-row"><button class="btn btn-primary" type="submit">Send application <svg class="ic"
                  aria-hidden="true">
                  <use href="#i-arrow" />
                </svg></button></div>
          </form>
        </div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">For students &amp; early-career psychologists</span>
          <h2>Not ready to practise yet? <em>Train with us.</em></h2>
          <p class="lead">Our applied clinical trainings help B.A., M.A., and M.Sc. psychology students move from
            classroom theory to ethical client care.</p>
        </div>
        <div class="pg-grid c3">
          <div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-spark" />
              </svg></span>
            <h3>Trainings &amp; Internships</h3>
            <p>Real-world intake skills with steady guidance.</p>
          </div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-book" />
              </svg></span>
            <h3>Case formulation</h3>
            <p>Bridging classroom theory with real therapeutic modalities.</p>
          </div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-users" />
              </svg></span>
            <h3>Supervised practice</h3>
            <p>Live case discussions &amp; career readiness.</p>
          </div>
        </div>
        <div class="cta-row mt reveal"><a class="btn btn-primary magnet"
            href="https://wa.me/919702200633?text=Hi%20HealTalks%2C%20I%20would%20like%20to%20enquire%20about%20clinical%20training%20and%20mentorship.">Enquire
            about training <svg class="ic" aria-hidden="true">
              <use href="#i-arrow" />
            </svg></a><a class="btn btn-ghost magnet" href="{{ route('services') }}#training">See training details</a>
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
            <a class="btn-line" href="{{ route('book', ['t' => 'discovery']) }}"><svg viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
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