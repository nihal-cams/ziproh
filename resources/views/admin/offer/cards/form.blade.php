@extends('layouts.admin')
@section('title', 'Edit offer card')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
    @php($record = $card)
    @php($back = route('admin.offer.cards.index'))
    <div class="admin-page-heading">
        <a class="btn btn-sm btn-light mb-3" href="{{ $back }}"><i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to listing</a>
        <div class="admin-page-eyebrow">{{ 'Edit offer card' }}</div>
        <h1>{{ 'Edit offer card' }}</h1>
    </div>
    <form class="card card-body admin-form gap-3" method="POST" enctype="multipart/form-data" action="{{ route('admin.offer.cards.update', $card) }}">
        @csrf
        @if($record->exists) @method('PUT') @endif
        <div class="row g-3">
            @include('admin.services.fields', ['fields' => config('cms_forms.offer_card')])
            <div class="form-text">Use a new line in the title to preserve the intended line break in the offer diagram.</div>
        </div>
        @include('admin.services.record-actions')
    </form>
@endsection
