@extends('layouts.legal', [
    'title' => 'Privacy Policy | HealTalks',
    'description' => 'How HealTalks collects, uses, protects and shares your personal data, your rights under the DPDP Act, and how to reach our Grievance Officer.',
    'part' => 'Part II',
    'heading' => 'Privacy <em>Policy</em>',
    'intro' => 'What personal data we collect, why we need it, how we protect it, and the rights you have over it.',
])

@section('contents')
            <li><a href="#clause-1">Data Fiduciary &amp; Statutory Framework</a></li>
            <li><a href="#clause-2">Categories of Data Collected</a></li>
            <li><a href="#clause-3">Purpose of Data Processing</a></li>
            <li><a href="#clause-4">Grounds for Processing &amp; Explicit Consent</a></li>
            <li><a href="#clause-5">Disclosure and Sharing of Personal Data</a></li>
            <li><a href="#clause-6">International Data Transfers</a></li>
            <li><a href="#clause-7">Security Architecture, Vendor Audits, Retention &amp; Breach Protocols</a></li>
            <li><a href="#clause-8">Rights of the Data Principal</a></li>
            <li><a href="#clause-9">Grievance Redressal &amp; Inter-Departmental Routing Framework</a></li>
@endsection

@section('legal')

          <h2 id="clause-1"><span>Clause 1.</span> Data Fiduciary &amp; Statutory Framework</h2>
          <p id="clause-1-1"><b class="n">1.1.</b> S &amp; R Healtalks Psychological Services LLP (hereinafter referred to as "HealTalks", "we" or "us") functions as a Data Fiduciary within the meaning of India's Digital Personal Data Protection Act, 2023 (hereinafter referred to as the "DPDP Act") and remains committed to safeguarding personal and mental health data in strict consonance with the confidentiality obligations under the Mental Healthcare Act, 2017 and the Information Technology (Reasonable Security Practices and Procedures and Sensitive Personal Data or Information) Rules, 2011.</p>
          <p id="clause-1-2"><b class="n">1.2.</b> <b>DPDP Act Timeline &amp; Voluntary Interim Safeguards:</b></p>
          <p>The Parliament of India enacted the Digital Personal Data Protection Act, 2023 ("DPDP Act 2023"). While certain core statutory provisions of the DPDP Act 2023 await central executive notification and the operationalization of the Data Protection Board of India (with major systemic compliance guidelines projected to come into full force by May 2027), HealTalks has voluntarily, proactively engineered its technical and data handling systems to comply with the baseline privacy architecture of the DPDP Act 2023. In the interim, HealTalks processes all data in strict adherence to:</p>
          <ul>
            <li>The Information Technology Act, 2000;</li>
            <li>The Information Technology (Reasonable Security Practices and Procedures and Sensitive Personal Data or Information) Rules, 2011 ("SPDI Rules");</li>
            <li>Section 23 of the Mental Healthcare Act, 2017;</li>
            <li><b>Core privacy principles:</b> strict Data Minimization, unequivocal Purpose Limitation, Explicit Consent, End-to-End Encryption, and access to Grievance Redressal.</li>
          </ul>

          <h2 id="clause-2"><span>Clause 2.</span> Categories of Data Collected</h2>
          <p>Strictly guided by the principle of data minimization, HealTalks collects only such limited personal particulars as are reasonably required for providing the service opted by a user, comprising full name, age or date of birth (solely to verify completion of eighteen years of age or obtain verifiable consent from a parent or legal guardian under Section 9 of the DPDP Act in respect of adolescents aged fourteen to seventeen years), email address, WhatsApp or mobile telephone number, city or timezone, and details of one emergency contact person collected prior to the first full therapy session. In addition to contact particulars, HealTalks processes brief concerns voluntarily disclosed by a user during appointment booking, Free Discovery Calls or automated intake chat, along with confidential clinical session notes and psychological assessment records maintained solely by the treating psychologist. It is specifically placed on record that live audio or video therapy sessions are never recorded, stored or retained on HealTalks servers. All financial transactions are routed securely through Razorpay, and HealTalks receives only payment confirmation IDs and basic billing metadata without ever capturing or storing full debit or credit card numbers, CVV digits or UPI PINs.</p>
          <p><b>HealTalks collects the following categories of data:</b></p>
          <ul>
            <li><b>Account &amp; Demographic Identifiers:</b> Full legal name, date of birth, age, biological sex, gender identity, preferred pronouns, mobile phone number, personal email address, and residential city/state.</li>
            <li><b>Adolescent &amp; Guardian Identifiers:</b> Guardian’s verified legal name, guardian phone number, proof of parental/guardianship status, adolescent client assent, and residential address.</li>
            <li><b>Sensitive Personal Data &amp; Health Records:</b> Self-reported emotional health history, intake screening forms, therapist clinical case notes, psychological assessment responses, previous psychiatric history, emergency contact details, and session progress documentation.</li>
            <li><b>Transactional &amp; Financial Identifiers:</b> Masked billing details, unified payment interface (UPI) transaction references, order IDs, and payment gateway confirmation tokens. HealTalks does not store unencrypted credit card numbers, debit card numbers, CVVs, or bank net-banking passwords.</li>
            <li><b>Technical Metadata:</b> IP addresses, browser types, session timestamps, and device operating systems collected automatically via standard analytical cookies.</li>
          </ul>

          <h2 id="clause-3"><span>Clause 3.</span> Purpose of Data Processing</h2>
          <p id="clause-3-1"><b class="n">3.1.</b> <b>Data collected by HealTalks is processed strictly for the following defined objectives:</b></p>
          <ul>
            <li>Facilitating the matching of Clients with suitable, qualified Practitioners;</li>
            <li>Generating, booking, rescheduling, and executing telepsychotherapy appointments;</li>
            <li>Processing financial payments, generating GST invoices, and issuing refunds;</li>
            <li>Maintaining ongoing clinical records, clinical case continuity, and care summaries;</li>
            <li>Fulfilling statutory obligations, such as mandatory child abuse reporting under the POCSO Act, 2012, or compliance with court orders;</li>
            <li>Internal platform quality audits, bug tracking, and resolving technical service tickets.</li>
          </ul>
          <p id="clause-3-2"><b class="n">3.2.</b> <b>Cookies and Tracking Technologies:</b> As on the effective date of this Policy, the Platform utilises only essential technical session cookies strictly necessary for secure website operation and appointment scheduling, and has not integrated Meta Pixel, Google Analytics, Microsoft Clarity or any third-party advertising or behavioral tracking scripts onto the website. It is further clarified for full transparency that if and when HealTalks commences paid advertising campaigns in the future and chooses to deploy Meta Pixel or website analytics tools to assess visitor traffic and advertising performance on general public informational pages, no such tracker shall ever be placed inside confidential clinical records, session notes, intake submissions or anonymous check-in quiz flows, and prior to activating any such script on public pages, this Policy shall first be suitably updated and a clear cookie and tracking consent notice shall be presented to visitors on the website.</p>
          <p id="clause-3-3"><b class="n">3.3.</b> <b>Data Collection for Self-Reflection Check-in on the website:</b> With respect to the 12-question 2-Minute Emotional Wellbeing Check-In self-reflection quiz hosted on the Platform, it is expressly clarified that the said tool operates exclusively through simple rule-based arithmetic yielding a reflection score between 0 and 36 points across four everyday wellbeing areas, and neither employs any artificial intelligence model nor transmits answers to any external algorithm for scoring or interpretation. The reflection summary is displayed immediately on screen without requiring any name, age, mobile number, email address or account login. An email ID or WhatsApp number is accepted strictly on an optional basis only where a visitor voluntarily elects to enter the same in the self-save box to receive a one-time copy of his or her reflection snapshot, and any contact detail submitted solely for that one-time dispatch is never added to any promotional or marketing list.</p>

          <h2 id="clause-4"><span>Clause 4.</span> Grounds for Processing &amp; Explicit Consent</h2>
          <p>Processing of personal and sensitive health data on the Platform is conducted solely on the basis of your freely given, specific, informed, unconditional, and unambiguous consent. In accordance with DPDP principles, you maintain the legal right to withhold or withdraw consent at any time, subject to the understanding that withdrawal of consent for clinical record processing may require the immediate, lawful termination of active psychological services.</p>

          <h2 id="clause-5"><span>Clause 5.</span> Disclosure and Sharing of Personal Data</h2>
          <p>Pursuant to Section 6 of the DPDP Act, personal data submitted to HealTalks is processed strictly upon free, specific, informed and unambiguous consent of the user, solely for scheduling and delivering Free Discovery Calls, fifty (50) minute online therapy sessions, assessments, support groups or educational trainings, sending automated booking confirmations, calendar invites and WhatsApp or email appointment reminders, matching users with an appropriate psychologist from the panel, retaining statutory clinical records under the Mental Healthcare Act, 2017, and raising tax or GST invoices as required by law.</p>
          <p>HealTalks does not sell, rent, lease, or trade personal or clinical health data to third-party marketing companies, advertisers, or data brokers. Data is disclosed strictly to the following recipients:</p>
          <ul>
            <li><b>The Assigned Practitioner:</b> Your selected clinician receives full access to your clinical intake responses and case history to deliver care.</li>
            <li><b>Payment Gateways &amp; Processors:</b> Regulated, RBI-compliant payment processing partners (e.g., Razorpay, Cashfree, Stripe) receive standard transaction parameters solely to process session payments.</li>
            <li><b>Infrastructure Cloud Providers:</b> Cloud data centers hosting our encrypted databases, subject to strict data processing agreements.</li>
            <li><b>Statutory &amp; Law Enforcement Authorities:</b> Disclosures made strictly pursuant to mandatory legal duties under <a class="textlink" href="{{ route('terms') }}#clause-6-2">Clause 6.2 of Part I</a>.</li>
          </ul>

          <h2 id="clause-6"><span>Clause 6.</span> International Data Transfers</h2>
          <p>Where electronic data is backed up, stored, or processed on secure cloud server instances located outside India, HealTalks ensures that such cross-border data flows comply fully with the transfer standards prescribed under Section 16 of the DPDP Act 2023, ensuring the recipient country has not been restricted by Central Government notification, and ensuring equivalent organizational and technological data protection standards are enforced.</p>

          <h2 id="clause-7"><span>Clause 7.</span> Security Architecture, Vendor Audits, Retention &amp; Breach Protocols</h2>
          <p>That personal and clinical records entrusted to HealTalks are protected through technical and organizational safeguards including encryption in transit (TLS/HTTPS) and at rest (AES-256) coupled with strict Role-Based Access Control (RBAC) confining visibility strictly to the treating clinician and authorized clinical governance. Clinical notes and psychological assessment records are securely retained for a minimum period of three (3) years, or longer wherever compelled by Indian law, so as to preserve clients' statutory right of access under Section 25 of the Mental Healthcare Act, 2017, following which such records are securely deleted or irreversibly anonymized. In the unfortunate event of any personal data breach, HealTalks shall issue requisite notification to the Data Protection Board of India as well as affected Data Principals strictly in terms of Section 8(6) of the DPDP Act.</p>
          <p id="clause-7-1"><b class="n">7.1.</b> <b>Security Standards:</b> HealTalks maintains reasonable security practices and procedures in compliance with Rule 8 of the SPDI Rules and international standard ISO/IEC 27001 equivalents:</p>
          <ul>
            <li><b>Transport Layer Security (TLS 1.3 / HTTPS):</b> Enforced across all platform endpoints and communications.</li>
            <li><b>Advanced Encryption Standard (AES-256):</b> Enforced for all sensitive clinical records, therapist notes, and personally identifiable data stored at rest.</li>
            <li><b>Role-Based Access Control (RBAC):</b> Tight administrative controls ensuring that HealTalks technical staff cannot view unencrypted therapist-client case notes.</li>
          </ul>
          <p id="clause-7-2"><b class="n">7.2.</b> <b>Practitioner Data Protocols &amp; Vendor Safeguards:</b></p>
          <ul>
            <li>HealTalks executes strict Data Processing Agreements with third-party infrastructure and software vendors, independently verifying that their technical and organizational security controls match or exceed HealTalks’ high standards.</li>
            <li><b>Practitioners are contractually and technically restricted:</b> clinical case notes must be created and stored solely within the encrypted, authorized HealTalks clinical infrastructure. Practitioners are prohibited from writing, exporting, or storing Client clinical notes on unsecured personal devices, personal Google Drives, or local drives.</li>
            <li>Practitioners are provided direct instructions regarding internal data hygiene, password controls, authorized access parameters, and the mandatory procedure to report any suspected breach, lost hardware, or compromised login credentials to the Data Protection Officer immediately.</li>
          </ul>
          <p id="clause-7-3"><b class="n">7.3.</b> <b>Data Retention Floor &amp; Post-Separation Custody:</b> Clinical case notes, treatment plans, and intake evaluations are retained in our secure, encrypted archive for a baseline floor of at least three (3) years following the date of the final completed consultation or account closure, in alignment with the standard three-year limitation period under the Limitation Act, 1963 for civil or professional negligence claims and medico-legal best practice (or longer where required by applicable state Clinical Establishments enactments, ongoing legal disputes, or in respect of minor clients where statutory limitation runs until majority plus the statutory window). Section 25 of the Mental Healthcare Act, 2017 governs the client’s right to access those retained records rather than prescribing the retention duration itself. When a Practitioner ceases their engagement with HealTalks, S &amp; R Healtalks Psychological Services LLP acts as the permanent administrative and legal custodian of the encrypted clinical record archive, ensuring that former Practitioners do not retain copies while ensuring ongoing client access under Section 25 MHCA 2017.</p>
          <p id="clause-7-4"><b class="n">7.4.</b> <b>Breach Notification Protocol:</b> In the event of a confirmed or suspected digital security breach, unauthorized access, or leak of personal data, HealTalks shall execute its Data Breach Incident Response Plan:</p>
          <ul>
            <li>HealTalks shall notify the affected Data Principals (Users) without undue delay, outlining the nature of the breach, affected data categories, and recommended mitigation actions;</li>
            <li>HealTalks shall file statutory notification reports with the Indian Computer Emergency Response Team (CERT-In) within mandatory statutory reporting timelines, and with the Data Protection Board of India in accordance with Section 8(6) of the DPDP Act 2023 upon its full operationalization.</li>
          </ul>

          <h2 id="clause-8"><span>Clause 8.</span> Rights of the Data Principal</h2>
          <p>Every user as a Data Principal under the DPDP Act enjoys statutory rights to call for a summary of personal data processed by HealTalks together with identities of authorized data processors such as Razorpay or communication and scheduling service providers, to seek correction, completion or updating of any inaccurate personal record, to withdraw consent or request erasure of personal contact details at any time (subject always to mandatory retention prescribed under the Mental Healthcare Act, 2017 and Indian taxation laws), to nominate another individual under Section 14 of the DPDP Act to exercise such rights in the event of death or incapacity, and to raise any grievance before the Grievance Officer named hereunder with the further right to approach the Data Protection Board of India if the same remains unresolved.  In accordance with modern data protection principles, you possess the following actionable rights regarding your personal data held by HealTalks:</p>
          <ul>
            <li><b>Right to Access &amp; Summary:</b> The right to obtain a digital summary of personal data maintained by us and identities of data fiduciaries with whom it has been shared.</li>
            <li><b>Right to Correction &amp; Erasure:</b> The right to request the correction of inaccurate data, completion of incomplete data, or erasure of personal demographic data no longer required for the purposes for which it was collected (subject to statutory clinical retention floors).</li>
            <li><b>Right of Grievance Redressal:</b> The right to file an administrative complaint regarding data handling with our designated Grievance Officer.</li>
            <li><b>Right to Nominate:</b> The right to formally nominate an individual who, in the event of your death or incapacity, shall exercise your privacy rights under applicable law.</li>
          </ul>

          <h2 id="clause-9"><span>Clause 9.</span> Grievance Redressal &amp; Inter-Departmental Routing Framework</h2>
          <p id="clause-9-1"><b class="n">9.1.</b> In accordance with Rule 5(9) of the SPDI Rules, Rule 3(2) of the Information Technology (Intermediary Guidelines) Rules, 2021, and the DPDP Act 2023, HealTalks has appointed a dedicated Grievance Redressal Officer:</p>
          <ul>
            <li><b>Name:</b> Dr. Saachi Arora</li>
            <li><b>Designation:</b> Grievance Redressal Officer &amp; Designated Partner</li>
            <li><b>Entity:</b> S &amp; R Healtalks Psychological Services LLP</li>
            <li><b>Office Address:</b> House Number 715, Sector 32, Narsi Village, Karnal, Haryana – 132001, India</li>
            <li><b>Operating Office:</b> Mumbai, Maharashtra</li>
            <li><b>Central Grievance Email:</b> <a class="textlink" href="mailto:hello@healtalks.co">hello@healtalks.co</a></li>
            <li><b>Statutory Timelines:</b> Written complaints are acknowledged within forty-eight (48) business hours and resolved within fifteen (15) calendar days from receipt.</li>
          </ul>
          <p>Any privacy query, request or complaint may be communicated in writing via email to <a class="textlink" href="mailto:hello@healtalks.co">hello@healtalks.co</a>, whereupon receipt shall be acknowledged within forty-eight (48) hours and reasonable endeavour shall be made to resolve the grievance within fifteen (15) days.</p>
          <p id="clause-9-2"><b class="n">9.2.</b> <b>Inter-Departmental Complaint Routing Matrix:</b></p>
          <p><b>To provide rapid, specialized dispute resolution, HealTalks routes formal communications according to the following administrative structure:</b></p>
          <div class="legal-table" tabindex="0" role="region" aria-label="Complaint routing"><table><thead><tr><th scope="col">Category</th><th scope="col">Scope of Complaint / Dispute</th><th scope="col">Designated Officer and Contact</th><th scope="col">Routing Email</th><th scope="col">SLA Resolution Timeline</th></tr></thead><tbody>
            <tr><th scope="row">Category A: Privacy &amp; Data Protection</th><td>Data access, record requests, deletion, DPDP rights, breach notifications, and privacy issues.</td><td>Dr. Saachi Arora (Grievance &amp; Data Protection Officer) <a class="textlink" href="mailto:hello@healtalks.co">hello@healtalks.co</a></td><td><a class="textlink" href="mailto:hello@healtalks.co">hello@healtalks.co</a></td><td>Acknowledgment: 48 Hrs<br>Resolution: 15 Days</td></tr>
            <tr><th scope="row">Category B: Billing &amp; Payments</th><td>Transaction errors, double deductions, pro-rata refund calculations, and package validity issues.</td><td>Dr. Saachi Arora (Grievance &amp; Data Protection Officer) <a class="textlink" href="mailto:hello@healtalks.co">hello@healtalks.co</a></td><td><a class="textlink" href="mailto:hello@healtalks.co">hello@healtalks.co</a></td><td>Acknowledgment: 24 Hrs<br>Resolution: 5–7 Days</td></tr>
            <tr><th scope="row">Category C: Clinical Care &amp; Conduct</th><td>Practitioner professional decorum, clinical boundaries, scope concerns, and ethics.</td><td>Dr. Saachi Arora (Grievance &amp; Data Protection Officer) <a class="textlink" href="mailto:hello@healtalks.co">hello@healtalks.co</a></td><td><a class="textlink" href="mailto:hello@healtalks.co">hello@healtalks.co</a></td><td>Acknowledgment: 24 Hrs<br>Initial Review: 7 Days</td></tr>
          </tbody></table></div>
          <p><b>Note:</b> When submitting a grievance via email, please include the relevant category (Privacy, Billing, or Clinical) in the subject line to ensure prompt routing and expedited internal resolution.</p>
          <p>All complaints sent to <a class="textlink" href="mailto:hello@healtalks.co">hello@healtalks.co</a> are reviewed by our Grievance Officer, Dr. Saachi, and acknowledged within 24 to 48 hours of receipt. Depending on the nature of the concern, billing and clinical reviews are resolved within 5 to 7 days, while data protection and privacy requests are resolved within 15 days.</p>
@endsection
