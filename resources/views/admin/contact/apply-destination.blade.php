@php
    $destinations = array_map(fn ($role) => '/career-application?role='.$role, array_keys(config('career_roles')));
    $isPredefined = in_array($item->apply_button_url, $destinations, true);
    $choice = old('apply_destination', $isPredefined ? $item->apply_button_url : 'other');
    $custom = old('apply_custom_url', $isPredefined ? '' : $item->apply_button_url);
    $isOther = $choice === 'other';
@endphp
<div class="col-md-6" data-enquiry-destination>
    <label class="form-label" for="apply_destination">Apply Button Destination <span class="required-indicator" aria-hidden="true">*</span></label>
    <select class="form-select @error('apply_destination') is-invalid @enderror" id="apply_destination" name="apply_destination" required data-enquiry-choice aria-controls="apply_custom_destination">
        @foreach($destinations as $destination)
            <option value="{{ $destination }}" @selected($choice === $destination)>{{ $destination }}</option>
        @endforeach
        <option value="other" @selected($isOther)>Other</option>
    </select>
    @error('apply_destination')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="mt-3" id="apply_custom_destination" data-enquiry-custom @if(!$isOther) hidden @endif>
        <label class="form-label" for="apply_custom_url">Custom Apply Destination <span class="required-indicator" aria-hidden="true">*</span></label>
        <input class="form-control @error('apply_custom_url') is-invalid @enderror" type="text" id="apply_custom_url" name="apply_custom_url" value="{{ $custom }}" maxlength="2048" @required($isOther) @disabled(!$isOther) data-enquiry-custom-input>
        @error('apply_custom_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Enter a local path beginning with / or an absolute HTTP/HTTPS URL.</div>
    </div>
</div>
