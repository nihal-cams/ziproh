@extends('layouts.admin')
@section('title', 'Hero slides')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading"><div class="admin-page-eyebrow">Home</div><h1>{{ $record->exists ? 'Edit' : 'Add' }} slide — Hero slides</h1></div>
<form method="POST" action="{{ $record->exists ? route('admin.home.slides.update', $record) : route('admin.home.slides.store') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
    @csrf
    @if($record->exists) @method('PUT') @endif
    <section>
        <h2 class="admin-form-section-title">Content</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="heading">Heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('heading') is-invalid @enderror" id="heading" name="heading" value="{{ old('heading', $record->heading) }}" maxlength="255" required>
                @error('heading')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="description">Description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" maxlength="5000" required>{{ old('description', $record->description) }}</textarea>
                @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="image">Image @if(!$record->exists)<span class="required-indicator" aria-hidden="true">*</span>@endif</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview" @if(!$record->exists)required @endif>
                    <div class="image-field-preview" data-image-preview>@if($record->image_path)<img src="{{ asset($record->image_path) }}" alt="Current image preview">@endif</div>
                </div>
                <div class="form-text">width 1125, height 640 px; JPG, PNG or WebP; maximum 300 KB.</div>
                @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="image_alt">Image alt <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('image_alt') is-invalid @enderror" id="image_alt" name="image_alt" value="{{ old('image_alt', $record->image_alt) }}" maxlength="255" required>
                @error('image_alt')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="primary_button_text">Primary button text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('primary_button_text') is-invalid @enderror" id="primary_button_text" name="primary_button_text" value="{{ old('primary_button_text', $record->primary_button_text) }}" maxlength="255" required>
                @error('primary_button_text')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="primary_button_url">Primary button destination <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('primary_button_url') is-invalid @enderror" id="primary_button_url" name="primary_button_url" value="{{ old('primary_button_url', $record->primary_button_url) }}" maxlength="2048" required>
                @error('primary_button_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="secondary_button_text">Secondary button text <span class="required-indicator" data-secondary-required hidden aria-hidden="true">*</span></label>
                <input class="form-control @error('secondary_button_text') is-invalid @enderror" id="secondary_button_text" aria-describedby="secondary-button-help" name="secondary_button_text" value="{{ old('secondary_button_text', $record->secondary_button_text) }}" maxlength="255">
                <div class="form-text" id="secondary-button-help">Optional. Provide both text and destination to show a second button.</div>
                @error('secondary_button_text')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="secondary_button_url">Secondary button destination <span class="required-indicator" data-secondary-required hidden aria-hidden="true">*</span></label>
                <input class="form-control @error('secondary_button_url') is-invalid @enderror" id="secondary_button_url" name="secondary_button_url" value="{{ old('secondary_button_url', $record->secondary_button_url) }}" maxlength="2048">
                @error('secondary_button_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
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
        <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save slide</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.home.slides.index') }}">Cancel</a>
    </div>
</form>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/admin/home-slides.js') }}"></script>
@endpush
