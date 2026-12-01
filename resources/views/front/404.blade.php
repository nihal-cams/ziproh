@extends('layouts.front')

@section('title', 'Page not found')
@section('meta_description', 'The page you requested could not be found.')
@section('content')
<section class="notfound"><div class="container"><h1>404</h1><h2>We could not find that page.</h2><p class="mb-4">The page may have moved or the link may be incorrect.</p><a class="btn-pill" href="{{ route('home.index') }}">Back to home<span class="chip"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a></div></section>
@endsection
