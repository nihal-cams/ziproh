@extends('layouts.front')

@section('title', 'Careers at ZIPROH')
@section('meta_description', 'Explore current and emerging opportunities to work with ZIPROH across provider support, learning, digital, administration and project delivery.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset('assets/img/hero-team.jpg') }}')" aria-label="Careers at ZIPROH"><h1>Careers at ZIPROH</h1></section>
<section class="section pb-4"><div class="container"><div class="section-head reveal mb-0" style="max-width:780px">
<h2>Do meaningful work with a team committed to stronger organisations and better care.</h2>
<p>ZIPROH is growing and welcomes people who share our commitment to professionalism, evidence, learning and practical improvement. Opportunities may arise across provider support, learning, digital, administration and project delivery.</p></div></div></section>
<section class="careers-list section section--page"><div class="container">
<p class="text-center ff-ui reveal mx-auto p-sub" style="max-width:680px;color:var(--z-muted)">We welcome applications for current and emerging opportunities. Select the area that best matches your experience to continue to the application form.</p>
<div class="careers-grid">
<article class="career-card reveal"><span class="career-type">Provider support</span><h3>Quality &amp; Compliance Consultant</h3><p>Support regulated providers with assurance reviews, mock inspections and practical service improvement.</p><a class="btn-line" href="{{ route('careers.application', ['role' => 'Quality and compliance']) }}">Apply for this opportunity</a></article>
<article class="career-card reveal" data-delay="1"><span class="career-type">Provider support</span><h3>Provider Improvement Specialist</h3><p>Work alongside leadership teams to strengthen governance, recovery and sustained improvement.</p><a class="btn-line" href="{{ route('careers.application', ['role' => 'Provider support']) }}">Apply for this opportunity</a></article>
<article class="career-card reveal"><span class="career-type">Learning</span><h3>Learning &amp; Development Specialist</h3><p>Help leaders and care professionals build confidence and capability through practical learning.</p><a class="btn-line" href="{{ route('careers.application', ['role' => 'Learning and development']) }}">Apply for this opportunity</a></article>
<article class="career-card reveal" data-delay="1"><span class="career-type">Digital</span><h3>Digital &amp; Data Specialist</h3><p>Help connect provider information, workflows and oversight through digital transformation.</p><a class="btn-line" href="{{ route('careers.application', ['role' => 'Digital and data']) }}">Apply for this opportunity</a></article>
<article class="career-card reveal"><span class="career-type">Operations</span><h3>Administration &amp; Project Coordinator</h3><p>Support the coordination and delivery of work across ZIPROH’s provider and project teams.</p><a class="btn-line" href="{{ route('careers.application', ['role' => 'Administration and operations']) }}">Apply for this opportunity</a></article>
</div><p class="careers-note">Opportunities are subject to current client and business needs. Applications are reviewed against current and emerging roles.</p>
</div></section>
@endsection
