@extends('layouts.front')

@section('title', 'From Concern to Confident Inspection')
@section('meta_description', 'A focused 30-day improvement programme that prepared the service for a CQC inspection eight weeks later.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-case.jpg') }}')" aria-label="Experience and case studies"><h1>Experience and case studies</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ route('case-studies.index') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> Back to case studies</a></p>
<div class="article__meta"><span class="cat">Inspection Readiness</span></div>
<h2>From Concern to Confident Inspection</h2><div class="case-chips mb-4"><span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="4.5" width="18" height="17" rx="2"/><path d="M16 2.5v4M8 2.5v4M3 10h18"/></svg>30-day improvement</span><span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="4.5" width="18" height="17" rx="2"/><path d="M16 2.5v4M8 2.5v4M3 10h18"/></svg>CQC in 8 weeks</span><span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2.5l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.1 1.2-6.5L2.5 9.4l6.6-.9z" fill="currentColor"/></svg>Overall Good</span></div>
<img class="mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:341/181;object-fit:cover" src="{{ asset('assets/img/case-5.jpg') }}" alt="" width="341" height="181">
<h3>The position we found</h3><p>Leaders were concerned about the service’s readiness for inspection and wanted clarity on priorities before the regulator arrived.</p>
<h3>The action we took with the organisation</h3><p>ZIPROH ran a mock inspection, agreed prioritised actions and supported the team through a focused 30-day improvement programme, testing whether changes were embedded.</p>
<h3>The verified outcome</h3><p>The service was inspected by CQC eight weeks later and achieved an overall rating of Good, with leaders confident in their evidence and oversight.</p>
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
