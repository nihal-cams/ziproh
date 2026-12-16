@extends('layouts.front')

@section('title', 'ZIPROH – Stronger organisations. Better care.')
@section('meta_description', $seo?->meta_description ?: 'ZIPROH works alongside regulated health and social care providers to make the true position visible,')
@section('body_class', '')
@section('meta_title', $seo?->meta_title ?: 'ZIPROH – Stronger organisations. Better care.')

@section('content')
@if($page->heroSlides->isNotEmpty())
    <section class="home-hero hero-carousel" id="heroCarousel" aria-roledescription="carousel"
        aria-label="ZIPROH highlights">
        <div class="hero-track">
            @foreach($page->heroSlides as $slide)
                <div class="hero-slide {{ $loop->first ? 'is-active' : '' }}" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $page->heroSlides->count() }}">
                    <div class="container hero-slide__text">
                        <div class="hero-slide__inner">
                            @if($loop->first)
                                <h1 class="hero-title">{{ $slide->heading }}</h1>
                            @else
                                <h2 class="hero-title">{{ $slide->heading }}</h2>
                            @endif
                            <p>{{ $slide->description }}</p>
                            <div class="actions">
                                <a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($slide->primary_button_url) }}">{{ $slide->primary_button_text }} <span class="chip"><svg
                                            class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                            <path d="M5 12h14M13 6l6 6-6 6" />
                                </svg></span></a>
                                @if($slide->secondary_button_text && $slide->secondary_button_url)
                                    <a class="btn-pill btn-pill--outline" href="{{ \App\Support\WebDestination::toUrl($slide->secondary_button_url) }}">{{ $slide->secondary_button_text }} <span
                                            class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                                                focusable="false">
                                                <path d="M5 12h14M13 6l6 6-6 6" />
                                    </svg></span></a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="hero-slide__media"><img src="{{ asset($slide->image_path) }}"
                        alt="{{ $slide->image_alt }}" width="1244" height="824"></div>
                </div>
            @endforeach

        </div>

        <button type="button" class="hero-arrow hero-prev" aria-label="Previous slide"><svg class="ico"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M15 6l-6 6 6 6" />
        </svg></button>
        <button type="button" class="hero-arrow hero-next" aria-label="Next slide"><svg class="ico" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true" focusable="false">
                <path d="M9 6l6 6-6 6" />
        </svg></button>
        <div class="hero-controls-wrap container">
            <div class="hero-controls">
                <div class="hero-dots" role="tablist" aria-label="Choose slide">
                    <button type="button" class="hero-dot is-active" role="tab" aria-selected="true"
                        aria-label="Slide 1"></button>
                    <button type="button" class="hero-dot" role="tab" aria-selected="false" aria-label="Slide 2"></button>
                    <button type="button" class="hero-dot" role="tab" aria-selected="false" aria-label="Slide 3"></button>
                </div>
            </div>
        </div>
    </section>

@endif

<section class="home-about">
    <div class="container">
        <div class="row align-items-center gx-lg-5 gy-4">
            <div class="col-lg-6 reveal">
                <div class="rounded-img"><img src="{{ asset($page->about_image_path) }}"
                    alt="{{ $page->about_image_alt }}" loading="lazy"></div>
            </div>
            <div class="col-lg-6 reveal" data-delay="1">
                <span class="eyebrow eyebrow--line">{{ $page->about_eyebrow }}</span>
                <h2>{{ $page->about_heading }}</h2>
                <p>{{ $page->about_paragraph_1 }}</p>
                <p class="mb-4">{{ $page->about_paragraph_2 }}</p>
                <a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($page->about_button_url) }}">{{ $page->about_button_text }} <span class="chip"><svg class="ico" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true" focusable="false">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></span></a>
            </div>
        </div>
    </div>
</section>

