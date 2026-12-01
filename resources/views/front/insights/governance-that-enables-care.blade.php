@extends('layouts.front')

@section('title', 'Governance That Enables Care')
@section('meta_description', 'How good governance makes responsibility, learning and accountability visible across a service.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-insights.jpg') }}')" aria-label="Insights"><h1>Insights</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ route('insights.index') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> Back to Insights</a></p>
<div class="article__meta"><span class="cat">Governance</span><span>28 Jul 2026</span></div>
<h2>Governance That Enables Care</h2>
<img class="rounded-img mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:335/160;object-fit:cover" src="{{ asset('assets/img/case-2.jpg') }}" alt="" width="335" height="160">
<p class="lead">How good governance makes responsibility, learning and accountability visible across a service.</p>
<p>Governance is sometimes seen as paperwork that sits above the service. At its best it is how leaders make responsibility, learning and accountability visible.</p><h3>Clarify who owns what</h3><p>Clear roles and decision routes help issues reach the right person quickly. Ambiguity about ownership is one of the most common root causes of repeated problems.</p><h3>Make learning routine</h3><p>Meetings and audits earn their place when they lead to action. Tracking actions to completion and testing impact turns governance into improvement.</p><h3>Keep it proportionate</h3><p>Governance should match the size and risk of the service. Simple, well-used systems outperform complex ones that nobody has time to maintain.</p>
<div class="article-gate"><h3>Want more practical insight?</h3><p class="mb-3">Join ZIPROH Community to access the full insights library, practical resources and sector updates.</p><a class="btn-pill" href="{{ route('contact.community') }}">Join ZIPROH Community to access full insights<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a></div>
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
