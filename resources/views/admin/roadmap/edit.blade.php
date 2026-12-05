@extends('layouts.admin')
@section('title', 'Our Roadmap')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div><div class="admin-page-eyebrow">Page editor</div><h1>Our Roadmap</h1><p>Manage page content, imagery, search metadata, and publishing.</p></div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('admin.roadmap.stages.index') }}"><i class="fa-solid fa-route me-1" aria-hidden="true"></i> Stages</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.roadmap.items.index') }}"><i class="fa-solid fa-list-check me-1" aria-hidden="true"></i> Roadmap items</a>
    </div>
</div>
<form method="POST" action="{{ route('admin.roadmap.update') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
    @csrf
    @method('PUT')
    <section>
        <h2 class="admin-form-section-title">Hero</h2>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="hero_title">Heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('hero_title') is-invalid @enderror" id="hero_title" name="hero_title" value="{{ old('hero_title', $page->hero_title) }}" required>
                @error('hero_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-lg-8">
                <label class="form-label" for="hero_image">Background image</label>
                <div class="form-text mb-2">1920 × 480 px; JPG, PNG, or WebP; maximum 200 KB.</div>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('hero_image') is-invalid @enderror" type="file" id="hero_image" name="hero_image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected hero image preview">
                    <div class="image-field-preview" data-image-preview><img src="{{ asset($page->hero_image_path ?: 'assets/img/hero-way.jpg') }}" alt="Current hero image preview"></div>
                </div>
                @error('hero_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                <div class="form-text mt-2">Current: {{ $page->hero_image_path ?: 'Bundled default image' }}</div>
                <label class="form-label mt-3" for="hero_accessible_label">Background image accessible label</label>
                <input class="form-control @error('hero_accessible_label') is-invalid @enderror" id="hero_accessible_label" name="hero_accessible_label" value="{{ old('hero_accessible_label', $page->hero_accessible_label) }}" maxlength="255">
                @error('hero_accessible_label')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if(str_starts_with($page->hero_image_path ?? '', 'uploads/roadmap/'))
                    <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="remove_hero_image" id="remove_hero_image" value="1"><label class="form-check-label" for="remove_hero_image">Remove uploaded image and use the default</label></div>
                @endif
            </div>
        </div>
    </section>

    @foreach([
        'Introduction' => ['intro_link_text' => 'Link text', 'intro_link_url' => 'Link destination', 'intro_heading' => 'Heading', 'intro_description' => 'Description'],
        'Page CTA' => ['cta_heading' => 'Heading', 'cta_description' => 'Description', 'cta_button_text' => 'Button text', 'cta_button_url' => 'Button destination'],
    ] as $section => $fields)
    <section>
        <h2 class="admin-form-section-title">{{ $section }}</h2>
        <div class="row g-3">
            @foreach($fields as $field => $label)
            @php
                $isDescription = str_ends_with($field, '_description');
                $isUrl = str_ends_with($field, '_url');
                $limit = $isDescription ? ($field === 'intro_description' ? 5000 : 2000) : ($isUrl ? 2048 : 255);
            @endphp
            <div class="{{ $isDescription ? 'col-12' : 'col-lg-6' }}">
                <label class="form-label" for="{{ $field }}">{{ $label }} <span class="required-indicator" aria-hidden="true">*</span></label>
                @if($isDescription)
                    <textarea class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" rows="3" maxlength="{{ $limit }}" required>{{ old($field, $page->$field) }}</textarea>
                @else
                    <input class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $page->$field) }}" maxlength="{{ $limit }}" required>
                @endif
                @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if($isUrl)<div class="form-text">Enter a local path beginning with / or a valid HTTP/HTTPS URL.</div>@endif
            </div>
            @endforeach
        </div>
    </section>
    @endforeach
    <section>
        <h2 class="admin-form-section-title">Search and social metadata</h2>
        <div class="row g-3">
            <div class="col-lg-6">
                <label class="form-label" for="meta_title">Meta title <span class="text-muted fw-normal">(70 characters)</span></label>
                <input class="form-control @error('meta_title') is-invalid @enderror" id="meta_title" name="meta_title" value="{{ old('meta_title', $page->seo?->meta_title) }}">
                @error('meta_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-lg-6">
                <label class="form-label" for="canonical_url">Canonical URL</label>
                <input class="form-control @error('canonical_url') is-invalid @enderror" type="text" maxlength="255" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $page->seo?->canonical_url) }}" placeholder="/our-roadmap or https://example.com/our-roadmap">
                @error('canonical_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Use a local path beginning with / or a valid HTTP/HTTPS URL.</div>
            </div>
            <div class="col-12">
                <label class="form-label" for="meta_description">Meta description <span class="text-muted fw-normal">(170 characters)</span></label>
                <textarea class="form-control @error('meta_description') is-invalid @enderror" id="meta_description" name="meta_description" rows="3">{{ old('meta_description', $page->seo?->meta_description) }}</textarea>
                @error('meta_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="meta_keywords">Meta keywords</label>
                <textarea class="form-control @error('meta_keywords') is-invalid @enderror" id="meta_keywords" name="meta_keywords" rows="2">{{ old('meta_keywords', $page->seo?->meta_keywords) }}</textarea>
                @error('meta_keywords')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-lg-4">
                <label class="form-label" for="robots">Robots <span class="required-indicator" aria-hidden="true">*</span></label>
                <select class="form-select @error('robots') is-invalid @enderror" id="robots" name="robots" required>
                    @foreach(['index,follow','noindex,follow','index,nofollow','noindex,nofollow'] as $robots)
                        <option value="{{ $robots }}" @selected(old('robots', $page->seo?->robots ?: 'index,follow') === $robots)>{{ $robots }}</option>
                    @endforeach
                </select>
                @error('robots')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-lg-4">
                <label class="form-label" for="og_title">Social title</label>
                <input class="form-control @error('og_title') is-invalid @enderror" id="og_title" name="og_title" value="{{ old('og_title', $page->seo?->og_title) }}">
                @error('og_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-lg-4">
                <label class="form-label" for="og_description">Social description</label>
                <textarea class="form-control @error('og_description') is-invalid @enderror" id="og_description" name="og_description" rows="2">{{ old('og_description', $page->seo?->og_description) }}</textarea>
                @error('og_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-lg-8">
                <label class="form-label" for="og_image">Social preview image</label>
                <div class="form-text mb-2">1200 × 630 px; JPG, PNG, or WebP; maximum 200 KB.</div>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('og_image') is-invalid @enderror" type="file" id="og_image" name="og_image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected social preview image">
                    <div class="image-field-preview" data-image-preview>@if($page->seo?->og_image_path)<img src="{{ asset($page->seo->og_image_path) }}" alt="Current social preview image">@endif</div>
                </div>
                @error('og_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                <div class="form-text mt-2">Current: {{ $page->seo?->og_image_path ?: 'No separate image' }}</div>
                @if(str_starts_with($page->seo?->og_image_path ?? '', 'uploads/roadmap/'))
                    <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="remove_og_image" id="remove_og_image" value="1"><label class="form-check-label" for="remove_og_image">Remove uploaded social image</label></div>
                @endif
            </div>
        </div>
    </section>

    <section>
        <h2 class="admin-form-section-title">Publishing</h2>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" @checked(old('is_published', $page->is_published))>
            <label class="form-check-label fw-semibold" for="is_published">Page is published</label>
        </div>
    </section>

    <div class="admin-form-actions">
        <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save page</button>
        <a class="btn btn-outline-secondary" href="{{ route('roadmap.index') }}" target="_blank" rel="noopener">View public page</a>
    </div>
</form>
@endsection
