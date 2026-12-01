@extends('layouts.front')

@section('title', 'Become a ZIPROH Associate')
@section('meta_description', 'Bring your expertise. Work flexibly. Deliver to one ZIPROH standard. Apply to the ZIPROH Associate Programme.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-team.jpg') }}')"
      aria-label="Become a ZIPROH Associate">
      <h1>Become a ZIPROH Associate</h1>
    </section>
    <section class="section">
      <div class="container">
        <div class="section-head reveal mb-0" style="max-width:960px">
          <h2>Bring your expertise. Work flexibly. Deliver to one ZIPROH standard.</h2>
          <p class="text-18">The ZIPROH Associate Programme gives experienced health and social care professionals the
            opportunity to
            contribute to client assignments through a structured, quality-assured network. Associates extend ZIPROH’s
            capacity; they do not dilute its standard. Opportunities are flexible and assignment-based rather than
            standard full-time roles.</p>
          <p class="text-18">Associates may support quality and compliance reviews, mock inspections, service
            improvement, governance,
            leadership development, investigations, learning, strategy or other specialist work aligned to their
            experience. Deployment is based on verified competence, availability, client need and ZIPROH quality
            assurance—not simply speed of recruitment.</p>
        </div>
      </div>
    </section>
    <section class="section section--page">
      <div class="container">
        <h2 class="text-center reveal mb-5">The associate journey</h2>
        <div class="row g-3">
          <div class="col-6 col-lg-3 reveal">
            <div class="journey-card"><span class="num">1</span><span>Application and competency information</span>
            </div>
          </div>
          <div class="col-6 col-lg-3 reveal">
            <div class="journey-card"><span class="num">2</span><span>Initial screening against experience and
                specialist areas</span></div>
          </div>
          <div class="col-6 col-lg-3 reveal">
            <div class="journey-card"><span class="num">3</span><span>Structured interview or technical assessment where
                required</span></div>
          </div>
          <div class="col-6 col-lg-3 reveal">
            <div class="journey-card"><span class="num">4</span><span>References, compliance checks and contractual
                requirements</span></div>
          </div>
          <div class="col-6 col-lg-3 reveal">
            <div class="journey-card"><span class="num">5</span><span>ZIPROH induction and introduction to The ZIPROH
                Way</span></div>
          </div>
          <div class="col-6 col-lg-3 reveal">
            <div class="journey-card"><span class="num">6</span><span>Competence mapping, shadowing or supervised
                work</span></div>
          </div>
          <div class="col-6 col-lg-3 reveal">
            <div class="journey-card"><span class="num">7</span><span>Sign-off for suitable assignments</span></div>
          </div>
          <div class="col-6 col-lg-3 reveal">
            <div class="journey-card"><span class="num">8</span><span>Ongoing quality review, CPD and development</span>
            </div>
          </div>
        </div>
        <div class="assure-note reveal text-18"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5z" />
          </svg>Every associate works within a defined scope, approved tools and central quality-assurance arrangements.
          Final authority for the ZIPROH brand, client commitment and release of assured work remains with ZIPROH.</div>
        <div class="apply-card reveal mt-5">
          <h2>Apply to the Associate Programme</h2>
          <p class="sub">Please provide your details below. We will review your application against current and emerging
            assignment opportunities.</p>
          <form class="z-form" data-ziproh-form="associate"
            data-success="Thank you. Your associate application has been received and will be reviewed against current and emerging assignment opportunities."
            data-to="jobs@ziproh.com" novalidate>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="full_name">Full name<span
                    class="req">*</span></label><input class="form-control" type="text" id="full_name" name="full_name"
                  placeholder="Jane Doe" autocomplete="name" required></div>
              <div class="col-md-6"><label class="form-label" for="email">Email address<span
                    class="req">*</span></label><input class="form-control" type="email" id="email" name="email"
                  placeholder="name@example.com" autocomplete="email" required></div>
              <div class="col-md-6"><label class="form-label" for="phone">Telephone number<span
                    class="req">*</span></label><input class="form-control" type="tel" id="phone" name="phone"
                  placeholder="+44 (0) 7912 345678" autocomplete="tel" required></div>
              <div class="col-md-6"><label class="form-label" for="coverage">Town/Region &amp; Areas you can cover<span
                    class="req">*</span></label><input class="form-control" type="text" id="coverage" name="coverage"
                  placeholder="e.g. Manchester (North West England)" required></div>
              <div class="col-md-6"><label class="form-label" for="background">Current role &amp; professional
                  background<span class="req">*</span></label><input class="form-control" type="text" id="background"
                  name="background" placeholder="e.g. Consultant Nurse, Clinical Governance Lead" required></div>
              <div class="col-md-6"><label class="form-label" for="experience">Years of health and social care
                  experience<span class="req">*</span></label><select class="form-select" id="experience"
                  name="experience" required>
                  <option value="">Select experience level...</option>
                  <option>Less than 2 years</option>
                  <option>2–5 years</option>
                  <option>5–10 years</option>
                  <option>10–15 years</option>
                  <option>More than 15 years</option>
                </select></div>
              <div class="col-12"><label class="form-label" for="registration">Professional registration and
                  qualifications<span class="req">*</span></label><input class="form-control" type="text"
                  id="registration" name="registration" placeholder="e.g. NMC PIN XXXXX, MSc Healthcare Leadership"
                  required></div>
              <div class="col-md-6"><label class="form-label" for="regulated_experience">Regulated-sector
                  experience<span class="req">*</span></label><input class="form-control" type="text"
                  id="regulated_experience" name="regulated_experience" placeholder="e.g. CQC, Ofsted, CIW" required>
              </div>
              <div class="col-md-6"><label class="form-label" for="specialisms">Specialist areas<span
                    class="req">*</span></label><input class="form-control" type="text" id="specialisms"
                  name="specialisms" placeholder="e.g. Safeguarding, Complex Care, Quality Assurance" required></div>
              <div class="col-12"><label class="form-label" for="mock_experience">Mock inspection, audit or consultancy
                  experience<span class="req">*</span></label><textarea class="form-control" id="mock_experience"
                  name="mock_experience" rows="3"
                  placeholder="Briefly describe your experience delivering external/internal audits, mock inspections, or consultancy..."
                  required></textarea></div>
              <div class="col-md-6"><label class="form-label" for="dbs">Current DBS status<span
                    class="req">*</span></label><select class="form-select" id="dbs" name="dbs" required>
                  <option value="">Select status...</option>
                  <option>Enhanced DBS – current</option>
                  <option>Enhanced DBS – on the Update Service</option>
                  <option>Basic DBS</option>
                  <option>Application in progress</option>
                  <option>No current DBS</option>
                </select></div>
              <div class="col-md-6"><span class="form-label">Right to work in the UK?<span class="req">*</span></span>
                <div>
                  <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                      name="right_to_work" id="right_to_work-0" value="Yes" required><label class="form-check-label"
                      for="right_to_work-0">Yes</label></div>
                  <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                      name="right_to_work" id="right_to_work-1" value="No" required><label class="form-check-label"
                      for="right_to_work-1">No</label></div>
                </div>
                <div class="group-invalid" data-group="right_to_work">Please choose an option.</div>
              </div>
              <div class="col-md-6"><label class="form-label" for="insurance">Relevant insurance status (where
                  applicable)</label><input class="form-control" type="text" id="insurance" name="insurance"
                  placeholder="e.g. Professional Indemnity Cover"></div>
              <div class="col-md-6"><label class="form-label" for="availability">Typical availability<span
                    class="req">*</span></label><input class="form-control" type="text" id="availability"
                  name="availability" placeholder="e.g. 2 days per week, Ad-hoc" required></div>
              <div class="col-12"><label class="form-label" for="expertise">What expertise would you bring to the ZIPROH
                  Associate Network?<span class="req">*</span></label><textarea class="form-control" id="expertise"
                  name="expertise" rows="3"
                  placeholder="Highlight the key skills, methodology, or value you would bring to client assignments..."
                  required></textarea></div>
              <div class="col-md-6"><label class="form-label" for="linkedin">LinkedIn profile <span
                    class="text-muted">(Optional)</span></label><input class="form-control" type="url" id="linkedin"
                  name="linkedin" placeholder="https://linkedin.com/in/username"></div>
              <div class="col-md-6"><label class="form-label" for="cv">CV upload<span class="req">*</span></label><input
                  class="form-control" type="file" id="cv" name="cv" accept=".pdf,.doc,.docx" required>
                <div class="help">Accepted formats: PDF, DOC, DOCX (Max 5MB)</div>
              </div>
              <div class="col-12">
                <div class="form-check"><input class="form-check-input" type="checkbox" id="conflict" name="conflict"
                    required><label class="form-check-label small-label" for="conflict"><strong>Conflict-of-interest
                      declaration:</strong> I declare that I have no conflicts of interest that would prevent me from
                    acting impartially as a ZIPROH Associate. <span class="req">*</span></label></div>
              </div>
              <div class="col-12">
                <div class="form-check"><input class="form-check-input" type="checkbox" id="consent" name="consent"
                    required><label class="form-check-label small-label" for="consent">I consent to ZIPROH retaining my
                    application and contacting me about suitable assignments. <span class="req">*</span></label></div>
              </div>
            </div>
            <div class="mt-4"><button class="btn-solid" type="submit">Submit Application</button></div>
            <div class="form-status" aria-live="polite"></div>
          </form>
        </div>
      </div>
    </section>
@endsection
