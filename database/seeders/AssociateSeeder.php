<?php

namespace Database\Seeders;

use App\Models\ContactCareerPage;
use App\Models\PageSeo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class AssociateSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = ContactCareerPage::firstOrCreate(['page_key' => 'become-associate'], [
                'hero_title' => 'Become a ZIPROH Associate',
                'hero_accessible_label' => 'Become a ZIPROH Associate',
                'hero_image_path' => 'assets/img/hero-team.jpg',
                'copy' => [
                    'intro_heading' => 'Bring your expertise. Work flexibly. Deliver to one ZIPROH standard.',
                    'intro_description' => 'The ZIPROH Associate Programme gives experienced health and social care professionals the opportunity to contribute to client assignments through a structured, quality-assured network. Associates extend ZIPROH’s capacity; they do not dilute its standard. Opportunities are flexible and assignment-based rather than standard full-time roles.',
                    'intro_paragraph_2' => 'Associates may support quality and compliance reviews, mock inspections, service improvement, governance, leadership development, investigations, learning, strategy or other specialist work aligned to their experience. Deployment is based on verified competence, availability, client need and ZIPROH quality assurance—not simply speed of recruitment.',
                    'journey_heading' => 'The associate journey',
                    'assurance_note' => 'Every associate works within a defined scope, approved tools and central quality-assurance arrangements. Final authority for the ZIPROH brand, client commitment and release of assured work remains with ZIPROH.',
                    'form_heading' => 'Apply to the Associate Programme',
                    'form_description' => 'Please provide your details below. We will review your application against current and emerging assignment opportunities.',
                    'success_message' => 'Thank you. Your associate application has been received and will be reviewed against current and emerging assignment opportunities.',
                ],
            ]);
            if (! $page->wasRecentlyCreated) {
                $page->copy = Arr::except($page->copy, [
                    'submit_button', 'full_name_label', 'email_label', 'phone_label',
                    'coverage_label', 'background_label', 'experience_label', 'registration_label',
                    'regulated_experience_label', 'specialisms_label', 'mock_experience_label', 'dbs_label',
                    'insurance_label', 'availability_label', 'expertise_label', 'linkedin_label',
                    'cv_label', 'supporting_documents_label', 'consent_label', 'conflict_statement',
                    'conflict_label',
                ]);
                $copy = $page->copy;
                $ordered = [];
                foreach ($copy as $field => $value) {
                    if ($field === 'assurance_note') {
                        continue;
                    }
                    $ordered[$field] = $value;
                    if ($field === 'journey_heading') {
                        $ordered['assurance_note'] = $copy['assurance_note'];
                    }
                }
                $page->copy = $ordered;
                if ($page->isDirty('copy')) {
                    $page->save();
                }
                $page->sections()->whereIn('label', ['Hero', 'Introduction', 'Journey and application form'])->delete();

                return;
            }
            PageSeo::firstOrCreate(['page_key' => $page->page_key], ['meta_title' => 'Become a ZIPROH Associate | Specialist Opportunities', 'meta_description' => 'Join the ZIPROH Associate Programme for flexible, assignment-based opportunities supporting quality, compliance and improvement in health and social care.', 'canonical_url' => '/become-associate', 'robots' => 'index,follow', 'og_title' => 'Become a ZIPROH Associate | Specialist Opportunities', 'og_description' => 'Join the ZIPROH Associate Programme for flexible, assignment-based opportunities supporting quality, compliance and improvement in health and social care.', 'og_image_path' => 'assets/img/ziproh-shared-og.jpg']);
            foreach ([
                [
                    'title' => 'Application and competency information',
                ],
                [
                    'title' => 'Initial screening against experience and specialist areas',
                ],
                [
                    'title' => 'Structured interview or technical assessment where required',
                ],
                [
                    'title' => 'References, compliance checks and contractual requirements',
                ],
                [
                    'title' => 'ZIPROH induction and introduction to The ZIPROH Way',
                ],
                [
                    'title' => 'Competence mapping, shadowing or supervised work',
                ],
                [
                    'title' => 'Sign-off for suitable assignments',
                ],
                [
                    'title' => 'Ongoing quality review, CPD and development',
                ],
            ] as $order => $record) {
                $page->items()->create($record + ['display_order' => $order + 1]);
            }
        });
    }
}
