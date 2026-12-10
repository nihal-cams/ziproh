<div class="border rounded p-3 mb-3" data-body-section>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h3 class="h6 mb-0" data-section-title>Section</h3>
        <div class="d-flex flex-wrap gap-2"><button class="btn btn-sm btn-outline-secondary" type="button" data-move-up>Move up</button><button class="btn btn-sm btn-outline-secondary" type="button" data-move-down>Move down</button><button class="btn btn-sm btn-outline-danger" type="button" data-remove>Remove section</button></div>
    </div>
    <div class="mb-3"><label class="form-label" data-section-label>Section heading (optional)</label><input class="form-control" maxlength="255" data-section-heading value="{{ $section['heading'] ?? '' }}"></div>
    <div class="row g-3" data-paragraphs>
        @foreach(is_array($section['paragraphs'] ?? null) ? $section['paragraphs'] : [''] as $paragraph)
            @include('admin.insights.articles.paragraph', ['paragraph' => is_string($paragraph) ? $paragraph : ''])
        @endforeach
    </div>
    <button class="btn btn-sm btn-outline-primary mt-3" type="button" data-add-paragraph>Add paragraph</button>
</div>
