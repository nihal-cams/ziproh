<?php

namespace Tests\Feature;

use App\Models\InsightArticle;
use App\Models\InsightCategory;
use App\Models\InsightPage;
use App\Models\InsightSlugRedirect;
use App\Models\PageSeo;
use App\Models\User;
use App\Support\InsightsImage;
use App\Support\WebDestination;
use Database\Seeders\InsightsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class InsightsCmsTest extends TestCase
{
    use RefreshDatabase;

    private array $initialUploads = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->initialUploads = glob(public_path('uploads/insights/*')) ?: [];
        $this->seed(InsightsSeeder::class);
    }

    protected function tearDown(): void
    {
        foreach (array_diff(glob(public_path('uploads/insights/*')) ?: [], $this->initialUploads) as $path) {
            unlink($path);
        }
        parent::tearDown();
    }

    public function test_all_static_content_images_links_dates_and_listing_order_are_preserved(): void
    {
        $fixture = json_decode(file_get_contents(base_path('tests/Fixtures/insights.json')), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame(1, InsightPage::count());
        $this->assertSame(6, InsightCategory::count());
        $this->assertSame(13, InsightArticle::count());
        $this->assertSame(7, InsightArticle::where('is_enabled', true)->count());
        $this->assertSame(6, InsightArticle::whereNotNull('display_date')->count());
        $this->assertSame(14, PageSeo::count());
        foreach ($fixture as $slug => $expected) {
            $url = $slug === 'index' ? '/insights' : '/insights/'.$slug;
            $article = $slug === 'index' ? null : InsightArticle::where('slug', $slug)->firstOrFail();
            $wasEnabled = $article?->is_enabled;
            if ($article && ! $wasEnabled) {
                $this->get($url)->assertNotFound();
                $this->get('/insight-'.$slug.'.html')->assertNotFound();
                $article->update(['is_enabled' => true]);
            }
            $response = $this->get($url)->assertOk();
            $document = new \DOMDocument;
            @$document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
            $xpath = new \DOMXPath($document);
            $blocks = [];
            foreach ($xpath->query('//main//*[self::h1 or self::h2 or self::h3 or self::p or self::li]') as $node) {
                $blocks[] = ['tag' => $node->nodeName, 'text' => $this->normalize($node->textContent)];
            }
            $this->assertSame($expected['blocks'], $blocks, $slug.' content changed');
            $links = [];
            foreach ($xpath->query('//main//a') as $node) {
                $links[] = $node->getAttribute('href');
            }
            $expectedLinks = array_map(function ($link) {
                if (str_starts_with($link, 'http')) {
                    return $link;
                }
                if (str_starts_with($link, 'insight-')) {
                    return url('insights/'.substr($link, 8, -5));
                }

                return url(substr($link, 0, -5));
            }, $expected['links']);
            $this->assertSame($expectedLinks, $links, $slug.' links changed');
            foreach ($expected['images'] as $index => $image) {
                $node = $xpath->query('//main//img')->item($index);
                $this->assertSame(asset($image['src']), $node->getAttribute('src'));
                $this->assertSame($image['alt'], $node->getAttribute('alt'));
                $this->assertSame($image['width'], $node->getAttribute('width'));
                $this->assertSame($image['height'], $node->getAttribute('height'));
                $this->assertFileExists(public_path($image['src']));
            }
            if ($slug !== 'index') {
                $article = InsightArticle::where('slug', $slug)->firstOrFail();
                $response->assertSee('<title>'.e($article->title.' | ZIPROH').'</title>', false)
                    ->assertSee('name="description" content="'.e($article->lead_paragraph).'"', false)
                    ->assertSee('rel="canonical" href="'.url($url).'"', false);
                $this->get('/insight-'.$slug.'.html')->assertStatus(301)->assertRedirect($url);
                if (! $wasEnabled) {
                    $article->update(['is_enabled' => false]);
                }
            }
        }
        $this->get('/insights.html')->assertStatus(301)->assertRedirect('/insights');
        $this->get('/insights/not-an-article')->assertNotFound();
        $this->get('/insight-not-an-article.html')->assertNotFound();
    }

    public function test_admin_authentication_forms_and_yajra_filters_search_and_sort(): void
    {
        $this->get('/admin/insights')->assertRedirect(route('admin.login'));
        $this->get('/admin/insights/articles')->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create());
        $this->get('/admin/insights')->assertOk()->assertSeeInOrder(['for="hero_image"', 'for="hero_accessible_label"'], false);
        $this->get('/admin/insights/articles')->assertOk()->assertSee('contentRecordDeleteModal')->assertSee('cms-listings.css');
        $this->get('/admin/insights/categories')->assertOk()->assertSee('contentRecordDeleteModal');
        $this->get('/admin/insights/articles/create')->assertOk()->assertSee('data-image-preview-input', false)->assertSee('1440 × 700')->assertSee('insightSectionTemplate');
        $this->get('/admin/insights/categories/create')->assertOk()->assertSee('required-indicator');
        foreach (InsightArticle::all() as $article) {
            $this->get(route('admin.insights.articles.edit', $article))->assertOk()->assertSee($article->title)->assertSee('SEO inheritance');
        }
        foreach (InsightCategory::all() as $category) {
            $this->get(route('admin.insights.categories.edit', $category))->assertOk();
        }
        $category = InsightCategory::where('slug', 'governance')->firstOrFail();
        $query = ['draw' => 1, 'start' => 0, 'length' => 10, 'category_id' => $category->id, 'enabled' => '1',
            'columns' => [
                ['data' => 'display_order', 'name' => 'display_order', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'title', 'name' => 'title', 'searchable' => 'true', 'orderable' => 'true'],
            ], 'order' => [['column' => 0, 'dir' => 'desc']]];
        $result = $this->getJson('/admin/insights/articles?'.http_build_query($query), ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->assertJsonPath('recordsTotal', 2);
        $this->assertSame('missed-call-7am', $result->json('data.0.slug'));
        $this->assertStringContainsString('js-delete-record', $result->json('data.0.actions'));
        $query['search'] = ['value' => 'State of Care', 'regex' => false];
        $this->getJson('/admin/insights/articles?'.http_build_query($query), ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->assertJsonPath('recordsFiltered', 1);
        $this->getJson('/admin/insights/categories?draw=1&start=0&length=10', ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->assertJsonPath('recordsTotal', 6);
    }

    public function test_page_content_seo_visibility_and_destinations_update(): void
    {
        $this->actingAs(User::factory()->create());
        $page = InsightPage::first();
        $payload = $page->only(['hero_title', 'hero_accessible_label', 'intro_heading', 'intro_description', 'filter_all_label', 'empty_message', 'read_more_label', 'community_button_text', 'community_button_url', 'cta_heading', 'cta_description', 'cta_button_text', 'cta_button_url', 'is_published']);
        $payload += ['robots' => 'index,follow'];
        $this->put('/admin/insights', array_replace($payload, ['intro_heading' => 'New insights introduction', 'hero_accessible_label' => null, 'meta_title' => 'Custom insights SEO', 'community_button_url' => 'https://example.com/community', 'hero_image' => $this->png(1920, 480, 100)]))->assertSessionHasNoErrors();
        $this->get('/insights')->assertOk()->assertSee('New insights introduction')->assertSee('<title>Custom insights SEO</title>', false)->assertSee('href="https://example.com/community"', false)->assertSee('aria-label="Insights"', false);
        $this->assertFileExists(public_path($page->fresh()->hero_image_path));
        foreach (['javascript:alert(1)', '//example.com', 'contact.index'] as $bad) {
            $this->put('/admin/insights', array_replace($payload, ['cta_button_url' => $bad, 'canonical_url' => $bad]))->assertSessionHasErrors(['cta_button_url', 'canonical_url']);
        }
        $this->put('/admin/insights', array_replace($payload, ['is_published' => false]))->assertSessionHasNoErrors();
        $this->get('/insights')->assertNotFound();
        $this->get('/insights/ai-care-notes')->assertNotFound();
    }

    public function test_article_crud_redirect_history_and_stable_seo(): void
    {
        $this->actingAs(User::factory()->create());
        $original = InsightArticle::where('slug', 'ai-care-notes')->firstOrFail();
        $data = array_replace($this->payload($original), ['title' => 'New article', 'slug' => 'new-article', 'image' => $this->png(1440, 700, 100), 'og_image' => $this->png(1200, 630, 100), 'display_order' => 1]);
        $this->post('/admin/insights/articles', $data)->assertSessionHasNoErrors()->assertRedirect(route('admin.insights.articles.index'));
        $article = InsightArticle::where('slug', 'new-article')->firstOrFail();
        $this->assertSame(14, InsightArticle::count());
        $this->assertSame(1440, $article->image_width);
        $this->get('/insights/new-article')->assertOk()->assertSee('New article');
        $seoKey = $article->page_key;
        foreach (['renamed-article', 'final-article', 'new-article'] as $slug) {
            $this->put(route('admin.insights.articles.update', $article), array_replace($this->payload($article->fresh()), ['slug' => $slug]))->assertSessionHasNoErrors();
        }
        $this->assertSame($seoKey, $article->fresh()->page_key);
        $this->get('/insights/final-article')->assertStatus(301)->assertRedirect('/insights/new-article');
        $this->get('/insights/renamed-article')->assertStatus(301)->assertRedirect('/insights/new-article');
        $this->get('/insight-final-article.html')->assertStatus(301)->assertRedirect('/insights/new-article');
        $this->get('/insights/new-article')->assertSee('rel="canonical" href="'.url('/insights/new-article').'"', false);
        $this->put(route('admin.insights.articles.update', $original), array_replace($this->payload($original), ['slug' => 'renamed-article']))->assertSessionHasErrors('slug');
        $this->patchJson(route('admin.insights.articles.toggle', $article))->assertOk()->assertJsonPath('is_enabled', false);
        $this->get('/insights/new-article')->assertNotFound();
        $this->get('/insights/final-article')->assertNotFound();
        $this->patchJson(route('admin.insights.articles.toggle', $article))->assertOk()->assertJsonPath('is_enabled', true);
        $paths = [$article->image_path, $article->seo->og_image_path];
        $this->deleteJson(route('admin.insights.articles.destroy', $article))->assertOk();
        $this->assertDatabaseMissing('page_seos', ['page_key' => $seoKey]);
        $this->assertSame(0, InsightSlugRedirect::where('insight_article_id', $article->id)->count());
        foreach ($paths as $path) {
            $this->assertFileDoesNotExist(public_path($path));
        }
        $this->get('/insight-new-article.html')->assertNotFound();
    }

    public function test_single_article_status_controls_listing_detail_and_legacy_urls(): void
    {
        $this->actingAs(User::factory()->create());
        $article = InsightArticle::where('slug', 'ai-care-notes')->firstOrFail();
        $this->put(route('admin.insights.articles.update', $article), array_replace($this->payload($article), ['is_enabled' => false]))->assertSessionHasNoErrors();
        $this->get('/insights')->assertDontSee($article->title);
        $this->get('/insights/'.$article->slug)->assertNotFound();
        $this->get('/insight-'.$article->slug.'.html')->assertNotFound();
        $this->patchJson(route('admin.insights.articles.toggle', $article))->assertOk()->assertJsonPath('is_enabled', true);
        $this->get('/insights')->assertSee($article->title);
        $this->get('/insights/'.$article->slug)->assertOk();
        $category = InsightCategory::where('slug', 'governance')->firstOrFail();
        $this->patchJson(route('admin.insights.categories.toggle', $category))->assertOk()->assertJsonPath('is_enabled', false);
        $this->get('/insights')->assertDontSee('data-filter="governance"', false)->assertDontSee('data-cat="governance"', false);
        $this->get('/insights/missed-call-7am')->assertOk();
    }

    public function test_category_crud_restrictions_and_order_validation(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/admin/insights/categories', ['display_order' => 1])->assertSessionHasErrors('name');
        $this->post('/admin/insights/categories', ['name' => 'New topic', 'slug' => 'ignored-user-key', 'display_order' => 1, 'is_enabled' => true])->assertSessionHasNoErrors();
        $category = InsightCategory::where('slug', 'new-topic')->firstOrFail();
        $this->put(route('admin.insights.categories.update', $category), ['name' => 'Updated topic', 'slug' => 'ignored-update-key', 'display_order' => 2])->assertSessionHasNoErrors();
        $this->assertFalse($category->fresh()->is_enabled);
        $this->assertSame('updated-topic', $category->fresh()->slug);
        $this->deleteJson(route('admin.insights.categories.destroy', InsightCategory::where('slug', 'governance')->first()))->assertUnprocessable()->assertJsonValidationErrors('category');
        $ids = InsightCategory::orderBy('display_order')->pluck('id')->reverse()->values()->all();
        $this->putJson(route('admin.insights.categories.reorder'), ['order' => [$ids[0]]])->assertUnprocessable();
        $this->putJson(route('admin.insights.categories.reorder'), ['order' => $ids])->assertOk();
        $this->assertSame($ids, InsightCategory::orderBy('display_order')->pluck('id')->all());
        $this->deleteJson(route('admin.insights.categories.destroy', $category))->assertOk();
        $ids = InsightArticle::orderBy('display_order')->pluck('id')->reverse()->values()->all();
        $this->putJson(route('admin.insights.articles.reorder'), ['order' => $ids])->assertOk();
        $this->assertSame($ids, InsightArticle::orderBy('display_order')->pluck('id')->all());
        $this->putJson(route('admin.insights.articles.reorder'), ['order' => [$ids[0], $ids[0]]])->assertUnprocessable();
    }

    public function test_article_validation_and_plain_text_rendering(): void
    {
        $this->actingAs(User::factory()->create());
        $article = InsightArticle::where('slug', 'ai-care-notes')->firstOrFail();
        $data = $this->payload($article);
        $this->post('/admin/insights/articles', array_replace($data, ['slug' => 'without-image']))->assertSessionHasErrors('image');
        foreach (['javascript:alert(1)', '//example.com', 'contact.index'] as $bad) {
            $this->put(route('admin.insights.articles.update', $article), array_replace($data, ['source_links' => [['label' => 'Bad', 'url' => $bad]], 'canonical_url' => $bad, 'community_button_url' => $bad]))->assertSessionHasErrors(['source_links.0.url', 'canonical_url', 'community_button_url']);
        }
        $this->put(route('admin.insights.articles.update', $article), array_replace($data, ['slug' => 'Bad Slug', 'body_sections' => [], 'display_order' => 0, 'insight_category_id' => 999]))->assertSessionHasErrors(['slug', 'body_sections', 'display_order', 'insight_category_id']);
        $this->put(route('admin.insights.articles.update', $article), array_replace($data, ['sources_heading' => '', 'source_links' => [['label' => 'Source', 'url' => '/contact']]]))->assertSessionHasErrors('sources_heading');
        $this->put(route('admin.insights.articles.update', $article), array_replace($data, ['title' => '<script>alert(1)</script>', 'body_sections' => [['heading' => '<img src=x>', 'paragraphs' => ['<script>alert(2)</script>']]], 'source_links' => []]))->assertSessionHasNoErrors();
        $this->get('/insights/'.$article->slug)->assertOk()->assertSee('<script>alert(1)</script>')->assertDontSee('<script>alert(1)</script>', false)->assertSee('<script>alert(2)</script>')->assertDontSee('<img src=x>', false);
    }

    public function test_image_limits_replacement_shared_references_and_original_asset_protection(): void
    {
        $this->actingAs(User::factory()->create());
        $article = InsightArticle::where('slug', 'ai-care-notes')->firstOrFail();
        $data = $this->payload($article);
        foreach ([['image', 1439, 700, 100], ['image', 1440, 700, 501], ['og_image', 1200, 629, 100], ['og_image', 1200, 630, 201]] as [$field, $width, $height, $size]) {
            $this->put(route('admin.insights.articles.update', $article), $data + [$field => $this->png($width, $height, $size)])->assertSessionHasErrors($field);
        }
        $this->put(route('admin.insights.articles.update', $article), $data + ['image' => $this->png(1440, 700, 100), 'og_image' => $this->png(1200, 630, 100)])->assertSessionHasNoErrors();
        $article->refresh()->load('seo');
        $oldImage = $article->image_path;
        $oldOg = $article->seo->og_image_path;
        $other = InsightArticle::whereKeyNot($article->id)->first();
        $originalOtherImage = $other->image_path;
        $other->update(['image_path' => $oldImage]);
        $this->put(route('admin.insights.articles.update', $article), $data + ['image' => $this->png(1440, 700, 100), 'remove_og_image' => true])->assertSessionHasNoErrors();
        $this->assertFileExists(public_path($oldImage));
        $this->assertFileDoesNotExist(public_path($oldOg));
        $other->update(['image_path' => $originalOtherImage]);
        InsightsImage::delete($oldImage);
        $this->assertFileDoesNotExist(public_path($oldImage));
        InsightsImage::delete('assets/img/hero-insights.jpg');
        InsightsImage::delete('uploads/insights/../../assets/img/hero-insights.jpg');
        $this->assertFileExists(public_path('assets/img/hero-insights.jpg'));
    }

    public function test_failed_seo_save_rolls_back_article_redirects_order_and_new_uploads(): void
    {
        $this->actingAs(User::factory()->create());
        $article = InsightArticle::where('slug', 'ai-care-notes')->firstOrFail();
        $before = InsightArticle::orderBy('id')->get()->toJson();
        $files = glob(public_path('uploads/insights/*')) ?: [];
        Event::listen('eloquent.saving: '.PageSeo::class, function () {
            throw new \RuntimeException('Simulated SEO failure');
        });
        $this->withoutExceptionHandling();
        try {
            $this->put(route('admin.insights.articles.update', $article), array_replace($this->payload($article), ['slug' => 'should-not-exist', 'display_order' => 1, 'image' => $this->png(1440, 700, 100), 'og_image' => $this->png(1200, 630, 100)]));
            $this->fail('Expected failure');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Simulated SEO failure', $exception->getMessage());
        } finally {
            Event::forget('eloquent.saving: '.PageSeo::class);
        }
        $this->assertSame($before, InsightArticle::orderBy('id')->get()->toJson());
        $this->assertSame(0, InsightSlugRedirect::count());
        $this->assertSame($files, glob(public_path('uploads/insights/*')) ?: []);
    }

    public function test_seeder_reruns_preserve_all_edits_custom_destinations_and_deleted_collections(): void
    {
        PageSeo::create(['page_key' => 'unrelated', 'meta_title' => 'Keep me']);
        InsightPage::first()->update(['hero_title' => 'Edited insights', 'community_button_url' => '/custom-community', 'is_published' => false]);
        foreach (InsightArticle::all() as $article) {
            $article->update(['title' => 'Edited '.$article->id, 'back_link_text' => 'Custom return label', 'back_link_url' => '/custom-article-return', 'community_button_url' => 'https://example.com/custom', 'is_enabled' => false, 'display_order' => 99]);
            $article->seo->update(['meta_title' => 'Edited SEO']);
        }
        InsightCategory::first()->update(['name' => 'Edited topic', 'is_enabled' => false]);
        InsightArticle::first()->delete();
        $models = [InsightPage::class, InsightArticle::class, InsightCategory::class, InsightSlugRedirect::class, PageSeo::class];
        $before = [];
        foreach ($models as $model) {
            $before[$model] = $model::orderBy('id')->get()->toJson();
        }
        $this->travel(1)->days();
        for ($run = 0; $run < 2; $run++) {
            $this->seed(InsightsSeeder::class);
            foreach ($models as $model) {
                $this->assertSame($before[$model], $model::orderBy('id')->get()->toJson());
            }
        }
        InsightArticle::query()->delete();
        InsightCategory::query()->delete();
        $this->seed(InsightsSeeder::class);
        $this->assertSame(0, InsightArticle::count());
        $this->assertSame(0, InsightCategory::count());
    }

    public function test_page_editor_uses_way_publishing_and_actions_without_overwriting_hidden_settings(): void
    {
        $this->actingAs(User::factory()->create());
        $page = InsightPage::first();
        $page->update(['filter_accessible_label' => 'Existing accessible label',
            'show_intro' => false, 'show_filters' => true, 'show_community' => false, 'show_cta' => true]);
        $response = $this->get('/admin/insights')->assertOk()
            ->assertSee('All categories label')->assertSee('Publishing')->assertSee('Page is published')
            ->assertSee('role="switch"', false)->assertSee('Save page')
            ->assertDontSee('All topics label')->assertDontSee('Display and publishing')
            ->assertDontSee('name="filter_accessible_label"', false)->assertDontSee('name="back_link_text"', false)->assertDontSee('name="back_link_url"', false)
            ->assertDontSee('name="show_intro"', false)->assertDontSee('name="show_filters"', false)
            ->assertDontSee('name="show_community"', false)->assertDontSee('name="show_cta"', false);

        $way = file_get_contents(resource_path('views/admin/ziproh-way/edit.blade.php'));
        foreach (['<button class="btn btn-primary" type="submit"><i class="fa-regular fa-floppy-disk me-1"></i> Save page</button>',
            '<i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View public page'] as $markup) {
            $this->assertStringContainsString($markup, $way);
            $response->assertSee($markup, false);
        }
        $response->assertSee('<a class="btn btn-outline-secondary" href="'.route('insights.index').'" target="_blank" rel="noopener">', false);

        $data = $page->only(['hero_title', 'hero_accessible_label', 'intro_heading', 'intro_description', 'filter_all_label',
            'empty_message', 'read_more_label', 'community_button_text', 'community_button_url', 'cta_heading',
            'cta_description', 'cta_button_text', 'cta_button_url', 'is_published']) + ['robots' => 'index,follow'];
        $this->put('/admin/insights', $data + ['filter_accessible_label' => 'Ignore injected value', 'back_link_text' => 'Ignore', 'back_link_url' => '/ignored-page-destination',
            'show_intro' => true, 'show_filters' => false, 'show_community' => true, 'show_cta' => false])->assertSessionHasNoErrors();
        $page->refresh();
        $this->assertSame('Existing accessible label', $page->filter_accessible_label);
        $this->assertFalse(Schema::hasColumn('insight_pages', 'back_link_url'));
        $this->assertFalse(Schema::hasColumn('insight_pages', 'back_link_text'));
        $this->assertFalse($page->show_intro);
        $this->assertTrue($page->show_filters);
        $this->assertFalse($page->show_community);
        $this->assertTrue($page->show_cta);
        $this->get('/insights')->assertSee('aria-label="Existing accessible label"', false);
    }

    public function test_article_back_link_label_is_required_editable_and_independent(): void
    {
        $this->actingAs(User::factory()->create());
        $article = InsightArticle::where('slug', 'ai-care-notes')->firstOrFail();
        $this->get('/admin/insights/articles/create')->assertOk()->assertSee('for="back_link_text">Back to Insights label <span class="required-indicator"', false)->assertSee('value="Back to Insights"', false);
        $this->get(route('admin.insights.articles.edit', $article))->assertOk()->assertSee('name="back_link_text"', false);
        $data = $this->payload($article);
        unset($data['back_link_text']);
        $this->put(route('admin.insights.articles.update', $article), $data)->assertSessionHasErrors('back_link_text');
        $this->put(route('admin.insights.articles.update', $article), $data + ['back_link_text' => str_repeat('a', 256)])->assertSessionHasErrors('back_link_text');
        $this->put(route('admin.insights.articles.update', $article), $data + ['back_link_text' => 'Return to all insights'])->assertSessionHasNoErrors();
        $this->get('/insights/ai-care-notes')->assertOk()->assertSee('Return to all insights');
        $this->get('/insights/missed-call-7am')->assertOk()->assertSee('Back to Insights')->assertDontSee('Return to all insights');
        $this->seed(InsightsSeeder::class);
        $this->assertSame('Return to all insights', $article->fresh()->back_link_text);
    }

    public function test_article_back_link_destination_is_validated_used_and_independent(): void
    {
        $this->actingAs(User::factory()->create());
        $article = InsightArticle::where('slug', 'ai-care-notes')->firstOrFail();
        $this->get('/admin/insights')->assertOk()->assertDontSee('name="back_link_url"', false);
        $this->get('/admin/insights/articles/create')->assertOk()->assertSee('Back to Insights destination')
            ->assertSee('name="back_link_url"', false)->assertSee('value="/insights"', false);
        $this->get(route('admin.insights.articles.edit', $article))->assertOk()->assertSee('name="back_link_url"', false);
        $data = $this->payload($article);
        unset($data['back_link_url']);
        foreach (['', 'javascript:alert(1)', '//example.com', 'insights.index', '/'.str_repeat('a', 2048)] as $invalid) {
            $this->put(route('admin.insights.articles.update', $article), $data + ['back_link_url' => $invalid])->assertSessionHasErrors('back_link_url');
        }
        $otherArticles = InsightArticle::whereKeyNot($article->id)->orderBy('id')->get()->toJson();
        $page = InsightPage::first()->getAttributes();
        foreach (['/insights?category=digital', 'https://example.com/articles'] as $destination) {
            $this->put(route('admin.insights.articles.update', $article), $data + ['back_link_url' => $destination])->assertSessionHasNoErrors();
            $this->assertSame($destination, $article->fresh()->back_link_url);
            $this->assertSame('Back to Insights', $article->fresh()->back_link_text);
            $url = WebDestination::toUrl($destination);
            $this->get('/insights/ai-care-notes')->assertOk()->assertSee('href="'.e($url).'"', false)->assertSee('Back to Insights');
            $this->get('/insights/missed-call-7am')->assertOk()->assertSee('href="'.route('insights.index').'"', false)->assertDontSee($destination);
            $this->assertSame($otherArticles, InsightArticle::whereKeyNot($article->id)->orderBy('id')->get()->toJson());
            $this->assertSame($page, InsightPage::first()->getAttributes());
            $this->seed(InsightsSeeder::class);
            $this->assertSame($destination, $article->fresh()->back_link_url);
        }
    }

    public function test_original_migration_provides_the_article_back_link_default(): void
    {
        $this->assertFalse(Schema::hasColumn('insight_pages', 'back_link_text'));
        $this->assertFalse(Schema::hasColumn('insight_pages', 'back_link_url'));
        $this->assertTrue(Schema::hasColumn('insight_articles', 'back_link_url'));
        $this->assertSame(['/insights'], InsightArticle::distinct()->pluck('back_link_url')->all());
        $this->assertTrue(Schema::hasColumn('insight_articles', 'back_link_text'));
        $this->assertSame(['Back to Insights'], InsightArticle::distinct()->pluck('back_link_text')->all());
        $article = InsightArticle::first()->replicate();
        $article->slug = 'database-default-label';
        $article->page_key = 'insight-database-default-label';
        unset($article->back_link_text, $article->back_link_url);
        $article->save();
        $this->assertSame('Back to Insights', $article->fresh()->back_link_text);
        $this->assertSame('/insights', $article->fresh()->back_link_url);
    }

    public function test_article_form_sections_and_listings_use_one_enable_switch(): void
    {
        $this->actingAs(User::factory()->create());
        $this->assertFalse(Schema::hasColumn('insight_articles', 'is_published'));
        $this->assertFalse(Schema::hasColumn('insight_articles', 'is_listed'));
        $this->assertTrue(Schema::hasColumn('insight_articles', 'is_enabled'));
        $this->assertSame(7, InsightArticle::where('is_enabled', true)->count());
        $this->assertSame(6, InsightArticle::where('is_enabled', false)->count());
        foreach ([route('admin.insights.articles.create'), route('admin.insights.articles.edit', InsightArticle::first())] as $url) {
            $response = $this->get($url)->assertOk()->assertSee('Show this article on the public page')
                ->assertSee('name="is_enabled"', false)->assertSee('role="switch"', false)
                ->assertDontSee('Display and publishing')->assertDontSee('name="is_published"', false)->assertDontSee('name="is_listed"', false)
                ->assertSeeInOrder(['Article Body', 'Sources and further reading', 'Community invitation', 'Contact CTA'])
                ->assertSee('name="show_community"', false)->assertSee('name="show_cta"', false);
        }
        $this->get(route('admin.insights.articles.index'))->assertOk()->assertDontSee('<th>Listing</th>', false)
            ->assertDontSee('name="listed"', false)->assertDontSee('name="published"', false)->assertSee('name="enabled"', false);
        $this->getJson('/admin/insights/articles?draw=1&start=0&length=25&enabled=0', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertJsonPath('recordsTotal', 6)->assertJsonMissingPath('data.0.is_published')->assertJsonMissingPath('data.0.is_listed');
        $article = InsightArticle::where('slug', 'ai-care-notes')->firstOrFail();
        $data = $this->payload($article);
        unset($data['is_enabled']);
        $this->put(route('admin.insights.articles.update', $article), $data)->assertSessionHasNoErrors();
        $this->assertFalse($article->fresh()->is_enabled);
        $this->get('/insights/'.$article->slug)->assertNotFound();
    }

    public function test_category_filter_keys_are_generated_unique_and_not_editable(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.insights.categories.index'))->assertOk()->assertDontSee('<th>Filter key</th>', false);
        $this->get(route('admin.insights.categories.create'))->assertOk()->assertDontSee('name="slug"', false)->assertDontSee('Filter key')
            ->assertDontSee('Display and publishing')->assertSee('Show this category on the public page')->assertSee('role="switch"', false);
        foreach (['cafe-care', 'cafe-care-2'] as $expected) {
            $this->post(route('admin.insights.categories.store'), ['name' => 'Café & Care', 'display_order' => 1, 'is_enabled' => true, 'slug' => 'all'])->assertSessionHasNoErrors();
            $this->assertDatabaseHas('insight_categories', ['slug' => $expected, 'name' => 'Café & Care']);
        }
        $second = InsightCategory::where('slug', 'cafe-care-2')->firstOrFail();
        $this->get(route('admin.insights.categories.edit', $second))->assertOk()->assertDontSee('name="slug"', false)
            ->assertDontSee('Display and publishing')->assertSee('Show this category on the public page')->assertSee('role="switch"', false);
        $this->put(route('admin.insights.categories.update', $second), ['name' => 'Café & Care', 'display_order' => 1, 'is_enabled' => true])->assertSessionHasNoErrors();
        $this->assertSame('cafe-care-2', $second->fresh()->slug);
        $this->post(route('admin.insights.categories.store'), ['name' => 'All', 'display_order' => 1])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('insight_categories', ['name' => 'All', 'slug' => 'all-category']);
        $this->post(route('admin.insights.categories.store'), ['name' => '😀', 'display_order' => 1])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('insight_categories', ['name' => '😀', 'slug' => 'category']);
        $category = InsightCategory::where('slug', 'governance')->firstOrFail();
        $this->put(route('admin.insights.categories.update', $category), ['name' => 'Care Governance', 'display_order' => 3, 'is_enabled' => true])->assertSessionHasNoErrors();
        $this->assertSame('care-governance', $category->fresh()->slug);
        $this->get('/insights')->assertOk()->assertSee('data-filter="care-governance"', false)->assertSee('data-cat="care-governance"', false)->assertDontSee('data-filter="governance"', false);
    }

    private function payload(InsightArticle $article): array
    {
        return $article->only(['title', 'slug', 'insight_category_id', 'summary', 'lead_paragraph', 'back_link_text', 'back_link_url', 'image_alt', 'body_sections', 'sources_heading', 'source_links', 'community_heading', 'community_description', 'community_button_text', 'community_button_url', 'cta_heading', 'cta_description', 'cta_button_text', 'cta_button_url', 'display_order', 'is_enabled', 'show_community', 'show_cta']) + ['display_date' => $article->display_date?->format('Y-m-d'), 'robots' => 'index,follow'];
    }

    private function normalize(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', $text));
    }

    private function png(int $width, int $height, int $size): UploadedFile
    {
        $chunk = fn ($type, $data) => pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
        $png = "\x89PNG\r\n\x1a\n".$chunk('IHDR', pack('NNC5', $width, $height, 8, 2, 0, 0, 0));
        $png .= $chunk('IDAT', gzcompress(str_repeat("\0".str_repeat("\0\0\0", $width), $height))).$chunk('IEND', '');

        return UploadedFile::fake()->createWithContent('image.png', str_pad($png, max(strlen($png), $size * 1024), "\0"));
    }
}
