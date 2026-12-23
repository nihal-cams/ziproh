<?php

namespace Tests\Feature;

use App\Models\AdditionalPage;
use App\Support\PublicNavigation;
use Database\Seeders;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PublicNavigationTest extends TestCase
{
    use RefreshDatabase;

    private const TABLES = [
        'home_pages', 'about_pages', 'ziproh_way_pages', 'roadmap_pages', 'offer_pages',
        'service_pages', 'insight_pages', 'case_study_pages', 'contact_career_pages', 'legal_pages',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            Seeders\ZiprohWaySeeder::class, Seeders\RoadmapSeeder::class,
            Seeders\OfferServicesSeeder::class, Seeders\InsightsSeeder::class,
            Seeders\CaseStudySeeder::class, Seeders\HomeSeeder::class, Seeders\AboutSeeder::class,
            Seeders\ContactSeeder::class, Seeders\CommunitySeeder::class, Seeders\PartnershipSeeder::class,
            Seeders\CareersSeeder::class, Seeders\CareerApplicationSeeder::class, Seeders\AssociateSeeder::class,
            Seeders\PrivacyPolicySeeder::class, Seeders\TermsAndConditionsSeeder::class, Seeders\AccessibilitySeeder::class,
        ]);
    }

    public function test_each_page_can_be_hidden_and_restored_without_reordering_other_menu_items(): void
    {
        foreach (self::TABLES as $table) {
            foreach (DB::table($table)->pluck('page_key') as $key) {
                DB::table($table)->where('page_key', $key)->update(['is_published' => false]);
                $this->assertMenuMatchesStatus();
                DB::table($table)->where('page_key', $key)->update(['is_published' => true]);
                $this->assertMenuMatchesStatus();
            }
        }
    }

    public function test_published_children_survive_unpublished_parents_and_empty_groups_disappear(): void
    {
        foreach (['ziproh_way_pages', 'offer_pages'] as $table) {
            DB::table($table)->update(['is_published' => false]);
        }
        DB::table('contact_career_pages')->where('page_key', 'contact')->update(['is_published' => false]);
        $this->assertMenuMatchesStatus();

        foreach (self::TABLES as $table) {
            DB::table($table)->update(['is_published' => false]);
        }
        $html = $this->assertMenuMatchesStatus();
        $xpath = $this->xpath($html);
        $this->assertSame(0, $xpath->query('//header//li | //header//button[contains(@class,"nav-caret")] | //footer//li')->length);
        $this->assertSame(0, $xpath->query('//footer//nav[@aria-label="Footer quick links"]')->length);

        DB::table('service_pages')->where('page_key', 'ziproh-academy')->update(['is_published' => true]);
        DB::table('contact_career_pages')->where('page_key', 'partner-with-ziproh')->update(['is_published' => true]);
        $html = $this->assertMenuMatchesStatus();
        $this->assertSame(0, $this->xpath($html)->query('//header//ul[contains(@class,"dropdown-menu")]')->length);
    }

    public function test_additional_pages_keep_their_order_and_disappear_when_unpublished_or_deleted(): void
    {
        $second = AdditionalPage::forceCreate(['page_key' => 'navigation-second', 'name' => 'Second custom page', 'slug' => 'second-custom', 'hero_title' => 'Second', 'body' => '<p>Second</p>', 'cta_heading' => 'Contact', 'cta_description' => 'Contact ZIPROH', 'cta_button_text' => 'Contact', 'cta_button_url' => '/contact', 'display_order' => 2, 'is_published' => true]);
        $first = AdditionalPage::forceCreate(['page_key' => 'navigation-first', 'name' => 'First custom page', 'slug' => 'first-custom', 'hero_title' => 'First', 'body' => '<p>First</p>', 'cta_heading' => 'Contact', 'cta_description' => 'Contact ZIPROH', 'cta_button_text' => 'Contact', 'cta_button_url' => '/contact', 'display_order' => 1, 'is_published' => true]);
        $this->get(route('services.complete-provider-management'))->assertOk()->assertSeeInOrder(['Accessibility', 'First custom page', 'Second custom page']);
        $first->update(['is_published' => false]);
        $this->get(route('services.complete-provider-management'))->assertOk()->assertDontSee('First custom page')->assertSee('Second custom page');
        $second->delete();
        $this->get(route('services.complete-provider-management'))->assertOk()->assertDontSee('Second custom page');
    }

    public function test_configured_header_destinations_respect_local_publication_but_preserve_external_links(): void
    {
        DB::table('contact_career_pages')->where('page_key', 'join-community')->update(['is_published' => false]);
        $this->get(route('services.complete-provider-management'))->assertOk();
        $navigation = app(PublicNavigation::class);
        $this->assertFalse($navigation->allowsDestination('/join-community?source=header'));
        $this->assertFalse($navigation->allowsDestination(url('/join-community').'#form'));
        $this->assertFalse($navigation->allowsDestination('/join-community/'));
        $this->assertTrue($navigation->allowsDestination('https://external.example/join-community'));
        $this->assertTrue($navigation->allowsDestination('#'));
        $this->assertTrue($navigation->allowsDestination('/staff-login'));
    }

    public function test_header_and_footer_share_one_status_query_and_one_additional_pages_query(): void
    {
        DB::enableQueryLog();
        DB::flushQueryLog();
        $this->get(route('services.complete-provider-management'))->assertOk();
        $queries = collect(DB::getQueryLog());
        DB::disableQueryLog();
        $this->assertCount(1, $queries->filter(fn ($query) => str_contains($query['query'], 'union all')));
        $this->assertCount(1, $queries->filter(fn ($query) => str_contains($query['query'], 'additional_pages')));
    }

    private function assertMenuMatchesStatus(): string
    {
        $status = [];
        foreach (self::TABLES as $table) {
            $status += DB::table($table)->pluck('is_published', 'page_key')->all();
        }
        $html = $this->get(route('services.complete-provider-management'))->assertOk()->getContent();
        $xpath = $this->xpath($html);
        $expectedHeader = [];
        foreach (config('public_navigation.header') as $group) {
            $items = array_values(array_filter($group['items'], fn ($item) => $status[$item['key']] ?? false));
            if (! $items) {
                continue;
            }
            if (count($items) === 1 || ($status[$group['items'][0]['key']] ?? false)) {
                $expectedHeader[] = route($items[0]['route']);
            }
            if (count($items) > 1) {
                foreach ($items as $item) {
                    $expectedHeader[] = route($item['route']);
                }
            }
        }
        $this->assertSame($expectedHeader, $this->hrefs($xpath, '//header//ul[contains(@class,"main-nav")]//a'));
        $expectedFooter = [];
        foreach (config('public_navigation.footer') as $item) {
            if ($status[$item['key']] ?? false) {
                $expectedFooter[] = route($item['route']);
            }
        }
        $this->assertSame($expectedFooter, $this->hrefs($xpath, '//footer//ul[contains(@class,"footer-links")]//a'));
        $this->assertSame(0, $xpath->query('//header//li[not(*)] | //header//ul[contains(@class,"dropdown-menu") and not(li)] | //footer//li[not(*)]')->length);
        $this->assertSame(($status['join-community'] ?? false) ? 1 : 0, $xpath->query('//header//div[contains(@class,"nav-actions")]/a[@href="'.route('contact.community').'"]')->length);

        return $html;
    }

    private function hrefs(DOMXPath $xpath, string $query): array
    {
        return array_map(fn ($node) => $node->getAttribute('href'), iterator_to_array($xpath->query($query)));
    }

    private function xpath(string $html): DOMXPath
    {
        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($document);
    }
}
