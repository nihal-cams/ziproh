@extends('layouts.admin')
@section('title', \App\Models\LegalPage::PAGES[$page->page_key])
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    <div class="admin-page-heading">
        <div class="admin-page-eyebrow">Page editor</div>
        <h1>{{ \App\Models\LegalPage::PAGES[$page->page_key] }}</h1>
        <p>Manage page content, imagery, search metadata, and publishing.</p>
    </div>
    <form method="POST" action="{{ route('admin.legal-pages.update', $page->page_key) }}" enctype="multipart/form-data" class="card card-body admin-form admin-legal-editor gap-3">
        @csrf
        @method('PUT')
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
                @include('admin.services.field', ['name' => 'last_updated_on', 'label' => 'Last Updated Date', 'type' => 'date', 'value' => $page->last_updated_on->format('Y-m-d'), 'column' => 'col-md-6'])
                <div class="col-12">
                    <label class="form-label" for="body">Policy Content <span class="required-indicator" aria-hidden="true">*</span></label>
                    <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="18" maxlength="200000" required data-legal-editor aria-describedby="body-help @error('body') body-error @enderror">{{ old('body', $page->body) }}</textarea>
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
                <label class="form-check-label" for="is_published">Page is published</label>
            </div>
        </section>
        <div class="admin-form-actions">
            <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1" aria-hidden="true"></i> Save page</button>
            <a class="btn btn-outline-secondary" href="{{ url($page->page_key) }}" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square me-1" aria-hidden="true"></i> View public page</a>
        </div>
    </form>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/legal-editor.css') }}?v={{ filemtime(public_path('assets/css/admin/legal-editor.css')) }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/js/admin/legal-editor.js') }}?v={{ filemtime(public_path('assets/js/admin/legal-editor.js')) }}"></script>
@endpush
