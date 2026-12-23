<?php

namespace Database\Seeders;

use App\Models\ContactCareerPage;
use App\Models\PageSeo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CareersSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $page = ContactCareerPage::firstOrCreate(['page_key' => 'careers'], [
                'hero_title' => 'Careers at ZIPROH',
                'hero_accessible_label' => 'Careers at ZIPROH',
                'hero_image_path' => 'assets/img/hero-team.jpg',
                'copy' => [
                    'intro_heading' => 'Do meaningful work with a team committed to stronger organisations and better care.',
                    'intro_description' => 'ZIPROH is recruiting on behalf of our valued clients. We also offer role-specific training to support a strong match between candidates and employers, helping successful applicants enter their roles prepared to contribute effectively from the outset.',
                    'listing_guidance' => 'Expand a role to see the details and apply.',
                    'listing_note' => 'Opportunities are subject to current client and business needs. Applications are reviewed against current and emerging roles.',
                ],
            ]);
            $headings = [
                'description_heading' => $page->copy['description_heading'] ?? 'Job description',
                'responsibilities_heading' => $page->copy['responsibilities_heading'] ?? 'Key responsibilities',
                'qualifications_heading' => $page->copy['qualifications_heading'] ?? 'Required qualifications and experience',
                'information_heading' => $page->copy['information_heading'] ?? 'Additional information',
                'apply_button' => $page->copy['apply_button'] ?? 'Apply Now',
            ];
            if (! $page->wasRecentlyCreated) {
                foreach ($page->vacancies as $vacancy) {
                    if (blank($vacancy->apply_button_url)) {
                        $role = array_search($vacancy->title, config('career_roles'), true);
                        $vacancy->apply_button_url = '/career-application?'.http_build_query(['role' => $role === false ? $vacancy->title : $role]);
                    }
                    foreach ($headings as $field => $value) {
                        if (blank($vacancy->$field)) {
                            $vacancy->$field = $value;
                        }
                    }
                    if ($vacancy->isDirty()) {
                        $vacancy->save();
                    }
                }
                $page->copy = Arr::except($page->copy, array_keys($headings));
                if ($page->isDirty('copy')) {
                    $page->save();
                }
                $page->sections()->whereIn('label', ['Hero', 'Introduction', 'Opportunities'])->delete();

                return;
            }
            PageSeo::firstOrCreate(['page_key' => $page->page_key], ['meta_title' => 'Careers at ZIPROH | Health and Social Care Opportunities', 'meta_description' => 'Explore current and emerging career opportunities with ZIPROH and its clients, with role-specific training to help candidates prepare for their next role.', 'canonical_url' => '/careers', 'robots' => 'index,follow', 'og_title' => 'Careers at ZIPROH | Health and Social Care Opportunities', 'og_description' => 'Explore current and emerging career opportunities with ZIPROH and its clients, with role-specific training to help candidates prepare for their next role.', 'og_image_path' => 'assets/img/ziproh-shared-og.jpg']);
            foreach ([
                [
                    'title' => 'Registered Manager',
                    'reference' => 'Job Reference: REF-TBC',
                    'organisation' => 'ZIPROH',
                    'location' => 'London',
                    'employment_type' => 'Full-time, permanent (5 days per week, office-based)',
                    'salary' => 'Competitive salary, negotiable depending on qualifications and experience.',
                    'description' => 'We are seeking an experienced Registered Manager to lead a domiciliary care service in London. You will oversee the safe and reliable delivery of care in people\'s own homes, lead the staff team and maintain clear oversight of quality, safeguarding and regulatory responsibilities.
The role suits a confident leader who can support staff, respond promptly when needs change and build good working relationships with people receiving care, their families, commissioners and health professionals.',
                    'responsibilities' => 'Lead the day-to-day running of the domiciliary care service and promote safe, respectful, person-centred support.
Maintain oversight of assessments, care plans, risk assessments and reviews so that they reflect each person\'s current needs, choices and outcomes.
Monitor safeguarding, incidents, complaints, medicines concerns and other risks, ensuring that actions are recorded, followed up and escalated appropriately.
Recruit, induct, supervise and develop staff; monitor training, competence, attendance and performance.
Plan and monitor care delivery, including rotas, continuity, missed or late visits and appropriate cover.
Complete audits and quality checks, review findings and make sure improvement actions are completed and checked for impact.
Maintain accurate service records and provide information for CQC, local authority and internal reviews when required.
Build constructive relationships with people using the service, families, staff and external professionals.',
                    'qualifications' => 'Substantial experience managing or leading a CQC-regulated domiciliary care service, with evidence of achieving safe and consistent care.
Experience as a Registered Manager, or the skills and experience needed to meet the provider\'s and CQC\'s registration requirements for this role.
A Level 5 qualification in Leadership and Management for Adult Care, or an equivalent relevant qualification; willingness to complete further study may be considered where appropriate.
Good working knowledge of safeguarding, care planning, risk management, medicines practice, staff supervision and quality assurance in home care.
Strong leadership, communication, organisation and decision-making skills, including the ability to respond calmly to urgent concerns.
Confident use of care management systems and standard office software.',
                    'additional_information' => 'Appointment will be subject to satisfactory references and role-appropriate pre-employment checks, including a DBS check where required.
Applications will be reviewed as received unless the employer sets a closing date.',
                ],
                [
                    'title' => 'Registered Manager',
                    'reference' => 'Job Reference: REF-TBC',
                    'organisation' => '-',
                    'location' => 'London',
                    'employment_type' => 'Full-time, permanent (5 days per week, office-based)',
                    'salary' => 'Competitive salary, negotiable depending on qualifications and experience.',
                    'description' => 'We are seeking an experienced Registered Manager to lead a domiciliary care service in London. You will oversee the safe and reliable delivery of care in people\'s own homes, lead the staff team and maintain clear oversight of quality, safeguarding and regulatory responsibilities.
The role suits a confident leader who can support staff, respond promptly when needs change and build good working relationships with people receiving care, their families, commissioners and health professionals.',
                    'responsibilities' => 'Lead the day-to-day running of the domiciliary care service and promote safe, respectful, person-centred support.
Maintain oversight of assessments, care plans, risk assessments and reviews so that they reflect each person\'s current needs, choices and outcomes.
Monitor safeguarding, incidents, complaints, medicines concerns and other risks, ensuring that actions are recorded, followed up and escalated appropriately.
Recruit, induct, supervise and develop staff; monitor training, competence, attendance and performance.
Plan and monitor care delivery, including rotas, continuity, missed or late visits and appropriate cover.
Complete audits and quality checks, review findings and make sure improvement actions are completed and checked for impact.
Maintain accurate service records and provide information for CQC, local authority and internal reviews when required.
Build constructive relationships with people using the service, families, staff and external professionals.',
                    'qualifications' => 'Substantial experience managing or leading a CQC-regulated domiciliary care service, with evidence of achieving safe and consistent care.
Experience as a Registered Manager, or the skills and experience needed to meet the provider\'s and CQC\'s registration requirements for this role.
A Level 5 qualification in Leadership and Management for Adult Care, or an equivalent relevant qualification; willingness to complete further study may be considered where appropriate.
Good working knowledge of safeguarding, care planning, risk management, medicines practice, staff supervision and quality assurance in home care.
Strong leadership, communication, organisation and decision-making skills, including the ability to respond calmly to urgent concerns.
Confident use of care management systems and standard office software.',
                    'additional_information' => 'Appointment will be subject to satisfactory references and role-appropriate pre-employment checks, including a DBS check where required.
Applications will be reviewed as received unless the employer sets a closing date.',
                ],
                [
                    'title' => 'Deputy Registered Manager',
                    'reference' => 'Job Reference: REF-TBC',
                    'organisation' => 'ZIPROH',
                    'location' => 'London',
                    'employment_type' => 'Full-time, permanent (5 days per week, office-based)',
                    'salary' => 'Competitive salary, negotiable depending on qualifications and experience.',
                    'description' => 'We are looking for an experienced Deputy Registered Manager to support the leadership of a domiciliary care service in London. Working closely with the Registered Manager, you will help coordinate daily operations, support staff and maintain consistent standards of care.
This is a hands-on role for someone who is organised, approachable and confident following up care and compliance matters. You will deputise for the Registered Manager when agreed and help ensure that concerns are acted on promptly.',
                    'responsibilities' => 'Support the Registered Manager with the daily running of the service and provide management cover when delegated.
Help coordinate referrals, assessments, care plans, risk assessments and reviews.
Monitor rotas, visit delivery and care records, following up gaps, changes or missed visits with the relevant staff.
Support recruitment, induction, supervision, training and ongoing staff development.
Help monitor safeguarding concerns, incidents, complaints, medicines issues and other risks, escalating matters promptly.
Complete or support audits, spot checks and quality monitoring, and track agreed improvement actions.
Maintain clear and accurate records and support responses to people receiving care, families and professionals.
Promote a respectful, person-centred culture and raise concerns when practice or service delivery falls short.',
                    'qualifications' => 'Experience in a supervisory or management role within domiciliary care or a closely related adult social care service.
A Level 3 qualification in Adult Care or equivalent; a Level 5 management qualification, or willingness to work towards it, is desirable.
Working knowledge of safeguarding, care planning, risk assessment, medicines processes and staff support.
Experience supporting quality checks, care records, rota coordination or compliance follow-up.
Good communication and organisational skills, with confidence prioritising work and escalating concerns.
Confidence using care management and office systems; a full UK driving licence and access to transport may be useful for community visits.',
                    'additional_information' => 'Appointment will be subject to satisfactory references and role-appropriate pre-employment checks, including a DBS check where required.
Applications will be reviewed as received unless the employer sets a closing date.',
                ],
                [
                    'title' => 'Office Administrator',
                    'reference' => 'Job Reference: REF-TBC',
                    'organisation' => 'ZIPROH',
                    'location' => 'London',
                    'employment_type' => 'Full-time, permanent (5 days per week, office-based)',
                    'salary' => 'Competitive salary, negotiable depending on qualifications and experience.',
                    'description' => 'We are seeking an organised and reliable Office Administrator to support the daily running of a domiciliary care service in London. You will help keep information accurate and up to date, respond to calls and emails, and provide practical administrative support to care coordinators and managers.
The role requires care with confidential information, a professional manner and the ability to manage several tasks while keeping colleagues informed about outstanding actions.',
                    'responsibilities' => 'Answer and direct incoming calls, emails and general enquiries in a polite and timely way.
Update client, staff and service records accurately using the provider\'s care management and office systems.
Prepare letters, emails, meeting papers, logs and other routine documents.
Support care coordinators with rota information, visit records and follow-up of missing or incomplete details.
Assist with staff recruitment and onboarding administration, such as arranging interviews and tracking documents or checks.
Maintain filing systems and help ensure records are stored securely and can be retrieved when needed.
Support meetings, diary management, action tracking and preparation of basic reports or management information.
Pass safeguarding concerns, incidents, complaints and urgent service issues to the appropriate manager without delay.',
                    'qualifications' => 'Previous experience in an office, administration, reception or customer service role.
Good written and spoken communication, accurate data entry and strong attention to detail.
Confident use of Microsoft Word, Excel, Outlook and online systems, with willingness to learn care software.
Ability to organise a varied workload, meet deadlines and ask for guidance when a matter needs escalation.
A discreet and professional approach to confidential and sensitive information.
Experience in health or social care administration is desirable. Knowledge of care records, recruitment administration or GDPR is also an advantage.',
                    'additional_information' => 'The role is based at the provider\'s office in London and is office-based five days per week.
Appointment will be subject to satisfactory references and role-appropriate pre-employment checks.
Applications will be reviewed as received unless the employer sets a closing date.',
                ],
            ] as $order => $record) {
                $role = array_search($record['title'], config('career_roles'), true);
                $page->vacancies()->create($record + $headings + [
                    'apply_button_url' => '/career-application?'.http_build_query(['role' => $role === false ? $record['title'] : $role]),
                    'display_order' => $order + 1,
                ]);
            }
        });
    }
}
