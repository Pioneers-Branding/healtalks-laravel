@extends('layouts.profile', [
    'slug' => 'gaurav-ramani',
    'title' => 'Gr. Gaurav Ramani | Counselling Psychologist at HealTalks',
    'description' => 'Gr. Gaurav Ramani, Counselling Psychologist at HealTalks. 4.5 years of experience. Book a 50-minute online session for ₹1,999.',
    'role' => 'Counselling Psychologist · Therapist · Facilitator',
    'credentials' => 'M.Sc. Counselling Psychology • 4.5 Years of Experience',
    'languages' => 'English, Hindi',
    'wordsTitle' => 'About the therapist',
    'concernsTitle' => 'Concerns he is experienced in',
    'facts' => [
        ['Experience', '4.5 years · 2,000+ sessions'],
        ['Languages Spoken', 'English & Hindi'],
        ['Focus', 'Specialises in working with young adults, offers Queer-Affirmative therapy, and focuses on making therapy practical and applicable to everyday life.'],
    ],
    'qualifications' => [
        'M.Sc. Counselling Psychology, Indian Institute of Psychology & Research, Bangalore',
        'B.A. in Social Sciences, Tata Institute of Social Sciences, Tuljapur (Maharashtra)',
        'Additional training: Advanced Diploma in Graphology',
        'Additional training: Queer Affirmative Therapy',
        'Additional training: Couple & Family Therapy',
    ],
    'concerns' => [
        'Anxiety & Stress',
        'Self-Esteem & Confidence',
        'Emotional Regulation',
        'Relationship & Interpersonal Concerns',
        'Academic & Career Concerns',
        'Life Transitions',
        'Adolescent & Young Adult Concerns',
        'Self-Discovery & Personal Growth',
        'Mental Health & Well-being',
        'Life Skills & Personal Development',
        'Workshop Facilitation & Psychoeducation',
        'Child & Juvenile Justice',
        'Community Interventions',
        'Graphology',
    ],
    'approaches' => [
        'CBT',
        'REBT',
        'SFBT',
        'Humanistic Approach',
        'Mindfulness',
        'Strength-Based Approaches',
    ],
])

@section('words')
  <p>Gr. Gaurav is a Counselling Psychologist and facilitator with experience across clinical, educational, corporate, Juvenile Justice Board (JJB), and community settings. His diverse experience has allowed him to work with individuals from different backgrounds and understand the varied personal, emotional, social, and professional challenges they navigate.</p>
  <p>He has experience in individual and group counselling, psychosocial interventions, mental health education, workshop facilitation, and training. He has worked with adolescents, young adults, and adults, with a growing focus on supporting working-age adults through the challenges that often come with relationships, career, transitions, and everyday life.</p>
  <p>Gr. Gaurav works with individuals around concerns such as <b>anxiety and stress, self-esteem and confidence, emotional regulation, relationship concerns, communication difficulties, career and life transitions, and personal growth</b>.</p>
  <p>His approach to therapy is <b>warm, collaborative, and practical</b>. He believes therapy should go beyond simply talking about challenges and help clients develop insights, perspectives, and practical tools that they can carry into their everyday lives. He works at a pace that feels comfortable for the client while creating space for honest reflection and meaningful change.</p>
  <p>Outside of his work, Gr. Gaurav enjoys travelling, crafting, learning, and having meaningful conversations with people from diverse walks of life.</p>
  <div class="note-box"><b>Good to know:</b> Gaurav does not work with clinical disorders or with children below 16 years.</div>
@endsection

@section('more')
  <section class="tp-card">
    <h2 class="tp-label">What clients say about Gaurav</h2>
    <div class="q-grid">
      <figure class="quote"><p>&ldquo;Best session ever. The therapist was really calm and welcoming. It felt like I was able to share my thoughts without any judgments. I look forward to future therapy sessions. Thank you so much for your time!&rdquo;</p><small>HealTalks client</small></figure>
      <figure class="quote"><p>&ldquo;It was just my first session so I don't know what I was expecting honestly but it was a really peaceful session with Gaurav. He is a great listener. I would say that because I ranted about all stupid stuff and he listened to me without any judgement. So I would say it was a successful session.&rdquo;</p><small>HealTalks client</small></figure>
      <figure class="quote"><p>&ldquo;The space to talk about my incidents going way deeper which even I never realised were there. I liked the fact that my therapist was very genuine, and straightforward. Was not over empathetic, but spoke in a way that yes there are problems, but not over exaggerating on them.&rdquo;</p><small>HealTalks client</small></figure>
      <figure class="quote"><p>&ldquo;Didn't feel the need to hold back info or censor myself. I loved the way the entire process was carried out.&rdquo;</p><small>HealTalks client</small></figure>
    </div>
  </section>
@endsection
