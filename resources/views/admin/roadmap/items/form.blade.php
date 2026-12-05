@extends('layouts.admin')

@section('title', $item->exists ? 'Edit Roadmap Item' : 'Add Roadmap Item')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading">
    <a class="btn btn-sm btn-light mb-3" href="{{ route('admin.roadmap.items.index') }}"><i class="fa-solid fa-arrow-left me-1"></i> Roadmap items</a>
    <div class="admin-page-eyebrow">Our Roadmap / Roadmap items</div>
    <h1>{{ $item->exists ? 'Edit roadmap item' : 'Add roadmap item' }}</h1>
    <p>Set the stage, wording, order, and public visibility for this item.</p>
</div>

<form class="card card-body admin-form gap-3" method="POST" action="{{ $item->exists ? route('admin.roadmap.items.update', $item) : route('admin.roadmap.items.store') }}">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <section>
        <h2 class="admin-form-section-title">Item content</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="roadmap_stage_id">Stage <span class="required-indicator" aria-hidden="true">*</span></label>
                <select class="form-select @error('roadmap_stage_id') is-invalid @enderror" id="roadmap_stage_id" name="roadmap_stage_id" required>
                    @foreach($stages as $stage)
                        <option value="{{ $stage->id }}" @selected((int) old('roadmap_stage_id', $item->roadmap_stage_id) === $stage->id)>{{ $stage->title }}</option>
                    @endforeach
                </select>
                @error('roadmap_stage_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label" for="lead_text">Bold lead text</label>
                <input class="form-control @error('lead_text') is-invalid @enderror" id="lead_text" name="lead_text" value="{{ old('lead_text', $item->lead_text) }}" maxlength="255">
                @error('lead_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label" for="description">Description <span class="required-indicator" aria-hidden="true">*</span></label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" maxlength="2000" required>{{ old('description', $item->description) }}</textarea>
                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="display_order">Display order <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('display_order') is-invalid @enderror" type="number" min="1" max="999" id="display_order" name="display_order" value="{{ old('display_order', $item->display_order) }}" required>
                @error('display_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Position within the selected stage. Later items move down.</div>
            </div>
        </div>
    </section>

    <section>
        <h2 class="admin-form-section-title">Visibility</h2>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" name="is_enabled" id="is_enabled" value="1" @checked(old('is_enabled', $item->is_enabled))>
            <label class="form-check-label fw-semibold" for="is_enabled">Show this item on the public page</label>
        </div>
    </section>

    <div class="admin-form-actions">
        <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save item</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.roadmap.items.index') }}">Cancel</a>
    </div>
</form>
@endsection
