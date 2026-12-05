@extends('layouts.front')

@section('title', $roadmap->hero_title)
@section('meta_title', $seo?->meta_title ?: 'Our Roadmap | ZIPROH')
@section('meta_description', $seo?->meta_description ?: 'Where ZIPROH is today and where we are heading next – our roadmap across Quality & Compliance, Academy, Compliance Centre and Digital Transformation.')
@section('body_class', '')

@section('content')
<section class="page-hero" style="background-image:url('{{ asset($roadmap->hero_image_path ?: 'assets/img/hero-way.jpg') }}')" aria-label="{{ $roadmap->hero_accessible_label ?: $roadmap->hero_title }}">
      <h1>{{ $roadmap->hero_title }}</h1>
    </section>
    <section class="section pb-4">
      <div class="container">
        <div class="section-head reveal">
          <a class="eyebrow eyebrow--line" href="{{ \App\Support\WebDestination::toUrl($roadmap->intro_link_url) }}">{{ $roadmap->intro_link_text }}</a>
          <h2>{{ $roadmap->intro_heading }}</h2>
          <p>{{ $roadmap->intro_description }}</p>
        </div>

      </div>
    </section>

    <section class="pb-5">
      <div class="container">
        <div class="rm-cols">
          @foreach($roadmap->stages as $stage)
          <section class="rm-col reveal" aria-labelledby="roadmap-stage-{{ $stage->stage_key }}">
            <header class="rm-col__head rm-col__head--c{{ $stage->display_order }}">
              <h3 id="roadmap-stage-{{ $stage->stage_key }}">{{ $stage->title }}</h3>
              @if(filled($stage->timeframe))<span>{{ $stage->timeframe }}</span>@endif
            </header>
            <div class="rm-list">
              @foreach($stage->items as $item)
              <article class="rm-card rm-card--item">
                <p>@if(filled($item->lead_text))<strong>{{ $item->lead_text }}</strong> @endif{{ $item->description }}</p>
              </article>
              @endforeach
            </div>
          </section>
          @endforeach
        </div>
      </div>
    </section>

    <section class="cta-wrap">
      <div class="container">
        <div class="cta reveal">
          <h2>{{ $roadmap->cta_heading }}</h2>
          <p>{{ $roadmap->cta_description }}</p>
          <a class="btn-pill btn-pill--light" href="{{ \App\Support\WebDestination::toUrl($roadmap->cta_button_url) }}">{{ $roadmap->cta_button_text }}<span class="chip"><svg class="ico"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true" focusable="false">
                <path d="M5 12h14M13 6l6 6-6 6" />
              </svg></span></a>
        </div>
      </div>
    </section>
@endsection
