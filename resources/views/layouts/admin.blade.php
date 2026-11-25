<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') Admin | Eagle Agency | Growth Through Authentic Connection</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/emh-fav-32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/emh-fav-16.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    @include('includes.admin.header')
    @stack('styles')

    <style>
        body {
            margin: 0;
            background: #f8fafc;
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
            margin-left: 250px;
            width: calc(100% - 250px);
        }

        .nav-link {
            color: #fff !important;
            padding: 10px 15px;
            border-radius: 6px;
        }

        .nav-link:hover {
            background: #343a40;
        }

        .nav-link.active {
            background: #f97316 !important;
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
            background: #f97316;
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
            background: #f97316 !important;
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
            background: #f97316;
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
            background: #f97316 !important;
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
    </style>
</head>

<body>

    <div class="d-flex">

        <!-- SIDEBAR -->
        <nav class="sidebar">

            <div class="text-center mb-4">
                <a href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('backend_assets/eaglenetworks-logo.png') }}" style="max-width:120px;">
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

            </ul>
        </nav>

        <!-- MAIN -->
        <div class="main-content p-4">

            <nav class="navbar bg-light mb-3">
                <form method="POST" action="{{ route('admin.logout') }}" class="ms-auto">
                    @csrf
                    <button class="btn btn-danger">Logout</button>
                </form>
            </nav>

            @yield('content')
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
    </script>

    @include('includes.admin.footer')

    @stack('scripts')

</body>

</html>
