<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
    @csrf
    @method('PUT')
    @foreach($groups as $heading => $fields)
        <section>
            <h2 class="admin-form-section-title">{{ $heading }}</h2>
            <div class="row g-3">
                @include('admin.services.fields', ['record' => $page])
            </div>
        </section>
    @endforeach
    @include('admin.services.seo')
    <section>
        <h2 class="admin-form-section-title">Publishing</h2>
        <input type="hidden" name="is_published" value="0">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" @checked(old('is_published', $page->is_published))>
            <label class="form-check-label" for="is_published">Page is published</label>
        </div>
    </section>
    <div class="admin-form-actions">
        <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1" aria-hidden="true"></i> Save page</button>
        <a class="btn btn-outline-secondary" href="{{ url($page->page_key) }}" target="_blank" rel="noopener">View public page</a>
    </div>
</form>
