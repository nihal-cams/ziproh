@extends('layouts.admin')

@section('title', 'The ZIPROH Way')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div>
        <div class="admin-page-eyebrow">Page editor</div>
        <h1>The ZIPROH Way</h1>
        <p>Manage page content, imagery, search metadata, and publishing.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('admin.ziproh-way.steps.index') }}"><i class="fa-solid fa-route me-1"></i> Journey steps</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.ziproh-way.cards.index') }}"><i class="fa-regular fa-images me-1"></i> Feel cards</a>
    </div>
</div>

<form method="POST" action="{{ route('admin.ziproh-way.update') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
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
                @if(str_starts_with($page->hero_image_path ?? '', 'uploads/ziproh-way/'))
                    <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="remove_hero_image" id="remove_hero_image" value="1"><label class="form-check-label" for="remove_hero_image">Remove uploaded image and use the default</label></div>
                @endif
            </div>
        </div>
    </section>

    <section>
        <h2 class="admin-form-section-title">Introduction</h2>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="intro_heading">Heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('intro_heading') is-invalid @enderror" id="intro_heading" name="intro_heading" value="{{ old('intro_heading', $page->intro_heading) }}" required>
                @error('intro_heading')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            @foreach(['intro_paragraph_1' => 'Paragraph one', 'intro_paragraph_2' => 'Paragraph two'] as $field => $label)
                <div class="col-lg-6">
                    <label class="form-label" for="{{ $field }}">{{ $label }} <span class="required-indicator" aria-hidden="true">*</span></label>
                    <textarea class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" rows="4" required>{{ old($field, $page->$field) }}</textarea>
                    @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endforeach
        </div>
    </section>

    <section>
        <h2 class="admin-form-section-title">Journey section</h2>
        <div class="row g-3">
            <div class="col-lg-5">
                <label class="form-label" for="journey_heading">Heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('journey_heading') is-invalid @enderror" id="journey_heading" name="journey_heading" value="{{ old('journey_heading', $page->journey_heading) }}" required>
                @error('journey_heading')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-lg-7">
                <label class="form-label" for="journey_description">Introduction <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('journey_description') is-invalid @enderror" id="journey_description" name="journey_description" rows="3" required>{{ old('journey_description', $page->journey_description) }}</textarea>
                @error('journey_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>

    <section>
        <h2 class="admin-form-section-title">Feel cards section</h2>
        <div class="row g-3"><div class="col-lg-7">
            <label class="form-label" for="feel_heading">Heading <span class="required-indicator" aria-hidden="true">*</span></label>
            <input class="form-control @error('feel_heading') is-invalid @enderror" id="feel_heading" name="feel_heading" value="{{ old('feel_heading', $page->feel_heading) }}" required>
            @error('feel_heading')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div></div>
    </section>

    <section>
        <h2 class="admin-form-section-title">Page CTA</h2>
        <div class="row g-3">
            <div class="col-lg-6">
                <label class="form-label" for="cta_heading">Heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('cta_heading') is-invalid @enderror" id="cta_heading" name="cta_heading" value="{{ old('cta_heading', $page->cta_heading) }}" required>
                @error('cta_heading')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-lg-6">
                <label class="form-label" for="cta_button_text">Button text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('cta_button_text') is-invalid @enderror" id="cta_button_text" name="cta_button_text" value="{{ old('cta_button_text', $page->cta_button_text) }}" required>
                @error('cta_button_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-lg-6">
                <label class="form-label" for="cta_button_url">Button destination <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('cta_button_url') is-invalid @enderror" id="cta_button_url" name="cta_button_url" value="{{ old('cta_button_url', $page->cta_button_url ?: '/contact') }}" placeholder="/contact or https://example.com/contact" required>
                @error('cta_button_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Enter a local path or valid HTTP/HTTPS URL.</div>
            </div>
            <div class="col-12">
                <label class="form-label" for="cta_description">Description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('cta_description') is-invalid @enderror" id="cta_description" name="cta_description" rows="3" required>{{ old('cta_description', $page->cta_description) }}</textarea>
                @error('cta_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>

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
                <input class="form-control @error('canonical_url') is-invalid @enderror" type="text" maxlength="255" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $page->seo?->canonical_url) }}" placeholder="/the-ziproh-way or https://example.com/the-ziproh-way">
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
                @if(str_starts_with($page->seo?->og_image_path ?? '', 'uploads/ziproh-way/'))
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
        <a class="btn btn-outline-secondary" href="{{ route('way.index') }}" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View public page</a>
    </div>
</form>
@endsection
