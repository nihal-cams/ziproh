@extends('layouts.front')

@section('title', 'About ZIPROH')
@section('meta_description', 'ZIPROH helps health and social care providers understand how safe, effective and resilient their organisations really are, and act where improvement is needed.')
@section('body_class', '')

@section('content')
<section class="page-about-hero py-5"
      style="background-image:url('{{ asset('assets/img/female-psychologist-consulting-patient-desk-hospital_1150-15060.jpg') }}')"
      aria-label="About Us">

      <div class="d-flex flex-column">
        <h1 class="text-center mb-5">About Us</h1>
        <section class="position-relative">
          <div class="container">
            <div class="reveal mb-3">

              <h2 class="mb-4 text-center">What our clients say</h2>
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
                      width="25" height="25" aria-hidden="true" focusable="false">
                      <path fill="currentColor"
                        d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                    </svg><svg viewBox="0 0 24 24" width="25" height="25" aria-hidden="true" focusable="false">
                      <path fill="currentColor"
                        d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                    </svg><svg viewBox="0 0 24 24" width="25" height="25" aria-hidden="true" focusable="false">
                      <path fill="currentColor"
                        d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                    </svg><svg viewBox="0 0 24 24" width="25" height="25" aria-hidden="true" focusable="false">
                      <path fill="currentColor"
                        d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                    </svg><svg viewBox="0 0 24 24" width="25" height="25" aria-hidden="true" focusable="false">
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
                        preparation, mock inspections and safeguarding support to team development and strategic
                        guidance
                        for senior leaders, their approach is knowledgeable, practical and genuinely supportive. What we
                        value most is their ability to understand our organisation and provide thoughtful, tailored
                        advice
                        when we need it most. We would confidently recommend Ziproh to other health and social care
                        providers.</p>
                      <div class="testi__by">
                        <cite>- Norma Goldsmith, Director<br>&nbsp;&nbsp;Goldsmith Personnel Ltd</cite>
                      </div>
                    </blockquote>
                    <blockquote class="testi__slide m-0" role="group" aria-roledescription="slide"
                      aria-label="Testimonial 3" aria-hidden="true">
                      <p>Melary and her team conducted a mock inspection and were very professional and thorough. The
                        team
                        provided ongoing support to my team and the operations of GAPH, which has greatly demystified a
                        lot
                        of issues for the agency. Will recommend Ziproh when you need that extra reassurance and support
                        as
                        a CQC regulated service.</p>
                      <div class="testi__by">
                        <cite>- Gloria Anusionwu<br>&nbsp;&nbsp;GA Professional Healthcare</cite>
                      </div>
                    </blockquote>
                    <blockquote class="testi__slide m-0" role="group" aria-roledescription="slide"
                      aria-label="Testimonial 4" aria-hidden="true">
                      <p>I have seen Ziproh consistently demonstrate a strong understanding of adult social care,
                        providing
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
                      <p>ZIPROH supported us with a comprehensive mock inspection, and we were particularly impressed by
                        the
                        depth of their knowledge and expertise. Their understanding of the latest CQC framework,
                        guidance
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
      </div>

    </section>
    <section class="section about-intro">
      <div class="container">
        <div class="section-head reveal">
          <h2>Built for the realities of health and social care</h2>
          <p>ZIPROH helps all health and social care providers understand how safe, effective and resilient their
            organisations really are and act where improvement is needed. As your organisational health and assurance
            partner, we expose overlooked vulnerabilities, weak practice and unmanaged risks before they become
            normalised or cause harm. We strengthen leadership, systems and staff capability, turning evidence into
            action that protects people, supports accountable, person-centred care and enables sustainable growth.</p>
          <p class="muted p-sub">Our team brings more than 20 years of experience across health and social care. We
            understand inspection and commissioner scrutiny, safeguarding, workforce pressure, governance, service
            improvement, digital change and the day-to-day challenge of turning expectations into reliable practice.</p>
        </div>
      </div>
    </section>

    <section class="pt-0 section">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-6 reveal">
            <h2>I know care from the frontline up.</h2>
            <p>My journey began as a healthcare assistant, progressing through nursing, training and senior leadership
              while raising my children. Every step took dedication, hard work and a willingness to keep learning. Those
              experiences shaped my resilience and the compassion I bring to my work today.</p>
            <p>A defining moment came when I helped lead a provider out of inadequate care. By listening, understanding
              the challenges and staying alongside the team through change, we turned services around. That experience
              took me beyond the NHS into work with independent providers, adult social care and national partners,
              helping connect services around the people who need them.</p>
            <p>I returned to the NHS during COVID-19 to contribute when it mattered most, later serving as an Associate
              Director within an Integrated Care Board. Working alongside CQC inspectors, commissioners, quality
              assurance teams and adult social care directors has given me a rounded understanding of what good care
              requires—and what providers need to deliver it.</p>
            <p>I founded ZIPROH to bring that experience back to the work I love: helping providers and their teams
              succeed. As care moves closer to home and technology changes how services operate, we help organisations
              strengthen their foundations, develop their people and embrace change with confidence.</p>
            <p><strong>We become part of your team, sharing the work of building stronger services and better lives for
                the people who depend on them.</strong></p>
            <p><strong>Melary Kapapiro</strong><br>Founder, ZIPROH Limited</p>
          </div>
          <div class="col-lg-6 reveal" data-delay="1">
            <div class="promise">
              <h2>Our promise</h2>
              <h3>Clarity. Confidence. Capability</h3>
              <p>We help you understand your organisation’s true position, act confidently on evidence and build the
                capability to sustain improvement and grow safely. Success goes beyond reports, ratings and inspection
                outcomes. It is measured by safer, better, person-centred care, stronger accountability and improvements
                that last.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="pt-0 section">
      <div class="container">
        <h2 class="text-center reveal mb-5">What drives ZIPROH</h2>
        <div class="row g-4">

          <div class="col-lg-6 reveal" data-delay="1">
            <div class="drive-card drive-card--img-top">
              <img src="{{ asset('assets/img/about-phone.jpg') }}" alt="A person holding a phone" loading="lazy">
              <div class="body">
                <span class="eyebrow eyebrow--line">Our Vision</span>
                <h3>Stronger providers. Better care. Better outcomes.</h3>
                <p>A health and social care sector where providers have the confidence, capability and systems to
                  deliver
                  safe, person-centred, high-quality care and grow sustainably.</p>
              </div>

            </div>
          </div>


          <div class="col-lg-6 reveal" data-delay="1">
            <div class="drive-card drive-card--img-top">
              <img src="{{ asset('assets/img/about-hands.jpg') }}" alt="Two people holding hands in support" loading="lazy">
              <div class="body">
                <span class="eyebrow eyebrow--line">Our Mission</span>
                <h3>To make excellent care easier to lead, manage and sustain.</h3>
                <p>ZIPROH helps health and social care providers strengthen quality, compliance, leadership, workforce
                  capability and digital oversight. We combine expertise, practical tools, learning and technology to
                  identify gaps, guide improvement and support sustainable growth. Stronger organisations deliver better
                  care, experiences and outcomes.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="pt-0 section">
      <div class="container">
        <h2 class="text-center reveal mb-5">Our Values</h2>
        <div class="values-row">
          <div class="reveal">
            <div class="value-card">
              <h3><img src="{{ asset('assets/img/tick.png') }}" alt="">Authenticity</h3>
              <p>We are true to who we are and honest with the people and organisations we support. Our advice is
                practical, evidence-led and grounded in real experience.</p>
            </div>
          </div>
          <div class="reveal" data-delay="1">
            <div class="value-card">
              <h3><img src="{{ asset('assets/img/hand-shake-2.png') }}" alt="">Reliability</h3>
              <p>We do what we say we will do. Providers trust us to be responsive, consistent and committed to
                delivering high-quality work.</p>
            </div>
          </div>
          <div class="reveal" data-delay="2">
            <div class="value-card">
              <h3><img src="{{ asset('assets/img/trust.png') }}" alt="">Trust</h3>
              <p>We act with integrity, professionalism and discretion, earning confidence through the quality of our
                work and the relationships we build.</p>
            </div>
          </div>
          <div class="reveal">
            <div class="value-card">
              <h3><img src="{{ asset('assets/img/innovation.png') }}" alt="">Innovation</h3>
              <p>We challenge conventional thinking and embrace better ways of working, using expertise, evidence and
                technology to improve care and provider performance.</p>
            </div>
          </div>
          <div class="reveal" data-delay="1">
            <div class="value-card">
              <h3><img src="{{ asset('assets/img/book.png') }}" alt="">Openness</h3>
              <p>We welcome different perspectives, encourage honest conversations and see feedback and change as
                opportunities to learn and improve.</p>
            </div>
          </div>
          <div class="reveal" data-delay="2">
            <div class="value-card">
              <h3><img src="{{ asset('assets/img/support-2.png') }}" alt="">Collaboration</h3>
              <p>We work alongside providers, leaders, staff, people using services, families, commissioners and
                partners because lasting improvement is achieved together.</p>
            </div>
          </div>
          <div class="reveal">
            <div class="value-card">
              <h3><img src="{{ asset('assets/img/empathy.png') }}" alt="">Empathy</h3>
              <p>We listen, seek to understand and never lose sight of the people behind the systems, decisions and
                services we are helping to improve.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="bring">
      <div class="container">
        <div class="row align-items-center gy-4">
          <div class="col-lg-6 reveal">
            <h2>What we bring</h2>
            <ul class="check-list">
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Independent, evidence-led quality and compliance support</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Practical experience of regulated provider environments</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>A ZIPROH team of experienced sector specialists</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Leadership development and workforce capability</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Policies, procedures and governance resources designed for use in practice</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Digital transformation that connects care, risk, workforce and governance</span></li>
              <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                  <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                  <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                </svg><span>Constructive challenge, coaching and implementation support</span></li>
            </ul>
          </div>
          <div class="col-lg-5 offset-lg-1 reveal" data-delay="1">
            <div class="rounded-img"><img src="{{ asset('assets/img/founder-melary-kapapiro.jpg') }}"
                alt="Melary Kapapiro, founder of ZIPROH Limited." loading="lazy"></div>
          </div>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="reveal">
          <h2>Experience that understands the pressure—and what outstanding care looks like</h2>
          <p>Our work spans provider assurance, mock inspections, governance review, improvement planning,
            turnaround support, safeguarding and incident learning, leadership development, learning, compliance systems
            and digital transformation. We support organisations seeking independent assurance, services requiring
            urgent improvement and providers preparing to grow responsibly.</p>
          <p>We do more than identify a problem and leave a report behind. Findings are evidenced,
            recommendations are practical and actions have clear ownership. We agree deliverables, roles,
            responsibilities and timescales with the provider, then assign the right ZIPROH specialists to work as part
            of the provider team. Where urgent improvement is required, our experts can step in to help stabilise risk,
            strengthen systems, upskill the workforce and drive the improvement plan through to evidence of sustained
            change. Improvement should be visible in the experience and outcomes of the people receiving care and
            support.</p>
        </div>
      </div>
    </section>

    <section class="pt-0 section">
      <div class="container">
        <h2 class="reveal">Our way of working</h2>
        <div class="reveal">
          <div class="way-item"><strong>Evidence before opinion:</strong> We listen, observe, test and triangulate
            before reaching conclusions.</div>
          <div class="way-item"><strong>Coaching before criticism:</strong> We challenge constructively and help teams
            build the capability to improve.</div>
          <div class="way-item"><strong>Capability before dependency:</strong> We aim to leave organisations stronger
            and more confident than we found them.</div>
          <div class="way-item"><strong>Partnership before transaction:</strong> We work alongside providers, step by
            step, sharing the work of improvement rather than simply describing what needs to change.</div>
          <div class="way-item"><strong>Sustainability before short-term fixes:</strong> We look beyond the immediate
            gap and help build systems that continue to work.</div>
          <div class="way-item"><strong>Improvement before blame:</strong> We examine causation and interactions while
            preserving clear individual and organisational accountability.</div>
          <div class="way-item"><strong>Assurance must be earned:</strong> We do not treat a badge, report or past
            inspection as permanent proof of organisational health.</div>
          <div class="way-item"><strong>Governance enables care:</strong> Governance is not paperwork above the service;
            it is how leaders make risk, responsibility and learning visible.</div>
          <div class="way-item"><strong>Support through the journey:</strong> The right ZIPROH team stays connected from
            understanding the position through implementation, embedding and review, so leaders gain the confidence and
            capability to continue.</div>
        </div>
      </div>
    </section>

    <section class="pt-0 section certs" id="certificates" aria-labelledby="certs-title">
      <div class="container">
        <div class="section-head reveal">
          <h2 id="certs-title">Certifications and Accreditations</h2>
        </div>
        <ul class="accred-logos">
          <li class="reveal"><img src="{{ asset('assets/img/ccaf-logo.png') }}" width="900" height="248"
              alt="C-CAF Care Consultant Accreditation Framework logo" loading="lazy" decoding="async"></li>
          <li class="reveal"><img src="{{ asset('assets/img/cyber-essentials-logo.png') }}" width="900" height="340"
              alt="Cyber Essentials logo" loading="lazy" decoding="async"></li>
          <li class="reveal"><img src="{{ asset('assets/img/ico-logo.png') }}" width="900" height="864"
              alt="Information Commissioner's Office (ICO) logo" loading="lazy" decoding="async"></li>
        </ul>
      </div>
    </section>

    <section class="pt-0 section">
      <div class="container">
        <div class="row align-items-center flex-column-reverse flex-lg-row">
          <div class="col-lg-6">
            <div class="cta reveal in">
              <h2 class="cta--wide">Social value and community</h2>
              <h3 class="social-sub">Care that reaches beyond our work</h3>
              <p>At ZIPROH, caring for people means investing in their future. Inspired by our founder Melary's
                commitment to giving back, we support opportunities for young people to learn, belong and thrive.</p>

              <a class="btn-pill btn-pill--light" href="{{ route('contact.community') }}">
                Join the ZIPROH Community
                <span class="chip">
                  <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M5 12h14M13 6l6 6-6 6"></path>
                  </svg>
                </span>
              </a>
            </div>
          </div>

          <div class="col-lg-6 d-flex justify-content-center justify-content-lg-end mb-4 mb-lg-0">
            <img src="{{ asset('assets/img/Outreach.png') }}" alt="Illustration of community outreach: sport, education and aid"
              class="vector-style">
          </div>
        </div>

        <div class="row g-4 mt-5 social-cards">
          <div class="col-md-6 reveal">
            <div class="drive-card drive-card--img-top">
              <img src="{{ asset('assets/img/kuzovamunhu-school-pupils.jpg') }}"
                alt="Group of primary school pupils in school uniform, supported by the Kuzovamunhu Foundation in Zimbabwe."
                loading="lazy">
              <div class="body">
                <h3>Opening doors through education</h3>
                <p>Through the Kuzovamunhu Foundation, we support primary-school education for children in Zimbabwe who
                  have lost their parents, helping them build foundations for a brighter future.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6 reveal" data-delay="1">
            <div class="drive-card drive-card--img-top">
              <img src="{{ asset('assets/img/ebbsfleet-womens-u16s.jpg') }}"
                alt="Ebbsfleet Women's Under-16s football team posing together in their team kit on the pitch."
                loading="lazy">
              <div class="body">
                <h3>Backing confidence through sport</h3>
                <p>Our sponsorship of Ebbsfleet Women's Under-16s football team supports girls’ participation in
                  grassroots sport, championing teamwork, confidence and a sense of belonging, on and off the pitch.</p>
              </div>
            </div>
          </div>
        </div>
        <p class="social-closing"><strong>The same belief runs through everything we do: people flourish when they feel
            valued, supported and given the opportunity to grow.</strong></p>


      </div>
    </section>
@endsection
