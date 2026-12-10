<section>
    <h2 class="admin-form-section-title">Display and publishing</h2>
    <div class="row g-3">
        @foreach($flags as $name => $label)
            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="{{ $name }}" id="{{ $name }}" value="1" @checked(old($name, $errors->any() ? false : $record->$name))>
                    <label class="form-check-label" for="{{ $name }}">{{ $label }}</label>
                </div>
                @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        @endforeach
    </div>
</section>
