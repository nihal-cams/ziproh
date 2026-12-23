<?php

namespace Database\Seeders;

use App\Models\OfferPage;
use App\Models\PageSeo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OfferSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = OfferPage::firstOrCreate(['page_key' => 'the-ziproh-offer'], [
                'hero_title' => 'The ZIPROH Offer',
                'hero_image_path' => 'assets/img/hero-offer.jpg',
                'hero_accessible_label' => null,
                'intro_heading' => 'Complete support. One purpose. Better care.',
                'intro_paragraph_1' => 'Providers do not experience quality, workforce, policy, governance and technology as separate problems. A weakness in one area often affects another. The ZIPROH Offer brings four connected forms of support into one provider-management model, with Quality & Compliance anchoring assurance and the other offers building the capability and continuity needed to sustain change.',
                'intro_paragraph_2' => 'You may first come to ZIPROH for a mock inspection, leadership programme, policy resource or digital system. Wherever the relationship begins, we consider the wider context and help connect support around your priorities.',
                'hub_title' => 'Providers',
                'hub_description' => "Better care\ntogether",
                'connection_heading' => 'How the offer connects',
                'connection_paragraph' => 'Quality & Compliance can reveal a leadership, policy or information gap. Academy learning can strengthen the people responsible for change. The Compliance Centre can provide the controlled resources that turn expectations into consistent practice. Digital Transformation can make care, actions, workforce compliance and governance easier to see. Each offer strengthens the others around one provider and one purpose: better care.',
                'logic_heading' => 'Operating logic',
                'logic_paragraph' => 'Assure the true position. Improve what matters. Build the people and systems that sustain progress. Use digital and data to strengthen visibility, workflow and learning. Grow only from reliable foundations.',
                'cta_heading' => 'Talk to us about where your organisation stands today',
                'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                'cta_button_text' => 'Contact ZIPROH',
                'cta_button_url' => '/contact',
                'is_published' => true,
            ]);

            // Seed collections only on initial creation so deleted items stay deleted.
            if ($page->wasRecentlyCreated) {
                $cards = [
                    [
                        'card_key' => 'quality-compliance',
                        'title' => "ZIPROH\nQuality & Compliance",
                        'tagline' => 'Know where you stand. Know what to do next.',
                        'description' => 'Independent quality assurance, regulatory readiness, governance review and improvement support. We help providers understand their position, prioritise risk, respond to concerns and strengthen evidence and accountability.',
                        'button_text' => 'Explore Quality & Compliance',
                        'button_url' => '/quality-compliance',
                        'display_order' => 1,
                    ],
                    [
                        'card_key' => 'ziproh-academy',
                        'title' => 'ZIPROH Academy',
                        'tagline' => 'Developing the people who make better care possible.',
                        'description' => 'Practical learning, coaching and workplace application for leaders and care professionals. The focus is competence, confidence and improvement in practice—not certificates in isolation.',
                        'button_text' => 'Explore ZIPROH Academy',
                        'button_url' => '/ziproh-academy',
                        'display_order' => 2,
                    ],
                    [
                        'card_key' => 'compliance-centre',
                        'title' => "ZIPROH\nCompliance Centre",
                        'tagline' => 'Compliance that works in practice.',
                        'description' => 'Controlled policies, procedures, templates and governance resources designed for regulated care. We help organisations keep information current, accessible, understood and connected to everyday practice.',
                        'button_text' => 'Explore the ZIPROH Compliance Centre',
                        'button_url' => '/compliance-centre',
                        'display_order' => 3,
                    ],
                    [
                        'card_key' => 'digital-transformation',
                        'title' => "ZIPROH\nDigital Transformation",
                        'tagline' => 'Connected information. Clearer oversight. Better care.',
                        'description' => 'Practical digital transformation support, including a digital care management system, designed to connect care, workforce, quality and governance information. The aim is safer decisions, earlier visibility of risk and clearer provider oversight.',
                        'button_text' => 'Explore Digital Transformation',
                        'button_url' => '/digital-transformation',
                        'display_order' => 4,
                    ],
                ];

                foreach ($cards as $card) {
                    $page->cards()->create($card);
                }
            }

            PageSeo::firstOrCreate(['page_key' => 'the-ziproh-offer'], [
                'meta_title' => $page->hero_title.' | ZIPROH',
                'meta_description' => 'Complete support. One purpose. Better care. Four connected forms of support brought together into one provider-management model.',
                'canonical_url' => '/the-ziproh-offer',
                'robots' => 'index,follow',
                'og_title' => $page->hero_title.' | ZIPROH',
                'og_description' => 'Complete support. One purpose. Better care. Four connected forms of support brought together into one provider-management model.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);
        });
    }
}
