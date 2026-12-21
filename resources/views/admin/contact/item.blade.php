@extends('layouts.admin')
@section('title', $page->hero_title)
@section('admin-layout-mode', 'admin-layout-responsive')
@section('content')
<div class="admin-page-heading"><div class="admin-page-eyebrow">{{ $page->hero_title }}</div><h1>{{ $item->exists ? 'Edit' : 'Add' }} {{ $page->page_key === 'careers' ? 'vacancy' : 'item' }}</h1></div>
<form method="POST" action="{{ $item->exists ? route('admin.contact-content.update',[$page->page_key,$item]) : route('admin.contact-content.store',$page->page_key) }}" class="card card-body admin-form gap-3">
    @csrf
    @if($item->exists) @method('PUT') @endif
    <div class="row g-3">
        @foreach($fields as $field)
            @php
                $long = in_array($field, ['description', 'responsibilities', 'qualifications', 'additional_information'], true);
                $label = $field === 'apply_button' ? 'Apply Button Text' : str($field)->headline();
                $max = match ($field) {
                    'description', 'responsibilities', 'qualifications', 'additional_information' => 20000,
                    'description_heading', 'responsibilities_heading', 'qualifications_heading', 'information_heading', 'apply_button' => 5000,
                    'button_url' => 2048,
                    default => 255,
                };
            @endphp
            @include('admin.services.field', ['name'=>$field, 'label'=>$label.($long && $page->page_key === 'careers' ? ' (one entry per line)' : ''),'type'=>$long ? 'textarea' : 'text','value'=>$item->$field,'max'=>$max,'column'=>'col-md-6'])
        @endforeach
        @if($page->page_key === 'careers')
            @include('admin.contact.apply-destination')
        @endif
        @include('admin.services.field', ['name'=>'display_order','label'=>'Display order','type'=>'number','value'=>$item->display_order,'column'=>'col-md-6'])
    </div>
    <div class="form-check form-switch"><input type="hidden" name="is_enabled" value="0"><input class="form-check-input" type="checkbox" id="is_enabled" name="is_enabled" value="1" @checked(old('is_enabled',$item->is_enabled))><label for="is_enabled">Show on the public page</label></div>
    <div class="admin-form-actions"><button class="btn btn-primary"><i class="fa-regular fa-floppy-disk me-1"></i> Save</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.contact-content.index',$page->page_key) }}">Cancel</a></div>
</form>
@endsection

@if($page->page_key === 'careers')
    @push('scripts')
        <script src="{{ asset('assets/js/admin/enquiry-destination.js') }}"></script>
    @endpush
@endif
