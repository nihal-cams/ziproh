<?php

namespace Database\Seeders;

use App\Models\ContactCareerPage;
use App\Models\PageSeo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = ContactCareerPage::firstOrCreate(['page_key' => 'join-community'], [
                'hero_title' => 'Join the ZIPROH Community',
                'hero_accessible_label' => 'Join the ZIPROH Community',
                'hero_image_path' => 'assets/img/hero-team.jpg',
                'copy' => [
                    'intro_heading' => 'Connect with peers. Learn from practice. Grow with confidence.',
                    'intro_description' => 'ZIPROH Community is our developing membership community for peer connection, practical resources, sector insight and continuing professional development.',
                    'benefits_heading' => 'What membership offers',
                    'form_heading' => 'Join the ZIPROH Community',
                    'form_description' => 'Tell us a little about you and your organisation.',
                    'cta_heading' => 'Not sure which route is right?',
                    'cta_description' => 'Tell us what is happening in your organisation and we will direct you to the right ZIPROH team.',
                    'cta_url' => '/contact',
                    'cta_button' => 'Contact ZIPROH',
                    'success_message' => 'Thank you. Your interest in ZIPROH Community has been received and we will be in touch with next steps.',
                ],
            ]);
            if (! $page->wasRecentlyCreated) {
                // Retire only settings whose text and visibility are now fixed in the public view.
                $page->copy = Arr::except($page->copy, [
                    'submit_button', 'name_label', 'email_label', 'organisation_label',
                    'role_label', 'org_type_label', 'interest_label', 'consent_label',
                ]);
                if ($page->isDirty('copy')) {
                    $page->save();
                }
                $page->sections()->whereIn('label', ['Hero', 'Introduction', 'Membership and form', 'Contact CTA'])->delete();

                return;
            }
            PageSeo::firstOrCreate(['page_key' => $page->page_key], ['meta_title' => 'Join the ZIPROH Community | ZIPROH', 'meta_description' => 'Join the ZIPROH Community for peer connections, practical resources, sector insights and continuing professional development in health and social care.', 'canonical_url' => '/join-community', 'robots' => 'index,follow', 'og_title' => 'Join the ZIPROH Community | ZIPROH', 'og_description' => 'Join the ZIPROH Community for peer connections, practical resources, sector insights and continuing professional development in health and social care.', 'og_image_path' => 'assets/img/ziproh-shared-og.jpg']);
            foreach ([
                [
                    'title' => 'Peer connection with provider leaders and managers',
                ],
                [
                    'title' => 'Practical resources designed for use in regulated care',
                ],
                [
                    'title' => 'Sector insight and full access to ZIPROH Insights',
                ],
                [
                    'title' => 'Continuing professional development opportunities',
                ],
            ] as $order => $record) {
                $page->items()->create($record + ['display_order' => $order + 1]);
            }
        });
    }
}
