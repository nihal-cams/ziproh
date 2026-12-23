<?php

namespace Database\Seeders;

use App\Models\LegalPage;
use App\Models\PageSeo;
use App\Support\LegalPageContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PrivacyPolicySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $body = <<<'HTML'
<p>This notice explains how ZIPROH uses personal information when you visit ziproh.com, contact us, submit an application or enquiry, or ask to hear from us. It covers the public website. It does not cover personal information processed for clients through a care management system or under a separate client, learner, associate or employment arrangement; those arrangements have their own privacy information.</p>
<h2>Who is responsible for your information?</h2>
<p>ZIPROH (company number 16196675) is responsible for personal information collected through this website. Our registered address is 7 Boars Tye Road, Silver End, Witham, England, CM8 3QD. Contact us at <a href="mailto:admin@ziproh.com">admin@ziproh.com</a> or <a href="tel:03300434260">0330 043 4260</a>.</p>
<h2>Information we collect</h2>
<p>Depending on how you use the website, we may collect:</p>
<ul>
<li>contact details such as your name, email address, telephone number and organisation;</li>
<li>professional or work details such as your role, qualifications, professional registration, experience and information in a CV or application;</li>
<li>information you include in an enquiry, feedback, community or event form, including any attachments you choose to send;</li>
<li>account and service information if you use a ZIPROH portal, course or digital service linked from this website; and</li>
<li>technical information such as your IP address, device and browser details, pages visited, security logs and cookie preferences.</li>
</ul>
<p>Please do not send care records, service-user health information, safeguarding details or other sensitive personal information through a general website enquiry form. If we need this information to provide an agreed service, we will arrange an appropriate secure method and explain how it will be used.</p>
<h2>Why we use information and our legal reasons</h2>
<p>We use information only where we have a lawful reason to do so. Depending on the situation, that reason may be to take steps at your request before entering a contract, perform a contract, meet a legal obligation, pursue our legitimate interests, or act on your consent.</p>
<div class="table-responsive">
<table class="table table-compact table-bordered align-middle">
<thead>
<tr>
<th>
<strong>Purpose</strong>
</th>
<th>
<strong>Likely legal reason</strong>
</th>
</tr>
</thead>
<tbody>
<tr>
<td>Respond to an enquiry or discuss a possible service</td>
<td>Taking steps at your request before a contract; or our legitimate interest in responding to business enquiries.</td>
</tr>
<tr>
<td>Manage a client, course, event or digital-service relationship</td>
<td>Performing a contract; taking pre-contract steps; or meeting legal and accounting obligations.</td>
</tr>
<tr>
<td>Review a job, associate or partnership application</td>
<td>Taking steps at your request; our legitimate interests in assessing and managing applications; and, where relevant, meeting legal obligations.</td>
</tr>
<tr>
<td>Send optional news or updates</td>
<td>Your consent where required. You can withdraw it at any time.</td>
</tr>
<tr>
<td>Protect and maintain the website</td>
<td>Our legitimate interests in keeping the website secure, preventing misuse and maintaining reliable services.</td>
</tr>
<tr>
<td>Measure website use with non-essential analytics</td>
<td>Your consent where required by law and the cookie controls on the website.</td>
</tr>
</tbody>
</table>
</div>
<p>Where we rely on legitimate interests, those interests are to operate and improve our services, respond to organisations that contact us, manage applications and protect our systems. We consider the effect on people and their rights before relying on this basis.</p>
<h2>Information about other people</h2>
<p>If you include another person’s information in a message or application, please make sure you are allowed to share it and that they understand how it may be used. Do not submit someone else’s health, care, safeguarding or criminal-offence information through a general website form.</p>
<h2>Who may receive information</h2>
<p>We may share information with people who work for ZIPROH and suppliers who help us operate the website or deliver a service, such as website hosting, email, forms, customer relationship management, learning, payment, analytics and IT support providers. They may use the information only under our instructions or for the service they provide. We may also share information where required by law, with professional advisers, or as part of a business transfer. We do not sell personal information.</p>
<h2>How long we keep information</h2>
<p>We keep information only for as long as needed for the purpose for which it was collected, including legal, accounting, dispute-resolution and security needs. We apply documented retention periods and securely delete or anonymise information when it is no longer required.</p>
<h2>Your rights</h2>
<p>Depending on the circumstances, you may have the right to ask for access to your information, have inaccurate information corrected, request deletion or restriction, object to certain uses, or receive information you provided in a portable format. If we rely on consent, you can withdraw it at any time; this does not affect processing carried out before withdrawal. Some rights are subject to exceptions.</p>
<p>To make a request, email <a href="mailto:admin@ziproh.com">admin@ziproh.com</a>. We may need to confirm your identity before responding. You can also complain to the UK Information Commissioner’s Office (ICO) at ico.org.uk. We would welcome the chance to address your concern first.</p>
<h2>Automated decisions and security</h2>
<p>We do not use website information to make solely automated decisions that have a legal or similarly significant effect on you. We use appropriate technical and organisational safeguards to protect information, but no method of internet transmission or storage can be guaranteed completely secure.</p>
<h2>Changes and contact</h2>
<p>We may update this notice when our website, services or legal responsibilities change. The latest version will appear on this page with its updated date. For questions about this notice or how we handle information, email <a href="mailto:admin@ziproh.com">admin@ziproh.com</a> or call <a href="tel:03300434260">0330 043 4260</a>.</p>
HTML;

            LegalPage::firstOrCreate(['page_key' => 'privacy-policy'], [
                'hero_title' => 'Privacy Notice',
                'hero_image_path' => 'assets/img/hero-offer.jpg',
                'hero_accessible_label' => 'Privacy Notice',
                'last_updated_on' => '2026-11-16',
                'body' => LegalPageContent::clean($body),
                'cta_heading' => 'Talk to us about where your organisation stands today',
                'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                'cta_button_text' => 'Contact ZIPROH',
                'cta_button_url' => '/contact',
                'is_published' => true,
            ]);

            PageSeo::firstOrCreate(['page_key' => 'privacy-policy'], [
                'meta_title' => 'Privacy Notice | ZIPROH',
                'meta_description' => 'How ZIPROH collects, uses and protects your personal information.',
                'canonical_url' => '/privacy-policy',
                'robots' => 'index,follow',
                'og_title' => 'Privacy Notice | ZIPROH',
                'og_description' => 'How ZIPROH collects, uses and protects your personal information.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);
        });
    }
}
