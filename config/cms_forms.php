<?php

$hero = [
    'hero_title' => [
        'label' => 'Hero title',
        'type' => 'text',
        'required' => true,
        'max' => 255,
        'column' => 'col-12',
    ],
    'hero_image' => [
        'label' => 'Background image',
        'type' => 'image',
        'image' => 'hero',
        'path' => 'hero_image_path',
        'required' => false,
    ],
    'hero_accessible_label' => [
        'label' => 'Background image accessible label',
        'type' => 'text',
        'required' => false,
        'max' => 255,
        'column' => 'col-md-6',
    ],
];

$cta = [
    'cta_heading' => [
        'label' => 'CTA heading',
        'type' => 'text',
        'required' => true,
        'max' => 255,
        'column' => 'col-md-6',
    ],
    'cta_description' => [
        'label' => 'CTA description',
        'type' => 'textarea',
        'required' => true,
        'max' => 5000,
        'column' => 'col-md-6',
    ],
    'cta_button_text' => [
        'label' => 'CTA button text',
        'type' => 'text',
        'required' => true,
        'max' => 255,
        'column' => 'col-md-6',
    ],
    'cta_button_url' => [
        'label' => 'CTA button destination',
        'type' => 'url',
        'required' => true,
        'max' => 2048,
        'column' => 'col-md-6',
    ],
];

return [
    'offer' => [
        'Hero' => $hero,
        'Introduction' => [
            'intro_heading' => [
                'label' => 'Intro heading',
                'type' => 'text',
                'required' => true,
                'max' => 255,
                'column' => 'col-12',
            ],
            'intro_paragraph_1' => [
                'label' => 'Intro paragraph 1',
                'type' => 'textarea',
                'required' => true,
                'max' => 5000,
                'column' => 'col-md-6',
            ],
            'intro_paragraph_2' => [
                'label' => 'Intro paragraph 2',
                'type' => 'textarea',
                'required' => true,
                'max' => 5000,
                'column' => 'col-md-6',
            ],
        ],
        'Provider hub' => [
            'hub_title' => [
                'label' => 'Hub title',
                'type' => 'text',
                'required' => true,
                'max' => 255,
                'column' => 'col-md-6',
            ],
            'hub_description' => [
                'label' => 'Hub description',
                'type' => 'textarea',
                'required' => true,
                'max' => 255,
                'column' => 'col-md-6',
            ],
        ],
        'How the offer connects' => [
            'connection_heading' => [
                'label' => 'Connection heading',
                'type' => 'text',
                'required' => true,
                'max' => 255,
                'column' => 'col-md-6',
            ],
            'connection_paragraph' => [
                'label' => 'Connection paragraph',
                'type' => 'textarea',
                'required' => true,
                'max' => 5000,
                'column' => 'col-md-6',
            ],
        ],
        'Operating logic' => [
            'logic_heading' => [
                'label' => 'Logic heading',
                'type' => 'text',
                'required' => true,
                'max' => 255,
                'column' => 'col-md-6',
            ],
            'logic_paragraph' => [
                'label' => 'Logic paragraph',
                'type' => 'textarea',
                'required' => true,
                'max' => 5000,
                'column' => 'col-md-6',
            ],
        ],
        'Page CTA' => $cta,
    ],
    'service' => [
        'Hero' => $hero,
        'Enquiry button' => [
            'enquiry_button_text' => [
                'label' => 'Enquiry button text',
                'type' => 'text',
                'required' => true,
                'max' => 255,
                'column' => 'col-md-6',
            ],
            'enquiry_button_url' => [
                'type' => 'enquiry',
            ],
        ],
        'Page CTA' => $cta,
    ],
    'offer_card' => [
        'title' => [
            'label' => 'Title',
            'type' => 'textarea',
            'required' => true,
            'max' => 255,
            'column' => 'col-md-6',
        ],
        'tagline' => [
            'label' => 'Tagline',
            'type' => 'text',
            'required' => true,
            'max' => 255,
            'column' => 'col-md-6',
        ],
        'description' => [
            'label' => 'Description',
            'type' => 'textarea',
            'required' => true,
            'max' => 5000,
            'column' => 'col-12',
        ],
        'button_text' => [
            'label' => 'Button text',
            'type' => 'text',
            'required' => true,
            'max' => 255,
            'column' => 'col-md-6',
        ],
        'button_url' => [
            'label' => 'Button url',
            'type' => 'url',
            'required' => true,
            'max' => 2048,
            'column' => 'col-md-6',
        ],
    ],
    'academy_course' => [
        'title' => [
            'label' => 'Title',
            'type' => 'text',
            'required' => true,
            'max' => 255,
            'column' => 'col-md-6',
        ],
        'tagline' => [
            'label' => 'Tagline',
            'type' => 'text',
            'required' => true,
            'max' => 255,
            'column' => 'col-md-6',
        ],
        'thumbnail_alt' => [
            'label' => 'Thumbnail alt',
            'type' => 'text',
            'required' => true,
            'max' => 255,
            'column' => 'col-md-6',
        ],
        'button_text' => [
            'label' => 'Button text',
            'type' => 'text',
            'required' => true,
            'max' => 255,
            'column' => 'col-md-6',
        ],
    ],
    'checklist_item' => [
        'text' => [
            'label' => 'Text',
            'type' => 'textarea',
            'required' => true,
            'max' => 2000,
            'column' => 'col-12',
        ],
    ],
    'seo' => [
        'meta_title' => [
            'label' => 'Meta title',
            'type' => 'text',
            'required' => false,
            'max' => 70,
            'column' => 'col-md-6',
        ],
        'canonical_url' => [
            'label' => 'Canonical URL',
            'type' => 'url',
            'required' => false,
            'max' => 255,
            'column' => 'col-md-6',
        ],
        'meta_description' => [
            'label' => 'Meta description',
            'type' => 'textarea',
            'required' => false,
            'max' => 170,
            'column' => 'col-md-6',
        ],
        'meta_keywords' => [
            'label' => 'Meta keywords',
            'type' => 'textarea',
            'required' => false,
            'max' => 2000,
            'column' => 'col-md-6',
        ],
        'og_title' => [
            'label' => 'Social title',
            'type' => 'text',
            'required' => false,
            'max' => 70,
            'column' => 'col-md-6',
        ],
        'og_description' => [
            'label' => 'Social description',
            'type' => 'textarea',
            'required' => false,
            'max' => 170,
            'column' => 'col-md-6',
        ],
    ],
];
