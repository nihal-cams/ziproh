@extends('layouts.front')

@section('title', 'ZIPROH Compliance Centre')
@section('meta_description', 'A managed compliance service bringing controlled policies, standards, templates, action tracking and management support together.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-qc.jpg') }}')"
      aria-label="ZIPROH Compliance Centre">
      <h1>ZIPROH Compliance Centre</h1>
    </section>
    <section class="launch-note" aria-label="Launch announcement">
      <div class="container">
        <p class="launch-note__pill reveal"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <rect x="4" y="5" width="16" height="15" rx="2" />
            <path d="M4 10h16M8 3v4M16 3v4" />
          </svg><span>Launching before Christmas 2026.</span></p>
      </div>
    </section>
    <section class="section pb-0">
      <div class="container">
        <div class="section-head reveal" style="max-width:820px">
          <h2>Compliance that works in practice.</h2>
          <p>The ZIPROH Compliance Centre is a managed compliance service, not merely a document library. It brings
            together controlled policies, standards, templates, action tracking and management support so providers can
            keep requirements current, visible and connected to everyday practice.</p>
        </div>
      </div>
    </section>
    <section class="pb-4">
      <div class="container">
        <div class="svc-panel reveal">
          <h2>What providers can access</h2>
          <ul class="check-list check-list--lg">
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Current policies, standards and controlled templates</span></li>
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Controlled updates, review cycles and version history</span></li>
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Governance templates, manager resources and briefings</span></li>
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Implementation support and action tracking</span></li>
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Scheduled review and exception support</span></li>
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Accessible formats and translated resources where available</span></li>
          </ul>
        </div>
        <div class="svc-text reveal mb-0">
          <h2>From document to practice</h2>
          <p>A policy has limited value if people cannot find it, understand it or evidence how it shapes practice. The
            Compliance Centre helps providers create a clearer line between requirements, operational guidance, staff
            responsibilities and governance assurance.</p>
        </div>
        <div class="center-cta pb-0"><a class="btn-pill" href="{{ route('contact.index', ['enquiry' => 'ZIPROH Compliance Centre']) }}">Register your interest<span
              class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg></span></a></div>
      </div>
    </section>
    <section class="cta-wrap">
      <div class="container">
        <div class="cta reveal">
          <h2>Talk to us about where your organisation stands today</h2>
          <p>Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight
          </p>
          <a class="btn-pill btn-pill--light" href="{{ route('contact.index') }}">Contact ZIPROH<span class="chip"><svg class="ico"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg></span></a>
        </div>
      </div>
    </section>
@endsection
