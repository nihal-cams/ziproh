@extends('layouts.front')

@section('title', 'From Registration Variation to Contract Award')
@section('meta_description', 'Support to vary registration, build clinical capability and prepare the provider to compete for and win a complex care contract.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-case.jpg') }}')" aria-label="Experience and case studies"><h1>Experience and case studies</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ route('case-studies.index') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> Back to case studies</a></p>
<div class="article__meta"><span class="cat">Complex Care Growth</span></div>
<h2>From Registration Variation to Contract Award</h2><div class="case-chips mb-4"><span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="9" y="3" width="6" height="5" rx="1"/><rect x="3" y="16" width="6" height="5" rx="1"/><rect x="15" y="16" width="6" height="5" rx="1"/><path d="M12 8v4M6 16v-4h12v4"/></svg>3 branches supported</span><span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.5-1.5 1.7-2 3-2s2.5.5 3 2M14 10h4M14 14h4"/></svg>Clinical capability</span><span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="9" r="6"/><path d="M8.5 14.5L7 22l5-3 5 3-1.5-7.5"/></svg>Contract awarded</span></div>
<img class="mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:341/181;object-fit:cover" src="{{ asset('assets/img/case-4.jpg') }}" alt="" width="341" height="181">
<h3>The position we found</h3><p>A provider wanted to grow into complex care across several branches and needed to vary its registration, build clinical capability and present a credible offer to commissioners.</p>
<h3>The action we took with the organisation</h3><p>ZIPROH supported three branches with registration variation, clinical governance, workforce capability and commissioner-ready evidence, working alongside the provider’s leaders throughout.</p>
<h3>The verified outcome</h3><p>The provider strengthened its clinical capability across three branches and was awarded the contract, growing responsibly from reliable foundations.</p>
<div class="article-gate"><h3>Facing a similar challenge?</h3><p class="mb-3">Start with an honest, evidence-led conversation about where your organisation stands today.</p><a class="btn-pill" href="{{ route('contact.index') }}">Talk to ZIPROH about your organisation<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a></div>
</article></div></section>
<section class="cta-wrap">
  <div class="container">
    <div class="cta reveal">
      <h2>Talk to us about where your organisation stands today</h2>
      <p>Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight</p>
      <a class="btn-pill btn-pill--light" href="{{ route('contact.index') }}">Contact ZIPROH<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
    </div>
  </div>
</section>
@endsection
