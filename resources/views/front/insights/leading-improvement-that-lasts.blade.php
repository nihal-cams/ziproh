@extends('layouts.front')

@section('title', 'Leading Improvement That Lasts')
@section('meta_description', 'Why sustained improvement depends on leaders who own the change, not just the plan.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-insights.jpg') }}')" aria-label="Insights"><h1>Insights</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ route('insights.index') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> Back to Insights</a></p>
<div class="article__meta"><span class="cat">Leadership</span><span>22 Aug 2026</span></div>
<h2>Leading Improvement That Lasts</h2>
<img class="rounded-img mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:335/160;object-fit:cover" src="{{ asset('assets/img/insight-3.jpg') }}" alt="" width="335" height="160">
<p class="lead">Why sustained improvement depends on leaders who own the change, not just the plan.</p>
<p>Improvement plans are easy to write and hard to sustain. What separates plans that stick from those that fade is rarely the quality of the document; it is whether leaders own the change.</p><h3>Own the why</h3><p>Teams follow leaders who can explain why a change matters to the people receiving care. Clear purpose helps people through the inevitable difficult weeks.</p><h3>Coach before you criticise</h3><p>Constructive challenge works best alongside practical support. Leaders who coach build capability and avoid the dependency that comes from being told what to do.</p><h3>Check that it is embedded</h3><p>Revisit improvements after the pressure has passed. Spot checks, supervision conversations and audit trends show whether practice has genuinely changed.</p>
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
