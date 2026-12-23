<?php

namespace Database\Seeders;

use App\Models\PageSeo;
use App\Models\ServicePage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DigitalTransformationSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = ServicePage::firstOrCreate(['page_key' => 'digital-transformation'], [
                'hero_title' => 'ZIPROH Digital Transformation',
                'hero_image_path' => 'assets/img/hero-offer.jpg',
                'hero_accessible_label' => null,
                'is_published' => true,
                'cta_heading' => 'Talk to us about where your organisation stands today',
                'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                'cta_button_text' => 'Contact ZIPROH',
                'cta_button_url' => '/contact',
                'enquiry_button_text' => 'Register your interest',
                'enquiry_button_url' => '/contact?enquiry=digital-transformation',
            ]);

            // Seed collections only on initial creation so deleted items stay deleted.
            if ($page->wasRecentlyCreated) {
                $sections = [
                    [
                        'section_key' => 'introduction',
                        'heading' => 'Connected information. Clearer oversight. Better care.',
                        'body_paragraphs' => [
                            'Many care providers are working across separate systems for care planning, rostering, electronic call monitoring, recruitment, workforce compliance, governance and finance. The result can be duplicated effort, fragmented data, avoidable administrative burden and multiple management layers performing work that should connect. ZIPROH Digital Transformation is designed to bring those functions together, strengthen oversight and help providers operate more efficiently without losing sight of care quality and professional accountability.',
                        ],
                        'display_order' => 1,
                        'is_enabled' => true,
                        'items' => [],
                        'image_path' => 'assets/img/Tornado.png',
                        'image_alt' => 'Overwhelmed person on one side, calm organised person on the other',
                    ],
                    [
                        'section_key' => 'diagnostic',
                        'heading' => 'Start with your organisation—not the technology',
                        'body_paragraphs' => [
                            'We begin with a digital maturity and readiness diagnostic. We map the systems you use, the information you capture, how data moves, where work is duplicated and how governance, security and accountability operate. The result is a practical roadmap shaped around provider need, regulatory responsibilities and the people who will use the technology.',
                        ],
                        'display_order' => 2,
                        'is_enabled' => true,
                        'items' => [],
                    ],
                    [
                        'section_key' => 'support',
                        'heading' => 'Digital transformation support',
                        'body_paragraphs' => [],
                        'display_order' => 3,
                        'is_enabled' => true,
                        'items' => [
                            'Digital maturity and readiness assessment',
                            'System, workflow and data-flow mapping',
                            'Data governance, security and integration-readiness review',
                            'Prioritised digital roadmap and implementation planning',
                            'Optimisation of existing care and business systems',
                            'Data preparation and migration support where organisations move platform',
                            'Implementation, adoption and change-management support',
                            'Training, coaching and ongoing optimisation support',
                        ],
                    ],
                    [
                        'section_key' => 'adoption',
                        'heading' => 'Technology alone does not deliver transformation',
                        'body_paragraphs' => [
                            'The value of a digital system depends on how well it is implemented, understood and used. ZIPROH provides wraparound support before, during and after implementation: helping leaders prepare, supporting teams to adopt new ways of working, monitoring benefits and resolving barriers. Ongoing support can continue as a managed optimisation service so providers gain lasting value from their investment.',
                        ],
                        'display_order' => 4,
                        'is_enabled' => true,
                        'items' => [],
                    ],
                    [
                        'section_key' => 'emerging-platform',
                        'heading' => 'The emerging ZIPROH platform — coming soon',
                        'body_paragraphs' => [
                            'ZIPROH is developing an AI-powered digital care management platform that brings core care and provider-management activity into one connected environment. It is designed to reduce avoidable administration, make risk and accountability easier to see and give leaders a clearer view of care quality, workforce performance and financial operations.',
                        ],
                        'display_order' => 5,
                        'is_enabled' => true,
                        'items' => [],
                    ],
                    [
                        'section_key' => 'platform',
                        'heading' => 'One platform for provider management',
                        'body_paragraphs' => [],
                        'display_order' => 6,
                        'is_enabled' => true,
                        'items' => [
                            'Intuitive risk management and person-centred care planning, supporting safer assessment, review and outcome-focused care',
                            'Efficient rostering with travel-time planning, continuity and suitable staff-to-service-user matching',
                            'Staff recruitment pipeline, onboarding, training records and real-time compliance monitoring',
                            'Built-in governance framework with tools for audits, safeguarding, complaints, incidents and accidents, compliments, action tracking and organisational learning',
                            'Electronic call monitoring and operational oversight to make visit delivery, exceptions and trends visible',
                            'Finance Manager supporting invoicing, payroll and reconciliation from connected operational data',
                        ],
                    ],
                    [
                        'section_key' => 'benefits',
                        'heading' => null,
                        'body_paragraphs' => [
                            'By connecting these functions, the platform is intended to reduce duplicated administration and unnecessary hand-offs, help providers use management capacity more effectively and improve visibility of costs, margins and performance. The goal is a leaner, more efficient provider operation that protects financial sustainability while supporting safe, person-centred care and outstanding outcomes.',
                            'AI is used to support administration, identify patterns and surface information that needs attention. Professional judgement, human oversight and accountability remain central to care and governance decisions.',
                            'If you already use another digital care system, ZIPROH can still help you assess whether it is delivering the value you expected and strengthen how it is configured, governed and adopted. Any recommendation to change platform will follow the evidence and your organisational needs.',
                        ],
                        'display_order' => 7,
                        'is_enabled' => true,
                        'items' => [],
                    ],
                    [
                        'section_key' => 'principle',
                        'heading' => 'Development principle',
                        'body_paragraphs' => [
                            'Digital investment should follow validated workflow, clear governance and genuine provider need. Technology supports professional judgement; it does not replace it. ZIPROH will not allow technology to run ahead of quality, data protection, professional assurance or the capacity to implement it safely.',
                        ],
                        'display_order' => 8,
                        'is_enabled' => true,
                        'items' => [],
                    ],
                ];

                foreach ($sections as $sectionData) {
                    $items = $sectionData['items'];
                    unset($sectionData['items']);

                    $section = $page->sections()->create($sectionData);
                    foreach ($items as $index => $text) {
                        $section->items()->create([
                            'text' => $text,
                            'display_order' => $index + 1,
                            'is_enabled' => true,
                        ]);
                    }
                }
            }

            PageSeo::firstOrCreate(['page_key' => 'digital-transformation'], [
                'meta_title' => $page->hero_title.' | ZIPROH',
                'meta_description' => 'Connected information, clearer oversight and practical digital transformation support for care providers.',
                'canonical_url' => '/digital-transformation',
                'robots' => 'index,follow',
                'og_title' => $page->hero_title.' | ZIPROH',
                'og_description' => 'Connected information, clearer oversight and practical digital transformation support for care providers.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);
        });
    }
}
