<footer class="site-footer">
  <div class="container">
    <div class="row gy-5 gx-lg-5">
      <div class="col-lg-4 col-md-12 footer-company">
        <a class="footer-brand" href="{{ route('home.index') }}" aria-label="{{ $websiteSettings['brand_name'] }} home"><img class="footer-logo" src="{{ asset($websiteSettings['footer_logo_path'] ?: 'assets/img/logo-white.png') }}" alt="{{ $websiteSettings['footer_logo_alt'] }}" width="140" height="47"></a>
        <p class="footer-about">{{ $websiteSettings['footer_description'] }}</p>
        <div class="social">
          @if($websiteSettings['facebook_url'])
          <a href="{{ $websiteSettings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $websiteSettings['brand_name'] }} on Facebook"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg></a>
          @endif
          @if($websiteSettings['instagram_url'])
          <a href="{{ $websiteSettings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $websiteSettings['brand_name'] }} on Instagram"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2.5" y="2.5" width="19" height="19" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17.5 6.5h.01"/></svg></a>
          @endif
          @if($websiteSettings['linkedin_url'])
          <a href="{{ $websiteSettings['linkedin_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $websiteSettings['brand_name'] }} on LinkedIn"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-4 0v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg></a>
          @endif
        </div>
      </div>
      <nav class="col-lg-4 col-md-6" aria-label="Footer quick links">
        <h2 class="footer-title">{{ $websiteSettings['footer_links_heading'] }}</h2>
        <ul class="footer-links">
          <li><a href="{{ route('about.index') }}">About</a></li>
          <li><a href="{{ route('way.index') }}">The ZIPROH Way</a></li>
          <li><a href="{{ route('the-ziproh-offer.index') }}">The ZIPROH Offer</a></li>
          <li><a href="{{ route('insights.index') }}">Insights</a></li>
          <li><a href="{{ route('careers.index') }}">Join Us</a></li>
          <li><a href="{{ route('careers.associate') }}">Become an Associate</a></li>
          <li><a href="{{ route('contact.index') }}">Contact</a></li>
          <li><a href="{{ route('legal.privacy-policy') }}">Privacy Policy</a></li>
          <li><a href="{{ route('legal.terms') }}">Terms &amp; Conditions</a></li>
          <li><a href="{{ route('legal.accessibility') }}">Accessibility</a></li>
          @foreach($additionalFooterPages as $additionalFooterPage)
            <li><a href="{{ route('additional-pages.show', $additionalFooterPage->slug) }}">{{ $additionalFooterPage->name }}</a></li>
          @endforeach
        </ul>
      </nav>
      <div class="col-lg-4 col-md-6">
        <h2 class="footer-title">{{ $websiteSettings['footer_contact_heading'] }}</h2>
        <div class="footer-contact">
          <p>{!! nl2br(e($websiteSettings['contact']['address'])) !!}</p>
          <div class="row-i"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1 1 .4 1.9.7 2.8a2 2 0 01-.5 2.1L8.1 9.9a16 16 0 006 6l1.3-1.3a2 2 0 012.1-.4c.9.3 1.8.6 2.8.7a2 2 0 011.7 2z"/></svg><a href="tel:{{ preg_replace('/[^+0-9]/', '', $websiteSettings['contact']['phone']) }}">{{ $websiteSettings['contact']['phone'] }}</a></div>
          <div class="row-i"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7l-10 6L2 7"/></svg><a href="mailto:{{ $websiteSettings['contact']['email'] }}">{{ $websiteSettings['contact']['email'] }}</a></div>
          <div class="footer-registration">
            <p>Registered in {{ $websiteSettings['registration_jurisdiction'] }}: {{ $websiteSettings['company_registration_number'] }}</p>
            <p>VAT No: {{ $websiteSettings['contact']['vat_number'] }}</p>
          </div>
        </div>
      </div>
    </div>
    <div class="footer-bottom">&copy; {{ date('Y') }} {{ $websiteSettings['company_name'] }} | {{ $websiteSettings['copyright_text'] }}</div>
  </div>
</footer>
