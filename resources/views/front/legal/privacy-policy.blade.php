@extends('layouts.front')

@section('title', $legalPage->hero_title)
@if($seo?->meta_title) @section('meta_title', $seo->meta_title) @endif
@section('meta_description', $seo?->meta_description ?: 'How ZIPROH collects, uses and protects your personal information.')
@section('body_class', '')

@section('content')
<section class="page-hero page-hero--sm" style="background-image:url('{{ asset($legalPage->hero_image_path ?: 'assets/img/hero-offer.jpg') }}')" aria-label="{{ $legalPage->hero_accessible_label ?: $legalPage->hero_title }}"><h1>{{ $legalPage->hero_title }}</h1></section>
<section class="section"><div class="container"><div class="legal reveal"><p><em>Last updated: {{ $legalPage->last_updated_on->format('j F Y') }}</em></p>{!! $legalPage->body !!}</div></div></section>
<section class="cta-wrap">
  <div class="container">
    <div class="cta reveal">
      <h2>{{ $legalPage->cta_heading }}</h2>
      <p>{{ $legalPage->cta_description }}</p>
      <a class="btn-pill btn-pill--light" href="{{ \App\Support\WebDestination::toUrl($legalPage->cta_button_url) }}">{{ $legalPage->cta_button_text }}<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
    </div>
  </div>
</section>
@endsection
