<?php

namespace Database\Seeders;

use App\Models\PageSeo;
use App\Models\ZiprohWayFeelCard;
use App\Models\ZiprohWayJourneyStep;
use App\Models\ZiprohWayPage;
use Illuminate\Database\Seeder;

class ZiprohWaySeeder extends Seeder
{
    public function run(): void
    {
        $page = ZiprohWayPage::firstOrCreate(['page_key' => 'the-ziproh-way'], [
            'hero_title' => 'The ZIPROH Way',
            'hero_image_path' => 'assets/img/hero-way.jpg',
            'hero_accessible_label' => 'The ZIPROH Way background image',
            'intro_heading' => 'From clarity to confidence and lasting capability.',
            'intro_paragraph_1' => 'Every provider is different, but the need for clarity, action and sustainable improvement is universal. The ZIPROH Way is how we work alongside organisations: understanding before prescribing, connecting evidence to action and building the capability to sustain progress.',
            'intro_paragraph_2' => 'We do not begin with a generic solution. We listen to leaders, staff and where appropriate the people receiving care and support. We examine the evidence, observe how systems work in practice and understand the pressures around the service. We then bring the right expertise around the priorities that matter, working with teams to make change practical, owned and visible.',
            'journey_heading' => 'The client journey',
            'journey_description' => 'A simple progression: clarity about the real position; confidence to act on the right priorities; and capability to make improvement last.',
            'feel_heading' => 'What it feels like to work with ZIPROH',
            'cta_heading' => 'Talk to us about where your organisation stands today',
            'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight.',
            'cta_button_text' => 'Talk to ZIPROH about your organisation',
            'cta_button_url' => '/contact',
            'is_published' => true,
        ]);

        if (blank($page->hero_accessible_label)) {
            $page->hero_accessible_label = 'The ZIPROH Way background image';
            $page->save();
        }


        $steps = [
            ['Phase 01', 'Understand your needs', 'We listen to your concerns, priorities and ambitions.'],
            ['Phase 02', 'Build clarity', 'We help you understand your strengths and where support is needed.'],
            ['Phase 03', 'Set direction', 'We agree clear priorities and meaningful outcomes.'],
            ['Phase 04', 'Work together', 'Our experts support your team to make practical improvements.'],
            ['Phase 05', 'Make progress last', 'We help build lasting capability and confidence.'],
            ['Phase 06', 'Review and move forward', 'We assess progress and support your next steps.'],
            ['Phase 07', 'Grow responsibly', 'We help you pursue new opportunities while protecting care quality.'],
        ];
        foreach ($steps as $index => [$phase, $title, $description]) {
            ZiprohWayJourneyStep::firstOrCreate(
                ['ziproh_way_page_id' => $page->id, 'display_order' => $index + 1],
                ['phase_label' => $phase, 'title' => $title, 'description' => $description, 'is_enabled' => true],
            );
        }

        $cards = [
            ['01-listening.png', 'You are listened to before conclusions are drawn.'],
            ['02-evidence-checklist.png', 'Findings are grounded in evidence and professional judgement.'],
            ['03-team.png', 'We do not diagnose a problem and walk away; an assigned ZIPROH team works with you to deliver the improvement.'],
            ['04-constructive-feedback.png', 'Challenge is clear, constructive and connected to practical action.'],
            ['05-continuous-support.png', 'Support continues through implementation, embedding and review, proportionate to your organisation’s needs.'],
            ['06-capability-check.png', 'Your people are involved so confidence and capability remain after the assignment ends.'],
            ['07-progress-chart.png', 'Progress is evidenced through changes in practice, oversight and outcomes—not simply completed documents.'],
        ];
        foreach ($cards as $index => [$image, $description]) {
            ZiprohWayFeelCard::firstOrCreate(
                ['ziproh_way_page_id' => $page->id, 'display_order' => $index + 1],
                ['image_path' => 'assets/img/'.$image, 'image_alt' => '', 'description' => $description, 'is_enabled' => true],
            );
        }

        PageSeo::firstOrCreate(['page_key' => 'the-ziproh-way'], [
            'canonical_url' => '/the-ziproh-way',
            'meta_title' => 'The ZIPROH Way | ZIPROH',
            'meta_description' => 'From clarity to confidence and lasting capability – how ZIPROH works alongside provider organisations.',
            'robots' => 'index,follow',
            'og_title' => 'The ZIPROH Way | ZIPROH',
            'og_description' => 'From clarity to confidence and lasting capability – how ZIPROH works alongside provider organisations.',
            'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
        ]);
    }
}
