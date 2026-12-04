@extends('layouts.front')

@section('title', $way?->hero_title ?? 'The ZIPROH Way')
@section('meta_title', $seo?->meta_title ?: 'The ZIPROH Way | ZIPROH')
@section('meta_description', $seo?->meta_description ?: 'From clarity to confidence and lasting capability – how ZIPROH works alongside provider organisations.')
@section('body_class', '')

@php
    $ctaButtonUrl = $way?->cta_button_url ?: '/contact';
    $ctaButtonHref = \App\Support\WebDestination::toUrl($ctaButtonUrl);
    $journey = $way?->journeySteps ?? collect([
        (object) ['phase_label' => 'Phase 01', 'title' => 'Understand your needs', 'description' => 'We listen to your concerns, priorities and ambitions.'],
        (object) ['phase_label' => 'Phase 02', 'title' => 'Build clarity', 'description' => 'We help you understand your strengths and where support is needed.'],
        (object) ['phase_label' => 'Phase 03', 'title' => 'Set direction', 'description' => 'We agree clear priorities and meaningful outcomes.'],
        (object) ['phase_label' => 'Phase 04', 'title' => 'Work together', 'description' => 'Our experts support your team to make practical improvements.'],
        (object) ['phase_label' => 'Phase 05', 'title' => 'Make progress last', 'description' => 'We help build lasting capability and confidence.'],
        (object) ['phase_label' => 'Phase 06', 'title' => 'Review and move forward', 'description' => 'We assess progress and support your next steps.'],
        (object) ['phase_label' => 'Phase 07', 'title' => 'Grow responsibly', 'description' => 'We help you pursue new opportunities while protecting care quality.'],
    ]);
    $feelCards = $way?->feelCards ?? collect([
        (object) ['image_path' => 'assets/img/01-listening.png', 'image_alt' => '', 'description' => 'You are listened to before conclusions are drawn.'],
        (object) ['image_path' => 'assets/img/02-evidence-checklist.png', 'image_alt' => '', 'description' => 'Findings are grounded in evidence and professional judgement.'],
        (object) ['image_path' => 'assets/img/03-team.png', 'image_alt' => '', 'description' => 'We do not diagnose a problem and walk away; an assigned ZIPROH team works with you to deliver the improvement.'],
        (object) ['image_path' => 'assets/img/04-constructive-feedback.png', 'image_alt' => '', 'description' => 'Challenge is clear, constructive and connected to practical action.'],
        (object) ['image_path' => 'assets/img/05-continuous-support.png', 'image_alt' => '', 'description' => 'Support continues through implementation, embedding and review, proportionate to your organisation’s needs.'],
        (object) ['image_path' => 'assets/img/06-capability-check.png', 'image_alt' => '', 'description' => 'Your people are involved so confidence and capability remain after the assignment ends.'],
        (object) ['image_path' => 'assets/img/07-progress-chart.png', 'image_alt' => '', 'description' => 'Progress is evidenced through changes in practice, oversight and outcomes—not simply completed documents.'],
    ]);
@endphp

@section('content')
    <section class="page-hero" style="background-image:url('{{ asset($way?->hero_image_path ?: 'assets/img/hero-way.jpg') }}')" aria-label="{{ $way?->hero_accessible_label ?: $way?->hero_title ?: 'The ZIPROH Way' }}">
        <h1>{{ $way?->hero_title ?: 'The ZIPROH Way' }}</h1>
    </section>
    <section class="section">
        <div class="container">
            <div class="section-head section pt-0 mb-0 reveal">
                <h2>{{ $way?->intro_heading ?: 'From clarity to confidence and lasting capability.' }}</h2>
                <p class="text-18">{{ $way?->intro_paragraph_1 ?: 'Every provider is different, but the need for clarity, action and sustainable improvement is universal. The ZIPROH Way is how we work alongside organisations: understanding before prescribing, connecting evidence to action and building the capability to sustain progress.' }}</p>
                <p class="text-18">{{ $way?->intro_paragraph_2 ?: 'We do not begin with a generic solution. We listen to leaders, staff and where appropriate the people receiving care and support. We examine the evidence, observe how systems work in practice and understand the pressures around the service. We then bring the right expertise around the priorities that matter, working with teams to make change practical, owned and visible.' }}</p>
            </div>
            <div class="text-center reveal">
                <h2>{{ $way?->journey_heading ?: 'The client journey' }}</h2>
                <p class="text-18" style="color:var(--z-muted)">{{ $way?->journey_description ?: 'A simple progression: clarity about the real position; confidence to act on the right priorities; and capability to make improvement last.' }}</p>
            </div>
            <ol class="timeline list-unstyled">
                @foreach($journey as $step)
                    <li class="tl-item reveal">
                        <div class="tl-card"><small>{{ $step->phase_label }}</small>
                            <h3>{{ $step->title }}</h3>
                            <p>{{ $step->description }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="section section--soft">
        <div class="container">
            <h2 class="text-center reveal">{{ $way?->feel_heading ?: 'What it feels like to work with ZIPROH' }}</h2>
            <div class="center-row">
                @foreach($feelCards as $index => $card)
                    <div class="reveal" @if($index % 3) data-delay="{{ $index % 3 }}" @endif style="flex:0 0 calc(33.333% - 1rem);min-width:260px">
                        <div class="feel-card"><span class="fi"><img src="{{ asset($card->image_path ?: 'assets/img/01-listening.png') }}" alt="{{ $card->image_alt ?? '' }}"></span>
                            <p>{{ $card->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cta-wrap">
        <div class="container">
            <div class="cta reveal">
                <h2>{{ $way?->cta_heading ?: 'Talk to us about where your organisation stands today' }}</h2>
                <p>{{ $way?->cta_description ?: 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight.' }}</p>
                <a class="btn-pill btn-pill--light" href="{{ $ctaButtonHref }}">{{ $way?->cta_button_text ?: 'Talk to ZIPROH about your organisation' }}<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" /></svg></span></a>
            </div>
        </div>
    </section>
@endsection
