<?php

namespace Tests\Feature;

use App\Models\ZiprohWayPage;
use Database\Seeders\ZiprohWaySeeder;
use Database\Seeders\RoadmapSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ZiprohWayNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_navigation_follows_publication_changes_without_stale_status_or_lost_links(): void
    {
        $this->seed([ZiprohWaySeeder::class, RoadmapSeeder::class]);
        $url = route('services.complete-provider-management');
        $published = $this->get($url)->assertOk()->getContent();
        $this->assertWayLinks($published, 2, 1);

        $page = ZiprohWayPage::where('page_key', 'the-ziproh-way')->firstOrFail();
        $page->update(['is_published' => false]);

        $unpublished = $this->get($url)->assertOk()->getContent();
        $this->assertWayLinks($unpublished, 0, 0);
        $this->get(route('way.index'))->assertNotFound();

        foreach (['//header', '//footer'] as $region) {
            $this->assertSame($this->otherLinks($published, $region), $this->otherLinks($unpublished, $region));
        }

        $xpath = $this->xpath($unpublished);
        $this->assertSame(1, $xpath->query('//header//a[@href="'.route('roadmap.index').'"]')->length);
        $this->assertSame(0, $xpath->query('//header//button[@aria-label="Show The ZIPROH Way pages"]')->length);
        $this->assertSame(0, $xpath->query('//header//li[not(*)] | //footer//li[not(*)]')->length);

        $page->update(['is_published' => true]);
        $restored = $this->get($url)->assertOk()->getContent();
        $this->assertWayLinks($restored, 2, 1);
        $this->assertSame($this->otherLinks($published, '//header'), $this->otherLinks($restored, '//header'));
        $this->get(route('way.index'))->assertOk();
    }

    public function test_header_and_footer_share_one_publication_query_per_request(): void
    {
        $this->seed(ZiprohWaySeeder::class);
        DB::enableQueryLog();
        DB::flushQueryLog();

        $this->get(route('services.complete-provider-management'))->assertOk();

        $queries = collect(DB::getQueryLog())->filter(fn ($query) => str_contains($query['query'], 'ziproh_way_pages'));
        DB::disableQueryLog();
        $this->assertCount(1, $queries);
        $this->assertStringContainsString('union all', strtolower($queries->first()['query']));
    }

    public function test_missing_page_record_does_not_create_a_dead_navigation_link(): void
    {
        $html = $this->get(route('services.complete-provider-management'))->assertOk()->getContent();
        $this->assertWayLinks($html, 0, 0);
    }

    private function assertWayLinks(string $html, int $headerCount, int $footerCount): void
    {
        $xpath = $this->xpath($html);
        $href = '[@href="'.route('way.index').'"]';
        $this->assertSame($headerCount, $xpath->query('//header//a'.$href)->length);
        $this->assertSame($footerCount, $xpath->query('//footer//a'.$href)->length);
    }

    private function otherLinks(string $html, string $region): array
    {
        $links = [];
        foreach ($this->xpath($html)->query($region.'//a') as $link) {
            if ($link->getAttribute('href') !== route('way.index')) {
                $links[] = [$link->getAttribute('href'), trim($link->textContent)];
            }
        }

        return $links;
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
