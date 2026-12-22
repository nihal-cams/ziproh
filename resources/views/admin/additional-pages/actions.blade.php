<div class="d-flex flex-wrap gap-1 justify-content-end">
    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.additional-pages.edit', $page) }}">Edit</a>
    <button class="btn btn-sm btn-outline-secondary js-toggle-record" type="button" data-toggle-url="{{ route('admin.additional-pages.toggle', $page) }}">{{ $page->is_published ? 'Disable' : 'Enable' }}</button>
    <button class="btn btn-sm btn-outline-danger js-delete-record" type="button" data-delete-url="{{ route('admin.additional-pages.destroy', $page) }}">Delete</button>
</div>
