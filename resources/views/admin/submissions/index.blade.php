@extends('layouts.admin')
@section('title', $definition['title'].' submissions')
@section('content')
<section class="listing-page submission-listing-page">
    <div class="listing-heading">
        <div>
            <div class="listing-eyebrow">{{ $definition['title'] }}</div>
            <h1>Submissions</h1>
        </div>
        <div class="listing-heading-actions">
            <a class="btn btn-light" href="{{ route('admin.contact-pages.edit',$type) }}">
                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                Page content
            </a>
        </div>
    </div>
    <div class="listing-card">
        <div class="submission-filters">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label" for="from">From date</label>
                    <input class="form-control" type="date" id="from">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="to">To date</label>
                    <input class="form-control" type="date" id="to">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="delivery">Email delivery</label>
                    <select class="form-select" id="delivery">
                        <option value="">All statuses</option>
                        <option value="sent">Sent</option>
                        <option value="failed">Failed</option>
                        <option value="processing">Processing</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-secondary w-100 py-2" type="button" id="resetSubmissionFilters">
                        <i class="fa-solid fa-rotate-left me-1" aria-hidden="true"></i> Reset Filters
                    </button>
                </div>
            </div>
        </div>
        <div class="listing-table-wrap"><table id="submissions" class="table listing-table w-100"><thead><tr>
            <th>Date</th><th>Reference</th><th>Name</th><th>Email</th><th>{{ str($subject)->headline() }}</th><th>Email delivery</th><th class="text-end">Actions</th>
        </tr></thead></table></div>
    </div>
</section>
<div class="modal fade" id="contentRecordDeleteModal" tabindex="-1" aria-labelledby="contentRecordDeleteTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title fs-5" id="contentRecordDeleteTitle">Delete submission?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body"><p class="mb-0">This will permanently remove the selected submission. This action cannot be undone.</p></div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmContentRecordDelete"><i class="fa-regular fa-trash-can" aria-hidden="true"></i> Delete submission</button>
            </div>
        </div>
    </div>
</div>
@endsection
@push('styles')<link rel="stylesheet" href="{{ asset('assets/css/admin/cms-listings.css') }}">@endpush
@push('scripts')
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/js/admin/cms-listings.js') }}"></script>
<script>
$(function () {
    const table = window.createCmsListing(document.getElementById('submissions'), {
        processing: true, serverSide: true, order: [[0,'desc']],
        autoWidth: false,
        dom: '<"submission-controls"lf>r<"submission-table-scroll"t><"submission-controls"ip>',
        initComplete: function () {
            $(this).closest('.submission-table-scroll').attr({tabindex: 0, role: 'region', 'aria-label': @js($definition['title'].' submissions table')});
        },
        ajax: { url: @js(route('admin.submissions.index',$type)), data: d => {
            for (const key of ['from','to','delivery']) d[key] = document.getElementById(key).value;
        }},
        columns: [{data:'created_at'}, {data:'reference'}, {data:@js($name)}, {data:'email'}, {data:@js($subject)}, {data:'notification_status'}, {data:'actions',searchable:false,orderable:false,className:'text-end'}]
    });
    $('#from,#to,#delivery').on('change', () => table.ajax.reload());
    $('#resetSubmissionFilters').on('click', function () {
        $('#from,#to,#delivery').val('');
        table.ajax.reload();
    });
});
</script>
@endpush
