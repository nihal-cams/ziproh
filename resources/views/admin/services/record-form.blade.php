@extends('layouts.admin')
@section('title', $title)
@section('admin-layout-mode', 'admin-layout-responsive')
@section('content')
<div class="admin-page-heading"><a class="btn btn-sm btn-light mb-3" href="{{ $back }}"><i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to listing</a><div class="admin-page-eyebrow">{{ $title }}</div><h1>{{ $record->exists ? 'Edit' : 'Add' }} {{ $course ? 'programme' : ($ordered ? 'item' : 'offer card') }}</h1></div>
<form class="card card-body admin-form gap-3" method="POST" enctype="multipart/form-data" action="{{ $action }}">
    @csrf @if($record->exists) @method('PUT') @endif
    <div class="row g-3">
        @foreach($fields as $name)
            @include('admin.services.field', ['name' => $name, 'value' => $record->$name, 'label' => ucfirst(str_replace('_', ' ', $name)), 'required' => true, 'column' => in_array($name, ['text', 'description']) ? 'col-12' : 'col-md-6', 'type' => str_ends_with($name, '_url') ? 'url' : (in_array($name, ['text', 'description']) || (!$ordered && $name === 'title') ? 'textarea' : 'text'), 'max' => $name === 'text' ? 2000 : ($name === 'description' ? 5000 : (str_ends_with($name, '_url') ? 2048 : 255))])
        @endforeach
        @if(!$ordered)<div class="form-text">Use a new line in the title to preserve the intended line break in the offer diagram.</div>@endif
        @if($course)
            @include('admin.services.image', ['name' => 'thumbnail', 'label' => 'Programme thumbnail', 'width' => 910, 'height' => 682, 'size' => 200, 'path' => $record->thumbnail_path, 'required' => !$record->exists])
            <div class="col-md-6"><label class="form-label" for="pdf">Programme PDF @if(!$record->exists)<span class="required-indicator" aria-hidden="true">*</span>@endif</label><input class="form-control @error('pdf') is-invalid @enderror" id="pdf" name="pdf" type="file" accept="application/pdf,.pdf" @required(!$record->exists)><div class="form-text">PDF only; maximum 5 MB. Leave blank to retain the current document.</div>@error('pdf')<div class="invalid-feedback">{{ $message }}</div>@enderror @if($record->pdf_path)<a href="{{ asset($record->pdf_path) }}" target="_blank" rel="noopener">View current PDF</a>@endif</div>
        @endif
        @if($ordered)@include('admin.services.field', ['name' => 'display_order', 'label' => 'Display order', 'value' => $record->display_order, 'type' => 'number', 'required' => true, 'column' => 'col-md-6'])@endif
    </div>
    @if($ordered)<input type="hidden" name="is_enabled" value="0"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="is_enabled" name="is_enabled" value="1" @checked(old('is_enabled', $record->is_enabled))><label class="form-check-label" for="is_enabled">Show on the public page</label></div>@endif
    <div class="admin-form-actions"><button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1" aria-hidden="true"></i> Save</button><a class="btn btn-outline-secondary" href="{{ $back }}">Cancel</a></div>
</form>
@endsection
