@extends('layouts.admin')
@section('title', $page->hero_title)
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    <div class="admin-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
        <div>
            <div class="admin-page-eyebrow">Page editor</div>
            <h1>{{ $page->hero_title }}</h1>
            <p>Manage page content, imagery, search metadata, and publishing.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.services.sections.index', $page->page_key) }}"><i class="fa-solid fa-list-check me-1" aria-hidden="true"></i> Sections &amp; items</a>
            @if($page->page_key === 'ziproh-academy')
                <a class="btn btn-outline-secondary" href="{{ route('admin.academy.courses.index') }}"><i class="fa-solid fa-graduation-cap me-1" aria-hidden="true"></i> Programmes</a>
            @endif
        </div>
    </div>
    @include('admin.services.page-form', ['action' => route('admin.services.update', $page->page_key)])
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/enquiry-destination.js') }}"></script>
@endpush
