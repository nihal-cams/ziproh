@extends('layouts.admin')
@section('title', 'Insight Categories')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    <section class="listing-page listing-page--insights">
        <div class="listing-heading"><div><div class="listing-eyebrow">Insights</div><h1>Categories</h1><p>Manage topic filters. Reassign articles before deleting a category.</p></div>
            <div class="listing-heading-actions"><a class="btn btn-light" href="{{ route('admin.insights.edit') }}"><i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Page content</a><a class="btn btn-primary" href="{{ route('admin.insights.categories.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add category</a></div>
        </div>
        <div class="listing-card">
            <div class="listing-card-heading"><div><h2>Categories</h2><p>Search, sort, and manage Insights content.</p></div><span class="listing-card-icon"><i class="fa-solid fa-list" aria-hidden="true"></i></span></div>
            
            <div class="table-responsive listing-table-wrap"><table id="contentRecordsTable" data-insights-listing="categories" data-index-url="{{ route('admin.insights.categories.index') }}" class="table listing-table align-middle mb-0 w-100"><thead><tr><th>Order</th><th>Name</th><th>Articles</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody></tbody></table></div>
        </div>
        @include('admin.insights.delete-modal', ['recordType' => 'category', 'deleteMessage' => 'This permanently removes the category. Categories with articles cannot be deleted.'])
    </section>
@endsection

@push('styles')
    <link href="{{ asset('assets/css/admin/cms-listings.css') }}" rel="stylesheet">
@endpush
@push('scripts')
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/js/admin/cms-listings.js') }}"></script>
    <script src="{{ asset('assets/js/admin/insights-listings.js') }}"></script>
@endpush
