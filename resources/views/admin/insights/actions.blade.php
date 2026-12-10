<div class="d-flex flex-wrap gap-1 justify-content-end">
    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.insights.'.$resource.'.edit', $record) }}">Edit</a>
    <button class="btn btn-sm btn-outline-secondary js-toggle-record" type="button" data-toggle-url="{{ route('admin.insights.'.$resource.'.toggle', $record) }}">{{ $enabled ? 'Disable' : 'Enable' }}</button>
    <button class="btn btn-sm btn-outline-danger js-delete-record" type="button" data-delete-url="{{ route('admin.insights.'.$resource.'.destroy', $record) }}">Delete</button>
</div>
