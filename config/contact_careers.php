<?php

return [
    'contact' => [
        'title' => 'Contact Us',
        'view' => 'front.contact.index',
        'route' => 'contact.index',
        'model' => 'ContactEnquiry',
        'table' => 'contact_enquiries',
        'recipient' => 'nihal@camstech.com',
    ],
    'join-community' => [
        'title' => 'Join the ZIPROH Community',
        'view' => 'front.contact.community',
        'route' => 'contact.community',
        'model' => 'CommunityRegistration',
        'table' => 'community_registrations',
        'recipient' => 'nihal@camstech.com',
    ],
    'partner-with-ziproh' => [
        'title' => 'Partner with ZIPROH',
        'view' => 'front.contact.partner',
        'route' => 'contact.partner',
        'model' => 'PartnershipEnquiry',
        'table' => 'partnership_enquiries',
        'recipient' => 'nihal@camstech.com',
    ],
    'careers' => [
        'title' => 'Careers at ZIPROH',
        'view' => 'front.careers.index',
        'route' => 'careers.index',
    ],
    'career-application' => [
        'title' => 'Career Application',
        'view' => 'front.careers.application',
        'route' => 'careers.application',
        'model' => 'CareerApplication',
        'table' => 'career_applications',
        'recipient' => 'nihal@camstech.com',
    ],
    'become-associate' => [
        'title' => 'Become a ZIPROH Associate',
        'view' => 'front.careers.associate',
        'route' => 'careers.associate',
        'model' => 'AssociateApplication',
        'table' => 'associate_applications',
        'recipient' => 'nihal@camstech.com',
    ],
];
