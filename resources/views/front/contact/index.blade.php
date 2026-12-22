@extends('layouts.front')

@section('title', 'Contact Us')
@section('meta_description', $seo?->meta_description ?: 'Start with a conversation. Tell ZIPROH what is happening in your organisation and what you need to achieve.')
@if($seo?->meta_title) @section('meta_title', $seo->meta_title) @endif
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset($page->hero_image_path ?: 'assets/img/hero-team.jpg') }}')" aria-label="{{ $page->hero_accessible_label ?: $page->hero_title }}">
      <h1>{{ $page->hero_title }}</h1>
    </section>

<section class="contact-top text-center">
      <div class="container reveal">
        <h2>{{ $copy['intro_heading'] }}</h2>
        <p>{{ $copy['intro_description'] }}</p>
      </div>
    </section>

<section class="contact-wrap">
      <div class="container">
        <div class="contact-card reveal">
          <aside class="contact-side">
            <h2>{{ $copy['contact_heading'] }}</h2>
            <p>{{ $copy['contact_description'] }}</p>
            <div class="contact-line"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0116 0z" />
                <circle cx="12" cy="10" r="3" />
              </svg>
              <div><strong>Address</strong>{!! nl2br(e($details->address)) !!}</div>
            </div>
            <div class="contact-line"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <rect x="2" y="4" width="20" height="16" rx="2" />
                <path d="M22 7l-10 6L2 7" />
              </svg>
              <div><strong>Email</strong><a href="mailto:{{ $details->email }}">{{ $details->email }}</a></div>
            </div>
            <div class="contact-line"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path
                  d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1 1 .4 1.9.7 2.8a2 2 0 01-.5 2.1L8.1 9.9a16 16 0 006 6l1.3-1.3a2 2 0 012.1-.4c.9.3 1.8.6 2.8.7a2 2 0 011.7 2z" />
              </svg>
              <div><strong>Telephone</strong><a href="tel:{{ $details->phone }}">{{ $details->phone }}</a></div>
            </div>
            <div class="contact-line"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                <path d="M14 2v6h6M8 13h8M8 17h8M8 9h2" />
              </svg>
              <div><strong>VAT Number</strong>{{ $details->vat_number }}</div>
            </div>
          </aside>
          <div class="contact-form-wrap">
            <h2>{{ $copy['form_heading'] }}</h2>
            <form method="POST" action="{{ route('contact.index.submit') }}" class="z-form" data-ziproh-form="contact"
              data-success="{{ $copy['success_message'] }}"
              novalidate>
