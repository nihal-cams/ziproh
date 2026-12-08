@php
    $errorKey = str_replace(['][', '[', ']'], ['.', '.', ''], $name);
    $label = $label ?? ucfirst(str_replace('_', ' ', $name));
    $required = $required ?? true;
    $type = $type ?? 'text';
@endphp
<div class="{{ $column ?? 'col-12' }}">
    <label class="form-label" for="{{ $errorKey }}">{{ $label }} @if($required)<span class="required-indicator" aria-hidden="true">*</span>@endif</label>
    @if($type === 'textarea')
        <textarea class="form-control {{ $errors->has($errorKey) ? 'is-invalid' : '' }}" id="{{ $errorKey }}" name="{{ $name }}" rows="{{ $rows ?? 3 }}" maxlength="{{ $max ?? 5000 }}" @required($required)>{{ old($errorKey, $value) }}</textarea>
    @else
        <input class="form-control {{ $errors->has($errorKey) ? 'is-invalid' : '' }}" id="{{ $errorKey }}" name="{{ $name }}" type="{{ $type === 'url' ? 'text' : $type }}" value="{{ old($errorKey, $value) }}" maxlength="{{ $max ?? ($type === 'url' ? 2048 : 255) }}" @if($type === 'number') min="1" max="999" @endif @required($required)>
    @endif
    @if($errors->has($errorKey))<div class="invalid-feedback">{{ $errors->first($errorKey) }}</div>@endif
    @if($type === 'url')<div class="form-text">Use a local path beginning with / or a valid HTTP/HTTPS URL.</div>@endif
</div>
