@extends('layouts.front')

@section('title', 'Our Roadmap')
@section('meta_description', 'Where ZIPROH is today and where we are heading next – our roadmap across Quality & Compliance, Academy, Compliance Centre and Digital Transformation.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-way.jpg') }}')" aria-label="Our Roadmap">
      <h1>Our Roadmap</h1>
    </section>
    <section class="section pb-4">
      <div class="container">
        <div class="section-head reveal">
          <a class="eyebrow eyebrow--line" href="{{ route('way.index') }}">The ZIPROH Way</a>
          <h2>Where we are and where we are heading.</h2>
          <p>Our roadmap shows what we are
            working on now, what comes next and what we plan for the future. Timeframes are
            indicative and may change.</p>
        </div>

      </div>
    </section>

    <section class="pb-5">
      <div class="container">
        <div class="rm-cols">
          <section class="rm-col reveal" aria-label="Available Now">
            <header class="rm-col__head rm-col__head--c1">
              <h3>In Progress</h3>
            </header>
            <div class="rm-list">
              <article class="rm-card rm-card--item">
                <p>Quality and compliance support.</p>
              </article>
              <article class="rm-card rm-card--item">
                <p><strong>ZIPROH Academy:</strong> RM Aspiring and RM Excellence programmes.
                </p>
              </article>
            </div>
          </section>
          <section class="rm-col reveal" aria-label="Up Next">
            <header class="rm-col__head rm-col__head--c2">
              <h3>Up Next</h3>
              <span>Within three months</span>

              <!-- <span>Within three months</span> -->
            </header>
            <div class="rm-list">
              <article class="rm-card rm-card--item">
                <p>Digital Care Management System.</p>
              </article>
              <article class="rm-card rm-card--item">
                <p>ZIPROH Compliance Centre (Launching before Christmas 2026).</p>
              </article>
              <article class="rm-card rm-card--item">
                <p>ZIPROH Academy platform and additional courses, including Care Coordinator Training.</p>
              </article>
              <article class="rm-card rm-card--item">
                <p><strong>ZIPROH E-Learning:</strong> Care Certificate, mandatory training and complex care training,
                  with face-to-face delivery also available.
                </p>
              </article>
            </div>
          </section>
          <section class="rm-col reveal" aria-label="Future">
            <header class="rm-col__head rm-col__head--c3">
              <h3>Future</h3>
              <span>Six to twelve months</span>
            </header>
            <div class="rm-list">
              <article class="rm-card rm-card--item">
                <p><strong>ZIPROH Digital Transformation:</strong> a comprehensive, integrated offer bringing together
                  support, systems and services for health and social care providers.</p>
              </article>
            </div>
          </section>
        </div>
      </div>
    </section>

    <section class="cta-wrap">
      <div class="container">
        <div class="cta reveal">
          <h2>Help shape what we build next</h2>
          <p>Tell us what would make the biggest difference to your organisation. Your priorities inform our roadmap.
          </p>
          <a class="btn-pill btn-pill--light" href="{{ route('contact.index') }}">Talk to ZIPROH<span class="chip"><svg class="ico"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg></span></a>
        </div>
      </div>
    </section>
@endsection
