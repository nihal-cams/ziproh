<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') Admin | ZIPROH</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}">

    @include('includes.admin.header')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    @stack('styles')

    <style>
        :root {
            --ziproh-blue: #1f55f0;
            --ziproh-blue-hover: #1847d1;
            --ziproh-blue-bright: #2e6fff;
            --ziproh-blue-tint: #e8eefc;
        }

        body {
            margin: 0;
            background: #f8fafc;
        }

        .admin-shell { min-height: 100vh; }

        #toast-container {
            z-index: 20000;
            pointer-events: none;
        }

        #toast-container > .toast {
            width: min(360px, calc(100vw - 32px));
            max-width: calc(100vw - 32px);
            box-sizing: border-box;
            padding: 15px 15px 15px 50px;
            border: 0;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgb(15 23 42 / 18%);
            opacity: 1;
            pointer-events: auto;
            background-position: 16px center;
        }

        #toast-container > .toast:hover {
            box-shadow: 0 12px 34px rgb(15 23 42 / 24%);
        }

        @media (max-width: 480px) {
            #toast-container.toast-top-right {
                top: 12px;
                right: 12px;
                left: 12px;
                width: auto;
            }

            #toast-container > .toast {
                width: 100%;
                max-width: none;
                margin: 0 0 8px;
            }
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #202123;
            overflow-y: auto;
            padding-top: 10px;
        }

        a {
            text-decoration: none !important;
        }


        .main-content {
            display: flex;
            flex-direction: column;
            margin-left: 250px;
            width: calc(100% - 250px);
        }

        .main-content { min-height: 100vh; min-width: 0; }

        .main-content > .navbar {
            min-height: 48px;
            justify-content: flex-end;
            padding: 0 0 12px;
            border: 0;
            border-bottom: 1px solid #e6eaf4;
            border-radius: 0;
            background: transparent !important;
            box-shadow: none;
        }

        .admin-content { flex: 1 0 auto; min-width: 0; }
        .admin-footer { margin-top: 28px; padding: 15px 4px 2px; border-top: 1px solid #e6eaf4; color: #687286; font-size: .82rem; text-align: right; }

        .admin-logout-form { margin: 0 0 0 auto; }
        .admin-logout-btn {
            display: inline-flex;
            min-height: 44px;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 5px 15px 5px 5px;
            border: 1px solid #ccd9f8;
            border-radius: 10px;
            background: #fff;
            color: var(--ziproh-blue-hover);
            font-size: .9rem;
            font-weight: 650;
            line-height: 1.4;
            white-space: nowrap;
            cursor: pointer;
            transition: color .18s ease, background-color .18s ease, border-color .18s ease;
        }
        .admin-logout-btn > i {
            display: inline-flex;
            width: 32px;
            height: 32px;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background: var(--ziproh-blue-tint);
            font-size: .95rem;
        }
        .admin-logout-btn:hover, .admin-logout-btn:focus-visible {
            border-color: var(--ziproh-blue);
            background: var(--ziproh-blue-tint);
            color: var(--ziproh-blue-hover);
        }
        .admin-logout-btn:active { background: #dce6fc; }
        .admin-logout-btn:focus-visible { outline: 3px solid rgb(46 111 255 / 22%); outline-offset: 2px; }

        .admin-form {
            width: 100%;
            min-width: 0;
            border: 1px solid #e8ebf0;
            border-radius: 14px;
            box-shadow: 0 8px 28px rgb(31 41 55 / 5%);
        }

        .admin-form > section {
            padding: 20px 0 22px;
            border-bottom: 1px solid #edf0f3;
        }

        .admin-form > section:first-child { padding-top: 0; }
        .admin-form > section:last-of-type { border-bottom: 0; }

        .admin-form-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 15px;
            font-size: 1.05rem;
            font-weight: 750;
            letter-spacing: -.02em;
        }

        .admin-form-section-title::before {
            width: 4px;
            height: 20px;
            border-radius: 4px;
            background: var(--ziproh-blue);
            content: '';
        }

        .admin-form .form-label { margin-bottom: 6px; font-weight: 650; color: #343a40; }
        .required-indicator { color: #dc3545; margin-left: .2em; font-weight: 750; }
        .admin-form .form-control, .admin-form .form-select { min-height: 44px; border-color: #dce1e8; border-radius: 8px; }
        .admin-form .form-control, .admin-form .form-select, .admin-form .form-check { min-width: 0; }
        .admin-form textarea.form-control { min-height: auto; }
        .admin-form .form-control:focus, .admin-form .form-select:focus { border-color: var(--ziproh-blue-bright); box-shadow: 0 0 0 3px rgb(46 111 255 / 15%); }
        .admin-form .form-text { color: #737b87; }
        .admin-form-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; padding-top: 4px; }
        .admin-form-actions .btn { min-height: 42px; padding: 9px 16px; border-radius: 8px; font-weight: 650; }
        .admin-form-actions .btn-primary { background: var(--ziproh-blue); border-color: var(--ziproh-blue); }
        .admin-form-actions .btn-primary:hover { background: var(--ziproh-blue-hover); border-color: var(--ziproh-blue-hover); }
        .main-content .btn-primary { --bs-btn-bg: var(--ziproh-blue); --bs-btn-border-color: var(--ziproh-blue); --bs-btn-hover-bg: var(--ziproh-blue-hover); --bs-btn-hover-border-color: var(--ziproh-blue-hover); --bs-btn-active-bg: var(--ziproh-blue-hover); --bs-btn-active-border-color: var(--ziproh-blue-hover); }
        .main-content .btn-outline-primary { --bs-btn-color: var(--ziproh-blue); --bs-btn-border-color: var(--ziproh-blue); --bs-btn-hover-bg: var(--ziproh-blue); --bs-btn-hover-border-color: var(--ziproh-blue); --bs-btn-active-bg: var(--ziproh-blue-hover); --bs-btn-active-border-color: var(--ziproh-blue-hover); }

        .listing-page .dataTables_wrapper { position: relative; }
        .listing-page div.dataTables_wrapper div.dataTables_processing {
            position: absolute !important;
            top: 50% !important;
            left: 50% !important;
            width: max-content !important;
            min-width: 190px;
            max-width: calc(100% - 24px);
            margin: 0 !important;
            padding: 12px 18px !important;
            transform: translate(-50%, -50%);
            border: 1px solid #dce3ed;
            border-radius: 10px;
            background: rgb(255 255 255 / 96%);
            box-shadow: 0 8px 24px rgb(31 41 55 / 12%);
            color: #344054;
            text-align: center;
            white-space: normal;
            z-index: 10;
        }

        .admin-page-heading { margin: 4px 0 24px; }
        .admin-page-heading h1 { margin: 5px 0 7px; font-size: clamp(1.6rem, 2vw, 2rem); font-weight: 750; letter-spacing: -.04em; }
        .admin-page-heading p { margin: 0; color: #707784; }
        .admin-page-eyebrow { color: var(--ziproh-blue); font-size: .75rem; font-weight: 750; letter-spacing: .09em; text-transform: uppercase; }

        .nav-link {
            color: #fff !important;
            padding: 10px 15px;
            border-radius: 6px;
        }

        .nav-link:hover {
            background: #343a40;
        }

        .nav-link.active {
            background: var(--ziproh-blue) !important;
        }

        .accordion-custom {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #202123;
            color: #fff;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
        }

        .accordion-custom:hover {
            background: #343a40;
        }

        .accordion-custom.active-parent {
            background: var(--ziproh-blue);
        }

        .accordion-custom .arrow {
            transition: 0.3s;
        }

        /* rotate arrow when open */
        .accordion-custom.active .arrow {
            transform: rotate(180deg);
        }

        .accordion-content {
            display: none;
            padding-left: 15px;
        }

        .accordion-content.show {
            display: block;
        }

        .accordion-button {
            background: #202123;
            color: #fff;
            padding: 10px 15px;
            box-shadow: none;
        }

        .accordion-button.collapsed {
            background: #202123;
        }

        .accordion-button.active-parent {
            background: var(--ziproh-blue) !important;
            color: #fff !important;
        }

        .accordion-button::after {
            filter: brightness(0) invert(1);
        }

        .accordion-body {
            padding-left: 20px;
        }

        .nav-anchor {
            display: block;
            padding: 6px 10px;
            color: #fff;
            border-radius: 4px;
        }

        .nav-anchor:hover {
            background: #343a40;
        }

        .nav-anchor.active {
            background: var(--ziproh-blue);
        }

        .image-upload-wrapper {
            position: relative;
            width: 100%;
        }

        .uploaded-img {
            width: 60px;
            height: 50px;
            border-radius: 10px;
            padding: 10px;
            position: absolute;
            right: -7px;
            z-index: 9;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .image-field-control {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
        }

        .image-field-control input[type="file"] {
            flex: 1 1 auto;
            min-width: 0;
        }

        .image-field-preview {
            display: grid;
            place-items: center;
            flex: 0 0 40px;
            width: 40px;
            height: 40px;
            overflow: hidden;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            background: #fff;
        }

        .image-field-preview--icon {
            background: #174b86;
        }

        .image-field-preview.is-empty {
            background: #f8fafc;
        }

        .image-field-preview img {
            display: block;
            width: 32px;
            height: 32px;
            object-fit: contain;
        }

        .accordion-custom.sub-accordion .menu-title {
            font-size: 15px;
            font-weight: 400;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .accordion-custom.sub-accordion {
            padding: 10px 12px;
        }

        .sidebar-custom-link {
            display: block;
            color: #fff !important;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none !important;
            background: #202123;
        }

        .sidebar-custom-link:hover {
            background: #343a40;
            color: #fff !important;
        }

        .sidebar-custom-link.active {
            background: var(--ziproh-blue) !important;
            color: #fff !important;
        }

        .sidebar-custom-link i {
            color: #fff !important;
        }

        .sidebar-section-title {
            padding: 18px 15px 8px;
            color: #999;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        @media (min-width: 768px) and (max-width: 991.98px) {
            .sidebar { width: 220px; }
            .main-content { width: calc(100% - 220px); margin-left: 220px; padding: 18px !important; }
            .sidebar .nav-link { padding-inline: 12px; font-size: .92rem; }
            .admin-form .row > [class*="col-md-"] { width: 100%; }
        }

        @media (max-width: 767.98px) {
            .admin-shell { display: block !important; min-height: 100vh; }
            .sidebar { position: relative; z-index: 1; width: 100%; height: auto; max-height: none; padding: 14px 12px 10px; }
            .sidebar > .text-center { margin-bottom: 10px !important; }
            .sidebar .nav { flex-direction: row !important; flex-wrap: wrap; justify-content: center; gap: 6px; }
            .sidebar .nav-item { margin-top: 0 !important; }
            .sidebar .nav-link { padding: 9px 11px; font-size: .9rem; }
            .main-content { width: 100%; min-height: 0; margin-left: 0; padding: 14px !important; }
            .main-content > .navbar { margin-bottom: 16px !important; padding-bottom: 10px; }
            .admin-footer { text-align: center; }
            .admin-form { padding: 18px !important; }
            .admin-form > section { padding: 17px 0 19px; }
            .admin-page-heading { margin-bottom: 18px; }
            .admin-page-heading .d-flex { width: 100%; }
            .admin-page-heading .d-flex .btn { flex: 1 1 auto; }
            .admin-form-actions { align-items: stretch; }
            .admin-form-actions .btn { flex: 1 1 150px; }
            .main-content .modal-dialog { margin: 12px; }
        }

        @media (max-width: 420px) {
            .main-content { padding: 10px !important; }
            .main-content > .navbar { padding-inline: 10px; }
            .sidebar .nav-link { padding: 8px 9px; font-size: .84rem; }
            .sidebar img { max-width: 105px !important; }
            .admin-form { padding: 14px !important; border-radius: 11px; }
            .admin-form-actions .btn { flex-basis: 100%; }
            .image-field-control { gap: 7px; }
            .image-field-preview { flex-basis: 36px; width: 36px; height: 36px; }
            .image-field-preview img { width: 28px; height: 28px; }
        }
    </style>
</head>

<body>

    <div class="admin-shell d-flex @yield('admin-layout-mode')">

        <!-- SIDEBAR -->
        <nav class="sidebar">

            <div class="text-center mb-4">
                <a href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('assets/img/logo-white.png') }}" alt="ZIPROH" style="max-width:120px;">
                    <div class="text-white mt-2 fw-bold">Admin Panel</div>
                </a>
            </div>

            <ul class="nav flex-column">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>

                <li class="nav-item mt-2"><a href="{{ route('admin.home.edit') }}" class="nav-link {{ request()->routeIs('admin.home.*') ? 'active' : '' }}"><i class="fa-solid fa-house" aria-hidden="true"></i> Home</a></li>
                <li class="nav-item mt-2"><a href="{{ route('admin.about.edit') }}" class="nav-link {{ request()->routeIs('admin.about.*') ? 'active' : '' }}"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> About</a></li>

                <li class="nav-item mt-2">
                    <a href="{{ route('admin.ziproh-way.edit') }}"
                        class="nav-link {{ request()->routeIs('admin.ziproh-way.*') ? 'active' : '' }}">
                        <i class="fas fa-route"></i> The ZIPROH Way
                    </a>
                </li>

                <li class="nav-item mt-2">
                    <a href="{{ route('admin.roadmap.edit') }}" class="nav-link {{ request()->routeIs('admin.roadmap.*') ? 'active' : '' }}">
                        <i class="fas fa-map-signs"></i> Our Roadmap
                    </a>
                </li>

                <li class="nav-item mt-2"><a href="{{ route('admin.offer.edit') }}" class="nav-link {{ request()->routeIs('admin.offer.*') ? 'active' : '' }}"><i class="fas fa-layer-group"></i> The ZIPROH Offer</a></li>
                @foreach(['Contact' => ['contact','join-community','partner-with-ziproh'], 'Careers' => ['careers','career-application','become-associate']] as $group => $keys)
                    <li class="nav-item mt-3 small px-2 text-uppercase">{{ $group }}</li>
                    @foreach($keys as $key)
                        <li class="nav-item mt-2"><a href="{{ route('admin.contact-pages.edit',$key) }}" class="nav-link {{ (request()->route('pageKey') ?? request()->route('type')) === $key ? 'active' : '' }}"><i class="fas {{ $group === 'Careers' ? 'fa-briefcase' : 'fa-envelope' }}" aria-hidden="true"></i> {{ config("contact_careers.$key.title") }}</a></li>
                    @endforeach
                @endforeach
                <li class="nav-item mt-2"><a href="{{ route('admin.case-studies.edit') }}" class="nav-link {{ request()->routeIs('admin.case-studies.*') ? 'active' : '' }}"><i class="fas fa-briefcase" aria-hidden="true"></i> Case Studies</a></li>
                <li class="nav-item mt-2"><a href="{{ route('admin.insights.edit') }}" class="nav-link {{ request()->routeIs('admin.insights.*') ? 'active' : '' }}"><i class="fas fa-newspaper" aria-hidden="true"></i> Insights</a></li>
                @foreach(config('offer_services') as $serviceKey => $definition)
                    <li class="nav-item mt-2"><a href="{{ route('admin.services.edit', $serviceKey) }}" class="nav-link {{ request()->route('pageKey') === $serviceKey || ($serviceKey === 'ziproh-academy' && request()->routeIs('admin.academy.*')) ? 'active' : '' }}"><i class="fas fa-circle-nodes"></i> {{ $definition['title'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        <!-- MAIN -->
        <div class="main-content p-4">

            <nav class="navbar bg-light mb-3">
                <form method="POST" action="{{ route('admin.logout') }}" class="admin-logout-form">
                    @csrf
                    <button class="admin-logout-btn" type="submit"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i><span>Logout</span></button>
                </form>
            </nav>

            <div class="admin-content">@yield('content')</div>
            <footer class="admin-footer">© {{ date('Y') }} ZIPROH. All Rights Reserved.</footer>
        </div>

    </div>

    <!-- ✅ FIX SCRIPT -->
    <script>
        document.querySelectorAll('.accordion-custom').forEach(btn => {
            btn.addEventListener('click', function() {

                const target = document.getElementById(this.dataset.target);

                // toggle current
                target.classList.toggle('show');
                this.classList.toggle('active');

            });
        });

        document.querySelectorAll('[data-image-preview-control]').forEach(control => {
            const input = control.querySelector('[data-image-preview-input]');
            const preview = control.querySelector('[data-image-preview]');

            if (!input || !preview) return;

            const originalImage = preview.querySelector('img')?.cloneNode(true) ?? null;
            let previewObjectUrl = null;

            const restoreOriginalPreview = () => {
                preview.replaceChildren();
                if (originalImage) preview.append(originalImage.cloneNode(true));
                preview.classList.toggle('is-empty', !originalImage);
            };

            preview.classList.toggle('is-empty', !originalImage);

            input.addEventListener('change', () => {
                if (previewObjectUrl) URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = null;

                const file = input.files?.[0];
                if (!file) {
                    restoreOriginalPreview();
                    return;
                }

                previewObjectUrl = URL.createObjectURL(file);
                const selectedObjectUrl = previewObjectUrl;
                const image = document.createElement('img');
                image.alt = input.dataset.previewAlt || 'Selected image preview';
                image.addEventListener('error', () => {
                    if (previewObjectUrl !== selectedObjectUrl) return;
                    URL.revokeObjectURL(selectedObjectUrl);
                    previewObjectUrl = null;
                    restoreOriginalPreview();
                }, { once: true });
                image.src = selectedObjectUrl;
                preview.classList.remove('is-empty');
                preview.replaceChildren(image);
            });
        });
    </script>

    @include('includes.admin.footer')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-top-right',
            preventDuplicates: true,
            escapeHtml: true,
            timeOut: 4500
        };

        @foreach (['success', 'error', 'warning', 'info'] as $type)
            @if (session()->has($type))
                toastr.{{ $type }}(@json(session($type)));
            @endif
        @endforeach

        @if ($errors->any())
            toastr.error(@json($errors->first()), 'Please review the form');
        @endif
    </script>

    @stack('scripts')

</body>

</html>
