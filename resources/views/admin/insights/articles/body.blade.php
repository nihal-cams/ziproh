<section>
    <h2 class="admin-form-section-title">Article Body <span class="required-indicator" aria-hidden="true">*</span></h2>
    <p class="form-text">Add paragraphs and optional headings in reading order. Plain text is displayed safely; HTML is not rendered.</p>
    <div data-body-sections>
        @foreach(is_array(old('body_sections', $article->body_sections)) ? old('body_sections', $article->body_sections) : [] as $section)
            @include('admin.insights.articles.section', ['section' => is_array($section) ? $section : []])
        @endforeach
    </div>
    <button class="btn btn-outline-primary" type="button" data-add-section>Add section</button>
    @foreach($errors->getMessages() as $key => $messages)
        @if(str_starts_with($key, 'body_sections'))<div class="invalid-feedback d-block">{{ $messages[0] }}</div>@endif
    @endforeach
</section>
<section>
    <h2 class="admin-form-section-title">Sources and further reading</h2>
    <div class="row g-3 mb-3">
        @include('admin.services.field', ['name' => 'sources_heading', 'label' => 'Sources heading', 'required' => false, 'value' => $article->sources_heading, 'column' => 'col-md-6'])
    </div>
    <div data-sources>
        @foreach(is_array(old('source_links', $article->source_links)) ? old('source_links', $article->source_links) : [] as $source)
            @include('admin.insights.articles.source', ['source' => is_array($source) ? $source : []])
        @endforeach
    </div>
    <button class="btn btn-outline-primary" type="button" data-add-source>Add source</button>
    @foreach($errors->getMessages() as $key => $messages)
        @if(str_starts_with($key, 'source_links'))<div class="invalid-feedback d-block">{{ $messages[0] }}</div>@endif
    @endforeach
</section>
<template id="insightSectionTemplate">@include('admin.insights.articles.section', ['section' => ['heading' => '', 'paragraphs' => ['']]])</template>
<template id="insightParagraphTemplate">@include('admin.insights.articles.paragraph', ['paragraph' => ''])</template>
<template id="insightSourceTemplate">@include('admin.insights.articles.source', ['source' => ['label' => '', 'url' => '', 'open_in_new_tab' => true]])</template>
