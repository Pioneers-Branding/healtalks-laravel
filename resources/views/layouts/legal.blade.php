{{-- The three legal pages: terms, privacy-policy, refund-policy.
     Pass: title, description, part, heading, intro. Sections: contents (list of clauses), legal (the text). --}}
@extends('layouts.site')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/legal.css') }}?v={{ filemtime(public_path('assets/css/legal.css')) }}">
@endpush

@section('content')
  <main id="top">
    <section class="page-hero legal-hero">
      <div class="wrap">
        <span class="eyebrow">{{ $part }}</span>
        <h1>{!! $heading !!}</h1>
        <p class="lead">{{ $intro }}</p>
        <div class="hero-facts"><span>S &amp; R Healtalks Psychological Services LLP</span><span>LLPIN ACE-1866</span></div>
      </div>
    </section>
    <section class="bg-cream sheet">
      <div class="wrap legal-grid">
        <aside class="legal-side">
          <nav class="legal-pages" aria-label="Legal pages">
            @foreach (['terms' => 'Terms and Conditions', 'privacy-policy' => 'Privacy Policy', 'refund-policy' => 'Cancellation and Refunds'] as $page => $name)
            <a href="{{ route($page) }}" @if (request()->routeIs($page)) aria-current="page" @endif>{{ $name }}</a>
            @endforeach
          </nav>
          <details class="legal-toc" open>
            <summary>On this page</summary>
            <ol>
@yield('contents')
            </ol>
          </details>
        </aside>
        <article class="legal-text">
@yield('legal')
        </article>
      </div>
    </section>
  </main>
@endsection
