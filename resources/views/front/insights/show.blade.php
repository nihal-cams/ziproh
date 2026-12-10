@extends('layouts.front')

@section('title', $article->title)
@if($seo?->meta_title) @section('meta_title', $seo->meta_title) @endif
@section('meta_description', $seo?->meta_description ?: $article->lead_paragraph)
@section('body_class', '')

@section('content')
    <section class="page-hero" style="background-image:url('{{ asset($page->hero_image_path ?: 'assets/img/hero-insights.jpg') }}')" aria-label="{{ $page->hero_accessible_label ?: $page->hero_title }}"><h1>{{ $page->hero_title }}</h1></section>
    <section class="section">
        <div class="container">
            <article class="article reveal">
                <p class="mb-3"><a class="link-arrow" href="{{ \App\Support\WebDestination::toUrl($article->back_link_url ?: '/insights') }}"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 6l-6 6 6 6" /></svg> {{ $article->back_link_text }}</a></p>
                <div class="article__meta"><span class="cat">{{ $article->category->name }}</span>@if($article->display_date)<span>{{ $article->display_date->format('d M Y') }}</span>@endif</div>
                <h2>{{ $article->title }}</h2>
                <img class="rounded-img mb-4 w-100" style="border-radius:var(--z-radius);aspect-ratio:335/160;object-fit:cover" src="{{ asset($article->image_path) }}" alt="{{ $article->image_alt }}" width="{{ $article->image_width }}" height="{{ $article->image_height }}">
                <p class="lead">{{ $article->lead_paragraph }}</p>
                @foreach($article->body_sections as $section)
                    @if(filled($section['heading'] ?? null))<h3>{{ $section['heading'] }}</h3>@endif
                    @foreach($section['paragraphs'] as $paragraph)<p>{{ $paragraph }}</p>@endforeach
                @endforeach
                @if($article->source_links)
                    <h3>{{ $article->sources_heading }}</h3>
                    <ul>
                        @foreach($article->source_links as $source)
                            <li><a href="{{ \App\Support\WebDestination::toUrl($source['url']) }}" @if($source['open_in_new_tab']) target="_blank" rel="noopener" @endif>{{ $source['label'] }}</a></li>
                        @endforeach
                    </ul>
                @endif
                @if($article->show_community)
                    <div class="article-gate">
                        <h3>{{ $article->community_heading }}</h3>
                        <p class="mb-3">{{ $article->community_description }}</p>
                        <a class="btn-pill" href="{{ \App\Support\WebDestination::toUrl($article->community_button_url) }}">{{ $article->community_button_text }}<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" /></svg></span></a>
                    </div>
                @endif
            </article>
        </div>
    </section>
    @if($article->show_cta)
        <section class="cta-wrap">
            <div class="container">
                <div class="cta reveal">
                    <h2>{{ $article->cta_heading }}</h2>
                    <p>{{ $article->cta_description }}</p>
                    <a class="btn-pill btn-pill--light" href="{{ \App\Support\WebDestination::toUrl($article->cta_button_url) }}">{{ $article->cta_button_text }}<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6" /></svg></span></a>
                </div>
            </div>
        </section>
    @endif
@endsection
