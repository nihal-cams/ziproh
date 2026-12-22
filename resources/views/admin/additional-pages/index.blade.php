@extends('layouts.admin')
@section('title', 'Additional Pages')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    <section class="listing-page">
        <div class="listing-heading">
            <div><div class="listing-eyebrow">Website content</div><h1>Additional Pages</h1><p>Manage custom pages and their order in the footer. Edit a page to change its display order.</p></div>
            <div class="listing-heading-actions"><a class="btn btn-primary" href="{{ route('admin.additional-pages.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add page</a></div>
        </div>
        <div class="listing-card">
            <div class="listing-card-heading"><div><h2>Pages</h2><p>Search, sort, and manage additional website pages.</p></div><span class="listing-card-icon"><i class="fa-regular fa-file-lines" aria-hidden="true"></i></span></div>
            <div class="table-responsive listing-table-wrap">
                <table id="contentRecordsTable" data-custom-cms-listing data-additional-pages-listing data-index-url="{{ route('admin.additional-pages.index') }}" class="table listing-table align-middle mb-0 w-100">
                    <thead><tr><th>Order</th><th>Page name</th><th>URL</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody></tbody>
                </table>
            </div>
        </div>
        @include('admin.additional-pages.delete-modal')
    </section>
@endsection

@push('styles')
    <link href="{{ asset('assets/css/admin/cms-listings.css') }}" rel="stylesheet">
@endpush
@push('scripts')
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/admin/cms-listings.js') }}?v={{ filemtime(public_path('assets/js/admin/cms-listings.js')) }}"></script>
    <script src="{{ asset('assets/js/admin/additional-pages.js') }}"></script>
@endpush
