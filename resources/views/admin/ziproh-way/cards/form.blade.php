@extends('layouts.admin')

@section('title', $card->exists ? 'Edit Feel Card' : 'Add Feel Card')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading">
    <a class="btn btn-sm btn-light mb-3" href="{{ route('admin.ziproh-way.cards.index') }}"><i class="fa-solid fa-arrow-left me-1"></i> Feel cards</a>
    <div class="admin-page-eyebrow">The ZIPROH Way / Feel cards</div>
    <h1>{{ $card->exists ? 'Edit feel card' : 'Add feel card' }}</h1>
    <p>Manage the card image, text, position, and public visibility.</p>
</div>

<form class="card card-body admin-form gap-3" method="POST" enctype="multipart/form-data" action="{{ $card->exists ? route('admin.ziproh-way.cards.update', $card) : route('admin.ziproh-way.cards.store') }}">
    @csrf
    @if($card->exists) @method('PUT') @endif

    <section>
        <h2 class="admin-form-section-title">Card content</h2>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="description">Card text <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" maxlength="2000" required>{{ old('description', $card->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-lg-8">
                <label class="form-label" for="image">Icon image @if(!$card->exists)<span class="required-indicator" aria-hidden="true">*</span>@endif</label>
                <div class="image-field-control" data-image-preview-control>
                    <input class="form-control @error('image') is-invalid @enderror" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected feel-card image preview" @if(!$card->exists)required @endif>
                    <div class="image-field-preview" data-image-preview>@if($card->image_path)<img src="{{ asset($card->image_path) }}" alt="Current feel-card image">@endif</div>
                </div>
                @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                <div class="form-text mt-2">Square image, exactly 400 × 400 px. JPG, PNG, or WebP; maximum 100 KB.</div>
                @if($card->image_path)
                    <div class="form-text mt-2">Current image: {{ $card->image_path }}</div>
                    @if(str_starts_with($card->image_path, 'uploads/ziproh-way/'))
                        <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1"><label class="form-check-label" for="remove_image">Remove current uploaded image</label></div>
                    @endif
                @endif
            </div>
            <div class="col-lg-4">
                <label class="form-label" for="image_alt">Image alt text</label>
                <input class="form-control @error('image_alt') is-invalid @enderror" id="image_alt" name="image_alt" value="{{ old('image_alt', $card->image_alt) }}" maxlength="255">
                <div class="form-text">Leave blank when the icon is decorative.</div>
                @error('image_alt')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>

    <section>
        <h2 class="admin-form-section-title">Display settings</h2>
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <label class="form-label" for="display_order">Display order <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('display_order') is-invalid @enderror" type="number" min="1" max="999" id="display_order" name="display_order" value="{{ old('display_order', $card->display_order) }}" required>
                @error('display_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Lower numbers appear first.</div>
            </div>
            <div class="col-md-8 pt-md-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_enabled" id="is_enabled" value="1" @checked(old('is_enabled', $card->is_enabled))>
                    <label class="form-check-label fw-semibold" for="is_enabled">Show this card on the public page</label>
                </div>
            </div>
        </div>
    </section>

    <div class="admin-form-actions">
        <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save card</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.ziproh-way.cards.index') }}">Cancel</a>
    </div>
</form>
@endsection
