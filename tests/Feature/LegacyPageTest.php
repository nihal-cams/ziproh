<?php

namespace Tests\Feature;

use App\Console\Commands\GenerateSitemap;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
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
    }

    public static function sites(): array
    {
        return [['http://localhost', '/ziproh/public'], ['https://www.ziproh.com', '']];
    }

    #[DataProvider('sites')]
    public function test_fixed_aliases_follow_publication_and_application_base(string $origin, string $base): void
    {
        $script = $base.'/index.php';
        $this->withServerVariables(['SCRIPT_NAME' => $script, 'SCRIPT_FILENAME' => '/var/www'.$script, 'PHP_SELF' => $script]);
        $root = $origin.$base;
        foreach (GenerateSitemap::FIXED_PAGES as $model => $keys) {
            $table = (new $model)->getTable();
            foreach ($keys as $key) {
                $alias = $root.'/'.($key === 'home' ? 'index' : $key).'.html';
                $target = $key === 'home' ? $root : $root.'/'.$key;
                $this->get($alias)->assertNotFound()->assertHeaderMissing('Location');
                DB::table($table)->insert(['page_key' => $key, 'is_published' => true]);
                $this->get($alias)->assertMovedPermanently()->assertHeader('Location', $target);
                $record = DB::table($table)->where('page_key', $key);
                $record->update(['is_published' => false]);
                $this->get($alias)->assertNotFound()->assertHeaderMissing('Location');
                $record->update(['is_published' => true]);
                $this->get($alias)->assertMovedPermanently()->assertHeader('Location', $target);
            }
        }
        $this->get($root.'/complete-provider-management.html')->assertMovedPermanently()
            ->assertHeader('Location', $root.'/complete-provider-management');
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
        DB::statement('CREATE TABLE general_settings (id INTEGER PRIMARY KEY)');
        DB::statement('CREATE TABLE contact_page_details (contact_career_page_id INTEGER, address TEXT, email TEXT, phone TEXT, vat_number TEXT)');
        DB::statement('CREATE TABLE additional_pages (id INTEGER PRIMARY KEY, page_key TEXT, name TEXT, slug TEXT, display_order INTEGER, is_published INTEGER)');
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
            $aliases = ["/$legacy-current.html", "/$legacy-previous.html", "/$prefix/previous"];
            foreach ($aliases as $alias) {
                $this->get($alias)->assertMovedPermanently()->assertRedirect("/$prefix/current");
            }
            DB::table($details)->update(['is_enabled' => false]);
            foreach ($aliases as $alias) {
                $this->get($alias)->assertNotFound();
            }
            DB::table($details)->update(['is_enabled' => true]);
            DB::table($pages)->update(['is_published' => false]);
            foreach ($aliases as $alias) {
                $this->get($alias)->assertNotFound();
            }
        }
    }
}
