@extends('layouts.front')

@section('title', 'Accessibility Statement')
@section('meta_description', 'ZIPROH’s commitment to an accessible website.')
@section('body_class', '')

@section('content')
<section class="page-hero page-hero--sm" style="background-image:url('{{ asset('assets/img/hero-offer.jpg') }}')" aria-label="Accessibility Statement"><h1>Accessibility Statement</h1></section>
<section class="section"><div class="container"><div class="legal reveal"><p><em>Last updated: 16 November 2026</em></p><p>ZIPROH wants as many people as possible to be able to use ziproh.com. This statement describes the standard we aim for, known limitations and how to contact us if you have difficulty using the website.</p><h2>Our target</h2><p>We aim for the website to meet the Web Content Accessibility Guidelines (WCAG) 2.2 Level AA. This is a target and is not a claim that every page has been tested or currently meets every success criterion. We will update this statement as our accessibility testing progresses.</p><h2>What we do</h2><p>We aim to use clear page headings, descriptive links, keyboard-accessible navigation, readable text and form labels. We also aim to respect reduced-motion preferences where animations are used. We review accessibility when pages are created or changed and welcome reports from visitors.</p><h2>Tell us about an accessibility problem</h2><p>If you find a problem or need information in another format, email <a href="mailto:admin@ziproh.com">admin@ziproh.com</a> or call <a href="tel:03300434260">0330 043 4260</a>. Please tell us which page or service you were using and what you were trying to do. We will respond as soon as we can and explain what we can do next.</p><h2>If we cannot resolve the problem</h2><p>If we cannot resolve the problem, we will explain the next steps and any appropriate external route available to you.</p><h2>Technical information</h2><p>This website is intended to work with current versions of common browsers and assistive technologies.</p></div></div></section>
<section class="cta-wrap">
  <div class="container">
    <div class="cta reveal">
      <h2>Talk to us about where your organisation stands today</h2>
      <p>Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight</p>
      <a class="btn-pill btn-pill--light" href="{{ route('contact.index') }}">Contact ZIPROH<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
    </div>
  </div>
</section>
@endsection
