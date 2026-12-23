@extends('layouts.admin')

@section('title', 'Dashboard')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-dashboard">
    <header class="dashboard-heading">
        <div class="admin-page-eyebrow">ZIPROH administration</div>
        <h1>Dashboard overview</h1>
        <p>Monitor website submissions and access the records you need.</p>
    </header>

    @foreach($submissionGroups as $group)
        <section class="dashboard-section" aria-labelledby="dashboard-section-{{ $loop->index }}">
            <div class="dashboard-section-heading">
                <h2 id="dashboard-section-{{ $loop->index }}">{{ $group['heading'] }}</h2>
                <p>{{ $group['description'] }}</p>
            </div>
            <div class="dashboard-grid {{ count($group['cards']) === 2 ? 'dashboard-grid--two' : '' }}">
                @foreach($group['cards'] as $card)
                    <article class="dashboard-stat" data-submission-type="{{ $card['type'] }}">
                        <div class="dashboard-stat-header">
                            <span class="dashboard-stat-icon"><i class="fa-solid {{ $card['icon'] }}" aria-hidden="true"></i></span>
                            <h3>{{ $card['heading'] }}</h3>
                        </div>
                        <p class="dashboard-stat-count">{{ number_format($card['count']) }}</p>
                        <a class="dashboard-stat-link" href="{{ route('admin.submissions.index', $card['type']) }}" aria-label="View {{ $card['heading'] }}">
                            <span>View Submissions</span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
@endsection
