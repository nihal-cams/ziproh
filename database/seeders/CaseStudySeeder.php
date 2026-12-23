<?php

namespace Database\Seeders;

use App\Models\CaseStudyPage;
use App\Models\HomeCaseStudy;
use App\Models\PageSeo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CaseStudySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = CaseStudyPage::firstOrCreate(['page_key' => 'case-studies'], [
                'hero_title' => 'Experience and case studies',
                'hero_image_path' => 'assets/img/hero-case.jpg',
                'hero_accessible_label' => 'Experience and case studies',
                'intro_heading' => 'Experience that delivers results',
                'intro_description' => 'The strongest evidence of ZIPROH’s value is the outcome of the work. Our case studies show the position we found, the intervention delivered with the provider and the verified change achieved.',
                'expand_summary_label' => 'Expand Summary',
                'collapse_summary_label' => 'Collapse Summary',
                'read_more_label' => 'Read the full case study',
                'cta_heading' => 'Talk to us about where your organisation stands today',
                'cta_description' => 'Whether you need assurance, improvement, leadership development, stronger compliance systems or a more connected digital approach, start with a conversation. We will help you identify the support that fits your organisation and priorities.',
                'cta_button_text' => 'Talk to ZIPROH about your organisation',
                'cta_button_url' => '/contact',
            ]);
            if (! $page->wasRecentlyCreated) {
                return;
            }

            PageSeo::firstOrCreate(['page_key' => $page->page_key], [
                'canonical_url' => '/case-studies',
                'meta_title' => 'Experience and Case Studies | ZIPROH',
                'meta_description' => 'Explore ZIPROH case studies in service turnaround, CQC registration, safeguarding, complex care growth and inspection readiness.',
                'robots' => 'index,follow',
                'og_title' => 'Experience and Case Studies | ZIPROH',
                'og_description' => 'Explore ZIPROH case studies in service turnaround, CQC registration, safeguarding, complex care growth and inspection readiness.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);

            $seoDefaults = [
                'case-study-service-turnaround' => [
                    'meta_title' => 'From Inadequate to Good: Service Turnaround | ZIPROH',
                    'meta_description' => 'Discover how ZIPROH supported a care service to lift eight regulatory breaches and improve from Inadequate to Good within six months.',
                ],
                'case-study-cqc-registration' => [
                    'meta_title' => 'From Application to CQC Registered Provider | ZIPROH',
                ],
                'case-study-safeguarding-assurance' => [
                    'meta_title' => 'Safeguarding Assurance: From Red Flag to Reassurance | ZIPROH',
                ],
                'case-study-complex-care-growth' => [
                    'meta_title' => 'Complex Care Growth: From Registration to Contract | ZIPROH',
                ],
                'case-study-inspection-readiness' => [
                    'meta_title' => 'Inspection Readiness: From Concern to Confidence | ZIPROH',
                ],
            ];

            foreach ([
                [
                    'page_key' => 'case-study-service-turnaround',
                    'slug' => 'service-turnaround',
                    'listing_anchor' => 'case-1',
                    'title' => 'From Inadequate to Good',
                    'category_label' => 'Service Turnaround',
                    'summary' => 'A whole-service turnaround focused on service user risk management, person-centred care planning, documentation, workforce capability, governance, leadership oversight and stakeholder confidence.',
                    'image_path' => 'assets/img/case-1.jpg',
                    'highlights' => [
                        ['icon_key' => 'check', 'text' => '8 breaches lifted'],
                        ['icon_key' => 'trend', 'text' => 'Inadequate to Good'],
                        ['icon_key' => 'clock', 'text' => 'Reinspection within 6 months'],
                    ],
                    'back_link_text' => 'Back to case studies',
                    'back_link_url' => '/case-studies',
                    'position_heading' => 'The position we found',
                    'position_description' => 'The service had been rated Inadequate with multiple regulatory breaches. Leaders needed an honest view of the position and a credible route to recovery.',
                    'action_heading' => 'The action we took with the organisation',
                    'action_description' => 'A defined ZIPROH turnaround team worked alongside the provider leadership team against agreed roles, deliverables and timescales. Work covered service user risk management, person-centred care planning, documentation, workforce capability, governance, leadership oversight and stakeholder confidence.',
                    'outcome_heading' => 'The verified outcome',
                    'outcome_description' => 'Eight breaches were lifted and the service moved from Inadequate to Good, with reinspection within six months. The provider retained the systems, skills and confidence to sustain improvement.',
                    'challenge_heading' => 'Facing a similar challenge?',
                    'challenge_description' => 'Start with an honest, evidence-led conversation about where your organisation stands today.',
                    'challenge_button_text' => 'Talk to ZIPROH about your organisation',
                    'challenge_button_url' => '/contact',
                    'cta_heading' => 'Talk to us about where your organisation stands today',
                    'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                    'cta_button_text' => 'Contact ZIPROH',
                    'cta_button_url' => '/contact',
                    'display_order' => 1,
                ],
                [
                    'page_key' => 'case-study-cqc-registration',
                    'slug' => 'cqc-registration',
                    'listing_anchor' => 'case-2',
                    'title' => 'From Application to Registered Provider',
                    'category_label' => 'CQC Registration',
                    'summary' => 'End-to-end support to establish the people, systems, documentation and governance required for regulated care.',
                    'image_path' => 'assets/img/case-2.jpg',
                    'highlights' => [
                        ['icon_key' => 'check', 'text' => 'Successful registration'],
                        ['icon_key' => 'shield', 'text' => 'Strong foundations'],
                        ['icon_key' => 'star', 'text' => 'Ongoing inspection readiness'],
                    ],
                    'back_link_text' => 'Back to case studies',
                    'back_link_url' => '/case-studies',
                    'position_heading' => 'The position we found',
                    'position_description' => 'A new provider needed to prepare a credible application and demonstrate that its people, systems and governance were ready for regulated care.',
                    'action_heading' => 'The action we took with the organisation',
                    'action_description' => 'ZIPROH supported the provider from application through to registration, helping to establish the governance framework, controlled documentation, workforce arrangements and evidence required by the regulator.',
                    'outcome_heading' => 'The verified outcome',
                    'outcome_description' => 'The provider achieved registration and began delivering care with strong foundations in place and a clear approach to ongoing inspection readiness.',
                    'challenge_heading' => 'Facing a similar challenge?',
                    'challenge_description' => 'Start with an honest, evidence-led conversation about where your organisation stands today.',
                    'challenge_button_text' => 'Talk to ZIPROH about your organisation',
                    'challenge_button_url' => '/contact',
                    'cta_heading' => 'Talk to us about where your organisation stands today',
                    'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                    'cta_button_text' => 'Contact ZIPROH',
                    'cta_button_url' => '/contact',
                    'display_order' => 2,
                ],
                [
                    'page_key' => 'case-study-safeguarding-assurance',
                    'slug' => 'safeguarding-assurance',
                    'listing_anchor' => 'case-3',
                    'title' => 'From Red Flag to Reassurance',
                    'category_label' => 'Safeguarding & Assurance',
                    'summary' => 'Independent review and implementation support that closed a safeguarding concern and restored confidence among stakeholders.',
                    'image_path' => 'assets/img/case-3.jpg',
                    'highlights' => [
                        ['icon_key' => 'check', 'text' => 'Concern closed'],
                        ['icon_key' => 'shield', 'text' => 'Assurance restored'],
                        ['icon_key' => 'heart', 'text' => 'Safer care evidenced'],
                    ],
                    'back_link_text' => 'Back to case studies',
                    'back_link_url' => '/case-studies',
                    'position_heading' => 'The position we found',
                    'position_description' => 'A safeguarding concern had raised questions among commissioners and other stakeholders about the safety and governance of the service.',
                    'action_heading' => 'The action we took with the organisation',
                    'action_description' => 'ZIPROH carried out an independent review of the concern, tested practice and records, and worked with the provider to strengthen safeguarding governance, escalation routes and staff confidence.',
                    'outcome_heading' => 'The verified outcome',
                    'outcome_description' => 'The concern was closed, assurance was restored with stakeholders and safer care was evidenced through changes in practice and oversight.',
                    'challenge_heading' => 'Facing a similar challenge?',
                    'challenge_description' => 'Start with an honest, evidence-led conversation about where your organisation stands today.',
                    'challenge_button_text' => 'Talk to ZIPROH about your organisation',
                    'challenge_button_url' => '/contact',
                    'cta_heading' => 'Talk to us about where your organisation stands today',
                    'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                    'cta_button_text' => 'Contact ZIPROH',
                    'cta_button_url' => '/contact',
                    'display_order' => 3,
                ],
                [
                    'page_key' => 'case-study-complex-care-growth',
                    'slug' => 'complex-care-growth',
                    'listing_anchor' => 'case-4',
                    'title' => 'From Registration Variation to Contract Award',
                    'category_label' => 'Complex Care Growth',
                    'summary' => 'Support to vary registration, build clinical capability and prepare the provider to compete for and win a complex care contract.',
                    'image_path' => 'assets/img/case-4.jpg',
                    'highlights' => [
                        ['icon_key' => 'branches', 'text' => '3 branches supported'],
                        ['icon_key' => 'identity', 'text' => 'Clinical capability'],
                        ['icon_key' => 'award', 'text' => 'Contract awarded'],
                    ],
                    'back_link_text' => 'Back to case studies',
                    'back_link_url' => '/case-studies',
                    'position_heading' => 'The position we found',
                    'position_description' => 'A provider wanted to grow into complex care across several branches and needed to vary its registration, build clinical capability and present a credible offer to commissioners.',
                    'action_heading' => 'The action we took with the organisation',
                    'action_description' => 'ZIPROH supported three branches with registration variation, clinical governance, workforce capability and commissioner-ready evidence, working alongside the provider’s leaders throughout.',
                    'outcome_heading' => 'The verified outcome',
                    'outcome_description' => 'The provider strengthened its clinical capability across three branches and was awarded the contract, growing responsibly from reliable foundations.',
                    'challenge_heading' => 'Facing a similar challenge?',
                    'challenge_description' => 'Start with an honest, evidence-led conversation about where your organisation stands today.',
                    'challenge_button_text' => 'Talk to ZIPROH about your organisation',
                    'challenge_button_url' => '/contact',
                    'cta_heading' => 'Talk to us about where your organisation stands today',
                    'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                    'cta_button_text' => 'Contact ZIPROH',
                    'cta_button_url' => '/contact',
                    'display_order' => 4,
                ],
                [
                    'page_key' => 'case-study-inspection-readiness',
                    'slug' => 'inspection-readiness',
                    'listing_anchor' => 'case-5',
                    'title' => 'From Concern to Confident Inspection',
                    'category_label' => 'Inspection Readiness',
                    'summary' => 'A focused 30-day improvement programme that prepared the service for a CQC inspection eight weeks later.',
                    'image_path' => 'assets/img/case-5.jpg',
                    'highlights' => [
                        ['icon_key' => 'calendar', 'text' => '30-day improvement'],
                        ['icon_key' => 'calendar', 'text' => 'CQC in 8 weeks'],
                        ['icon_key' => 'star', 'text' => 'Overall Good'],
                    ],
                    'back_link_text' => 'Back to case studies',
                    'back_link_url' => '/case-studies',
                    'position_heading' => 'The position we found',
                    'position_description' => 'Leaders were concerned about the service’s readiness for inspection and wanted clarity on priorities before the regulator arrived.',
                    'action_heading' => 'The action we took with the organisation',
                    'action_description' => 'ZIPROH ran a mock inspection, agreed prioritised actions and supported the team through a focused 30-day improvement programme, testing whether changes were embedded.',
                    'outcome_heading' => 'The verified outcome',
                    'outcome_description' => 'The service was inspected by CQC eight weeks later and achieved an overall rating of Good, with leaders confident in their evidence and oversight.',
                    'challenge_heading' => 'Facing a similar challenge?',
                    'challenge_description' => 'Start with an honest, evidence-led conversation about where your organisation stands today.',
                    'challenge_button_text' => 'Talk to ZIPROH about your organisation',
                    'challenge_button_url' => '/contact',
                    'cta_heading' => 'Talk to us about where your organisation stands today',
                    'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                    'cta_button_text' => 'Contact ZIPROH',
                    'cta_button_url' => '/contact',
                    'display_order' => 5,
                ],
            ] as $content) {
                $study = $page->studies()->create($content);
                PageSeo::firstOrCreate(['page_key' => $study->page_key], [
                    'meta_title' => $seoDefaults[$study->page_key]['meta_title'],
                    'canonical_url' => '/case-studies/'.$study->slug,
                    'meta_description' => $seoDefaults[$study->page_key]['meta_description'] ?? (mb_strlen($study->summary) <= 170 ? $study->summary : null),
                    'robots' => 'index,follow',
                    'og_title' => $seoDefaults[$study->page_key]['meta_title'],
                    'og_description' => $seoDefaults[$study->page_key]['meta_description'] ?? (mb_strlen($study->summary) <= 170 ? $study->summary : null),
                    'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
                ]);

                // Link existing placements without rewriting their content or placement settings.
                HomeCaseStudy::whereNull('case_study_id')
                    ->where('button_url', '/case-studies#'.$study->listing_anchor)
                    ->toBase()->update(['case_study_id' => $study->id]);
            }
        });
    }
}
