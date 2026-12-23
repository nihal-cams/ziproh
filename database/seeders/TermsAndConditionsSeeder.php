<?php

namespace Database\Seeders;

use App\Models\LegalPage;
use App\Models\PageSeo;
use App\Support\LegalPageContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TermsAndConditionsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $body = <<<'HTML'
<p>These terms explain the rules for using ziproh.com. By using the website, you agree to follow them. If you do not agree, please do not use the website. These terms cover access to and use of the public website only. They do not form a contract for consultancy, training, a digital product or any other paid service.</p>
<h2>Who we are</h2>
<p>The website is operated by ZIPROH (company number 16196675), registered in England and Wales. Our registered address is 7 Boars Tye Road, Silver End, Witham, England, CM8 3QD. Contact us at <a href="mailto:admin@ziproh.com">admin@ziproh.com</a> or <a href="tel:03300434260">0330 043 4260</a>. Our VAT number shown on the website is 525212329.</p>
<h2>Using the website</h2>
<p>You may use the website for lawful purposes and in a way that does not interfere with other people’s use or compromise its security. You must not misuse the site, attempt unauthorised access, introduce malicious code, or use its content in a way that infringes another person’s rights.</p>
<p>We may suspend, change or withdraw any part of the website for maintenance, security or operational reasons. We will try to keep the website available, but we do not guarantee uninterrupted or error-free access.</p>
<h2>Website information and professional advice</h2>
<p>The website describes ZIPROH’s services and provides general information. It is not legal, clinical, regulatory or other professional advice for a particular situation. Content may not reflect the latest law, guidance or circumstances. You should obtain advice suited to your organisation before acting on it. A conversation, enquiry or application through the website does not create an adviser-client relationship, a service contract, or a promise of a role, course place or associate engagement.</p>
<p>Any consultancy, inspection-readiness, training, compliance or digital service is governed by a separate written proposal, contract, booking confirmation or service terms. Where those documents conflict with these website terms, the specific service agreement applies to that service.</p>
<h2>Courses, bookings and paid services</h2>
<p>These website terms do not set booking, cancellation, refund, course-access or digital-content conditions. If ZIPROH accepts online bookings or payments through this website or a linked checkout, the relevant service-specific terms and required pre-contract information must be presented before the order is placed and confirmed in a form the customer can keep.</p>
<h2>Intellectual property</h2>
<p>Unless we say otherwise, the website content, ZIPROH name and branding are owned by ZIPROH or used under licence. You may view and print pages for your own internal, non-commercial reference. You must not republish, adapt, sell or commercially exploit website materials without our written permission, except where the law permits.</p>
<h2>External links and third-party services</h2>
<p>Links to third-party websites or services are provided for convenience. We do not control or endorse their content, availability or privacy practices. Your use of a third-party service is subject to its own terms and notices.</p>
<h2>Our responsibility</h2>
<p>We take reasonable care when preparing website content, but we do not guarantee that it is complete, accurate or up to date. To the extent permitted by law, we exclude implied terms and are not liable for loss arising from your use of, or inability to use, the public website or reliance on its general information. This does not exclude or limit liability that cannot lawfully be excluded or limited, including liability for fraud or for death or personal injury caused by negligence.</p>
<h2>Privacy and accessibility</h2>
<p>Our Privacy Notice and Cookie Policy explain how website information and technologies are used. Our Accessibility Statement explains our approach and how to report an access issue.</p>
<h2>Changes and law</h2>
<p>We may update these terms by publishing a revised version here. The updated date will show when changes take effect. These terms are governed by the law of England and Wales. The courts of England and Wales will have jurisdiction, subject to any rights you may have under applicable law.</p>
HTML;

            LegalPage::firstOrCreate(['page_key' => 'terms-and-conditions'], [
                'hero_title' => 'Website Terms of Use',
                'hero_image_path' => 'assets/img/hero-offer.jpg',
                'hero_accessible_label' => 'Website Terms of Use',
                'last_updated_on' => '2026-11-16',
                'body' => LegalPageContent::clean($body),
                'cta_heading' => 'Talk to us about where your organisation stands today',
                'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                'cta_button_text' => 'Contact ZIPROH',
                'cta_button_url' => '/contact',
                'is_published' => true,
            ]);

            PageSeo::firstOrCreate(['page_key' => 'terms-and-conditions'], [
                'meta_title' => 'Website Terms of Use | ZIPROH',
                'meta_description' => 'The terms that apply to your use of the ZIPROH website.',
                'canonical_url' => '/terms-and-conditions',
                'robots' => 'index,follow',
                'og_title' => 'Website Terms of Use | ZIPROH',
                'og_description' => 'The terms that apply to your use of the ZIPROH website.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);
        });
    }
}
