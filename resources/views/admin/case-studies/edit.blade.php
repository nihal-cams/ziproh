@extends('layouts.admin')
@section('title', 'Case Studies')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    <div class="admin-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div><div class="admin-page-eyebrow">Page editor</div><h1>Case Studies</h1><p>Manage the Case Studies listing and the hero shared by study details.</p></div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.case-studies.studies.index') }}"><i class="fa-regular fa-newspaper me-1" aria-hidden="true"></i> Case studies</a>
        </div>
    </div>
    <form method="POST" action="{{ route('admin.case-studies.update') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
        @csrf
        @method('PUT')
        <section>
            <h2 class="admin-form-section-title">Shared hero</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'hero_title', 'label' => 'Heading', 'value' => $page->hero_title, 'column' => 'col-md-6'])
                @include('admin.services.image', ['name' => 'hero_image', 'label' => 'Background image', 'imageKey' => 'case_hero', 'path' => $page->hero_image_path ?: 'assets/img/hero-case.jpg', 'required' => false])
                @include('admin.services.field', ['name' => 'hero_accessible_label', 'label' => 'Background image accessible label', 'value' => $page->hero_accessible_label, 'column' => 'col-md-6', 'required' => false])
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Introduction</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'intro_heading', 'label' => 'Introduction heading', 'value' => $page->intro_heading, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'intro_description', 'label' => 'Introduction description', 'value' => $page->intro_description, 'column' => 'col-md-6', 'type' => 'textarea'])
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Card labels</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'expand_summary_label', 'label' => 'Expand summary label', 'value' => $page->expand_summary_label, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'collapse_summary_label', 'label' => 'Collapse summary label', 'value' => $page->collapse_summary_label, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'read_more_label', 'label' => 'Read full study label', 'value' => $page->read_more_label, 'column' => 'col-md-6'])
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Contact CTA</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'cta_heading', 'label' => 'CTA heading', 'value' => $page->cta_heading, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'cta_description', 'label' => 'CTA description', 'value' => $page->cta_description, 'column' => 'col-md-6', 'type' => 'textarea'])
                @include('admin.services.field', ['name' => 'cta_button_text', 'label' => 'Button text', 'value' => $page->cta_button_text, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'cta_button_url', 'label' => 'Button destination', 'value' => $page->cta_button_url, 'column' => 'col-md-6', 'type' => 'url'])
            </div>
        </section>
        @if(str_starts_with($page->hero_image_path ?? '', 'uploads/case-studies/'))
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
            <a class="btn btn-outline-secondary" href="{{ route('case-studies.index') }}" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View public page</a>
        </div>
    </form>
@endsection
