@extends('layouts.admin')
@section('title', 'Insight Articles')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    <section class="listing-page listing-page--insights">
        <div class="listing-heading"><div><div class="listing-eyebrow">Insights</div><h1>Articles</h1><p>Manage article visibility, images, and display order.</p></div>
            <div class="listing-heading-actions"><a class="btn btn-light" href="{{ route('admin.insights.edit') }}"><i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Page content</a><a class="btn btn-primary" href="{{ route('admin.insights.articles.create') }}"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add article</a></div>
        </div>
        <div class="listing-card">
            <div class="listing-card-heading"><div><h2>Articles</h2><p>Search, sort, and manage Insights content.</p></div><span class="listing-card-icon"><i class="fa-solid fa-list" aria-hidden="true"></i></span></div>
            <div class="row g-3 px-3 pt-3" data-listing-filters>
            <div class="col-md-6"><label class="form-label" for="category_id">Category</label><select class="form-select" id="category_id" name="category_id"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label" for="enabled">Status</label><select class="form-select" id="enabled" name="enabled"><option value="">All statuses</option><option value="1">Enabled</option><option value="0">Disabled</option></select></div>
        </div>
            <div class="table-responsive listing-table-wrap"><table id="contentRecordsTable" data-insights-listing="articles" data-index-url="{{ route('admin.insights.articles.index') }}" class="table listing-table align-middle mb-0 w-100"><thead><tr><th>Order</th><th>Image</th><th>Title</th><th>Category</th><th>Status</th><th>Display date</th><th class="text-end">Actions</th></tr></thead><tbody></tbody></table></div>
        </div>
        @include('admin.insights.delete-modal', ['recordType' => 'article', 'deleteMessage' => 'This permanently removes the article, its redirects and its unused uploaded images. This action cannot be undone.'])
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
