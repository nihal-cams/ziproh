<?php

namespace Database\Seeders;

use App\Models\ContactCareerPage;
use App\Models\PageSeo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CareerApplicationSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = ContactCareerPage::firstOrCreate(['page_key' => 'career-application'], [
                'hero_title' => 'Careers at ZIPROH',
                'hero_accessible_label' => 'Careers at ZIPROH',
                'hero_image_path' => 'assets/img/hero-team.jpg',
                'copy' => [
                    'intro_heading' => 'Do meaningful work with a team committed to stronger organisations and better care.',
                    'intro_description' => 'Tell us about your experience and interests. We will review your application against current and emerging opportunities and contact you where your experience aligns with a role.',
                    'form_guidance' => 'Applications are reviewed against current and emerging opportunities across ZIPROH.',
                    'form_heading' => 'Submit Your Application',
                    'success_message' => 'Thank you. Your application has been received and will be reviewed against current and emerging opportunities.',
                ],
            ]);
            if (! $page->wasRecentlyCreated) {
                $page->copy = Arr::except($page->copy, [
                    'submit_button', 'full_name_label', 'email_label', 'phone_label',
                    'town_label', 'area_label', 'employer_label', 'registration_label',
                    'motivation_label', 'linkedin_label', 'cv_label', 'supporting_documents_label',
                    'consent_label',
                ]);
                if ($page->isDirty('copy')) {
                    $page->save();
                }
                $page->sections()->whereIn('label', ['Hero', 'Introduction', 'Application form'])->delete();

                return;
            }
            PageSeo::firstOrCreate(['page_key' => $page->page_key], ['meta_title' => 'Career Application | Apply to ZIPROH', 'meta_description' => 'Apply for current and emerging ZIPROH opportunities. Share your experience, interests and CV so our team can review your suitability for available roles.', 'canonical_url' => '/career-application', 'robots' => 'index,follow', 'og_title' => 'Career Application | Apply to ZIPROH', 'og_description' => 'Apply for current and emerging ZIPROH opportunities. Share your experience, interests and CV so our team can review your suitability for available roles.', 'og_image_path' => 'assets/img/ziproh-shared-og.jpg']);
        });
    }
}
