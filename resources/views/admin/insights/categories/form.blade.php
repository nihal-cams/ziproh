@extends('layouts.admin')
@section('title', $category->exists ? 'Edit insight category' : 'Add insight category')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    <div class="admin-page-heading"><div class="admin-page-eyebrow">Insights</div><h1>{{ $category->exists ? 'Edit category' : 'Add category' }}</h1><p>Disabled categories and their cards are hidden from the listing. Enabled article URLs remain accessible.</p></div>
    <form method="POST" action="{{ $category->exists ? route('admin.insights.categories.update', $category) : route('admin.insights.categories.store') }}" class="card card-body admin-form gap-3">
        @csrf
        @if($category->exists) @method('PUT') @endif
        @include('admin.insights.fields', ['groups' => config('insights_forms.category'), 'record' => $category])
        <section>@include('admin.insights.switch', ['record' => $category, 'name' => 'is_enabled', 'label' => 'Show this category on the public page'])</section>
        <div class="admin-form-actions">
            <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save category</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.insights.categories.index') }}">Cancel</a>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/insights-form.js') }}"></script>
@endpush
