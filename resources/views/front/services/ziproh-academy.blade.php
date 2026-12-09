@extends('layouts.front')

@section('title', $cmsPage->hero_title)
@section('meta_title', $seo?->meta_title ?: $cmsPage->hero_title.' | ZIPROH')
@section('meta_description', $seo?->meta_description ?: 'A capability institution helping health and social care leaders and professionals turn learning into better practice.')
@section('body_class', '')

@section('content')
    <section class="page-hero" style="background-image:url('{{ asset($cmsPage->hero_image_path) }}')" aria-label="{{ $cmsPage->hero_accessible_label ?: $cmsPage->hero_title }}">
        <h1>{{ $cmsPage->hero_title }}</h1>
    </section>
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
            @if($sections['pathways']->is_enabled)
                <div class="svc-panel reveal">
                    <h2>{{ $sections['pathways']->heading }}</h2>
                    <ul class="check-list check-list--lg">
                        @foreach($sections['pathways']->items as $item)
                            <li><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <circle cx="12" cy="12" r="10" fill="currentColor" stroke="none" />
                                    <path d="M7.8 12.4l2.9 2.9 5.5-5.8" stroke="#fff" stroke-width="2.2" />
                                </svg><span>{{ $item->text }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if($sections['workforce']->is_enabled)
                <div class="svc-text reveal">
                    <h2>{{ $sections['workforce']->heading }}</h2>
                    <p>{{ $sections['workforce']->body_paragraphs[0] }}</p>
                </div>
            @endif

            @if($sections['more-than-a-course']->is_enabled)
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="svc-text reveal">
                            <h2>{{ $sections['more-than-a-course']->heading }}</h2>
                            <p>{{ $sections['more-than-a-course']->body_paragraphs[0] }}</p>
                        </div>
                    </div>
                    <div class="col-lg-6 d-flex justify-content-center justify-content-lg-center mb-4 acadamy-present">
                        <img src="{{ asset($sections['more-than-a-course']->image_path) }}" alt="{{ $sections['more-than-a-course']->image_alt }}"
                        class="vector-style">
                    </div>
                </div>
            @endif

            @if($sections['courses']->is_enabled)
                <div class="course-section reveal" id="academy-courses" aria-labelledby="courses-h">
                    <h2 id="courses-h">{{ $sections['courses']->heading }}</h2>
                    <p class="course-intro">{{ $sections['courses']->body_paragraphs[0] }}</p>
                    <ul class="course-grid">
                        @foreach($cmsPage->courses as $course)
                            <li class="course-item reveal" data-delay="{{ ($loop->index % 2) + 1 }}">
                                <button type="button" class="course-card" data-pdf="{{ asset($course->pdf_path) }}"
                                    data-pdf-title="{{ $course->title }}" aria-haspopup="dialog"
                                    aria-label="View {{ $course->title }} details (PDF)">
                                    <span class="course-thumb"><img src="{{ asset($course->thumbnail_path) }}"
                                        alt="{{ $course->thumbnail_alt }}" width="910" height="682" loading="lazy"
                                        decoding="async"></span>
                                    <span class="course-body">
                                        <span class="course-title">{{ $course->title }}</span>
                                        <span class="course-tag">{{ $course->tagline }}</span>
                                        <span class="btn-pill course-btn">{{ $course->button_text }}<span class="chip"><svg class="ico"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                                                    <path d="M5 12h14M13 6l6 6-6 6" />
                                        </svg></span></span>
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    @if($sections['platform-notice']->is_enabled)
                        <div class="course-evolve reveal">
                            <span class="course-evolve__badge"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M2 20h20"/></svg></span>
                            <p class="course-evolve__text">{{ $sections['platform-notice']->body_paragraphs[0] }}</p>
                            <span class="course-evolve__track" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-center mt-5">
                        <a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($cmsPage->enquiry_button_url) }}">{{ $cmsPage->enquiry_button_text }}<span class="chip"><svg class="ico"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true" focusable="false">
                                    <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg></span>
                        </a>
                    </div>


                </div>
            @endif
            <div class="pdf-modal" id="pdfModal" role="dialog" aria-modal="true" aria-label="Programme details" hidden>
                <div class="pdf-modal__box">
                    <button type="button" class="pdf-modal__close" aria-label="Close programme details"><svg class="ico"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            aria-hidden="true" focusable="false">
                            <path d="M6 6l12 12M18 6L6 18" />
                    </svg></button>
                    <div class="pdf-modal__bar">
                        <p class="pdf-modal__title"></p><a class="pdf-modal__open" href="#" target="_blank" rel="noopener">Open in
                            new tab</a>
                    </div>
                    <div class="pdf-modal__view">
                        <iframe class="pdf-modal__frame" title="Programme details (PDF)" src="about:blank"></iframe>
                        <div class="pdf-modal__fallback" hidden>
                            <p>Your browser can’t display PDFs inside the page.</p><a class="btn-pill" href="#" target="_blank"
                                rel="noopener">Open the PDF<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true" focusable="false">
                                        <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg></span></a>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </section>
    <section class="cta-wrap">
        <div class="container">
            <div class="cta reveal">
                <h2>{{ $cmsPage->cta_heading }}</h2>
                <p>{{ $cmsPage->cta_description }}</p>
                <a class="btn-pill btn-pill--light" href="{{ \App\Support\WebDestination::toUrl($cmsPage->cta_button_url) }}">{{ $cmsPage->cta_button_text }}<span class="chip"><svg
                            class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></span></a>
            </div>
        </div>
    </section>
@endsection
