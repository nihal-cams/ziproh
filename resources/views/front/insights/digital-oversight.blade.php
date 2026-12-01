@extends('layouts.front')

@section('title', 'Digital Oversight: Seeing Risk Earlier')
@section('meta_description', 'How connected information helps leaders spot emerging risk sooner and act with confidence.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-insights.jpg') }}')" aria-label="Insights"><h1>Insights</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ route('insights.index') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> Back to Insights</a></p>
<div class="article__meta"><span class="cat">Digital Transformation</span><span>05 Sep 2026</span></div>
<h2>Digital Oversight: Seeing Risk Earlier</h2>
<img class="rounded-img mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:335/160;object-fit:cover" src="{{ asset('assets/img/insight-2.jpg') }}" alt="" width="335" height="160">
<p class="lead">How connected information helps leaders spot emerging risk sooner and act with confidence.</p>
<p>Most providers hold the information they need to see risk early. The difficulty is that it sits in different places: rotas, training records, care plans, incident logs and audit trackers.</p><h3>Connect before you collect</h3><p>Before adding new tools, map which questions leaders need answered each week and where that information lives. Connecting existing data often gives more value than gathering more.</p><h3>Design for the people using it</h3><p>Systems succeed when frontline teams find them quicker than the alternative. Involving staff in workflow design keeps records accurate and trusted.</p><h3>Turn visibility into action</h3><p>Dashboards are only useful when someone owns the response. Agree thresholds, owners and escalation routes so that earlier visibility leads to earlier action.</p>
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
