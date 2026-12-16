@extends('layouts.admin')
@section('title', 'Offer cards')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading"><div class="admin-page-eyebrow">Home</div><h1>{{ $record->exists ? 'Edit' : 'Add' }} card — Offer cards</h1></div>
<form method="POST" action="{{ $record->exists ? route('admin.home.offer-cards.update', $record) : route('admin.home.offer-cards.store') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
    @csrf
    @if($record->exists) @method('PUT') @endif
    <section>
        <h2 class="admin-form-section-title">Content</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="title">Title <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $record->title) }}" maxlength="255" required>
                @error('title')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="description">Description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" maxlength="5000" required>{{ old('description', $record->description) }}</textarea>
                @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="image">Icon image @if(!$record->exists)<span class="required-indicator" aria-hidden="true">*</span>@endif</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview" @if(!$record->exists)required @endif>
                    <div class="image-field-preview image-field-preview--icon" data-image-preview><img src="{{ asset($record->image_path ?: 'assets/img/shield.png') }}" alt="{{ $record->image_alt ?: 'Default icon preview' }}"></div>
                </div>
                @unless($record->image_path)<div class="form-text">Sample icon preview. Choose an image to save this card.</div>@endunless
                <div class="form-text">width 48, height 48 px; JPG, PNG or WebP; maximum 100 KB.</div>
                @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="image_alt">Image alt</label>
                <input class="form-control @error('image_alt') is-invalid @enderror" id="image_alt" name="image_alt" value="{{ old('image_alt', $record->image_alt) }}" maxlength="255">
                @error('image_alt')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="button_text">Button text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('button_text') is-invalid @enderror" id="button_text" name="button_text" value="{{ old('button_text', $record->button_text) }}" maxlength="255" required>
                @error('button_text')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="button_url">Button destination <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('button_url') is-invalid @enderror" id="button_url" name="button_url" value="{{ old('button_url', $record->button_url) }}" maxlength="2048" required>
                @error('button_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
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
        <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save card</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.home.offer-cards.index') }}">Cancel</a>
    </div>
</form>
@endsection
