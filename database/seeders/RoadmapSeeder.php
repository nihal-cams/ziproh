<?php

namespace Database\Seeders;

use App\Models\PageSeo;
use App\Models\RoadmapPage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoadmapSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = RoadmapPage::firstOrCreate(['page_key' => 'our-roadmap'], [
                'hero_title' => 'Our Roadmap',
                'hero_image_path' => 'assets/img/hero-way.jpg',
                'hero_accessible_label' => null,
                'intro_link_text' => 'The ZIPROH Way',
                'intro_link_url' => '/the-ziproh-way',
                'intro_heading' => 'Where we are and where we are heading.',
                'intro_description' => 'Our roadmap shows what we are working on now, what comes next and what we plan for the future. Timeframes are indicative and may change.',
                'cta_heading' => 'Help shape what we build next',
                'cta_description' => 'Tell us what would make the biggest difference to your organisation. Your priorities inform our roadmap.',
                'cta_button_text' => 'Talk to ZIPROH',
                'cta_button_url' => '/contact',
                'is_published' => true,
            ]);

            // Seed collections only on initial creation so deleted items stay deleted.
            if ($page->wasRecentlyCreated) {
                $stages = [
                    ['in-progress', 'In Progress', null, [
                        [null, 'Quality and compliance support.'],
                        ['ZIPROH Academy:', 'RM Aspiring and RM Excellence programmes.'],
                    ]],
                    ['up-next', 'Up Next', 'Within three months', [
                        [null, 'Digital Care Management System.'],
                        [null, 'ZIPROH Compliance Centre (Launching before Christmas 2026).'],
                        [null, 'ZIPROH Academy platform and additional courses, including Care Coordinator Training.'],
                        ['ZIPROH E-Learning:', 'Care Certificate, mandatory training and complex care training, with face-to-face delivery also available.'],
                    ]],
                    ['future', 'Future', 'Six to twelve months', [
                        ['ZIPROH Digital Transformation:', 'a comprehensive, integrated offer bringing together support, systems and services for health and social care providers.'],
                    ]],
                ];
                foreach ($stages as $index => [$key, $title, $timeframe, $items]) {
                    $stage = $page->stages()->create([
                        'stage_key' => $key, 'title' => $title,
                        'timeframe' => $timeframe, 'display_order' => $index + 1,
                    ]);
                    foreach ($items as $position => [$lead, $description]) {
                        $stage->items()->create([
                            'lead_text' => $lead, 'description' => $description,
                            'display_order' => $position + 1, 'is_enabled' => true,
                        ]);
                    }
                }
            }

            PageSeo::firstOrCreate(['page_key' => 'our-roadmap'], [
                'canonical_url' => '/our-roadmap',
                'meta_title' => 'Our Roadmap | ZIPROH',
                'meta_description' => 'Where ZIPROH is today and where we are heading next – our roadmap across Quality & Compliance, Academy, Compliance Centre and Digital Transformation.',
                'robots' => 'index,follow',
                'og_title' => 'Our Roadmap | ZIPROH',
                'og_description' => 'Where ZIPROH is today and where we are heading next – our roadmap across Quality & Compliance, Academy, Compliance Centre and Digital Transformation.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);
        });
    }
}
