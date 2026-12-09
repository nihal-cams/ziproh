<input type="hidden" name="is_enabled" value="0">
<div class="form-check form-switch">
    <input class="form-check-input" type="checkbox" id="is_enabled" name="is_enabled" value="1" @checked(old('is_enabled', $record->is_enabled))>
    <label class="form-check-label" for="is_enabled">Show on the public page</label>
</div>
