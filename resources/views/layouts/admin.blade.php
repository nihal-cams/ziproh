<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') Admin | ZIPROH</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset($websiteSettings['favicon_path'] ?: 'assets/img/favicon.png') }}">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}">

    @include('includes.admin.header')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    @stack('styles')

    <link rel="stylesheet" href="{{ asset('assets/css/admin/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin/sidebar.css') }}">
    <script>document.documentElement.classList.add('admin-sidebar-pending');</script>
</head>

<body>

    <div class="admin-shell d-flex @yield('admin-layout-mode')">

        @include('partials.admin.sidebar')
        <script src="{{ asset('assets/js/admin/sidebar.js') }}" onerror="document.documentElement.classList.remove('admin-sidebar-pending')"></script>

        <!-- MAIN -->
        <div class="main-content p-4">

            <nav class="navbar bg-light mb-3">
                <button type="button" class="admin-sidebar-toggle d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Open admin navigation">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i><span>Menu</span>
                </button>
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
