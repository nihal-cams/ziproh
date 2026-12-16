@extends('layouts.admin')
@section('title', $study->exists ? 'Edit case study' : 'Add case study')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    <div class="admin-page-heading"><div class="admin-page-eyebrow">Case Studies</div><h1>{{ $study->exists ? 'Edit case study' : 'Add case study' }}</h1><p>Manage case study content, visibility, images, and search metadata.</p></div>
    <form method="POST" action="{{ $study->exists ? route('admin.case-studies.studies.update', $study) : route('admin.case-studies.studies.store') }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
        @csrf
        @if($study->exists) @method('PUT') @endif
        <section>
            <h2 class="admin-form-section-title">Case study</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'title', 'label' => 'Title', 'value' => $study->title, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'slug', 'label' => 'URL slug', 'value' => $study->slug, 'column' => 'col-md-6', 'max' => 180])
                @include('admin.services.field', ['name' => 'category_label', 'label' => 'Category label', 'value' => $study->category_label, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'display_order', 'label' => 'Display order', 'value' => $study->display_order, 'column' => 'col-md-6', 'type' => 'number'])
                @include('admin.services.image', ['name' => 'image', 'label' => 'Study image', 'imageKey' => 'case_study', 'path' => $study->image_path, 'required' => !$study->exists])
                @include('admin.services.field', ['name' => 'image_alt', 'label' => 'Image alt text', 'value' => $study->image_alt, 'column' => 'col-md-6', 'required' => false])
                @include('admin.services.field', ['name' => 'summary', 'label' => 'Summary', 'value' => $study->summary, 'column' => 'col-md-6', 'type' => 'textarea'])
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Highlights</h2>
            <div class="row g-3">
                @for($i = 0; $i < 3; $i++)
                    @include('admin.services.field', ['name' => "highlights[$i][text]", 'label' => 'Highlight '.($i + 1), 'value' => $study->highlights[$i]['text'] ?? '', 'column' => 'col-md-6'])
                    <div class="col-md-6">
                        <label class="form-label" for="icon-{{ $i }}">Highlight {{ $i + 1 }} icon <span class="required-indicator" aria-hidden="true">*</span></label>
                        <select class="form-select" name="highlights[{{ $i }}][icon_key]" id="icon-{{ $i }}" required>
                            @foreach(\App\Models\CaseStudy::ICONS as $icon)
                                <option value="{{ $icon }}" @selected(old("highlights.$i.icon_key", $study->highlights[$i]['icon_key'] ?? '') === $icon)>{{ ucfirst($icon) }}</option>
                            @endforeach
                        </select>
                        @error("highlights.$i.icon_key")<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                @endfor
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Back link</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'back_link_text', 'label' => 'Link text', 'value' => $study->back_link_text, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'back_link_url', 'label' => 'Destination', 'value' => $study->back_link_url, 'column' => 'col-md-6', 'type' => 'url'])
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Story</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'position_heading', 'label' => 'Position heading', 'value' => $study->position_heading, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'position_description', 'label' => 'Position description', 'value' => $study->position_description, 'column' => 'col-md-6', 'type' => 'textarea'])
                @include('admin.services.field', ['name' => 'action_heading', 'label' => 'Action heading', 'value' => $study->action_heading, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'action_description', 'label' => 'Action description', 'value' => $study->action_description, 'column' => 'col-md-6', 'type' => 'textarea'])
                @include('admin.services.field', ['name' => 'outcome_heading', 'label' => 'Outcome heading', 'value' => $study->outcome_heading, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'outcome_description', 'label' => 'Outcome description', 'value' => $study->outcome_description, 'column' => 'col-md-6', 'type' => 'textarea'])
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Challenge invitation</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'challenge_heading', 'label' => 'Heading', 'value' => $study->challenge_heading, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'challenge_description', 'label' => 'Description', 'value' => $study->challenge_description, 'column' => 'col-md-6', 'type' => 'textarea'])
                @include('admin.services.field', ['name' => 'challenge_button_text', 'label' => 'Button text', 'value' => $study->challenge_button_text, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'challenge_button_url', 'label' => 'Button destination', 'value' => $study->challenge_button_url, 'column' => 'col-md-6', 'type' => 'url'])
            </div>
        </section>
        <section>
            <h2 class="admin-form-section-title">Contact CTA</h2>
            <div class="row g-3">
                @include('admin.services.field', ['name' => 'cta_heading', 'label' => 'CTA heading', 'value' => $study->cta_heading, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'cta_description', 'label' => 'CTA description', 'value' => $study->cta_description, 'column' => 'col-md-6', 'type' => 'textarea'])
                @include('admin.services.field', ['name' => 'cta_button_text', 'label' => 'Button text', 'value' => $study->cta_button_text, 'column' => 'col-md-6'])
                @include('admin.services.field', ['name' => 'cta_button_url', 'label' => 'Button destination', 'value' => $study->cta_button_url, 'column' => 'col-md-6', 'type' => 'url'])
            </div>
        </section>
        <p class="form-text">Changing the slug redirects the previous URL. Leave the canonical URL blank to follow the current slug.</p>
        @include('admin.services.seo', ['page' => $study])
        <section>@include('admin.insights.switch', ['record' => $study, 'name' => 'is_enabled', 'label' => 'Show this case study on the public page'])</section>
        <div class="admin-form-actions">
            <button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save case study</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.case-studies.studies.index') }}">Cancel</a>
            @if($study->exists && $study->is_enabled && $study->page->is_published)
                <a class="btn btn-outline-primary" href="{{ route('case-studies.show', $study->slug) }}" target="_blank" rel="noopener">View case study</a>
            @endif
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/admin/insights-form.js') }}"></script>
@endpush
