@extends('layouts.site', [
    'title' => 'Our Therapists | Vetted Psychologists at HealTalks',
    'description' => 'Meet the HealTalks team of vetted psychologists. Filter by concern, language and fee, view qualifications, and book a 50-minute online session.',
    'current' => 'therapists',
    'interactive' => true,
])

@section('content')
  <main id="top">
    <section class="page-hero">
      <div class="wrap">
        <span class="eyebrow">Our therapists</span>
        <h1>Meet <em>our team</em></h1>
        <p class="lead">Every therapist is personally vetted by Dr. Saachi Arora for academic rigor, ethics, and
          evidence-based care. See verified qualifications, languages and each therapist's session fee upfront.</p>
        <div class="hero-facts"><span>50 Minute Online Therapy Sessions</span><span>Video or audio-only</span><span>20% OFF on 1st Session with Code: WELCOME20</span></div>
      </div>
    </section>
    <section class="bg-cream sheet ">
      <div class="wrap">
        <div class="offer reveal" style="margin-bottom:28px">
          <div><b>20% OFF on your 1st Session</b>
            <p>Use code <code>WELCOME20</code> at checkout. Valid once per new client, on a single session.</p>
          </div>
          <div class="offer-act"><a class="btn btn-primary magnet" href="{{ route('fees') }}">Explore Therapy Fees and Packages
              <svg class="ic" aria-hidden="true">
                <use href="#i-arrow" />
              </svg></a><small>Avail <b>10% to 25%</b> discount on 4, 8 or 12 session packages</small></div>
        </div>
        <form class="filters reveal" onsubmit="return false" aria-label="Filter therapists">
          <div class="field"><label for="fConcern">What would you like help with?</label><select id="fConcern">
              <option value="">Any concern</option>
              <option value="anxiety">Anxiety & overthinking</option>
              <option value="low-mood">Depression & low mood</option>
              <option value="burnout">Stress & burnout</option>
              <option value="relationships">Relationships & couples</option>
              <option value="family">Family & marriage</option>
              <option value="grief">Grief & loss</option>
              <option value="trauma">Trauma & childhood wounds</option>
              <option value="self-esteem">Self-esteem & confidence</option>
              <option value="transitions">Life transitions</option>
              <option value="career">Career & work</option>
              <option value="ocd">OCD</option>
              <option value="adhd">ADHD</option>
              <option value="postpartum">Postpartum support</option>
              <option value="attachment">Attachment & inner child</option>
              <option value="phobias">Fears & phobias</option>
              <option value="queer">Queer-affirmative therapy</option>
            </select></div>
          <div class="field"><label for="fLang">Language</label><select id="fLang">
              <option value="">Any language</option>
              <option value="English">English</option>
              <option value="Hindi">Hindi</option>
              <option value="Marathi">Marathi</option>
              <option value="Punjabi">Punjabi</option>
              <option value="Gujarati">Gujarati</option>
              <option value="French">French</option>
              <option value="Spanish">Spanish</option>
              <option value="Italian">Italian</option>
              <option value="Portuguese">Portuguese</option>
              <option value="German">German</option>
            </select></div>
          <div class="field"><label for="fFee">Session fee</label><select id="fFee">
              <option value="">Any fee</option>
              <option value="1499">Up to ₹1,499</option>
              <option value="1999">Up to ₹1,999</option>
              <option value="2499">Up to ₹2,499</option>
            </select></div>
          <button class="btn btn-ghost f-reset" type="button">Clear</button>
        </form>
        <p class="t-count" id="tCount" aria-live="polite"></p>
        <div class="t-grid" id="tGrid">
          <article class="t-card reveal" style="--d:0.00s"
            data-concerns="anxiety,low-mood,burnout,relationships,family,grief,trauma,self-esteem,transitions,ocd"
            data-langs="English,Hindi,Marathi" data-fee="2499">
            <a class="t-photo" href="{{ route('therapist', 'saachi-arora') }}" aria-label="View Dr. Saachi Arora's profile"><img
                src="{{ asset('assets/team/dr-saachi-arora.webp') }}" alt="Dr. Saachi Arora, RCI-Registered Clinical Psychologist"
                loading="lazy"><span class="t-fee">₹2,499 &middot; 50 min</span></a>
            <div class="t-body">
              <h3><a href="{{ route('therapist', 'saachi-arora') }}">Dr. Saachi Arora</a></h3>
              <span class="t-role">RCI-Registered Clinical Psychologist</span>
              <div class="t-actions">
                <a class="btn btn-primary" href="{{ route('book', ['t' => 'saachi-arora']) }}">Book</a>
                <a class="btn btn-ghost" href="{{ route('therapist', 'saachi-arora') }}">View profile</a>
              </div>
            </div>
          </article>
          <article class="t-card reveal" style="--d:0.08s"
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
          <article class="t-card reveal" style="--d:0.16s"
            data-concerns="anxiety,low-mood,family,relationships,postpartum,career,burnout"
            data-langs="English,Hindi,Gujarati,French,Spanish,Italian,Portuguese,German" data-fee="1999">
            <a class="t-photo" href="{{ route('therapist', 'pavitra-somaiya') }}" aria-label="View Pavitra Somaiya's profile"><img
                src="{{ asset('assets/team/pavitra-somaiya-new.webp') }}" alt="Pavitra Somaiya, Psychologist , Expressive Art Therapist"
                loading="lazy"><span class="t-fee">₹1,999 &middot; 50 min</span></a>
            <div class="t-body">
              <h3><a href="{{ route('therapist', 'pavitra-somaiya') }}">Pavitra Somaiya</a></h3>
              <span class="t-role">Psychologist &middot; Expressive Art Therapist</span>
              <div class="t-actions">
                <a class="btn btn-primary" href="{{ route('book', ['t' => 'pavitra-somaiya']) }}">Book</a>
                <a class="btn btn-ghost" href="{{ route('therapist', 'pavitra-somaiya') }}">View profile</a>

              </div>
            </div>
          </article>
          <article class="t-card reveal" style="--d:0.24s"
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
        <div class="empty" id="tEmpty" hidden>
          <h3>No one matches all three filters yet</h3>
          <p>Try clearing a filter, or book a 15-minute Discovery Call and we will recommend the best fit on our team.
          </p>
          <div class="cta-row" style="justify-content:center;margin-top:16px"><button class="btn btn-ghost f-reset"
              type="button">Clear filters</button><a class="btn btn-primary" href="{{ route('book', ['t' => 'discovery']) }}">Book a Discovery Call</a></div>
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
