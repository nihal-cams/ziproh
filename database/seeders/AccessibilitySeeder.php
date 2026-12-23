<?php

namespace Database\Seeders;

use App\Models\LegalPage;
use App\Models\PageSeo;
use App\Support\LegalPageContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccessibilitySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $body = <<<'HTML'
<p>ZIPROH wants as many people as possible to be able to use ziproh.com. This statement describes the standard we aim for, known limitations and how to contact us if you have difficulty using the website.</p>
<h2>Our target</h2>
<p>We aim for the website to meet the Web Content Accessibility Guidelines (WCAG) 2.2 Level AA. This is a target and is not a claim that every page has been tested or currently meets every success criterion. We will update this statement as our accessibility testing progresses.</p>
<h2>What we do</h2>
<p>We aim to use clear page headings, descriptive links, keyboard-accessible navigation, readable text and form labels. We also aim to respect reduced-motion preferences where animations are used. We review accessibility when pages are created or changed and welcome reports from visitors.</p>
<h2>Tell us about an accessibility problem</h2>
<p>If you find a problem or need information in another format, email <a href="mailto:admin@ziproh.com">admin@ziproh.com</a> or call <a href="tel:03300434260">0330 043 4260</a>. Please tell us which page or service you were using and what you were trying to do. We will respond as soon as we can and explain what we can do next.</p>
<h2>If we cannot resolve the problem</h2>
<p>If we cannot resolve the problem, we will explain the next steps and any appropriate external route available to you.</p>
<h2>Technical information</h2>
<p>This website is intended to work with current versions of common browsers and assistive technologies.</p>
HTML;

            LegalPage::firstOrCreate(['page_key' => 'accessibility'], [
                'hero_title' => 'Accessibility Statement',
                'hero_image_path' => 'assets/img/hero-offer.jpg',
                'hero_accessible_label' => 'Accessibility Statement',
                'last_updated_on' => '2026-11-16',
                'body' => LegalPageContent::clean($body),
                'cta_heading' => 'Talk to us about where your organisation stands today',
                'cta_description' => 'Start with an honest, evidence-led conversation about quality, compliance, leadership and digital oversight',
                'cta_button_text' => 'Contact ZIPROH',
                'cta_button_url' => '/contact',
                'is_published' => true,
            ]);

            PageSeo::firstOrCreate(['page_key' => 'accessibility'], [
                'meta_title' => 'Accessibility Statement | ZIPROH',
                'meta_description' => 'ZIPROH’s commitment to an accessible website.',
                'canonical_url' => '/accessibility',
                'robots' => 'index,follow',
                'og_title' => 'Accessibility Statement | ZIPROH',
                'og_description' => 'ZIPROH’s commitment to an accessible website.',
                'og_image_path' => 'assets/img/ziproh-shared-og.jpg',
            ]);
        });
    }
}
