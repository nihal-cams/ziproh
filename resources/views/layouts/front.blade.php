<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('meta_title', trim($__env->yieldContent('title', 'ZIPROH').(request()->routeIs('home.index') ? '' : ' | ZIPROH')))</title>
    <meta name="description" content="@yield('meta_description', 'ZIPROH helps health and social care organisations strengthen quality, leadership, compliance and digital oversight.')">
    @if(request()->routeIs('way.index', 'roadmap.index') && !empty($seo?->meta_keywords))<meta name="keywords" content="{{ $seo->meta_keywords }}">@endif
    @if(request()->routeIs('way.index', 'roadmap.index') && $seo?->canonical_url)<link rel="canonical" href="{{ \App\Support\WebDestination::toUrl($seo->canonical_url) }}">@endif
    @if(request()->routeIs('way.index', 'roadmap.index') && $seo?->robots)<meta name="robots" content="{{ $seo->robots }}">@endif
    @if(request()->routeIs('way.index', 'roadmap.index') && $seo?->og_title)<meta property="og:title" content="{{ $seo->og_title }}">@endif
    @if(request()->routeIs('way.index', 'roadmap.index') && $seo?->og_description)<meta property="og:description" content="{{ $seo->og_description }}">@endif
    @if(request()->routeIs('way.index', 'roadmap.index') && $seo?->og_image_path)<meta property="og:image" content="{{ str_starts_with($seo->og_image_path, 'uploads/') ? asset($seo->og_image_path) : asset($seo->og_image_path) }}">@endif
    <meta name="theme-color" content="#2e6fff">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Source+Sans+3:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/fonts.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet">
    @stack('styles')
    <noscript><style>.reveal{opacity:1;transform:none}</style></noscript>
</head>
<body class="@yield('body_class')">
    <a class="skip-link" href="#main">Skip to main content</a>
    @include('partials.front.header')
    <main id="main">
        @yield('content')
    </main>
    @include('partials.front.footer')
    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/forms.js') }}"></script>
    <script src="{{ asset('assets/js/careers.js') }}"></script>
    @stack('scripts')
</body>
</html>
