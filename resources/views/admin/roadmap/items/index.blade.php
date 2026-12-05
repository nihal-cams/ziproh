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
<style>
    .listing-page{--listing-ink:#202123;--listing-muted:#707784;--listing-line:#e8ebf0;--listing-accent:#1f55f0;--listing-tint:#e8eefc;color:var(--listing-ink)}
    .listing-heading{display:flex;justify-content:space-between;align-items:center;gap:24px;margin:4px 0 26px}
    .listing-heading h1{font-size:clamp(1.65rem,2vw,2rem);font-weight:750;letter-spacing:-.04em;margin:7px 0}
    .listing-heading p,.listing-card-heading p{color:var(--listing-muted);margin:0}
    .listing-eyebrow{font-size:.75rem;letter-spacing:.09em;text-transform:uppercase;color:var(--listing-accent);font-weight:750}
    .listing-heading-actions{display:flex;flex-wrap:wrap;gap:10px}
    .listing-heading-actions .btn{padding:10px 15px;border-radius:9px;font-weight:650}
    .listing-heading-actions .btn-light{background:#fff;border:1px solid var(--listing-line);color:#343a40}
    .listing-heading-actions .btn-primary{background:var(--listing-accent);border-color:var(--listing-accent)}
    .listing-card{background:#fff;border:1px solid var(--listing-line);border-radius:14px;box-shadow:0 8px 28px #1f29370a;overflow:hidden}
    .listing-card-heading{display:flex;justify-content:space-between;align-items:center;padding:21px 24px;border-bottom:1px solid var(--listing-line)}
    .listing-card-heading h2{font-size:1.05rem;font-weight:750;margin:0 0 5px}
    .listing-card-heading p{font-size:.88rem}
    .listing-card-icon{width:42px;height:42px;border-radius:12px;background:var(--listing-tint);color:var(--listing-accent);display:grid;place-items:center}
    .listing-table-wrap{padding:0 16px 16px}
    .listing-table{border-collapse:collapse!important}
    .listing-table thead th{background:#f8fafc;color:#727b88;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;border:0;border-bottom:1px solid var(--listing-line);padding:14px 13px;white-space:nowrap}
    .listing-table tbody td{padding:15px 13px;border-color:#eef0f3;color:#343a40}
    .listing-table tbody tr:hover{background:#f3f6ff}
    .listing-table .dataTables_empty{padding:36px 12px!important;color:var(--listing-muted)}
    .listing-page .dataTables_wrapper{padding-top:16px}
    .listing-page .dataTables_wrapper .row:first-child{align-items:center;margin-bottom:14px}
    .listing-page .dataTables_wrapper .dataTables_length,.listing-page .dataTables_wrapper .dataTables_filter{color:var(--listing-muted);font-size:.88rem}
    .listing-page .dataTables_wrapper select,.listing-page .dataTables_wrapper input{border:1px solid #dce1e8;border-radius:8px;padding:7px 10px;background:#fff;outline:none}
    .listing-page .dataTables_wrapper select:focus,.listing-page .dataTables_wrapper input:focus{border-color:#2e6fff;box-shadow:0 0 0 3px #2e6fff26}
    .listing-page .dataTables_wrapper .dataTables_info{color:var(--listing-muted);font-size:.84rem}
    .listing-page .dataTables_wrapper .pagination .page-link{border-radius:7px;margin-left:4px;color:#454c56}
    .listing-page .dataTables_wrapper .pagination .active .page-link{background:var(--listing-accent);border-color:var(--listing-accent);color:#fff}
    .listing-page .listing-table td:last-child{min-width:210px}
    .listing-page .listing-table td:last-child form{display:inline-block!important;margin:2px}
    .listing-page .listing-table td:last-child .btn{border-radius:7px;padding:5px 9px;font-weight:600}
    @media(max-width:767.98px){.listing-heading{align-items:flex-start;flex-direction:column;margin-bottom:20px}.listing-heading-actions{width:100%}.listing-heading-actions .btn{flex:1}.listing-card-heading{padding:17px}.listing-table-wrap{padding:0 10px 12px}.listing-page .dataTables_wrapper .dataTables_filter{text-align:left;margin-top:10px}.listing-page .dataTables_wrapper .dataTables_filter label{display:flex;align-items:center;gap:7px}.listing-page .dataTables_wrapper .dataTables_filter input{min-width:0;max-width:58vw}.listing-page .dataTables_wrapper .dataTables_info{text-align:center;margin:10px 0}.listing-page .listing-table td:last-child{min-width:200px}}
</style>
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
