@extends('layouts.front')

@section('title', $way->hero_title)
@section('meta_title', $seo?->meta_title ?: 'The ZIPROH Way | ZIPROH')
@section('meta_description', $seo?->meta_description ?: 'From clarity to confidence and lasting capability – how ZIPROH works alongside provider organisations.')
@section('body_class', '')

@php
    $ctaButtonUrl = $way->cta_button_url ?: '/contact';
    $ctaButtonHref = \App\Support\WebDestination::toUrl($ctaButtonUrl);
@endphp

@section('content')
    <section class="page-hero" style="background-image:url('{{ asset($way->hero_image_path ?: 'assets/img/hero-way.jpg') }}')" aria-label="{{ $way->hero_accessible_label ?: $way->hero_title }}">
        <h1>{{ $way->hero_title }}</h1>
    </section>
    <section class="section">
        <div class="container">
            <div class="section-head section pt-0 mb-0 reveal">
                <h2>{{ $way->intro_heading }}</h2>
                <p class="text-18">{{ $way->intro_paragraph_1 }}</p>
                <p class="text-18">{{ $way->intro_paragraph_2 }}</p>
            </div>
            <div class="text-center reveal">
                <h2>{{ $way->journey_heading }}</h2>
                <p class="text-18" style="color:var(--z-muted)">{{ $way->journey_description }}</p>
            </div>
            <ol class="timeline list-unstyled">
                @foreach($way->journeySteps as $step)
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
            <h2 class="text-center reveal">{{ $way->feel_heading }}</h2>
            <div class="center-row">
                @foreach($way->feelCards as $index => $card)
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
                <h2>{{ $way->cta_heading }}</h2>
                <p>{{ $way->cta_description }}</p>
                <a class="btn-pill btn-pill--light" href="{{ $ctaButtonHref }}">{{ $way->cta_button_text }}<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" /></svg></span></a>
            </div>
        </div>
    </section>
@endsection
