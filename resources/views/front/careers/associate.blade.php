@extends('layouts.front')

@section('title', 'Become a ZIPROH Associate')
@section('meta_description', $seo?->meta_description ?: 'Bring your expertise. Work flexibly. Deliver to one ZIPROH standard. Apply to the ZIPROH Associate Programme.')
@if($seo?->meta_title) @section('meta_title', $seo->meta_title) @endif
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset($page->hero_image_path ?: 'assets/img/hero-team.jpg') }}')"
      aria-label="{{ $page->hero_accessible_label ?: $page->hero_title }}">
      <h1>{{ $page->hero_title }}</h1>
    </section>

<section class="section">
      <div class="container">
        <div class="section-head reveal mb-0" style="max-width:960px">
          <h2>{{ $copy['intro_heading'] }}</h2>
          <p class="text-18">{{ $copy['intro_description'] }}</p>
          <p class="text-18">{{ $copy['intro_paragraph_2'] }}</p>
        </div>
      </div>
    </section>

<section class="section section--page">
      <div class="container">
        <h2 class="text-center reveal mb-5">{{ $copy['journey_heading'] }}</h2>
        <div class="row g-3">
          @foreach($items as $item)
<div class="col-6 col-lg-3 reveal">
            <div class="journey-card"><span class="num">{{ $loop->iteration }}</span><span>{{ $item->title }}</span>
            </div>
          </div>
@endforeach

        </div>
        <div class="assure-note reveal text-18"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
            <path d="M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5z" />
          </svg>{{ $copy['assurance_note'] }}</div>
        <div class="apply-card reveal mt-5">
          <h2>{{ $copy['form_heading'] }}</h2>
          <p class="sub">{{ $copy['form_description'] }}</p>
          <form method="POST" action="{{ route('careers.associate.submit') }}" enctype="multipart/form-data" class="z-form" data-ziproh-form="associate"
            data-success="{{ $copy['success_message'] }}"
            data-to="jobs@ziproh.com" novalidate>
