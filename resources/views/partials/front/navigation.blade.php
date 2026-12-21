<ul class="navbar-nav main-nav">
          <li class="nav-item {{ request()->routeIs('home.index') ? 'is-active' : '' }}"><a class="nav-link" href="{{ route('home.index') }}">Home</a></li>
          <li class="nav-item {{ request()->routeIs('about.index') ? 'is-active' : '' }}"><a class="nav-link" href="{{ route('about.index') }}">About ZIPROH</a></li>
          <li class="nav-item has-sub {{ request()->routeIs('way.index', 'roadmap.index', 'services.complete-provider-management') ? 'is-active' : '' }}">
            <a class="nav-link" href="{{ route('way.index') }}">The ZIPROH Way</a>
            <button class="nav-caret" type="button" aria-expanded="false" aria-haspopup="true" aria-label="Show The ZIPROH Way pages"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg></button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('way.index') }}">The ZIPROH Way</a></li>
              <li><a class="dropdown-item" href="{{ route('roadmap.index') }}">Our Roadmap</a></li>
            </ul>
          </li>
          <li class="nav-item has-sub {{ request()->routeIs('the-ziproh-offer.index', 'services.quality-compliance', 'services.academy', 'services.compliance-centre', 'services.digital-transformation') ? 'is-active' : '' }}">
            <a class="nav-link" href="{{ route('the-ziproh-offer.index') }}">The ZIPROH Offer</a>
            <button class="nav-caret" type="button" aria-expanded="false" aria-haspopup="true" aria-label="Show The ZIPROH Offer pages"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg></button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('the-ziproh-offer.index') }}">The ZIPROH Offer</a></li>
              <li><a class="dropdown-item" href="{{ route('services.quality-compliance') }}">ZIPROH Quality &amp; Compliance</a></li>
              <li><a class="dropdown-item" href="{{ route('services.academy') }}">ZIPROH Academy</a></li>
              <li><a class="dropdown-item" href="{{ route('services.compliance-centre') }}">ZIPROH Compliance Centre</a></li>
              <li><a class="dropdown-item" href="{{ route('services.digital-transformation') }}">ZIPROH Digital Transformation</a></li>
            </ul>
          </li>
          <li class="nav-item {{ request()->routeIs('insights.*') ? 'is-active' : '' }}"><a class="nav-link" href="{{ route('insights.index') }}">Insights</a></li>
          <li class="nav-item has-sub {{ request()->routeIs('contact.*', 'careers.*') ? 'is-active' : '' }}">
            <a class="nav-link" href="{{ route('contact.index') }}">Contact Us</a>
            <button class="nav-caret" type="button" aria-expanded="false" aria-haspopup="true" aria-label="Show Contact Us pages"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6"/></svg></button>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('contact.index') }}">Contact Us</a></li>
              <li><a class="dropdown-item" href="{{ route('contact.community') }}">Join the ZIPROH Community</a></li>
              <li><a class="dropdown-item" href="{{ route('contact.partner') }}">Partner with ZIPROH</a></li>
              <li><a class="dropdown-item" href="{{ route('careers.index') }}">Careers at Ziproh</a></li>
              <li><a class="dropdown-item" href="{{ route('careers.associate') }}">Become a ZIPROH Associate</a></li>
            </ul>
          </li>
        </ul>
