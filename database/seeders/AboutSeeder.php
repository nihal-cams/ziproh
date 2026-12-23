<?php

namespace Database\Seeders;

use App\Models\AboutPage;
use App\Models\PageSeo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AboutSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $values = [
                [
                    'title' => 'Authenticity',
                    'description' => 'We are true to who we are and honest with the people and organisations we support. Our advice is practical, evidence-led and grounded in real experience.',
                    'image_path' => 'assets/img/tick.png',
                    'image_alt' => 'Authenticity value icon',
                    'display_order' => 1,
                    'is_enabled' => true,
                ],
                [
                    'title' => 'Reliability',
                    'description' => 'We do what we say we will do. Providers trust us to be responsive, consistent and committed to delivering high-quality work.',
                    'image_path' => 'assets/img/hand-shake-2.png',
                    'image_alt' => 'Reliability value icon',
                    'display_order' => 2,
                    'is_enabled' => true,
                ],
                [
                    'title' => 'Trust',
                    'description' => 'We act with integrity, professionalism and discretion, earning confidence through the quality of our work and the relationships we build.',
                    'image_path' => 'assets/img/trust.png',
                    'image_alt' => 'Trust value icon',
                    'display_order' => 3,
                    'is_enabled' => true,
                ],
                [
                    'title' => 'Innovation',
                    'description' => 'We challenge conventional thinking and embrace better ways of working, using expertise, evidence and technology to improve care and provider performance.',
                    'image_path' => 'assets/img/innovation.png',
                    'image_alt' => 'Innovation value icon',
                    'display_order' => 4,
                    'is_enabled' => true,
                ],
                [
                    'title' => 'Openness',
                    'description' => 'We welcome different perspectives, encourage honest conversations and see feedback and change as opportunities to learn and improve.',
                    'image_path' => 'assets/img/book.png',
                    'image_alt' => 'Openness value icon',
                    'display_order' => 5,
                    'is_enabled' => true,
                ],
                [
                    'title' => 'Collaboration',
                    'description' => 'We work alongside providers, leaders, staff, people using services, families, commissioners and partners because lasting improvement is achieved together.',
                    'image_path' => 'assets/img/support-2.png',
                    'image_alt' => 'Collaboration value icon',
                    'display_order' => 6,
                    'is_enabled' => true,
                ],
                [
                    'title' => 'Empathy',
                    'description' => 'We listen, seek to understand and never lose sight of the people behind the systems, decisions and services we are helping to improve.',
                    'image_path' => 'assets/img/empathy.png',
                    'image_alt' => 'Empathy value icon',
                    'display_order' => 7,
                    'is_enabled' => true,
                ],
            ];

            $page = AboutPage::firstOrCreate(['page_key' => 'about'], [
                'hero_title' => 'About Us',
                'hero_image_path' => 'assets/img/female-psychologist-consulting-patient-desk-hospital_1150-15060.jpg',
                'hero_accessible_label' => 'About Us',
                'testimonials_heading' => 'What our clients say',
                'intro_heading' => 'Built for the realities of health and social care',
                'intro_paragraph_1' => 'ZIPROH helps all health and social care providers understand how safe, effective and resilient their organisations really are and act where improvement is needed. As your organisational health and assurance partner, we expose overlooked vulnerabilities, weak practice and unmanaged risks before they become normalised or cause harm. We strengthen leadership, systems and staff capability, turning evidence into action that protects people, supports accountable, person-centred care and enables sustainable growth.',
                'intro_paragraph_2' => 'Our team brings more than 20 years of experience across health and social care. We understand inspection and commissioner scrutiny, safeguarding, workforce pressure, governance, service improvement, digital change and the day-to-day challenge of turning expectations into reliable practice.',
                'founder_heading' => 'I know care from the frontline up.',
                'founder_paragraph_1' => 'My journey began as a healthcare assistant, progressing through nursing, training and senior leadership while raising my children. Every step took dedication, hard work and a willingness to keep learning. Those experiences shaped my resilience and the compassion I bring to my work today.',
                'founder_paragraph_2' => 'A defining moment came when I helped lead a provider out of inadequate care. By listening, understanding the challenges and staying alongside the team through change, we turned services around. That experience took me beyond the NHS into work with independent providers, adult social care and national partners, helping connect services around the people who need them.',
                'founder_paragraph_3' => 'I returned to the NHS during COVID-19 to contribute when it mattered most, later serving as an Associate Director within an Integrated Care Board. Working alongside CQC inspectors, commissioners, quality assurance teams and adult social care directors has given me a rounded understanding of what good care requires—and what providers need to deliver it.',
                'founder_paragraph_4' => 'I founded ZIPROH to bring that experience back to the work I love: helping providers and their teams succeed. As care moves closer to home and technology changes how services operate, we help organisations strengthen their foundations, develop their people and embrace change with confidence.',
                'founder_statement' => 'We become part of your team, sharing the work of building stronger services and better lives for the people who depend on them.',
                'founder_name' => 'Melary Kapapiro',
                'founder_role' => 'Founder, ZIPROH Limited',
                'promise_heading' => 'Our promise',
                'promise_subheading' => 'Clarity. Confidence. Capability',
                'promise_description' => 'We help you understand your organisation’s true position, act confidently on evidence and build the capability to sustain improvement and grow safely. Success goes beyond reports, ratings and inspection outcomes. It is measured by safer, better, person-centred care, stronger accountability and improvements that last.',
                'drives_heading' => 'What drives ZIPROH',
                'vision_label' => 'Our Vision',
                'vision_heading' => 'Stronger providers. Better care. Better outcomes.',
                'vision_description' => 'A health and social care sector where providers have the confidence, capability and systems to deliver safe, person-centred, high-quality care and grow sustainably.',
                'vision_image_path' => 'assets/img/about-phone.jpg',
                'vision_image_alt' => 'A person holding a phone',
                'mission_label' => 'Our Mission',
                'mission_heading' => 'To make excellent care easier to lead, manage and sustain.',
                'mission_description' => 'ZIPROH helps health and social care providers strengthen quality, compliance, leadership, workforce capability and digital oversight. We combine expertise, practical tools, learning and technology to identify gaps, guide improvement and support sustainable growth. Stronger organisations deliver better care, experiences and outcomes.',
                'mission_image_path' => 'assets/img/about-hands.jpg',
                'mission_image_alt' => 'Two people holding hands in support',
                'values_heading' => 'Our Values',
                'bring_heading' => 'What we bring',
                'bring_image_path' => 'assets/img/founder-melary-kapapiro.jpg',
                'bring_image_alt' => 'Melary Kapapiro, founder of ZIPROH Limited.',
                'experience_heading' => 'Experience that understands the pressure—and what outstanding care looks like',
                'experience_paragraph_1' => 'Our work spans provider assurance, mock inspections, governance review, improvement planning, turnaround support, safeguarding and incident learning, leadership development, learning, compliance systems and digital transformation. We support organisations seeking independent assurance, services requiring urgent improvement and providers preparing to grow responsibly.',
                'experience_paragraph_2' => 'We do more than identify a problem and leave a report behind. Findings are evidenced, recommendations are practical and actions have clear ownership. We agree deliverables, roles, responsibilities and timescales with the provider, then assign the right ZIPROH specialists to work as part of the provider team. Where urgent improvement is required, our experts can step in to help stabilise risk, strengthen systems, upskill the workforce and drive the improvement plan through to evidence of sustained change. Improvement should be visible in the experience and outcomes of the people receiving care and support.',
                'working_heading' => 'Our way of working',
                'accreditations_heading' => 'Certifications and Accreditations',
                'social_heading' => 'Social value and community',
                'social_subheading' => 'Care that reaches beyond our work',
                'social_description' => 'At ZIPROH, caring for people means investing in their future. Inspired by our founder Melary\'s commitment to giving back, we support opportunities for young people to learn, belong and thrive.',
                'social_image_path' => 'assets/img/Outreach.png',
                'social_image_alt' => 'Illustration of community outreach: sport, education and aid',
                'social_button_text' => 'Join the ZIPROH Community',
                'social_button_url' => '/join-community',
                'social_closing_statement' => 'The same belief runs through everything we do: people flourish when they feel valued, supported and given the opportunity to grow.',
                'is_published' => true,
            ]);

            if ($page->wasRecentlyCreated) {
                foreach ($values as $record) {
                    $page->values()->create($record);
                }

                foreach ([
                    [
                        'description' => 'Independent, evidence-led quality and compliance support',
                        'display_order' => 1,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Practical experience of regulated provider environments',
                        'display_order' => 2,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'A ZIPROH team of experienced sector specialists',
                        'display_order' => 3,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Leadership development and workforce capability',
                        'display_order' => 4,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Policies, procedures and governance resources designed for use in practice',
                        'display_order' => 5,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Digital transformation that connects care, risk, workforce and governance',
                        'display_order' => 6,
                        'is_enabled' => true,
                    ],
                    [
                        'description' => 'Constructive challenge, coaching and implementation support',
                        'display_order' => 7,
                        'is_enabled' => true,
                    ],
                ] as $record) {
                    $page->bringItems()->create($record);
                }

                foreach ([
                    [
                        'title' => 'Evidence before opinion',
                        'description' => 'We listen, observe, test and triangulate before reaching conclusions.',
                        'display_order' => 1,
                        'is_enabled' => true,
                    ],
                    [
                        'title' => 'Coaching before criticism',
                        'description' => 'We challenge constructively and help teams build the capability to improve.',
                        'display_order' => 2,
                        'is_enabled' => true,
                    ],
                    [
                        'title' => 'Capability before dependency',
                        'description' => 'We aim to leave organisations stronger and more confident than we found them.',
                        'display_order' => 3,
                        'is_enabled' => true,
                    ],
                    [
                        'title' => 'Partnership before transaction',
                        'description' => 'We work alongside providers, step by step, sharing the work of improvement rather than simply describing what needs to change.',
                        'display_order' => 4,
                        'is_enabled' => true,
                    ],
                    [
                        'title' => 'Sustainability before short-term fixes',
                        'description' => 'We look beyond the immediate gap and help build systems that continue to work.',
                        'display_order' => 5,
                        'is_enabled' => true,
                    ],
                    [
                        'title' => 'Improvement before blame',
                        'description' => 'We examine causation and interactions while preserving clear individual and organisational accountability.',
                        'display_order' => 6,
                        'is_enabled' => true,
                    ],
                    [
                        'title' => 'Assurance must be earned',
                        'description' => 'We do not treat a badge, report or past inspection as permanent proof of organisational health.',
                        'display_order' => 7,
                        'is_enabled' => true,
                    ],
                    [
                        'title' => 'Governance enables care',
                        'description' => 'Governance is not paperwork above the service; it is how leaders make risk, responsibility and learning visible.',
                        'display_order' => 8,
                        'is_enabled' => true,
                    ],
                    [
                        'title' => 'Support through the journey',
                        'description' => 'The right ZIPROH team stays connected from understanding the position through implementation, embedding and review, so leaders gain the confidence and capability to continue.',
                        'display_order' => 9,
                        'is_enabled' => true,
                    ],
                ] as $record) {
                    $page->workingPrinciples()->create($record);
                }

                foreach ([
                    [
                        'image_path' => 'assets/img/ccaf-logo.png',
                        'image_alt' => 'C-CAF Care Consultant Accreditation Framework logo',
                        'name' => 'C-CAF Care Consultant Accreditation Framework logo',
                        'display_order' => 1,
                        'is_enabled' => true,
                        'image_width' => 900,
                        'image_height' => 248,
                    ],
                    [
                        'image_path' => 'assets/img/cyber-essentials-logo.png',
                        'image_alt' => 'Cyber Essentials logo',
                        'name' => 'Cyber Essentials logo',
                        'display_order' => 2,
                        'is_enabled' => true,
                        'image_width' => 900,
                        'image_height' => 340,
                    ],
                    [
                        'image_path' => 'assets/img/ico-logo.png',
                        'image_alt' => 'Information Commissioner\'s Office (ICO) logo',
                        'name' => 'Information Commissioner\'s Office (ICO) logo',
                        'display_order' => 3,
                        'is_enabled' => true,
                        'image_width' => 900,
                        'image_height' => 864,
                    ],
                ] as $record) {
                    $page->accreditations()->create($record);
                }

                foreach ([
                    [
                        'title' => 'Opening doors through education',
                        'description' => 'Through the Kuzovamunhu Foundation, we support primary-school education for children in Zimbabwe who have lost their parents, helping them build foundations for a brighter future.',
                        'image_path' => 'assets/img/kuzovamunhu-school-pupils.jpg',
                        'image_alt' => 'Group of primary school pupils in school uniform, supported by the Kuzovamunhu Foundation in Zimbabwe.',
                        'display_order' => 1,
                        'is_enabled' => true,
                    ],
                    [
                        'title' => 'Backing confidence through sport',
                        'description' => 'Our sponsorship of Ebbsfleet Women\'s Under-16s football team supports girls’ participation in grassroots sport, championing teamwork, confidence and a sense of belonging, on and off the pitch.',
                        'image_path' => 'assets/img/ebbsfleet-womens-u16s.jpg',
                        'image_alt' => 'Ebbsfleet Women\'s Under-16s football team posing together in their team kit on the pitch.',
                        'display_order' => 2,
                        'is_enabled' => true,
                    ],
                ] as $record) {
                    $page->socialInitiatives()->create($record);
                }

            }

            foreach ($values as $card) {
                $page->values()->where('image_path', $card['image_path'])
                    ->where(function ($query) {
                        $query->whereNull('image_alt')->orWhere('image_alt', '');
                    })->update(['image_alt' => $card['image_alt']]);
            }

            PageSeo::firstOrCreate(['page_key' => 'about'], [
                'meta_title' => 'About ZIPROH | ZIPROH',
                'meta_description' => 'ZIPROH helps health and social care providers understand how safe, effective and resilient their organisations really are, and act where improvement is needed.',
                'canonical_url' => '/about',
                'robots' => 'index,follow',
                'og_title' => 'About ZIPROH | ZIPROH',
                'og_description' => 'ZIPROH helps health and social care providers understand how safe, effective and resilient their organisations really are, and act where improvement is needed.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);
        });
    }
}
