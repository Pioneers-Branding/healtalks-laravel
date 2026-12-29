<?php

/*
| Fees, packages, therapists and booking rules. This is the only place to change them:
| the pages, the calendars and the amount charged all read this file.
| On a live server run "php artisan config:cache" after a change.
|
| Working hours are not set here. Each therapist sets their own at /admin/hours.
*/
return [
    // Sent to the browser (never put anything private in this block)
    'public' => [
        'whatsapp' => '919702200633',
        'email' => 'hello@healtalks.co',
        'crmEndpoint' => '', // CRM webhook URL for "Join as a therapist" (blank = WhatsApp)

        'discovery' => ['price' => 0, 'minutes' => 15], // free: no payment step, one call per new client
        'coupon' => ['code' => 'WELCOME20', 'percent' => 20],
        'sessionMinutes' => 50,
        'slotMinutes' => 60, // time each booking blocks in the calendar: session plus break
        'slotDays' => 14,    // how many days ahead clients can book, starting tomorrow

        'packages' => [
            ['id' => 'single', 'name' => 'Single session', 'sessions' => 1, 'off' => 0, 'days' => 0, 'note' => 'One 50-minute session'],
            ['id' => 'p4', 'name' => '4-Session Unpack', 'sessions' => 4, 'off' => 10, 'days' => 45, 'note' => '4 × 50-min sessions · valid 45 days'],
            ['id' => 'p8', 'name' => '8-Session Rewire', 'sessions' => 8, 'off' => 20, 'days' => 75, 'note' => '8 × 50-min sessions · valid 75 days'],
            ['id' => 'p12', 'name' => '12-Session Deep Transform', 'sessions' => 12, 'off' => 25, 'days' => 105, 'note' => '12 × 50-min sessions · valid 105 days'],
        ],

        'therapists' => [
            [
                'slug' => 'saachi-arora', 'name' => 'Dr. Saachi Arora', 'short' => 'Dr. Saachi', 'initials' => 'SA',
                'role' => 'RCI-Registered Clinical Psychologist · Founder & Clinical Lead',
                'photo' => 'assets/team/dr-saachi-arora.webp', 'fee' => 2499, 'discovery' => true,
            ],
            [
                'slug' => 'tanya-chadha', 'name' => 'Tanya Chadha', 'short' => 'Tanya', 'initials' => 'TC',
                'role' => 'Counselling Psychologist',
                'photo' => 'assets/team/Tanya-chadha.webp', 'fee' => 1499, 'discovery' => true,
            ],
            [
                'slug' => 'pavitra-somaiya', 'name' => 'Pavitra Somaiya', 'short' => 'Pavitra', 'initials' => 'PS',
                'role' => 'Psychologist · Expressive Art Therapist',
                'photo' => 'assets/team/pavitra-somaiya-new.webp', 'fee' => 1999, 'discovery' => false,
            ],
            [
                'slug' => 'gaurav-ramani', 'name' => 'Gr. Gaurav Ramani', 'short' => 'Gaurav', 'initials' => 'GR',
                'role' => 'Counselling Psychologist · Facilitator',
                'photo' => 'assets/team/gr-gaurav-ramani.webp', 'fee' => 1999, 'discovery' => false,
            ],
        ],
    ],

    'hold_minutes' => 15,     // how long a slot is kept while the client pays
    'consent_hours' => 48,    // how long a slot waits for a guardian's signature (clients aged 14-17)
    'change_hours' => 24,     // free reschedule / cancel up to this long before
    'max_holds_per_ip' => 5,
    'admin_email' => env('BOOKING_ADMIN_EMAIL', 'hello@healtalks.co'),

    // Off: bookings are confirmed at once and the fee is collected outside the website.
    // On: clients pay through Razorpay before a booking is confirmed (needs the keys below).
    'online_payments' => (bool) env('ONLINE_PAYMENTS', false),

    'razorpay' => [
        'key' => env('RAZORPAY_KEY_ID'),
        'secret' => env('RAZORPAY_KEY_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
    ],

    // Local testing: skips Razorpay. Ignored in production and for visitors on other computers.
    'demo_payments' => (bool) env('DEMO_PAYMENTS', false),
];
