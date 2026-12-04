@extends('layouts.admin')

@section('title', 'Dashboard')
@section('admin-layout-mode', 'admin-layout-responsive')

@section('content')
<section class="admin-dashboard">
    <header class="admin-page-heading">
        <div class="admin-page-eyebrow">ZIPROH administration</div>
        <h1>Dashboard overview</h1>
        <p>A quick view of activity managed through the admin panel.</p>
    </header>

    <div class="row g-3 g-xl-4">
        <div class="col-12 col-sm-6 col-xl-4">
            <article class="dashboard-metric-card h-100">
                <div class="dashboard-metric-top">
                    <div>
                        <div class="dashboard-metric-label">Total leads</div>
                        <div class="dashboard-metric-value">{{ $totalLeads }}</div>
                    </div>
                    <span class="dashboard-metric-icon"><i class="fa-solid fa-users"></i></span>
                </div>
                <div class="dashboard-metric-footer"><i class="fa-solid fa-chart-simple me-2"></i>All recorded enquiries</div>
            </article>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .dashboard-metric-card{padding:24px;background:linear-gradient(135deg,#202123 0%,#343a40 100%);color:#fff;border:1px solid #30343a;border-radius:14px;box-shadow:0 8px 25px rgb(31 41 55 / 10%)}
    .dashboard-metric-top{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:24px}
    .dashboard-metric-label{margin-bottom:8px;color:#d5d8dc;font-size:.92rem;font-weight:600}
    .dashboard-metric-value{font-size:clamp(2rem,4vw,2.5rem);line-height:1;font-weight:750;letter-spacing:-.04em}
    .dashboard-metric-icon{display:grid;width:50px;height:50px;flex:none;place-items:center;border-radius:13px;background:rgb(46 111 255 / 18%);color:#8fb0ff;font-size:1.2rem}
    .dashboard-metric-footer{padding-top:14px;border-top:1px solid rgb(255 255 255 / 16%);color:#e2e5e9;font-size:.85rem}
</style>
@endpush
