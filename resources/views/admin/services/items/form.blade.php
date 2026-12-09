@extends('layouts.admin')
@section('title', $section->heading.' items')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    @php($record = $item)
    @php($back = route('admin.services.items.index', [$page->page_key, $section]))
    <div class="admin-page-heading">
        <a class="btn btn-sm btn-light mb-3" href="{{ $back }}"><i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to listing</a>
        <div class="admin-page-eyebrow">{{ $section->heading.' items' }}</div>
        <h1>{{ $item->exists ? 'Edit item' : 'Add item' }}</h1>
    </div>
    <form class="card card-body admin-form gap-3" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.services.items.update', [$page->page_key, $section, $item]) : route('admin.services.items.store', [$page->page_key, $section]) }}">
        @csrf
        @if($record->exists) @method('PUT') @endif
        <div class="row g-3">
            @include('admin.services.fields', ['fields' => config('cms_forms.checklist_item')])
            @include('admin.services.field', ['name' => 'display_order', 'label' => 'Display order', 'value' => $record->display_order, 'type' => 'number', 'required' => true, 'column' => 'col-md-6', 'max' => 255])
        </div>
        @include('admin.services.visibility')
        @include('admin.services.record-actions')
    </form>
@endsection
