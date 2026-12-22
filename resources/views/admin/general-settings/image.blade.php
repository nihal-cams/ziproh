<div class="col-md-6">
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <div class="image-field-control" data-image-preview-control>
        <input class="form-control @error($name) is-invalid @enderror" type="file" id="{{ $name }}" name="{{ $name }}" accept="{{ $name === 'favicon' ? 'image/png' : 'image/png,image/webp' }}" data-image-preview-input data-preview-alt="Selected {{ strtolower($label) }} preview">
        <div class="image-field-preview {{ $name === 'footer_logo' ? 'image-field-preview--icon' : '' }}" data-image-preview>
            @if($path)<img src="{{ asset($path) }}" alt="Current {{ strtolower($label) }} preview">@endif
        </div>
    </div>
    @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    <div class="form-text mt-2">{{ $help }}</div>
</div>
