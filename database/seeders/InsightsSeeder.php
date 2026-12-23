<?php

namespace Database\Seeders;

use App\Models\InsightCategory;
use App\Models\InsightPage;
use App\Models\PageSeo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InsightsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = InsightPage::firstOrCreate(['page_key' => 'insights'], [
                'hero_title' => 'Insights',
                'hero_image_path' => 'assets/img/hero-insights.jpg',
                'hero_accessible_label' => 'Insights',
                'intro_heading' => 'Practical thinking for better care, stronger governance and confident leadership.',
                'intro_description' => 'ZIPROH Insights shares practical guidance, learning and perspectives from our work across health and social care. We focus on the issues provider leaders are managing now: regulation, governance, workforce, leadership, improvement, digital transformation and the evidence behind better outcomes.',
                'filter_all_label' => 'All',
                'filter_accessible_label' => 'Filter insights by topic',
                'empty_message' => 'No insights in this topic yet. Please check back soon.',
                'read_more_label' => 'Read More',
                'community_button_text' => 'Join ZIPROH Community to access full insights',
                'community_button_url' => '/join-community',
                'cta_heading' => 'Talk to us about where your organisation stands today',
                'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                'cta_button_text' => 'Contact ZIPROH',
                'cta_button_url' => '/contact',
                'show_intro' => true,
                'show_filters' => true,
                'show_community' => true,
                'show_cta' => true,
                'is_published' => true,
            ]);

            // Never recreate deleted content or overwrite edits when this seeder is rerun.
            if ($page->wasRecentlyCreated) {
                $categories = [
                    [
                        'name' => 'Quality & Regulation',
                        'slug' => 'quality-regulation',
                        'display_order' => 1,
                        'is_enabled' => true,
                    ],
                    [
                        'name' => 'Leadership',
                        'slug' => 'leadership',
                        'display_order' => 2,
                        'is_enabled' => true,
                    ],
                    [
                        'name' => 'Governance',
                        'slug' => 'governance',
                        'display_order' => 3,
                        'is_enabled' => true,
                    ],
                    [
                        'name' => 'Workforce',
                        'slug' => 'workforce',
                        'display_order' => 4,
                        'is_enabled' => true,
                    ],
                    [
                        'name' => 'Digital Transformation',
                        'slug' => 'digital-transformation',
                        'display_order' => 5,
                        'is_enabled' => true,
                    ],
                    [
                        'name' => 'Learning from Practice',
                        'slug' => 'learning-from-practice',
                        'display_order' => 6,
                        'is_enabled' => true,
                    ],
                ];
                foreach ($categories as $category) {
                    InsightCategory::create($category);
                }
                $categoryIds = InsightCategory::pluck('id', 'slug');

                $articles = [
                    [
                        'page_key' => 'insight-ai-care-notes',
                        'slug' => 'ai-care-notes',
                        'title' => 'Can AI help write care notes? What care managers need to check first',
                        'category_slug' => 'digital-transformation',
                        'summary' => 'AI can turn rough observations into fluent sentences. Before using it for care notes, decide what staff will check, where the information will go and who will approve the final record.',
                        'lead_paragraph' => 'AI can turn rough observations into fluent sentences. Before using it for care notes, decide what staff will check, where the information will go and who will approve the final record.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/insight-ai-care-notes.jpg',
                        'image_alt' => 'A care manager and a colleague review a computer screen together in a care service office.',
                        'image_width' => 1024,
                        'image_height' => 504,
                        'display_date' => null,
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'Imagine a care worker records that someone left most of their lunch and said they felt tired. A tool rewrites it as “poor appetite and lethargy”. The wording has changed the meaning and may affect how the next worker responds. Before trialling AI for care notes, decide how staff will catch that kind of change and who will approve the final entry.',
                                ],
                            ],
                            [
                                'heading' => 'Define what the tool is allowed to do',
                                'paragraphs' => [
                                    'Start with one narrow use, such as tidying the wording of fictional examples. Ask whether the tool keeps the facts, preserves the person’s own words where they matter and leaves uncertainty visible. Test whether it invents details or silently removes information that someone on the next shift would need.',
                                    'CQC’s published position on AI emphasises safe and reliable use, security, transparency and accountability. Providers remain responsible for the quality of care and for how records are made and used.',
                                ],
                            ],
                            [
                                'heading' => 'Know where the information goes',
                                'paragraphs' => [
                                    'Before using any real care information, work with your data protection lead to understand what the supplier receives, where it is stored, who can access it, whether it may be reused and how long it is retained. Establish the lawful basis and the condition for using health information, and assess whether a data protection impact assessment is required before processing. Keep real care information in approved systems and out of public chatbots or personal accounts.',
                                    'Inform people appropriately about how their information will be used. Check the arrangements for deletion, access and correction before deciding whether the tool is suitable.',
                                ],
                            ],
                            [
                                'heading' => 'Give the final record a named owner',
                                'paragraphs' => [
                                    'Require a member of staff with direct knowledge of the visit, or access to the source record and authority to verify it, to check the entry before it is saved. Make sure they can confirm what was observed, what the person said, what action was taken and what remains uncertain. Agree how to report and correct errors so there is a clear record of any changes.',
                                ],
                            ],
                            [
                                'heading' => 'Set a test the team can repeat',
                                'paragraphs' => [
                                    'Try a small set of fictional notes covering an ordinary visit, a change in someone’s condition and a disagreement about what happened. Compare each result with the original. Track omissions, added details and changes in meaning alongside any time saved. Use the results to decide whether the tool is ready for a governed trial.',
                                ],
                            ],
                        ],
                        'sources_heading' => 'Sources and further reading',
                        'source_links' => [
                            [
                                'label' => 'CQC position on artificial intelligence in health and social care',
                                'url' => 'https://www.cqc.org.uk/about-us/transparency/artificial-intelligence-health-social-care-cqcs-role-expectations-plans',
                                'open_in_new_tab' => true,
                            ],
                            [
                                'label' => 'ICO guidance on artificial intelligence and data protection',
                                'url' => 'https://ico.org.uk/for-organisations/uk-gdpr-guidance-and-resources/artificial-intelligence/',
                                'open_in_new_tab' => true,
                            ],
                            [
                                'label' => 'CQC guidance on Regulation 17 and good governance',
                                'url' => 'https://www.cqc.org.uk/guidance-regulation/providers/regulations-service-providers-and-managers/health-social-care-act/regulation-17',
                                'open_in_new_tab' => true,
                            ],
                        ],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => true,
                        'display_order' => 7,
                    ],
                    [
                        'page_key' => 'insight-blank-medicines-entries',
                        'slug' => 'blank-medicines-entries',
                        'title' => 'What does a blank entry in your medicines record actually tell you?',
                        'category_slug' => 'quality-regulation',
                        'summary' => 'A blank medicines entry leaves the next worker with a question they need answered. Here’s how a manager can investigate what happened and learn from recurring gaps.',
                        'lead_paragraph' => 'A blank medicines entry leaves the next worker with a question they need answered. Here’s how a manager can investigate what happened and learn from recurring gaps.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/insight-blank-medicines-entries.jpg',
                        'image_alt' => 'A blank-grid record, a pen and blister packaging sit together on a wooden desk.',
                        'image_width' => 1024,
                        'image_height' => 504,
                        'display_date' => null,
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'A care worker opens the electronic medicines administration record (eMAR) and finds a blank entry for the previous visit. The person may have taken the medicine, declined it or received no support at that visit. Before anyone makes a decision about the next dose, the team needs to establish what happened and act on any immediate risk.',
                                ],
                            ],
                            [
                                'heading' => 'Check the person’s safety first',
                                'paragraphs' => [
                                    'Use your medicines escalation procedure promptly. Where there is uncertainty about whether a dose was given, seek advice from an appropriate healthcare professional, such as the pharmacist or prescriber. Staff should follow the advice received and record it. A blank box on its own gives staff too little information to make a safe decision about a dose.',
                                    'CQC guidance says homecare workers should provide the medicines support agreed in the care plan and record the support for each medicine on each occasion. The record should make clear what happened, including if the person declined the medicine.',
                                ],
                            ],
                            [
                                'heading' => 'Work out what the records can confirm',
                                'paragraphs' => [
                                    'Check the agreed level of support, the visit notes and, where available, the electronic audit trail. Speak to the worker who attended. If a family member normally provides some support, check the agreed recording arrangements. Ask open questions and record where uncertainty remains.',
                                    'If there is a confirmed recording error, follow the service’s correction process and preserve the original record or audit trail. A late entry should show who made it, when it was made and what it is based on. Where the evidence remains unclear, record the uncertainty and what was done about it.',
                                ],
                            ],
                            [
                                'heading' => 'Look for gaps that repeat',
                                'paragraphs' => [
                                    'A run of blank entries after shift changes could point to a handover problem. Gaps linked to a specific device may indicate a recording or connectivity issue. Repeated gaps involving the same task may mean the care plan is unclear or that staff need further supervision and a competency review.',
                                    'Sample a few entries after you make a change. Check whether records are complete, whether staff can explain what to do when something is unclear and whether the same issue has stopped recurring. That follow-up helps you see whether your action made care safer.',
                                ],
                            ],
                        ],
                        'sources_heading' => 'Sources and further reading',
                        'source_links' => [
                            [
                                'label' => 'CQC guidance on medicines administration records in adult social care',
                                'url' => 'https://www.cqc.org.uk/guidance-regulation/adult-social-care/medicines-information-adult-social-care-services/medicines-administration-records-adult-social-care',
                                'open_in_new_tab' => true,
                            ],
                            [
                                'label' => 'CQC guidance on managing medicines for homecare providers',
                                'url' => 'https://www.cqc.org.uk/guidance-regulation/adult-social-care/medicines-information-adult-social-care-services/managing-medicines-home-care-providers',
                                'open_in_new_tab' => true,
                            ],
                            [
                                'label' => 'CQC guidance on medicines training and competence',
                                'url' => 'https://www.cqc.org.uk/guidance-regulation/adult-social-care/medicines-information-adult-social-care-services/training-competence-medicines-optimisation-adult-social-care',
                                'open_in_new_tab' => true,
                            ],
                            [
                                'label' => 'NICE recommendations on managing medicines for adults receiving social care in the community',
                                'url' => 'https://www.nice.org.uk/guidance/ng67/chapter/Recommendations',
                                'open_in_new_tab' => true,
                            ],
                        ],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => true,
                        'display_order' => 4,
                    ],
                    [
                        'page_key' => 'insight-care-plan-first-visit',
                        'slug' => 'care-plan-first-visit',
                        'title' => 'Would your care plan make sense to a carer on their first visit?',
                        'category_slug' => 'learning-from-practice',
                        'summary' => 'Try reading a care plan through the eyes of someone new to the service. This simple check can reveal where care plans, risk assessments and visit notes give staff different messages.',
                        'lead_paragraph' => 'Try reading a care plan through the eyes of someone new to the service. This simple check can reveal where care plans, risk assessments and visit notes give staff different messages.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/insight-care-plan-first-visit.jpg',
                        'image_alt' => 'An older woman shows a family photograph to a care worker who is listening beside her.',
                        'image_width' => 1024,
                        'image_height' => 504,
                        'display_date' => null,
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'Imagine a care worker is covering a visit for a colleague. They have a few minutes before knocking on the door. Can they find out how the person likes to be greeted, what support has been agreed and who to call if something has changed? That is a practical test of how well your care records work together.',
                                ],
                            ],
                            [
                                'heading' => 'Read the three records together',
                                'paragraphs' => [
                                    'Start with the current care plan, a relevant risk assessment and the last few visit notes. The plan should explain what matters to the person and how they want support. The risk assessment should make clear what staff need to look out for and what action to take. The visit notes should show what actually happened and whether anything needs to be followed up.',
                                    'Regulation 9 requires care to meet people’s needs and reflect their preferences. For a manager reviewing records, one way to test this is to ask a care worker to explain how they would use the information on an ordinary visit.',
                                ],
                            ],
                            [
                                'heading' => 'Take a morning visit as an example',
                                'paragraphs' => [
                                    'In this fictional example, Jean’s care plan describes how she likes to get ready for breakfast. Her risk assessment says she has recently felt unsteady when standing. Two visit notes also say she felt dizzy, but there’s no record of what happened after staff noticed the change. The manager needs to see whether the concern was escalated, check what advice or decisions were recorded and make sure staff have up-to-date instructions for the next visit.',
                                ],
                            ],
                            [
                                'heading' => 'Give the dementia passport a clear purpose',
                                'paragraphs' => [
                                    'A dementia passport, such as Alzheimer’s Society’s This is me profile, can help someone new understand what helps the person feel comfortable. Jean’s might explain how she prefers staff to introduce themselves, how she shows she is worried and what usually helps her settle. Involve the person as much as possible, include people they want involved and make agreed information available securely to staff who need it.',
                                    'Review the profile when preferences or communication needs change. Check the care plan and risk assessment at the same time if the change affects how staff should provide support.',
                                ],
                            ],
                            [
                                'heading' => 'Try it at your next spot check',
                                'paragraphs' => [
                                    'Ask a member of staff to read one set of records and explain the first five minutes of the visit: how would they greet the person, what would they ask and what would they do if they spotted a change? Fix the instructions they couldn’t find, then ask a colleague to try the same exercise.',
                                ],
                            ],
                        ],
                        'sources_heading' => 'Sources and further reading',
                        'source_links' => [
                            [
                                'label' => 'CQC guidance on Regulation 9 and person-centred care',
                                'url' => 'https://www.cqc.org.uk/guidance-regulation/providers/regulations-service-providers-and-managers/health-social-care-act/regulation-9',
                                'open_in_new_tab' => true,
                            ],
                            [
                                'label' => 'Alzheimer’s Society This is me profile',
                                'url' => 'https://www.alzheimers.org.uk/get-support/publications-factsheets/this-is-me',
                                'open_in_new_tab' => true,
                            ],
                        ],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => true,
                        'display_order' => 5,
                    ],
                    [
                        'page_key' => 'insight-cqc-next-inspection-framework',
                        'slug' => 'cqc-next-inspection-framework',
                        'title' => 'CQC’s next inspection framework: What should adult social care providers do now?',
                        'category_slug' => 'quality-regulation',
                        'summary' => 'CQC has been testing a new way to assess adult social care. Here’s what it has published so far and what registered managers can review in their own services today.',
                        'lead_paragraph' => 'CQC has been testing a new way to assess adult social care. Here’s what it has published so far and what registered managers can review in their own services today.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/insight-cqc-next-inspection-framework.jpg',
                        'image_alt' => 'Two adult social care managers review a folder together in a care service office.',
                        'image_width' => 1024,
                        'image_height' => 458,
                        'display_date' => null,
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'If you manage an adult social care service, you may be wondering whether to change how you prepare for your next CQC assessment. The most useful work now is to see whether your existing records tell a clear story about the care people receive, how your team spots problems and what changes as a result.',
                                ],
                            ],
                            [
                                'heading' => 'What CQC has published',
                                'paragraphs' => [
                                    'Under its Better regulation, better care programme, CQC published a draft assessment framework specifically for adult social care. The draft keeps the five key questions: safe, effective, caring, responsive and well-led. CQC also proposed supporting key lines of enquiry and descriptions of what care looks like at each rating level.',
                                    'CQC scheduled pilots from June to October 2026, with evaluation planned for November. The pilots ran alongside routine inspections. As of 24 November 2026, CQC’s published provider guidance still describes assessment against quality statements. Keep using the current guidance and check CQC’s updates before changing your audit tools or inspection preparation.',
                                ],
                            ],
                            [
                                'heading' => 'Start with three records about one person',
                                'paragraphs' => [
                                    'Choose someone whose needs have changed recently. Read their latest care plan, the risk assessment that relates to the change and the visit notes or daily records from the following week. Can you tell when the change was spotted, who made a decision and what staff did differently?',
                                    'For example, if someone has fallen and now needs a different level of support with transfers, the updated instructions should be easy for staff to find. The records should also show how staff were briefed and whether the new arrangements worked for the person.',
                                ],
                            ],
                            [
                                'heading' => 'Ask staff and people receiving care what changed',
                                'paragraphs' => [
                                    'Ask a member of staff to explain what they would do on the next visit or shift. Then ask the person receiving care, or someone they want involved, how the change has affected them. If their accounts differ from the paperwork, follow up. That difference gives you a specific issue to explore at supervision or in your next quality meeting.',
                                ],
                            ],
                            [
                                'heading' => 'Make the next audit count',
                                'paragraphs' => [
                                    'Pick one finding from your sample. Give it an owner, set a date for checking progress and agree what evidence would show the change is working. At the next review, look at a fresh example. You’ll have something concrete to talk about when someone asks how you improve care.',
                                ],
                            ],
                        ],
                        'sources_heading' => 'Sources and further reading',
                        'source_links' => [
                            [
                                'label' => 'CQC draft sector-specific assessment frameworks',
                                'url' => 'https://www.cqc.org.uk/about-us/how-we-involve-you/consultations/give-your-views-draft-sector-specific-assessment-frameworks',
                                'open_in_new_tab' => true,
                            ],
                            [
                                'label' => 'CQC consultation response and proposed changes',
                                'url' => 'https://www.cqc.org.uk/about-us/how-we-involve-you/consultations/initial-response-public-consultation-better-regulation-better-care',
                                'open_in_new_tab' => true,
                            ],
                            [
                                'label' => 'CQC pilot and evaluation plans',
                                'url' => 'https://www.cqc.org.uk/about-us/improving-how-we-work/0626-update',
                                'open_in_new_tab' => true,
                            ],
                            [
                                'label' => 'CQC provider guidance on assessing quality and performance',
                                'url' => 'https://www.cqc.org.uk/guidance-regulation/providers/assessment/assessing-quality-and-performance',
                                'open_in_new_tab' => true,
                            ],
                        ],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => true,
                        'display_order' => 1,
                    ],
                    [
                        'page_key' => 'insight-digital-oversight',
                        'slug' => 'digital-oversight',
                        'title' => 'Digital Oversight: Seeing Risk Earlier',
                        'category_slug' => 'digital-transformation',
                        'summary' => 'How connected information helps leaders spot emerging risk sooner and act with confidence.',
                        'lead_paragraph' => 'How connected information helps leaders spot emerging risk sooner and act with confidence.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/insight-2.jpg',
                        'image_alt' => '',
                        'image_width' => 335,
                        'image_height' => 160,
                        'display_date' => '2026-09-05',
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'Most providers hold the information they need to see risk early. The difficulty is that it sits in different places: rotas, training records, care plans, incident logs and audit trackers.',
                                ],
                            ],
                            [
                                'heading' => 'Connect before you collect',
                                'paragraphs' => [
                                    'Before adding new tools, map which questions leaders need answered each week and where that information lives. Connecting existing data often gives more value than gathering more.',
                                ],
                            ],
                            [
                                'heading' => 'Design for the people using it',
                                'paragraphs' => [
                                    'Systems succeed when frontline teams find them quicker than the alternative. Involving staff in workflow design keeps records accurate and trusted.',
                                ],
                            ],
                            [
                                'heading' => 'Turn visibility into action',
                                'paragraphs' => [
                                    'Dashboards are only useful when someone owns the response. Agree thresholds, owners and escalation routes so that earlier visibility leads to earlier action.',
                                ],
                            ],
                        ],
                        'sources_heading' => null,
                        'source_links' => [],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => false,
                        'display_order' => 8,
                    ],
                    [
                        'page_key' => 'insight-governance-that-enables-care',
                        'slug' => 'governance-that-enables-care',
                        'title' => 'Governance That Enables Care',
                        'category_slug' => 'governance',
                        'summary' => 'How good governance makes responsibility, learning and accountability visible across a service.',
                        'lead_paragraph' => 'How good governance makes responsibility, learning and accountability visible across a service.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/case-2.jpg',
                        'image_alt' => '',
                        'image_width' => 335,
                        'image_height' => 160,
                        'display_date' => '2026-07-28',
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'Governance is sometimes seen as paperwork that sits above the service. At its best it is how leaders make responsibility, learning and accountability visible.',
                                ],
                            ],
                            [
                                'heading' => 'Clarify who owns what',
                                'paragraphs' => [
                                    'Clear roles and decision routes help issues reach the right person quickly. Ambiguity about ownership is one of the most common root causes of repeated problems.',
                                ],
                            ],
                            [
                                'heading' => 'Make learning routine',
                                'paragraphs' => [
                                    'Meetings and audits earn their place when they lead to action. Tracking actions to completion and testing impact turns governance into improvement.',
                                ],
                            ],
                            [
                                'heading' => 'Keep it proportionate',
                                'paragraphs' => [
                                    'Governance should match the size and risk of the service. Simple, well-used systems outperform complex ones that nobody has time to maintain.',
                                ],
                            ],
                        ],
                        'sources_heading' => null,
                        'source_links' => [],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => false,
                        'display_order' => 9,
                    ],
                    [
                        'page_key' => 'insight-leading-improvement-that-lasts',
                        'slug' => 'leading-improvement-that-lasts',
                        'title' => 'Leading Improvement That Lasts',
                        'category_slug' => 'leadership',
                        'summary' => 'Why sustained improvement depends on leaders who own the change, not just the plan.',
                        'lead_paragraph' => 'Why sustained improvement depends on leaders who own the change, not just the plan.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/insight-3.jpg',
                        'image_alt' => '',
                        'image_width' => 335,
                        'image_height' => 160,
                        'display_date' => '2026-08-22',
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'Improvement plans are easy to write and hard to sustain. What separates plans that stick from those that fade is rarely the quality of the document; it is whether leaders own the change.',
                                ],
                            ],
                            [
                                'heading' => 'Own the why',
                                'paragraphs' => [
                                    'Teams follow leaders who can explain why a change matters to the people receiving care. Clear purpose helps people through the inevitable difficult weeks.',
                                ],
                            ],
                            [
                                'heading' => 'Coach before you criticise',
                                'paragraphs' => [
                                    'Constructive challenge works best alongside practical support. Leaders who coach build capability and avoid the dependency that comes from being told what to do.',
                                ],
                            ],
                            [
                                'heading' => 'Check that it is embedded',
                                'paragraphs' => [
                                    'Revisit improvements after the pressure has passed. Spot checks, supervision conversations and audit trends show whether practice has genuinely changed.',
                                ],
                            ],
                        ],
                        'sources_heading' => null,
                        'source_links' => [],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => false,
                        'display_order' => 10,
                    ],
                    [
                        'page_key' => 'insight-learning-from-practice',
                        'slug' => 'learning-from-practice',
                        'title' => 'Learning from Practice: Turning Findings into Action',
                        'category_slug' => 'learning-from-practice',
                        'summary' => 'What provider turnaround work teaches us about moving from findings to embedded change.',
                        'lead_paragraph' => 'What provider turnaround work teaches us about moving from findings to embedded change.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/insight-6.jpg',
                        'image_alt' => '',
                        'image_width' => 335,
                        'image_height' => 160,
                        'display_date' => '2026-07-14',
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'Findings from audits, inspections and incidents only matter if they change practice. Turnaround work shows that the gap between a finding and embedded change is where most improvement efforts stall.',
                                ],
                            ],
                            [
                                'heading' => 'Agree deliverables and owners',
                                'paragraphs' => [
                                    'Every finding needs a named owner, a clear outcome and a timescale. Without them, actions drift.',
                                ],
                            ],
                            [
                                'heading' => 'Test whether change is real',
                                'paragraphs' => [
                                    'Evidence that a document exists is not evidence that practice has changed. Observation, feedback and audit trends show what is actually happening.',
                                ],
                            ],
                            [
                                'heading' => 'Leave capability behind',
                                'paragraphs' => [
                                    'The aim of any support is a provider that can continue improving alone. Involving your own people throughout keeps confidence and capability in the service.',
                                ],
                            ],
                        ],
                        'sources_heading' => null,
                        'source_links' => [],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => false,
                        'display_order' => 11,
                    ],
                    [
                        'page_key' => 'insight-missed-call-7am',
                        'slug' => 'missed-call-7am',
                        'title' => 'A missed call at 7 a.m.: Who notices, who acts and what gets recorded?',
                        'category_slug' => 'governance',
                        'summary' => 'A missed homecare visit tests the whole service. Follow a fictional early-morning call and see what managers can learn from how it was picked up, covered and reviewed.',
                        'lead_paragraph' => 'A missed homecare visit tests the whole service. Follow a fictional early-morning call and see what managers can learn from how it was picked up, covered and reviewed.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/insight-missed-call-7am.jpg',
                        'image_alt' => 'A homecare worker approaches a brick terraced house in the early morning.',
                        'image_width' => 1024,
                        'image_height' => 504,
                        'display_date' => null,
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'It’s just after 7 a.m. and the system shows no check-in for Mr Patel’s first visit of the day. He lives alone and relies on support to get up safely. The person on call has to find out whether the worker is delayed, whether Mr Patel is safe and how quickly cover can reach him. This fictional example shows what a back-up plan needs to make clear.',
                                ],
                            ],
                            [
                                'heading' => 'Make the first decision easy',
                                'paragraphs' => [
                                    'Who checks an alert before the office opens? Who contacts the worker and the person receiving care? Which arrangements apply if there is no answer? The on-call lead should be able to find these details quickly, including the individual’s agreed back-up plan and how to escalate if they are concerned for the person’s welfare.',
                                    'NICE homecare guidance for older people recommends putting in place a back-up plan for missed or late visits. It also recommends making clear in each person’s risk assessment what should happen if a visit is missed. The response should reflect the person’s circumstances and what the visit is needed for.',
                                ],
                            ],
                            [
                                'heading' => 'Record the response while it is happening',
                                'paragraphs' => [
                                    'For Mr Patel, a useful record would show when the alert was seen, who tried to reach him and the care worker, what was known about his welfare, who arranged cover and when the replacement worker arrived. It would also note who was informed and any further action. Once cover is arranged, the manager still needs confirmation that the visit took place and the person’s immediate needs were met.',
                                ],
                            ],
                            [
                                'heading' => 'Check the pattern across a week of visits',
                                'paragraphs' => [
                                    'One missed check-in might turn out to be a recording problem. Three alerts on the same early shift could point to a gap in cover, an unrealistic journey time or a handover problem. Compare the rota with actual arrival records, the on-call log and what people receiving care say. Include late visits and resolved alerts so you can see where staff regularly have to intervene.',
                                    'Where appropriate, review the incident under your safeguarding, reporting and notification procedures. The outcome for the person and the circumstances of the incident should inform that decision.',
                                ],
                            ],
                            [
                                'heading' => 'Run a short test with the on-call team',
                                'paragraphs' => [
                                    'Choose a visit that would be difficult to cover at short notice. Ask the on-call worker to find the back-up plan and talk through who they would contact first and how they would confirm cover. If the information is hard to find at a desk during the day, fix it before someone needs it at 7 a.m.',
                                ],
                            ],
                        ],
                        'sources_heading' => 'Sources and further reading',
                        'source_links' => [
                            [
                                'label' => 'NICE homecare recommendations including missed and late visits',
                                'url' => 'https://www.nice.org.uk/guidance/ng21/chapter/Recommendations',
                                'open_in_new_tab' => true,
                            ],
                            [
                                'label' => 'CQC guidance on Regulation 17 and good governance',
                                'url' => 'https://www.cqc.org.uk/guidance-regulation/providers/regulations-service-providers-and-managers/health-social-care-act/regulation-17',
                                'open_in_new_tab' => true,
                            ],
                        ],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => true,
                        'display_order' => 3,
                    ],
                    [
                        'page_key' => 'insight-paper-to-digital-care-records',
                        'slug' => 'paper-to-digital-care-records',
                        'title' => 'From paper to digital care records without losing what matters',
                        'category_slug' => 'digital-transformation',
                        'summary' => 'A practical guide for care providers moving to digital records. Learn what to check before transferring care plans, how to support staff and how to test the system on a real shift.',
                        'lead_paragraph' => 'A practical guide for care providers moving to digital records. Learn what to check before transferring care plans, how to support staff and how to test the system on a real shift.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/insight-paper-to-digital-care-records.jpg',
                        'image_alt' => 'Two care colleagues compare a paper care folder with a tablet in a care service office.',
                        'image_width' => 1440,
                        'image_height' => 700,
                        'display_date' => null,
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'A care worker is about to cover a visit. The person’s support needs changed yesterday, and the worker needs to find the latest instructions before going in. If the paper folder and the app tell them different things, the service has a problem. Use situations like this to plan the move to digital records and test whether it makes care safer and easier to deliver.',
                                ],
                            ],
                            [
                                'heading' => 'Start with the information staff need on shift',
                                'paragraphs' => [
                                    'Ask care workers and coordinators to show you what they use today. Which details are hard to find? Where are staff recording the same information twice? Use an everyday task, such as finding an updated moving and handling plan, when trying out a system. Include staff with different levels of digital confidence and ask people receiving care what matters to them about how their information is used.',
                                    'CQC’s guidance links good record keeping to Regulation 17. Records need to be accurate, complete and up to date in either format. When CQC looks at records, it considers what they contain, how staff use them and how the information is kept secure.',
                                ],
                            ],
                            [
                                'heading' => 'Check the records as you move them',
                                'paragraphs' => [
                                    'Decide which information the team needs in the active digital record and which historical records need to be retained securely and remain accessible. Compare transferred records with the originals and resolve any conflicting instructions. Prioritise details where an error could affect someone’s care, such as allergies or how staff should support a transfer.',
                                    'If both systems are in use temporarily, tell staff where to find the current version of each record, where to enter updates and who checks those updates have reached the right people. Give someone responsibility for resolving discrepancies before each stage goes live.',
                                ],
                            ],
                            [
                                'heading' => 'Rehearse a shift before widening the rollout',
                                'paragraphs' => [
                                    'Start with one team or a small group of records. Ask staff to practise the tasks they will do on shift using training records. Can they find a changed instruction, record what happened and alert the right person when something needs follow-up? Include an evening or weekend scenario so the on-call team can test what they need too.',
                                    'Practise what happens when a device runs out of battery or the system is unavailable. Agree how staff will reach essential information securely, record care while the system is down and reconcile those entries when access returns.',
                                ],
                            ],
                            [
                                'heading' => 'Measure what improved for staff and people',
                                'paragraphs' => [
                                    'Before rolling out further, sample recent visits or shifts. Can staff find current plans quickly? Are changes reaching the next worker? Are there fewer duplicate or incomplete entries? Use what you learn to adjust the process before the next team switches over. Getting everyone logged in is a milestone. The result that matters is whether staff can find and use the right information when someone needs care.',
                                ],
                            ],
                        ],
                        'sources_heading' => 'Sources and further reading',
                        'source_links' => [
                            [
                                'label' => 'CQC guidance on good digital social care records',
                                'url' => 'https://www.cqc.org.uk/guidance-providers/adult-social-care/digital-record-systems-adult-social-care-services/what-good-records-look-like',
                                'open_in_new_tab' => true,
                            ],
                            [
                                'label' => 'DHSC guidance on choosing and implementing digital social care records',
                                'url' => 'https://www.gov.uk/guidance/digital-social-care-records-choosing-and-implementing-solutions',
                                'open_in_new_tab' => true,
                            ],
                        ],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => true,
                        'display_order' => 6,
                    ],
                    [
                        'page_key' => 'insight-preparing-for-inspection',
                        'slug' => 'preparing-for-inspection',
                        'title' => 'Preparing for Inspection: Beyond Compliance',
                        'category_slug' => 'quality-regulation',
                        'summary' => 'How provider leaders can turn inspection readiness into a continuous approach to quality, evidence and improvement.',
                        'lead_paragraph' => 'How provider leaders can turn inspection readiness into a continuous approach to quality, evidence and improvement.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/insight-1.jpg',
                        'image_alt' => '',
                        'image_width' => 335,
                        'image_height' => 160,
                        'display_date' => '2026-09-19',
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'Inspection readiness is often treated as an event: a flurry of audits, document checks and reminders in the weeks before a visit. Providers who feel most confident treat it differently. They see readiness as the by-product of ordinary good management.',
                                ],
                            ],
                            [
                                'heading' => 'Start with the real position',
                                'paragraphs' => [
                                    'Leaders who know their true position do not need to wait for a regulator to reveal it. Triangulating records, observed practice and feedback from people using the service shows where the gaps are before anyone else does.',
                                ],
                            ],
                            [
                                'heading' => 'Make evidence part of the day job',
                                'paragraphs' => [
                                    'Evidence is strongest when it is generated by normal governance—supervision, audits, learning from incidents and action tracking—rather than assembled afterwards. Clear owners and review points keep it current.',
                                ],
                            ],
                            [
                                'heading' => 'Keep improvement visible',
                                'paragraphs' => [
                                    'A good inspection narrative explains what has changed and how you know. Showing that actions are owned, tested and embedded demonstrates a service that learns, whatever the finding on the day.',
                                ],
                            ],
                        ],
                        'sources_heading' => null,
                        'source_links' => [],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => false,
                        'display_order' => 12,
                    ],
                    [
                        'page_key' => 'insight-state-of-care-governance-meeting',
                        'slug' => 'state-of-care-governance-meeting',
                        'title' => 'What CQC’s State of Care report means for your next governance meeting',
                        'category_slug' => 'governance',
                        'summary' => 'CQC’s latest State of Care report raises questions about leadership in care homes. Use its findings to sharpen the questions you ask at your next quality meeting.',
                        'lead_paragraph' => 'CQC’s latest State of Care report raises questions about leadership in care homes. Use its findings to sharpen the questions you ask at your next quality meeting.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/insight-state-of-care-governance-meeting.jpg',
                        'image_alt' => 'Care service leaders discuss quality findings around a table in a care home office.',
                        'image_width' => 1024,
                        'image_height' => 504,
                        'display_date' => null,
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'At your next governance meeting, pick one issue that has come up more than once and ask what has improved for the people affected. It could be repeated complaints about rushed mornings or delays in updating care plans after a hospital discharge. The answer tells you whether your action plan is making a difference.',
                                ],
                            ],
                            [
                                'heading' => 'What the report found',
                                'paragraphs' => [
                                    'CQC’s State of Care 2025/26 report, published in October 2026, found that around a third of the care homes it assessed were rated either Requires Improvement or Inadequate for Well-led. CQC highlighted governance, accountability and clarity about who is responsible for what.',
                                    'The figures describe the care homes CQC assessed. Homecare and supported living leaders can still use the same questions to test their own oversight. Start with an issue your service has already identified, so the discussion leads to a decision you can follow up.',
                                ],
                            ],
                            [
                                'heading' => 'Who is responsible for making the change',
                                'paragraphs' => [
                                    'Give the issue to someone with the authority to act. If the problem is late care plan reviews after discharge, agree who receives the discharge information, who updates the plan and who checks staff have seen it. Decide who takes over when the usual lead is away.',
                                ],
                            ],
                            [
                                'heading' => 'How will we know the action worked',
                                'paragraphs' => [
                                    'Suppose an audit found staff were still using old instructions after people came home from hospital. At the next meeting, bring a small sample of recent discharges. Compare the time the discharge information arrived, the time the plan was updated and the first visit record. Ask whether the person received the support they expected. That will tell you more than the date the action was marked complete.',
                                ],
                            ],
                            [
                                'heading' => 'Which issues need to come back to the next meeting',
                                'paragraphs' => [
                                    'Keep an issue open when there’s too little evidence to judge the result or when the same problem continues. Agree a follow-up date and what to review. Under Regulation 17, providers need systems that monitor and improve quality and safety, manage risk and act on feedback. A clear decision and a later check give you a record of how those systems are working.',
                                    'Try ending the meeting with one question: if someone receiving care asked what had changed, what would we tell them?',
                                ],
                            ],
                        ],
                        'sources_heading' => 'Sources and further reading',
                        'source_links' => [
                            [
                                'label' => 'CQC State of Care 2025/26 adult social care findings',
                                'url' => 'https://www.cqc.org.uk/publications/major-report/state-care/2025-2026/asc',
                                'open_in_new_tab' => true,
                            ],
                            [
                                'label' => 'CQC guidance on Regulation 17 and good governance',
                                'url' => 'https://www.cqc.org.uk/guidance-regulation/providers/regulations-service-providers-and-managers/health-social-care-act/regulation-17',
                                'open_in_new_tab' => true,
                            ],
                        ],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => true,
                        'display_order' => 2,
                    ],
                    [
                        'page_key' => 'insight-workforce-confidence-and-competence',
                        'slug' => 'workforce-confidence-and-competence',
                        'title' => 'Workforce Confidence and Competence',
                        'category_slug' => 'workforce',
                        'summary' => 'Practical ways to build staff capability that shows up in everyday practice.',
                        'lead_paragraph' => 'Practical ways to build staff capability that shows up in everyday practice.',
                        'back_link_text' => 'Back to Insights',
                        'back_link_url' => '/insights',
                        'image_path' => 'assets/img/insight-4.jpg',
                        'image_alt' => '',
                        'image_width' => 335,
                        'image_height' => 160,
                        'display_date' => '2026-08-11',
                        'body_sections' => [
                            [
                                'heading' => null,
                                'paragraphs' => [
                                    'Training records show what has been completed. They do not always show whether people are confident and competent in the moment that matters.',
                                ],
                            ],
                            [
                                'heading' => 'Link learning to practice',
                                'paragraphs' => [
                                    'Short, focused learning tied to real situations is more likely to change behaviour than long, generic courses. Follow-up in supervision helps it stick.',
                                ],
                            ],
                            [
                                'heading' => 'Observe and give feedback',
                                'paragraphs' => [
                                    'Competence is best assessed in the workplace. Structured observation and honest feedback build confidence and surface support needs early.',
                                ],
                            ],
                            [
                                'heading' => 'Support the people who lead',
                                'paragraphs' => [
                                    'Managers set the tone for learning. Investing in their coaching skills multiplies the benefit across the whole team.',
                                ],
                            ],
                        ],
                        'sources_heading' => null,
                        'source_links' => [],
                        'community_heading' => 'Want more practical insight?',
                        'community_description' => 'Join ZIPROH Community to access the full insights library, practical resources and sector updates.',
                        'community_button_text' => 'Join ZIPROH Community to access full insights',
                        'community_button_url' => '/join-community',
                        'cta_heading' => 'Talk to us about where your organisation stands today',
                        'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                        'cta_button_text' => 'Contact ZIPROH',
                        'cta_button_url' => '/contact',
                        'show_community' => true,
                        'show_cta' => true,
                        'is_enabled' => false,
                        'display_order' => 13,
                    ],
                ];
                $seoDefaults = [
                    'insight-ai-care-notes' => [
                        'meta_title' => 'AI Care Notes: What Care Managers Should Check | ZIPROH',
                        'meta_description' => 'Explore what care managers should check before using AI for care notes, including staff review, information handling and responsibility for the final record.',
                    ],
                    'insight-blank-medicines-entries' => [
                        'meta_title' => 'Blank Medicines Records: What Managers Can Learn | ZIPROH',
                    ],
                    'insight-care-plan-first-visit' => [
                        'meta_title' => 'Care Plans That Work on the First Visit | ZIPROH',
                        'meta_description' => 'Check whether a care plan makes sense to a new carer and identify conflicting messages across care plans, risk assessments and visit notes.',
                    ],
                    'insight-cqc-next-inspection-framework' => [
                        'meta_title' => 'CQC Inspection Framework: Preparing Your Service | ZIPROH',
                    ],
                    'insight-missed-call-7am' => [
                        'meta_title' => 'Missed Homecare Visits: Response and Learning | ZIPROH',
                    ],
                    'insight-paper-to-digital-care-records' => [
                        'meta_title' => 'Moving from Paper to Digital Care Records | ZIPROH',
                        'meta_description' => 'Plan a move to digital care records: check care plans before transfer, support staff and test the system during a real shift.',
                    ],
                    'insight-state-of-care-governance-meeting' => [
                        'meta_title' => 'CQC State of Care: Questions for Governance Meetings | ZIPROH',
                    ],
                ];
                foreach ($articles as $articleData) {
                    $categorySlug = $articleData['category_slug'];
                    unset($articleData['category_slug']);
                    $articleData['insight_category_id'] = $categoryIds[$categorySlug];
                    $article = $page->articles()->create($articleData);
                    $title = $article->title.' | ZIPROH';
                    PageSeo::firstOrCreate(['page_key' => $article->page_key], [
                        'meta_title' => $seoDefaults[$article->page_key]['meta_title'] ?? (mb_strlen($title) <= 70 ? $title : null),
                        'meta_description' => $seoDefaults[$article->page_key]['meta_description'] ?? (mb_strlen($article->lead_paragraph) <= 170 ? $article->lead_paragraph : null),
                        'canonical_url' => '/insights/'.$article->slug,
                        'robots' => 'index,follow',
                        'og_title' => $seoDefaults[$article->page_key]['meta_title'] ?? (mb_strlen($title) <= 70 ? $title : null),
                        'og_description' => $seoDefaults[$article->page_key]['meta_description'] ?? (mb_strlen($article->lead_paragraph) <= 170 ? $article->lead_paragraph : null),
                        'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
                    ]);
                }
            }

            PageSeo::firstOrCreate(['page_key' => 'insights'], [
                'meta_title' => 'Insights | ZIPROH',
                'meta_description' => 'Practical thinking for better care, stronger governance and confident leadership from ZIPROH.',
                'canonical_url' => '/insights',
                'robots' => 'index,follow',
                'og_title' => 'Insights | ZIPROH',
                'og_description' => 'Practical thinking for better care, stronger governance and confident leadership from ZIPROH.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);
        });
    }
}
