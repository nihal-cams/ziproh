@extends('layouts.front')

@section('title', 'About ZIPROH')
@section('meta_description', $seo?->meta_description ?: 'ZIPROH helps health and social care providers understand how safe, effective and resilient their organisations really are, and act where improvement is needed.')
@section('body_class', '')
@section('meta_title', $seo?->meta_title ?: 'About ZIPROH | ZIPROH')

@section('content')
<section class="page-about-hero py-5"
    style="background-image:url('{{ asset($page->hero_image_path) }}')"
    aria-label="{{ $page->hero_accessible_label ?: $page->hero_title }}">

    <div class="d-flex flex-column">
        <h1 class="text-center mb-5">{{ $page->hero_title }}</h1>
        @if($testimonials->isNotEmpty())
            <section class="position-relative">
                <div class="container">
                    <div class="reveal mb-3">

                        <h2 class="mb-4 text-center">{{ $page->testimonials_heading }}</h2>
                    </div>
                    <div class="testi reveal" data-testi-autoplay="6000" role="region" aria-roledescription="carousel"
                        aria-label="Client testimonials">
                        <div class="testi__stage">

                            <div class="testi__logos" role="group" aria-label="Client logo">
                                @foreach($testimonials as $testimonial)
                                    <span class="testi__tile {{ $loop->first ? 'is-active' : '' }}"><img src="{{ asset($testimonial->image_path) }}"
                                        alt="{{ $testimonial->image_alt }}" loading="lazy" decoding="async"></span>
                                @endforeach
                            </div>
                            <div class="testi__quote">
                                <div class="testi__stars" role="img" aria-label="Rated 5 out of 5 stars"><svg viewBox="0 0 24 24"
                                        width="25" height="25" aria-hidden="true" focusable="false">
                                        <path fill="currentColor"
                                        d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                                    </svg><svg viewBox="0 0 24 24" width="25" height="25" aria-hidden="true" focusable="false">
                                        <path fill="currentColor"
                                        d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                                    </svg><svg viewBox="0 0 24 24" width="25" height="25" aria-hidden="true" focusable="false">
                                        <path fill="currentColor"
                                        d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                                    </svg><svg viewBox="0 0 24 24" width="25" height="25" aria-hidden="true" focusable="false">
                                        <path fill="currentColor"
                                        d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                                    </svg><svg viewBox="0 0 24 24" width="25" height="25" aria-hidden="true" focusable="false">
                                        <path fill="currentColor"
                                        d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                                </svg></div>
                                <div class="testi__track">

                                    @foreach($testimonials as $testimonial)
                                        <blockquote class="testi__slide {{ $loop->first ? 'is-active' : '' }} m-0" role="group" aria-roledescription="slide"
                                            aria-label="Testimonial {{ $loop->iteration }}" aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                                            <p>{{ $testimonial->quote }}</p>
                                            <div class="testi__by">
                                                <cite>- {{ $testimonial->person_name }}@if($testimonial->person_role), {{ $testimonial->person_role }}@endif<br>&nbsp;&nbsp;{{ $testimonial->organisation_name }}</cite>
                                            </div>
                                        </blockquote>
                                    @endforeach
                                </div>
                                <div class="testi__controls">
                                    <button type="button" data-testi="prev" aria-label="Previous testimonial"><svg class="ico"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <path d="M15 6l-6 6 6 6" />
                                    </svg></button>
                                    <div class="testi__dots" role="group" aria-label="Choose testimonial"></div>
                                    <button type="button" data-testi="next" aria-label="Next testimonial"><svg class="ico"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <path d="M9 6l6 6-6 6" />
                                    </svg></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </div>

</section>
<section class="section about-intro">
    <div class="container">
        <div class="section-head reveal">
            <h2>{{ $page->intro_heading }}</h2>
            <p>{{ $page->intro_paragraph_1 }}</p>
            <p class="muted p-sub">{{ $page->intro_paragraph_2 }}</p>
        </div>
    </div>
</section>

