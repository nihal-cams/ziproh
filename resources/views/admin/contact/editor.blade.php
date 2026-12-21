@extends('layouts.admin')
@section('title', $definition['title'])
@section('admin-layout-mode', 'admin-layout-responsive')
@section('content')
<div class="admin-page-heading d-flex flex-wrap justify-content-between gap-3 align-items-end">
    <div><div class="admin-page-eyebrow">Page editor</div><h1>{{ $definition['title'] }}</h1></div>
    <div class="d-flex flex-wrap gap-2">
        @if(!in_array($page->page_key, ['career-application']))
            <a class="btn btn-outline-secondary" href="{{ route('admin.contact-content.index', $page->page_key) }}">
                <i class="fa-solid {{ $page->page_key === 'careers' ? 'fa-briefcase' : 'fa-list-ul' }} me-1" aria-hidden="true"></i>
                {{ $page->page_key === 'careers' ? 'Vacancies' : 'Section items' }}
            </a>
        @endif
        @if($page->page_key === 'careers')
            <a class="btn btn-outline-secondary" href="{{ route('admin.contact-pages.edit', 'career-application') }}"><i class="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i> Application editor</a>
        @endif
        <a class="btn btn-outline-secondary" href="{{ route('admin.submissions.index', $page->page_key === 'careers' ? 'career-application' : $page->page_key) }}">
            <i class="fa-solid fa-inbox me-1" aria-hidden="true"></i>
            Submissions
        </a>
    </div>
</div>
<form method="POST" action="{{ route('admin.contact-pages.update', $page->page_key) }}" enctype="multipart/form-data" class="card card-body admin-form gap-3">
    @csrf @method('PUT')
    <section><h2 class="admin-form-section-title">Hero</h2><div class="row g-3">
        @include('admin.services.field', ['name'=>'hero_title','label'=>'Heading','value'=>$page->hero_title,'column'=>'col-md-6'])
        @include('admin.services.image', ['name'=>'hero_image','label'=>'Background image','imageKey'=>'hero','path'=>$page->hero_image_path,'required'=>false])
        @include('admin.services.field', ['name'=>'hero_accessible_label','label'=>'Background image accessible label','value'=>$page->hero_accessible_label,'column'=>'col-md-6','required'=>false])
    </div></section>
    @if($page->page_key === 'contact')
        <section><h2 class="admin-form-section-title">Intro</h2><div class="row g-3">
            @include('admin.services.field', ['name'=>'copy[intro_heading]','label'=>'Intro Heading','value'=>$page->copy['intro_heading'],'max'=>5000,'column'=>'col-md-6'])
            @include('admin.services.field', ['name'=>'copy[intro_description]','label'=>'Intro Description','value'=>$page->copy['intro_description'],'type'=>'textarea','max'=>5000,'column'=>'col-md-6'])
        </div></section>
    @endif
    @if($page->details)
        <section><h2 class="admin-form-section-title">Contact details</h2><div class="row g-3">
            @foreach(['address','email','phone','vat_number'] as $field)
                @include('admin.services.field', ['name'=>$field,'label'=>str($field)->headline(),'value'=>$page->details->$field,'type'=>$field === 'address' ? 'textarea' : 'text','column'=>'col-md-6'])
            @endforeach
        </div></section>
    @endif
    <section><h2 class="admin-form-section-title">Page and form content</h2><div class="row g-3">
        @foreach($page->copy as $key => $value)
            @continue($page->page_key === 'contact' && in_array($key, ['intro_heading', 'intro_description'], true))
            @continue(in_array($page->page_key, ['join-community', 'partner-with-ziproh'], true) && in_array($key, ['cta_heading', 'cta_description', 'cta_url', 'cta_button'], true))
            @include('admin.services.field', ['name'=>"copy[$key]",'label'=>str($key)->headline(),'value'=>$value,'type'=>strlen($value)>100 || str_contains($key,'description') ? 'textarea' : 'text','max'=>5000,'column'=>'col-md-6'])
        @endforeach
    </div></section>
    @if(in_array($page->page_key, ['join-community', 'partner-with-ziproh'], true))
        <section><h2 class="admin-form-section-title">Page CTA</h2><div class="row g-3">
            @include('admin.services.field', ['name'=>'copy[cta_heading]','label'=>'CTA Heading','value'=>$page->copy['cta_heading'],'max'=>5000,'column'=>'col-md-6'])
            @include('admin.services.field', ['name'=>'copy[cta_description]','label'=>'CTA Description','value'=>$page->copy['cta_description'],'type'=>'textarea','max'=>5000,'column'=>'col-md-6'])
            @include('admin.services.field', ['name'=>'copy[cta_url]','label'=>'CTA URL','value'=>$page->copy['cta_url'],'type'=>'url','max'=>2048,'column'=>'col-md-6'])
            @include('admin.services.field', ['name'=>'copy[cta_button]','label'=>'CTA Button','value'=>$page->copy['cta_button'],'max'=>5000,'column'=>'col-md-6'])
        </div></section>
    @endif
    @include('admin.services.seo')
    <section><h2 class="admin-form-section-title">Publishing</h2>
        <div class="form-check form-switch"><input type="hidden" name="is_published" value="0"><input class="form-check-input" id="is_published" type="checkbox" name="is_published" value="1" @checked(old('is_published',$page->is_published))><label for="is_published">Page is published</label></div>
    </section>
    <div class="admin-form-actions"><button class="btn btn-primary"><i class="fa-regular fa-floppy-disk me-1"></i> Save page</button>
        <a class="btn btn-outline-secondary" href="{{ route($definition['route']) }}" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View public page</a></div>
</form>
@endsection
