<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminSidebarTest extends TestCase
{
    private function sidebar(string $path): DOMXPath
    {
        $request = Request::create('/admin'.$path);
        $route = app('router')->getRoutes()->match($request);
        $request->setRouteResolver(fn () => $route);
        $this->app->instance('request', $request);
        $document = new DOMDocument;
        $document->loadHTML(view('partials.admin.sidebar')->render(), LIBXML_NOERROR | LIBXML_NOWARNING);

        return new DOMXPath($document);
    }

    public function test_groups_order_labels_and_direct_destinations(): void
    {
        $xpath = $this->sidebar('/');
        $headings = array_map(fn ($node) => trim($node->textContent), iterator_to_array($xpath->query('//section/h2')));
        $this->assertSame(['Core Pages', 'Services', 'Contact & Community', 'Careers & Recruitment', 'Legal Pages', 'Others'], $headings);
        $links = $xpath->query('//nav//a');
        $this->assertCount(23, $links);
        $this->assertSame([
            'Dashboard', 'Home', 'About', 'The ZIPROH Way', 'Our Roadmap', 'Case Studies', 'Insights',
            'The ZIPROH Offer', 'Quality & Compliance', 'ZIPROH Academy', 'ZIPROH Compliance Centre', 'ZIPROH Digital Transformation',
            'Contact Us', 'Join the ZIPROH Community', 'Partner with ZIPROH',
            'Careers at ZIPROH', 'Career Application', 'Become a ZIPROH Associate',
            'Privacy Policy', 'Terms & Conditions', 'Accessibility', 'Additional Pages', 'General Settings',
        ], array_map(fn ($node) => trim($node->textContent), iterator_to_array($links)));
        foreach ($links as $link) {
            $this->assertStringContainsString('/admin', $link->getAttribute('href'));
            $this->assertFalse($link->hasAttribute('data-bs-toggle'));
            $this->assertCount(1, $xpath->query('.//i[@aria-hidden="true"]', $link));
        }
    }

    public static function screens(): array
    {
        return [
            ['/', 'Dashboard'], ['/home', 'Home'], ['/home/slides/create', 'Home'], ['/home/provider-cards/1/edit', 'Home'],
            ['/about/values/create', 'About'], ['/ziproh-way/steps', 'The ZIPROH Way'], ['/ziproh-way/cards/1/edit', 'The ZIPROH Way'],
            ['/roadmap/stages/1/edit', 'Our Roadmap'], ['/roadmap/items/create', 'Our Roadmap'],
            ['/case-studies/studies/create', 'Case Studies'], ['/case-studies/studies/1/edit', 'Case Studies'],
            ['/insights/categories', 'Insights'], ['/insights/articles/create', 'Insights'], ['/insights/articles/1/edit', 'Insights'],
            ['/offer/cards/1/edit', 'The ZIPROH Offer'],
            ['/services/quality-compliance/sections/1/items/create', 'Quality & Compliance'],
            ['/services/ziproh-academy/sections/1/edit', 'ZIPROH Academy'], ['/academy/courses/1/edit', 'ZIPROH Academy'],
            ['/services/compliance-centre/sections', 'ZIPROH Compliance Centre'],
            ['/services/digital-transformation/sections/1/items/1/edit', 'ZIPROH Digital Transformation'],
            ['/contact', 'Contact Us'], ['/contact/items/create', 'Contact Us'], ['/submissions/contact/1', 'Contact Us'],
            ['/join-community/items/1/edit', 'Join the ZIPROH Community'], ['/submissions/join-community', 'Join the ZIPROH Community'],
            ['/partner-with-ziproh', 'Partner with ZIPROH'], ['/submissions/partner-with-ziproh/1', 'Partner with ZIPROH'],
            ['/careers/items/1/edit', 'Careers at ZIPROH'], ['/career-application', 'Career Application'],
            ['/submissions/career-application/1', 'Career Application'], ['/become-associate/items', 'Become a ZIPROH Associate'],
            ['/submissions/become-associate/1', 'Become a ZIPROH Associate'],
            ['/privacy-policy', 'Privacy Policy'], ['/terms-and-conditions', 'Terms & Conditions'], ['/accessibility', 'Accessibility'],
            ['/additional-pages/create', 'Additional Pages'], ['/additional-pages/1/edit', 'Additional Pages'],
            ['/general-settings', 'General Settings'], ['/testimonials', 'Home'],
        ];
    }

    #[DataProvider('screens')]
    public function test_parent_highlight_on_related_screens(string $path, string $label): void
    {
        $xpath = $this->sidebar($path);
        $active = $xpath->query('//nav//a[@aria-current="page"]');
        $this->assertCount(1, $active);
        $this->assertSame($label, trim($active->item(0)->textContent));
        $this->assertStringContainsString('active', $active->item(0)->getAttribute('class'));
    }
}
