@extends('layouts.front')

@section('title', 'Careers at ZIPROH')
@section('meta_description', 'Explore current opportunities with ZIPROH.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-team.jpg') }}')" aria-label="Careers at ZIPROH">
      <h1>Careers at ZIPROH</h1>
    </section>
    <section class="section pb-4">
      <div class="container">
        <div class="section-head reveal mb-0" style="max-width:780px">
          <h2>Do meaningful work with a team committed to stronger organisations and better care.</h2>
          <p>ZIPROH is recruiting on behalf of our valued
            clients. We also offer role-specific training to support a strong match between candidates
            and employers, helping successful applicants enter their roles prepared to contribute
            effectively from the outset.</p>
        </div>
      </div>
    </section>
    <section class="careers-list section section--page">
      <div class="container">
        <p class="text-center ff-ui reveal mx-auto p-sub" style="max-width:680px;color:var(--z-muted)">Expand a role to
          see the details and apply.</p>
        <div class="career-accordion reveal" id="career-listings" aria-label="Career opportunities">
          <details class="career-accordion__item">
            <summary><span class="career-accordion__heading"><strong>Registered Manager</strong><span
                  class="career-ref">Job Reference: REF-TBC</span></span><span class="career-accordion__icon"
                aria-hidden="true"></span></summary>
            <div class="career-accordion__body">
              <div class="career-details__facts">
                <div><strong>Organisation</strong><span>ZIPROH</span></div>
                <div><strong>Location</strong><span>London</span></div>
                <div><strong>Employment type</strong><span>Full-time, permanent (5 days per week, office-based)</span>
                </div>
                <div><strong>Salary</strong><span>Competitive salary, negotiable
                    depending on qualifications and experience.</span></div>
              </div>
              <section class="career-details__overview">
                <h3>Job description</h3>
                <p>We are seeking an experienced Registered Manager to lead a domiciliary care service in London. You
                  will oversee the safe and reliable delivery of care in people's own homes, lead the staff team and
                  maintain clear oversight of quality, safeguarding and regulatory responsibilities.</p>
                <p>The role suits a confident leader who can support staff, respond promptly when needs change and build
                  good working relationships with people receiving care, their families, commissioners and health
                  professionals.</p>
              </section>
              <div class="career-details__columns">
                <section>
                  <h3>Key responsibilities</h3>
                  <ul>
                    <li>Lead the day-to-day running of the domiciliary care service and promote safe, respectful,
                      person-centred support.</li>
                    <li>Maintain oversight of assessments, care plans, risk assessments and reviews so that they reflect
                      each person's current needs, choices and outcomes.</li>
                    <li>Monitor safeguarding, incidents, complaints, medicines concerns and other risks, ensuring that
                      actions are recorded, followed up and escalated appropriately.</li>
                    <li>Recruit, induct, supervise and develop staff; monitor training, competence, attendance and
                      performance.</li>
                    <li>Plan and monitor care delivery, including rotas, continuity, missed or late visits and
                      appropriate cover.</li>
                    <li>Complete audits and quality checks, review findings and make sure improvement actions are
                      completed and checked for impact.</li>
                    <li>Maintain accurate service records and provide information for CQC, local authority and internal
                      reviews when required.</li>
                    <li>Build constructive relationships with people using the service, families, staff and external
                      professionals.</li>
                  </ul>
                </section>
                <section>
                  <h3>Required qualifications and experience</h3>
                  <ul>
                    <li>Substantial experience managing or leading a CQC-regulated domiciliary care service, with
                      evidence of achieving safe and consistent care.</li>
                    <li>Experience as a Registered Manager, or the skills and experience needed to meet the provider's
                      and CQC's registration requirements for this role.</li>
                    <li>A Level 5 qualification in Leadership and Management for Adult Care, or an equivalent relevant
                      qualification; willingness to complete further study may be considered where appropriate.</li>
                    <li>Good working knowledge of safeguarding, care planning, risk management, medicines practice,
                      staff supervision and quality assurance in home care.</li>
                    <li>Strong leadership, communication, organisation and decision-making skills, including the ability
                      to respond calmly to urgent concerns.</li>
                    <li>Confident use of care management systems and standard office software.</li>
                  </ul>
                </section>
              </div>
              <div class="career-details__info">
                <h3>Additional information</h3>
                <ul>
                  <li>Appointment will be subject to satisfactory references and role-appropriate pre-employment checks,
                    including a DBS check where required.</li>
                  <li>Applications will be reviewed as received unless the employer sets a closing date.</li>
                </ul>
              </div><a class="btn-pill" href="{{ route('careers.application', ['role' => 'Registered Manager']) }}">Apply Now<span
                  class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                  </svg></span></a>
            </div>
          </details>
          <details class="career-accordion__item">
            <summary><span class="career-accordion__heading"><strong>Registered Manager</strong><span
                  class="career-ref">Job Reference: REF-TBC</span></span><span class="career-accordion__icon"
                aria-hidden="true"></span></summary>
            <div class="career-accordion__body">
              <div class="career-details__facts">
                <div><strong>Organisation</strong><span>-</span></div>
                <div><strong>Location</strong><span>London</span></div>
                <div><strong>Employment type</strong><span>Full-time, permanent (5 days per week, office-based)</span>
                </div>
                <div><strong>Salary</strong><span>Competitive salary, negotiable
                    depending on qualifications and experience.</span></div>
              </div>
              <section class="career-details__overview">
                <h3>Job description</h3>
                <p>We are seeking an experienced Registered Manager to lead a domiciliary care service in London. You
                  will oversee the safe and reliable delivery of care in people's own homes, lead the staff team and
                  maintain clear oversight of quality, safeguarding and regulatory responsibilities.</p>
                <p>The role suits a confident leader who can support staff, respond promptly when needs change and build
                  good working relationships with people receiving care, their families, commissioners and health
                  professionals.</p>
              </section>
              <div class="career-details__columns">
                <section>
                  <h3>Key responsibilities</h3>
                  <ul>
                    <li>Lead the day-to-day running of the domiciliary care service and promote safe, respectful,
                      person-centred support.</li>
                    <li>Maintain oversight of assessments, care plans, risk assessments and reviews so that they reflect
                      each person's current needs, choices and outcomes.</li>
                    <li>Monitor safeguarding, incidents, complaints, medicines concerns and other risks, ensuring that
                      actions are recorded, followed up and escalated appropriately.</li>
                    <li>Recruit, induct, supervise and develop staff; monitor training, competence, attendance and
                      performance.</li>
                    <li>Plan and monitor care delivery, including rotas, continuity, missed or late visits and
                      appropriate cover.</li>
                    <li>Complete audits and quality checks, review findings and make sure improvement actions are
                      completed and checked for impact.</li>
                    <li>Maintain accurate service records and provide information for CQC, local authority and internal
                      reviews when required.</li>
                    <li>Build constructive relationships with people using the service, families, staff and external
                      professionals.</li>
                  </ul>
                </section>
                <section>
                  <h3>Required qualifications and experience</h3>
                  <ul>
                    <li>Substantial experience managing or leading a CQC-regulated domiciliary care service, with
                      evidence of achieving safe and consistent care.</li>
                    <li>Experience as a Registered Manager, or the skills and experience needed to meet the provider's
                      and CQC's registration requirements for this role.</li>
                    <li>A Level 5 qualification in Leadership and Management for Adult Care, or an equivalent relevant
                      qualification; willingness to complete further study may be considered where appropriate.</li>
                    <li>Good working knowledge of safeguarding, care planning, risk management, medicines practice,
                      staff supervision and quality assurance in home care.</li>
                    <li>Strong leadership, communication, organisation and decision-making skills, including the ability
                      to respond calmly to urgent concerns.</li>
                    <li>Confident use of care management systems and standard office software.</li>
                  </ul>
                </section>
              </div>
              <div class="career-details__info">
                <h3>Additional information</h3>
                <ul>
                  <li>Appointment will be subject to satisfactory references and role-appropriate pre-employment checks,
                    including a DBS check where required.</li>
                  <li>Applications will be reviewed as received unless the employer sets a closing date.</li>
                </ul>
              </div><a class="btn-pill" href="{{ route('careers.application', ['role' => 'Registered Manager']) }}">Apply Now<span
                  class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                  </svg></span></a>
            </div>
          </details>
          <details class="career-accordion__item">
            <summary><span class="career-accordion__heading"><strong>Deputy Registered Manager</strong><span
                  class="career-ref">Job Reference: REF-TBC</span></span><span class="career-accordion__icon"
                aria-hidden="true"></span></summary>
            <div class="career-accordion__body">
              <div class="career-details__facts">
                <div><strong>Organisation</strong><span>ZIPROH</span></div>
                <div><strong>Location</strong><span>London</span></div>
                <div><strong>Employment type</strong><span>Full-time, permanent (5 days per week, office-based)</span>
                </div>
                <div><strong>Salary</strong><span>Competitive salary, negotiable
                    depending on qualifications and experience.</span></div>
              </div>
              <section class="career-details__overview">
                <h3>Job description</h3>
                <p>We are looking for an experienced Deputy Registered Manager to support the leadership of a
                  domiciliary care service in London. Working closely with the Registered Manager, you will help
                  coordinate daily operations, support staff and maintain consistent standards of care.</p>
                <p>This is a hands-on role for someone who is organised, approachable and confident following up care
                  and compliance matters. You will deputise for the Registered Manager when agreed and help ensure that
                  concerns are acted on promptly.</p>
              </section>
              <div class="career-details__columns">
                <section>
                  <h3>Key responsibilities</h3>
                  <ul>
                    <li>Support the Registered Manager with the daily running of the service and provide management
                      cover when delegated.</li>
                    <li>Help coordinate referrals, assessments, care plans, risk assessments and reviews.</li>
                    <li>Monitor rotas, visit delivery and care records, following up gaps, changes or missed visits with
                      the relevant staff.</li>
                    <li>Support recruitment, induction, supervision, training and ongoing staff development.</li>
                    <li>Help monitor safeguarding concerns, incidents, complaints, medicines issues and other risks,
                      escalating matters promptly.</li>
                    <li>Complete or support audits, spot checks and quality monitoring, and track agreed improvement
                      actions.</li>
                    <li>Maintain clear and accurate records and support responses to people receiving care, families and
                      professionals.</li>
                    <li>Promote a respectful, person-centred culture and raise concerns when practice or service
                      delivery falls short.</li>
                  </ul>
                </section>
                <section>
                  <h3>Required qualifications and experience</h3>
                  <ul>
                    <li>Experience in a supervisory or management role within domiciliary care or a closely related
                      adult social care service.</li>
                    <li>A Level 3 qualification in Adult Care or equivalent; a Level 5 management qualification, or
                      willingness to work towards it, is desirable.</li>
                    <li>Working knowledge of safeguarding, care planning, risk assessment, medicines processes and staff
                      support.</li>
                    <li>Experience supporting quality checks, care records, rota coordination or compliance follow-up.
                    </li>
                    <li>Good communication and organisational skills, with confidence prioritising work and escalating
                      concerns.</li>
                    <li>Confidence using care management and office systems; a full UK driving licence and access to
                      transport may be useful for community visits.</li>
                  </ul>
                </section>
              </div>
              <div class="career-details__info">
                <h3>Additional information</h3>
                <ul>
                  <li>Appointment will be subject to satisfactory references and role-appropriate pre-employment checks,
                    including a DBS check where required.</li>
                  <li>Applications will be reviewed as received unless the employer sets a closing date.</li>
                </ul>
              </div><a class="btn-pill" href="{{ route('careers.application', ['role' => 'Deputy Registered Manager']) }}">Apply Now<span
                  class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                  </svg></span></a>
            </div>
          </details>
          <details class="career-accordion__item">
            <summary><span class="career-accordion__heading"><strong>Office Administrator</strong><span
                  class="career-ref">Job Reference: REF-TBC</span></span><span class="career-accordion__icon"
                aria-hidden="true"></span></summary>
            <div class="career-accordion__body">
              <div class="career-details__facts">
                <div><strong>Organisation</strong><span>ZIPROH</span></div>
                <div><strong>Location</strong><span>London</span></div>
                <div><strong>Employment type</strong><span>Full-time, permanent (5 days per week, office-based)</span>
                </div>
                <div><strong>Salary</strong><span>Competitive salary, negotiable
                    depending on qualifications and experience.</span></div>
              </div>
              <section class="career-details__overview">
                <h3>Job description</h3>
                <p>We are seeking an organised and reliable Office Administrator to support the daily running of a
                  domiciliary care service in London. You will help keep information accurate and up to date, respond to
                  calls and emails, and provide practical administrative support to care coordinators and managers.</p>
                <p>The role requires care with confidential information, a professional manner and the ability to manage
                  several tasks while keeping colleagues informed about outstanding actions.</p>
              </section>
              <div class="career-details__columns">
                <section>
                  <h3>Key responsibilities</h3>
                  <ul>
                    <li>Answer and direct incoming calls, emails and general enquiries in a polite and timely way.</li>
                    <li>Update client, staff and service records accurately using the provider's care management and
                      office systems.</li>
                    <li>Prepare letters, emails, meeting papers, logs and other routine documents.</li>
                    <li>Support care coordinators with rota information, visit records and follow-up of missing or
                      incomplete details.</li>
                    <li>Assist with staff recruitment and onboarding administration, such as arranging interviews and
                      tracking documents or checks.</li>
                    <li>Maintain filing systems and help ensure records are stored securely and can be retrieved when
                      needed.</li>
                    <li>Support meetings, diary management, action tracking and preparation of basic reports or
                      management information.</li>
                    <li>Pass safeguarding concerns, incidents, complaints and urgent service issues to the appropriate
                      manager without delay.</li>
                  </ul>
                </section>
                <section>
                  <h3>Required qualifications and experience</h3>
                  <ul>
                    <li>Previous experience in an office, administration, reception or customer service role.</li>
                    <li>Good written and spoken communication, accurate data entry and strong attention to detail.</li>
                    <li>Confident use of Microsoft Word, Excel, Outlook and online systems, with willingness to learn
                      care software.</li>
                    <li>Ability to organise a varied workload, meet deadlines and ask for guidance when a matter needs
                      escalation.</li>
                    <li>A discreet and professional approach to confidential and sensitive information.</li>
                    <li>Experience in health or social care administration is desirable. Knowledge of care records,
                      recruitment administration or GDPR is also an advantage.</li>
                  </ul>
                </section>
              </div>
              <div class="career-details__info">
                <h3>Additional information</h3>
                <ul>
                  <li>The role is based at the provider's office in London and is office-based five days per week.</li>
                  <li>Appointment will be subject to satisfactory references and role-appropriate pre-employment checks.
                  </li>
                  <li>Applications will be reviewed as received unless the employer sets a closing date.</li>
                </ul>
              </div><a class="btn-pill" href="{{ route('careers.application', ['role' => 'Office Administrator']) }}">Apply Now<span
                  class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                  </svg></span></a>
            </div>
          </details>
        </div>
        <p class="careers-note">Opportunities are subject to current client and business needs. Applications are
          reviewed against current and emerging roles.</p>
      </div>
    </section>
    <script>
      (function () {
        var items = Array.prototype.slice.call(document.querySelectorAll(".career-accordion__item"));
        var reduce = window.matchMedia("(prefers-reduced-motion: reduce)");
        var DURATION = 380, EASING = "cubic-bezier(.4, 0, .2, 1)";
        function Item(item) {
          var summary = item.querySelector("summary");
          var body = item.querySelector(".career-accordion__body");
          var anim = null;
          function isOpen() { return item.open && !item.classList.contains("is-closing"); }
          function run(from, to, open) {
            if (anim) anim.cancel();
            body.style.overflow = "hidden";
            anim = body.animate({
              height: [from.h + "px", to.h + "px"],
              paddingBottom: [from.p + "px", to.p + "px"],
              borderTopWidth: [from.b + "px", to.b + "px"],
              opacity: [from.o, to.o]
            }, { duration: DURATION, easing: EASING });
            anim.onfinish = function () {
              anim = null;
              body.style.overflow = "";
              item.classList.remove("is-closing");
              item.open = open;
            };
            anim.oncancel = function () { body.style.overflow = ""; };
          }
          function size() {
            var cs = getComputedStyle(body);
            return { h: body.getBoundingClientRect().height, p: parseFloat(cs.paddingBottom), b: parseFloat(cs.borderTopWidth), o: parseFloat(cs.opacity) };
          }
          this.open = function () {
            if (reduce.matches || !body.animate) { item.open = true; return; }
            var from = anim ? size() : { h: 0, p: 0, b: 0, o: 0 };
            if (anim) anim.cancel();
            item.classList.remove("is-closing");
            item.open = true;
            var to = size();
            run(from, { h: to.h, p: to.p, b: to.b, o: 1 }, true);
          };
          this.close = function () {
            if (!item.open) return;
            if (reduce.matches || !body.animate) { item.open = false; return; }
            var from = size();
            if (anim) anim.cancel();
            item.classList.add("is-closing");
            run(from, { h: 0, p: 0, b: 0, o: 0 }, false);
          };
          this.isOpen = isOpen;
          summary.addEventListener("click", function (event) {
            event.preventDefault();
            if (isOpen()) { this.close(); return; }
            items.forEach(function (other) { if (other !== item) other._ctl.close(); });
            this.open();
          }.bind(this));
        }
        items.forEach(function (item) { item._ctl = new Item(item); });
      })();
    </script>
@endsection
