@extends('layouts.admin')
@section('title', 'Academy programmes')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    @php($record = $course)
    @php($back = route('admin.academy.courses.index'))
    <div class="admin-page-heading">
        <a class="btn btn-sm btn-light mb-3" href="{{ $back }}"><i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to listing</a>
        <div class="admin-page-eyebrow">{{ 'Academy programmes' }}</div>
        <h1>{{ $course->exists ? 'Edit programme' : 'Add programme' }}</h1>
    </div>
    <form class="card card-body admin-form gap-3" method="POST" enctype="multipart/form-data" action="{{ $course->exists ? route('admin.academy.courses.update', $course) : route('admin.academy.courses.store') }}">
        @csrf
        @if($record->exists) @method('PUT') @endif
        <div class="row g-3">
            @include('admin.services.fields', ['fields' => config('cms_forms.academy_course')])
            @include('admin.services.image', ['name' => 'thumbnail', 'label' => 'Programme thumbnail', 'imageKey' => 'academy_thumbnail', 'path' => $course->thumbnail_path, 'required' => !$course->exists])
            <div class="col-md-6">
                <label class="form-label" for="pdf">Programme PDF @if(!$course->exists)<span class="required-indicator" aria-hidden="true">*</span>@endif</label>
                <input class="form-control @error('pdf') is-invalid @enderror" id="pdf" name="pdf" type="file" accept="application/pdf,.pdf" @required(!$course->exists)>
                <div class="form-text">PDF only; maximum 5 MB. Leave blank to retain the current document.</div>
                @error('pdf')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if($course->pdf_path)<a href="{{ asset($course->pdf_path) }}" target="_blank" rel="noopener">View current PDF</a>@endif
            </div>
            @include('admin.services.field', ['name' => 'display_order', 'label' => 'Display order', 'value' => $record->display_order, 'type' => 'number', 'required' => true, 'column' => 'col-md-6', 'max' => 255])
        </div>
        @include('admin.services.visibility')
        @include('admin.services.record-actions')
    </form>
@endsection
