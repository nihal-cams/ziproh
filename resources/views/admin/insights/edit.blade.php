@extends('layouts.admin')
@section('title', 'Insights')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    <div class="admin-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div><div class="admin-page-eyebrow">Page editor</div><h1>Insights</h1><p>Manage the Insights listing and the hero shared by article pages.</p></div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.insights.articles.index') }}"><i class="fa-regular fa-newspaper me-1" aria-hidden="true"></i> Articles</a>
            <a class="btn btn-outline-secondary" href="{{ route('admin.insights.categories.index') }}"><i class="fa-solid fa-tags me-1" aria-hidden="true"></i> Categories</a>
        </div>
    </div>
    <form method="POST" action="{{ route('admin.insights.update') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
        @csrf
        @method('PUT')
        @include('admin.insights.fields', ['groups' => config('insights_forms.page'), 'record' => $page])
        @if(str_starts_with($page->hero_image_path ?? '', 'uploads/insights/'))
            <div class="form-check"><input class="form-check-input" type="checkbox" name="remove_hero_image" id="remove_hero_image" value="1"><label class="form-check-label" for="remove_hero_image">Remove uploaded background image and use the original</label></div>
        @endif
        @include('admin.services.seo', ['page' => $page])
        <section>
            <h2 class="admin-form-section-title">Publishing</h2>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" @checked(old('is_published', $errors->any() ? false : $page->is_published))>
                <label class="form-check-label fw-semibold" for="is_published">Page is published</label>
            </div>
        </section>
        <div class="admin-form-actions">
            <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save page</button>
            <a class="btn btn-outline-secondary" href="{{ route('insights.index') }}" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View public page</a>
        </div>
    </form>
@endsection
