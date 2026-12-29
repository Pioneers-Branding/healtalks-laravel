@extends('layouts.plain', ['title' => 'Guardian consent'])
@use('App\Support\Catalog')

@section('top')
  <a class="bk-home" href="{{ route('home') }}">HealTalks</a>
@endsection

@section('content')
  <h1>Teletherapy consent form</h1>
  <p>For the parent or legal guardian of <b>{{ $order->client_name }}</b>, aged {{ $order->age() }}.</p>
  <section class="bk-card">
    <h2>The booking</h2>
    <p>{{ $order->plan_name }} &middot; {{ $order->format }}<br>With {{ Catalog::name($order->therapist_slug) }}@if ($appointment)<br>First session: {{ $appointment->when() }}@endif</p>
  </section>

@if ($order->guardian_consent_at)
  <section class="bk-card">
    <span class="bk-tag">Signed</span>
    <p>Signed by {{ $order->intake['consent']['name'] }} on {{ Catalog::when($order->guardian_consent_at) }}.</p>
    <p class="bk-muted">The booking details have been emailed to the client. To withdraw your consent, write to <a class="textlink" href="mailto:hello@healtalks.co">hello@healtalks.co</a>.</p>
  </section>
@elseif ($order->status !== 'paid')
  <p class="note-box">This booking is no longer active, so there is nothing to sign.</p>
@else
  <section class="bk-card">
    <h2>Please read before you sign</h2>
    <ul class="ticks">
      <li><b>Online sessions.</b> Sessions take place by private video or audio call with an independent practitioner. They are never recorded.</li>
      <li><b>What stays private.</b> Routine emotional processing, identity exploration and personal reflections stay between the practitioner and the young person.</li>
      <li><b>What you will be told.</b> The practitioner will tell you about clear, imminent threats of suicide, self-harm, sexual violence, abuse, or serious harm to others.</li>
      <li><b>Required by law.</b> Sexual abuse of anyone under 18 must be reported to the authorities under the POCSO Act, 2012.</li>
      <li><b>Not for emergencies.</b> HealTalks is not a crisis service. In an emergency call Tele-MANAS on <a class="textlink" href="tel:14416">14416</a> or 112.</li>
      <li><b>Your young person's agreement.</b> The practitioner will also ask the young person for their own agreement.</li>
    </ul>
    <p class="bk-muted">Full details: <a class="textlink" href="{{ route('terms') }}" target="_blank">Terms and Conditions</a>, <a class="textlink" href="{{ route('privacy-policy') }}" target="_blank">Privacy Policy</a> and <a class="textlink" href="{{ route('refund-policy') }}" target="_blank">Cancellation, Rescheduling &amp; Refund Policy</a>.</p>
  </section>
  <form class="bk-card" method="post" action="{{ route('consent.store', $order->guardian_token) }}">@csrf
    <h2>Your consent</h2>
    <label class="check"><input type="checkbox" name="authority" value="1" required><span>I am the parent or lawful legal guardian of {{ $order->client_name }} and have the legal authority to give this consent.</span></label>
    <label class="check"><input type="checkbox" name="agree" value="1" required><span>I have read the information above. I consent to {{ $order->client_name }} receiving online psychological services on HealTalks, and to S &amp; R Healtalks Psychological Services LLP collecting and processing their personal and sensitive mental health data under the DPDP Act, 2023.</span></label>
    <div class="field"><label for="sig">Type your full name to sign</label><input id="sig" name="signature" type="text" autocomplete="name" minlength="2" maxlength="100" value="{{ old('signature') }}" required></div>
    <button class="btn btn-primary" type="submit">Sign and give consent</button>
  </form>
@endif
@endsection
