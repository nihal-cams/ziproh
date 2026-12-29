<header class="site-header">
  <nav class="navbar navbar-expand-xl" aria-label="Main navigation">
    <div class="container">
      <a class="navbar-brand" @if($publishedPages['home'] ?? false) href="{{ route('home.index') }}" @endif aria-label="{{ $websiteSettings['brand_name'] }}{{ ($publishedPages['home'] ?? false) ? ' home' : '' }}"><img src="{{ asset($websiteSettings['header_logo_path'] ?: 'assets/img/logo.png') }}" alt="{{ $websiteSettings['header_logo_alt'] }}" width="130" height="42"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="mainNav">
        @include('partials.front.navigation')
        <div class="nav-actions ms-xl-auto">
          {{-- @if($publicNavigation->allowsDestination($websiteSettings['staff_login_url']))
          <a class="btn-nav" href="{{ $websiteSettings['staff_login_url'] ? \App\Support\WebDestination::toUrl($websiteSettings['staff_login_url']) : '#' }}">{{ $websiteSettings['staff_login_text'] }}</a>
          @endif
          @if($publicNavigation->allowsDestination($websiteSettings['client_login_url']))
          <a class="btn-nav" href="{{ $websiteSettings['client_login_url'] ? \App\Support\WebDestination::toUrl($websiteSettings['client_login_url']) : '#' }}">{{ $websiteSettings['client_login_text'] }}</a>
          @endif --}}
          @if($publicNavigation->allowsDestination($websiteSettings['community_button_url']))
          <a class="btn-nav btn-nav--solid" href="{{ \App\Support\WebDestination::toUrl($websiteSettings['community_button_url']) }}">{{ $websiteSettings['community_button_text'] }}</a>
          @endif
        </div>
      </div>
    </div>
  </nav>
</header>
