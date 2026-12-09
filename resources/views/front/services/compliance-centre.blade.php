@extends('layouts.front')

@section('title', $cmsPage->hero_title)
@section('meta_title', $seo?->meta_title ?: $cmsPage->hero_title.' | ZIPROH')
@section('meta_description', $seo?->meta_description ?: 'A managed compliance service bringing controlled policies, standards, templates, action tracking and management support together.')
@section('body_class', '')

@section('content')
    <section class="page-hero" style="background-image:url('{{ asset($cmsPage->hero_image_path) }}')"
        aria-label="{{ $cmsPage->hero_accessible_label ?: $cmsPage->hero_title }}">
        <h1>{{ $cmsPage->hero_title }}</h1>
    </section>
    @if($sections['launch-notice']->is_enabled)
        <section class="launch-note" aria-label="Launch announcement">
            <div class="container">
                <p class="launch-note__pill reveal"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <rect x="4" y="5" width="16" height="15" rx="2" />
                        <path d="M4 10h16M8 3v4M16 3v4" />
                    </svg><span>{{ $sections['launch-notice']->body_paragraphs[0] }}</span></p>
            </div>
        </section>
    @endif
    <section class="section pb-0">
        <div class="container">
            @if($sections['introduction']->is_enabled)
                <div class="section-head reveal" style="max-width:820px">
                    <h2>{{ $sections['introduction']->heading }}</h2>
                    <p>{{ $sections['introduction']->body_paragraphs[0] }}</p>
                </div>
            @endif
        </div>
    </section>
    <section class="pb-4">
        <div class="container">
            @if($sections['access']->is_enabled)
                <div class="svc-panel reveal">
                    <h2>{{ $sections['access']->heading }}</h2>
                    <ul class="check-list check-list--lg">
                        @foreach($sections['access']->items as $item)
                            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                                    <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                                </svg><span>{{ $item->text }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if($sections['practice']->is_enabled)
                <div class="svc-text reveal mb-0">
                    <h2>{{ $sections['practice']->heading }}</h2>
                    <p>{{ $sections['practice']->body_paragraphs[0] }}</p>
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
