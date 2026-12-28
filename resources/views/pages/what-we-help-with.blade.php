@extends('layouts.site', [
    'title' => 'What We Help With | Anxiety, Burnout, Relationships, Low Mood & More',
    'description' => 'Anxiety and overthinking, burnout, relationship and couples conflict, family expectations, low mood, grief and trauma: the concerns HealTalks therapists help with.',
    'current' => 'what-we-help-with',
])

@section('content')
  <main id="top">
    <section class="page-hero has-art">
      <div class="wrap">
        <div class="hero-copy">
          <span class="eyebrow">What we help with</span>
          <h1>Whatever you are carrying, <em>you can bring it here</em></h1>
          <p class="lead">You don't need to have everything figured out. These are the concerns and life challenges
            people most often bring to therapy at HealTalks.</p>
          <div class="cta-row"><a class="btn btn-primary magnet" href="{{ route('therapists') }}">Find a therapist <svg class="ic"
                aria-hidden="true">
                <use href="#i-arrow" />
              </svg></a><a class="btn btn-glass magnet" href="{{ route('home') }}#check-in">Take the 2-minute check-in</a></div>
        </div>
        <div class="hero-art"><img src="{{ asset('assets/img/hero-concerns.webp') }}"
            alt="A quiet window seat on a rainy day with a journal and tea" width="1168" height="880"></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Four common themes</span>
          <h2>The concerns clients <em>bring most often</em></h2>
        </div>
        <div class="pg-grid c2">
          <div class="card reveal" style="--d:0.00s"><img class="card-photo" src="{{ asset('assets/img/concern-anxiety.jpg') }}"
              alt="Hands clasped tightly on a table beside a box of tissues" loading="lazy" width="1000"
              height="667" style="object-position:center 50%"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-pulse" />
              </svg></span>
            <h3>Anxiety, racing thoughts &amp; emotional overwhelm</h3>
            <ul class="ticks">
              <li>Constant overthinking, worst-case-scenario spirals, and inability to relax even when things go well.
              </li>
              <li>High-functioning anxiety, perfectionism, fear of failure, and imposter syndrome.</li>
              <li>Panic episodes, social anxiety, health worries, and chronic sleep disturbances.</li>
            </ul>
          </div>
          <div class="card reveal" style="--d:0.08s"><img class="card-photo" src="{{ asset('assets/img/concern-burnout.jpg') }}"
              alt="A desk lamp, coffee and an open laptop late at night" loading="lazy" width="1000"
              height="667" style="object-position:center 50%"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-building" />
              </svg></span>
            <h3>Workplace burnout, exhaustion &amp; career crossroads</h3>
            <ul class="ticks">
              <li>Deep emotional fatigue, cynicism, and feeling disconnected from work or personal life.</li>
              <li>Toxic workplace dynamics, guilt around setting boundaries, and inability to switch off.</li>
              <li>Career confusion, layoff anxiety, performance pressure, and leadership stress.</li>
            </ul>
          </div>
          <div class="card reveal" style="--d:0.00s"><img class="card-photo" src="{{ asset('assets/img/concern-relationships.jpg') }}"
              alt="Two people with coffee cups across a table, mid-conversation" loading="lazy" width="1000" height="667"
              style="object-position:center 50%"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-heart" />
              </svg></span>
            <h3>Relationships, heartbreak &amp; couples dynamics</h3>
            <ul class="ticks">
              <li>Recurring arguments, emotional distance, trust ruptures, and communication breakdowns.</li>
              <li>Painful breakups, attachment insecurity, fear of abandonment, or difficulty letting go.</li>
              <li>Pre-marital alignment, intimacy concerns, and navigating differing life expectations.</li>
            </ul>
          </div>
          <div class="card reveal" style="--d:0.08s"><img class="card-photo" src="{{ asset('assets/img/concern-low-mood.jpg') }}"
              alt="Silhouette of a person sitting by a window, head in hand" loading="lazy" width="1000" height="667"
              style="object-position:center 40%"><span class="ico"><svg class="ic" aria-hidden="true">
                <use href="#i-moon" />
              </svg></span>
            <h3>Low mood, family expectations, grief &amp; trauma</h3>
            <ul class="ticks">
              <li>Persistent sadness, numbness, loss of motivation, loneliness, and low self-worth.</li>
              <li>Indian family &amp; cultural pressures: parental guilt, marriage expectations, and boundary struggles.
              </li>
              <li>Processing bereavement and loss, unresolved childhood wounds, trauma, and postpartum shifts.</li>
            </ul>
          </div>
        </div>
        <div class="cta-row mt reveal" style="justify-content:center"><a class="btn btn-primary magnet"
            href="{{ route('therapists') }}">Explore Our Therapist <svg class="ic" aria-hidden="true">
              <use href="#i-arrow" />
            </svg></a></div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Ten life situations</span>
          <h2>What brings individuals &amp; couples <em>to therapy</em></h2>
          <p class="lead">Concrete situations we work with every week. Tap any one to see who on our team can help.</p>
        </div>
        <div class="pg-grid c2"><a class="card reveal" href="{{ route('therapists') }}"
            style="--d:0.00s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">01</span>
            <div>
              <h3>Chronic anxiety &amp; overthinking</h3>
              <p style="margin-top:6px">Racing thoughts and constant worry that refuse to quiet down.</p>
            </div>
          </a><a class="card reveal" href="{{ route('therapists') }}"
            style="--d:0.08s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">02</span>
            <div>
              <h3>Stress &amp; emotional burnout</h3>
              <p style="margin-top:6px">Feeling depleted from relentless personal and daily demands.</p>
            </div>
          </a><a class="card reveal" href="{{ route('therapists') }}"
            style="--d:0.00s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">03</span>
            <div>
              <h3>Relationship &amp; couples conflict</h3>
              <p style="margin-top:6px">Recurring arguments, emotional distance, or communication breakdowns.</p>
            </div>
          </a><a class="card reveal" href="{{ route('therapists') }}"
            style="--d:0.08s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">04</span>
            <div>
              <h3>Heartbreak, breakups &amp; separation</h3>
              <p style="margin-top:6px">Struggling to let go or rebuild after a painful ending.</p>
            </div>
          </a><a class="card reveal" href="{{ route('therapists') }}"
            style="--d:0.00s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">05</span>
            <div>
              <h3>Indian family &amp; marriage expectations</h3>
              <p style="margin-top:6px">Pressure around marriage, parenting, or joint-family boundaries.</p>
            </div>
          </a><a class="card reveal" href="{{ route('therapists') }}"
            style="--d:0.08s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">06</span>
            <div>
              <h3>Low mood &amp; quiet depression</h3>
              <p style="margin-top:6px">Persistent heaviness, loss of interest, and emotional withdrawal.</p>
            </div>
          </a><a class="card reveal" href="{{ route('therapists') }}"
            style="--d:0.00s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">07</span>
            <div>
              <h3>Childhood wounds &amp; past trauma</h3>
              <p style="margin-top:6px">Old emotional hurts resurfacing in adult relationships and self-worth.</p>
            </div>
          </a><a class="card reveal" href="{{ route('therapists') }}"
            style="--d:0.08s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">08</span>
            <div>
              <h3>Grief, loss &amp; life transitions</h3>
              <p style="margin-top:6px">Navigating bereavement, relocation, or postpartum/identity shifts.</p>
            </div>
          </a><a class="card reveal" href="{{ route('therapists') }}"
            style="--d:0.00s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">09</span>
            <div>
              <h3>Perfectionism &amp; people-pleasing</h3>
              <p style="margin-top:6px">Over-extending for everyone else while struggling to say "no."</p>
            </div>
          </a><a class="card reveal" href="{{ route('therapists') }}"
            style="--d:0.08s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">10</span>
            <div>
              <h3>Self-doubt &amp; decision paralysis</h3>
              <p style="margin-top:6px">Feeling stuck at personal or relational crossroads without clarity.</p>
            </div>
          </a></div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">How it can feel inside</span>
          <h2>If any of this sounds familiar, <em>you are not alone</em></h2>
          <p class="lead">Many people spend months telling themselves that others have it worse, or that they should be
            strong enough to fix this alone. These feelings are common, and they are worth talking about.</p>
        </div>
        <div class="pg-grid c2">
          <div class="card peach-card reveal" style="--d:0.00s">
            <h3>Constant mental exhaustion</h3>
            <p>Waking up tired because the mind never truly rests.</p>
          </div>
          <div class="card peach-card reveal" style="--d:0.08s">
            <h3>Feeling hollow &amp; emotionally numb</h3>
            <p>Going through daily motions while feeling disconnected inside.</p>
          </div>
          <div class="card peach-card reveal" style="--d:0.00s">
            <h3>Deep loneliness inside relationships</h3>
            <p>Feeling unseen or misunderstood even around loved ones.</p>
          </div>
          <div class="card peach-card reveal" style="--d:0.08s">
            <h3>Walking on eggshells</h3>
            <p>Holding back true feelings to avoid conflict or disapproval.</p>
          </div>
          <div class="card peach-card reveal" style="--d:0.00s">
            <h3>Crushing guilt choosing yourself</h3>
            <p>Feeling selfish whenever setting healthy personal boundaries.</p>
          </div>
          <div class="card peach-card reveal" style="--d:0.08s">
            <h3>Carrying invisible heaviness</h3>
            <p>Smiling on the outside while silently struggling to keep it together.</p>
          </div>
          <div class="card peach-card reveal" style="--d:0.00s">
            <h3>Shame around emotional triggers</h3>
            <p>Feeling "broken" or over-reactive when past wounds flare up.</p>
          </div>
          <div class="card peach-card reveal" style="--d:0.08s">
            <h3>Feeling unmoored &amp; isolated</h3>
            <p>Watching life move forward while feeling stuck in grief or change.</p>
          </div>
          <div class="card peach-card reveal" style="--d:0.00s">
            <h3>Quiet fear of never being "enough"</h3>
            <p>Measuring self-worth only by keeping everyone else happy.</p>
          </div>
          <div class="card peach-card reveal" style="--d:0.08s">
            <h3>Nowhere safe to unload</h3>
            <p>Bottling everything up to avoid burdening friends or worrying family.</p>
          </div>
        </div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="split even" style="align-items:center">
          <div class="reveal" style="display:grid;gap:18px"><span class="eyebrow">A gentle starting point</span>
            <h2>Not sure what to call it? <em>Check in first.</em></h2>
            <p class="lead">Our 2-minute emotional wellbeing check-in is private, anonymous and non-diagnostic. Twelve
              short statements, and your reflection shows straight away.</p>
            <div class="cta-row"><a class="btn btn-primary magnet" href="{{ route('home') }}#check-in">Take the 2-minute check-in
                <svg class="ic" aria-hidden="true">
                  <use href="#i-arrow" />
                </svg></a><a class="btn btn-ghost magnet" href="{{ route('book') }}">Book a Session</a></div>
          </div>
          <div>
            <div class="crisis reveal">
              <span class="ico"><svg class="ic" aria-hidden="true">
                  <use href="#i-phone" />
                </svg></span>
              <div><b>Need help right now?</b>
                <p>HealTalks is a non-emergency service. Tele-MANAS is the Government of India's free 24&times;7 mental
                  health helpline.</p>
              </div>
              <div class="nums"><a class="btn btn-primary" href="tel:14416">Call 14416</a><a class="btn btn-ghost"
                  href="tel:18008914416">1-800-891-4416</a></div>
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
