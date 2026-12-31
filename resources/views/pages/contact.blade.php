@extends('layouts.site', [
    'title' => 'Contact and Crisis Help | HealTalks',
    'description' => 'Contact HealTalks on WhatsApp or email for online therapy bookings and enquiries. In a crisis, call Tele-MANAS on 14416 or 1-800-891-4416, open 24x7.',
    'current' => 'contact',
    'interactive' => true,
])

@section('content')
  <main id="top">
    <section class="page-hero has-art">
      <div class="wrap">
        <div class="hero-copy">
        <span class="eyebrow">Contact and crisis help</span>
        <h1>We are here, and <em>we are listening</em></h1>
        <p class="lead">Reach the HealTalks team for bookings, questions and partnerships. If you are in crisis, please use the helplines below right away.</p>
        
        </div>
        <div class="hero-art"><img src="{{ asset('assets/img/hero-contact.webp') }}" alt="A writing desk with a phone, notepad and fresh flowers" width="1168" height="880"></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="crisis reveal" style="margin-bottom:28px">
          <span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-phone" /></svg></span>
          <div><b>In immediate distress or having thoughts of self-harm?</b><p>HealTalks is a non-emergency outpatient service and cannot respond to emergencies. Please call Tele-MANAS, the Government of India's free 24&times;7 mental health helpline, or go to your nearest hospital emergency room.</p></div>
          <div class="nums"><a class="btn btn-primary" href="tel:14416">Tele-MANAS 14416</a><a class="btn btn-ghost" href="tel:18008914416">1-800-891-4416</a><a class="btn btn-ghost" href="tel:112">Emergency 112</a></div>
        </div>
        <div class="split even">
          <div class="reveal" style="display:grid;gap:20px">
            <span class="eyebrow">Talk to our team</span><h2>Ways to <em>reach us</em></h2>
            <ul class="contact-list">
              <li><a href="tel:+919702200633"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-phone" /></svg></span><span><small>Phone</small><b>+91 97022 00633</b></span></a></li>
              <li><a href="https://wa.me/919702200633?text=Hi%20HealTalks%2C%20I%20would%20like%20to%20book%20a%20therapy%20session."><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-chat" /></svg></span><span><small>WhatsApp</small><b>+91 97022 00633</b></span></a></li>
              <li><a href="mailto:hello@healtalks.co"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-book" /></svg></span><span><small>Email</small><b>hello@healtalks.co</b></span></a></li>
              <li><a href="{{ route('book', ['t' => 'discovery']) }}"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-clock" /></svg></span><span><small>Free 15-minute Discovery Call</small><b>Talk to our clinical team</b></span></a></li>
              <li><a href="{{ route('book') }}"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-heart" /></svg></span><span><small>Ready to begin?</small><b>Book a session</b></span></a></li>
              <li><div><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-screen" /></svg></span><span><small>Where we are</small><b>100% online, across India</b></span></div></li>
            </ul>
            <div class="social" style="display:flex;gap:10px">
              <a class="btn btn-ghost" href="https://www.instagram.com/healtalks.co" aria-label="Instagram"><svg class="ic"><use href="#i-ig" /></svg> Instagram</a>
              <a class="btn btn-ghost" href="https://www.linkedin.com/company/healtalks" aria-label="LinkedIn"><svg class="ic"><use href="#i-in" /></svg> LinkedIn</a>
              <a class="btn btn-ghost" href="https://www.facebook.com/healtalks.co" aria-label="Facebook"><svg class="ic"><use href="#i-fb" /></svg> Facebook</a>
            </div>
          </div>
          <form class="form reveal" id="contactForm" accept-charset="UTF-8" action="https://app.formester.com/forms/BqQcVxKlY/submissions" method="POST">
            <input type="hidden" name="form_name" value="Contact message">
            <div class="full"><span class="eyebrow">Send a message</span><h2 style="font-size:clamp(1.7rem,3vw,2.3rem);margin-top:10px">How can we help?</h2></div>
            <div class="field full"><label for="cName">Your name</label><input id="cName" name="name" required autocomplete="name"></div>
            <div class="field"><label for="cPhone">Phone number</label><input id="cPhone" type="tel" name="phone" required autocomplete="tel" placeholder="+91 98765 43210"></div>
            <div class="field"><label for="cEmail">Email</label><input id="cEmail" type="email" name="email" required autocomplete="email" placeholder="you@example.com"></div>
            <div class="field full"><label for="cTopic">I'm writing about</label><select id="cTopic" name="topic"><option>Starting therapy</option><option>An existing booking</option><option>Support groups</option><option>Clinical training &amp; mentorship</option><option>Corporate wellbeing</option><option>Something else</option></select></div>
            <div class="field full"><label for="cMsg">Message</label><textarea id="cMsg" name="message" required></textarea><span class="hint">Please don't share urgent or crisis details here. Use the helplines above.</span></div>
            <div class="cta-row full"><button class="btn btn-primary" type="submit">Submit now <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></button></div>
          </form>
        </div>
      </div>
    </section>
    <section class="bg-paper sheet ">
      <div class="wrap">
        <div class="head  reveal">
          <span class="eyebrow">Other enquiries</span>
          <h2>For <em>organisations, students</em> and therapists</h2>
        </div><div class="pg-grid c3"><div class="card  reveal"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-building" /></svg></span><h3>Corporate wellbeing</h3><p>Workshops and confidential employee therapy allowances for your team. <a class="textlink" href="https://wa.me/919702200633?text=Hi%20HealTalks%2C%20I%20would%20like%20to%20enquire%20about%20Corporate%20Wellbeing.">Partner with us</a></p></div>
          <div class="card  reveal" style="--d:0.08s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-book" /></svg></span><h3>Clinical training</h3><p>Applied workshops and supervision for psychology students. <a class="textlink" href="{{ route('services') }}#training">See training</a></p></div>
          <div class="card  reveal" style="--d:0.16s"><span class="ico"><svg class="ic" aria-hidden="true"><use href="#i-users" /></svg></span><h3>Join our team</h3><p>Counselling and clinical psychologists are welcome to apply. <a class="textlink" href="{{ route('join') }}">Apply now</a></p></div></div>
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
