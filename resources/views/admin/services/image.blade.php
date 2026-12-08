<div class="col-md-6">
    <label class="form-label" for="{{ $name }}">{{ $label }} @if($required ?? false)<span class="required-indicator" aria-hidden="true">*</span>@endif</label>
    <div class="image-field-control" data-image-preview-control>
        <input class="form-control {{ $errors->has($name) ? 'is-invalid' : '' }}" type="file" id="{{ $name }}" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" data-image-preview-input data-preview-alt="Selected image preview" @required($required ?? false)>
        <div class="image-field-preview" data-image-preview>@if($path)<img src="{{ asset($path) }}" alt="Current image preview">@endif</div>
    </div>
    @if($errors->has($name))<div class="invalid-feedback d-block">{{ $errors->first($name) }}</div>@endif
    <div class="form-text mt-2">@if($ratio ?? false)Portrait ratio {{ $width }}:{{ $height }};@else{{ $width }} × {{ $height }} px;@endif JPG, PNG, or WebP; maximum {{ $size }} KB.</div>
    <div class="form-text mt-2">Current: {{ $path ?: 'No image uploaded' }}</div>
</div>
