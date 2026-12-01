@extends('layouts.front')

@section('title', 'From Application to Registered Provider')
@section('meta_description', 'End-to-end support to establish the people, systems, documentation and governance required for regulated care.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-case.jpg') }}')" aria-label="Experience and case studies"><h1>Experience and case studies</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ route('case-studies.index') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> Back to case studies</a></p>
<div class="article__meta"><span class="cat">CQC Registration</span></div>
<h2>From Application to Registered Provider</h2><div class="case-chips mb-4"><span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" fill="currentColor" stroke="none"/><path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2"/></svg>Successful registration</span><span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5z"/><path d="M8.5 12l2.5 2.5L16 9.5"/></svg>Strong foundations</span><span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9z" fill="currentColor"/></svg>Ongoing inspection readiness</span></div>
<img class="mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:341/181;object-fit:cover" src="{{ asset('assets/img/case-2.jpg') }}" alt="" width="341" height="181">
<h3>The position we found</h3><p>A new provider needed to prepare a credible application and demonstrate that its people, systems and governance were ready for regulated care.</p>
<h3>The action we took with the organisation</h3><p>ZIPROH supported the provider from application through to registration, helping to establish the governance framework, controlled documentation, workforce arrangements and evidence required by the regulator.</p>
<h3>The verified outcome</h3><p>The provider achieved registration and began delivering care with strong foundations in place and a clear approach to ongoing inspection readiness.</p>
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
