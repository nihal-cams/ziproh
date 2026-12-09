@extends('layouts.front')

@section('title', $cmsPage->hero_title)
@section('meta_title', $seo?->meta_title ?: $cmsPage->hero_title.' | ZIPROH')
@section('meta_description', $seo?->meta_description ?: 'Complete support. One purpose. Better care. Four connected forms of support brought together into one provider-management model.')
@section('body_class', '')

@section('content')
    <section class="page-hero" style="background-image:url('{{ asset($cmsPage->hero_image_path) }}')" aria-label="{{ $cmsPage->hero_accessible_label ?: $cmsPage->hero_title }}">
        <h1>{{ $cmsPage->hero_title }}</h1>
    </section>
    <section class="section ">
        <div class="container">
            <div class="section-head reveal mb-0" style="max-width:1000px">
                <h2>{{ $cmsPage->intro_heading }}</h2>
                <p class="text-18">{{ $cmsPage->intro_paragraph_1 }}</p>
                <p class="text-18">{{ $cmsPage->intro_paragraph_2 }}</p>
            </div>
        </div>
    </section>

    <section class="section pt-0">
        <div class="container">
            <div class="offer-grid">
                <article class="offer-tile reveal"><div class="offer-tile__head"><span class="offer-tile__icon"><svg class="ico" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false">
                                <path
                                d="M12 2l2.4 2 3.1-.3.9 3 2.6 1.7-1 3 1 3-2.6 1.7-.9 3-3.1-.3L12 22l-2.4-2-3.1.3-.9-3L3 15.6l1-3-1-3 2.6-1.7.9-3 3.1.3z" />
                                <path d="M8.5 12l2.5 2.5L16 9.5" />
                        </svg></span>
                        <h3>{!! nl2br(e($offerCards['quality-compliance']->title), false) !!}</h3>
                    </div>
                    <h4>{{ $offerCards['quality-compliance']->tagline }}</h4>
                    <p>{{ $offerCards['quality-compliance']->description }}</p>
                    <a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($offerCards['quality-compliance']->button_url) }}">{{ $offerCards['quality-compliance']->button_text }}<span class="chip"><svg
                                class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg></span></a>
                </article>
                <article class="offer-tile reveal" data-delay="1"><div class="offer-tile__head"><span class="offer-tile__icon"><svg class="ico" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false">
                                <path
                                d="M12 2l2.4 2 3.1-.3.9 3 2.6 1.7-1 3 1 3-2.6 1.7-.9 3-3.1-.3L12 22l-2.4-2-3.1.3-.9-3L3 15.6l1-3-1-3 2.6-1.7.9-3 3.1.3z" />
                                <path d="M8.5 12l2.5 2.5L16 9.5" />
                        </svg></span>
                        <h3>{!! nl2br(e($offerCards['ziproh-academy']->title), false) !!}</h3>
                    </div>
                    <h4>{{ $offerCards['ziproh-academy']->tagline }}</h4>
                    <p>{{ $offerCards['ziproh-academy']->description }}</p>
                    <a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($offerCards['ziproh-academy']->button_url) }}">{{ $offerCards['ziproh-academy']->button_text }}<span class="chip"><svg class="ico"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg></span></a>
                </article>
                <article class="offer-tile reveal"><div class="offer-tile__head"><span class="offer-tile__icon"><svg class="ico" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false">
                                <path
                                d="M12 2l2.4 2 3.1-.3.9 3 2.6 1.7-1 3 1 3-2.6 1.7-.9 3-3.1-.3L12 22l-2.4-2-3.1.3-.9-3L3 15.6l1-3-1-3 2.6-1.7.9-3 3.1.3z" />
                                <path d="M8.5 12l2.5 2.5L16 9.5" />
                        </svg></span>
                        <h3>{!! nl2br(e($offerCards['compliance-centre']->title), false) !!}</h3>
                    </div>
                    <h4>{{ $offerCards['compliance-centre']->tagline }}</h4>
                    <p>{{ $offerCards['compliance-centre']->description }}</p>
                    <a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($offerCards['compliance-centre']->button_url) }}">{{ $offerCards['compliance-centre']->button_text }}<span
                            class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg></span></a>
                </article>
                <article class="offer-tile reveal" data-delay="1"><div class="offer-tile__head"><span class="offer-tile__icon"><svg class="ico" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true" focusable="false">
                                <path
                                d="M12 2l2.4 2 3.1-.3.9 3 2.6 1.7-1 3 1 3-2.6 1.7-.9 3-3.1-.3L12 22l-2.4-2-3.1.3-.9-3L3 15.6l1-3-1-3 2.6-1.7.9-3 3.1.3z" />
                                <path d="M8.5 12l2.5 2.5L16 9.5" />
                        </svg></span>
                        <h3>{!! nl2br(e($offerCards['digital-transformation']->title), false) !!}</h3>
                    </div>
                    <h4>{{ $offerCards['digital-transformation']->tagline }}</h4>
                    <p>{{ $offerCards['digital-transformation']->description }}</p>
                    <a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($offerCards['digital-transformation']->button_url) }}">{{ $offerCards['digital-transformation']->button_text }}<span class="chip"><svg
                                class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg></span></a>
                </article>
                <span class="offer-arrow offer-arrow--h offer-arrow--top" aria-hidden="true"></span>
                <span class="offer-arrow offer-arrow--h offer-arrow--bot" aria-hidden="true"></span>
                <span class="offer-arrow offer-arrow--v offer-arrow--left" aria-hidden="true"></span>
                <span class="offer-arrow offer-arrow--v offer-arrow--right" aria-hidden="true"></span>
                <div class="offer-hub" aria-hidden="true">
                    <div class="offer-hub__in"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <circle cx="9" cy="8" r="3.5" />
                            <path d="M2 20v-1a5 5 0 015-5h4a5 5 0 015 5v1" />
                            <circle cx="17.5" cy="9" r="2.5" />
                            <path d="M17 14h1a4 4 0 014 4v2" />
                        </svg><strong>{{ $cmsPage->hub_title }}</strong><span>{!! nl2br(e($cmsPage->hub_description), false) !!}</span></div>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="connect reveal">
                <div class="connect__col">
                    <h2>{{ $cmsPage->connection_heading }}</h2>
                    <p>{{ $cmsPage->connection_paragraph }}</p>
                </div>
                <div class="connect__col">
                    <h2>{{ $cmsPage->logic_heading }}</h2>
                    <p>{{ $cmsPage->logic_paragraph }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-wrap">
        <div class="container">
            <div class="cta reveal">
                <h2>{{ $cmsPage->cta_heading }}</h2>
                <p>{{ $cmsPage->cta_description }}</p>
                <a class="btn-pill btn-pill--light" href="{{ \App\Support\WebDestination::toUrl($cmsPage->cta_button_url) }}">{{ $cmsPage->cta_button_text }}<span class="chip"><svg class="ico"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></span></a>
            </div>
        </div>
    </section>
@endsection
