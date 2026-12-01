@extends('layouts.front')

@section('title', 'Complete Provider Management')
@section('meta_description', 'Connected expertise for the challenges providers manage every day – quality, people, compliance,')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-cpm.jpg') }}')" aria-label="Complete Provider Management"><h1>Complete Provider Management</h1></section>
<section class="section pb-0">
  <div class="container">
    <div class="section-head reveal mb-0">
      <h2>Connected expertise for the challenges providers manage every day.</h2>
      <p>Running a regulated care organisation means managing quality, people, compliance,
        governance, risk, learning, technology and change at the same time. ZIPROH brings complementary support together
        so leaders can access expertise without coordinating a collection of disconnected suppliers.</p>
    </div>
  </div>
</section>

<section class="cred">
  <div class="container">
    <div class="row gy-3 align-items-center">
      <div class="col-lg-5 reveal">
        <h2 class="title-bar">Experience, reputation and credibility</h2>
      </div>
      <div class="col-lg-7 reveal" data-delay="1">
        <p class="p-sub mb-0">ZIPROH draws on more than 20 years of health and social
          care experience, supported by a network of specialists in inspection, governance, safeguarding, workforce,
          leadership and service improvement. We provide honest assessments, practical advice and responsive support.
          Our credibility rests on the quality of our work and lasting improvements providers can demonstrate.</p>
      </div>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <h2 class="text-center reveal">What connected support looks like</h2>
    <div class="center-row">
      <div class="reveal" style="flex:0 0 calc(33.333% - 1rem);min-width:260px">
        <div class="feel-card" style="padding:1.9rem 1.6rem"><span class="fi"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span>
          <p>A mock inspection that leads directly into a prioritised improvement plan.</p>
        </div>
      </div>
      <div class="reveal" data-delay="1" style="flex:0 0 calc(33.333% - 1rem);min-width:260px">
        <div class="feel-card" style="padding:1.9rem 1.6rem"><span class="fi"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.5-1.5 1.7-2 3-2s2.5.5 3 2M14 10h4M14 14h4"/></svg></span>
          <p>A governance review that identifies where policy, learning or leadership support is needed.</p>
        </div>
      </div>
      <div class="reveal" data-delay="2" style="flex:0 0 calc(33.333% - 1rem);min-width:260px">
        <div class="feel-card" style="padding:1.9rem 1.6rem"><span class="fi"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="9" cy="8" r="4"/><path d="M2 21v-1a6 6 0 016-6h2"/><circle cx="18" cy="17" r="2.4"/><path d="M18 12.6v1.2M18 20.2v1.2M13.6 17h1.2M21.2 17h1.2"/></svg></span>
          <p>A leadership programme connected to live service-improvement priorities.</p>
        </div>
      </div>
      <div class="reveal" style="flex:0 0 calc(36% - 1rem);min-width:260px">
        <div class="feel-card" style="padding:1.9rem 1.6rem"><span class="fi"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8M8 9h2"/></svg></span>
          <p>Compliance resources that translate requirements into usable operational practice.</p>
        </div>
      </div>
      <div class="reveal" data-delay="1" style="flex:0 0 calc(36% - 1rem);min-width:260px">
        <div class="feel-card" style="padding:1.9rem 1.6rem"><span class="fi"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M2 20h20"/></svg></span>
          <p>Digital systems that make risk, actions, workforce compliance and governance easier to see and manage.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-wrap">
  <div class="container">
    <div class="cta reveal">
      <h2>The outcome</h2>
      <p style="max-width:540px">The aim is simple: stronger organisations that are better able to deliver safe,
        person-centred and accountable care. ZIPROH helps providers reduce fragmentation, build internal capability,
        strengthen oversight and make improvement easier to evidence.</p>
      <a class="btn-pill btn-pill--light" href="{{ route('contact.index') }}">Talk to ZIPROH about your organisation<span
          class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
    </div>
  </div>
</section>
@endsection
