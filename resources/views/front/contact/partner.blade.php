@extends('layouts.front')

@section('title', 'Partner with ZIPROH')
@section('meta_description', $seo?->meta_description ?: 'Choose this route if your organisation would like to collaborate with ZIPROH, contribute complementary expertise, support a social-value initiative or explore a strategic delivery partnership.')
@if($seo?->meta_title) @section('meta_title', $seo->meta_title) @endif
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset($page->hero_image_path ?: 'assets/img/hero-team.jpg') }}')" aria-label="{{ $page->hero_accessible_label ?: $page->hero_title }}"><h1>{{ $page->hero_title }}</h1></section>

<section class="section pb-4"><div class="container"><div class="section-head reveal mb-0" style="max-width:820px"><h2>{{ $copy['intro_heading'] }}</h2><p>{{ $copy['intro_description'] }}</p></div></div></section>

<section class="section pt-2"><div class="container"><div class="row g-4 align-items-start">
<div class="col-lg-5 reveal"><div class="panel"><h3>{{ $copy['partnerships_heading'] }}</h3><ul class="check-list check-list--lg">@foreach($items as $item)
<li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10" fill="currentColor" stroke="none"/><path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2"/></svg><span>{{ $item->title }}</span></li>
@endforeach
</ul></div></div>
<div class="col-lg-7 reveal" data-delay="1"><div class="apply-card" style="max-width:none"><h2>{{ $copy['form_heading'] }}</h2><p class="sub">{{ $copy['form_description'] }}</p><form method="POST" action="{{ route('contact.partner.submit') }}" class="z-form" data-ziproh-form="partner" data-success="{{ $copy['success_message'] }}"  novalidate>
@include('partials.front.submission-fields')
<div class="row g-3"><div class="col-md-6"><label class="form-label" for="name">Name <span class="req">*</span></label><input class="form-control" type="text" id="name" name="name" placeholder="Enter Name" autocomplete="name" required value="{{ is_string(old('name')) ? old('name') : '' }}"></div><div class="col-md-6"><label class="form-label" for="email">Email <span class="req">*</span></label><input class="form-control" type="email" id="email" name="email" placeholder="Enter Email" autocomplete="email" required value="{{ is_string(old('email')) ? old('email') : '' }}"></div>
                @include('partials.front.submission-honeypot')
<div class="col-md-6"><label class="form-label" for="phone">Telephone <span class="req">*</span></label><input class="form-control" type="tel" id="phone" name="phone" placeholder="Enter Phone Number" autocomplete="tel" required value="{{ is_string(old('phone')) ? old('phone') : '' }}"></div><div class="col-md-6"><label class="form-label" for="organisation">Organisation <span class="req">*</span></label><input class="form-control" type="text" id="organisation" name="organisation" placeholder="Enter Organisation Name" autocomplete="organization" required value="{{ is_string(old('organisation')) ? old('organisation') : '' }}"></div><div class="col-md-6"><label class="form-label" for="role">Role <span class="req">*</span></label><input class="form-control" type="text" id="role" name="role" placeholder="Enter Your Role" required value="{{ is_string(old('role')) ? old('role') : '' }}"></div><div class="col-md-6"><label class="form-label" for="partnership_type">Partnership type <span class="req">*</span></label><select class="form-select" id="partnership_type" name="partnership_type" required><option value="">Select an option...</option><option @selected(old('partnership_type') === 'Complementary expertise')>Complementary expertise</option><option @selected(old('partnership_type') === 'Social-value initiative')>Social-value initiative</option><option @selected(old('partnership_type') === 'Strategic delivery partnership')>Strategic delivery partnership</option><option @selected(old('partnership_type') === 'Something else')>Something else</option></select></div><div class="col-12"><label class="form-label" for="message">Brief description of your proposal <span class="req">*</span></label><textarea class="form-control" id="message" name="message" rows="4" placeholder="Tell us how you would like to work with ZIPROH..." required>{{ is_string(old('message')) ? old('message') : '' }}</textarea></div><div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" id="consent" name="consent" required @checked(old('consent') === 'on')><label class="form-check-label small-label" for="consent">I consent to ZIPROH contacting me about this partnership enquiry. <span class="req">*</span></label></div></div></div><div class="mt-4"><button class="btn-solid" type="submit">Discuss a partnership<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button></div><div class="form-status" aria-live="polite"></div></form></div></div>
</div></div></section>

<section class="cta-wrap">
  <div class="container">
    <div class="cta reveal">
      <h2>{{ $copy['cta_heading'] }}</h2>
      <p>{{ $copy['cta_description'] }}</p>
      <a class="btn-pill btn-pill--light" href="{{ \App\Support\WebDestination::toUrl($copy['cta_url']) }}">{{ $copy['cta_button'] }}<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
    </div>
  </div>
</section>

@endsection
