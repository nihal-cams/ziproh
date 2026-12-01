@extends('layouts.front')

@section('title', 'The ZIPROH Way')
@section('meta_description', 'From clarity to confidence and lasting capability – how ZIPROH works alongside provider organisations.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-way.jpg') }}')" aria-label="The ZIPROH Way">
      <h1>The ZIPROH Way</h1>
    </section>
    <section class="section">
      <div class="container">
        <div class="section-head section pt-0 mb-0 reveal">
          <h2>From clarity to confidence and lasting capability.</h2>
          <p class="text-18">Every provider is different, but the need for clarity, action and sustainable improvement
            is
            universal. The ZIPROH Way is how we work alongside organisations: understanding before prescribing,
            connecting evidence to action and building the capability to sustain progress.</p>
          <p class="text-18">We do not begin with a generic solution. We listen to leaders, staff and where appropriate
            the people receiving care and support. We examine the evidence, observe how systems work in practice and
            understand the pressures around the service. We then bring the right expertise around the priorities that
            matter, working with teams to make change practical, owned and visible.</p>
        </div>
        <div class="text-center  reveal">
          <h2>The client journey</h2>
          <p class="text-18" style="color:var(--z-muted)">A simple progression: clarity about the real position;
            confidence to act on the right priorities; and capability to make improvement last.</p>
        </div>
        <ol class="timeline list-unstyled">
          <li class="tl-item reveal">
            <div class="tl-card"><small>Phase 01</small>
              <h3>Understand your needs</h3>
              <p>We listen to your concerns, priorities and ambitions.</p>
            </div>
          </li>
          <li class="tl-item reveal">
            <div class="tl-card"><small>Phase 02</small>
              <h3>Build clarity</h3>
              <p>We help you understand your strengths and where support is needed.</p>
            </div>
          </li>
          <li class="tl-item reveal">
            <div class="tl-card"><small>Phase 03</small>
              <h3>Set direction</h3>
              <p>We agree clear priorities and meaningful outcomes.</p>
            </div>
          </li>
          <li class="tl-item reveal">
            <div class="tl-card"><small>Phase 04</small>
              <h3>Work together</h3>
              <p>Our experts support your team to make practical improvements.</p>
            </div>
          </li>
          <li class="tl-item reveal">
            <div class="tl-card"><small>Phase 05</small>
              <h3>Make progress last</h3>
              <p>We help build lasting capability and confidence.</p>
            </div>
          </li>
          <li class="tl-item reveal">
            <div class="tl-card"><small>Phase 06</small>
              <h3>Review and move forward</h3>
              <p>We assess progress and support your next steps.</p>
            </div>
          </li>
          <li class="tl-item reveal">
            <div class="tl-card"><small>Phase 07</small>
              <h3>Grow responsibly</h3>
              <p>We help you pursue new opportunities while protecting care quality.</p>
            </div>
          </li>
        </ol>
      </div>
    </section>

    <section class="section section--soft">
      <div class="container">
        <h2 class="text-center reveal">What it feels like to work with ZIPROH</h2>
        <div class="center-row">
          <div class="reveal" style="flex:0 0 calc(33.333% - 1rem);min-width:260px">
            <div class="feel-card"><span class="fi"><img src="{{ asset('assets/img/01-listening.png') }}" alt=""></span>
              <p>You are listened to before conclusions are drawn.</p>
            </div>
          </div>
          <div class="reveal" data-delay="1" style="flex:0 0 calc(33.333% - 1rem);min-width:260px">
            <div class="feel-card"><span class="fi"><img src="{{ asset('assets/img/02-evidence-checklist.png') }}" alt=""></span>
              <p>Findings are grounded in evidence and professional judgement.</p>
            </div>
          </div>
          <div class="reveal" data-delay="2" style="flex:0 0 calc(33.333% - 1rem);min-width:260px">
            <div class="feel-card"><span class="fi"><img src="{{ asset('assets/img/03-team.png') }}" alt=""></span>
              <p>We do not diagnose a problem and walk away; an assigned ZIPROH team works with you to deliver the
                improvement.</p>
            </div>
          </div>
          <div class="reveal" style="flex:0 0 calc(33.333% - 1rem);min-width:260px">
            <div class="feel-card"><span class="fi"><img src="{{ asset('assets/img/04-constructive-feedback.png') }}" alt=""></span>
              <p>Challenge is clear, constructive and connected to practical action.</p>
            </div>
          </div>
          <div class="reveal" data-delay="1" style="flex:0 0 calc(33.333% - 1rem);min-width:260px">
            <div class="feel-card"><span class="fi"><img src="{{ asset('assets/img/05-continuous-support.png') }}" alt=""></span>
              <p>Support continues through implementation, embedding and review, proportionate to your organisation’s
                needs.</p>
            </div>
          </div>
          <div class="reveal" data-delay="2" style="flex:0 0 calc(33.333% - 1rem);min-width:260px">
            <div class="feel-card"><span class="fi"><img src="{{ asset('assets/img/06-capability-check.png') }}" alt=""></span>
              <p>Your people are involved so confidence and capability remain after the assignment ends.</p>
            </div>
          </div>
          <div class="reveal" style="flex:0 0 calc(33.333% - 1rem);min-width:260px">
            <div class="feel-card"><span class="fi"><img src="{{ asset('assets/img/07-progress-chart.png') }}" alt=""></span>
              <p>Progress is evidenced through changes in practice, oversight and outcomes—not simply completed
                documents.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="cta-wrap">
      <div class="container">
        <div class="cta reveal">
          <h2>Talk to us about where your organisation stands today</h2>
          <p>Start with an honest, evidence-led conversation about quality, compliance, leadership and digital
            oversight.</p>
          <a class="btn-pill btn-pill--light" href="{{ route('contact.index') }}">Talk to ZIPROH about your organisation<span
              class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg></span></a>
        </div>
      </div>
    </section>
@endsection
