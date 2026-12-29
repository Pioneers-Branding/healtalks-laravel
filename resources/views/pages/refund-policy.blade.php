@extends('layouts.legal', [
    'title' => 'Cancellation, Rescheduling and Refund Policy | HealTalks',
    'description' => 'HealTalks rules for cancelling or rescheduling a session, missed sessions, package refunds with a worked example, and refund timelines.',
    'part' => 'Part III',
    'heading' => 'Cancellation, Rescheduling <em>and Refund Policy</em>',
    'intro' => 'How changes, missed sessions and refunds work for sessions, packages and workshops.',
])

@section('contents')
            <li><a href="#clause-1">Client Cancellations, Rescheduling &amp; No-Show Regulations</a></li>
            <li><a href="#clause-2">Multi-Session Packages, Pro-Rata Refunds &amp; Worked Example</a></li>
            <li><a href="#clause-3">Clinician Unavailability, Reassignment &amp; Operational Continuity</a></li>
            <li><a href="#clause-4">Workshop, Assessment and Corporate Retainer Cancellations</a></li>
            <li><a href="#clause-5">Refund Processing Mechanics and Banking Channels</a></li>
@endsection

@section('legal')

          <h2 id="clause-1"><span>Clause 1.</span> Client Cancellations, Rescheduling &amp; No-Show Regulations</h2>
          <p id="clause-1-1"><b class="n">1.1.</b> <b>The 24-Hour Rule:</b> Clients may reschedule or cancel any scheduled consultation session free of charge, provided the formal request is registered through the Platform dashboard or via email at least twenty-four (24) hours prior to the scheduled session start time.</p>
          <p id="clause-1-2"><b class="n">1.2.</b> <b>Late Cancellations (&lt; 24 Hours):</b> If a Client cancels or requests a rescheduling less than twenty-four (24) hours prior to the scheduled start time, the session fee shall be forfeited in full. The booked slot cannot be reallocated to another client on short notice, and the reserved time has been committed by the Practitioner. No refund, credit note, or cost-free reschedule shall be granted.</p>
          <p id="clause-1-3"><b class="n">1.3.</b> <b>Client No-Shows (15-Minute Rule):</b> Practitioners shall join the designated video consultation portal and wait for a period of fifteen (15) minutes from the scheduled start time. If the Client fails to enter the room within fifteen (15) minutes of the start time, the session is marked as a "Client No-Show", the clinician is released, and 100% of the session fee is forfeited without refund.</p>
          <p id="clause-1-4"><b class="n">1.4.</b> <b>Free Discovery Calls:</b> Complimentary fifteen (15) minute Free Discovery Calls carry no monetary refund value in any circumstance. If a user finds himself or herself unable to attend a booked Discovery Call, it is requested as a matter of courtesy that the slot be rescheduled at least twelve (12) hours in advance using the booking confirmation link so that the available time may be extended to another individual seeking assistance.</p>
          <p id="clause-1-5"><b class="n">1.5.</b> <b>Clinician-Side Outages &amp; Late Rescheduling:</b> Where a session is cancelled late (less than 24 hours prior to the scheduled start time) or missed entirely by the Practitioner, or is disrupted due to platform technical faults, the Client is entitled to an immediate priority reschedule at zero extra charge or a full, unconditional 100% refund. In instances of last-minute clinician cancellations or repeated clinician-side rescheduling, HealTalks may additionally issue a discretionary goodwill service credit (such as a 10%–20% discount on the subsequent booking) or complimentary add-on towards future services. Any internal financial penalties, compensation deductions, or fee withholdings applicable to the clinician are governed strictly by the private Practitioner Agreement and do not form part of this public policy.</p>

          <h2 id="clause-2"><span>Clause 2.</span> Multi-Session Packages, Pro-Rata Refunds &amp; Worked Example</h2>
          <p id="clause-2-1"><b class="n">2.1.</b> <b>Pro-Rata Calculation Formula:</b> Multi-session packages are purchased at discounted bundle rates. Where a Client purchases a multi-session package and subsequently requests a pro-rata cancellation of unconsumed sessions, the refund shall not be calculated by dividing the bundle price equally. Instead, completed sessions are billed at the standard, undiscounted single-session rate (₹1,499/-), and a standard five percent (5%) administrative and payment-gateway processing fee is deducted from the remaining balance.</p>
          <p id="clause-2-2"><b class="n">2.2.</b> <b>Worked Calculation Example:</b></p>
          <ul>
            <li><b>Purchased:</b> 4-Session Package priced at ₹5,396/- (effective discounted rate of ₹1,349/- per session).</li>
            <li><b>Completed:</b> 1 single session consumed by the Client.</li>
            <li><b>Calculation:</b><ul>
              <li>Total amount paid by Client: ₹5,396/-</li>
              <li>Less single session consumed at regular rack rate: ₹1,499/-</li>
              <li>Remaining Gross Refund Balance: ₹3,897/- (₹5,396 – ₹1,499)</li>
              <li>Less 5% administrative/gateway deduction on remaining balance: ₹194.85 (rounded to ₹195/-)</li>
              <li>Net Refund Disbursed to Client: ₹3,702/- (₹3,897 – ₹195).</li>
            </ul></li>
            <li>Net refunds are processed directly back to the original source payment instrument within five (5) to seven (7) business days from approval.</li>
          </ul>

          <h2 id="clause-3"><span>Clause 3.</span> Clinician Unavailability, Reassignment &amp; Operational Continuity</h2>
          <p id="clause-3-1"><b class="n">3.1.</b> <b>Sudden Clinician Separation or Inability to Complete Packages:</b> If a Practitioner departs the Platform, becomes medically incapacitated, or ceases association while a Client has active, unconsumed package sessions remaining:</p>
          <ul>
            <li><b>Dedicated Operations Management:</b> The HealTalks Client Operations Lead (contactable at <a class="textlink" href="mailto:hello@healtalks.co">hello@healtalks.co</a>) takes immediate operational ownership, directly notifying affected Clients within twenty-four (24) hours.</li>
            <li><b>Client Options:</b> The Client shall be offered:<ul>
              <li>An immediate, seamless transfer to another verified Practitioner matched to their clinical needs, with all unconsumed package sessions credited fully to the new clinician at no extra cost; or</li>
              <li>A 100% pro-rata refund for all unconsumed sessions, calculated without applying any standard single-session rate deductions or administrative fees.</li>
            </ul></li>
            <li><b>Final Practitioner Payout Settlement:</b> HealTalks settles final financial accounts and compensation payouts with departing Practitioners in accordance with their executed Practitioner Agreements, retaining the right to withhold sums representing uncompleted client package commitments.</li>
          </ul>
          <p id="clause-3-2"><b class="n">3.2.</b> <b>Package Validity Extensions Due to Scheduling Unavailability:</b> In line with <a class="textlink" href="{{ route('terms') }}#clause-10-3">Part I Clause 10.3</a>, if a Client cannot book their remaining sessions due to an absence of open calendar slots on their Practitioner’s schedule, HealTalks guarantees that the package validity period shall automatically be extended for the duration of the unavailability at zero charge.</p>

          <h2 id="clause-4"><span>Clause 4.</span> Workshop, Assessment and Corporate Retainer Cancellations</h2>
          <p id="clause-4-1"><b class="n">4.1.</b> <b>Single Psychoeducational Workshops:</b> Fees paid for interactive workshops, group psychoeducational webinars, and digital masterclasses are non-refundable once registration is confirmed, as access credentials, seat quotas, and workshop materials are reserved immediately. If HealTalks cancels a workshop, participants shall receive a 100% refund.</p>
          <p id="clause-4-2"><b class="n">4.2.</b> <b>Specialized Assessments:</b> Fees paid for psychometric profiling, clinical inventories, or specialized assessment tools are strictly non-refundable once the unique assessment link, battery, or questionnaire has been generated and dispatched to the User.</p>

          <h2 id="clause-5"><span>Clause 5.</span> Refund Processing Mechanics and Banking Channels</h2>
          <p id="clause-5-1"><b class="n">5.1.</b> <b>Method of Payment:</b> All approved refunds shall be disbursed exclusively through the automated banking rail utilized for the initial purchase (e.g., credit card refund, debit card reversal, net banking credit, or UPI return). No physical cash refunds, money orders, or third-party transfers shall be issued under any circumstances.</p>
          <p id="clause-5-2"><b class="n">5.2.</b> <b>Timeline:</b> HealTalks initiates approved refunds within three (3) business days of approval. Depending on the User's banking institution, gateway network, and settlement clearinghouses, funds typically credit to the User's bank account within five (5) to seven (7) business days following initiation. HealTalks shall furnish banking reference numbers (RRN) upon request to assist with tracing.</p>
@endsection
