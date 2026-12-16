@extends('layouts.front')

@section('title', 'Experience and Case Studies')
@if($seo?->meta_title) @section('meta_title', $seo->meta_title) @endif
@section('meta_description', $seo?->meta_description ?: 'The strongest evidence of ZIPROH’s value is the outcome of the work. Our case studies show the position we found, the intervention delivered and the verified change achieved.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset($page->hero_image_path ?: 'assets/img/hero-case.jpg') }}')" aria-label="{{ $page->hero_accessible_label ?: $page->hero_title }}"><h1>{{ $page->hero_title }}</h1></section>
<section class="section"><div class="container"><div class="section-head reveal mb-0"><h2>{{ $page->intro_heading }}</h2>
<p>{{ $page->intro_description }}</p></div></div></section>
<section class="insight-grid"><div class="container"><div class="row g-4 case-grid align-items-start">
@foreach($studies as $study)
    @php($summaryId = 'summary-'.substr($study->listing_anchor, 5))
    <div class="col-md-6 col-lg-4 col-target reveal" id="{{ $study->listing_anchor }}">
        <article class="case-card">
            <img src="{{ asset($study->image_path) }}" alt="{{ $study->image_alt }}" loading="lazy" width="341" height="181">
            <div class="case-card__body">
                <div class="tag">{{ $study->category_label }}</div>
                <h3>{{ $study->title }}</h3>
                <div class="case-chips">@include('front.case-studies.highlights')</div>
                <button class="case-toggle" type="button" data-expand-label="{{ $page->expand_summary_label }}" data-collapse-label="{{ $page->collapse_summary_label }}" data-bs-toggle="collapse" data-bs-target="#{{ $summaryId }}" aria-expanded="false" aria-controls="{{ $summaryId }}">
                    <span>{{ $page->expand_summary_label }}</span>
                    <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </button>
                <div class="collapse" id="{{ $summaryId }}">
                    <div class="case-summary">
                        <p>{{ $study->summary }}</p>
                        <a class="link-arrow" href="{{ route('case-studies.show', $study->slug) }}">{{ $page->read_more_label }}
                            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
                                <path d="M5 12h14M13 6l6 6-6 6"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </article>
    </div>
@endforeach
</div></div></section>
<section class="cta-wrap">
  <div class="container">
    <div class="cta reveal">
      <h2>{{ $page->cta_heading }}</h2>
      <p>{{ $page->cta_description }}</p>
      <a class="btn-pill btn-pill--light" href="{{ \App\Support\WebDestination::toUrl($page->cta_button_url) }}">{{ $page->cta_button_text }}<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
    </div>
  </div>
</section>
@endsection
