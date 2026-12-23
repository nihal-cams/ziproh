<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\HomePage;
use App\Models\PageSeo;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomeSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $providerCards = [
                [
                    'title' => 'Experience you can trust',
                    'description' => 'More than 20 years of health and social care experience informs how we assess risk, support leaders and help organisations respond to real operational and regulatory pressures.',
                    'image_path' => 'assets/img/hand-shake.png',
                    'image_alt' => 'Handshake icon representing trusted experience',
                    'display_order' => 1,
                    'is_enabled' => true,
                ],
                [
                    'title' => 'Specialists who work as part of your team',
                    'description' => 'ZIPROH assigns the right experts to work alongside provider leaders and teams against clear deliverables, agreed roles, responsibilities and timescales. We do not simply advise from the outside – we help implement, embed and evidence the change.',
                    'image_path' => 'assets/img/men-work.png',
                    'image_alt' => 'Team icon representing specialist support',
                    'display_order' => 2,
                    'is_enabled' => true,
                ],
                [
                    'title' => 'Evidence into action',
                    'description' => 'We connect reviews, audits, improvement plans, learning, governance resources and operational support so actions are owned, tracked and evidenced.',
                    'image_path' => 'assets/img/audit.png',
                    'image_alt' => 'Audit checklist icon representing evidence into action',
                    'display_order' => 3,
                    'is_enabled' => true,
                ],
                [
                    'title' => 'Support that connects',
                    'description' => 'Quality, learning, compliance resources and digital capability reinforce one another. Clients can enter through any offer and draw on wider support as their needs develop.',
                    'image_path' => 'assets/img/support.png',
                    'image_alt' => 'Support icon representing connected support',
                    'display_order' => 4,
                    'is_enabled' => true,
                ],
            ];

            $offerCards = [
                [
                    'title' => 'ZIPROH Quality & Compliance',
                    'description' => 'Independent, evidence-led review, assurance and hands-on improvement support. Where urgent recovery is required, ZIPROH can deploy a turnaround team to work alongside the provider against agreed deliverables and timescales.',
                    'image_path' => 'assets/img/shield.png',
                    'image_alt' => 'Shield icon for ZIPROH Quality & Compliance',
                    'button_text' => 'Explore Quality & Compliance',
                    'button_url' => '/quality-compliance',
                    'display_order' => 1,
                    'is_enabled' => true,
                ],
                [
                    'title' => 'ZIPROH Academy',
                    'description' => 'Leadership, workforce development and practical learning that turns knowledge into stronger practice.',
                    'image_path' => 'assets/img/motarboard.png',
                    'image_alt' => 'Graduation cap icon for ZIPROH Academy',
                    'button_text' => 'Explore ZIPROH Academy',
                    'button_url' => '/ziproh-academy',
                    'display_order' => 2,
                    'is_enabled' => true,
                ],
                [
                    'title' => 'ZIPROH Compliance Centre',
                    'description' => 'Controlled policies, procedures and governance resources that help providers translate requirements into everyday practice.',
                    'image_path' => 'assets/img/clipboard.png',
                    'image_alt' => 'Clipboard icon for ZIPROH Compliance Centre',
                    'button_text' => 'Explore the Compliance Centre',
                    'button_url' => '/compliance-centre',
                    'display_order' => 3,
                    'is_enabled' => true,
                ],
                [
                    'title' => 'ZIPROH Digital Transformation',
                    'description' => 'A practical digital care management system that connects information, strengthens oversight and reduces avoidable administrative burden.',
                    'image_path' => 'assets/img/interactive.png',
                    'image_alt' => 'Digital interaction icon for ZIPROH Digital Transformation',
                    'button_text' => 'Explore Digital Transformation',
                    'button_url' => '/digital-transformation',
                    'display_order' => 4,
                    'is_enabled' => true,
                ],
            ];

            // SEO survives a Home-only refresh; shared testimonials must not be recreated.
            $seedTestimonials = ! PageSeo::where('page_key', 'home')->exists() && ! Testimonial::query()->exists();

            $page = HomePage::firstOrCreate(['page_key' => 'home'], [
                'about_eyebrow' => 'About Us',
                'about_heading' => 'The better way to care',
                'about_paragraph_1' => 'Founded by Melary Kapapiro after more than 20 years supporting health and social care providers, ZIPROH understands the people, pressures and responsibilities behind every service.',
                'about_paragraph_2' => 'We work alongside you to strengthen care, develop your team and build a business that can thrive.',
                'about_image_path' => 'assets/img/home-about.jpg',
                'about_image_alt' => 'A nurse reviewing paperwork with an older woman at home',
                'about_button_text' => 'About ZIPROH',
                'about_button_url' => '/about',
                'provider_heading' => 'Complete Provider Management',
                'provider_description' => 'Quality support, learning, recruitment and connected systems, brought together around your service. Less duplication, clearer oversight and more time for people.',
                'clarity_heading' => 'Clarity. Confidence. Capability',
                'clarity_background_image_path' => 'assets/img/home-band-bg.jpg',
                'clarity_background_accessible_label' => null,
                'support_heading' => 'Practical support for the realities of regulated care',
                'support_description' => 'Whether you are preparing for inspection, responding to concerns, strengthening governance or developing your workforce, ZIPROH starts with your organisation and the outcomes you need to achieve.',
                'support_image_path' => 'assets/img/about-meeting.jpg',
                'support_image_alt' => 'A nurse speaking with an older woman and colleagues',
                'offer_eyebrow' => 'The ZIPROH Offer',
                'offer_eyebrow_url' => '/the-ziproh-offer',
                'offer_heading' => 'Complete support. One purpose. Better care.',
                'offer_description' => 'The ZIPROH Offer is one controlled operating model, not a catalogue of unrelated services. Quality & Compliance is the assurance-led entry point. ZIPROH Academy builds leadership and workforce capability. The Compliance Centre supports current, controlled practice. Digital Transformation strengthens visibility, adoption and oversight. ZIPROH connects the right support around the provider.',
                'way_heading' => 'The ZIPROH Way',
                'way_description' => 'A practical journey from clarity to confidence, lasting capability and sustainable growth. We begin with your people and context, establish the true position through evidence, agree priorities and improve alongside your team. We embed stronger ways of working, test progress and build the foundations to grow safely. Every step is shaped around your organisation and its ambitions.',
                'way_image_path' => 'assets/img/home-way.jpg',
                'way_image_alt' => 'A person delivering speech to audience',
                'way_button_text' => 'Discover The ZIPROH Way',
                'way_button_url' => '/the-ziproh-way',
                'experience_eyebrow' => 'Experience',
                'experience_heading' => 'Real provider challenges. Practical action. Better outcomes.',
                'experience_description' => 'Our case studies show the position we found, the action taken with the organisation and the verified outcome achieved.',
                'experience_button_text' => 'View More Case Studies',
                'experience_button_url' => '/case-studies',
                'testimonials_eyebrow' => 'Testimonials',
                'testimonials_heading' => 'What our clients say about working with ZIPROH.',
                'cta_heading' => 'Talk to us about where your organisation stands today',
                'cta_description' => 'Whether you need assurance, improvement, leadership development, stronger compliance systems or a more connected digital approach, start with a conversation. We will help you identify the support that fits your organisation and priorities.',
                'cta_button_text' => 'Contact ZIPROH',
                'cta_button_url' => '/contact',
                'is_published' => true,
            ]);

            if ($page->wasRecentlyCreated) {
                foreach ([
                    [
                        'heading' => 'We help you build a stronger care service, so people can live better lives.',
                        'description' => 'ZIPROH becomes part of your team, bringing practical expertise, learning, recruitment and connected systems to make better care easier to deliver.',
                        'image_path' => 'assets/img/home-hero-right.jpg',
                        'image_alt' => 'Two women smiling together in a care setting',
                        'primary_button_text' => 'Explore the ZIPROH Offer',
                        'primary_button_url' => '/the-ziproh-offer',
                        'secondary_button_text' => 'Discover The ZIPROH Way',
                        'secondary_button_url' => '/the-ziproh-way',
                        'is_enabled' => true,
                        'display_order' => 1,
                    ],
                    [
                        'heading' => 'Independent assurance you can trust',
                        'description' => 'See the true position across your service. Expert-led assurance and improvement support, shaped around regulated health and social care.',
                        'image_path' => 'assets/img/home-practical.jpg',
                        'image_alt' => 'A care professional meeting with people using a service',
                        'primary_button_text' => 'Quality & Compliance',
                        'primary_button_url' => '/quality-compliance',
                        'secondary_button_text' => 'Complete Provider Management',
                        'secondary_button_url' => '/complete-provider-management',
                        'is_enabled' => false,
                        'display_order' => 2,
                    ],
                    [
                        'heading' => 'Leaders and teams who sustain better care',
                        'description' => 'Build confident, capable leadership through practical learning, development and a community that turns insight into lasting improvement.',
                        'image_path' => 'assets/img/home-way.jpg',
                        'image_alt' => 'A speaker leading a training session for a seated audience',
                        'primary_button_text' => 'Explore ZIPROH Academy',
                        'primary_button_url' => '/ziproh-academy',
                        'secondary_button_text' => 'Join the Community',
                        'secondary_button_url' => '/join-community',
                        'is_enabled' => false,
                        'display_order' => 3,
                    ],
                ] as $record) {
                    $page->heroSlides()->create($record);
                }

                foreach ($providerCards as $record) {
                    $page->providerCards()->create($record);
                }

                foreach ([
                    [
                        'description' => 'Clarity means knowing the true position rather than waiting for an inspection to reveal it.',
                        'display_order' => 1,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Confidence comes from defensible evidence, clear priorities and action that leaders can own.',
                        'display_order' => 2,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Capability means stronger people, systems and governance that continue to work after the assignment ends.',
                        'display_order' => 3,
                        'is_enabled' => true,
                    ],
                ] as $record) {
                    $page->clarityItems()->create($record);
                }

                foreach ([
                    [
                        'description' => 'Registration and regulatory application support',
                        'display_order' => 1,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Mock inspections and regulatory readiness reviews',
                        'display_order' => 2,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Quality, compliance and governance audits',
                        'display_order' => 3,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Service turnaround, recovery and improvement support',
                        'display_order' => 4,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Defined turnaround teams deployed against agreed actions, owners and timeframes',
                        'display_order' => 5,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Safeguarding, complaints, incidents, investigations and governance',
                        'display_order' => 6,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Registered Manager and leadership development',
                        'display_order' => 7,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Staff learning, competence and professional development',
                        'display_order' => 8,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Controlled policies, procedures and governance resources',
                        'display_order' => 9,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Digital transformation and operational oversight',
                        'display_order' => 10,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Crisis Management and Enforcement Support',
                        'display_order' => 11,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Interim management support',
                        'display_order' => 12,
                        'is_enabled' => true,
                    ],
                ] as $record) {
                    $page->supportItems()->create($record);
                }

                foreach ($offerCards as $record) {
                    $page->offerCards()->create($record);
                }

                foreach (['case-1' => 'blue', 'case-2' => 'default'] as $anchor => $variant) {
                    $study = CaseStudy::where('listing_anchor', $anchor)->first();
                    if ($study) {
                        $order = $page->caseStudies()->count() + 1;
                        $page->caseStudies()->create([
                            'case_study_id' => $study->id,
                            'number_label' => sprintf('%02d', $order),
                            'button_text' => 'View case study',
                            'style_variant' => $variant,
                            'display_order' => $order,
                            'is_enabled' => true,
                        ]);
                    }
                }

                if ($seedTestimonials) {
                    foreach ([
                        [
                            'quote' => 'The support is very good and genuinely supportive. Easy communication and proactive approach to things.',
                            'person_name' => 'Moyo Adekunle',
                            'person_role' => 'Director',
                            'organisation_name' => 'Cedar Oak Healthcare Services Ltd',
                            'image_path' => 'assets/img/testimonials/cedar-oak.png',
                            'image_alt' => 'Cedar Oak Healthcare Services Ltd logo',
                            'display_order' => 1,
                            'is_enabled' => true,
                        ],
                        [
                            'quote' => 'Ziproh has become a trusted and valued source of support to Goldsmith Personnel Ltd. From CQC preparation, mock inspections and safeguarding support to team development and strategic guidance for senior leaders, their approach is knowledgeable, practical and genuinely supportive. What we value most is their ability to understand our organisation and provide thoughtful, tailored advice when we need it most. We would confidently recommend Ziproh to other health and social care providers.',
                            'person_name' => 'Norma Goldsmith',
                            'person_role' => 'Director',
                            'organisation_name' => 'Goldsmith Personnel Ltd',
                            'image_path' => 'assets/img/testimonials/goldsmith-personnel.png',
                            'image_alt' => 'Goldsmith Personnel Ltd logo',
                            'display_order' => 2,
                            'is_enabled' => true,
                        ],
                        [
                            'quote' => 'Melary and her team conducted a mock inspection and were very professional and thorough. The team provided ongoing support to my team and the operations of GAPH, which has greatly demystified a lot of issues for the agency. Will recommend Ziproh when you need that extra reassurance and support as a CQC regulated service.',
                            'person_name' => 'Gloria Anusionwu',
                            'person_role' => null,
                            'organisation_name' => 'GA Professional Healthcare',
                            'image_path' => 'assets/img/testimonials/ga-professional-healthcare.png',
                            'image_alt' => 'GA Professional Healthcare logo',
                            'display_order' => 3,
                            'is_enabled' => true,
                        ],
                        [
                            'quote' => 'I have seen Ziproh consistently demonstrate a strong understanding of adult social care, providing practical compliance and quality-assurance support that helps registered managers and directors succeed in their day-to-day roles.',
                            'person_name' => 'Abi Oluokun',
                            'person_role' => 'Managing Director',
                            'organisation_name' => 'PETFLO Training Solutions',
                            'image_path' => 'assets/img/testimonials/petflo.png',
                            'image_alt' => 'PETFLO Training Solutions logo',
                            'display_order' => 4,
                            'is_enabled' => true,
                        ],
                        [
                            'quote' => 'The company provides complete support to Allfor Care. They moved Allfor Care Croydon from inadequate to good in 5 months. They provide a one-stop shop for home care services.',
                            'person_name' => 'Suzette Thomas',
                            'person_role' => 'Director',
                            'organisation_name' => 'Allfor Care',
                            'image_path' => 'assets/img/testimonials/allfor-care.png',
                            'image_alt' => 'Allfor Care logo',
                            'display_order' => 5,
                            'is_enabled' => true,
                        ],
                        [
                            'quote' => 'ZIPROH supported us with a comprehensive mock inspection, and we were particularly impressed by the depth of their knowledge and expertise. Their understanding of the latest CQC framework, guidance and regulatory expectations was excellent. The whole process was professional, insightful and extremely valuable in strengthening our confidence and inspection readiness.',
                            'person_name' => 'Faisal Hussain',
                            'person_role' => 'Finance Director',
                            'organisation_name' => 'Care4UWE',
                            'image_path' => 'assets/img/testimonials/Care4UWE_logo.png',
                            'image_alt' => 'Care4UWE logo',
                            'display_order' => 6,
                            'is_enabled' => true,
                        ],
                    ] as $record) {
                        Testimonial::create($record);
                    }
                }
            }

            foreach ($providerCards as $card) {
                $page->providerCards()->where('image_path', $card['image_path'])
                    ->where(function ($query) {
                        $query->whereNull('image_alt')->orWhere('image_alt', '');
                    })->update(['image_alt' => $card['image_alt']]);
            }

            foreach ($offerCards as $card) {
                $page->offerCards()->where('image_path', $card['image_path'])
                    ->where(function ($query) {
                        $query->whereNull('image_alt')->orWhere('image_alt', '');
                    })->update(['image_alt' => $card['image_alt']]);
            }

            PageSeo::firstOrCreate(['page_key' => 'home'], [
                'meta_title' => 'ZIPROH – Stronger organisations. Better care.',
                'meta_description' => 'ZIPROH helps health and social care providers strengthen quality, compliance, leadership and digital oversight to build stronger organisations and deliver better care.',
                'canonical_url' => '/',
                'robots' => 'index,follow',
                'og_title' => 'ZIPROH – Stronger organisations. Better care.',
                'og_description' => 'ZIPROH helps health and social care providers strengthen quality, compliance, leadership and digital oversight to build stronger organisations and deliver better care.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);
        });
    }
}
