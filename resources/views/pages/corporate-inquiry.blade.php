@extends('layouts.site', [
    'title' => 'Corporate Wellbeing Inquiry | HealTalks for HR & People Teams',
    'description' => 'Tell HealTalks about your team. Employee Assistance Programs, live wellbeing workshops and a free 15-minute HR Discovery Call for HR and People teams across India.',
    'current' => 'services',
    'interactive' => true,
])

@section('content')
  <main id="top">
    <section class="bg-cream" id="hr-inquiry" style="padding-top:clamp(140px,15vw,190px)">
      <div class="wrap">
        <div class="split even" style="align-items:start">
          <div class="reveal" style="display:grid;gap:18px"><span class="eyebrow">For HR &amp; People teams</span>
            <h2>Tell us about <em>your team</em></h2>
            <p class="lead">Share a few details and our corporate wellbeing team will get back to you within two working
              days with options that fit your team size and budget.</p>
            <ul class="ticks">
              <li>Employee Assistance Programs with confidential 1-on-1 therapy credits.</li>
              <li>Live 60 to 90 minute workshops on stress, burnout and emotional resilience.</li>
              <li>Anonymised usage insights only. Employers never see who uses the service.</li>
            </ul>
            <div class="cta-row"><a class="btn btn-ghost magnet" href="#hName" data-hr-call>Book a 15-Minute HR
                Discovery Call</a></div>
          </div>
          <form class="form reveal" id="hrForm">
            <div class="full"><span class="eyebrow">HR inquiry form</span>
              <h2 style="font-size:clamp(1.7rem,3vw,2.3rem);margin-top:10px">Partner with HealTalks</h2>
            </div>
            <div class="field"><label for="hName">Your name</label><input id="hName" name="name" data-label="Name"
                required autocomplete="name"></div>
            <div class="field"><label for="hRole">Designation</label><input id="hRole" name="role"
                data-label="Designation" required autocomplete="organization-title" placeholder="HR Manager"></div>
            <div class="field"><label for="hCompany">Company name</label><input id="hCompany" name="company"
                data-label="Company" required autocomplete="organization"></div>
            <div class="field"><label for="hSize">Team size</label><select id="hSize" name="size"
                data-label="Team size">
                <option>Under 50</option>
                <option>50 to 200</option>
                <option>200 to 1,000</option>
                <option>1,000+</option>
              </select></div>
            <div class="field"><label for="hEmail">Work email</label><input id="hEmail" type="email" name="email"
                data-label="Work email" required autocomplete="email" placeholder="you@company.com"></div>
            <div class="field"><label for="hPhone">Phone number</label><input id="hPhone" type="tel" name="phone"
                data-label="Phone" required autocomplete="tel" placeholder="+91 98765 43210"></div>
            <div class="field full"><label for="hNeed">Interested in</label><select id="hNeed" name="need"
                data-label="Interested in">
                <option>15-minute HR Discovery Call</option>
                <option>Employee Assistance Program (therapy credits)</option>
                <option>Workshops and webinars</option>
                <option>Both</option>
                <option>Not sure yet</option>
              </select></div>
            <div class="field full"><label for="hMsg">Anything we should know?</label><textarea id="hMsg" name="message"
                data-label="Message" placeholder="Goals, timelines, locations or questions"></textarea></div>
            <div class="cta-row full"><button class="btn btn-primary" type="submit">Send inquiry <svg class="ic"
                  aria-hidden="true">
                  <use href="#i-arrow" />
                </svg></button></div>
            <p class="msg full" id="hrMsg" hidden aria-live="polite"></p>
          </form>
        </div>
      </div>
    </section>


  </main>
@endsection
