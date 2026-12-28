@extends('layouts.profile', [
    'slug' => 'saachi-arora',
    'title' => 'Dr. Saachi Arora | RCI-Registered Clinical Psychologist at HealTalks',
    'description' => 'Dr. Saachi Arora, RCI-Registered Clinical Psychologist at HealTalks. 9 years of clinical practice. Book a 50-minute online session for ₹2,499.',
    'role' => 'RCI-Registered Clinical Psychologist',
    'credentials' => 'Founder & Clinical Lead • RCI CRR-A72541 • 9 Years of Clinical Practice',
    'languages' => 'English, Hindi, Marathi',
    'facts' => [
        ['Experience', '9 years of clinical practice (since 2018)', 'wide'],
        ['Languages Spoken', 'English, Hindi, Marathi'],
        ['Sessions', '5,000+ therapy sessions conducted'],
        ['Mentoring', '15,000+ psychology students mentored'],
        ['Therapy Practice', '1-on-1 online individual therapy, couples counselling, psychometric assessments'],
        ['Registration', 'RCI CRR-A72541'],
    ],
    'qualifications' => [
        'Ph.D. in Psychology, University of Delhi',
        'M.Phil. in Clinical Psychology, Gold Medalist, IHBAS, University of Delhi',
        'M.Sc. in Counselling & Clinical Psychology, Christ University',
        'RCI-Registered Clinical Psychologist, Rehabilitation Council of India (CRR-A72541)',
    ],
    'concerns' => [
        'Anxiety & Chronic Overthinking',
        'OCD',
        'Depression & Low Mood',
        'Workplace Stress & Burnout',
        'Relationship & Couples Conflict',
        'Family Dynamics & Boundary Struggles',
        'Grief & Loss',
        'Trauma & Childhood Wounds',
        'Self-Esteem & Imposter Syndrome',
        'Self-Worth & Body Image Concerns',
        'Major Life Transitions',
    ],
    'approaches' => [
        'Cognitive Behaviour Therapy (CBT)',
        'Trauma-Informed Therapy',
        'Integrative & Eclectic Psychotherapy',
        'Positive Psychology',
        'Solution-Focused Brief Therapy (SFBT)',
        'Clinical Hypnotherapy',
        'REBT',
        'DBT',
        'EMDR',
        'Emotionally Focused Therapy (EFT)',
        'Transactional Analysis',
    ],
])

@section('words')
  <p>I am an RCI-Registered Clinical Psychologist and the Founder of HealTalks, in clinical practice since 2018, with more than 5,000 therapy sessions conducted. My work is rooted in a simple belief: everyone deserves a calm, judgment-free space where they can drop the pressure of having everything figured out and feel truly understood.</p>
  <p>I take an integrative, collaborative approach tailored to your unique pace and life context. Rather than offering one-size-fits-all advice, we work together to understand your emotional and relationship patterns, process past wounds safely, and build practical, evidence-based tools you can carry into everyday life.</p>
  <p><a class="textlink" href="{{ route('founder') }}">Read Dr. Saachi's full story, collaborations and certifications</a></p>
@endsection