<section class="pt-0 section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal">
                <h2>{{ $page->founder_heading }}</h2>
                <p>{{ $page->founder_paragraph_1 }}</p>
                <p>{{ $page->founder_paragraph_2 }}</p>
                <p>{{ $page->founder_paragraph_3 }}</p>
                <p>{{ $page->founder_paragraph_4 }}</p>
                <p><strong>{{ $page->founder_statement }}</strong></p>
                <p><strong>{{ $page->founder_name }}</strong><br>{{ $page->founder_role }}</p>
            </div>
            <div class="col-lg-6 reveal" data-delay="1">
                <div class="promise">
                    <h2>{{ $page->promise_heading }}</h2>
                    <h3>{{ $page->promise_subheading }}</h3>
                    <p>{{ $page->promise_description }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pt-0 section">
    <div class="container">
        <h2 class="text-center reveal mb-5">{{ $page->drives_heading }}</h2>
        <div class="row g-4">

            <div class="col-lg-6 reveal" data-delay="1">
                <div class="drive-card drive-card--img-top">
                    <img src="{{ asset($page->vision_image_path) }}" alt="{{ $page->vision_image_alt }}" loading="lazy">
                    <div class="body">
                        <span class="eyebrow eyebrow--line">{{ $page->vision_label }}</span>
                        <h3>{{ $page->vision_heading }}</h3>
                        <p>{{ $page->vision_description }}</p>
                    </div>

                </div>
            </div>


            <div class="col-lg-6 reveal" data-delay="1">
                <div class="drive-card drive-card--img-top">
                    <img src="{{ asset($page->mission_image_path) }}" alt="{{ $page->mission_image_alt }}" loading="lazy">
                    <div class="body">
                        <span class="eyebrow eyebrow--line">{{ $page->mission_label }}</span>
                        <h3>{{ $page->mission_heading }}</h3>
                        <p>{{ $page->mission_description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pt-0 section">
    <div class="container">
        <h2 class="text-center reveal mb-5">{{ $page->values_heading }}</h2>
        <div class="values-row">
            @foreach($page->values as $item)
                <div class="reveal" data-delay="{{ $loop->index % 3 }}">
                    <div class="value-card">
                        <h3><img src="{{ asset($item->image_path) }}" alt="{{ $item->image_alt }}">{{ $item->title }}</h3>
                        <p>{{ $item->description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bring">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6 reveal">
                <h2>{{ $page->bring_heading }}</h2>
                <ul class="check-list">
                    @foreach($page->bringItems as $item)
                        <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                            </svg><span>{{ $item->description }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-5 offset-lg-1 reveal" data-delay="1">
                <div class="rounded-img"><img src="{{ asset($page->bring_image_path) }}"
                    alt="{{ $page->bring_image_alt }}" loading="lazy"></div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="reveal">
            <h2>{{ $page->experience_heading }}</h2>
            <p>{{ $page->experience_paragraph_1 }}</p>
            <p>{{ $page->experience_paragraph_2 }}</p>
        </div>
    </div>
</section>

<section class="pt-0 section">
    <div class="container">
        <h2 class="reveal">{{ $page->working_heading }}</h2>
        <div class="reveal">
            @foreach($page->workingPrinciples as $item)
                <div class="way-item"><strong>{{ $item->title }}:</strong> {{ $item->description }}</div>
            @endforeach
        </div>
    </div>
</section>

<section class="pt-0 section certs" id="certificates" aria-labelledby="certs-title">
    <div class="container">
        <div class="section-head reveal">
            <h2 id="certs-title">{{ $page->accreditations_heading }}</h2>
        </div>
        <ul class="accred-logos">
            @foreach($page->accreditations as $item)
                <li class="reveal"><img src="{{ asset($item->image_path) }}" width="{{ $item->image_width }}" height="{{ $item->image_height }}"
                    alt="{{ $item->image_alt }}" loading="lazy" decoding="async"></li>
            @endforeach
        </ul>
    </div>
</section>

<section class="pt-0 section">
    <div class="container">
        <div class="row align-items-center flex-column-reverse flex-lg-row">
            <div class="col-lg-6">
                <div class="cta reveal in">
                    <h2 class="cta--wide">{{ $page->social_heading }}</h2>
                    <h3 class="social-sub">{{ $page->social_subheading }}</h3>
                    <p>{{ $page->social_description }}</p>

                    <a class="btn-pill btn-pill--light" href="{{ \App\Support\WebDestination::toUrl($page->social_button_url) }}">{{ $page->social_button_text }} <span class="chip">
                            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M5 12h14M13 6l6 6-6 6"></path>
                            </svg>
                        </span>
                    </a>
                </div>
            </div>

            <div class="col-lg-6 d-flex justify-content-center justify-content-lg-end mb-4 mb-lg-0">
                <img src="{{ asset($page->social_image_path) }}" alt="{{ $page->social_image_alt }}"
                class="vector-style">
            </div>
        </div>

        <div class="row g-4 mt-5 social-cards">
            @foreach($page->socialInitiatives as $item)
                <div class="col-md-6 reveal" data-delay="{{ $loop->index % 2 }}">
                    <div class="drive-card drive-card--img-top">
                        <img src="{{ asset($item->image_path) }}"
                        alt="{{ $item->image_alt }}"
                        loading="lazy">
                        <div class="body">
                            <h3>{{ $item->title }}</h3>
                            <p>{{ $item->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <p class="social-closing"><strong>{{ $page->social_closing_statement }}</strong></p>


    </div>
</section>
@endsection
