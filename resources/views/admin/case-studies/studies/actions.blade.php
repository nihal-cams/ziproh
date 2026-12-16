<div class="d-flex flex-wrap gap-1 justify-content-end">
    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.case-studies.studies.edit', $record) }}">Edit</a>
    <button class="btn btn-sm btn-outline-secondary js-toggle-record" type="button" data-toggle-url="{{ route('admin.case-studies.studies.toggle', $record) }}">{{ $record->is_enabled ? 'Disable' : 'Enable' }}</button>
    <button class="btn btn-sm btn-outline-danger js-delete-record" type="button" data-delete-url="{{ route('admin.case-studies.studies.destroy', $record) }}">Delete</button>
</div>
