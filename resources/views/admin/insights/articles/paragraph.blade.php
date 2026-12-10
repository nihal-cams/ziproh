<div class="col-12" data-paragraph>
    <label class="form-label" data-paragraph-label>Paragraph <span class="required-indicator" aria-hidden="true">*</span></label>
    <textarea class="form-control" rows="4" maxlength="10000" data-paragraph-input required>{{ $paragraph ?? '' }}</textarea>
    <div class="d-flex flex-wrap gap-2 mt-2"><button class="btn btn-sm btn-outline-secondary" type="button" data-move-up>Move up</button><button class="btn btn-sm btn-outline-secondary" type="button" data-move-down>Move down</button><button class="btn btn-sm btn-outline-danger" type="button" data-remove>Remove paragraph</button></div>
</div>