@include('partials.front.submission-fields')

            <div class="row g-3">
              <div class="col-md-6"><label class="form-label" for="full_name">Full name <span
                    class="req">*</span></label><input class="form-control" type="text" id="full_name" name="full_name"
                  placeholder="Jane Doe" autocomplete="name" required value="{{ is_string(old('full_name')) ? old('full_name') : '' }}"></div>
              <div class="col-md-6"><label class="form-label" for="email">Email address <span
                    class="req">*</span></label><input class="form-control" type="email" id="email" name="email"
                  placeholder="name@example.com" autocomplete="email" required value="{{ is_string(old('email')) ? old('email') : '' }}"></div>
                @include('partials.front.submission-honeypot')

              <div class="col-md-6"><label class="form-label" for="phone">Telephone number <span
                    class="req">*</span></label><input class="form-control" type="tel" id="phone" name="phone"
                  placeholder="+44 (0) 7912 345678" autocomplete="tel" required value="{{ is_string(old('phone')) ? old('phone') : '' }}"></div>
              <div class="col-md-6"><label class="form-label" for="coverage">Town/Region & Areas you can cover <span
                    class="req">*</span></label><input class="form-control" type="text" id="coverage" name="coverage"
                  placeholder="e.g. Manchester (North West England)" required value="{{ is_string(old('coverage')) ? old('coverage') : '' }}"></div>
              <div class="col-md-6"><label class="form-label" for="background">Current role & professional background <span class="req">*</span></label><input class="form-control" type="text" id="background"
                  name="background" placeholder="e.g. Consultant Nurse, Clinical Governance Lead" required value="{{ is_string(old('background')) ? old('background') : '' }}"></div>
              <div class="col-md-6"><label class="form-label" for="experience">Years of health and social care experience <span class="req">*</span></label><select class="form-select" id="experience"
                  name="experience" required>
                  <option value="">Select experience level...</option>
                  <option @selected(old('experience') === 'Less than 2 years')>Less than 2 years</option>
                  <option @selected(old('experience') === '2–5 years')>2–5 years</option>
                  <option @selected(old('experience') === '5–10 years')>5–10 years</option>
                  <option @selected(old('experience') === '10–15 years')>10–15 years</option>
                  <option @selected(old('experience') === 'More than 15 years')>More than 15 years</option>
                </select></div>
              <div class="col-12"><label class="form-label" for="registration">Professional registration and qualifications <span class="req">*</span></label><input class="form-control" type="text"
                  id="registration" name="registration" placeholder="e.g. NMC PIN XXXXX, MSc Healthcare Leadership"
                  required value="{{ is_string(old('registration')) ? old('registration') : '' }}"></div>
              <div class="col-md-6"><label class="form-label" for="regulated_experience">Regulated-sector experience <span class="req">*</span></label><input class="form-control" type="text"
                  id="regulated_experience" name="regulated_experience" placeholder="e.g. CQC, Ofsted, CIW" required value="{{ is_string(old('regulated_experience')) ? old('regulated_experience') : '' }}">
              </div>
              <div class="col-md-6"><label class="form-label" for="specialisms">Specialist areas <span
                    class="req">*</span></label><input class="form-control" type="text" id="specialisms"
                  name="specialisms" placeholder="e.g. Safeguarding, Complex Care, Quality Assurance" required value="{{ is_string(old('specialisms')) ? old('specialisms') : '' }}"></div>
              <div class="col-12"><label class="form-label" for="mock_experience">Mock inspection, audit or consultancy experience <span class="req">*</span></label><textarea class="form-control" id="mock_experience"
                  name="mock_experience" rows="3"
                  placeholder="Briefly describe your experience delivering external/internal audits, mock inspections, or consultancy..."
                  required>{{ is_string(old('mock_experience')) ? old('mock_experience') : '' }}</textarea></div>
              <div class="col-md-6"><label class="form-label" for="dbs">Current DBS status <span
                    class="req">*</span></label><select class="form-select" id="dbs" name="dbs" required>
                  <option value="">Select status...</option>
                  <option @selected(old('dbs') === 'Enhanced DBS – current')>Enhanced DBS – current</option>
                  <option @selected(old('dbs') === 'Enhanced DBS – on the Update Service')>Enhanced DBS – on the Update Service</option>
                  <option @selected(old('dbs') === 'Basic DBS')>Basic DBS</option>
                  <option @selected(old('dbs') === 'Application in progress')>Application in progress</option>
                  <option @selected(old('dbs') === 'No current DBS')>No current DBS</option>
                </select></div>
              <div class="col-md-6"><span class="form-label">Right to work in the UK?<span class="req">*</span></span>
                <div>
                  <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                      name="right_to_work" id="right_to_work-0" value="Yes" required @checked(old('right_to_work') === 'Yes')><label class="form-check-label"
                      for="right_to_work-0">Yes</label></div>
                  <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                      name="right_to_work" id="right_to_work-1" value="No" required @checked(old('right_to_work') === 'No')><label class="form-check-label"
                      for="right_to_work-1">No</label></div>
                </div>
                <div class="group-invalid" data-group="right_to_work">Please choose an option.</div>
              </div>
              <div class="col-md-6"><label class="form-label" for="insurance">Relevant insurance status (where applicable) </label><input class="form-control" type="text" id="insurance" name="insurance"
                  placeholder="e.g. Professional Indemnity Cover" value="{{ is_string(old('insurance')) ? old('insurance') : '' }}"></div>
              <div class="col-md-6"><label class="form-label" for="availability">Typical availability <span
                    class="req">*</span></label><input class="form-control" type="text" id="availability"
                  name="availability" placeholder="e.g. 2 days per week, Ad-hoc" required value="{{ is_string(old('availability')) ? old('availability') : '' }}"></div>
              <div class="col-12"><label class="form-label" for="expertise">What expertise would you bring to the ZIPROH Associate Network? <span class="req">*</span></label><textarea class="form-control" id="expertise"
                  name="expertise" rows="3"
                  placeholder="Highlight the key skills, methodology, or value you would bring to client assignments..."
                  required>{{ is_string(old('expertise')) ? old('expertise') : '' }}</textarea></div>
              <div class="col-md-6"><label class="form-label" for="linkedin">LinkedIn profile <span
                    class="text-muted">(Optional)</span></label><input class="form-control" type="url" id="linkedin"
                  name="linkedin" placeholder="https://linkedin.com/in/username" value="{{ is_string(old('linkedin')) ? old('linkedin') : '' }}"></div>
              <div class="col-md-6"><label class="form-label" for="cv">CV upload <span class="req">*</span></label><input
                  class="form-control" type="file" id="cv" name="cv" data-max-mb="2" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp" aria-describedby="cv_help" required>
                <div class="help" id="cv_help">Accepted formats: PDF, DOC, DOCX, JPG, JPEG, PNG, WebP (Max 2 MB)</div>
              </div>
              <div class="col-md-6">
                <label class="form-label" for="supporting_documents">Supporting documents <span class="text-muted">(Optional)</span></label>
                <input class="form-control" type="file" name="supporting_documents[]" id="supporting_documents" data-max-mb="2" data-max-files="5"
                  accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp" multiple aria-describedby="supporting_documents_help">
                <div class="help" id="supporting_documents_help">Accepted formats: PDF, DOC, DOCX, JPG, JPEG, PNG, WebP (up to 5 files, max 2 MB per file)</div>
              </div>
              <div class="col-12">
                <div class="form-check"><input class="form-check-input" type="checkbox" id="conflict" name="conflict"
                    required @checked(old('conflict') === 'on')><label class="form-check-label small-label" for="conflict"><strong>Conflict-of-interest declaration:</strong> I declare that I have no conflicts of interest that would prevent me from acting impartially as a ZIPROH Associate. <span class="req">*</span></label></div>
              </div>
              <div class="col-12">
                <div class="form-check"><input class="form-check-input" type="checkbox" id="consent" name="consent"
                    required @checked(old('consent') === 'on')><label class="form-check-label small-label" for="consent">I consent to ZIPROH retaining my application and contacting me about suitable assignments. <span class="req">*</span></label></div>
              </div>
            </div>
            <div class="mt-4"><button class="btn-solid" type="submit">Submit Application</button></div>
            <div class="form-status" aria-live="polite"></div>
          </form>
        </div>
      </div>
    </section>

@endsection
