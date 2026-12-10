<div class="form-check form-switch">
    <input class="form-check-input @error($name) is-invalid @enderror" type="checkbox" role="switch" id="{{ $name }}" name="{{ $name }}" value="1" data-status-switch @checked(old($name, $errors->any() ? false : $record->$name))>
    <label class="form-check-label fw-semibold" for="{{ $name }}">{{ $label }}</label>
    <span class="small text-muted ms-2" data-switch-state>{{ old($name, $errors->any() ? false : $record->$name) ? 'Enabled' : 'Disabled' }}</span>
    @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
