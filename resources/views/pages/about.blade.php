@extends('layouts.site', [
    'title' => 'About HealTalks | Psychologist-Led Mental Health Care in India',
    'description' => 'HealTalks is a psychologist-led mental health organisation making evidence-based emotional care accessible, confidential and stigma-free across India.',
    'current' => 'about',
])

@section('content')
  <main id="top">
    <section class="page-hero has-art">
      <div class="wrap">
        <div class="hero-copy">
        <span class="eyebrow">About HealTalks</span>
        <h1>Warm, ethical &amp; <em>psychologist-led</em> mental health care across India</h1>
        <p class="lead">HealTalks is a 100% online mental health platform led by experienced psychologists, built to make mental health care and wellbeing simple, confidential, and judgment-free across India.</p>
        <div class="hero-facts"><span>100% online</span><span>Led by an RCI-registered clinical psychologist</span><span>Individuals, couples &amp; families</span></div>
        </div>
        <div class="hero-art"><img src="{{ asset('assets/img/hero-about.webp') }}" alt="A calm counselling corner with two armchairs" width="1168" height="880"></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="split">
          <div class="stick reveal"><span class="eyebrow">Who we are</span><h2>Care that feels <em>human</em></h2><div class="stick-art"><img src="{{ asset('assets/img/sec-about.webp') }}" alt="A warm, sunlit living room corner" loading="lazy" width="1168" height="880"></div></div>
          <div class="prose reveal">
            <p>HealTalks is a 100% online mental health platform led by experienced psychologists. We offer confidential therapy, support groups, and wellbeing programs designed to help you feel heard and supported in your everyday life. You do not need to have everything figured out before reaching out. You just bring what is on your mind, and we meet you with warmth, privacy, and genuine care.</p>
            <p>Alongside supporting individuals and communities, we also partner with organizations to build healthier workplaces through tailored corporate wellbeing programs, and mentor aspiring psychologists through practical clinical trainings.</p>
            <blockquote>Everyone deserves at least one safe, judgment-free space where they can drop the pressure of holding everything together and truly be heard.</blockquote>
            <p>Dr. Saachi Arora, Founder &amp; Clinical Lead</p>
            <div class="cta-row"><a class="btn btn-primary magnet" href="{{ route('founder') }}">Meet our founder <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a><a class="btn btn-ghost magnet" href="{{ route('therapists') }}">Meet Our Team</a></div>
          </div>
        </div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="split even" style="align-items:start">
          <div class="prose reveal">
            <span class="eyebrow">Our story</span>
            <h2>Why we built <em>HealTalks</em></h2>
            <p>Every day, thousands of people navigate quiet anxiety, career burnout, relationship hurt, and family pressure while appearing completely fine on the outside. Many delay reaching out for support because taking the first step feels daunting. You might wonder where to begin, whether a therapist will truly understand your life context, or if your privacy will remain safe.</p>
            <p>We founded HealTalks to bridge the gap between impersonal therapy apps and intimidating clinical spaces. Here, genuine human warmth meets high ethical standards. You always know the exact qualifications of the psychologist you choose, how your sessions work, and that your emotional safety comes first.</p>
          </div>
          <div class="card dark-card reveal" style="--d:0.08s"><span class="label">Clinical leadership</span><h3>Led and Vetted by Clinical Expertise</h3>
            <p>HealTalks is founded and clinically led by Dr. Saachi Arora (PhD, M.Phil, RCI-Registered Clinical Psychologist, CRR-A72541), bringing over 9 years of clinical practice, 1,000+ clients supported, and 15,000+ psychology students mentored across India.</p>
            <p>Every therapist at HealTalks is personally interviewed, credential-verified, and mentored by Dr. Saachi Arora. Our team upholds ongoing peer supervision, evidence-based practice, and strict adherence to Indian mental health ethics.</p>
          </div>
        </div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="head center reveal">
          <span class="eyebrow">What we stand for</span>
          <h2>Three promises behind <em>every session</em></h2>
        </div><div class="pg-grid c3"><div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-shield" /></svg></span><h3>Clinical Integrity</h3><p>Every therapist is vetted for academic rigor, ethical boundaries, and evidence-based practice.</p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-heart" /></svg></span><h3>Warm &amp; Non-Judgmental</h3><p>A safe space to share without fear of judgment, with zero cold call-centers or pushy sales.</p></div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-book" /></svg></span><h3>100% Confidential and Judgment-Free</h3><p>We follow strict Mental Healthcare Act, 2017 and DPDP Act, 2023 privacy standards. Live sessions are never recorded, and nothing is ever shared with your family, partner, or employer.</p></div></div>
        <div class="reveal" style="margin-top:34px;display:grid;justify-items:center;gap:14px;text-align:center"><a class="btn btn-primary magnet" href="{{ route('therapists') }}">Get 20% OFF on your 1st Session <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a><p style="margin-top:8px;font-weight:600;color:var(--ink)">Have questions before booking?</p><div class="cta-row" style="justify-content:center"><a class="btn-line" href="{{ route('book', ['t' => 'discovery']) }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><rect x="3.5" y="5" width="17" height="15" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/></svg>Book a 15-Minute Discovery Call</a><span class="final-or or-inline">or</span><a class="btn-line" href="https://wa.me/919702200633?text=Hi%20HealTalks%2C%20I%20have%20a%20question%20about%20starting%20therapy." target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.2a9.7 9.7 0 0 0-8.4 14.6L2.3 21.7l5-1.3A9.7 9.7 0 1 0 12 2.2zm0 17.7a8 8 0 0 1-4.1-1.1l-.3-.2-3 .8.8-2.9-.2-.3A8 8 0 1 1 12 19.9zm4.4-6c-.2-.1-1.4-.7-1.7-.8-.2-.1-.4-.1-.5.1l-.8.9c-.1.2-.3.2-.5.1a6.5 6.5 0 0 1-3.2-2.8c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.5-.4h-.5a.9.9 0 0 0-.6.3 2.7 2.7 0 0 0-.9 2c0 1.2.9 2.3 1 2.5.1.2 1.7 2.6 4.2 3.7 1.6.7 2.2.7 3 .6.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .1-1.1l-.5-.3z"/></svg>Reach Out via WhatsApp</a></div></div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="head split reveal">
          <div style="display:grid;gap:14px">
            <span class="eyebrow">Our four core pillars</span>
            <h2>One ecosystem, <em>four ways</em> we care</h2>
            <p class="lead">Personal and community care first, followed by applied clinical training and corporate wellbeing.</p>
          </div>
          <a class="btn btn-primary magnet" href="{{ route('services') }}">Explore our services <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a>
        </div>
        <div class="pillars-grid">
          <a class="pillar-card reveal" href="{{ route('services') }}#therapy">
            <div class="pillar-media">
              <img src="{{ asset('assets/img/adult.webp') }}" alt="1-on-1 and couples online therapy" loading="lazy">
              <span class="pillar-num">01</span>
            </div>
            <div class="pillar-body">
              <div style="display:grid;gap:10px">
                <div class="pillar-top"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-heart" /></svg></span><span class="label">Individuals &amp; Couples</span></div>
                <h3>Individual and Couples Therapy</h3>
                <p>Confidential and Judgement-Free 50-minute therapy sessions for individuals and couples, thoughtfully held over video or audio call from the comfort of your home. Find steady, compassionate care for anxiety, overthinking, low mood, burnout, relationship challenges, grief, and healing from past trauma at your own pace.</p>
              </div>
              <span class="pillar-go">Explore therapy <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></span>
            </div>
          </a>
          <a class="pillar-card reveal" style="--d:0.08s" href="{{ route('services') }}#groups">
            <div class="pillar-media">
              <img src="{{ asset('assets/img/listen-p1.webp') }}" alt="Facilitated peer support groups" loading="lazy">
              <span class="pillar-num">02</span>
            </div>
            <div class="pillar-body">
              <div style="display:grid;gap:10px">
                <div class="pillar-top"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-users" /></svg></span><span class="label">Community Care</span></div>
                <h3>Facilitated Peer Support Groups</h3>
                <p>Guided, small-group circles led by trained psychologists, creating a warm, non-judgmental community where shared experiences ease the isolation of carrying things alone.</p>
              </div>
              <span class="pillar-go">Explore support circles <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></span>
            </div>
          </a>
          <a class="pillar-card reveal" style="--d:0.16s" href="{{ route('services') }}#training">
            <div class="pillar-media">
              <img src="{{ asset('assets/img/workshop.webp') }}" alt="Clinical training and mentorship" loading="lazy">
              <span class="pillar-num">03</span>
            </div>
            <div class="pillar-body">
              <div style="display:grid;gap:10px">
                <div class="pillar-top"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-book" /></svg></span><span class="label">Students &amp; Early-Career</span></div>
                <h3>Applied Clinical Trainings and Mentorship</h3>
                <p>Skill-building workshops and supervision programs helping psychology students and early-career practitioners bridge the gap between textbook knowledge and compassionate, ethical therapy.</p>
              </div>
              <span class="pillar-go">Explore trainings <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></span>
            </div>
          </a>
          <a class="pillar-card reveal" style="--d:0.24s" href="{{ route('services') }}#corporate">
            <div class="pillar-media">
              <img src="{{ asset('assets/img/corporate.webp') }}" alt="Corporate wellbeing and Employee Assistance Programs" loading="lazy">
              <span class="pillar-num">04</span>
            </div>
            <div class="pillar-body">
              <div style="display:grid;gap:10px">
                <div class="pillar-top"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-building" /></svg></span><span class="label">Organisations</span></div>
                <h3>Workplace and Corporate Wellbeing</h3>
                <p>Practical, psychology-led workshops and burnout-prevention programs designed to help teams and leaders build healthier, emotionally sustainable workplaces.</p>
              </div>
              <span class="pillar-go">Explore corporate <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></span>
            </div>
          </a>
        </div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Mental health 101</span>
          <h2>Who's who in <em>mental health care</em></h2>
          <p class="lead">In India, titles in mental health carry strict legal and clinical meanings. Here is what each one means, so you know exactly who you are speaking to.</p>
        </div><div class="pg-grid c3">
          <div class="card reveal"><span class="label">Talk therapy &amp; guidance</span><h3>Counselling Psychologist</h3><p>Holds an M.A. or M.Sc. in Psychology. Supports individuals and couples with everyday life stressors, anxiety, relationship difficulties, workplace burnout, self-esteem, and life transitions through evidence-based talk therapy.</p></div>
          <div class="card dark-card reveal" style="--d:.08s"><span class="label">RCI-registered specialist</span><h3>Clinical Psychologist</h3><p>Holds an RCI-recognised qualification with an M.Phil in Clinical Psychology and an active CRR registration number (for example Dr. Saachi Arora, CRR-A72541). A legally protected title in India; trained in clinical diagnosis, complex trauma, and psychotherapy.</p></div>
          <div class="card reveal" style="--d:.16s"><span class="label">Medical doctor &middot; not on our panel</span><h3>Psychiatrist</h3><p>Holds an M.B.B.S. &amp; M.D. in Psychiatry and prescribes psychiatric medication. Psychologists do not prescribe medication. If a psychiatric evaluation would help, your therapist will guide you toward appropriate medical care.</p></div>
        </div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">What we hope you find here</span>
          <h2>Ten things people <em>come looking for</em></h2>
          <p class="lead">These are the needs our clients tell us about most often. They shape how we listen, plan and care.</p>
        </div><div class="pg-grid c2"><div class="card reveal" style="--d:0.00s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">01</span><div><h3>A safe, non-judgmental space</h3><p style="margin-top:6px">Somewhere to speak honestly without censoring or pretending.</p></div></div><div class="card reveal" style="--d:0.08s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">02</span><div><h3>To feel genuinely heard &amp; validated</h3><p style="margin-top:6px">Warm human empathy rather than cold, textbook advice.</p></div></div><div class="card reveal" style="--d:0.00s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">03</span><div><h3>A calmer, quieter mind</h3><p style="margin-top:6px">Relief from constant overthinking, dread, and emotional restlessness.</p></div></div><div class="card reveal" style="--d:0.08s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">04</span><div><h3>Practical everyday coping tools</h3><p style="margin-top:6px">Grounded strategies you can use in real moments of overwhelm.</p></div></div><div class="card reveal" style="--d:0.00s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">05</span><div><h3>Guilt-free personal boundaries</h3><p style="margin-top:6px">Knowing how to protect your peace while honoring relationships.</p></div></div><div class="card reveal" style="--d:0.08s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">06</span><div><h3>Deeper emotional connection</h3><p style="margin-top:6px">Communicating clearly and feeling truly understood by your partner.</p></div></div><div class="card reveal" style="--d:0.00s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">07</span><div><h3>Healing without re-traumatization</h3><p style="margin-top:6px">Working through past hurt gently at a pace that feels safe.</p></div></div><div class="card reveal" style="--d:0.08s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">08</span><div><h3>Clarity &amp; self-trust</h3><p style="margin-top:6px">Confidence to make life decisions without constant self-doubt.</p></div></div><div class="card reveal" style="--d:0.00s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">09</span><div><h3>Complete privacy &amp; control</h3><p style="margin-top:6px">Confidential sessions (with audio-only comfort) and zero pressure.</p></div></div><div class="card reveal" style="--d:0.08s;grid-template-columns:auto 1fr;column-gap:18px;align-items:start"><span class="k">10</span><div><h3>Lasting inner resilience</h3><p style="margin-top:6px">Moving from surviving day-to-day to feeling grounded and whole.</p></div></div></div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Our ethical commitment</span>
          <h2>Clinical safety, <em>always</em></h2>
        </div><div class="split even" style="align-items:center">
          <div class="reveal"><ul class="ticks"><li><b>Non-emergency outpatient care.</b> HealTalks is an online mental health and training platform, not an emergency service.</li><li><b>Informed consent</b> before every engagement.</li><li><b>Strict non-recording rules</b> across all video and audio sessions.</li><li><b>Crisis escalation protocols</b> through Tele-MANAS (14416 / 1-800-891-4416).</li><li><b>No overnight cures or guaranteed outcomes.</b> We promise honest, steady, evidence-based care.</li></ul></div>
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
