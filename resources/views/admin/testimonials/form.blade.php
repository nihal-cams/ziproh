@extends('layouts.admin')
@section('title', 'Testimonials')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading"><div class="admin-page-eyebrow">Home</div><h1>{{ $record->exists ? 'Edit' : 'Add' }} testimonial — Testimonials</h1><p>These testimonials are shared by Home and About.</p></div>
<form method="POST" action="{{ $record->exists ? route('admin.testimonials.update', $record) : route('admin.testimonials.store') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
    @csrf
    @if($record->exists) @method('PUT') @endif
    <section>
        <h2 class="admin-form-section-title">Content</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="quote">Quote <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('quote') is-invalid @enderror" id="quote" name="quote" rows="4" maxlength="5000" required>{{ old('quote', $record->quote) }}</textarea>
                @error('quote')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="person_name">Person name <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('person_name') is-invalid @enderror" id="person_name" name="person_name" value="{{ old('person_name', $record->person_name) }}" maxlength="255" required>
                @error('person_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="person_role">Person role</label>
                <input class="form-control @error('person_role') is-invalid @enderror" id="person_role" name="person_role" value="{{ old('person_role', $record->person_role) }}" maxlength="255">
                @error('person_role')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="organisation_name">Organisation name <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('organisation_name') is-invalid @enderror" id="organisation_name" name="organisation_name" value="{{ old('organisation_name', $record->organisation_name) }}" maxlength="255" required>
                @error('organisation_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="image">Image @if(!$record->exists)<span class="required-indicator" aria-hidden="true">*</span>@endif</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview" @if(!$record->exists)required @endif>
                    <div class="image-field-preview" data-image-preview>@if($record->image_path)<img src="{{ asset($record->image_path) }}" alt="Current image preview">@endif</div>
                </div>
                <div class="form-text">maximum width 1200, maximum height 600 px; JPG, PNG or WebP; maximum 200 KB.</div>
                @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="image_alt">Image alt <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('image_alt') is-invalid @enderror" id="image_alt" name="image_alt" value="{{ old('image_alt', $record->image_alt) }}" maxlength="255" required>
                @error('image_alt')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <section>
        <h2 class="admin-form-section-title">Display settings</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="display_order">Display order <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('display_order') is-invalid @enderror" type="number" min="1" max="999" id="display_order" name="display_order" value="{{ old('display_order', $record->display_order) }}" required>
                @error('display_order')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                <div class="form-text">Lower numbers appear first.</div>
            </div>
            <div class="col-md-6 d-flex align-items-center">
                <input type="hidden" name="is_enabled" value="0">
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="is_enabled" name="is_enabled" value="1" @checked(old('is_enabled', $record->is_enabled))><label class="form-check-label fw-semibold" for="is_enabled">Show this record on the public page</label></div>
            </div>
        </div>
    </section>

    <div class="admin-form-actions">
        <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save testimonial</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.testimonials.index') }}">Cancel</a>
    </div>
</form>
@endsection
