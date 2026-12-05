@extends('layouts.admin')

@section('title', $step->exists ? 'Edit Journey Step' : 'Add Journey Step')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading">
    <a class="btn btn-sm btn-light mb-3" href="{{ route('admin.ziproh-way.steps.index') }}"><i class="fa-solid fa-arrow-left me-1"></i> Journey steps</a>
    <div class="admin-page-eyebrow">The ZIPROH Way / Journey steps</div>
    <h1>{{ $step->exists ? 'Edit journey step' : 'Add journey step' }}</h1>
    <p>Set the wording, order, and public visibility for this step.</p>
</div>

<form class="card card-body admin-form gap-3" method="POST" action="{{ $step->exists ? route('admin.ziproh-way.steps.update', $step) : route('admin.ziproh-way.steps.store') }}">
    @csrf
    @if($step->exists) @method('PUT') @endif

    <section>
        <h2 class="admin-form-section-title">Step content</h2>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label" for="phase_label">Phase label <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('phase_label') is-invalid @enderror" id="phase_label" name="phase_label" value="{{ old('phase_label', $step->phase_label) }}" maxlength="50" required>
                @error('phase_label')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label" for="title">Step title <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $step->title) }}" maxlength="255" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="description">Description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" maxlength="2000" required>{{ old('description', $step->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="display_order">Display order <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('display_order') is-invalid @enderror" type="number" min="1" max="999" id="display_order" name="display_order" value="{{ old('display_order', $step->display_order) }}" required>
                @error('display_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Lower numbers appear first.</div>
            </div>
        </div>
    </section>

    <section>
        <h2 class="admin-form-section-title">Visibility</h2>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" name="is_enabled" id="is_enabled" value="1" @checked(old('is_enabled', $step->is_enabled))>
            <label class="form-check-label fw-semibold" for="is_enabled">Show this step on the public page</label>
        </div>
    </section>

    <div class="admin-form-actions">
        <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save step</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.ziproh-way.steps.index') }}">Cancel</a>
    </div>
</form>
@endsection
