@extends('layouts.admin')
@section('title', 'Roadmap Stages')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<div class="admin-page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div><div class="admin-page-eyebrow">Our Roadmap</div><h1>Stages</h1><p>Edit the headings and timeframes of the three roadmap columns.</p></div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('admin.roadmap.edit') }}"><i class="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i> Page content</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.roadmap.items.index') }}"><i class="fa-solid fa-list-check me-1" aria-hidden="true"></i> Roadmap items</a>
    </div>
</div>
<div class="card card-body admin-form">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Column</th><th>Heading</th><th>Timeframe</th><th>Items</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
                @foreach($stages as $stage)
                <tr>
                    <td>{{ $stage->display_order }}</td><td>{{ $stage->title }}</td><td>{{ $stage->timeframe ?: '—' }}</td><td>{{ $stage->items_count }}</td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.roadmap.stages.edit', $stage) }}">Edit</a>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.roadmap.items.index', ['stage_id' => $stage->id]) }}">Manage items</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
