@extends('layouts.admin')
@section('title', 'Case study previews')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading"><div class="admin-page-eyebrow">Home</div><h1>{{ $record->exists ? 'Edit' : 'Add' }} case study — Case study previews</h1></div>
<form method="POST" action="{{ $record->exists ? route('admin.home.case-studies.update', $record) : route('admin.home.case-studies.store') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
    @csrf
    @if($record->exists) @method('PUT') @endif
    <section>
        <h2 class="admin-form-section-title">Content</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="number_label">Number label <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('number_label') is-invalid @enderror" id="number_label" name="number_label" value="{{ old('number_label', $record->number_label) }}" maxlength="255" required>
                @error('number_label')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="case_study_id">Case study <span class="required-indicator" aria-hidden="true">*</span></label>
                <select id="case_study_id" name="case_study_id" class="form-select @error('case_study_id') is-invalid @enderror" required>
                    <option value="">Select a case study</option>
                    @foreach($studies as $study)
                        <option value="{{ $study->id }}" @selected((string) old('case_study_id', $record->case_study_id) === (string) $study->id)>{{ $study->title }}{{ $study->is_enabled ? '' : ' (disabled)' }}</option>
                    @endforeach
                </select>
                @error('case_study_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="button_text">Button text <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('button_text') is-invalid @enderror" id="button_text" name="button_text" value="{{ old('button_text', $record->button_text) }}" maxlength="255" required>
                @error('button_text')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="style_variant">Style variant <span class="required-indicator" aria-hidden="true">*</span></label>
                <select class="form-select @error('style_variant') is-invalid @enderror" id="style_variant" name="style_variant" required>
                    <option value="default" @selected(old('style_variant', $record->style_variant) === 'default')>default</option>
                    <option value="blue" @selected(old('style_variant', $record->style_variant) === 'blue')>blue</option>
                </select>
                @error('style_variant')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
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
        <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save case study</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.home.case-studies.index') }}">Cancel</a>
    </div>
</form>
@endsection
