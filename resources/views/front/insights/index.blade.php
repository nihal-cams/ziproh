@extends('layouts.front')

@section('title', 'Insights')
@section('meta_description', 'Practical thinking for better care, stronger governance and confident leadership from ZIPROH.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-insights.jpg') }}')" aria-label="Insights">
      <h1>Insights</h1>
    </section>
    <section class="section">
      <div class="container">
        <div class="text-center reveal mb-0">
          <h2>Practical thinking for better care, stronger governance and confident leadership.</h2>
          <p class="text-18" style="max-width:1000px; margin: 0 auto;">ZIPROH Insights shares practical guidance,
            learning and
            perspectives from our work across
            health and social
            care. We focus on the issues provider leaders are managing now: regulation, governance, workforce,
            leadership, improvement, digital transformation and the evidence behind better outcomes.</p>
        </div>
      </div>
    </section>
    <div class="filter-bar">
      <div class="container">
        <div class="filter-chips" role="group" aria-label="Filter insights by topic"><button type="button"
            class="chip-btn is-active" data-filter="all" aria-pressed="true">All</button><button type="button"
            class="chip-btn" data-filter="quality-regulation" aria-pressed="false">Quality &amp;
            Regulation</button><button type="button" class="chip-btn" data-filter="leadership"
            aria-pressed="false">Leadership</button><button type="button" class="chip-btn" data-filter="governance"
            aria-pressed="false">Governance</button><button type="button" class="chip-btn" data-filter="workforce"
            aria-pressed="false">Workforce</button><button type="button" class="chip-btn" data-filter="digital"
            aria-pressed="false">Digital Transformation</button><button type="button" class="chip-btn"
            data-filter="learning" aria-pressed="false">Learning from Practice</button></div>
      </div>
    </div>
    <section class="insight-grid">
      <div class="container">
        <div class="row g-4">
          <div class="col-md-6 col-lg-4" data-cat="quality-regulation"><a class="insight-card" href="{{ route('insights.show', 'cqc-next-inspection-framework') }}"><img src="{{ asset('assets/img/insight-cqc-next-inspection-framework.jpg') }}" alt="Two adult social care managers review a folder together in a care service office." loading="lazy" width="335" height="180">
              <div class="insight-card__body">
                <div class="insight-meta"><span class="cat">Quality &amp; Regulation</span></div>
                <h3>CQC’s next inspection framework: What should adult social care providers do now?</h3>
                <p>CQC has been testing a new way to assess adult social care. Here’s what it has published so far and what registered managers can review in their own services today.</p><span class="link-arrow">Read More <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
              </div>
            </a></div>
          <div class="col-md-6 col-lg-4" data-cat="governance"><a class="insight-card" href="{{ route('insights.show', 'state-of-care-governance-meeting') }}"><img src="{{ asset('assets/img/insight-state-of-care-governance-meeting.jpg') }}" alt="Care service leaders discuss quality findings around a table in a care home office." loading="lazy" width="335" height="180">
              <div class="insight-card__body">
                <div class="insight-meta"><span class="cat">Governance</span></div>
                <h3>What CQC’s State of Care report means for your next governance meeting</h3>
                <p>CQC’s latest State of Care report raises questions about leadership in care homes. Use its findings to sharpen the questions you ask at your next quality meeting.</p><span class="link-arrow">Read More <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
              </div>
            </a></div>
          <div class="col-md-6 col-lg-4" data-cat="governance"><a class="insight-card" href="{{ route('insights.show', 'missed-call-7am') }}"><img src="{{ asset('assets/img/insight-missed-call-7am.jpg') }}" alt="A homecare worker approaches a brick terraced house in the early morning." loading="lazy" width="335" height="180">
              <div class="insight-card__body">
                <div class="insight-meta"><span class="cat">Governance</span></div>
                <h3>A missed call at 7 a.m.: Who notices, who acts and what gets recorded?</h3>
                <p>A missed homecare visit tests the whole service. Follow a fictional early-morning call and see what managers can learn from how it was picked up, covered and reviewed.</p><span class="link-arrow">Read More <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
              </div>
            </a></div>
          <div class="col-md-6 col-lg-4" data-cat="quality-regulation"><a class="insight-card" href="{{ route('insights.show', 'blank-medicines-entries') }}"><img src="{{ asset('assets/img/insight-blank-medicines-entries.jpg') }}" alt="A blank-grid record, a pen and blister packaging sit together on a wooden desk." loading="lazy" width="335" height="180">
              <div class="insight-card__body">
                <div class="insight-meta"><span class="cat">Quality &amp; Regulation</span></div>
                <h3>What does a blank entry in your medicines record actually tell you?</h3>
                <p>A blank medicines entry leaves the next worker with a question they need answered. Here’s how a manager can investigate what happened and learn from recurring gaps.</p><span class="link-arrow">Read More <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
              </div>
            </a></div>
          <div class="col-md-6 col-lg-4" data-cat="learning"><a class="insight-card" href="{{ route('insights.show', 'care-plan-first-visit') }}"><img src="{{ asset('assets/img/insight-care-plan-first-visit.jpg') }}" alt="An older woman shows a family photograph to a care worker who is listening beside her." loading="lazy" width="335" height="180">
              <div class="insight-card__body">
                <div class="insight-meta"><span class="cat">Learning from Practice</span></div>
                <h3>Would your care plan make sense to a carer on their first visit?</h3>
                <p>Try reading a care plan through the eyes of someone new to the service. This simple check can reveal where care plans, risk assessments and visit notes give staff different messages.</p><span class="link-arrow">Read More <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
              </div>
            </a></div>
          <div class="col-md-6 col-lg-4" data-cat="digital"><a class="insight-card" href="{{ route('insights.show', 'paper-to-digital-care-records') }}"><img src="{{ asset('assets/img/insight-paper-to-digital-care-records.jpg') }}" alt="Two care colleagues compare a paper care folder with a tablet in a care service office." loading="lazy" width="335" height="180">
              <div class="insight-card__body">
                <div class="insight-meta"><span class="cat">Digital Transformation</span></div>
                <h3>From paper to digital care records without losing what matters</h3>
                <p>A practical guide for care providers moving to digital records. Learn what to check before transferring care plans, how to support staff and how to test the system on a real shift.</p><span class="link-arrow">Read More <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
              </div>
            </a></div>
          <div class="col-md-6 col-lg-4" data-cat="digital"><a class="insight-card" href="{{ route('insights.show', 'ai-care-notes') }}"><img src="{{ asset('assets/img/insight-ai-care-notes.jpg') }}" alt="A care manager and a colleague review a computer screen together in a care service office." loading="lazy" width="335" height="180">
              <div class="insight-card__body">
                <div class="insight-meta"><span class="cat">Digital Transformation</span></div>
                <h3>Can AI help write care notes? What care managers need to check first</h3>
                <p>AI can turn rough observations into fluent sentences. Before using it for care notes, decide what staff will check, where the information will go and who will approve the final record.</p><span class="link-arrow">Read More <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
              </div>
            </a></div>
        </div>
        <p class="insight-empty">No insights in this topic yet. Please check back soon.</p>
      </div>
    </section>
    <div class="center-cta"><a class="btn-pill" href="{{ route('contact.community') }}">Join ZIPROH Community to access full
        insights<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M5 12h14M13 6l6 6-6 6" />
          </svg></span></a></div>
    <section class="cta-wrap pt-4">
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
