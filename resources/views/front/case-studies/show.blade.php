@extends('layouts.front')

@section('title', $study->title)
@if($seo?->meta_title) @section('meta_title', $seo->meta_title) @endif
@section('meta_description', $seo?->meta_description ?: $study->summary)
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset($page->hero_image_path ?: 'assets/img/hero-case.jpg') }}')" aria-label="{{ $page->hero_accessible_label ?: $page->hero_title }}"><h1>{{ $page->hero_title }}</h1></section>
<section class="section"><div class="container"><article class="article reveal">
<p class="mb-3"><a class="link-arrow" href="{{ \App\Support\WebDestination::toUrl($study->back_link_url) }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6"/></svg> {{ $study->back_link_text }}</a></p>
<div class="article__meta"><span class="cat">{{ $study->category_label }}</span></div>
<h2>{{ $study->title }}</h2><div class="case-chips mb-4">
    @include('front.case-studies.highlights')
</div>
<img class="mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:341/181;object-fit:cover" src="{{ asset($study->image_path) }}" alt="{{ $study->image_alt }}" width="341" height="181">
<h3>{{ $study->position_heading }}</h3><p>{{ $study->position_description }}</p>
<h3>{{ $study->action_heading }}</h3><p>{{ $study->action_description }}</p>
<h3>{{ $study->outcome_heading }}</h3><p>{{ $study->outcome_description }}</p>
<div class="article-gate"><h3>{{ $study->challenge_heading }}</h3><p class="mb-3">{{ $study->challenge_description }}</p><a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($study->challenge_button_url) }}">{{ $study->challenge_button_text }}<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a></div>
</article></div></section>
<section class="cta-wrap">
  <div class="container">
    <div class="cta reveal">
      <h2>{{ $study->cta_heading }}</h2>
      <p>{{ $study->cta_description }}</p>
      <a class="btn-pill btn-pill--light" href="{{ \App\Support\WebDestination::toUrl($study->cta_button_url) }}">{{ $study->cta_button_text }}<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
    </div>
  </div>
</section>
@endsection
