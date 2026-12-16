@extends('layouts.admin')
@section('title', 'Case studies')

@section('content')
<section class="listing-page">
    <div class="listing-heading">
        <div><div class="listing-eyebrow">Case Studies</div><h1>Case studies</h1><p>Manage content, display order, and visibility.</p></div>
        <div class="listing-heading-actions">
            <a class="btn btn-light" href="{{ route('admin.case-studies.edit') }}"><i class="fa-solid fa-pen-to-square"></i> Page content</a>
            <a class="btn btn-primary" href="{{ route('admin.case-studies.studies.create') }}"><i class="fa-solid fa-plus"></i> Add</a>
        </div>
    </div>
    <div class="listing-card">
        <div class="listing-card-heading"><div><h2>Case studies</h2><p>Search, sort, and manage page content.</p></div><span class="listing-card-icon"><i class="fa-solid fa-list-ol"></i></span></div>
        <div class="table-responsive listing-table-wrap">
            <table id="caseStudiesTable" class="table listing-table align-middle mb-0 w-100" data-index-url="{{ route('admin.case-studies.studies.index') }}">
                <thead><tr><th>Order</th><th>Image</th><th>Title / slug</th><th>Category</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody></tbody>
            </table>
        </div>
    </div>
    <div class="modal fade" id="contentRecordDeleteModal" tabindex="-1" aria-labelledby="contentRecordDeleteTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0"><h2 class="modal-title fs-5" id="contentRecordDeleteTitle">Delete record?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body"><p class="mb-0">This removes the case study and its Home preview. This action cannot be undone.</p></div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-danger" id="confirmContentRecordDelete"><i class="fa-regular fa-trash-can"></i> Delete item</button></div>
        </div></div>
    </div>
</section>
@endsection

@push('styles')
<link href="{{ asset('assets/css/admin/cms-listings.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('assets/js/admin/cms-listings.js') }}"></script>
<script>
    $(function () {
        window.createCmsListing(document.getElementById('caseStudiesTable'), {
            columns: [
                { data: 'display_order' },
                { data: 'image_path', orderable: false, searchable: false },
                { data: 'title' },
                { data: 'category_label' },
                { data: 'status', orderable: false, searchable: false },
                { data: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ]
        });
    });
</script>
@endpush
