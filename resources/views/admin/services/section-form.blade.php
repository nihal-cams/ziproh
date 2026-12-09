@extends('layouts.admin')
@section('title', 'Edit section')
@section('admin-layout-mode', 'admin-layout-responsive')
@section('content')
    <div class="admin-page-heading">
        <a class="btn btn-sm btn-light mb-3" href="{{ route('admin.services.sections.index', $page->page_key) }}">
            <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Sections</a>
        <div class="admin-page-eyebrow">{{ $page->hero_title }}</div>
        <h1>{{ $definition['label'] }}</h1>
    </div>
    <form class="card card-body admin-form gap-3" method="POST" enctype="multipart/form-data" action="{{ route('admin.services.sections.update', [$page->page_key, $section]) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            @if($definition['heading'])@include('admin.services.field', ['name' => 'heading', 'label' => 'Heading', 'value' => $section->heading, 'type' => 'text', 'required' => true])@endif
            @for($i = 0; $i < $definition['paragraphs']; $i++)
                @include('admin.services.field', ['name' => 'body_paragraphs['.$i.']', 'label' => 'Paragraph '.($i + 1), 'value' => $section->body_paragraphs[$i] ?? '', 'type' => 'textarea', 'required' => true])
            @endfor
            @if($definition['image'])
                @include('admin.services.image', ['name' => 'image', 'label' => 'Section image', 'imageKey' => $definition['image'], 'path' => $section->image_path, 'required' => false])
                @include('admin.services.field', ['name' => 'image_alt', 'label' => 'Image alt text', 'value' => $section->image_alt, 'column' => 'col-md-6', 'type' => 'text', 'required' => true])
            @endif
        </div>
        <input type="hidden" name="is_enabled" value="0">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_enabled" id="is_enabled" value="1" @checked(old('is_enabled', $section->is_enabled))>
            <label class="form-check-label" for="is_enabled">Show this section on the public page</label>
        </div>
        @if($section->section_key === 'platform-notice')<div class="form-text">This announcement appears within the Courses section, which must also be enabled.</div>@endif
        <div class="admin-form-actions">
            <button class="btn btn-primary" type="submit">Save section</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.services.sections.index', $page->page_key) }}">Cancel</a>
        </div>
    </form>
@endsection
