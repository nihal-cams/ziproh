<div class="border rounded p-3 mb-3" data-source>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label" data-source-label>Link label <span class="required-indicator" aria-hidden="true">*</span></label><input class="form-control" maxlength="255" data-source-input="label" value="{{ $source['label'] ?? '' }}" required></div>
        <div class="col-md-6"><label class="form-label" data-source-url-label>Link destination <span class="required-indicator" aria-hidden="true">*</span></label><input class="form-control" maxlength="2048" data-source-input="url" value="{{ $source['url'] ?? '' }}" required><div class="form-text">Use a local path beginning with / or a valid HTTP/HTTPS URL.</div></div>
        <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" value="1" data-source-input="open_in_new_tab" @checked($source['open_in_new_tab'] ?? false)><label class="form-check-label" data-source-tab-label>Open in new tab</label></div></div>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-3"><button class="btn btn-sm btn-outline-secondary" type="button" data-move-up>Move up</button><button class="btn btn-sm btn-outline-secondary" type="button" data-move-down>Move down</button><button class="btn btn-sm btn-outline-danger" type="button" data-remove>Remove source</button></div>
</div>
