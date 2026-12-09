@extends('layouts.front')

@section('title', $cmsPage->hero_title)
@section('meta_title', $seo?->meta_title ?: $cmsPage->hero_title.' | ZIPROH')
@section('meta_description', $seo?->meta_description ?: 'Connected information, clearer oversight and practical digital transformation support for care providers.')
@section('body_class', '')

@section('content')
    <section class="page-hero" style="background-image:url('{{ asset($cmsPage->hero_image_path) }}')"
        aria-label="{{ $cmsPage->hero_accessible_label ?: $cmsPage->hero_title }}">
        <h1>{{ $cmsPage->hero_title }}</h1>
    </section>
    <section class="section pt-5 pb-0">
        <div class="container">

            @if($sections['introduction']->is_enabled)
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <div class="mb-5 reveal">
                            <h2>{{ $sections['introduction']->heading }}</h2>
                            <p>{{ $sections['introduction']->body_paragraphs[0] }}</p>
                        </div>
                    </div>
                    <div class="col-lg-4 d-flex justify-content-center justify-content-lg-center mb-4 mb-lg-0">
                        <img src="{{ asset($sections['introduction']->image_path) }}" class="vector-style2"
                        alt="{{ $sections['introduction']->image_alt }}">
                    </div>
                </div>
            @endif


        </div>
    </section>
    <section class="pb-4">
        <div class="container">
            @if($sections['diagnostic']->is_enabled)
                <div class="svc-text reveal">
                    <h2>{{ $sections['diagnostic']->heading }}</h2>
                    <p>{{ $sections['diagnostic']->body_paragraphs[0] }}</p>
                </div>
            @endif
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
            @if($sections['adoption']->is_enabled)
                <div class="svc-text reveal">
                    <h2>{{ $sections['adoption']->heading }}</h2>
                    <p>{{ $sections['adoption']->body_paragraphs[0] }}</p>
                </div>
            @endif
            @if($sections['emerging-platform']->is_enabled)
                <div class="svc-text reveal">
                    <h2>{{ $sections['emerging-platform']->heading }}</h2>
                    <p>{{ $sections['emerging-platform']->body_paragraphs[0] }}</p>
                </div>
            @endif
            @if($sections['platform']->is_enabled)
                <div class="svc-panel reveal">
                    <h2>{{ $sections['platform']->heading }}</h2>
                    <ul class="check-list check-list--lg">
                        @foreach($sections['platform']->items as $item)
                            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                                    <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                                </svg><span>{{ $item->text }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if($sections['benefits']->is_enabled)
                <div class="svc-text reveal">
                    <p>{{ $sections['benefits']->body_paragraphs[0] }}</p>
                    <p>{{ $sections['benefits']->body_paragraphs[1] }}</p>
                    <p>{{ $sections['benefits']->body_paragraphs[2] }}</p>
                </div>
            @endif
            @if($sections['principle']->is_enabled)
                <div class="svc-text reveal mb-0">
                    <h2>{{ $sections['principle']->heading }}</h2>
                    <p>{{ $sections['principle']->body_paragraphs[0] }}</p>
                </div>
            @endif
            <div class="center-cta pb-0"><a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($cmsPage->enquiry_button_url) }}">{{ $cmsPage->enquiry_button_text }}<span
                        class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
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
