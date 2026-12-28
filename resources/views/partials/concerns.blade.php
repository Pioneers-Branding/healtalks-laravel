{{-- Home page: concerns we support. Swipe carousel up to 1080px wide, a grid of all cards above that. --}}
@php
    // icon colours: k = dark outline, o = orange, s = sand, f = soft green fill, p = peach fill
    $concerns = [
        ['Anxiety, stress, and overthinking', 'Navigating persistent worry, racing thoughts, or daily tension with tools to help you feel calmer and more grounded.',
            '<path class="f k" d="M24 58V49h-5c-3 0-4-2-4-5v-6l-4-2 5-9C16 14 24 6 35 6c12 0 20 9 20 20 0 9-6 13-6 21v11"/><path class="o" d="M35 26c1-2 4-1 4 1 0 4-7 5-9 1-2-6 3-11 9-10 7 1 10 9 6 15-3 4-8 5-11 4"/>'],
        ['Depression and low mood', 'Support for heaviness, fatigue, or feeling disconnected, helping you gently rebuild energy and meaning at your own pace.',
            '<path class="s" d="M38 6v6M20 13l4 4M56 13l-4 4M13 29h6M57 29h6"/><circle class="p s" cx="38" cy="28" r="12"/><path class="f k" d="M17 54a10 10 0 0 1 0-20 14 14 0 0 1 27-2 11 11 0 0 1 3 22z"/>'],
        ['Burnout and work stress', 'Managing exhaustion, pressure, and blurred boundaries so you can step out of survival mode and protect your wellbeing.',
            '<path class="f k" d="M32 36l10 18H22z"/><path class="k" d="M8 41l48-10"/><circle class="p o" cx="17" cy="29" r="8"/><path class="p s" d="M48 8c1 6 3 8 9 9-6 1-8 3-9 9-1-6-3-8-9-9 6-1 8-3 9-9z"/>'],
        ['Relationship conflict and communication', 'Understanding recurring patterns, expressing needs clearly, and building healthier, more connected relationships.',
            '<path class="p o" d="M29 24h24a5 5 0 0 1 5 5v14a5 5 0 0 1-5 5h-1v9l-9-9H29a5 5 0 0 1-5-5V29a5 5 0 0 1 5-5z"/><path class="f k" d="M11 8h26a5 5 0 0 1 5 5v14a5 5 0 0 1-5 5H22l-9 9v-9h-2a5 5 0 0 1-5-5V13a5 5 0 0 1 5-5z"/><path class="k" d="M15 17h18M15 24h11"/>'],
        ['Grief and loss', 'A steady, compassionate space to process loss, change, and the complex emotions that come with letting go.',
            '<path class="p o" d="M32 6c6 7 8 10 8 14a8 8 0 0 1-16 0c0-4 2-7 8-14z"/><path class="k" d="M32 22v8"/><path class="f k" d="M23 30h18v24H23z"/><path class="k" d="M14 54h36M23 38c4 0 4 5 8 5"/>'],
        ['Trauma and past experiences', 'Working through difficult memories and their lasting impact safely, at a pace that feels supportive and manageable.',
            '<path class="f k" d="M32 56S8 42 8 24A13 13 0 0 1 32 17a13 13 0 0 1 24 7c0 18-24 32-24 32z"/><path class="o" d="M22 38l20-14M25 31l4 6M31 27l4 6M37 23l4 6"/>'],
        ['Life transitions', 'Finding clarity and footing through career shifts, moves, breakups, or new chapters that feel uncertain.',
            '<path class="k" d="M32 6v52M22 58h20"/><path class="p o" d="M16 11h30l8 7-8 7H16z"/><path class="f k" d="M48 31H20l-8 7 8 7h28z"/>'],
        ['Self worth and confidence', 'Quieting the inner critic, challenging self-doubt, and developing a steadier, kinder relationship with yourself.',
            '<circle class="f k" cx="32" cy="18" r="11"/><path class="f k" d="M10 58c0-14 9-22 22-22s22 8 22 22z"/><path class="p o" d="M32 54s-8-5-8-10c0-5 6-6 8-2 2-4 8-3 8 2 0 5-8 10-8 10z"/>'],
        ['Boundaries and family dynamics', 'Navigating complex family expectations, guilt, and people-pleasing while learning to set limits with care.',
            '<path class="f k" d="M14 28v28h36V28"/><path class="k" d="M7 32L32 9l25 23"/><path class="p o" d="M32 49s-9-6-9-12c0-5 7-6 9-2 2-4 9-3 9 2 0 6-9 12-9 12z"/>'],
        ['Emotional overwhelm', 'Learning practical ways to slow down intense feelings, regulate stress, and respond rather than react.',
            '<circle class="p s" cx="48" cy="14" r="7"/><path class="f k" d="M5 44C9 24 22 13 36 17c9 3 10 13 3 15-5 1-8-3-6-6-8 2-9 14 1 18h25v12H5z"/><path class="o" d="M11 50c4-3 7-3 11 0s7 3 11 0 7-3 11 0 7 3 10 0"/>'],
    ];
@endphp
<div class="concerns reveal" id="concerns">
  <span class="eyebrow">Concerns we support</span>
  <p class="concerns-lead">Whether you are navigating something specific or simply feeling stuck, our therapists support a wide range of concerns.</p>
  <ul class="cn-track" aria-label="Concerns we support">
    @foreach ($concerns as [$name, $text, $icon])
      <li class="cn-card"><svg viewBox="0 0 64 64" aria-hidden="true">{!! $icon !!}</svg><h3>{{ $name }}</h3><p>{{ $text }}</p></li>
    @endforeach
  </ul>
  <div class="cn-nav" hidden>
    <button type="button" data-cn="-1" aria-label="Previous concern"><svg class="ic" aria-hidden="true"><use href="#i-back" /></svg></button>
    <span class="cn-dots" aria-hidden="true">@foreach ($concerns as $c)<i></i>@endforeach</span>
    <button type="button" data-cn="1" aria-label="Next concern"><svg class="ic" aria-hidden="true"><use href="#i-arrow" /></svg></button>
  </div>
  <p class="cn-hint"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4v9h15M14 8l5 5-5 5" /></svg> Swipe to explore all {{ count($concerns) }} concerns</p>
  <p class="concerns-note">Don't see what you are looking for? <a href="{{ route('contact') }}">Reach out</a> and we will help you find the right therapist.</p>
</div>
