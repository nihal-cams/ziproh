<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{--  <title>{{ config('app.name', 'Laravel') }}</title>  --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/emh-fav-32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/emh-fav-16.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        body { min-height: 100vh; background: #f4f6f9; }
        #app > main { display: flex; min-height: 100vh; align-items: center; padding: 32px 0 !important; }
        #app > main > .container { width: min(100% - 32px, 760px); max-width: 760px; }
        #app > main .row.justify-content-center { justify-content: center; margin-inline: 0; }
        #app > main .row.justify-content-center > [class*="col-"] { width: 100%; max-width: 620px; padding-inline: 0; }
        #app .card { overflow: hidden; border: 1px solid #e6eaf0; border-radius: 15px; box-shadow: 0 14px 40px rgb(31 41 55 / 8%); }
        #app .card-header { padding: 17px 24px; border: 0; background: #202123; color: #fff; font-size: 1.1rem; font-weight: 700; }
        #app .card-body { padding: clamp(20px, 4vw, 34px); }
        #app .form-label, #app .col-form-label { color: #343a40; font-weight: 650; }
        #app .required-indicator { color: #dc3545; margin-left: .2em; font-weight: 750; }
        #app .form-control { min-height: 44px; border-color: #dce1e8; border-radius: 8px; }
        #app .form-control:focus { border-color: #2e6fff; box-shadow: 0 0 0 3px rgb(46 111 255 / 15%); }
        #app .btn-primary, #app .loginbtn { min-height: 42px; padding: 9px 18px; border-color: #1f55f0; border-radius: 8px; background: #1f55f0; color: #fff; font-weight: 650; }
        #app .btn-primary:hover, #app .loginbtn:hover { border-color: #1847d1; background: #1847d1; color: #fff; }
        #app .btn-link { color: #1847d1; }
        .login-logo { margin-bottom: 22px; text-align: center; }
        .login-logo img { width: min(190px, 60vw); height: auto; }
        @media (max-width: 575.98px) {
            #app > main > .container { width: calc(100% - 24px); }
            #app > main .row.justify-content-center { padding-top: 0 !important; padding-bottom: 0 !important; }
            #app .row.mb-3 { margin-bottom: 18px !important; }
            #app .col-form-label { padding-bottom: 5px; text-align: left !important; }
            #app .row.mb-0 .offset-md-4 { margin-left: 0; }
            #app .row.mb-0 .btn-link { padding-left: 0; }
        }
    </style>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-GH2TGNV28H"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-GH2TGNV28H');
    </script>
    <!-- Scripts -->
    {{-- @vite(['resources/sass/app.scss', 'resources/js/app.js']) --}}
</head>

<body>
    <div id="app">
        {{-- <nav class="bg-white shadow-sm navbar navbar-expand-md navbar-light">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                        @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                        @endif

                        @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                        </li>
                        @endif
                        @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ Auth::user()->name }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                        </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav> --}}

        <main class="py-4">
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        toastr.options = { closeButton: true, progressBar: true, positionClass: 'toast-top-right', preventDuplicates: true, escapeHtml: true, timeOut: 4500 };

        @if (session('status')) toastr.success(@json(session('status'))); @endif
        @if (session('resent')) toastr.success(@json(__('A fresh verification link has been sent to your email address.'))); @endif
        @if (session('error')) toastr.error(@json(session('error'))); @endif
        @if ($errors->any()) toastr.error(@json($errors->first()), 'Please review the form'); @endif
    </script>
</body>

</html>
