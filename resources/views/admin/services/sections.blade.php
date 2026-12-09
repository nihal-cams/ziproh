@extends('layouts.admin')
@section('title', $page->hero_title.' sections')
@section('admin-layout-mode', 'admin-layout-responsive')
@section('content')
    <div class="admin-page-heading">
        <a class="btn btn-sm btn-light mb-3" href="{{ route('admin.services.edit', $page->page_key) }}">
            <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Page content</a>
        <div class="admin-page-eyebrow">{{ $page->hero_title }}</div>
        <h1>Sections &amp; items</h1>
        <p>Edit content and visibility within the approved page layout.</p>
    </div>
    <div class="card card-body admin-form">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Section</th>
                        <th>Items</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sections as $section)
                        @php($definition = config('offer_services.'.$page->page_key.'.sections.'.$section->section_key))
                        <tr>
                            <td>{{ $section->heading ?: $definition['label'] }}</td>
                            <td>{{ $section->items_count }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $section->is_enabled ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $section->is_enabled ? 'Enabled' : 'Disabled' }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.services.sections.edit', [$page->page_key, $section]) }}">Edit</a>
                                @if($definition['checklist'])
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.services.items.index', [$page->page_key, $section]) }}">Manage items</a>
                                @elseif($section->section_key === 'courses')
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.academy.courses.index') }}">Programmes</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
