@extends('layouts.app')

@section('title', 'Admin Login | ZIPROH')
@section('body_class', 'admin-login')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/admin/login.css') }}?v={{ filemtime(public_path('assets/css/admin/login.css')) }}">
@endpush

@section('content')
<div class="container">
    <div class="admin-login-panel">
        <div class="login-logo">
            <img src="{{ asset('assets/img/logo.png') }}" alt="ZIPROH">
        </div>

        <div class="card admin-login-card">
            <div class="card-body">
                <div class="admin-login-heading">
                    <div class="admin-login-eyebrow">ZIPROH Admin</div>
                    <h1>{{ __('Login') }}</h1>
                </div>

                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="form-label">{{ __('Username') }} <span class="required-indicator" aria-hidden="true">*</span></label>
                        <input id="name" type="text"
                            class="form-control @error('name') is-invalid @enderror" name="name"
                            value="{{ old('name') }}" required autocomplete="name" autofocus>
                        @error('name')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">{{ __('Password') }} <span class="required-indicator" aria-hidden="true">*</span></label>
                        <input id="password" type="password"
                            class="form-control @error('password') is-invalid @enderror" name="password"
                            required autocomplete="current-password">
                        @error('password')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                            {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">{{ __('Remember Me') }}</label>
                    </div>

                    <button type="submit" class="btn loginbtn w-100">{{ __('Login') }}</button>

                    @if (Route::has('password.request'))
                        <div class="admin-login-recovery">
                            <a class="btn btn-link" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
                        </div>
                    @endif
                </form>
            </div>
        </div>
        <footer class="admin-login-footer">© {{ date('Y') }} ZIPROH. All Rights Reserved.</footer>
    </div>
</div>
@endsection
