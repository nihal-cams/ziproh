@extends('layouts.admin')
@section('title', $article->exists ? 'Edit insight article' : 'Add insight article')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    <div class="admin-page-heading"><div class="admin-page-eyebrow">Insights</div><h1>{{ $article->exists ? 'Edit article' : 'Add article' }}</h1><p>Manage article content, visibility, images, and search metadata.</p></div>
    <form method="POST" action="{{ $article->exists ? route('admin.insights.articles.update', $article) : route('admin.insights.articles.store') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3" data-insight-article-form @if(!$article->exists) data-new-article @endif>
        @csrf
        @if($article->exists) @method('PUT') @endif
        @include('admin.insights.fields', ['groups' => ['Article details' => config('insights_forms.article.Article details')], 'record' => $article])
        <p class="form-text">Changing a saved slug creates a redirect from the previous URL. The optional display date does not schedule publication.</p>
        @include('admin.insights.articles.body')
        @include('admin.insights.fields', ['groups' => \Illuminate\Support\Arr::only(config('insights_forms.article'), ['Community invitation', 'Contact CTA']), 'record' => $article, 'sectionSwitches' => [
            'Community invitation' => ['name' => 'show_community', 'label' => 'Show community invitation'],
            'Contact CTA' => ['name' => 'show_cta', 'label' => 'Show contact CTA'],
        ]])
        <section>
            <h2 class="admin-form-section-title">SEO inheritance</h2>
            <p class="form-text">Leave the meta title and description blank to use the full article title and lead paragraph. Leave the canonical URL blank to follow the current slug.</p>
            <p class="form-text">Inherited title: {{ $article->title ?: 'The article title' }} | ZIPROH<br>Inherited description: {{ $article->lead_paragraph ?: 'The lead paragraph' }}</p>
        </section>
        @include('admin.services.seo', ['page' => $article])
        <section>@include('admin.insights.switch', ['record' => $article, 'name' => 'is_enabled', 'label' => 'Show this article on the public page'])</section>
        <div class="admin-form-actions">
            <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save article</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.insights.articles.index') }}">Cancel</a>
            @if($article->exists && $article->is_enabled)
                <a class="btn btn-outline-primary" href="{{ route('insights.show', $article->slug) }}" target="_blank" rel="noopener">View article</a>
            @endif
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/insights-form.js') }}"></script>
@endpush
