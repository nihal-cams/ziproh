@extends('layouts.front')

@section('title', $page->hero_title)
@if($seo?->meta_title) @section('meta_title', $seo->meta_title) @endif
@section('meta_description', $seo?->meta_description ?: '')
@section('body_class', '')

@section('content')
<section class="page-hero page-hero--sm" style="background-image:url('{{ asset($page->hero_image_path ?: 'assets/img/hero-offer.jpg') }}')" aria-label="{{ $page->hero_accessible_label ?: $page->hero_title }}"><h1>{{ $page->hero_title }}</h1></section>
<section class="section"><div class="container"><div class="legal reveal">{!! $page->body !!}</div></div></section>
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
