@extends('layouts.admin')
@section('title', $page->exists ? 'Edit additional page' : 'Add additional page')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    <div class="admin-page-heading">
        <div class="admin-page-eyebrow">Page editor</div>
        <h1>{{ $page->exists ? 'Edit additional page' : 'Add additional page' }}</h1>
        <p>Manage page content, imagery, search metadata, and publishing.</p>
    </div>
    <form method="POST" action="{{ $page->exists ? route('admin.additional-pages.update', $page) : route('admin.additional-pages.store') }}" enctype="multipart/form-data" class="card card-body admin-form admin-legal-editor gap-3">
        @csrf
        @if($page->exists) @method('PUT') @endif
        <section>
            <h2 class="admin-form-section-title">Page details</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'name', 'label' => 'Page name', 'value' => $page->name, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'slug', 'label' => 'Slug', 'value' => $page->slug, 'max' => 170, 'column' => 'col-md-6'])
                <div class="col-12 form-text">The page name appears in footer links. Use lowercase letters, numbers, and hyphens for the slug. Changing the slug changes the public URL.</div>
                @include('admin.services.field', ['name' => 'display_order', 'label' => 'Display order', 'value' => $page->display_order, 'type' => 'number', 'column' => 'col-md-6'])
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Hero</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'hero_title', 'label' => 'Heading', 'value' => $page->hero_title, 'column' => 'col-md-6'])
                @include('admin.services.image', ['name' => 'hero_image', 'label' => 'Background image', 'imageKey' => 'hero', 'path' => $page->hero_image_path, 'required' => false])
                @include('admin.services.field', ['name' => 'hero_accessible_label', 'label' => 'Background image accessible label', 'value' => $page->hero_accessible_label, 'column' => 'col-md-6', 'required' => false])
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Page Content</h2>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="body">Page Content <span class="required-indicator" aria-hidden="true">*</span></label>
                    <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="18" maxlength="200000" required data-legal-editor data-editor-label="Page Content" aria-describedby="body-help @error('body') body-error @enderror">{{ old('body', $page->body) }}</textarea>
                    @error('body')<div class="invalid-feedback d-block" id="body-error">{{ $message }}</div>@enderror
                    <div class="form-text" id="body-help">Use headings, paragraphs, lists, links, and tables to format the content.</div>
                </div>
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Page CTA</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'cta_heading', 'label' => 'CTA Heading', 'value' => $page->cta_heading, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'cta_description', 'label' => 'CTA Description', 'value' => $page->cta_description, 'type' => 'textarea', 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'cta_button_text', 'label' => 'CTA Button Text', 'value' => $page->cta_button_text, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'cta_button_url', 'label' => 'CTA Button Destination', 'value' => $page->cta_button_url, 'type' => 'url', 'column' => 'col-md-6'])
            </div>
        </section>
        @include('admin.services.seo')
        <section>
            <h2 class="admin-form-section-title">Publishing</h2>
            <input type="hidden" name="is_published" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" @checked(old('is_published', $page->is_published))>
                <label class="form-check-label" for="is_published">Show this page on the public website</label>
            </div>
        </section>
        <div class="admin-form-actions">
            <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1" aria-hidden="true"></i> Save page</button>
            <a class="btn btn-light" href="{{ route('admin.additional-pages.index') }}"><i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Cancel</a>
            @if($page->exists && $page->is_published)
                <a class="btn btn-outline-secondary" href="{{ route('additional-pages.show', $page->slug) }}" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square me-1" aria-hidden="true"></i> View public page</a>
            @endif
        </div>
    </form>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/legal-editor.css') }}?v={{ filemtime(public_path('assets/css/admin/legal-editor.css')) }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/js/admin/legal-editor.js') }}?v={{ filemtime(public_path('assets/js/admin/legal-editor.js')) }}"></script>
    <script src="{{ asset('assets/js/admin/additional-pages.js') }}"></script>
@endpush
