@extends('layouts.admin')
@section('title', 'Offer cards')
@section('admin-layout-mode', 'admin-layout-responsive')
@section('content')
    <div class="admin-page-heading">
        <a class="btn btn-sm btn-light mb-3" href="{{ route('admin.offer.edit') }}">
            <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Page content</a>
        <div class="admin-page-eyebrow">The ZIPROH Offer</div>
        <h1>Offer cards</h1>
        <p>Edit the four connected offers. Their positions preserve the public diagram.</p>
    </div>
    <div class="card card-body admin-form">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Position</th>
                        <th>Title</th>
                        <th>Tagline</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cards as $card)
                        <tr>
                            <td>{{ $card->display_order }}</td>
                            <td class="text-break">{{ $card->title }}</td>
                            <td>{{ $card->tagline }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.offer.cards.edit', $card) }}">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
