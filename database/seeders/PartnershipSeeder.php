<?php

namespace Database\Seeders;

use App\Models\ContactCareerPage;
use App\Models\PageSeo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class PartnershipSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = ContactCareerPage::firstOrCreate(['page_key' => 'partner-with-ziproh'], [
                'hero_title' => 'Partner with ZIPROH',
                'hero_accessible_label' => 'Partner with ZIPROH',
                'hero_image_path' => 'assets/img/hero-team.jpg',
                'copy' => [
                    'intro_heading' => 'Collaborate with ZIPROH to strengthen care.',
                    'intro_description' => 'Choose this route if your organisation would like to collaborate with ZIPROH, contribute complementary expertise, support a social-value initiative or explore a strategic delivery partnership.',
                    'partnerships_heading' => 'Ways to partner',
                    'form_heading' => 'Discuss a partnership',
                    'form_description' => 'Share a few details and we will respond to the right person.',
                    'cta_heading' => 'Not sure which route is right?',
                    'cta_description' => 'Tell us what is happening in your organisation and we will direct you to the right ZIPROH team.',
                    'cta_url' => '/contact',
                    'cta_button' => 'Contact ZIPROH',
                    'success_message' => 'Thank you. Your partnership enquiry has been received and will be reviewed by the ZIPROH team.',
                ],
            ]);
            if (! $page->wasRecentlyCreated) {
                // Retire only settings whose text and visibility are now fixed in the public view.
                $page->copy = Arr::except($page->copy, [
                    'submit_button', 'name_label', 'email_label', 'phone_label', 'organisation_label',
                    'role_label', 'partnership_type_label', 'message_label', 'consent_label',
                ]);
                if ($page->isDirty('copy')) {
                    $page->save();
                }
                $page->sections()->whereIn('label', ['Hero', 'Introduction', 'Partnerships and form', 'Contact CTA'])->delete();

                return;
            }
            PageSeo::firstOrCreate(['page_key' => $page->page_key], ['meta_title' => 'Partner with ZIPROH | ZIPROH', 'meta_description' => 'Explore partnerships with ZIPROH to share expertise, support social-value initiatives and strengthen health and social care through collaboration.', 'canonical_url' => '/partner-with-ziproh', 'robots' => 'index,follow', 'og_title' => 'Partner with ZIPROH | ZIPROH', 'og_description' => 'Explore partnerships with ZIPROH to share expertise, support social-value initiatives and strengthen health and social care through collaboration.', 'og_image_path' => 'assets/img/ziproh-shared-og.jpg']);
            foreach ([
                [
                    'title' => 'Complementary expertise that strengthens provider support',
                ],
                [
                    'title' => 'Social-value initiatives that serve stronger communities',
                ],
                [
                    'title' => 'Strategic delivery partnerships built on shared standards',
                ],
                [
                    'title' => 'One quality-assured approach to joint work',
                ],
            ] as $order => $record) {
                $page->items()->create($record + ['display_order' => $order + 1]);
            }
        });
    }
}
