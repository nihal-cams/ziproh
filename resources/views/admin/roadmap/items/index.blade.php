@extends('layouts.admin')
@section('title', 'Roadmap Items')

@section('content')
<section class="listing-page">
    <div class="listing-heading">
        <div>
            <div class="listing-eyebrow">Our Roadmap</div>
            <h1>Roadmap items</h1>
            <p>Manage the items visitors see on the public page. Items are ordered within each stage.</p>
        </div>
        <div class="listing-heading-actions">
            <a class="btn btn-light" href="{{ route('admin.roadmap.edit') }}"><i class="fa-solid fa-pen-to-square"></i> Page content</a>
            <a class="btn btn-primary" href="{{ route('admin.roadmap.items.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add</a>
        </div>
    </div>

    <div class="listing-card">
        <div class="listing-card-heading">
            <div><h2>Roadmap items</h2><p>Search, sort, and manage page content.</p></div>
            <span class="listing-card-icon"><i class="fa-solid fa-list-ol"></i></span>
        </div>
        <div class="px-4 pt-3">
            <label class="form-label" for="stage_filter">Stage</label>
            <select class="form-select w-auto mw-100" id="stage_filter">
                <option value="">All stages</option>
                @foreach($stages as $stage)
                    <option value="{{ $stage->id }}" @selected((string) request('stage_id') === (string) $stage->id)>{{ $stage->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="table-responsive listing-table-wrap">
            <table id="roadmapItemsTable" class="table listing-table align-middle mb-0 w-100">
                <thead><tr><th>Stage</th><th>Order</th><th>Lead text</th><th>Description</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="roadmapItemDeleteModal" tabindex="-1" aria-labelledby="roadmapItemDeleteTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0"><h2 class="modal-title fs-5" id="roadmapItemDeleteTitle">Delete roadmap item?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body"><p class="mb-0">This will permanently remove the selected roadmap item. This action cannot be undone.</p></div>
                <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-danger" id="confirmRoadmapItemDelete"><i class="fa-regular fa-trash-can"></i> Delete item</button></div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link href="{{ asset('assets/css/admin/cms-listings.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(function () {
        const table = $('#roadmapItemsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.roadmap.items.index') }}",
                data: function (data) { data.stage_id = $('#stage_filter').val(); }
            },
            order: [[0, 'asc'], [1, 'asc']],
            pageLength: 10,
            lengthMenu: [[10, 25, 50], [10, 25, 50]],
            language: { search: '', searchPlaceholder: 'Search roadmap items…', emptyTable: 'No roadmap items have been added yet.' },
            columns: [
                { data: 'stage.title', name: 'stage.title' },
                { data: 'display_order', name: 'display_order', width: '80px' },
                { data: 'lead_text', name: 'lead_text', defaultContent: '' },
                { data: 'description', name: 'description' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ]
        });

        $('#stage_filter').on('change', function () { table.ajax.reload(); });

        $('#roadmapItemsTable').on('click', '.js-toggle-record', function () {
            const button = this;
            const originalText = button.textContent.trim();
            button.disabled = true;
            button.textContent = 'Saving…';

            $.ajax({
                url: button.dataset.toggleUrl,
                method: 'PATCH',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
            }).done(function (response) {
                const row = button.closest('tr');
                const status = row?.querySelector('[data-record-status]');
                const enabled = response.is_enabled === true;

                if (status) {
                    status.textContent = enabled ? 'Enabled' : 'Disabled';
                    status.classList.toggle('text-bg-success', enabled);
                    status.classList.toggle('text-bg-secondary', !enabled);
                }
                button.textContent = enabled ? 'Disable' : 'Enable';
                button.setAttribute('aria-label', `${enabled ? 'Disable' : 'Enable'} roadmap item`);
                button.disabled = false;

                table.ajax.reload(null, false);
                toastr.success(response.message || 'Roadmap item status updated.');
            }).fail(function (xhr) {
                button.disabled = false;
                button.textContent = originalText;
                const message = xhr.responseJSON?.message || 'Unable to update this roadmap item. Please try again.';
                toastr.error(message);
            });
        });

        const deleteModal = new bootstrap.Modal(document.getElementById('roadmapItemDeleteModal'));
        let deleteUrl = null;
        const confirmDelete = document.getElementById('confirmRoadmapItemDelete');

        $('#roadmapItemsTable').on('click', '.js-delete-record', function () {
            deleteUrl = this.dataset.deleteUrl;
            confirmDelete.disabled = false;
            confirmDelete.innerHTML = '<i class="fa-regular fa-trash-can"></i> Delete item';
            deleteModal.show();
        });

        confirmDelete.addEventListener('click', function () {
            if (!deleteUrl) return;

            confirmDelete.disabled = true;
            confirmDelete.textContent = 'Deleting…';
            $.ajax({
                url: deleteUrl,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
            }).done(function (response) {
                deleteModal.hide();
                $('#roadmapItemsTable').DataTable().ajax.reload(null, false);
                toastr.success(response.message || 'Roadmap item deleted.');
                deleteUrl = null;
            }).fail(function (xhr) {
                const message = xhr.responseJSON?.message || 'Unable to delete this roadmap item. Please try again.';
                toastr.error(message);
            }).always(function () {
                confirmDelete.disabled = false;
                confirmDelete.innerHTML = '<i class="fa-regular fa-trash-can"></i> Delete item';
            });
        });

        document.getElementById('roadmapItemDeleteModal').addEventListener('hidden.bs.modal', function () {
            deleteUrl = null;
        });
    });
</script>
@endpush
