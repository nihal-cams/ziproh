@extends('layouts.admin')
@section('title', 'ZIPROH Way Feel Cards')

@section('content')
<section class="listing-page">
    <div class="listing-heading">
        <div>
            <div class="listing-eyebrow">The ZIPROH Way</div>
            <h1>What it feels like</h1>
            <p>Manage the supporting cards shown in this section of the public page.</p>
        </div>
        <div class="listing-heading-actions">
            <a class="btn btn-light" href="{{ route('admin.ziproh-way.edit') }}"><i class="fa-solid fa-pen-to-square"></i> Page content</a>
            <a class="btn btn-primary" href="{{ route('admin.ziproh-way.cards.create') }}"><i class="fa-solid fa-plus"></i> Add feel card</a>
        </div>
    </div>

    <div class="listing-card">
        <div class="listing-card-heading">
            <div><h2>Feel cards</h2><p>Update card text, image, visibility, and display order.</p></div>
            <span class="listing-card-icon"><i class="fa-regular fa-images"></i></span>
        </div>
        <div class="table-responsive listing-table-wrap">
            <table id="feelCardsTable" class="table listing-table align-middle mb-0 w-100">
                <thead><tr><th>Order</th><th>Icon</th><th>Card text</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="feelCardDeleteModal" tabindex="-1" aria-labelledby="feelCardDeleteTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 pb-0"><h2 class="modal-title fs-5" id="feelCardDeleteTitle">Delete feel card?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body"><p class="mb-0">This will permanently remove the selected feel card and its uploaded image. This action cannot be undone.</p></div>
                <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-danger" id="confirmFeelCardDelete"><i class="fa-regular fa-trash-can"></i> Delete card</button></div>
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
    .listing-table tbody td{padding:13px;border-color:#eef0f3;color:#343a40}
    .listing-table tbody tr:hover{background:#fffaf5}
    .listing-table .dataTables_empty{padding:36px 12px!important;color:var(--listing-muted)}
    .listing-page .dataTables_wrapper{padding-top:16px}
    .listing-page .dataTables_wrapper .row:first-child{align-items:center;margin-bottom:14px}
    .listing-page .dataTables_wrapper .dataTables_length,.listing-page .dataTables_wrapper .dataTables_filter{color:var(--listing-muted);font-size:.88rem}
    .listing-page .dataTables_wrapper select,.listing-page .dataTables_wrapper input{border:1px solid #dce1e8;border-radius:8px;padding:7px 10px;background:#fff;outline:none}
    .listing-page .dataTables_wrapper select:focus,.listing-page .dataTables_wrapper input:focus{border-color:#2e6fff;box-shadow:0 0 0 3px #2e6fff26}
    .listing-page .dataTables_wrapper .dataTables_info{color:var(--listing-muted);font-size:.84rem}
    .listing-page .dataTables_wrapper .pagination .page-link{border-radius:7px;margin-left:4px;color:#454c56}
    .listing-page .dataTables_wrapper .pagination .active .page-link{background:var(--listing-accent);border-color:var(--listing-accent);color:#fff}
    .listing-page .listing-table td:nth-child(2){width:78px}
    .listing-page .listing-table td:nth-child(2) img{width:46px;height:46px;object-fit:contain;padding:5px;border:1px solid var(--listing-line);border-radius:9px;background:#fff}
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
        $('#feelCardsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.ziproh-way.cards.index') }}",
            order: [[0, 'asc']],
            pageLength: 10,
            lengthMenu: [[10, 25, 50], [10, 25, 50]],
            language: { search: '', searchPlaceholder: 'Search feel cards…', emptyTable: 'No feel cards have been added yet.' },
            columns: [
                { data: 'display_order', name: 'display_order', width: '80px' },
                { data: 'image_path', name: 'image_path', orderable: false, searchable: false },
                { data: 'description', name: 'description' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ]
        });

        $('#feelCardsTable').on('click', '.js-toggle-record', function () {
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
                button.setAttribute('aria-label', `${enabled ? 'Disable' : 'Enable'} feel card`);
                button.disabled = false;

                toastr.success(response.message || 'Feel card status updated.');
            }).fail(function (xhr) {
                button.disabled = false;
                button.textContent = originalText;
                const message = xhr.responseJSON?.message || 'Unable to update this feel card. Please try again.';
                toastr.error(message);
            });
        });

        const deleteModal = new bootstrap.Modal(document.getElementById('feelCardDeleteModal'));
        let deleteUrl = null;
        const confirmDelete = document.getElementById('confirmFeelCardDelete');

        $('#feelCardsTable').on('click', '.js-delete-record', function () {
            deleteUrl = this.dataset.deleteUrl;
            confirmDelete.disabled = false;
            confirmDelete.innerHTML = '<i class="fa-regular fa-trash-can"></i> Delete card';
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
                $('#feelCardsTable').DataTable().ajax.reload(null, false);
                toastr.success(response.message || 'Feel card deleted.');
                deleteUrl = null;
            }).fail(function (xhr) {
                const message = xhr.responseJSON?.message || 'Unable to delete this feel card. Please try again.';
                toastr.error(message);
            }).always(function () {
                confirmDelete.disabled = false;
                confirmDelete.innerHTML = '<i class="fa-regular fa-trash-can"></i> Delete card';
            });
        });

        document.getElementById('feelCardDeleteModal').addEventListener('hidden.bs.modal', function () {
            deleteUrl = null;
        });
    });
</script>
@endpush
