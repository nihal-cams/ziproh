<?php

namespace Database\Seeders;

use App\Models\PageSeo;
use App\Models\ServicePage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QualityComplianceSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = ServicePage::firstOrCreate(['page_key' => 'quality-compliance'], [
                'hero_title' => 'Quality & Compliance',
                'hero_image_path' => 'assets/img/hero-qc.jpg',
                'hero_accessible_label' => null,
                'is_published' => true,
                'cta_heading' => 'Talk to us about where your organisation stands today',
                'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                'cta_button_text' => 'Contact ZIPROH',
                'cta_button_url' => '/contact',
                'enquiry_button_text' => 'Book a Quality & Compliance conversation',
                'enquiry_button_url' => '/contact?enquiry=quality-compliance',
            ]);

            // Seed collections only on initial creation so deleted items stay deleted.
            if ($page->wasRecentlyCreated) {
                $sections = [
                    [
                        'section_key' => 'introduction',
                        'heading' => 'Know where you stand. Know what to do next.',
                        'body_paragraphs' => [
                            'ZIPROH Quality & Compliance provides independent, evidence-led assurance, improvement and turnaround support for regulated health and social care providers. We go beyond identifying gaps. Our specialists work alongside provider teams to understand risk, agree clear deliverables, prioritise action, strengthen governance and implement the changes needed to achieve sustainable improvement.',
                        ],
                        'display_order' => 1,
                        'is_enabled' => true,
                        'items' => [],
                    ],
                    [
                        'section_key' => 'support',
                        'heading' => 'How we can support you',
                        'body_paragraphs' => [],
                        'display_order' => 2,
                        'is_enabled' => true,
                        'items' => [
                            'Mock inspections and regulatory readiness reviews',
                            'Quality, compliance and governance audits',
                            'Service improvement plans and implementation assurance',
                            'Turnaround, recovery and urgent improvement support',
                            'Defined ZIPROH turnaround teams deployed against agreed roles, responsibilities, deliverables and timeframes',
                            'Hands-on implementation support, workforce coaching and evidence testing until improvement is embedded',
                            'Safeguarding, complaints, incidents and investigation governance',
                            'Provider concern and regulatory response preparation',
                            'We agree the priorities, responsibilities and timescales with you at the outset. You receive clear findings, practical actions and support to put changes into practice. We then review progress with your team and help build the confidence and capability to sustain improvements after our support ends',
                            'Commissioner, board and stakeholder assurance',
                            'Policy, documentation and evidence review',
                            'Registration and regulatory application support',
                            'Crisis Management and Enforcement Support',
                            'Interim management support',
                        ],
                    ],
                    [
                        'section_key' => 'turnaround',
                        'heading' => 'Turnaround and recovery - a ZIPROH team alongside yours',
                        'body_paragraphs' => [
                            'When a service needs urgent recovery, ZIPROH can deploy an experienced turnaround team to work directly with the provider leadership and operational team for a defined period. The assignment is built around clear outcomes, accountable owners, agreed responsibilities and measurable timescales. Support can include stabilising immediate risk, rebuilding governance, redesigning risk and care documentation, strengthening safeguarding and complaints processes, supporting recruitment, refreshing core knowledge, delivering targeted training and coaching managers to sustain the improvements. Our aim is not to create dependency; it is to leave the provider with stronger people, systems and confidence to continue improving after ZIPROH steps away.',
                        ],
                        'display_order' => 3,
                        'is_enabled' => true,
                        'items' => [],
                        'image_path' => 'assets/img/Building.png',
                        'image_alt' => 'Colleagues building a wall of blocks together',
                    ],
                    [
                        'section_key' => 'expectations',
                        'heading' => 'What you can expect',
                        'body_paragraphs' => [
                            'We start with evidence, not assumptions. We triangulate records, practice, feedback and governance information to understand the real position. Each assignment has defined deliverables, roles, responsibilities, owners and timescales. Where implementation is required, ZIPROH works alongside the provider team to turn findings into action, test progress and evidence whether the change is becoming embedded.',
                            'Where improvement support is required, we can continue alongside the organisation to translate findings into action, strengthen ownership and test whether change is becoming embedded.',
                        ],
                        'display_order' => 4,
                        'is_enabled' => true,
                        'items' => [],
                    ],
                    [
                        'section_key' => 'outcomes',
                        'heading' => 'Provider outcomes',
                        'body_paragraphs' => [],
                        'display_order' => 5,
                        'is_enabled' => true,
                        'items' => [
                            'A clearer understanding of risk and performance',
                            'Prioritised, practical improvement actions',
                            'Stronger governance and accountability',
                            'Better evidence for regulators and commissioners',
                            'More confident leaders and teams',
                            'Stronger reputation and assurance that has been earned through evidence',
                            'Greater readiness for business development and responsible growth',
                            'Improvement that is more likely to be sustained',
                        ],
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

            PageSeo::firstOrCreate(['page_key' => 'quality-compliance'], [
                'meta_title' => $page->hero_title.' | ZIPROH',
                'meta_description' => 'Independent, evidence-led assurance, improvement and turnaround support for regulated health and social care providers.',
                'meta_keywords' => 'CQC consultancy, CQC mock inspections, CQC registration support',
                'canonical_url' => '/quality-compliance',
                'robots' => 'index,follow',
                'og_title' => $page->hero_title.' | ZIPROH',
                'og_description' => 'Independent, evidence-led assurance, improvement and turnaround support for regulated health and social care providers.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);
        });
    }
}
