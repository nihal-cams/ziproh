<?php

namespace Tests\Feature;

use App\Models\PageSeo;
use App\Models\RoadmapItem;
use App\Models\RoadmapPage;
use App\Models\RoadmapStage;
use App\Models\User;
use App\Support\RoadmapImage;
use Database\Seeders\RoadmapSeeder;
use Database\Seeders\ZiprohWaySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class RoadmapCmsTest extends TestCase
{
    use RefreshDatabase;

    private array $uploadedPaths = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoadmapSeeder::class);
    }

    protected function tearDown(): void
    {
        foreach ($this->uploadedPaths as $path) {
            RoadmapImage::delete($path);
        }
        parent::tearDown();
    }

    public function test_public_seeded_page_preserves_stage_content_links_and_structure(): void
    {
        $response = $this->get(route('roadmap.index'))->assertOk();
        $response->assertSee('Our Roadmap')
            ->assertSee('Within three months')
            ->assertSee('Six to twelve months')
            ->assertSee('Launching before Christmas 2026')
            ->assertSee('<strong>ZIPROH Academy:</strong>', false)
            ->assertSee('aria-labelledby="roadmap-stage-in-progress"', false)
            ->assertSee('aria-label="Our Roadmap"', false)
            ->assertSee('href="'.route('way.index').'"', false)
            ->assertSee('href="'.route('contact.index').'"', false);
        $this->assertSame(3, substr_count($response->getContent(), 'class="rm-col reveal"'));
        $this->assertSame(7, substr_count($response->getContent(), 'class="rm-card rm-card--item"'));
        $this->assertSame([2, 4, 1], RoadmapStage::orderBy('display_order')->withCount('items')->get()->pluck('items_count')->all());
        $this->get('/our-roadmap.html')->assertRedirect('/our-roadmap')->assertStatus(301);
    }

    public function test_admin_routes_require_authentication_and_forms_render(): void
    {
        foreach (['admin.roadmap.edit', 'admin.roadmap.stages.index', 'admin.roadmap.items.index', 'admin.roadmap.items.create'] as $route) {
            $this->get(route($route))->assertRedirect(route('admin.login'));
        }
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.roadmap.edit'))->assertOk()->assertSee('hero_accessible_label')
            ->assertSee('1920 × 480 px')->assertSee('1200 × 630 px')->assertSee('required-indicator')
            ->assertSee('data-image-preview-input', false)->assertSee('URL.createObjectURL(file)', false);
        $this->get(route('admin.roadmap.stages.index'))->assertOk()->assertSee('In Progress');
        $this->get(route('admin.roadmap.stages.edit', RoadmapStage::first()))->assertOk();
        $this->get(route('admin.roadmap.items.index'))->assertOk()->assertSee('roadmapItemsTable')->assertSee('roadmapItemDeleteModal');
        $this->get(route('admin.roadmap.items.create'))->assertOk()->assertSee('roadmap_stage_id');
        $this->get(route('admin.roadmap.items.edit', RoadmapItem::first()))->assertOk();
    }

    public function test_page_and_seo_edits_render_and_remain_isolated_from_ziproh_way(): void
    {
        $this->seed(ZiprohWaySeeder::class);
        $waySeo = PageSeo::where('page_key', 'the-ziproh-way')->first()->toArray();
        $this->actingAs(User::factory()->create());
        $this->put(route('admin.roadmap.update'), $this->pagePayload([
            'hero_title' => 'Roadmap updated', 'hero_accessible_label' => 'Roadmap background',
            'intro_link_url' => '/about', 'cta_button_url' => 'https://example.test/contact',
            'meta_title' => 'Roadmap SEO', 'meta_description' => 'Roadmap description',
            'meta_keywords' => 'care, roadmap', 'canonical_url' => '/our-roadmap',
            'og_title' => 'Roadmap social', 'og_description' => 'Social description',
        ]))->assertSessionHasNoErrors();
        $this->get(route('roadmap.index'))->assertOk()->assertSee('<title>Roadmap SEO</title>', false)
            ->assertSee('aria-label="Roadmap background"', false)
            ->assertSee('href="https://example.test/contact"', false)
            ->assertSee('<link rel="canonical" href="'.route('roadmap.index').'">', false)
            ->assertSee('property="og:title" content="Roadmap social"', false)
            ->assertSee('name="keywords" content="care, roadmap"', false);
        $this->assertSame($waySeo, PageSeo::where('page_key', 'the-ziproh-way')->first()->toArray());
        $this->get(route('way.index'))->assertOk()->assertDontSee('<title>Roadmap SEO</title>', false);
        $this->seed(\Database\Seeders\HomeSeeder::class);
        $this->get(route('home.index'))->assertOk()->assertDontSee('Roadmap social');
    }

    public function test_optional_label_timeframe_and_publication_status(): void
    {
        $this->actingAs(User::factory()->create());
        $this->put(route('admin.roadmap.update'), $this->pagePayload(['hero_accessible_label' => '']))->assertSessionHasNoErrors();
        $this->assertNull(RoadmapPage::first()->hero_accessible_label);
        $stage = RoadmapStage::where('stage_key', 'up-next')->first();
        $this->put(route('admin.roadmap.stages.update', $stage), ['title' => 'Coming next', 'timeframe' => ''])->assertSessionHasNoErrors();
        $this->get(route('roadmap.index'))->assertOk()->assertSee('Coming next')->assertDontSee('Within three months')
            ->assertSee('aria-label="Our Roadmap"', false);
        $this->put(route('admin.roadmap.update'), $this->pagePayload(['is_published' => false]))->assertSessionHasNoErrors();
        $this->get(route('roadmap.index'))->assertNotFound();
    }

    public function test_destinations_reject_named_routes_unsafe_schemes_and_protocol_relative_urls(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['contact.index', 'javascript:alert(1)', '//example.test', '/bad path', '/\\example.test'] as $invalid) {
            $this->put(route('admin.roadmap.update'), $this->pagePayload([
                'intro_link_url' => $invalid, 'cta_button_url' => $invalid, 'canonical_url' => $invalid,
            ]))->assertSessionHasErrors(['intro_link_url', 'cta_button_url', 'canonical_url']);
        }
        $this->put(route('admin.roadmap.update'), $this->pagePayload(['hero_title' => '', 'robots' => 'default']))
            ->assertSessionHasErrors(['hero_title', 'robots']);
    }

    public function test_items_can_be_inserted_moved_disabled_deleted_and_reordered(): void
    {
        $this->actingAs(User::factory()->create());
        $firstStage = RoadmapStage::where('stage_key', 'in-progress')->first();
        $lastStage = RoadmapStage::where('stage_key', 'future')->first();
        $this->post(route('admin.roadmap.items.store'), [
            'roadmap_stage_id' => $firstStage->id, 'lead_text' => 'New:', 'description' => 'New item',
            'display_order' => 1, 'is_enabled' => 1,
        ])->assertSessionHasNoErrors();
        $item = RoadmapItem::where('description', 'New item')->firstOrFail();
        $this->assertSame($item->id, $firstStage->items()->first()->id);
        $this->put(route('admin.roadmap.items.update', $item), [
            'roadmap_stage_id' => $lastStage->id, 'description' => 'Moved item', 'display_order' => 1, 'is_enabled' => 1,
        ])->assertSessionHasNoErrors();
        $this->assertSame([1, 2], $firstStage->items()->pluck('display_order')->all());
        $this->assertSame($item->id, $lastStage->items()->first()->id);
        $ids = $lastStage->items()->pluck('id')->reverse()->values()->all();
        $this->putJson(route('admin.roadmap.items.reorder'), ['stage_id' => $lastStage->id, 'order' => $ids])->assertOk();
        $this->assertSame($ids, $lastStage->items()->pluck('id')->all());
        $this->patchJson(route('admin.roadmap.items.toggle', $item))->assertOk()->assertJsonPath('is_enabled', false);
        $this->get(route('roadmap.index'))->assertDontSee('Moved item');
        $this->patchJson(route('admin.roadmap.items.toggle', $item))->assertOk()->assertJsonPath('is_enabled', true);
        $this->deleteJson(route('admin.roadmap.items.destroy', $item))->assertOk()->assertJsonPath('message', 'Roadmap item deleted.');
        $this->assertDatabaseMissing('roadmap_items', ['id' => $item->id]);
        $this->assertSame([1], $lastStage->items()->pluck('display_order')->all());
    }

    public function test_reorder_rejects_partial_cross_stage_and_duplicate_ids(): void
    {
        $this->actingAs(User::factory()->create());
        $stage = RoadmapStage::first();
        $ids = $stage->items()->pluck('id')->all();
        $other = RoadmapItem::where('roadmap_stage_id', '!=', $stage->id)->first();
        foreach ([[$ids[0]], [$ids[0], $other->id]] as $order) {
            $this->putJson(route('admin.roadmap.items.reorder'), ['stage_id' => $stage->id, 'order' => $order])
                ->assertUnprocessable()->assertJsonValidationErrors('order');
        }
        $this->putJson(route('admin.roadmap.items.reorder'), ['stage_id' => $stage->id, 'order' => [$ids[0], $ids[0]]])
            ->assertUnprocessable()->assertJsonValidationErrors(['order.0', 'order.1']);
        $this->assertSame($ids, $stage->items()->pluck('id')->all());
        $this->postJson(route('admin.roadmap.items.store'), ['roadmap_stage_id' => 99999, 'description' => '', 'display_order' => 0])
            ->assertUnprocessable()->assertJsonValidationErrors(['roadmap_stage_id', 'description', 'display_order']);
    }

    public function test_empty_stages_stay_visible_and_item_text_is_escaped(): void
    {
        $stage = RoadmapStage::where('stage_key', 'in-progress')->first();
        $stage->items()->update(['is_enabled' => false]);
        RoadmapItem::where('roadmap_stage_id', '!=', $stage->id)->first()->update([
            'lead_text' => '<script>bad()</script>', 'description' => '<img src=x onerror=bad()>',
        ]);
        $response = $this->get(route('roadmap.index'))->assertOk()->assertSee('In Progress')
            ->assertDontSee('Quality and compliance support.')->assertDontSee('<script>bad()</script>', false)
            ->assertSee('&lt;script&gt;bad()&lt;/script&gt;', false);
        $this->assertSame(3, substr_count($response->getContent(), 'class="rm-col reveal"'));
    }

    public function test_yajra_listing_filters_searches_and_returns_ajax_actions(): void
    {
        $this->actingAs(User::factory()->create());
        $stage = RoadmapStage::where('stage_key', 'up-next')->first();
        $response = $this->getJson(route('admin.roadmap.items.index', [
            'draw' => 1, 'start' => 0, 'length' => 10, 'stage_id' => $stage->id,
        ]), ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->assertJsonPath('recordsFiltered', 4);
        $this->assertCount(4, $response->json('data'));
        $this->assertStringContainsString('js-toggle-record', $response->json('data.0.actions'));
        $this->assertStringContainsString('js-delete-record', $response->json('data.0.actions'));
        $this->assertSame('Up Next', $response->json('data.0.stage.title'));
        $columns = [];
        foreach (['stage.title', 'display_order', 'lead_text', 'description'] as $name) {
            $columns[] = ['data' => $name, 'name' => $name, 'searchable' => 'true', 'orderable' => 'true', 'search' => ['value' => '']];
        }
        $sorted = $this->getJson(route('admin.roadmap.items.index', [
            'draw' => 2, 'start' => 0, 'length' => 10, 'columns' => $columns,
            'order' => [['column' => 0, 'dir' => 'asc'], ['column' => 1, 'dir' => 'asc']],
        ]), ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();
        $this->assertCount(7, array_unique(array_column($sorted->json('data'), 'id')));
        foreach ($sorted->json('data') as $row) {
            $record = RoadmapItem::findOrFail($row['id']);
            $this->assertSame($record->description, $row['description']);
            $this->assertSame((int) $record->display_order, (int) $row['display_order']);
        }
        $searched = $this->getJson(route('admin.roadmap.items.index', [
            'draw' => 3, 'start' => 0, 'length' => 10, 'columns' => $columns,
            'search' => ['value' => 'Certificate'],
        ]), ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->assertJsonPath('recordsFiltered', 1);
        $this->assertStringContainsString('Care Certificate', $searched->json('data.0.description'));
    }

    public function test_seeder_preserves_edits_disabled_records_and_deleted_items(): void
    {
        RoadmapPage::first()->update(['hero_title' => 'Edited heading']);
        $item = RoadmapItem::first();
        $item->update(['is_enabled' => false, 'description' => 'Edited item']);
        RoadmapItem::orderByDesc('id')->first()->delete();
        $this->seed(RoadmapSeeder::class);
        $this->assertSame('Edited heading', RoadmapPage::first()->hero_title);
        $this->assertSame(6, RoadmapItem::count());
        $this->assertFalse($item->fresh()->is_enabled);
        $this->assertSame('Edited item', $item->fresh()->description);
        $this->assertSame(3, RoadmapStage::count());
    }

    public function test_image_validation_and_upload_replacement_removal(): void
    {
        $this->actingAs(User::factory()->create());
        foreach ([['hero_image', 1919, 480, 100], ['hero_image', 1920, 480, 201], ['og_image', 1200, 629, 100], ['og_image', 1200, 630, 201]] as [$field, $width, $height, $size]) {
            $this->put(route('admin.roadmap.update'), $this->pagePayload([
                $field => $this->pngUpload($width, $height, $size),
            ]))->assertSessionHasErrors($field);
        }
        $this->put(route('admin.roadmap.update'), $this->pagePayload([
            'hero_image' => $this->pngUpload(1920, 480, 100), 'og_image' => $this->pngUpload(1200, 630, 100),
        ]))->assertSessionHasNoErrors();
        $page = RoadmapPage::first();
        $oldHero = $page->hero_image_path;
        $og = $page->seo->og_image_path;
        $this->uploadedPaths = [$oldHero, $og];
        $this->assertStringStartsWith('uploads/roadmap/', $oldHero);
        $this->assertFileExists(public_path($oldHero));
        $this->assertFileExists(public_path($og));
        $this->put(route('admin.roadmap.update'), $this->pagePayload(['hero_image' => $this->pngUpload(1920, 480, 100)]))
            ->assertSessionHasNoErrors();
        $newHero = $page->fresh()->hero_image_path;
        $this->uploadedPaths[] = $newHero;
        $this->assertNotSame($oldHero, $newHero);
        $this->assertFileDoesNotExist(public_path($oldHero));
        $this->put(route('admin.roadmap.update'), $this->pagePayload(['remove_hero_image' => 1, 'remove_og_image' => 1]))
            ->assertSessionHasNoErrors();
        $this->assertNull($page->fresh()->hero_image_path);
        $this->assertNull($page->fresh()->seo->og_image_path);
        $this->assertFileDoesNotExist(public_path($newHero));
        $this->assertFileDoesNotExist(public_path($og));
        RoadmapImage::delete('assets/img/hero-way.jpg');
        $this->assertFileExists(public_path('assets/img/hero-way.jpg'));
        $this->get(route('roadmap.index'))->assertSee(asset('assets/img/hero-way.jpg'), false);
    }

    private function pagePayload(array $overrides = []): array
    {
        return array_replace(RoadmapPage::first()->only([
            'hero_title', 'hero_accessible_label', 'intro_link_text', 'intro_link_url', 'intro_heading',
            'intro_description', 'cta_heading', 'cta_description', 'cta_button_text', 'cta_button_url',
        ]), ['is_published' => 1, 'robots' => 'index,follow'], $overrides);
    }

    private function pngUpload(int $width, int $height, int $size): UploadedFile
    {
        $chunk = fn ($type, $data) => pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
        $png = "\x89PNG\r\n\x1a\n";
        $png .= $chunk('IHDR', pack('NNC5', $width, $height, 8, 2, 0, 0, 0));
        $png .= $chunk('IDAT', gzcompress(str_repeat("\0".str_repeat("\0\0\0", $width), $height)));
        $png .= $chunk('IEND', '');
        $png = str_pad($png, max(strlen($png), $size * 1024), "\0");

        return UploadedFile::fake()->createWithContent('image.png', $png);
    }
}
