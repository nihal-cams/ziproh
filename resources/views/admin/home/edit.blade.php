@extends('layouts.admin')
@section('title', 'Home')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div><div class="admin-page-eyebrow">Page editor</div><h1>Home</h1><p>Manage page content, imagery, search metadata, and publishing.</p></div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('admin.home.slides.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> Hero slides</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.home.provider-cards.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> Provider management cards</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.home.clarity-items.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> Clarity statements</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.home.support-items.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> Support checklist</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.home.offer-cards.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> Offer cards</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.home.case-studies.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> Case study previews</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.testimonials.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> Testimonials</a>
    </div>
</div>
<form method="POST" action="{{ route('admin.home.update') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
    @csrf
    @method('PUT')
    <section>
        <h2 class="admin-form-section-title">About introduction</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="about_eyebrow">About eyebrow <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('about_eyebrow') is-invalid @enderror" id="about_eyebrow" name="about_eyebrow" value="{{ old('about_eyebrow', $page->about_eyebrow) }}" maxlength="255" required>
                @error('about_eyebrow')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="about_heading">About heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('about_heading') is-invalid @enderror" id="about_heading" name="about_heading" value="{{ old('about_heading', $page->about_heading) }}" maxlength="255" required>
                @error('about_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="about_paragraph_1">About paragraph 1 <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('about_paragraph_1') is-invalid @enderror" id="about_paragraph_1" name="about_paragraph_1" rows="4" maxlength="5000" required>{{ old('about_paragraph_1', $page->about_paragraph_1) }}</textarea>
                @error('about_paragraph_1')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="about_paragraph_2">About paragraph 2 <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('about_paragraph_2') is-invalid @enderror" id="about_paragraph_2" name="about_paragraph_2" rows="4" maxlength="5000" required>{{ old('about_paragraph_2', $page->about_paragraph_2) }}</textarea>
                @error('about_paragraph_2')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="about_image">About image</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('about_image') is-invalid @enderror" type="file" id="about_image" name="about_image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview">
                    <div class="image-field-preview" data-image-preview>@if($page->about_image_path)<img src="{{ asset($page->about_image_path) }}" alt="Current image preview">@endif</div>
                </div>
                <div class="form-text">width 634, height 420 px; JPG, PNG or WebP; maximum 300 KB.</div>
                @error('about_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="about_image_alt">Image alt text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('about_image_alt') is-invalid @enderror" id="about_image_alt" name="about_image_alt" value="{{ old('about_image_alt', $page->about_image_alt) }}" maxlength="255" required>
                @error('about_image_alt')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="about_button_text">About button text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('about_button_text') is-invalid @enderror" id="about_button_text" name="about_button_text" value="{{ old('about_button_text', $page->about_button_text) }}" maxlength="255" required>
                @error('about_button_text')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="about_button_url">About button destination <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('about_button_url') is-invalid @enderror" id="about_button_url" name="about_button_url" value="{{ old('about_button_url', $page->about_button_url) }}" maxlength="2048" required>
                @error('about_button_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Complete Provider Management</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="provider_heading">Provider heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('provider_heading') is-invalid @enderror" id="provider_heading" name="provider_heading" value="{{ old('provider_heading', $page->provider_heading) }}" maxlength="255" required>
                @error('provider_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="provider_description">Provider description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('provider_description') is-invalid @enderror" id="provider_description" name="provider_description" rows="4" maxlength="5000" required>{{ old('provider_description', $page->provider_description) }}</textarea>
                @error('provider_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Clarity band</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="clarity_heading">Clarity heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('clarity_heading') is-invalid @enderror" id="clarity_heading" name="clarity_heading" value="{{ old('clarity_heading', $page->clarity_heading) }}" maxlength="255" required>
                @error('clarity_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="clarity_background_image">Background image</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('clarity_background_image') is-invalid @enderror" type="file" id="clarity_background_image" name="clarity_background_image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview">
                    <div class="image-field-preview" data-image-preview>@if($page->clarity_background_image_path)<img src="{{ asset($page->clarity_background_image_path) }}" alt="Current image preview">@endif</div>
                </div>
                <div class="form-text">width 1920, height 456 px; JPG, PNG or WebP; maximum 200 KB.</div>
                @error('clarity_background_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="clarity_background_accessible_label">Background image accessible label</label>
                <input class="form-control @error('clarity_background_accessible_label') is-invalid @enderror" id="clarity_background_accessible_label" name="clarity_background_accessible_label" value="{{ old('clarity_background_accessible_label', $page->clarity_background_accessible_label) }}" maxlength="255">
                @error('clarity_background_accessible_label')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Practical support</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="support_heading">Support heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('support_heading') is-invalid @enderror" id="support_heading" name="support_heading" value="{{ old('support_heading', $page->support_heading) }}" maxlength="255" required>
                @error('support_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="support_description">Support description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('support_description') is-invalid @enderror" id="support_description" name="support_description" rows="4" maxlength="5000" required>{{ old('support_description', $page->support_description) }}</textarea>
                @error('support_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="support_image">Support image</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('support_image') is-invalid @enderror" type="file" id="support_image" name="support_image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview">
                    <div class="image-field-preview" data-image-preview>@if($page->support_image_path)<img src="{{ asset($page->support_image_path) }}" alt="Current image preview">@endif</div>
                </div>
                <div class="form-text">width 537, height 358 px; JPG, PNG or WebP; maximum 300 KB.</div>
                @error('support_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="support_image_alt">Image alt text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('support_image_alt') is-invalid @enderror" id="support_image_alt" name="support_image_alt" value="{{ old('support_image_alt', $page->support_image_alt) }}" maxlength="255" required>
                @error('support_image_alt')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">The ZIPROH Offer</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="offer_eyebrow">Offer eyebrow <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('offer_eyebrow') is-invalid @enderror" id="offer_eyebrow" name="offer_eyebrow" value="{{ old('offer_eyebrow', $page->offer_eyebrow) }}" maxlength="255" required>
                @error('offer_eyebrow')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="offer_eyebrow_url">Eyebrow destination <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('offer_eyebrow_url') is-invalid @enderror" id="offer_eyebrow_url" name="offer_eyebrow_url" value="{{ old('offer_eyebrow_url', $page->offer_eyebrow_url) }}" maxlength="2048" required>
                @error('offer_eyebrow_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="offer_heading">Offer heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('offer_heading') is-invalid @enderror" id="offer_heading" name="offer_heading" value="{{ old('offer_heading', $page->offer_heading) }}" maxlength="255" required>
                @error('offer_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="offer_description">Offer description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('offer_description') is-invalid @enderror" id="offer_description" name="offer_description" rows="4" maxlength="5000" required>{{ old('offer_description', $page->offer_description) }}</textarea>
                @error('offer_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">The ZIPROH Way feature</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="way_heading">Way heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('way_heading') is-invalid @enderror" id="way_heading" name="way_heading" value="{{ old('way_heading', $page->way_heading) }}" maxlength="255" required>
                @error('way_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="way_description">Way description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('way_description') is-invalid @enderror" id="way_description" name="way_description" rows="4" maxlength="5000" required>{{ old('way_description', $page->way_description) }}</textarea>
                @error('way_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="way_image">Way image</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('way_image') is-invalid @enderror" type="file" id="way_image" name="way_image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview">
                    <div class="image-field-preview" data-image-preview>@if($page->way_image_path)<img src="{{ asset($page->way_image_path) }}" alt="Current image preview">@endif</div>
                </div>
                <div class="form-text">width 513, height 511 px; JPG, PNG or WebP; maximum 300 KB.</div>
                @error('way_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="way_image_alt">Image alt text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('way_image_alt') is-invalid @enderror" id="way_image_alt" name="way_image_alt" value="{{ old('way_image_alt', $page->way_image_alt) }}" maxlength="255" required>
                @error('way_image_alt')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="way_button_text">Way button text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('way_button_text') is-invalid @enderror" id="way_button_text" name="way_button_text" value="{{ old('way_button_text', $page->way_button_text) }}" maxlength="255" required>
                @error('way_button_text')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="way_button_url">Way button destination <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('way_button_url') is-invalid @enderror" id="way_button_url" name="way_button_url" value="{{ old('way_button_url', $page->way_button_url) }}" maxlength="2048" required>
                @error('way_button_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Experience</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="experience_eyebrow">Experience eyebrow <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('experience_eyebrow') is-invalid @enderror" id="experience_eyebrow" name="experience_eyebrow" value="{{ old('experience_eyebrow', $page->experience_eyebrow) }}" maxlength="255" required>
                @error('experience_eyebrow')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="experience_heading">Experience heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('experience_heading') is-invalid @enderror" id="experience_heading" name="experience_heading" value="{{ old('experience_heading', $page->experience_heading) }}" maxlength="255" required>
                @error('experience_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="experience_description">Experience description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('experience_description') is-invalid @enderror" id="experience_description" name="experience_description" rows="4" maxlength="5000" required>{{ old('experience_description', $page->experience_description) }}</textarea>
                @error('experience_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="experience_button_text">Experience button text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('experience_button_text') is-invalid @enderror" id="experience_button_text" name="experience_button_text" value="{{ old('experience_button_text', $page->experience_button_text) }}" maxlength="255" required>
                @error('experience_button_text')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="experience_button_url">Experience button destination <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('experience_button_url') is-invalid @enderror" id="experience_button_url" name="experience_button_url" value="{{ old('experience_button_url', $page->experience_button_url) }}" maxlength="2048" required>
                @error('experience_button_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Testimonials</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="testimonials_eyebrow">Testimonials eyebrow <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('testimonials_eyebrow') is-invalid @enderror" id="testimonials_eyebrow" name="testimonials_eyebrow" value="{{ old('testimonials_eyebrow', $page->testimonials_eyebrow) }}" maxlength="255" required>
                @error('testimonials_eyebrow')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="testimonials_heading">Testimonials heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('testimonials_heading') is-invalid @enderror" id="testimonials_heading" name="testimonials_heading" value="{{ old('testimonials_heading', $page->testimonials_heading) }}" maxlength="255" required>
                @error('testimonials_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Contact CTA</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="cta_heading">CTA heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('cta_heading') is-invalid @enderror" id="cta_heading" name="cta_heading" value="{{ old('cta_heading', $page->cta_heading) }}" maxlength="255" required>
                @error('cta_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="cta_description">CTA description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('cta_description') is-invalid @enderror" id="cta_description" name="cta_description" rows="4" maxlength="5000" required>{{ old('cta_description', $page->cta_description) }}</textarea>
                @error('cta_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="cta_button_text">CTA button text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('cta_button_text') is-invalid @enderror" id="cta_button_text" name="cta_button_text" value="{{ old('cta_button_text', $page->cta_button_text) }}" maxlength="255" required>
                @error('cta_button_text')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="cta_button_url">CTA button destination <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('cta_button_url') is-invalid @enderror" id="cta_button_url" name="cta_button_url" value="{{ old('cta_button_url', $page->cta_button_url) }}" maxlength="2048" required>
                @error('cta_button_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Search and social metadata</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="meta_title">Page title</label>
                <input class="form-control @error('meta_title') is-invalid @enderror" id="meta_title" name="meta_title" value="{{ old('meta_title', $page->seo?->meta_title) }}" maxlength="70">
                @error('meta_title')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="meta_description">Meta description</label>
                <textarea class="form-control @error('meta_description') is-invalid @enderror" id="meta_description" name="meta_description" rows="4" maxlength="170">{{ old('meta_description', $page->seo?->meta_description) }}</textarea>
                @error('meta_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="meta_keywords">Meta keywords</label>
                <textarea class="form-control @error('meta_keywords') is-invalid @enderror" id="meta_keywords" name="meta_keywords" rows="4" maxlength="2000">{{ old('meta_keywords', $page->seo?->meta_keywords) }}</textarea>
                @error('meta_keywords')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="canonical_url">Canonical URL</label>
                <input class="form-control @error('canonical_url') is-invalid @enderror" id="canonical_url" name="canonical_url" value="{{ old('canonical_url', $page->seo?->canonical_url) }}" maxlength="255">
                @error('canonical_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                <div class="form-text">Use a local path beginning with / or a valid HTTP/HTTPS URL.</div>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="robots">Robots <span class="required-indicator" aria-hidden="true">*</span></label>
                <select class="form-select @error('robots') is-invalid @enderror" id="robots" name="robots" required>
                    <option value="index,follow" @selected(old('robots', $page->seo?->robots ?? 'index,follow') === 'index,follow')>index,follow</option>
                    <option value="noindex,follow" @selected(old('robots', $page->seo?->robots ?? 'index,follow') === 'noindex,follow')>noindex,follow</option>
                    <option value="index,nofollow" @selected(old('robots', $page->seo?->robots ?? 'index,follow') === 'index,nofollow')>index,nofollow</option>
                    <option value="noindex,nofollow" @selected(old('robots', $page->seo?->robots ?? 'index,follow') === 'noindex,nofollow')>noindex,nofollow</option>
                </select>
                @error('robots')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="og_title">OG title</label>
                <input class="form-control @error('og_title') is-invalid @enderror" id="og_title" name="og_title" value="{{ old('og_title', $page->seo?->og_title) }}" maxlength="70">
                @error('og_title')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="og_description">OG description</label>
                <textarea class="form-control @error('og_description') is-invalid @enderror" id="og_description" name="og_description" rows="4" maxlength="170">{{ old('og_description', $page->seo?->og_description) }}</textarea>
                @error('og_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="og_image">OG image</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('og_image') is-invalid @enderror" type="file" id="og_image" name="og_image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview">
                    <div class="image-field-preview" data-image-preview>@if($page->seo?->og_image_path)<img src="{{ asset($page->seo?->og_image_path) }}" alt="Current image preview">@endif</div>
                </div>
                <div class="form-text">width 1200, height 630 px; JPG, PNG or WebP; maximum 200 KB.</div>
                <div class="form-check mt-2"><input class="form-check-input" type="checkbox" id="remove_og_image" name="remove_og_image" value="1" @checked(old('remove_og_image'))><label class="form-check-label" for="remove_og_image">Remove current OG image</label></div>
                @error('og_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Publishing</h2>
        <input type="hidden" name="is_published" value="0">
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published" value="1" @checked(old('is_published', $page->is_published))><label class="form-check-label fw-semibold" for="is_published">Page is published</label></div>
    </section>

    <div class="admin-form-actions">
        <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save page content</button>
        <a class="btn btn-outline-secondary" href="{{ route('home.index') }}" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View public page</a>
    </div>
</form>
@endsection