<section class="section section--tint">
    <div class="container">
        <div class="section-head reveal">
            <h2>{{ $page->provider_heading }}</h2>
            <p>{{ $page->provider_description }}</p>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach($page->providerCards as $item)
                <div class="col-md-6 reveal" data-delay="{{ $loop->index % 2 }}">
                    <div class="z-card cpm-card">
                        <div class="cpm-icon"><img src="{{ asset($item->image_path) }}" alt="{{ $item->image_alt }}"></div>
                        <h3>{{ $item->title }}</h3>
                        <p>{{ $item->description }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="clarity-band section" style="background-image:url('{{ asset($page->clarity_background_image_path) }}')" aria-label="{{ $page->clarity_background_accessible_label ?: $page->clarity_heading }}">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-3 reveal">
                <h2 class="mb-4">{{ $page->clarity_heading }}</h2>
                <ul class="check-list">
                    @foreach($page->clarityItems as $item)
                        <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                            </svg><span>{{ $item->description }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section section--tint">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7 reveal">
                <h2>{{ $page->support_heading }}</h2>
                <p>{{ $page->support_description }}</p>
                <ul class="check-list mt-4">
                    @foreach($page->supportItems as $item)
                        <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                                <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                            </svg><span>{{ $item->description }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-5 reveal" data-delay="1">
                <div class="rounded-img"><img src="{{ asset($page->support_image_path) }}"
                    alt="{{ $page->support_image_alt }}" loading="lazy"></div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="reveal mb-4">
            <a class="eyebrow" href="{{ \App\Support\WebDestination::toUrl($page->offer_eyebrow_url) }}">{{ $page->offer_eyebrow }}</a>
            <h2>{{ $page->offer_heading }}</h2>
            <p style="max-width:812px">{{ $page->offer_description }}</p>
        </div>
        <div class="row g-4 mt-2">
            @foreach($page->offerCards as $item)
                <div class="col-md-6 reveal" data-delay="{{ $loop->index % 2 }}">
                    <div class="z-card offer-card">
                        <div class="offer-card__top"><span class="offer-card__icon"><img src="{{ asset($item->image_path) }}"
                                alt="{{ $item->image_alt }}"></span>
                            <h3>{{ $item->title }}</h3>
                        </div>
                        <p>{{ $item->description }}</p><a class="link-arrow" href="{{ \App\Support\WebDestination::toUrl($item->button_url) }}">{{ $item->button_text }} <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg></a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container">
        <div class="way-feature reveal">
            <div class="way-feature__img"> <img src="{{ asset($page->way_image_path) }}"
                alt="{{ $page->way_image_alt }}"></div>
            <div class="way-feature__body">
                <h2>{{ $page->way_heading }}</h2>
                <p>{{ $page->way_description }}</p>
                <a class="link-arrow mt-2" href="{{ \App\Support\WebDestination::toUrl($page->way_button_url) }}">{{ $page->way_button_text }} <svg class="ico"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></a>
            </div>
        </div>
    </div>
</section>

@if($showCaseStudies)
<section class="section pt-0">
    <div class="container">
        <div class="reveal mb-5">
            <span class="eyebrow eyebrow--line">{{ $page->experience_eyebrow }}</span>
            <h2>{{ $page->experience_heading }}</h2>
            <p>{{ $page->experience_description }}</p>
        </div>
        <div class="row g-4">
            @foreach($page->caseStudies as $item)
                <div class="col-md-6 reveal" data-delay="{{ $loop->index % 2 }}">
                    <a class="case-mini {{ $item->style_variant === 'blue' ? 'case-mini--blue' : '' }}" href="{{ route('case-studies.index').'#'.$item->study->listing_anchor }}">
                        <div class="case-mini__top"><span class="case-mini__num">{{ $item->number_label }}</span><span class="case-mini__tag">{{ $item->study->category_label }}</span></div>
                        <h3>{{ $item->study->title }}</h3>
                        <div class="case-mini__chips">{{ $item->study->highlights[0]['text'] }} &nbsp;|&nbsp; {{ $item->study->highlights[1]['text'] }} &nbsp;|&nbsp; {{ $item->study->highlights[2]['text'] }}</div>
                        <p>{{ $item->study->summary }}</p>
                        <span class="link-arrow">{{ $item->button_text }} <svg class="ico" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg></span>
                    </a>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-5"><a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($page->experience_button_url) }}">{{ $page->experience_button_text }} <span
                    class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M5 12h14M13 6l6 6-6 6" />
        </svg></span></a></div>
    </div>
</section>
@endif

@if($testimonials->isNotEmpty())
    <section class="pb-5">
        <div class="container">
            <div class="reveal mb-3">
                <span class="eyebrow eyebrow--line">{{ $page->testimonials_eyebrow }}</span>
                <h2 class="mb-5">{{ $page->testimonials_heading }}</h2>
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
                                width="20" height="20" aria-hidden="true" focusable="false">
                                <path fill="currentColor"
                                d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                            </svg><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                                <path fill="currentColor"
                                d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                            </svg><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                                <path fill="currentColor"
                                d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                            </svg><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                                <path fill="currentColor"
                                d="M12 2.6l2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4l-5.9 3.2 1.2-6.5L2.5 9.5l6.6-.9z" />
                            </svg><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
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

<section class="cta-wrap">
    <div class="container">
        <div class="cta reveal">
            <h2>{{ $page->cta_heading }}</h2>
            <p>{{ $page->cta_description }}</p>
            <a class="btn-pill btn-pill--light" href="{{ \App\Support\WebDestination::toUrl($page->cta_button_url) }}">{{ $page->cta_button_text }} <span class="chip"><svg class="ico"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M5 12h14M13 6l6 6-6 6" />
            </svg></span></a>
        </div>
    </div>
</section>
@endsection
