@php
    $pageKey = request()->route('pageKey');
    $submissionType = request()->route('type');
    $contactPage = $pageKey ?? $submissionType;
    $groups = [
        'Core Pages' => [
            ['Home', 'fa-house', route('admin.home.edit'), request()->routeIs('admin.home.*', 'admin.testimonials.*')],
            ['About', 'fa-circle-info', route('admin.about.edit'), request()->routeIs('admin.about.*')],
            ['The ZIPROH Way', 'fa-route', route('admin.ziproh-way.edit'), request()->routeIs('admin.ziproh-way.*')],
            ['Our Roadmap', 'fa-map-signs', route('admin.roadmap.edit'), request()->routeIs('admin.roadmap.*')],
            ['Case Studies', 'fa-folder-open', route('admin.case-studies.edit'), request()->routeIs('admin.case-studies.*')],
            ['Insights', 'fa-newspaper', route('admin.insights.edit'), request()->routeIs('admin.insights.*')],
        ],
        'Services' => [
            ['The ZIPROH Offer', 'fa-layer-group', route('admin.offer.edit'), request()->routeIs('admin.offer.*')],
            ['Quality & Compliance', 'fa-shield-halved', route('admin.services.edit', 'quality-compliance'), $pageKey === 'quality-compliance'],
            ['ZIPROH Academy', 'fa-graduation-cap', route('admin.services.edit', 'ziproh-academy'), $pageKey === 'ziproh-academy' || request()->routeIs('admin.academy.*')],
            ['ZIPROH Compliance Centre', 'fa-clipboard-check', route('admin.services.edit', 'compliance-centre'), $pageKey === 'compliance-centre'],
            ['ZIPROH Digital Transformation', 'fa-laptop-code', route('admin.services.edit', 'digital-transformation'), $pageKey === 'digital-transformation'],
        ],
        'Contact & Community' => [
            ['Contact Us', 'fa-envelope', route('admin.contact-pages.edit', 'contact'), $contactPage === 'contact'],
            ['Join the ZIPROH Community', 'fa-users', route('admin.contact-pages.edit', 'join-community'), $contactPage === 'join-community'],
            ['Partner with ZIPROH', 'fa-handshake', route('admin.contact-pages.edit', 'partner-with-ziproh'), $contactPage === 'partner-with-ziproh'],
        ],
        'Careers & Recruitment' => [
            ['Careers at ZIPROH', 'fa-briefcase', route('admin.contact-pages.edit', 'careers'), $contactPage === 'careers'],
            ['Career Application', 'fa-file-circle-check', route('admin.contact-pages.edit', 'career-application'), $contactPage === 'career-application'],
            ['Become a ZIPROH Associate', 'fa-user-tie', route('admin.contact-pages.edit', 'become-associate'), $contactPage === 'become-associate'],
        ],
        'Legal Pages' => [
            ['Privacy Policy', 'fa-user-shield', route('admin.legal-pages.edit', 'privacy-policy'), request()->route('legalPageKey') === 'privacy-policy'],
            ['Terms & Conditions', 'fa-file-contract', route('admin.legal-pages.edit', 'terms-and-conditions'), request()->route('legalPageKey') === 'terms-and-conditions'],
            ['Accessibility', 'fa-universal-access', route('admin.legal-pages.edit', 'accessibility'), request()->route('legalPageKey') === 'accessibility'],
        ],
        'Others' => [
            ['Additional Pages', 'fa-file-lines', route('admin.additional-pages.index'), request()->routeIs('admin.additional-pages.*')],
            ['General Settings', 'fa-gear', route('admin.general-settings.edit'), request()->routeIs('admin.general-settings.*')],
        ],
    ];
@endphp

<aside class="admin-sidebar offcanvas-lg offcanvas-start" id="adminSidebar" tabindex="-1" aria-labelledby="adminSidebarTitle">
    <div class="admin-sidebar-header">
        <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-brand">
            <img src="{{ asset('assets/img/logo-white.png') }}" alt="ZIPROH" width="120">
            <span id="adminSidebarTitle">Admin Panel</span>
        </a>
        <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close navigation"></button>
    </div>

    <nav class="admin-sidebar-scroll" aria-label="Admin navigation" tabindex="0">
        <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-link admin-sidebar-dashboard {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
            <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
            <span>Dashboard</span>
        </a>

        @foreach($groups as $heading => $links)
            <section class="admin-sidebar-group" aria-labelledby="sidebar-group-{{ $loop->index }}">
                <h2 id="sidebar-group-{{ $loop->index }}">{{ $heading }}</h2>
                <ul class="admin-sidebar-list">
                    @foreach($links as [$label, $icon, $url, $active])
                        <li>
                            <a href="{{ $url }}" class="admin-sidebar-link {{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif>
                                <i class="fa-solid {{ $icon }}" aria-hidden="true"></i>
                                <span>{{ $label }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </nav>
</aside>
