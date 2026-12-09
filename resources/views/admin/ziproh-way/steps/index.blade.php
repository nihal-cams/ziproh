@extends('layouts.admin')
@section('title', 'ZIPROH Way Journey')

@section('content')
<section class="listing-page listing-page--ziproh-way">
    <div class="listing-heading">
        <div>
            <div class="listing-eyebrow">The ZIPROH Way</div>
            <h1>Client journey</h1>
            <p>Manage the steps visitors see on the public page. Lower display orders appear first.</p>
        </div>
        <div class="listing-heading-actions">
            <a class="btn btn-light" href="{{ route('admin.ziproh-way.edit') }}"><i class="fa-solid fa-pen-to-square"></i> Page content</a>
            <a class="btn btn-primary" href="{{ route('admin.ziproh-way.steps.create') }}"><i class="fa-solid fa-plus"></i> Add journey step</a>
        </div>
    </div>

    <div class="listing-card">
        <div class="listing-card-heading">
            <div><h2>Journey steps</h2><p>Search, sort, and manage page content.</p></div>
            <span class="listing-card-icon"><i class="fa-solid fa-list-ol"></i></span>
        </div>
        <div class="table-responsive listing-table-wrap">
            <table id="journeyStepsTable" class="table listing-table align-middle mb-0 w-100">
                <thead><tr><th>Order</th><th>Phase</th><th>Step title</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="journeyStepDeleteModal" tabindex="-1" aria-labelledby="journeyStepDeleteTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0"><h2 class="modal-title fs-5" id="journeyStepDeleteTitle">Delete journey step?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body"><p class="mb-0">This will permanently remove the selected journey step. This action cannot be undone.</p></div>
                <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-danger" id="confirmJourneyStepDelete"><i class="fa-regular fa-trash-can"></i> Delete step</button></div>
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
        $('#journeyStepsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.ziproh-way.steps.index') }}",
            order: [[0, 'asc']],
            pageLength: 10,
            lengthMenu: [[10, 25, 50], [10, 25, 50]],
            language: { search: '', searchPlaceholder: 'Search journey steps…', emptyTable: 'No journey steps have been added yet.' },
            columns: [
                { data: 'display_order', name: 'display_order', width: '80px' },
                { data: 'phase_label', name: 'phase_label' },
                { data: 'title', name: 'title' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ]
        });

        $('#journeyStepsTable').on('click', '.js-toggle-record', function () {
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
                button.setAttribute('aria-label', `${enabled ? 'Disable' : 'Enable'} journey step`);
                button.disabled = false;

                toastr.success(response.message || 'Journey step status updated.');
            }).fail(function (xhr) {
                button.disabled = false;
                button.textContent = originalText;
                const message = xhr.responseJSON?.message || 'Unable to update this journey step. Please try again.';
                toastr.error(message);
            });
        });

        const deleteModal = new bootstrap.Modal(document.getElementById('journeyStepDeleteModal'));
        let deleteUrl = null;
        const confirmDelete = document.getElementById('confirmJourneyStepDelete');

        $('#journeyStepsTable').on('click', '.js-delete-record', function () {
            deleteUrl = this.dataset.deleteUrl;
            confirmDelete.disabled = false;
            confirmDelete.innerHTML = '<i class="fa-regular fa-trash-can"></i> Delete step';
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
                $('#journeyStepsTable').DataTable().ajax.reload(null, false);
                toastr.success(response.message || 'Journey step deleted.');
                deleteUrl = null;
            }).fail(function (xhr) {
                const message = xhr.responseJSON?.message || 'Unable to delete this journey step. Please try again.';
                toastr.error(message);
            }).always(function () {
                confirmDelete.disabled = false;
                confirmDelete.innerHTML = '<i class="fa-regular fa-trash-can"></i> Delete step';
            });
        });

        document.getElementById('journeyStepDeleteModal').addEventListener('hidden.bs.modal', function () {
            deleteUrl = null;
        });
    });
</script>
@endpush
