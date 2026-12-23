<?php

return [
    'header' => [
        ['active' => ['home.index'], 'items' => [
            ['key' => 'home', 'route' => 'home.index', 'label' => 'Home'],
        ]],
        ['active' => ['about.index'], 'items' => [
            ['key' => 'about', 'route' => 'about.index', 'label' => 'About ZIPROH'],
        ]],
        ['active' => ['way.index', 'roadmap.index', 'services.complete-provider-management'], 'label' => 'The ZIPROH Way', 'items' => [
            ['key' => 'the-ziproh-way', 'route' => 'way.index', 'label' => 'The ZIPROH Way'],
            ['key' => 'our-roadmap', 'route' => 'roadmap.index', 'label' => 'Our Roadmap'],
        ]],
        ['active' => ['the-ziproh-offer.index', 'services.quality-compliance', 'services.academy', 'services.compliance-centre', 'services.digital-transformation'], 'label' => 'The ZIPROH Offer', 'items' => [
            ['key' => 'the-ziproh-offer', 'route' => 'the-ziproh-offer.index', 'label' => 'The ZIPROH Offer'],
            ['key' => 'quality-compliance', 'route' => 'services.quality-compliance', 'label' => 'ZIPROH Quality & Compliance'],
            ['key' => 'ziproh-academy', 'route' => 'services.academy', 'label' => 'ZIPROH Academy'],
            ['key' => 'compliance-centre', 'route' => 'services.compliance-centre', 'label' => 'ZIPROH Compliance Centre'],
            ['key' => 'digital-transformation', 'route' => 'services.digital-transformation', 'label' => 'ZIPROH Digital Transformation'],
        ]],
        ['active' => ['insights.*'], 'items' => [
            ['key' => 'insights', 'route' => 'insights.index', 'label' => 'Insights'],
        ]],
        ['active' => ['contact.*', 'careers.*'], 'label' => 'Contact Us', 'items' => [
            ['key' => 'contact', 'route' => 'contact.index', 'label' => 'Contact Us'],
            ['key' => 'join-community', 'route' => 'contact.community', 'label' => 'Join the ZIPROH Community'],
            ['key' => 'partner-with-ziproh', 'route' => 'contact.partner', 'label' => 'Partner with ZIPROH'],
            ['key' => 'careers', 'route' => 'careers.index', 'label' => 'Careers at Ziproh'],
            ['key' => 'become-associate', 'route' => 'careers.associate', 'label' => 'Become a ZIPROH Associate'],
        ]],
    ],
    'footer' => [
        ['key' => 'about', 'route' => 'about.index', 'label' => 'About'],
        ['key' => 'the-ziproh-way', 'route' => 'way.index', 'label' => 'The ZIPROH Way'],
        ['key' => 'the-ziproh-offer', 'route' => 'the-ziproh-offer.index', 'label' => 'The ZIPROH Offer'],
        ['key' => 'insights', 'route' => 'insights.index', 'label' => 'Insights'],
        ['key' => 'careers', 'route' => 'careers.index', 'label' => 'Join Us'],
        ['key' => 'become-associate', 'route' => 'careers.associate', 'label' => 'Become an Associate'],
        ['key' => 'contact', 'route' => 'contact.index', 'label' => 'Contact'],
        ['key' => 'privacy-policy', 'route' => 'legal.privacy-policy', 'label' => 'Privacy Policy'],
        ['key' => 'terms-and-conditions', 'route' => 'legal.terms', 'label' => 'Terms & Conditions'],
        ['key' => 'accessibility', 'route' => 'legal.accessibility', 'label' => 'Accessibility'],
    ],
];
