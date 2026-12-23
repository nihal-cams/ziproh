<?php

namespace Tests\Feature;

use App\Console\Commands\GenerateSitemap;
use App\Models\AdditionalPage;
use App\Models\InsightArticle;
use App\Models\InsightPage;
use App\Models\PageSeo;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class GenerateSitemapTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');

        foreach (array_keys(GenerateSitemap::FIXED_PAGES) as $model) {
            $table = (new $model)->getTable();
            DB::statement("CREATE TABLE $table (id INTEGER PRIMARY KEY, page_key TEXT, is_published INTEGER, created_at TEXT, updated_at TEXT)");
        }
        DB::statement('CREATE TABLE additional_pages (id INTEGER PRIMARY KEY, page_key TEXT, slug TEXT, is_published INTEGER, created_at TEXT, updated_at TEXT)');
        DB::statement('CREATE TABLE insight_articles (id INTEGER PRIMARY KEY, insight_page_id INTEGER, page_key TEXT, slug TEXT, is_enabled INTEGER, updated_at TEXT, created_at TEXT)');
        DB::statement('CREATE TABLE case_studies (id INTEGER PRIMARY KEY, case_study_page_id INTEGER, page_key TEXT, slug TEXT, is_enabled INTEGER, updated_at TEXT, created_at TEXT)');
        DB::statement('CREATE TABLE page_seos (id INTEGER PRIMARY KEY, page_key TEXT, robots TEXT, updated_at TEXT, created_at TEXT)');
    }

    public function test_command_generates_only_current_public_indexable_urls(): void
    {
        foreach (GenerateSitemap::FIXED_PAGES as $model => $keys) {
            foreach ($keys as $key) {
                DB::table((new $model)->getTable())->insert(['page_key' => $key, 'is_published' => $key !== 'about']);
            }
        }
        DB::table('page_seos')->insert(['page_key' => 'privacy-policy', 'robots' => 'NOINDEX, follow']);
        foreach (['insight_articles' => 'insight_page_id', 'case_studies' => 'case_study_page_id'] as $table => $parent) {
            foreach (['published', 'disabled', 'no-index', 'wrong-parent'] as $slug) {
                DB::table($table)->insert([$parent => $slug === 'wrong-parent' ? 999 : 1, 'page_key' => "$table-$slug",
                    'slug' => $slug, 'is_enabled' => $slug !== 'disabled']);
            }
            DB::table('page_seos')->insert(['page_key' => "$table-no-index", 'robots' => 'noindex,nofollow']);
        }
        foreach (['newsroom', 'admin', 'about.html', 'contact', 'draft'] as $slug) {
            DB::table('additional_pages')->insert(['slug' => $slug, 'page_key' => 'extra-'.$slug, 'is_published' => $slug !== 'draft']);
        }

        foreach (['http://localhost/ziproh/public', 'https://www.ziproh.com'] as $base) {
            config(['app.url' => $base]);
            $this->assertSame(0, Artisan::call('sitemap:generate'));
            $urls = $this->urls();
            $this->assertCount(21, $urls);
            $this->assertCount(21, array_unique($urls));
            foreach (['/', '/insights/published', '/case-studies/published', '/newsroom', '/contact'] as $path) {
                $this->assertContains($base.$path, $urls);
            }
            foreach (['/about', '/privacy-policy', '/about.html', '/draft', '/admin', '/insights/no-index', '/case-studies/disabled', '/insights/wrong-parent'] as $path) {
                $this->assertNotContains($base.$path, $urls);
            }
        }
    }

    public function test_committed_cms_changes_rebuild_once_and_rollbacks_leave_xml_untouched(): void
    {
        config(['app.url' => 'https://example.test']);
        $builds = 0;
        DB::listen(static function ($query) use (&$builds) {
            if (str_contains($query->sql, 'union all')) {
                $builds++;
            }
        });
        $page = InsightPage::forceCreate(['page_key' => 'insights', 'is_published' => true]);
        $article = InsightArticle::forceCreate(['page_key' => 'article', 'slug' => 'first', 'is_enabled' => true, 'insight_page_id' => $page->id]);
        $extra = AdditionalPage::forceCreate(['page_key' => 'extra', 'slug' => 'extra', 'is_published' => true]);
        $this->app->terminate();
        $this->assertSame(1, $builds);
        $this->assertCount(3, $this->urls());

        DB::beginTransaction();
        $article->update(['slug' => 'rolled-back']);
        DB::rollBack();
        $this->app->terminate();
        $this->assertSame(1, $builds);

        DB::transaction(function () use ($article, $extra) {
            $article->update(['slug' => 'second']);
            PageSeo::create(['page_key' => 'extra', 'robots' => 'noindex,follow']);
            $extra->update(['is_published' => false]);
        });
        $this->app->terminate();
        $this->assertSame(2, $builds);
        $this->assertEqualsCanonicalizing(['https://example.test/insights', 'https://example.test/insights/second'], $this->urls());

        $page->update(['is_published' => false]);
        $this->app->terminate();
        $this->assertSame([], $this->urls());
        $page->update(['is_published' => true]);
        $this->app->terminate();
        $this->assertCount(2, $this->urls());
        $article->update(['is_enabled' => false]);
        $this->app->terminate();
        $this->assertCount(1, $this->urls());
        $article->update(['is_enabled' => true]);
        $this->app->terminate();
        $this->assertCount(2, $this->urls());
        $article->delete();
        $this->app->terminate();
        $this->assertSame(['https://example.test/insights'], $this->urls());
        $extra->update(['is_published' => true]);
        $this->app->terminate();
        $this->assertSame(['https://example.test/insights'], $this->urls());
        PageSeo::where('page_key', 'extra')->firstOrFail()->update(['robots' => 'index,follow']);
        $this->app->terminate();
        $this->assertContains('https://example.test/extra', $this->urls());
    }

    private function urls(): array
    {
        $xml = simplexml_load_file(config('sitemap.output_path'));
        $xml->registerXPathNamespace('sm', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        return array_map('strval', $xml->xpath('/sm:urlset/sm:url/sm:loc'));
    }
}