@include('partials.front.submission-fields')

              <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="name">Name <span class="req">*</span></label><input
                    class="form-control" type="text" id="name" name="name" placeholder="Enter Name" autocomplete="name"
                    required value="{{ is_string(old('name')) ? old('name') : '' }}"></div>
                <div class="col-md-6"><label class="form-label" for="email">Email <span
                      class="req">*</span></label><input class="form-control" type="email" id="email" name="email"
                    placeholder="Enter Email" autocomplete="email" required value="{{ is_string(old('email')) ? old('email') : '' }}"></div>
                @include('partials.front.submission-honeypot')

                <div class="col-md-6"><label class="form-label" for="phone">Telephone <span
                      class="req">*</span></label><input class="form-control" type="tel" id="phone" name="phone"
                    placeholder="Enter Phone Number" autocomplete="tel" required value="{{ is_string(old('phone')) ? old('phone') : '' }}"></div>
                <div class="col-md-6"><label class="form-label" for="organisation">Organisation <span
                      class="req">*</span></label><input class="form-control" type="text" id="organisation"
                    name="organisation" placeholder="Enter Organisation Name" autocomplete="organization" required value="{{ is_string(old('organisation')) ? old('organisation') : '' }}">
                </div>
                <div class="col-md-6"><label class="form-label" for="role">Role <span class="req">*</span></label><input
                    class="form-control" type="text" id="role" name="role" placeholder="Enter Your Role" required value="{{ is_string(old('role')) ? old('role') : '' }}"></div>
                <div class="col-md-6"><label class="form-label" for="org_type">Type of organisation or service <span
                      class="req">*</span></label><input class="form-control" type="text" id="org_type" name="org_type"
                    placeholder="e.g. Care Home, Domiciliary" required value="{{ is_string(old('org_type')) ? old('org_type') : '' }}"></div>
                <div class="col-12"><label class="form-label" for="help_with">What would you like help with? <span
                      class="req">*</span></label><select class="form-select" id="help_with" name="help_with" required>
                    <option value="">Select an option...</option>
                    @php
                        $enquiryValue = request()->query('enquiry');
                        $selectedEnquiry = is_string($enquiryValue) ? strtolower(trim($enquiryValue)) : '';
                    @endphp
                    @foreach(config('offer_services') as $enquiryKey => $enquiryService)
                        <option value="{{ $enquiryService['title'] }}" data-enquiry-key="{{ $enquiryKey }}" @selected(old('help_with') !== null ? old('help_with') === $enquiryService['title'] : in_array($selectedEnquiry, [$enquiryKey, strtolower($enquiryService['title'])], true))>{{ $enquiryService['title'] }}</option>
                    @endforeach
                    <option @selected(old('help_with') === 'Mock inspection or regulatory readiness')>Mock inspection or regulatory readiness</option>
                    <option @selected(old('help_with') === 'Turnaround, recovery or enforcement support')>Turnaround, recovery or enforcement support</option>
                    <option @selected(old('help_with') === 'Registration and regulatory applications')>Registration and regulatory applications</option>
                    <option @selected(old('help_with') === 'Complete provider management')>Complete provider management</option>
                    <option @selected(old('help_with') === 'Something else')>Something else</option>
                  </select></div>
                <div class="col-12"><label class="form-label" for="message">Brief description of your enquiry <span
                      class="req">*</span></label><textarea class="form-control" id="message" name="message" rows="3"
                    placeholder="Type your message here..." required>{{ is_string(old('message')) ? old('message') : '' }}</textarea></div>
                <div class="col-12"><span class="form-label">Preferred contact method<span class="req">*</span></span>
                  <div>
                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                        name="contact_method" id="contact_method-0" value="Email" required @checked(old('contact_method') === 'Email')><label
                        class="form-check-label" for="contact_method-0">Email</label></div>
                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                        name="contact_method" id="contact_method-1" value="Telephone" required @checked(old('contact_method') === 'Telephone')><label
                        class="form-check-label" for="contact_method-1">Telephone</label></div>
                  </div>
                  <div class="group-invalid" data-group="contact_method">Please choose an option.</div>
                </div>
                <div class="col-12">
                  <div class="form-check"><input class="form-check-input" type="checkbox" id="consent" name="consent"
                      required @checked(old('consent') === 'on')><label class="form-check-label small-label" for="consent">I consent to ZIPROH contacting me regarding this enquiry. <span class="req">*</span></label></div>
                </div>
              </div>
              <div class="mt-4"><button class="btn-solid" type="submit">Send enquiry<svg class="ico"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                  </svg></button></div>
              <div class="form-status" aria-live="polite"></div>
            </form>
          </div>
        </div>
      </div>
    </section>

<section class="contact-wrap pt-0">
      <div class="container ways">
        <h2 class="reveal">{{ $copy['connections_heading'] }}</h2>
        <div class="row g-4">
          @foreach($items as $item)
<div class="col-md-6 reveal">
            <div class="way-card">
              <h3>{{ $item->title }}</h3>
              <p>{{ $item->description }}</p><a class="btn-line"
                href="{{ \App\Support\WebDestination::toUrl($item->button_url) }}">{{ $item->button_text }}</a>
            </div>
          </div>
@endforeach

        </div>
      </div>
    </section>

@endsection
