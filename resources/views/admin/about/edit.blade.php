@extends('layouts.admin')
@section('title', 'About')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div><div class="admin-page-eyebrow">Page editor</div><h1>About</h1><p>Manage page content, imagery, search metadata, and publishing.</p></div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('admin.about.values.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> Values</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.about.bring-items.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> What we bring items</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.about.working-principles.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> Working principles</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.about.accreditations.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> Accreditations</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.about.social-initiatives.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> Social initiatives</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.testimonials.index') }}"><i class="fa-solid fa-list me-1" aria-hidden="true"></i> Testimonials</a>
    </div>
</div>
<form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
    @csrf
    @method('PUT')
    <section>
        <h2 class="admin-form-section-title">Hero and testimonials</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="hero_title">Hero title <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('hero_title') is-invalid @enderror" id="hero_title" name="hero_title" value="{{ old('hero_title', $page->hero_title) }}" maxlength="255" required>
                @error('hero_title')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="hero_image">Hero image</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('hero_image') is-invalid @enderror" type="file" id="hero_image" name="hero_image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview">
                    <div class="image-field-preview" data-image-preview>@if($page->hero_image_path)<img src="{{ asset($page->hero_image_path) }}" alt="Current image preview">@endif</div>
                </div>
                <div class="form-text">width 1480, height 986 px; JPG, PNG or WebP; maximum 200 KB.</div>
                @error('hero_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="hero_accessible_label">Background image accessible label</label>
                <input class="form-control @error('hero_accessible_label') is-invalid @enderror" id="hero_accessible_label" name="hero_accessible_label" value="{{ old('hero_accessible_label', $page->hero_accessible_label) }}" maxlength="255">
                @error('hero_accessible_label')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="testimonials_heading">Testimonials heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('testimonials_heading') is-invalid @enderror" id="testimonials_heading" name="testimonials_heading" value="{{ old('testimonials_heading', $page->testimonials_heading) }}" maxlength="255" required>
                @error('testimonials_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Introduction</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="intro_heading">Intro heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('intro_heading') is-invalid @enderror" id="intro_heading" name="intro_heading" value="{{ old('intro_heading', $page->intro_heading) }}" maxlength="255" required>
                @error('intro_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="intro_paragraph_1">Intro paragraph 1 <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('intro_paragraph_1') is-invalid @enderror" id="intro_paragraph_1" name="intro_paragraph_1" rows="4" maxlength="5000" required>{{ old('intro_paragraph_1', $page->intro_paragraph_1) }}</textarea>
                @error('intro_paragraph_1')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="intro_paragraph_2">Intro paragraph 2 <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('intro_paragraph_2') is-invalid @enderror" id="intro_paragraph_2" name="intro_paragraph_2" rows="4" maxlength="5000" required>{{ old('intro_paragraph_2', $page->intro_paragraph_2) }}</textarea>
                @error('intro_paragraph_2')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Founder story and promise</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="founder_heading">Founder heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('founder_heading') is-invalid @enderror" id="founder_heading" name="founder_heading" value="{{ old('founder_heading', $page->founder_heading) }}" maxlength="255" required>
                @error('founder_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="founder_paragraph_1">Founder paragraph 1 <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('founder_paragraph_1') is-invalid @enderror" id="founder_paragraph_1" name="founder_paragraph_1" rows="4" maxlength="5000" required>{{ old('founder_paragraph_1', $page->founder_paragraph_1) }}</textarea>
                @error('founder_paragraph_1')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="founder_paragraph_2">Founder paragraph 2 <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('founder_paragraph_2') is-invalid @enderror" id="founder_paragraph_2" name="founder_paragraph_2" rows="4" maxlength="5000" required>{{ old('founder_paragraph_2', $page->founder_paragraph_2) }}</textarea>
                @error('founder_paragraph_2')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="founder_paragraph_3">Founder paragraph 3 <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('founder_paragraph_3') is-invalid @enderror" id="founder_paragraph_3" name="founder_paragraph_3" rows="4" maxlength="5000" required>{{ old('founder_paragraph_3', $page->founder_paragraph_3) }}</textarea>
                @error('founder_paragraph_3')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="founder_paragraph_4">Founder paragraph 4 <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('founder_paragraph_4') is-invalid @enderror" id="founder_paragraph_4" name="founder_paragraph_4" rows="4" maxlength="5000" required>{{ old('founder_paragraph_4', $page->founder_paragraph_4) }}</textarea>
                @error('founder_paragraph_4')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="founder_statement">Founder statement <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('founder_statement') is-invalid @enderror" id="founder_statement" name="founder_statement" rows="4" maxlength="5000" required>{{ old('founder_statement', $page->founder_statement) }}</textarea>
                @error('founder_statement')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="founder_name">Founder name <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('founder_name') is-invalid @enderror" id="founder_name" name="founder_name" value="{{ old('founder_name', $page->founder_name) }}" maxlength="255" required>
                @error('founder_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="founder_role">Founder role <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('founder_role') is-invalid @enderror" id="founder_role" name="founder_role" value="{{ old('founder_role', $page->founder_role) }}" maxlength="255" required>
                @error('founder_role')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="promise_heading">Promise heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('promise_heading') is-invalid @enderror" id="promise_heading" name="promise_heading" value="{{ old('promise_heading', $page->promise_heading) }}" maxlength="255" required>
                @error('promise_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="promise_subheading">Promise subheading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('promise_subheading') is-invalid @enderror" id="promise_subheading" name="promise_subheading" value="{{ old('promise_subheading', $page->promise_subheading) }}" maxlength="255" required>
                @error('promise_subheading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="promise_description">Promise description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('promise_description') is-invalid @enderror" id="promise_description" name="promise_description" rows="4" maxlength="5000" required>{{ old('promise_description', $page->promise_description) }}</textarea>
                @error('promise_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Vision and mission</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="drives_heading">Drives heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('drives_heading') is-invalid @enderror" id="drives_heading" name="drives_heading" value="{{ old('drives_heading', $page->drives_heading) }}" maxlength="255" required>
                @error('drives_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="vision_label">Vision label <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('vision_label') is-invalid @enderror" id="vision_label" name="vision_label" value="{{ old('vision_label', $page->vision_label) }}" maxlength="255" required>
                @error('vision_label')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="vision_heading">Vision heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('vision_heading') is-invalid @enderror" id="vision_heading" name="vision_heading" value="{{ old('vision_heading', $page->vision_heading) }}" maxlength="255" required>
                @error('vision_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="vision_description">Vision description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('vision_description') is-invalid @enderror" id="vision_description" name="vision_description" rows="4" maxlength="5000" required>{{ old('vision_description', $page->vision_description) }}</textarea>
                @error('vision_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="vision_image">Vision image</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('vision_image') is-invalid @enderror" type="file" id="vision_image" name="vision_image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview">
                    <div class="image-field-preview" data-image-preview>@if($page->vision_image_path)<img src="{{ asset($page->vision_image_path) }}" alt="Current image preview">@endif</div>
                </div>
                <div class="form-text">width 1895, height 830 px; JPG, PNG or WebP; maximum 2048 KB.</div>
                @error('vision_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="vision_image_alt">Image alt text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('vision_image_alt') is-invalid @enderror" id="vision_image_alt" name="vision_image_alt" value="{{ old('vision_image_alt', $page->vision_image_alt) }}" maxlength="255" required>
                @error('vision_image_alt')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="mission_label">Mission label <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('mission_label') is-invalid @enderror" id="mission_label" name="mission_label" value="{{ old('mission_label', $page->mission_label) }}" maxlength="255" required>
                @error('mission_label')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="mission_heading">Mission heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('mission_heading') is-invalid @enderror" id="mission_heading" name="mission_heading" value="{{ old('mission_heading', $page->mission_heading) }}" maxlength="255" required>
                @error('mission_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="mission_description">Mission description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('mission_description') is-invalid @enderror" id="mission_description" name="mission_description" rows="4" maxlength="5000" required>{{ old('mission_description', $page->mission_description) }}</textarea>
                @error('mission_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="mission_image">Mission image</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('mission_image') is-invalid @enderror" type="file" id="mission_image" name="mission_image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview">
                    <div class="image-field-preview" data-image-preview>@if($page->mission_image_path)<img src="{{ asset($page->mission_image_path) }}" alt="Current image preview">@endif</div>
                </div>
                <div class="form-text">width 636, height 254 px; JPG, PNG or WebP; maximum 300 KB.</div>
                @error('mission_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="mission_image_alt">Image alt text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('mission_image_alt') is-invalid @enderror" id="mission_image_alt" name="mission_image_alt" value="{{ old('mission_image_alt', $page->mission_image_alt) }}" maxlength="255" required>
                @error('mission_image_alt')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Values</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="values_heading">Values heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('values_heading') is-invalid @enderror" id="values_heading" name="values_heading" value="{{ old('values_heading', $page->values_heading) }}" maxlength="255" required>
                @error('values_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">What we bring</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="bring_heading">Bring heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('bring_heading') is-invalid @enderror" id="bring_heading" name="bring_heading" value="{{ old('bring_heading', $page->bring_heading) }}" maxlength="255" required>
                @error('bring_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="bring_image">Bring image</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('bring_image') is-invalid @enderror" type="file" id="bring_image" name="bring_image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview">
                    <div class="image-field-preview" data-image-preview>@if($page->bring_image_path)<img src="{{ asset($page->bring_image_path) }}" alt="Current image preview">@endif</div>
                </div>
                <div class="form-text">width 1026, height 1092 px; JPG, PNG or WebP; maximum 300 KB.</div>
                @error('bring_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="bring_image_alt">Image alt text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('bring_image_alt') is-invalid @enderror" id="bring_image_alt" name="bring_image_alt" value="{{ old('bring_image_alt', $page->bring_image_alt) }}" maxlength="255" required>
                @error('bring_image_alt')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Experience</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="experience_heading">Experience heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('experience_heading') is-invalid @enderror" id="experience_heading" name="experience_heading" value="{{ old('experience_heading', $page->experience_heading) }}" maxlength="255" required>
                @error('experience_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="experience_paragraph_1">Experience paragraph 1 <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('experience_paragraph_1') is-invalid @enderror" id="experience_paragraph_1" name="experience_paragraph_1" rows="4" maxlength="5000" required>{{ old('experience_paragraph_1', $page->experience_paragraph_1) }}</textarea>
                @error('experience_paragraph_1')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="experience_paragraph_2">Experience paragraph 2 <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('experience_paragraph_2') is-invalid @enderror" id="experience_paragraph_2" name="experience_paragraph_2" rows="4" maxlength="5000" required>{{ old('experience_paragraph_2', $page->experience_paragraph_2) }}</textarea>
                @error('experience_paragraph_2')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Our way of working</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="working_heading">Working heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('working_heading') is-invalid @enderror" id="working_heading" name="working_heading" value="{{ old('working_heading', $page->working_heading) }}" maxlength="255" required>
                @error('working_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Certifications and accreditations</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="accreditations_heading">Accreditations heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('accreditations_heading') is-invalid @enderror" id="accreditations_heading" name="accreditations_heading" value="{{ old('accreditations_heading', $page->accreditations_heading) }}" maxlength="255" required>
                @error('accreditations_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Social value and community</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="social_heading">Social heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('social_heading') is-invalid @enderror" id="social_heading" name="social_heading" value="{{ old('social_heading', $page->social_heading) }}" maxlength="255" required>
                @error('social_heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="social_subheading">Social subheading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('social_subheading') is-invalid @enderror" id="social_subheading" name="social_subheading" value="{{ old('social_subheading', $page->social_subheading) }}" maxlength="255" required>
                @error('social_subheading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="social_description">Social description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('social_description') is-invalid @enderror" id="social_description" name="social_description" rows="4" maxlength="5000" required>{{ old('social_description', $page->social_description) }}</textarea>
                @error('social_description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="social_image">Social image</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('social_image') is-invalid @enderror" type="file" id="social_image" name="social_image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview">
                    <div class="image-field-preview" data-image-preview>@if($page->social_image_path)<img src="{{ asset($page->social_image_path) }}" alt="Current image preview">@endif</div>
                </div>
                <div class="form-text">width 520, height 403 px; JPG, PNG or WebP; maximum 200 KB.</div>
                @error('social_image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="social_image_alt">Image alt text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('social_image_alt') is-invalid @enderror" id="social_image_alt" name="social_image_alt" value="{{ old('social_image_alt', $page->social_image_alt) }}" maxlength="255" required>
                @error('social_image_alt')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="social_button_text">Social button text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('social_button_text') is-invalid @enderror" id="social_button_text" name="social_button_text" value="{{ old('social_button_text', $page->social_button_text) }}" maxlength="255" required>
                @error('social_button_text')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="social_button_url">Social button destination <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('social_button_url') is-invalid @enderror" id="social_button_url" name="social_button_url" value="{{ old('social_button_url', $page->social_button_url) }}" maxlength="2048" required>
                @error('social_button_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="social_closing_statement">Social closing statement <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('social_closing_statement') is-invalid @enderror" id="social_closing_statement" name="social_closing_statement" rows="4" maxlength="5000" required>{{ old('social_closing_statement', $page->social_closing_statement) }}</textarea>
                @error('social_closing_statement')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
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
        <a class="btn btn-outline-secondary" href="{{ route('about.index') }}" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View public page</a>
    </div>
</form>
@endsection
