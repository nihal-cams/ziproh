<?php

namespace Database\Seeders;

use App\Models\PageSeo;
use App\Models\ServicePage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AcademySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = ServicePage::firstOrCreate(['page_key' => 'ziproh-academy'], [
                'hero_title' => 'ZIPROH Academy',
                'hero_image_path' => 'assets/img/hero-way.jpg',
                'hero_accessible_label' => null,
                'is_published' => true,
                'cta_heading' => 'ZIPROH Community',
                'cta_description' => 'ZIPROH Community is being developed as a membership and subscription offer: a continuing space for peer learning, practical resources, sector updates and professional development beyond individual programmes. Members will be able to access fuller ZIPROH Insights, learning opportunities and community activity through the external platform as the offer is launched.',
                'cta_button_text' => 'Join the ZIPROH Community',
                'cta_button_url' => '/join-community',
                'enquiry_button_text' => 'Courses Enquiry',
                'enquiry_button_url' => '/contact?enquiry=ziproh-academy',
            ]);

            // Seed collections only on initial creation so deleted items stay deleted.
            if ($page->wasRecentlyCreated) {
                $sections = [
                    [
                        'section_key' => 'introduction',
                        'heading' => 'Developing the people who make better care possible.',
                        'body_paragraphs' => [
                            'ZIPROH Academy is a capability institution, not a training catalogue. It helps health and social care leaders and professionals turn learning into better practice through diagnostics, practical learning, coaching, mentoring, action learning, workplace improvement and evidence of application.',
                        ],
                        'display_order' => 1,
                        'is_enabled' => true,
                        'items' => [],
                    ],
                    [
                        'section_key' => 'pathways',
                        'heading' => 'Learning pathways',
                        'body_paragraphs' => [],
                        'display_order' => 2,
                        'is_enabled' => true,
                        'items' => [
                            'Emerging Leader',
                            'Aspiring Registered Manager',
                            'Registered Manager Excellence',
                            'Senior Registered Manager',
                            'Responsible Individual',
                            'Executive Leadership',
                            'Coaching Network',
                            'Leadership Alumni and communities of practice',
                        ],
                    ],
                    [
                        'section_key' => 'workforce',
                        'heading' => 'Care learning and workforce development',
                        'body_paragraphs' => [
                            'Alongside management and leadership development, ZIPROH Academy will provide mandatory, core and specialist learning for the delivery of care, including Care Certificate-related provision. Programmes will connect knowledge, competence and workplace application so learning supports safer, more consistent practice.',
                        ],
                        'display_order' => 3,
                        'is_enabled' => true,
                        'items' => [],
                    ],
                    [
                        'section_key' => 'more-than-a-course',
                        'heading' => 'More than a course',
                        'body_paragraphs' => [
                            'A certificate records participation. Stronger care depends on what people understand, apply and sustain. ZIPROH Academy connects learning to real organisational priorities, supports reflection and accountability and helps leaders build confidence in the decisions they make.',
                        ],
                        'display_order' => 4,
                        'is_enabled' => true,
                        'items' => [],
                        'image_path' => 'assets/img/Presentation.png',
                        'image_alt' => 'Presenter showing a rising chart to an audience',
                    ],
                    [
                        'section_key' => 'courses',
                        'heading' => 'Explore Our Academy Courses',
                        'body_paragraphs' => [
                            'Select a programme to view its full details.',
                        ],
                        'display_order' => 5,
                        'is_enabled' => true,
                        'items' => [],
                    ],
                    [
                        'section_key' => 'platform-notice',
                        'heading' => null,
                        'body_paragraphs' => [
                            'ZIPROH Academy platform: the online home for our courses. Additional courses will follow.',
                        ],
                        'display_order' => 6,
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

                $courses = [
                    [
                        'title' => 'Aspiring Registered Manager Programme',
                        'tagline' => 'Confidence for the step into registered management',
                        'thumbnail_path' => 'assets/img/course-aspiring-registered-manager.jpg',
                        'thumbnail_alt' => 'Flyer for the Aspiring Registered Manager Programme',
                        'pdf_path' => 'assets/docs/aspiring-registered-manager-programme.pdf',
                        'button_text' => 'View programme details',
                        'display_order' => 1,
                        'is_enabled' => true,
                    ],
                    [
                        'title' => 'Registered Manager Excellence Programme',
                        'tagline' => 'Leadership development for stronger service performance',
                        'thumbnail_path' => 'assets/img/course-registered-manager-excellence.jpg',
                        'thumbnail_alt' => 'Flyer for the Registered Manager Excellence Programme',
                        'pdf_path' => 'assets/docs/registered-manager-excellence-programme.pdf',
                        'button_text' => 'View programme details',
                        'display_order' => 2,
                        'is_enabled' => true,
                    ],
                ];

                foreach ($courses as $course) {
                    $page->courses()->create($course);
                }
            }

            PageSeo::firstOrCreate(['page_key' => 'ziproh-academy'], [
                'meta_title' => $page->hero_title.' | ZIPROH',
                'meta_description' => 'A capability institution helping health and social care leaders and professionals turn learning into better practice.',
                'canonical_url' => '/ziproh-academy',
                'robots' => 'index,follow',
                'og_title' => $page->hero_title.' | ZIPROH',
                'og_description' => 'A capability institution helping health and social care leaders and professionals turn learning into better practice.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);
        });
    }
}
