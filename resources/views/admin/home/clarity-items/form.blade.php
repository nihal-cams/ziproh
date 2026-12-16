@extends('layouts.admin')
@section('title', 'Clarity statements')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading"><div class="admin-page-eyebrow">Home</div><h1>{{ $record->exists ? 'Edit' : 'Add' }} item — Clarity statements</h1></div>
<form method="POST" action="{{ $record->exists ? route('admin.home.clarity-items.update', $record) : route('admin.home.clarity-items.store') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
    @csrf
    @if($record->exists) @method('PUT') @endif
    <section>
        <h2 class="admin-form-section-title">Content</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="description">Description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" maxlength="5000" required>{{ old('description', $record->description) }}</textarea>
                @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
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
        <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save item</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.home.clarity-items.index') }}">Cancel</a>
    </div>
</form>
@endsection
