<?php

namespace Database\Seeders;

use App\Models\PageSeo;
use App\Models\ServicePage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComplianceCentreSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = ServicePage::firstOrCreate(['page_key' => 'compliance-centre'], [
                'hero_title' => 'ZIPROH Compliance Centre',
                'hero_image_path' => 'assets/img/hero-qc.jpg',
                'hero_accessible_label' => null,
                'is_published' => true,
                'cta_heading' => 'Talk to us about where your organisation stands today',
                'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                'cta_button_text' => 'Contact ZIPROH',
                'cta_button_url' => '/contact',
                'enquiry_button_text' => 'Register your interest',
                'enquiry_button_url' => '/contact?enquiry=compliance-centre',
            ]);

            // Seed collections only on initial creation so deleted items stay deleted.
            if ($page->wasRecentlyCreated) {
                $sections = [
                    [
                        'section_key' => 'introduction',
                        'heading' => 'Compliance that works in practice.',
                        'body_paragraphs' => [
                            'The ZIPROH Compliance Centre is a managed compliance service, not merely a document library. It brings together controlled policies, standards, templates, action tracking and management support so providers can keep requirements current, visible and connected to everyday practice.',
                        ],
                        'display_order' => 1,
                        'is_enabled' => true,
                        'items' => [],
                    ],
                    [
                        'section_key' => 'access',
                        'heading' => 'What providers can access',
                        'body_paragraphs' => [],
                        'display_order' => 2,
                        'is_enabled' => true,
                        'items' => [
                            'Current policies, standards and controlled templates',
                            'Controlled updates, review cycles and version history',
                            'Governance templates, manager resources and briefings',
                            'Implementation support and action tracking',
                            'Scheduled review and exception support',
                            'Accessible formats and translated resources where available',
                        ],
                    ],
                    [
                        'section_key' => 'practice',
                        'heading' => 'From document to practice',
                        'body_paragraphs' => [
                            'A policy has limited value if people cannot find it, understand it or evidence how it shapes practice. The Compliance Centre helps providers create a clearer line between requirements, operational guidance, staff responsibilities and governance assurance.',
                        ],
                        'display_order' => 3,
                        'is_enabled' => true,
                        'items' => [],
                    ],
                    [
                        'section_key' => 'launch-notice',
                        'heading' => null,
                        'body_paragraphs' => [
                            'Launching before Christmas 2026.',
                        ],
                        'display_order' => 4,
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

            PageSeo::firstOrCreate(['page_key' => 'compliance-centre'], [
                'meta_title' => $page->hero_title.' | ZIPROH',
                'meta_description' => 'A managed compliance service bringing controlled policies, standards, templates, action tracking and management support together.',
                'meta_keywords' => 'domiciliary care policies and procedures, care home policies and procedures',
                'canonical_url' => '/compliance-centre',
                'robots' => 'index,follow',
                'og_title' => $page->hero_title.' | ZIPROH',
                'og_description' => 'A managed compliance service bringing controlled policies, standards, templates, action tracking and management support together.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);
        });
    }
}
