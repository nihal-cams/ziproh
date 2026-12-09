@php($image = config('cms_uploads.'.$imageKey))
<div class="col-md-6">
    <label class="form-label" for="{{ $name }}">
        {{ $label }} @if($required)<span class="required-indicator" aria-hidden="true">*</span>@endif
    </label>
    <div class="image-field-control" data-image-preview-control>
        <input class="form-control {{ $errors->has($name) ? 'is-invalid' : '' }}" type="file" id="{{ $name }}" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview" @required($required)>
        <div class="image-field-preview" data-image-preview>
            @if($path)<img src="{{ asset($path) }}" alt="Current image preview">@endif
        </div>
    </div>
    @if($errors->has($name))<div class="invalid-feedback d-block">{{ $errors->first($name) }}</div>@endif
    <div class="form-text mt-2">@if($image['mode'] === 'ratio')Portrait ratio {{ $image['width'] }}:{{ $image['height'] }};@else{{ $image['width'] }} × {{ $image['height'] }} px;@endif JPG, PNG, or WebP; maximum {{ $image['max_kb'] }} KB.</div>
    <div class="form-text mt-2">Current: {{ $path ?: 'No image uploaded' }}</div>
</div>
