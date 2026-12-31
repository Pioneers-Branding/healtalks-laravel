<footer class="site sheet">
  <div class="wrap">
    <div class="foot-crisis">
      <div>
        <h3>In a crisis? Help is open 24&times;7.</h3>
        <p>HealTalks is a non-emergency outpatient service. If you or someone you know is in immediate distress or having thoughts of self-harm, please call Tele-MANAS, the Government of India mental health helpline, or go to your nearest hospital emergency room.</p>
      </div>
      <div class="nums">
        <a class="btn btn-primary" href="tel:14416"><svg class="ic" aria-hidden="true"><use href="#i-phone" /></svg> Tele-MANAS 14416</a>
        <a class="btn btn-glass" href="tel:18008914416">1-800-891-4416</a>
      </div>
    </div>
    <div class="foot five">
      <div>
        <div class="brand-foot"><img src="{{ asset('assets/img/healtalks-logo.png') }}" alt="HealTalks: where healing begins with feeling heard" loading="lazy" width="668" height="195"></div>
        <p>Warm, ethical, psychologist-led care across India. 100% online, confidential and stigma-free.</p>
        <p style="margin-top:14px;font-size:.92rem">Operated by S &amp; R Healtalks Psychological Services LLP &middot; India &middot; 100% Online Remote Care &amp; Training</p>
        <p style="margin-top:10px"><a href="mailto:hello@healtalks.co">hello@healtalks.co</a><br><a href="tel:+919702200633">+91 97022 00633</a></p>
        <div class="social">
          <a href="https://www.facebook.com/healtalks.co" aria-label="Facebook"><svg class="ic"><use href="#i-fb" /></svg></a>
          <a href="https://www.instagram.com/healtalks.co" aria-label="Instagram"><svg class="ic"><use href="#i-ig" /></svg></a>
          <a href="https://www.linkedin.com/company/healtalks" aria-label="LinkedIn"><svg class="ic"><use href="#i-in" /></svg></a>
        </div>
      </div>
      <div>
        <h4>Start therapy</h4>
        <ul>
          <li><a href="{{ route('therapists') }}">Our therapists</a></li>
          <li><a href="{{ route('services') }}">Our services</a></li>
          <li><a href="{{ route('what-we-help-with') }}">What we help with</a></li>
          <li><a href="{{ route('online-therapy') }}">How online therapy works</a></li>
          <li><a href="{{ route('first-session') }}">Your first session</a></li>
          <li><a href="{{ $bookUrl }}">Book a session</a></li>
        </ul>
      </div>
      <div>
        <h4>HealTalks</h4>
        <ul>
          <li><a href="{{ route('about') }}">About HealTalks</a></li>
          <li><a href="{{ route('founder') }}">Our founder</a></li>
          <li><a href="{{ route('fees') }}">Fees and packages</a></li>
          <li><a href="{{ route('faqs') }}">FAQs</a></li>
          <li><a href="{{ route('resources') }}">Resources</a></li>
          <li><a href="{{ route('join') }}">Join as a therapist</a></li>
        </ul>
      </div>
      <div>
        <h4>Help &amp; safety</h4>
        <ul>
          <li><a href="{{ route('contact') }}">Contact and crisis help</a></li>
          <li><a href="{{ route('privacy') }}">Privacy and confidentiality</a></li>
          <li><a href="https://wa.me/919702200633?text=Hi%20HealTalks%2C%20I%20would%20like%20to%20book%20a%20therapy%20session.">WhatsApp support</a></li>
          <li><a href="tel:14416">Tele-MANAS: 14416</a></li>
          <li><a href="tel:18008914416">1-800-891-4416</a></li>
        </ul>
      </div>
    </div>
    <div class="disclaimer"><b>Clinical safety &amp; ethical commitment:</b> HealTalks is a non-emergency outpatient online mental health &amp; training platform. All sessions follow informed consent, strict non-recording rules, and crisis escalation protocols. In an immediate crisis, please call Tele-MANAS (24&times;7 Govt. of India helpline) on <a href="tel:14416">14416</a> or <a href="tel:18008914416">1-800-891-4416</a>, or dial <a href="tel:112">112</a> and go to your nearest hospital.</div>
    <div class="legal"><span>&copy; 2026 HealTalks &middot; Operated by S &amp; R Healtalks Psychological Services LLP. All rights reserved.</span><span><a href="{{ route('terms') }}">Terms &amp; conditions</a> &nbsp;&middot;&nbsp; <a href="{{ route('privacy-policy') }}">Privacy policy</a> &nbsp;&middot;&nbsp; <a href="{{ route('refund-policy') }}">Cancellation &amp; refund policy</a></span></div>
  </div>
  <div class="wordmark" aria-hidden="true">HealTalks</div>
</footer>

<div class="dock" id="dock">
  <a href="{{ request()->routeIs('home') ? '' : route('home') }}#check-in"><svg class="ic" aria-hidden="true"><use href="#i-pulse" /></svg>Check-in</a>
  <a href="https://wa.me/919702200633?text=Hi%20HealTalks%2C%20I%20would%20like%20to%20book%20a%20therapy%20session."><svg class="ic" aria-hidden="true"><use href="#i-chat" /></svg>WhatsApp</a>
  <a class="main" href="{{ $bookUrl }}">Book a Session <svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></a>
</div>
