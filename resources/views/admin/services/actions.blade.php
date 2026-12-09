<a class="btn btn-sm btn-outline-primary" href="{{ $editUrl }}">Edit</a>
<button class="btn btn-sm btn-outline-secondary js-toggle-record" type="button" data-toggle-url="{{ $toggleUrl }}">{{ $record->is_enabled ? 'Disable' : 'Enable' }}</button>
<button class="btn btn-sm btn-outline-danger js-delete-record" type="button" data-delete-url="{{ $deleteUrl }}">Delete</button>
