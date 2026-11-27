<header class="site-header">
  <nav class="navbar navbar-expand-xl" aria-label="Main navigation">
    <div class="container">
      <a class="navbar-brand" href="{{ route('home.index') }}" aria-label="ZIPROH home"><img src="{{ asset('assets/img/logo.png') }}" alt="ZIPROH" width="130" height="42"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="mainNav">
        @include('partials.front.navigation')
          </li>
          <li class="nav-item has-sub">
            <a class="nav-link" href="{{ url('/the-ziproh-offer') }}">The ZIPROH Offer</a>
            <button class="nav-caret" type="button" aria-expanded="false" aria-haspopup="true" aria-label="Show The ZIPROH Offer pages"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg></button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ url('/the-ziproh-offer') }}">The ZIPROH Offer</a></li>
              <li><a class="dropdown-item" href="{{ url('/quality-compliance') }}">ZIPROH Quality &amp; Compliance</a></li>
              <li><a class="dropdown-item" href="{{ url('/ziproh-academy') }}">ZIPROH Academy</a></li>
              <li><a class="dropdown-item" href="{{ url('/compliance-centre') }}">ZIPROH Compliance Centre</a></li>
              <li><a class="dropdown-item" href="{{ url('/digital-transformation') }}">ZIPROH Digital Transformation</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/insights') }}">Insights</a></li>
          <li class="nav-item has-sub">
            <a class="nav-link" href="{{ url('/contact') }}">Contact Us</a>
            <button class="nav-caret" type="button" aria-expanded="false" aria-haspopup="true" aria-label="Show Contact Us pages"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg></button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ url('/contact') }}">Contact Us</a></li>
              <li><a class="dropdown-item" href="{{ url('/join-community') }}">Join ZIPROH Community</a></li>
              <li><a class="dropdown-item" href="{{ url('/partner-with-ziproh') }}">Partner with ZIPROH</a></li>
              <li><a class="dropdown-item" href="{{ url('/careers') }}">Join Us</a></li>
              <li><a class="dropdown-item" href="{{ url('/become-associate') }}">Become a ZIPROH Associate</a></li>
            </ul>
          </li>
        </ul>
        <div class="nav-actions ms-xl-auto">
          <a class="btn-nav" href="#">Staff Login</a>
          <a class="btn-nav" href="#">Client Login</a>
          <a class="btn-nav btn-nav--solid" href="{{ url('/join-community') }}">ZIPROH Community</a>
        </div>
      </div>
    </div>
  </nav>
</header>
