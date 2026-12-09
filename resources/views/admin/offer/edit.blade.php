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
            <a class="btn btn-outline-secondary" href="{{ route('admin.offer.cards.index') }}"><i class="fa-solid fa-layer-group me-1" aria-hidden="true"></i> Offer cards</a>
        </div>
    </div>
    @include('admin.services.page-form', ['action' => route('admin.offer.update')])
@endsection
