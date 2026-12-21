@extends('layouts.admin')
@section('title', $definition['title'].' submission')
@section('content')
<section class="listing-page submission-detail-page">
    <div class="listing-heading">
        <div>
            <div class="listing-eyebrow">{{ $definition['title'] }}</div>
            <h1>Submission details</h1>
        </div>
        <div class="listing-heading-actions">
            <a class="btn btn-light" href="{{ route('admin.submissions.index', $type) }}">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to submissions
            </a>
        </div>
    </div>
    <div class="listing-card">
        <dl class="submission-detail-fields">
            @foreach($fields as $key => $value)
                <div class="submission-detail-field">
                    <dt>{{ str($key)->headline() }}</dt>
                    <dd>{{ in_array($key, ['consent', 'conflict']) ? ($value ? 'Accepted' : 'No') : ($value ?? '—') }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
@endsection
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/cms-listings.css') }}">
@endpush
