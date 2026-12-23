<?php

namespace Tests\Feature;

use App\Console\Commands\GenerateSitemap;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LegacyPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        foreach (array_keys(GenerateSitemap::FIXED_PAGES) as $model) {
            $table = (new $model)->getTable();
            DB::statement("CREATE TABLE $table (id INTEGER PRIMARY KEY, page_key TEXT, is_published INTEGER)");
        }
        DB::statement('CREATE TABLE general_settings (id INTEGER PRIMARY KEY)');
        DB::statement('CREATE TABLE contact_page_details (contact_career_page_id INTEGER, address TEXT, email TEXT, phone TEXT, vat_number TEXT)');
        DB::statement('CREATE TABLE additional_pages (id INTEGER PRIMARY KEY, page_key TEXT, name TEXT, slug TEXT, display_order INTEGER, is_published INTEGER)');
    }

    public function test_removed_html_urls_use_the_public_404(): void
    {
        $paths = ['/complete-provider-management.html', '/insight-current.html', '/case-study-current.html'];
        foreach (GenerateSitemap::FIXED_PAGES as $keys) {
            foreach ($keys as $key) {
                $paths[] = '/'.($key === 'home' ? 'index' : $key).'.html';
            }
        }
        foreach ($paths as $path) {
            $this->get($path)->assertNotFound()->assertViewIs('front.404')->assertHeaderMissing('Location');
        }
    }

    public function test_way_requires_a_published_record_and_renders_its_cms_content(): void
    {
        $path = '/the-ziproh-way';
        $this->get($path)->assertNotFound()->assertDontSee('Understand your needs');
        DB::statement('ALTER TABLE ziproh_way_pages ADD hero_title TEXT');
        $way = DB::table('ziproh_way_pages');
        $way->insert(['page_key' => 'the-ziproh-way', 'is_published' => false, 'hero_title' => 'Published CMS heading']);
        $this->get($path)->assertNotFound()->assertDontSee('Published CMS heading');

        // Supply the empty relations consumed by the published page and its shared layout.
        DB::statement('CREATE TABLE page_seos (id INTEGER PRIMARY KEY, page_key TEXT)');
        foreach (['ziproh_way_journey_steps', 'ziproh_way_feel_cards'] as $table) {
            DB::statement("CREATE TABLE $table (id INTEGER PRIMARY KEY, ziproh_way_page_id INTEGER, is_enabled INTEGER, display_order INTEGER)");
        }
        $way->update(['is_published' => true]);
        $this->get($path)->assertOk()->assertSee('Published CMS heading')->assertDontSee('Understand your needs');
    }

    public function test_detail_aliases_and_old_slugs_still_respect_detail_and_parent_publication(): void
    {
        foreach ([
            ['insights', 'insight', 'insight_pages', 'insight_articles', 'insight_page_id', 'insight_slug_redirects', 'insight_article_id'],
            ['case-studies', 'case-study', 'case_study_pages', 'case_studies', 'case_study_page_id', 'case_study_slug_redirects', 'case_study_id'],
        ] as [$prefix, $legacy, $pages, $details, $parentKey, $redirects, $detailKey]) {
            DB::statement("CREATE TABLE $details (id INTEGER PRIMARY KEY, $parentKey INTEGER, slug TEXT, is_enabled INTEGER)");
            DB::statement("CREATE TABLE $redirects (id INTEGER PRIMARY KEY, $detailKey INTEGER, slug TEXT)");
            DB::table($pages)->insert(['id' => 1, 'page_key' => $prefix, 'is_published' => true]);
            DB::table($details)->insert(['id' => 1, $parentKey => 1, 'slug' => 'current', 'is_enabled' => true]);
            DB::table($redirects)->insert([$detailKey => 1, 'slug' => 'previous']);
            $alias = "/$prefix/previous";
            $this->get("/$legacy-current.html")->assertNotFound();
            $this->get("/$legacy-previous.html")->assertNotFound();
            $this->get($alias)->assertMovedPermanently()->assertRedirect("/$prefix/current");
            DB::table($details)->update(['is_enabled' => false]);
            $this->get($alias)->assertNotFound();
            DB::table($details)->update(['is_enabled' => true]);
            DB::table($pages)->update(['is_published' => false]);
            $this->get($alias)->assertNotFound();
        }
    }
}
