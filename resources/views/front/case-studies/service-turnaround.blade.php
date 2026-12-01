@extends('layouts.front')

@section('title', 'From Inadequate to Good')
@section('meta_description', 'A whole-service turnaround focused on service user risk management, person-centred care planning, documentation, workforce capability, governance, leadership oversight and stakeholder confidence.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-case.jpg') }}')" aria-label="Experience and case studies"><h1>Experience and case studies</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ route('case-studies.index') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> Back to case studies</a></p>
<div class="article__meta"><span class="cat">Service Turnaround</span></div>
<h2>From Inadequate to Good</h2><div class="case-chips mb-4"><span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" fill="currentColor" stroke="none"/><path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2"/></svg>8 breaches lifted</span><span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 17l6-6 4 4 8-8M15 7h6v6"/></svg>Inadequate to Good</span><span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Reinspection within 6 months</span></div>
<img class="mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:341/181;object-fit:cover" src="{{ asset('assets/img/case-1.jpg') }}" alt="" width="341" height="181">
<h3>The position we found</h3><p>The service had been rated Inadequate with multiple regulatory breaches. Leaders needed an honest view of the position and a credible route to recovery.</p>
<h3>The action we took with the organisation</h3><p>A defined ZIPROH turnaround team worked alongside the provider leadership team against agreed roles, deliverables and timescales. Work covered service user risk management, person-centred care planning, documentation, workforce capability, governance, leadership oversight and stakeholder confidence.</p>
<h3>The verified outcome</h3><p>Eight breaches were lifted and the service moved from Inadequate to Good, with reinspection within six months. The provider retained the systems, skills and confidence to sustain improvement.</p>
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
