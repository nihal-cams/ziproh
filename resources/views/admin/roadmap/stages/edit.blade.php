@extends('layouts.admin')
@section('title', 'Edit Roadmap Stage')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading">
    <a class="btn btn-sm btn-light mb-3" href="{{ route('admin.roadmap.stages.index') }}"><i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to stages</a>
    <div class="admin-page-eyebrow">Our Roadmap</div><h1>Edit stage</h1>
</div>
<form class="card card-body admin-form gap-3" method="POST" action="{{ route('admin.roadmap.stages.update', $stage) }}">
    @csrf
    @method('PUT')
    <section>
        <h2 class="admin-form-section-title">Stage content</h2>
        <div class="row g-3">
            <div class="col-lg-6">
                <label class="form-label" for="title">Heading <span class="required-indicator" aria-hidden="true">*</span></label>
                <input class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $stage->title) }}" maxlength="255" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-lg-6">
                <label class="form-label" for="timeframe">Timeframe</label>
                <input class="form-control @error('timeframe') is-invalid @enderror" id="timeframe" name="timeframe" value="{{ old('timeframe', $stage->timeframe) }}" maxlength="255">
                @error('timeframe')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>
    <div class="admin-form-actions">
        <button class="btn btn-primary" type="submit">Save stage</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.roadmap.stages.index') }}">Cancel</a>
    </div>
</form>
@endsection
