@php($payOnline = config('healtalks.online_payments'))
@extends('layouts.site', [
    'title' => 'Book a Session | Online Therapy at HealTalks',
    'description' => 'Book online therapy at HealTalks: pick your therapist, choose a single 50-minute session or a package, '.(config('healtalks.online_payments') ? 'select a slot and pay securely' : 'and select a slot').'. From ₹1,499.',
    'interactive' => true,
])

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/book-form.css') }}?v={{ filemtime(public_path('assets/css/book-form.css')) }}">
@endpush

@section('content')
  <main id="top">
    <section class="page-hero">
      <div class="wrap">
        <span class="eyebrow">Book a session</span>
        <h1>Warm, confidential online therapy, <em>starting at ₹1,499</em></h1>
        <p class="lead">Every therapist is personally vetted by Dr. Saachi Arora for academic rigor, ethics, and
          evidence-based care. See verified qualifications, languages and each therapist's session fee upfront.</p>
        <div class="hero-facts"><span>50 Minute Online Therapy Sessions</span><span>Video or audio-only</span><span>20% OFF on 1st Session with Code: WELCOME20</span></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="book" id="bookFlow" style="scroll-margin-top:90px">
          <div>
            <ol class="stepper"><li><i>1</i><span>Therapist</span></li><li><i>2</i><span>Session</span></li><li><i>3</i><span>Slot</span></li><li><i>4</i><span>{{ $payOnline ? 'Pay' : 'Details' }}</span></li></ol>

            <div class="bpanel" data-step="0">
              <h2>Who would you like to speak with?</h2>
              <p>Each therapist's fee is for one 50-minute session. <a class="textlink" href="{{ route('therapists') }}">Read their profiles</a></p>
              <div class="opts" id="bWho"></div>
              <div class="bnav"><span></span><button class="btn btn-primary" type="button" data-next>Continue <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></button></div>
            </div>

            <div class="bpanel" data-step="1" hidden>
              <h2>Choose your session</h2>
              <p>Start with one session, or save with a package. Package sessions are booked one slot at a time, at your own pace.</p>
              <div class="opts" id="bPlan"></div>
              <div class="bnav"><button class="btn btn-ghost" type="button" data-prev>Back</button><button class="btn btn-primary" type="button" data-next>Continue <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></button></div>
            </div>

            <div class="bpanel" data-step="2" hidden>
              <h2>Pick your slot</h2>
              <p>These are the times open right now.{{ $payOnline ? ' Your slot is held for you while you pay.' : '' }}</p>
              <p class="msg err" id="bSlotMsg" role="alert" hidden></p>
              <div id="bCal"></div>
              <div class="bnav"><button class="btn btn-ghost" type="button" data-prev>Back</button><button class="btn btn-primary" type="button" data-next>Continue <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></button></div>
            </div>

            <div class="bpanel" data-step="3" hidden>
              <h2 id="bFormTitle">{{ $payOnline ? 'Your Details, Emergency Contact & Payment' : 'Your Details & Emergency Contact' }}</h2>
              <p>We send your confirmation and joining link to the email you enter here.</p>
              <form class="opts" id="bForm">
                <fieldset class="bf"><legend>A. Client Details <small>(Required)</small></legend>
                  <div class="bf-row"><label for="bName">Full Name</label><input id="bName" name="name" type="text" autocomplete="name" minlength="2" maxlength="100" required></div>
                  <div class="bf-row"><label for="bDob">Date of Birth / Age<small id="bAge" aria-live="polite"></small></label><div><input id="bDob" name="dob" type="date" autocomplete="bday" min="1900-01-02" max="{{ today()->toDateString() }}" required><p class="msg err" id="bYoung" role="alert" hidden>HealTalks can only support clients aged 14 or older. If a younger child needs help now, please call Tele-MANAS on 14416 (free, 24&times;7).</p></div></div>
                  <div class="bf-row"><label for="bEmail">Email Address</label><input id="bEmail" name="email" type="email" autocomplete="email" maxlength="190" required></div>
                  <div class="bf-row"><label for="bPhone">Phone / WhatsApp Number</label><input id="bPhone" name="phone" type="tel" autocomplete="tel" maxlength="20" required></div>
                  <div class="bf-row"><label for="bCity">Current City &amp; State<small>Where you will attend sessions from</small></label><input id="bCity" name="city" type="text" minlength="2" maxlength="120" required></div>
                </fieldset>
                <fieldset class="bf" id="bEmergency"><legend>B. Emergency Contact <small>(Required)</small></legend>
                  <div class="bf-row"><label for="eName">Emergency Contact Full Name</label><input id="eName" name="ec_name" type="text" autocomplete="off" minlength="2" maxlength="100" required></div>
                  <div class="bf-row"><label for="eRel">Relationship to Client</label><select id="eRel" name="ec_relation" required><option value="">Please choose</option>@foreach (App\Support\Intake::RELATIONS as $r)<option>{{ $r }}</option>@endforeach</select></div>
                  <div class="bf-row"><label for="ePhone">Emergency Contact Phone Number<small>Used strictly if a call drops during an active safety crisis</small></label><input id="ePhone" name="ec_phone" type="tel" autocomplete="off" maxlength="20" required></div>
                </fieldset>
                <fieldset class="bf" id="bGuardian" hidden disabled><legend>C. Parent / Legal Guardian Details <small>(Age 14&ndash;17)</small></legend>
                  <div class="bf-row"><label for="gName">Parent / Legal Guardian Full Name</label><input id="gName" name="g_name" type="text" autocomplete="off" minlength="2" maxlength="100" required></div>
                  <div class="bf-row"><label for="gRel">Relationship to Minor</label><select id="gRel" name="g_relation" required><option value="">Please choose</option>@foreach (App\Support\Intake::GUARDIANS as $r)<option>{{ $r }}</option>@endforeach</select></div>
                  <div class="bf-row"><label for="gEmail">Guardian Email Address<small>Used to send the verifiable consent form link before Session 1</small></label><input id="gEmail" name="g_email" type="email" autocomplete="off" maxlength="190" required></div>
                  <div class="bf-row"><label for="gPhone">Guardian Phone Number</label><input id="gPhone" name="g_phone" type="tel" autocomplete="off" maxlength="20" required></div>
                  <div class="bf-row"><label for="sName">Secondary Emergency Contact<small>Name &amp; Phone (Optional)</small></label><div class="bf-two"><input id="sName" name="ec2_name" type="text" autocomplete="off" maxlength="100" placeholder="Name"><input name="ec2_phone" type="tel" autocomplete="off" maxlength="20" placeholder="Phone" aria-label="Secondary emergency contact phone"></div></div>
                </fieldset>
                {{-- hidden for the free Discovery Call, which only needs section A --}}
                <div class="opts" id="bFull">
                <div class="field"><label for="bCoupon">Promo code</label><div class="coupon"><input id="bCoupon" type="text" placeholder="WELCOME20" autocomplete="off"><button class="btn btn-ghost" type="button" id="bCouponBtn">Apply</button></div></div>
                <p class="msg" id="bCouponMsg" hidden></p>
                <div class="bf-info" id="informedConsent"><h3>Informed Consent</h3>
                  <p>Sessions are held online by private video or audio call and are never recorded. What you share is confidential, except where there is an imminent risk of serious harm to you or someone else, or where the law requires it to be reported. HealTalks is a non-emergency service: in a crisis, call Tele-MANAS on <a class="textlink" href="tel:14416">14416</a>. Please also read our <a class="textlink" href="{{ route('terms') }}" target="_blank">Terms and Conditions</a>.</p></div>
                <h3 class="bf-title">Consent Confirmation</h3>
                <label class="check"><input type="checkbox" id="bConsent" autocomplete="off"><span>I confirm the details above are accurate and that I am <b>18 years or older</b> (or providing parent/guardian details for a client aged 14&ndash;17, whose Session 1 will be confirmed only after the guardian signs the consent form sent to their email). I have read the <b>Informed Consent</b> above and voluntarily consent to begin online psychological services on HealTalks.</span></label>
                <label class="check"><input type="checkbox" id="bConsent2" autocomplete="off"><span>I explicitly consent to <b>S &amp; R Healtalks Psychological Services LLP</b> collecting and processing my personal and sensitive mental health data under the <b>DPDP Act, 2023</b>, and I agree to the <a class="textlink" href="{{ route('privacy-policy') }}" target="_blank">Privacy Policy</a> and <a class="textlink" href="{{ route('refund-policy') }}" target="_blank">Cancellation, Rescheduling &amp; Refund Policy</a>.</span></label>
                </div>
                <p class="bf-agree" id="bFreeAgree" hidden>By confirming, you agree to our <a class="textlink" href="{{ route('terms') }}" target="_blank">Terms and Conditions</a> and to HealTalks using these details to arrange your call, as set out in our <a class="textlink" href="{{ route('privacy-policy') }}" target="_blank">Privacy Policy</a>.</p>
                <button class="btn btn-ghost" id="bPay" type="submit" disabled><span id="bPayText">{{ $payOnline ? 'Continue to secure payment' : 'Confirm booking' }}</span> <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></button>
                <p class="msg" id="bMsg" role="status" hidden></p>
                <a class="btn btn-ghost" id="bWa" href="#" target="_blank" rel="noopener"><svg class="ic" aria-hidden="true"><use href="#i-chat" /></svg> Ask a question on WhatsApp first</a>
                <p class="note-box" id="bMinorNote" hidden>The client is under 18, so this session is <b>not confirmed</b> until the parent or guardian signs the consent form. We keep the slot for up to {{ config('healtalks.consent_hours') }} hours.{{ $payOnline ? '' : ' You don\'t pay anything now.' }}</p>
                <p class="note-box" id="bFreeNote" hidden>This call is free, one per new client. It is confirmed straight away. If you can't make it, please move it at least 12 hours before so someone else can use the time.</p>
                <p class="note-box" id="bNote">{{ $payOnline ? 'Payment is handled securely by Razorpay. Your appointment is confirmed as soon as you pay.' : 'You don\'t pay anything now. Your appointment is confirmed straight away, and our team will contact you about payment.' }} Reschedule or cancel free of charge up to 24 hours before your session.</p>
              </form>
              <div class="bnav"><button class="btn btn-ghost" type="button" data-prev>Back</button><span></span></div>
            </div>
          </div>

          <aside class="summary" aria-live="polite">
            <h3>Your booking</h3>
            <dl>
              <div><dt>Therapist</dt><dd id="sWho">Not chosen yet</dd></div>
              <div><dt>Session</dt><dd id="sPlan">—</dd></div>
              <div><dt>Format</dt><dd id="sFormat">—</dd></div>
              <div><dt>Slot</dt><dd id="sSlot">—</dd></div>
              <div><dt>Saving</dt><dd id="sOff">—</dd></div>
            </dl>
            <div class="total"><span>Total</span><b id="sTotal">—</b></div>
            <small id="sNote">Choose a therapist to see your fee.</small>
            <small><svg class="ic" aria-hidden="true"><use href="#i-shield" /></svg> Zero recording &middot; RCI ethics &middot; DPDP privacy</small>
          </aside>
        </div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Good to know before you book</span>
          <h2>Clear, <em>kind</em> policies</h2>
        </div><div class="pg-grid c2"><div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-chat" /></svg></span><h3>Centralized 15-Minute Discovery Call</h3><p>Not sure which therapist fits best? Book a free 15-minute call with our Clinical Lead or Counselling Psychologist to ask questions about therapy and get matched cleanly (free, one call per new client).</p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-screen" /></svg></span><h3>50-minute online sessions (video or audio)</h3><p>All standard sessions are 50 minutes via private link. Package sessions can be scheduled one slot at a time at your own pace within validity (45 / 75 / 105 days).</p></div>
          <div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-clock" /></svg></span><h3>24-hour reschedule &amp; cancellation policy</h3><p>Reschedule or cancel free of charge up to 24 hours before your slot; cancellations within 24 hours or missed sessions without notice are charged in full.</p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-loop" /></svg></span><h3>Package refunds</h3><p>Unused sessions within validity (45 / 75 / 105 days) are refunded pro-rata after deducting completed sessions at standard single-session rates and a 5% gateway/administrative fee.</p></div></div>
      </div>
    </section>
    <section class="bg-sand sheet ">
      <div class="wrap">
        <div class="crisis reveal">
          <span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-phone" /></svg></span>
          <div><b>Need help right now?</b><p>HealTalks is a non-emergency service. Tele-MANAS is the Government of India's free 24&times;7 mental health helpline.</p></div>
          <div class="nums"><a class="btn btn-primary" href="tel:14416">Call 14416</a><a class="btn btn-ghost" href="tel:18008914416">1-800-891-4416</a></div>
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
