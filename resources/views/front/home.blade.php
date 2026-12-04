@extends('layouts.front')

@section('title', 'ZIPROH – Stronger organisations. Better care.')
@section('meta_description', 'ZIPROH works alongside regulated health and social care providers to make the true position visible,')
@section('body_class', '')

@section('content')
<section class="home-hero hero-carousel" id="heroCarousel" aria-roledescription="carousel"
      aria-label="ZIPROH highlights">
      <div class="hero-track">
        <div class="hero-slide is-active" role="group" aria-roledescription="slide" aria-label="1 of 3">
          <div class="container hero-slide__text">
            <div class="hero-slide__inner">
              <h1 class="hero-title">We help you build a stronger care service, so people can live better lives.</h1>
              <p>ZIPROH becomes part of your team, bringing practical expertise, learning, recruitment and connected
                systems to make better care easier to deliver.</p>
              <div class="actions">
                <a class="btn-pill" href="{{ route('the-ziproh-offer.index') }}">Explore the ZIPROH Offer<span class="chip"><svg
                      class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                      stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                      <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg></span></a>
                <a class="btn-pill btn-pill--outline" href="{{ route('way.index') }}">Discover The ZIPROH Way<span
                    class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                      focusable="false">
                      <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg></span></a>
              </div>
            </div>
          </div>
          <div class="hero-slide__media"><img src="{{ asset('assets/img/home-hero-right.jpg') }}"
              alt="Two women smiling together in a care setting" width="1244" height="824"></div>
        </div>
        <!-- <div class="hero-slide" role="group" aria-roledescription="slide" aria-label="2 of 3">
          <div class="container hero-slide__text">
            <div class="hero-slide__inner">
              <h2 class="hero-title">Independent assurance you can trust</h2>
              <p>See the true position across your service. Expert-led assurance and improvement support, shaped around
                regulated health and social care.</p>
              <div class="actions">
                <a class="btn-pill" href="{{ route('services.quality-compliance') }}">Quality &amp; Compliance<span class="chip"><svg
                      class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                      stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                      <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg></span></a>
                <a class="btn-pill btn-pill--outline" href="{{ route('services.complete-provider-management') }}">Complete Provider
                  Management<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                      focusable="false">
                      <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg></span></a>
              </div>
            </div>
          </div>
          <div class="hero-slide__media"><img src="{{ asset('assets/img/home-practical.jpg') }}"
              alt="A care professional meeting with people using a service" width="1244" height="824" loading="lazy">
          </div>
        </div>
        <div class="hero-slide" role="group" aria-roledescription="slide" aria-label="3 of 3">
          <div class="container hero-slide__text">
            <div class="hero-slide__inner">
              <h2 class="hero-title">Leaders and teams who sustain better care</h2>
              <p>Build confident, capable leadership through practical learning, development and a community that turns
                insight into lasting improvement.</p>
              <div class="actions">
                <a class="btn-pill" href="{{ route('services.academy') }}">Explore ZIPROH Academy<span class="chip"><svg class="ico"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                      stroke-linejoin="round" aria-hidden="true" focusable="false">
                      <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg></span></a>
                <a class="btn-pill btn-pill--outline" href="{{ route('contact.community') }}">Join the Community<span
                    class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                      stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                      focusable="false">
                      <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg></span></a>
              </div>
            </div>
          </div>
          <div class="hero-slide__media hero-slide__media--top"><img src="{{ asset('assets/img/home-way.jpg') }}"
              alt="A speaker leading a training session for a seated audience" width="1244" height="824" loading="lazy">
          </div>
        </div> -->
      </div>

      <button type="button" class="hero-arrow hero-prev" aria-label="Previous slide"><svg class="ico"
          viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
          stroke-linejoin="round" aria-hidden="true" focusable="false">
          <path d="M15 6l-6 6 6 6" />
        </svg></button>
      <button type="button" class="hero-arrow hero-next" aria-label="Next slide"><svg class="ico" viewBox="0 0 24 24"
          fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
          aria-hidden="true" focusable="false">
          <path d="M9 6l6 6-6 6" />
        </svg></button>
      <div class="hero-controls-wrap container">
        <div class="hero-controls">
          <div class="hero-dots" role="tablist" aria-label="Choose slide">
            <button type="button" class="hero-dot is-active" role="tab" aria-selected="true"
              aria-label="Slide 1"></button>
            <button type="button" class="hero-dot" role="tab" aria-selected="false" aria-label="Slide 2"></button>
            <button type="button" class="hero-dot" role="tab" aria-selected="false" aria-label="Slide 3"></button>
          </div>
        </div>
      </div>
    </section>

    <section class="home-about">
      <div class="container">
        <div class="row align-items-center gx-lg-5 gy-4">
          <div class="col-lg-6 reveal">
            <div class="rounded-img"><img src="{{ asset('assets/img/home-about.jpg') }}"
                alt="A nurse reviewing paperwork with an older woman at home" loading="lazy"></div>
          </div>
          <div class="col-lg-6 reveal" data-delay="1">
            <span class="eyebrow eyebrow--line">About Us</span>
            <h2>The better way to care</h2>
            <p>Founded by Melary Kapapiro after more than 20 years supporting health and social care providers, ZIPROH
              understands the people, pressures and responsibilities behind every service.</p>
            <p class="mb-4">We work alongside you to strengthen care, develop your team and build a business that can
              thrive.</p>
            <a class="btn-pill" href="{{ route('about.index') }}">About ZIPROH<span class="chip"><svg class="ico" viewBox="0 0 24 24"
                  fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                  aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></span></a>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--tint">
      <div class="container">
        <div class="section-head reveal">
          <h2>Complete Provider Management</h2>
          <p>Quality support, learning, recruitment and connected systems, brought together around your service. Less
            duplication, clearer oversight and more time for people.</p>
        </div>
        <div class="row g-4 justify-content-center">
          <div class="col-md-6 reveal">
            <div class="z-card cpm-card">
              <div class="cpm-icon"><img src="{{ asset('assets/img/hand-shake.png') }}" alt=""></div>
              <h3>Experience you can trust</h3>
              <p>More than 20 years of health and social care experience informs how we assess risk, support leaders and
                help organisations respond to real operational and regulatory pressures.</p>
            </div>
          </div>
          <div class="col-md-6 reveal" data-delay="1">
            <div class="z-card cpm-card">
              <div class="cpm-icon"><img src="{{ asset('assets/img/men-work.png') }}" alt=""></div>
              <h3>Specialists who work as part of your team</h3>
              <p>ZIPROH assigns the right experts to work alongside provider leaders and teams against clear
                deliverables,
                agreed roles, responsibilities and timescales. We do not simply advise from the outside – we help
                implement,
                embed and evidence the change.</p>
            </div>
          </div>
          <div class="col-md-6 reveal">
            <div class="z-card cpm-card">
              <div class="cpm-icon"><img src="{{ asset('assets/img/audit.png') }}" alt=""></div>
              <h3>Evidence into action</h3>
              <p>We connect reviews, audits, improvement plans, learning, governance resources and operational support
                so
                actions are owned, tracked and evidenced.</p>
            </div>
          </div>
          <div class="col-md-6 reveal" data-delay="1">
            <div class="z-card cpm-card">
              <div class="cpm-icon"><img src="{{ asset('assets/img/support.png') }}" alt=""></div>
              <h3>Support that connects</h3>
              <p>Quality, learning, compliance resources and digital capability reinforce one another. Clients can enter
                through any offer and draw on wider support as their needs develop.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="clarity-band section">
      <div class="container">
        <div class="row">
          <div class="col-lg-8 offset-lg-3 reveal">
            <h2 class="mb-4">Clarity. Confidence. Capability</h2>
            <ul class="check-list">
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Clarity means knowing the true position rather than waiting for an inspection to reveal
                  it.</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Confidence comes from defensible evidence, clear priorities and action that leaders can
                  own.</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Capability means stronger people, systems and governance that continue to work after
                  the assignment ends.</span></li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--tint">
      <div class="container">
        <div class="row align-items-center gy-4">
          <div class="col-lg-7 reveal">
            <h2>Practical support for the realities of regulated care</h2>
            <p>Whether you are preparing for inspection, responding to concerns,
              strengthening governance or developing your workforce, ZIPROH starts with your organisation and the
              outcomes
              you need to achieve.</p>
            <ul class="check-list mt-4">
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Registration and regulatory application support</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Mock inspections and regulatory readiness reviews</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Quality, compliance and governance audits</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Service turnaround, recovery and improvement support</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Defined turnaround teams deployed against agreed actions, owners and timeframes</span>
              </li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Safeguarding, complaints, incidents, investigations and governance</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Registered Manager and leadership development</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Staff learning, competence and professional development</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Controlled policies, procedures and governance resources</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Digital transformation and operational oversight</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Crisis Management and Enforcement Support</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Interim management support</span></li>
            </ul>
          </div>
          <div class="col-lg-5 reveal" data-delay="1">
            <div class="rounded-img"><img src="{{ asset('assets/img/about-meeting.jpg') }}"
                alt="A nurse speaking with an older woman and colleagues" loading="lazy"></div>
          </div>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="reveal mb-4">
            <a class="eyebrow" href="{{ route('the-ziproh-offer.index') }}">The ZIPROH Offer</a>
          <h2>Complete support. One purpose. Better care.</h2>
          <p style="max-width:812px">The ZIPROH Offer is one controlled operating model, not a catalogue of
            unrelated services. Quality &amp; Compliance is the assurance-led entry point. ZIPROH Academy builds
            leadership
            and workforce capability. The Compliance Centre supports current, controlled practice. Digital
            Transformation
            strengthens visibility, adoption and oversight. ZIPROH connects the right support around the provider.</p>
        </div>
        <div class="row g-4 mt-2">
          <div class="col-md-6 reveal">
            <div class="z-card offer-card">
              <div class="offer-card__top"><span class="offer-card__icon"><img src="{{ asset('assets/img/shield.png') }}"
                    alt=""></span>
                <h3>ZIPROH Quality &amp; Compliance</h3>
              </div>
              <p>Independent, evidence-led review, assurance and hands-on improvement support. Where urgent recovery is
                required, ZIPROH can deploy a turnaround team to work alongside the provider against agreed deliverables
                and
                timescales.</p><a class="link-arrow" href="{{ route('services.quality-compliance') }}">Explore Quality &amp; Compliance
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></a>
            </div>
          </div>
          <div class="col-md-6 reveal" data-delay="1">
            <div class="z-card offer-card">
              <div class="offer-card__top"><span class="offer-card__icon"><img src="{{ asset('assets/img/motarboard.png') }}"
                    alt=""></span>
                <h3>ZIPROH Academy</h3>
              </div>
              <p>Leadership, workforce development and practical learning that turns knowledge into stronger practice.
              </p><a class="link-arrow" href="{{ route('services.academy') }}">Explore ZIPROH Academy <svg class="ico"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></a>
            </div>
          </div>
          <div class="col-md-6 reveal">
            <div class="z-card offer-card">
              <div class="offer-card__top"><span class="offer-card__icon"><img src="{{ asset('assets/img/clipboard.png') }}"
                    alt=""></span>
                <h3>ZIPROH Compliance Centre</h3>
              </div>
              <p>Controlled policies, procedures and governance resources that help providers translate requirements
                into
                everyday practice.</p><a class="link-arrow" href="{{ route('services.compliance-centre') }}">Explore the Compliance Centre
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></a>
            </div>
          </div>
          <div class="col-md-6 reveal" data-delay="1">
            <div class="z-card offer-card">
              <div class="offer-card__top"><span class="offer-card__icon"><img src="{{ asset('assets/img/interactive.png') }}"
                    alt=""></span>
                <h3>ZIPROH Digital Transformation</h3>
              </div>
              <p>A practical digital care management system that connects information, strengthens oversight and reduces
                avoidable administrative burden.</p><a class="link-arrow" href="{{ route('services.digital-transformation') }}">Explore
                Digital
                Transformation <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section pt-0">
      <div class="container">
        <div class="way-feature reveal">
          <div class="way-feature__img"> <img src="{{ asset('assets/img/home-way.jpg') }}"
              alt="A person delivering speech to audience"></div>
          <div class="way-feature__body">
            <h2>The ZIPROH Way</h2>
            <p>A practical journey from clarity to confidence, lasting capability and sustainable growth. We begin with
              your
              people and context, establish the true position through evidence, agree priorities and improve alongside
              your
              team. We embed stronger ways of working, test progress and build the foundations to grow safely. Every
              step is
              shaped around your organisation and its ambitions.</p>
            <a class="link-arrow mt-2" href="{{ route('way.index') }}">Discover The ZIPROH Way <svg class="ico"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg></a>
          </div>
        </div>
      </div>
    </section>

    <section class="section pt-0">
      <div class="container">
        <div class="reveal mb-5">
          <span class="eyebrow eyebrow--line">Experience</span>
          <h2>Real provider challenges. Practical action. Better outcomes.</h2>
          <p>Our case studies show the position we found, the action taken with the organisation
            and the verified outcome achieved.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-6 reveal">
            <a class="case-mini case-mini--blue" href="{{ route('case-studies.index') }}#case-1">
              <div class="case-mini__top"><span class="case-mini__num">01</span><span class="case-mini__tag">Service
                  Turnaround</span></div>
              <h3>From Inadequate to Good</h3>
              <div class="case-mini__chips">8 breaches lifted &nbsp;|&nbsp; Inadequate to Good &nbsp;|&nbsp;
                Reinspection
                within 6 months</div>
              <p>A whole-service turnaround focused on service user risk management, person-centred care planning,
                documentation, workforce capability, governance, leadership oversight and stakeholder confidence.</p>
              <span class="link-arrow">View case study <svg class="ico" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                  aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></span>
            </a>
          </div>
          <div class="col-md-6 reveal" data-delay="1">
            <a class="case-mini" href="{{ route('case-studies.index') }}#case-2">
              <div class="case-mini__top"><span class="case-mini__num">02</span><span class="case-mini__tag">CQC
                  Registration</span></div>
              <h3>From Application to Registered Provider</h3>
              <div class="case-mini__chips">Successful registration &nbsp;|&nbsp; Strong foundations &nbsp;|&nbsp;
                Ongoing
                inspection readiness</div>
              <p>End-to-end support to establish the people, systems, documentation and governance required for
                regulated
                care.</p>
              <span class="link-arrow">View case study <svg class="ico" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                  aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></span>
            </a>
          </div>
        </div>
        <div class="text-center mt-5"><a class="btn-pill" href="{{ route('case-studies.index') }}">View More Case Studies<span
              class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg></span></a></div>
      </div>
    </section>

    <section class="pb-5">
      <div class="container">
        <div class="reveal mb-3">
          <span class="eyebrow eyebrow--line">Testimonials</span>
          <h2 class="mb-5">What our clients say about working with ZIPROH.</h2>
        </div>
        <div class="testi reveal" data-testi-autoplay="6000" role="region" aria-roledescription="carousel"
          aria-label="Client testimonials">
          <div class="testi__stage">
            <!-- Logos are static: only the active testimonial's logo is shown and it cross-fades with the quote. -->
            <div class="testi__logos" role="group" aria-label="Client logo">
              <span class="testi__tile is-active"><img src="{{ asset('assets/img/testimonials/cedar-oak.png') }}"
                  alt="Cedar Oak Healthcare Services Ltd logo" loading="lazy" decoding="async"></span>
              <span class="testi__tile"><img src="{{ asset('assets/img/testimonials/goldsmith-personnel.png') }}"
                  alt="Goldsmith Personnel Ltd logo" loading="lazy" decoding="async"></span>
              <span class="testi__tile"><img src="{{ asset('assets/img/testimonials/ga-professional-healthcare.png') }}"
                  alt="GA Professional Healthcare logo" loading="lazy" decoding="async"></span>
              <span class="testi__tile"><img src="{{ asset('assets/img/testimonials/petflo.png') }}"
                  alt="PETFLO Training Solutions logo" loading="lazy" decoding="async"></span>
              <span class="testi__tile"><img src="{{ asset('assets/img/testimonials/allfor-care.png') }}" alt="Allfor Care logo"
                  loading="lazy" decoding="async"></span>
              <span class="testi__tile"><img src="{{ asset('assets/img/testimonials/Care4UWE_logo.png') }}" alt="Care4UWE logo"
                  loading="lazy" decoding="async"></span>
            </div>
            <div class="testi__quote">
              <div class="testi__stars" role="img" aria-label="Rated 5 out of 5 stars"><svg viewBox="0 0 24 24"
                  width="20" height="20" aria-hidden="true" focusable="false">
                  <path fill="currentColor"
                    d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                </svg><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                  <path fill="currentColor"
                    d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                </svg><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                  <path fill="currentColor"
                    d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                </svg><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                  <path fill="currentColor"
                    d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                </svg><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                  <path fill="currentColor"
                    d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                </svg></div>
              <div class="testi__track">
                <!-- To add another testimonial, duplicate the <blockquote> below and change the quote and name. -->
                <blockquote class="testi__slide is-active m-0" role="group" aria-roledescription="slide"
                  aria-label="Testimonial 1">
                  <p>The support is very good and genuinely supportive. Easy communication and proactive approach to
                    things.</p>
                  <div class="testi__by">
                    <cite>- Moyo Adekunle, Director<br>&nbsp;&nbsp;Cedar Oak Healthcare Services Ltd</cite>
                  </div>
                </blockquote>
                <blockquote class="testi__slide m-0" role="group" aria-roledescription="slide"
                  aria-label="Testimonial 2" aria-hidden="true">
                  <p>Ziproh has become a trusted and valued source of support to Goldsmith Personnel Ltd. From CQC
                    preparation, mock inspections and safeguarding support to team development and strategic guidance
                    for senior leaders, their approach is knowledgeable, practical and genuinely supportive. What we
                    value most is their ability to understand our organisation and provide thoughtful, tailored advice
                    when we need it most. We would confidently recommend Ziproh to other health and social care
                    providers.</p>
                  <div class="testi__by">
                    <cite>- Norma Goldsmith, Director<br>&nbsp;&nbsp;Goldsmith Personnel Ltd</cite>
                  </div>
                </blockquote>
                <blockquote class="testi__slide m-0" role="group" aria-roledescription="slide"
                  aria-label="Testimonial 3" aria-hidden="true">
                  <p>Melary and her team conducted a mock inspection and were very professional and thorough. The team
                    provided ongoing support to my team and the operations of GAPH, which has greatly demystified a lot
                    of issues for the agency. Will recommend Ziproh when you need that extra reassurance and support as
                    a CQC regulated service.</p>
                  <div class="testi__by">
                    <cite>- Gloria Anusionwu<br>&nbsp;&nbsp;GA Professional Healthcare</cite>
                  </div>
                </blockquote>
                <blockquote class="testi__slide m-0" role="group" aria-roledescription="slide"
                  aria-label="Testimonial 4" aria-hidden="true">
                  <p>I have seen Ziproh consistently demonstrate a strong understanding of adult social care, providing
                    practical compliance and quality-assurance support that helps registered managers and directors
                    succeed in their day-to-day roles.</p>
                  <div class="testi__by">
                    <cite>- Abi Oluokun, Managing Director<br>&nbsp;&nbsp;PETFLO Training Solutions</cite>
                  </div>
                </blockquote>
                <blockquote class="testi__slide m-0" role="group" aria-roledescription="slide"
                  aria-label="Testimonial 5" aria-hidden="true">
                  <p>The company provides complete support to Allfor Care. They moved Allfor Care Croydon from
                    inadequate to good in 5 months. They provide a one-stop shop for home care services.</p>
                  <div class="testi__by">
                    <cite>- Suzette Thomas, Director<br>&nbsp;&nbsp;Allfor Care</cite>
                  </div>
                </blockquote>
                <blockquote class="testi__slide m-0" role="group" aria-roledescription="slide"
                  aria-label="Testimonial 6" aria-hidden="true">
                  <p>ZIPROH supported us with a comprehensive mock inspection, and we were particularly impressed by the
                    depth of their knowledge and expertise. Their understanding of the latest CQC framework, guidance
                    and regulatory expectations was excellent. The whole process was professional, insightful and
                    extremely valuable in strengthening our confidence and inspection readiness.</p>
                  <div class="testi__by">
                    <cite>- Faisal Hussain, Finance Director<br>&nbsp;&nbsp;Care4UWE</cite>
                  </div>
                </blockquote>
              </div>
              <div class="testi__controls">
                <button type="button" data-testi="prev" aria-label="Previous testimonial"><svg class="ico"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M15 6l-6 6 6 6" />
                  </svg></button>
                <div class="testi__dots" role="group" aria-label="Choose testimonial"></div>
                <button type="button" data-testi="next" aria-label="Next testimonial"><svg class="ico"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M9 6l6 6-6 6" />
                  </svg></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="cta-wrap">
      <div class="container">
        <div class="cta reveal">
          <h2>Talk to us about where your organisation stands today</h2>
          <p>Whether you need assurance,
            improvement, leadership development, stronger compliance systems or a more connected digital approach, start
            with a
            conversation. We will help you identify the support that fits your organisation and priorities.</p>
          <a class="btn-pill btn-pill--light" href="{{ route('contact.index') }}">Contact ZIPROH<span class="chip"><svg class="ico"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg></span></a>
        </div>
      </div>
    </section>
@endsection
