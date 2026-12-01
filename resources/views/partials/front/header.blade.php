<header class="site-header">
  <nav class="navbar navbar-expand-xl" aria-label="Main navigation">
    <div class="container">
      <a class="navbar-brand" href="{{ route('home.index') }}" aria-label="ZIPROH home"><img src="{{ asset('assets/img/logo.png') }}" alt="ZIPROH" width="130" height="42"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="mainNav">
        @include('partials.front.navigation')
        <div class="nav-actions ms-xl-auto">
          <a class="btn-nav" href="#">Staff Login</a>
          <a class="btn-nav" href="#">Client Login</a>
          <a class="btn-nav btn-nav--solid" href="{{ route('contact.community') }}">Join the ZIPROH Community</a>
        </div>
      </div>
    </div>
  </nav>
</header>
