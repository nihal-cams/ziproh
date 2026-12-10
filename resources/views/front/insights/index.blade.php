@extends('layouts.front')

@section('title', $page->hero_title)
@if($seo?->meta_title) @section('meta_title', $seo->meta_title) @endif
@section('meta_description', $seo?->meta_description ?: 'Practical thinking for better care, stronger governance and confident leadership from ZIPROH.')
@section('body_class', '')

@section('content')
    <section class="page-hero" style="background-image:url('{{ asset($page->hero_image_path ?: 'assets/img/hero-insights.jpg') }}')" aria-label="{{ $page->hero_accessible_label ?: $page->hero_title }}">
        <h1>{{ $page->hero_title }}</h1>
    </section>
    @if($page->show_intro)
        <section class="section">
            <div class="container">
                <div class="text-center reveal mb-0">
                    <h2>{{ $page->intro_heading }}</h2>
                    <p class="text-18" style="max-width:1000px; margin: 0 auto;">{{ $page->intro_description }}</p>
                </div>
            </div>
        </section>
    @endif
    @if($page->show_filters)
        <div class="filter-bar">
            <div class="container">
                <div class="filter-chips" role="group" aria-label="{{ $page->filter_accessible_label }}">
                    <button type="button" class="chip-btn is-active" data-filter="all" aria-pressed="true">{{ $page->filter_all_label }}</button>
                    @foreach($categories as $category)
                        <button type="button" class="chip-btn" data-filter="{{ $category->slug }}" aria-pressed="false">{{ $category->name }}</button>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
    <section class="insight-grid">
        <div class="container">
            <div class="row g-4">
                @foreach($articles as $article)
                    <div class="col-md-6 col-lg-4" data-cat="{{ $article->category->slug }}">
                        <a class="insight-card" href="{{ route('insights.show', $article->slug) }}">
                            <img src="{{ asset($article->image_path) }}" alt="{{ $article->image_alt }}" loading="lazy" width="335" height="180">
                            <div class="insight-card__body">
                                <div class="insight-meta"><span class="cat">{{ $article->category->name }}</span></div>
                                <h3>{{ $article->title }}</h3>
                                <p>{{ $article->summary }}</p>
                                <span class="link-arrow">{{ $page->read_more_label }} <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" /></svg></span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <p class="insight-empty{{ $articles->isEmpty() ? ' show' : '' }}">{{ $page->empty_message }}</p>
        </div>
    </section>
    @if($page->show_community)
        <div class="center-cta">
            <a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($page->community_button_url) }}">{{ $page->community_button_text }}<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" /></svg></span></a>
        </div>
    @endif
    @if($page->show_cta)
        <section class="cta-wrap pt-4">
            <div class="container">
                <div class="cta reveal">
                    <h2>{{ $page->cta_heading }}</h2>
                    <p>{{ $page->cta_description }}</p>
                    <a class="btn-pill btn-pill--light" href="{{ \App\Support\WebDestination::toUrl($page->cta_button_url) }}">{{ $page->cta_button_text }}<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" /></svg></span></a>
                </div>
            </div>
        </section>
    @endif
@endsection
