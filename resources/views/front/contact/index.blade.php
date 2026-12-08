@extends('layouts.front')

@section('title', 'Contact Us')
@section('meta_description', 'Start with a conversation. Tell ZIPROH what is happening in your organisation and what you need to achieve.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-team.jpg') }}')" aria-label="Contact Us">
      <h1>Contact Us</h1>
    </section>
    <section class="contact-top text-center">
      <div class="container reveal">
        <h2>Start with a conversation</h2>
        <p>People contact ZIPROH for different reasons. Choose the route that best describes the conversation you want
          to have and we will direct you to the right team.</p>
      </div>
    </section>
    <section class="contact-wrap">
      <div class="container">
        <div class="contact-card reveal">
          <aside class="contact-side">
            <h2>Get In Touch</h2>
            <p>Tell us what is happening in your organisation and what you need to achieve.</p>
            <div class="contact-line"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0116 0z" />
                <circle cx="12" cy="10" r="3" />
              </svg>
              <div><strong>Address</strong>7 Boars Tye Road,<br>Silver End, Witham,<br>England, CM8 3QD</div>
            </div>
            <div class="contact-line"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <rect x="2" y="4" width="20" height="16" rx="2" />
                <path d="M22 7l-10 6L2 7" />
              </svg>
              <div><strong>Email</strong><a href="mailto:admin@ziproh.com">admin@ziproh.com</a></div>
            </div>
            <div class="contact-line"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path
                  d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1 1 .4 1.9.7 2.8a2 2 0 01-.5 2.1L8.1 9.9a16 16 0 006 6l1.3-1.3a2 2 0 012.1-.4c.9.3 1.8.6 2.8.7a2 2 0 011.7 2z" />
              </svg>
              <div><strong>Telephone</strong><a href="tel:03300434260">03300434260</a></div>
            </div>
            <div class="contact-line"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
                <path d="M14 2v6h6M8 13h8M8 17h8M8 9h2" />
              </svg>
              <div><strong>VAT Number</strong>525212329</div>
            </div>
          </aside>
          <div class="contact-form-wrap">
            <h2>Make an enquiry</h2>
            <form class="z-form" data-ziproh-form="contact"
              data-success="Thank you. Your enquiry has been received and we will direct it to the right ZIPROH team."
              novalidate>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="name">Name<span class="req">*</span></label><input
                    class="form-control" type="text" id="name" name="name" placeholder="Enter Name" autocomplete="name"
                    required></div>
                <div class="col-md-6"><label class="form-label" for="email">Email<span
                      class="req">*</span></label><input class="form-control" type="email" id="email" name="email"
                    placeholder="Enter Email" autocomplete="email" required></div>
                <div class="col-md-6"><label class="form-label" for="phone">Telephone<span
                      class="req">*</span></label><input class="form-control" type="tel" id="phone" name="phone"
                    placeholder="Enter Phone Number" autocomplete="tel" required></div>
                <div class="col-md-6"><label class="form-label" for="organisation">Organisation<span
                      class="req">*</span></label><input class="form-control" type="text" id="organisation"
                    name="organisation" placeholder="Enter Organisation Name" autocomplete="organization" required>
                </div>
                <div class="col-md-6"><label class="form-label" for="role">Role<span class="req">*</span></label><input
                    class="form-control" type="text" id="role" name="role" placeholder="Enter Your Role" required></div>
                <div class="col-md-6"><label class="form-label" for="org_type">Type of organisation or service<span
                      class="req">*</span></label><input class="form-control" type="text" id="org_type" name="org_type"
                    placeholder="e.g. Care Home, Domiciliary" required></div>
                <div class="col-12"><label class="form-label" for="help_with">What would you like help with?<span
                      class="req">*</span></label><select class="form-select" id="help_with" name="help_with" required>
                    <option value="">Select an option...</option>
                    @php
                        $enquiryValue = request()->query('enquiry');
                        $selectedEnquiry = is_string($enquiryValue) ? strtolower(trim($enquiryValue)) : '';
                    @endphp
                    @foreach(config('offer_services') as $enquiryKey => $enquiryService)
                        <option value="{{ $enquiryService['title'] }}" data-enquiry-key="{{ $enquiryKey }}" @selected(in_array($selectedEnquiry, [$enquiryKey, strtolower($enquiryService['title'])], true))>{{ $enquiryService['title'] }}</option>
                    @endforeach
                    <option>Mock inspection or regulatory readiness</option>
                    <option>Turnaround, recovery or enforcement support</option>
                    <option>Registration and regulatory applications</option>
                    <option>Complete provider management</option>
                    <option>Something else</option>
                  </select></div>
                <div class="col-12"><label class="form-label" for="message">Brief description of your enquiry<span
                      class="req">*</span></label><textarea class="form-control" id="message" name="message" rows="3"
                    placeholder="Type your message here..." required></textarea></div>
                <div class="col-12"><span class="form-label">Preferred contact method<span class="req">*</span></span>
                  <div>
                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                        name="contact_method" id="contact_method-0" value="Email" required><label
                        class="form-check-label" for="contact_method-0">Email</label></div>
                    <div class="form-check form-check-inline"><input class="form-check-input" type="radio"
                        name="contact_method" id="contact_method-1" value="Telephone" required><label
                        class="form-check-label" for="contact_method-1">Telephone</label></div>
                  </div>
                  <div class="group-invalid" data-group="contact_method">Please choose an option.</div>
                </div>
                <div class="col-12">
                  <div class="form-check"><input class="form-check-input" type="checkbox" id="consent" name="consent"
                      required><label class="form-check-label small-label" for="consent">I consent to ZIPROH contacting
                      me regarding this enquiry. <span class="req">*</span></label></div>
                </div>
              </div>
              <div class="mt-4"><button class="btn-solid" type="submit">Send enquiry <svg class="ico"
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
        <h2 class="reveal">Other ways to connect</h2>
        <div class="row g-4">
          <div class="col-md-6 reveal">
            <div class="way-card">
              <h3>Join ZIPROH Community</h3>
              <p>Choose this route if you want to join ZIPROH’s developing membership community for peer connection,
                practical resources, sector insight and continuing professional development.</p><a class="btn-line"
                href="{{ route('contact.community') }}">Join the ZIPROH Community</a>
            </div>
          </div>
          <div class="col-md-6 reveal">
            <div class="way-card">
              <h3>Partner with ZIPROH</h3>
              <p>Choose this route if your organisation would like to collaborate with ZIPROH, contribute complementary
                expertise, support a social-value initiative or explore a strategic delivery partnership.</p><a
                class="btn-line" href="{{ route('contact.partner') }}">Discuss a partnership</a>
            </div>
          </div>
          <div class="col-md-6 reveal">
            <div class="way-card">
              <h3>Join Us</h3>
              <p>Explore current and emerging opportunities across provider support, learning, digital, administration
                and project delivery.</p><a class="btn-line" href="{{ route('careers.index') }}">View careers</a>
            </div>
          </div>
          <div class="col-md-6 reveal">
            <div class="way-card">
              <h3>Become a ZIPROH Associate</h3>
              <p>For flexible, assignment-based specialist opportunities, visit Become an Associate and complete the
                associate application form with your CV. Associate submissions route to jobs@ziproh.com.</p><a
                class="btn-line" href="{{ route('careers.associate') }}">Become an Associate</a>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection
