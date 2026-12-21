<a class="btn btn-sm btn-outline-primary" href="{{ route('admin.submissions.show', [$type, $record]) }}" aria-label="View submission {{ $record->reference }}">
    View
</a>
<button class="btn btn-sm btn-outline-danger js-delete-record" type="button" data-delete-url="{{ route('admin.submissions.destroy', [$type, $record]) }}" aria-label="Delete submission {{ $record->reference }}">
    Delete
</button>
