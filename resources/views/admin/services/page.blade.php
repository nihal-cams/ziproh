@extends('layouts.admin')
@section('title', $page->hero_title)
@section('admin-layout-mode', 'admin-layout-responsive')
@section('content')
<div class="admin-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div><div class="admin-page-eyebrow">Page editor</div><h1>{{ $page->hero_title }}</h1><p>Manage page content, imagery, search metadata, and publishing.</p></div>
    <div class="d-flex flex-wrap gap-2">
        @if($offer)
            <a class="btn btn-outline-secondary" href="{{ route('admin.offer.cards.index') }}"><i class="fa-solid fa-layer-group me-1" aria-hidden="true"></i> Offer cards</a>
        @else
            <a class="btn btn-outline-secondary" href="{{ route('admin.services.sections.index', $page->page_key) }}"><i class="fa-solid fa-list-check me-1" aria-hidden="true"></i> Sections &amp; items</a>
            @if($page->page_key === 'ziproh-academy')<a class="btn btn-outline-secondary" href="{{ route('admin.academy.courses.index') }}"><i class="fa-solid fa-graduation-cap me-1" aria-hidden="true"></i> Programmes</a>@endif
        @endif
    </div>
</div>
<form method="POST" action="{{ $offer ? route('admin.offer.update') : route('admin.services.update', $page->page_key) }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
    @csrf @method('PUT')
    @foreach(['Hero' => 'hero_', 'Introductionn' => 'intro_', 'Provider hub' => 'hub_', 'How the offer connects' => 'connection_', 'Operating logic' => 'logic_', 'Enquiry button' => 'enquiry_', 'Page CTA' => 'cta_'] as $heading => $prefix)
        @php($group = array_filter($fields, fn($definition, $name) => str_starts_with($name, $prefix), ARRAY_FILTER_USE_BOTH))
        @if(count($group))
        <section><h2 class="admin-form-section-title">{{ $heading }}</h2><div class="row g-3">
            @foreach($group as $name => $definition)
                @if($name === 'hero_accessible_label')
                    @continue
                @elseif($name === 'enquiry_button_url')
                    @include('admin.services.enquiry-destination')
                @else
                    @include('admin.services.field', ['name' => $name, 'label' => $definition['label'], 'type' => $definition['type'], 'required' => $definition['required'], 'value' => $page->$name, 'column' => in_array($name, ['hub_title', 'hub_description', 'enquiry_button_text', 'cta_button_text', 'cta_button_url', 'intro_paragraph_1', 'intro_paragraph_2', 'connection_heading', 'connection_paragraph', 'logic_heading', 'logic_paragraph', 'cta_heading', 'cta_description']) ? 'col-md-6' : 'col-12'])
                @endif
            @endforeach
            @if($prefix === 'hero_')
                @include('admin.services.image', ['name' => 'hero_image', 'label' => 'Background image', 'width' => 1920, 'height' => 480, 'size' => 200, 'path' => $page->hero_image_path, 'required' => false])
                @include('admin.services.field', ['name' => 'hero_accessible_label', 'label' => $fields['hero_accessible_label']['label'], 'type' => 'text', 'required' => false, 'value' => $page->hero_accessible_label, 'column' => 'col-md-6'])
            @endif
        </div></section>
        @endif
    @endforeach
    @include('admin.services.seo')
    <section><h2 class="admin-form-section-title">Publishing</h2><input type="hidden" name="is_published" value="0"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" @checked(old('is_published', $page->is_published))><label class="form-check-label" for="is_published">Page is published</label></div></section>
    <div class="admin-form-actions"><button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1" aria-hidden="true"></i> Save page</button><a class="btn btn-outline-secondary" href="{{ url($page->page_key) }}" target="_blank" rel="noopener">View public page</a></div>
</form>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/enquiry-destination.js') }}"></script>
@endpush
