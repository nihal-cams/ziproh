@extends('layouts.front')

@section('title', $cmsPage->hero_title)
@section('meta_title', $seo?->meta_title ?: $cmsPage->hero_title.' | ZIPROH')
@section('meta_description', $seo?->meta_description ?: 'Independent, evidence-led assurance, improvement and turnaround support for regulated health and social care providers.')
@section('body_class', '')

@section('content')
    <section class="page-hero" style="background-image:url('{{ asset($cmsPage->hero_image_path) }}')"
        aria-label="{{ $cmsPage->hero_accessible_label ?: $cmsPage->hero_title }}">
        <h1>{{ $cmsPage->hero_title }}</h1>
    </section>
    <section class="section pb-0">
        <div class="container">
            @if($sections['introduction']->is_enabled)
                <div class="section-head reveal" style="max-width:950px">
                    <h2>{{ $sections['introduction']->heading }}</h2>
                    <p class="text-18">{{ $sections['introduction']->body_paragraphs[0] }}</p>
                </div>
            @endif
        </div>
    </section>
    <section>
        <div class="container">
            @if($sections['support']->is_enabled)
                <div class="svc-panel reveal">
                    <h2>{{ $sections['support']->heading }}</h2>
                    <ul class="check-list check-list--lg">
                        @foreach($sections['support']->items as $item)
                            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                                    <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                                </svg><span>{{ $item->text }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($sections['turnaround']->is_enabled)
                <div class="row align-items-center">
                    <div class="col-12 col-lg-6">
                        <div class="svc-text reveal">
                            <h2>{{ $sections['turnaround']->heading }}</h2>
                            <p>{{ $sections['turnaround']->body_paragraphs[0] }}</p>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6 d-flex justify-content-center justify-content-lg-end mb-4 mb-lg-0"><img
                        src="{{ asset($sections['turnaround']->image_path) }}" alt="{{ $sections['turnaround']->image_alt }}" class="vector-style">
                    </div>
                </div>
            @endif

            @if($sections['expectations']->is_enabled)
                <div class="svc-text reveal">
                    <h2>{{ $sections['expectations']->heading }}</h2>
                    <p>{{ $sections['expectations']->body_paragraphs[0] }}</p>
                    <p>{{ $sections['expectations']->body_paragraphs[1] }}</p>
                </div>
            @endif
            @if($sections['outcomes']->is_enabled)
                <div class="svc-panel reveal">
                    <h2>{{ $sections['outcomes']->heading }}</h2>
                    <ul class="check-list check-list--lg">
                        @foreach($sections['outcomes']->items as $item)
                            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                                    <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                                </svg><span>{{ $item->text }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="center-cta pb-3"><a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($cmsPage->enquiry_button_url) }}">{{ $cmsPage->enquiry_button_text }}<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M5 12h14M13 6l6 6-6 6" />
            </svg></span></a></div>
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
