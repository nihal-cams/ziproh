@extends('layouts.front')

@section('title', 'ZIPROH Academy')
@section('meta_description', 'A capability institution helping health and social care leaders and professionals turn learning into better practice.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-way.jpg') }}')" aria-label="ZIPROH Academy">
      <h1>ZIPROH Academy</h1>
    </section>
    <section class="section pb-0">
      <div class="container">
        <div class="section-head reveal" style="max-width:820px">
          <h2>Developing the people who make better care possible.</h2>
          <p>ZIPROH Academy is a capability institution, not a training catalogue. It helps health and social care
            leaders and professionals turn learning into better practice through diagnostics, practical learning,
            coaching, mentoring, action learning, workplace improvement and evidence of application.</p>
        </div>
      </div>
    </section>
    <section class="pb-4">
      <div class="container">
        <div class="svc-panel reveal">
          <h2>Learning pathways</h2>
          <ul class="check-list check-list--lg">
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Emerging Leader</span></li>
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Aspiring Registered Manager</span></li>
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Registered Manager Excellence</span></li>
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Senior Registered Manager</span></li>
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Responsible Individual</span></li>
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Executive Leadership</span></li>
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Coaching Network</span></li>
            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
              </svg><span>Leadership Alumni and communities of practice</span></li>
          </ul>
        </div>
        <div class="svc-text reveal">
          <h2>Care learning and workforce development</h2>
          <p>Alongside management and leadership development, ZIPROH Academy will provide mandatory, core and specialist
            learning for the delivery of care, including Care Certificate-related provision. Programmes will connect
            knowledge, competence and workplace application so learning supports safer, more consistent practice.</p>
        </div>

        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="svc-text reveal">
              <h2>More than a course</h2>
              <p>A certificate records participation. Stronger care depends on what people understand, apply and
                sustain.
                ZIPROH Academy connects learning to real organisational priorities, supports reflection and
                accountability
                and helps leaders build confidence in the decisions they make.</p>
            </div>
          </div>
          <div class="col-lg-6 d-flex justify-content-center justify-content-lg-center mb-4 acadamy-present">
            <img src="{{ asset('assets/img/Presentation.png') }}" alt="Presenter showing a rising chart to an audience"
              class="vector-style">
          </div>
        </div>

        <div class="course-section reveal" id="academy-courses" aria-labelledby="courses-h">
          <h2 id="courses-h">Explore Our Academy Courses</h2>
          <p class="course-intro">Select a programme to view its full details.</p>
          <ul class="course-grid">
            <li class="course-item reveal" data-delay="1">
              <button type="button" class="course-card" data-pdf="{{ asset('assets/docs/aspiring-registered-manager-programme.pdf') }}"
                data-pdf-title="Aspiring Registered Manager Programme" aria-haspopup="dialog"
                aria-label="View Aspiring Registered Manager Programme details (PDF)">
                <span class="course-thumb"><img src="{{ asset('assets/img/course-aspiring-registered-manager.jpg') }}"
                    alt="Flyer for the Aspiring Registered Manager Programme" width="910" height="682" loading="lazy"
                    decoding="async"></span>
                <span class="course-body">
                  <span class="course-title">Aspiring Registered Manager Programme</span>
                  <span class="course-tag">Confidence for the step into registered management</span>
                  <span class="btn-pill course-btn">View programme details<span class="chip"><svg class="ico"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                      </svg></span></span>
                </span>
              </button>
            </li>
            <li class="course-item reveal" data-delay="2">
              <button type="button" class="course-card"
                data-pdf="{{ asset('assets/docs/registered-manager-excellence-programme.pdf') }}"
                data-pdf-title="Registered Manager Excellence Programme" aria-haspopup="dialog"
                aria-label="View Registered Manager Excellence Programme details (PDF)">
                <span class="course-thumb"><img src="{{ asset('assets/img/course-registered-manager-excellence.jpg') }}"
                    alt="Flyer for the Registered Manager Excellence Programme" width="910" height="682" loading="lazy"
                    decoding="async"></span>
                <span class="course-body">
                  <span class="course-title">Registered Manager Excellence Programme</span>
                  <span class="course-tag">Leadership development for stronger service performance</span>
                  <span class="btn-pill course-btn">View programme details<span class="chip"><svg class="ico"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                      </svg></span></span>
                </span>
              </button>
            </li>
          </ul>

          <div class="course-evolve reveal">
            <span class="course-evolve__badge"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M2 20h20"/></svg></span>
            <p class="course-evolve__text">ZIPROH Academy platform: the online home for our courses. Additional courses will follow.</p>
            <span class="course-evolve__track" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
          </div>

          <div class="d-flex justify-content-center mt-5">
            <a class="btn-pill" href="{{ route('contact.index', ['enquiry' => 'ZIPROH Academy']) }}">Courses Enquiry<span class="chip"><svg class="ico"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></span>
            </a>
          </div>


        </div>
        <div class="pdf-modal" id="pdfModal" role="dialog" aria-modal="true" aria-label="Programme details" hidden>
          <div class="pdf-modal__box">
            <button type="button" class="pdf-modal__close" aria-label="Close programme details"><svg class="ico"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                aria-hidden="true" focusable="false">
                <path d="M6 6l12 12M18 6L6 18" />
              </svg></button>
            <div class="pdf-modal__bar">
              <p class="pdf-modal__title"></p><a class="pdf-modal__open" href="#" target="_blank" rel="noopener">Open in
                new tab</a>
            </div>
            <div class="pdf-modal__view">
              <iframe class="pdf-modal__frame" title="Programme details (PDF)" src="about:blank"></iframe>
              <div class="pdf-modal__fallback" hidden>
                <p>Your browser can’t display PDFs inside the page.</p><a class="btn-pill" href="#" target="_blank"
                  rel="noopener">Open the PDF<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none"
                      stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                      aria-hidden="true" focusable="false">
                      <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg></span></a>
              </div>
            </div>
          </div>
        </div>


      </div>
    </section>
    <section class="cta-wrap">
      <div class="container">
        <div class="cta reveal">
          <h2>ZIPROH Community</h2>
          <p>ZIPROH Community is being developed as a membership and
            subscription offer: a continuing space for peer learning, practical resources, sector updates and
            professional development beyond individual programmes. Members will be able to access fuller ZIPROH
            Insights, learning opportunities and community activity through the external platform as the offer is
            launched.</p>
          <a class="btn-pill btn-pill--light" href="{{ route('contact.community') }}">Join the ZIPROH Community<span class="chip"><svg
                class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg></span></a>
        </div>
      </div>
    </section>
@endsection
