@php
    $predefinedDestination = '/contact?enquiry='.$page->page_key;
    $destinationChoice = old('enquiry_destination', $page->enquiry_button_url === $predefinedDestination ? $predefinedDestination : 'other');
    $customDestination = old('enquiry_custom_url', $page->enquiry_button_url === $predefinedDestination ? '' : $page->enquiry_button_url);
    $isOther = $destinationChoice === 'other';
@endphp
<div class="col-md-6" data-enquiry-destination>
    <label class="form-label" for="enquiry_destination">Enquiry button destination <span class="required-indicator" aria-hidden="true">*</span></label>
    <select class="form-select @error('enquiry_destination') is-invalid @enderror" id="enquiry_destination" name="enquiry_destination" required data-enquiry-choice aria-controls="enquiry_custom_destination">
        <option value="{{ $predefinedDestination }}" @selected($destinationChoice === $predefinedDestination)>{{ $predefinedDestination }}</option>
        <option value="other" @selected($isOther)>Other</option>
    </select>
    @error('enquiry_destination')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="mt-3" id="enquiry_custom_destination" data-enquiry-custom @if(!$isOther) hidden @endif>
        <label class="form-label" for="enquiry_custom_url">Custom enquiry destination <span class="required-indicator" aria-hidden="true">*</span></label>
        <input class="form-control @error('enquiry_custom_url') is-invalid @enderror" type="text" id="enquiry_custom_url" name="enquiry_custom_url" value="{{ $customDestination }}" maxlength="2048" @required($isOther) @disabled(!$isOther) data-enquiry-custom-input>
        @error('enquiry_custom_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Enter a local path beginning with / or an absolute HTTP/HTTPS URL.</div>
    </div>
</div>
