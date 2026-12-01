@extends('layouts.front')

@section('title', 'The ZIPROH Offer')
@section('meta_description', 'Complete support. One purpose. Better care. Four connected forms of support brought together into one provider-management model.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-offer.jpg') }}')" aria-label="The ZIPROH Offer">
      <h1>The ZIPROH Offer</h1>
    </section>
    <section class="section ">
      <div class="container">
        <div class="section-head reveal mb-0" style="max-width:1000px">
          <h2>Complete support. One purpose. Better care.</h2>
          <p class="text-18">Providers do not experience quality, workforce, policy, governance and technology as
            separate
            problems. A weakness in one area often affects another. The ZIPROH Offer brings four connected forms of
            support into one provider-management model, with Quality &amp; Compliance anchoring assurance and the other
            offers building the capability and continuity needed to sustain change.</p>
          <p class="text-18">You may first come to ZIPROH for a mock inspection, leadership programme, policy resource
            or
            digital system. Wherever the relationship begins, we consider the wider context and help connect support
            around your priorities.</p>
        </div>
      </div>
    </section>

    <section class="section pt-0">
      <div class="container">
        <div class="offer-grid">
          <article class="offer-tile reveal">
            <div class="offer-tile__head"><span class="offer-tile__icon"><svg class="ico" viewBox="0 0 24 24"
                  fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                  aria-hidden="true" focusable="false">
                  <path
                    d="M12 2l2.4 2 3.1-.3.9 3 2.6 1.7-1 3 1 3-2.6 1.7-.9 3-3.1-.3L12 22l-2.4-2-3.1.3-.9-3L3 15.6l1-3-1-3 2.6-1.7.9-3 3.1.3z" />
                  <path d="M8.5 12l2.5 2.5L16 9.5" />
                </svg></span>
              <h3>ZIPROH<br>Quality &amp; Compliance</h3>
            </div>
            <h4>Know where you stand. Know what to do next.</h4>
            <p>Independent quality assurance, regulatory readiness, governance review and improvement support. We help
              providers understand their position, prioritise risk, respond to concerns and strengthen evidence and
              accountability.</p>
            <a class="btn-pill" href="{{ route('services.quality-compliance') }}">Explore Quality &amp; Compliance<span class="chip"><svg
                  class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></span></a>
          </article>
          <article class="offer-tile reveal" data-delay="1">
            <div class="offer-tile__head"><span class="offer-tile__icon"><svg class="ico" viewBox="0 0 24 24"
                  fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                  aria-hidden="true" focusable="false">
                  <path
                    d="M12 2l2.4 2 3.1-.3.9 3 2.6 1.7-1 3 1 3-2.6 1.7-.9 3-3.1-.3L12 22l-2.4-2-3.1.3-.9-3L3 15.6l1-3-1-3 2.6-1.7.9-3 3.1.3z" />
                  <path d="M8.5 12l2.5 2.5L16 9.5" />
                </svg></span>
              <h3>ZIPROH Academy</h3>
            </div>
            <h4>Developing the people who make better care possible.</h4>
            <p>Practical learning, coaching and workplace application for leaders and care professionals. The focus is
              competence, confidence and improvement in practice—not certificates in isolation.</p>
            <a class="btn-pill" href="{{ route('services.academy') }}">Explore ZIPROH Academy<span class="chip"><svg class="ico"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></span></a>
          </article>
          <article class="offer-tile reveal">
            <div class="offer-tile__head"><span class="offer-tile__icon"><svg class="ico" viewBox="0 0 24 24"
                  fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                  aria-hidden="true" focusable="false">
                  <path
                    d="M12 2l2.4 2 3.1-.3.9 3 2.6 1.7-1 3 1 3-2.6 1.7-.9 3-3.1-.3L12 22l-2.4-2-3.1.3-.9-3L3 15.6l1-3-1-3 2.6-1.7.9-3 3.1.3z" />
                  <path d="M8.5 12l2.5 2.5L16 9.5" />
                </svg></span>
              <h3>ZIPROH<br>Compliance Centre</h3>
            </div>
            <h4>Compliance that works in practice.</h4>
            <p>Controlled policies, procedures, templates and governance resources designed for regulated care. We help
              organisations keep information current, accessible, understood and connected to everyday practice.</p>
            <a class="btn-pill" href="{{ route('services.compliance-centre') }}">Explore the ZIPROH Compliance Centre<span
                class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></span></a>
          </article>
          <article class="offer-tile reveal" data-delay="1">
            <div class="offer-tile__head"><span class="offer-tile__icon"><svg class="ico" viewBox="0 0 24 24"
                  fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                  aria-hidden="true" focusable="false">
                  <path
                    d="M12 2l2.4 2 3.1-.3.9 3 2.6 1.7-1 3 1 3-2.6 1.7-.9 3-3.1-.3L12 22l-2.4-2-3.1.3-.9-3L3 15.6l1-3-1-3 2.6-1.7.9-3 3.1.3z" />
                  <path d="M8.5 12l2.5 2.5L16 9.5" />
                </svg></span>
              <h3>ZIPROH<br>Digital Transformation</h3>
            </div>
            <h4>Connected information. Clearer oversight. Better care.</h4>
            <p>Practical digital transformation support, including a digital care management system, designed to connect
              care, workforce, quality and governance information. The aim is safer decisions, earlier visibility of
              risk and clearer provider oversight.</p>
            <a class="btn-pill" href="{{ route('services.digital-transformation') }}">Explore Digital Transformation<span class="chip"><svg
                  class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></span></a>
          </article>
          <span class="offer-arrow offer-arrow--h offer-arrow--top" aria-hidden="true"></span>
          <span class="offer-arrow offer-arrow--h offer-arrow--bot" aria-hidden="true"></span>
          <span class="offer-arrow offer-arrow--v offer-arrow--left" aria-hidden="true"></span>
          <span class="offer-arrow offer-arrow--v offer-arrow--right" aria-hidden="true"></span>
          <div class="offer-hub" aria-hidden="true">
            <div class="offer-hub__in"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="9" cy="8" r="3.5" />
                <path d="M2 20v-1a5 5 0 015-5h4a5 5 0 015 5v1" />
                <circle cx="17.5" cy="9" r="2.5" />
                <path d="M17 14h1a4 4 0 014 4v2" />
              </svg><strong>Providers</strong><span>Better care<br>together</span></div>
          </div>
        </div>
      </div>
    </section>

    <section class="pb-5">
      <div class="container">
        <div class="connect reveal">
          <div class="connect__col">
            <h2>How the offer connects</h2>
            <p>Quality &amp; Compliance can reveal a leadership, policy or information gap. Academy learning can
              strengthen the people responsible for change. The Compliance Centre can provide the controlled resources
              that turn expectations into consistent practice. Digital Transformation can make care, actions, workforce
              compliance and governance easier to see. Each offer strengthens the others around one provider and one
              purpose: better care.</p>
          </div>
          <div class="connect__col">
            <h2>Operating logic</h2>
            <p>Assure the true position. Improve what matters. Build the people and systems that sustain progress. Use
              digital and data to strengthen visibility, workflow and learning. Grow only from reliable foundations.</p>
          </div>
        </div>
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
