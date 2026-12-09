@extends('layouts.admin')
@section('title', $title)

@section('content')
    <section class="listing-page">
        <div class="listing-heading">
            <div>
                <div class="listing-eyebrow">{{ $page->hero_title }}</div>
                <h1>{{ $title }}</h1>
                <p>Manage public content, display order, and visibility.</p>
            </div>
            <div class="listing-heading-actions">
                <a class="btn btn-light" href="{{ $backUrl }}"><i class="fa-solid fa-pen-to-square"></i> Page content</a>
                <a class="btn btn-primary" href="{{ $createUrl }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add</a>
            </div>
        </div>

        <div class="listing-card">
            <div class="listing-card-heading">
                <div><h2>{{ $title }}</h2><p>Search, sort, and manage page content.</p></div>
                <span class="listing-card-icon"><i class="fa-solid fa-list-ol"></i></span>
            </div>
            <div class="table-responsive listing-table-wrap">
                <table id="contentRecordsTable" data-index-url="{{ $indexUrl }}" data-content-column="{{ $contentColumn }}" class="table listing-table align-middle mb-0 w-100">
                    <thead><tr><th>Order</th><th>Content</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div class="modal fade" id="contentRecordDeleteModal" tabindex="-1" aria-labelledby="contentRecordDeleteTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-0 pb-0"><h2 class="modal-title fs-5" id="contentRecordDeleteTitle">Delete record?</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body"><p class="mb-0">This will permanently remove the selected record. This action cannot be undone.</p></div>
                    <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-danger" id="confirmContentRecordDelete"><i class="fa-regular fa-trash-can"></i> Delete item</button></div>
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
    <script src="{{ asset('assets/js/admin/cms-listings.js') }}"></script>
@endpush
