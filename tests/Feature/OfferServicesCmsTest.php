<?php

namespace Tests\Feature;

use App\Models\AcademyCourse;
use App\Models\OfferCard;
use App\Models\OfferPage;
use App\Models\PageSeo;
use App\Models\ServicePage;
use App\Models\ServiceSection;
use App\Models\ServiceSectionItem;
use App\Models\User;
use App\Support\OfferServiceUpload;
use Database\Seeders\AcademySeeder;
use Database\Seeders\ComplianceCentreSeeder;
use Database\Seeders\DigitalTransformationSeeder;
use Database\Seeders\OfferSeeder;
use Database\Seeders\OfferServicesSeeder;
use Database\Seeders\QualityComplianceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class OfferServicesCmsTest extends TestCase
{
    use RefreshDatabase;

    private array $uploads = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(OfferServicesSeeder::class);
    }

    protected function tearDown(): void
    {
        foreach ($this->uploads as [$path, $directory]) {
            OfferServiceUpload::delete($path, $directory);
        }
        parent::tearDown();
    }

    public function test_all_five_pages_seed_exact_content_and_existing_public_structure(): void
    {
        $seed = json_decode(file_get_contents(base_path('tests/Fixtures/offer-services.json')), true);
        $this->assertSame(1, OfferPage::count());
        $this->assertSame(4, OfferCard::count());
        $this->assertSame(4, ServicePage::count());
        $this->assertSame(23, ServiceSection::count());
        $this->assertSame(50, ServiceSectionItem::count());
        $this->assertSame(2, AcademyCourse::count());
        foreach ($seed as $key => $data) {
            $response = $this->get('/'.$key)->assertOk()->assertSee($data['page']['hero_title']);
            $response->assertSee('aria-label="'.e($data['page']['hero_title']).'"', false);
            $response->assertSee(asset($data['page']['hero_image_path']), false);
            foreach ($data['sections'] ?? [] as $section) {
                if ($section['heading']) {
                    $response->assertSee($section['heading']);
                }
                foreach (array_merge($section['body_paragraphs'], $section['items']) as $text) {
                    $response->assertSee($text);
                }
            }
            foreach ($data['cards'] ?? [] as $card) {
                $response->assertSee($card['description']);
            }
            $response->assertSee($data['page']['cta_description']);
            $this->get('/'.$key.'.html')->assertStatus(301)->assertRedirect('/'.$key);
        }
        $this->get('/the-ziproh-offer')->assertSee('class="offer-hub"', false)->assertSee("ZIPROH<br>\nQuality", false);
        $document = new \DOMDocument;
        @$document->loadHTML($this->get('/the-ziproh-offer')->getContent());
        $xpath = new \DOMXPath($document);
        $this->assertSame(4, $xpath->query('//div[@class="offer-grid"]/article')->length);
        $this->assertSame(4, $xpath->query('//div[@class="offer-grid"]/article/div[@class="offer-tile__head"]/h3')->length);
        $this->assertSame(4, $xpath->query('//div[@class="offer-grid"]/article/a')->length);
        foreach (OfferCard::all() as $card) {
            $this->assertNotEmpty($card->button_text);
        }
        $academy = $this->get('/ziproh-academy')->assertSee('id="pdfModal"', false)->assertSee('data-pdf-title="Aspiring Registered Manager Programme"', false);
        $this->assertSame(2, substr_count($academy->getContent(), 'class="course-card"'));
    }

    public function test_seeders_preserve_every_original_content_field(): void
    {
        $seed = json_decode(file_get_contents(base_path('tests/Fixtures/offer-services.json')), true, 512, JSON_THROW_ON_ERROR);

        foreach ($seed as $key => $content) {
            $page = $key === 'the-ziproh-offer'
                ? OfferPage::where('page_key', $key)->firstOrFail()
                : ServicePage::where('page_key', $key)->firstOrFail();

            foreach ($content['page'] as $field => $value) {
                $this->assertSame($value, $page->getAttribute($field), $key.'.'.$field);
            }

            foreach ($content['cards'] ?? [] as $cardData) {
                $card = $page->cards()->where('card_key', $cardData['card_key'])->firstOrFail();
                foreach ($cardData as $field => $value) {
                    $this->assertSame($value, $card->getAttribute($field), $key.'.cards.'.$field);
                }
            }

            foreach ($content['sections'] ?? [] as $sectionData) {
                $section = $page->sections()->where('section_key', $sectionData['section_key'])->firstOrFail();
                $items = $sectionData['items'];
                unset($sectionData['items']);

                foreach ($sectionData as $field => $value) {
                    $this->assertSame($value, $section->getAttribute($field), $key.'.sections.'.$field);
                }

                $this->assertSame($items, $section->items()->pluck('text')->all());
                foreach ($section->items as $index => $item) {
                    $this->assertSame($index + 1, $item->display_order);
                    $this->assertTrue($item->is_enabled);
                }
            }

            foreach ($content['courses'] ?? [] as $courseData) {
                $course = $page->courses()->where('display_order', $courseData['display_order'])->firstOrFail();
                foreach ($courseData as $field => $value) {
                    $this->assertSame($value, $course->getAttribute($field), $key.'.courses.'.$field);
                }
            }

            $seo = PageSeo::where('page_key', $key)->firstOrFail();
            $this->assertSame($page->hero_title.' | ZIPROH', $seo->meta_title);
            $this->assertSame($content['meta_description'], $seo->meta_description);
            $this->assertSame('/'.$key, $seo->canonical_url);
            $this->assertSame('index,follow', $seo->robots);
        }
    }

    public function test_admin_forms_and_scoped_routes_render_and_require_login(): void
    {
        $this->get(route('admin.offer.edit'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.academy.courses.index'))->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.offer.edit'))->assertOk()->assertSee('required-indicator')->assertSee('data-image-preview-input', false);
        $this->get(route('admin.offer.cards.index'))->assertOk();
        $this->get(route('admin.offer.cards.edit', OfferCard::first()))->assertOk();
        foreach (ServicePage::all() as $page) {
            $this->get(route('admin.services.edit', $page->page_key))->assertOk();
            $this->get(route('admin.services.sections.index', $page->page_key))->assertOk();
            foreach ($page->sections as $section) {
                $this->get(route('admin.services.sections.edit', [$page->page_key, $section]))->assertOk();
                if ($section->items()->exists()) {
                    $this->get(route('admin.services.items.index', [$page->page_key, $section]))->assertOk()->assertSee('contentRecordDeleteModal');
                    $this->get(route('admin.services.items.create', [$page->page_key, $section]))->assertOk();
                    $this->get(route('admin.services.items.edit', [$page->page_key, $section, $section->items->first()->id]))->assertOk();
                }
            }
        }
        $this->get(route('admin.academy.courses.index'))->assertOk();
        $this->get(route('admin.academy.courses.create'))->assertOk()->assertSee('name="pdf"', false);
        $this->get(route('admin.academy.courses.edit', AcademyCourse::first()->id))->assertOk();
        $this->get('/admin/services/not-a-page')->assertNotFound();
        $section = ServiceSection::whereHas('page', fn ($q) => $q->where('page_key', 'quality-compliance'))->first();
        $this->get(route('admin.services.sections.edit', ['ziproh-academy', $section]))->assertNotFound();
    }

    public function test_page_updates_seo_urls_publishing_and_optional_accessibility(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (array_merge([OfferPage::first()], ServicePage::all()->all()) as $page) {
            $route = $page instanceof OfferPage ? route('admin.offer.update') : route('admin.services.update', $page->page_key);
            $payload = $this->payload($page);
            $this->put($route, array_replace($payload, ['hero_accessible_label' => null, 'cta_button_url' => '/contact?enquiry=ZIPROH%20Academy', 'canonical_url' => 'https://example.com/'.$page->page_key, 'meta_title' => 'Updated SEO title']))->assertSessionHasNoErrors();
            $this->get('/'.$page->page_key)->assertOk()->assertSee('<title>Updated SEO title</title>', false)->assertSee('https://example.com/'.$page->page_key, false);
            foreach (['contact.index', '//example.com', 'javascript:alert(1)'] as $bad) {
                $this->put($route, array_replace($payload, ['cta_button_url' => $bad, 'canonical_url' => $bad]))->assertSessionHasErrors(['cta_button_url', 'canonical_url']);
            }
            $this->put($route, array_replace($payload, ['is_published' => 0]))->assertSessionHasNoErrors();
            $this->get('/'.$page->page_key)->assertNotFound();
        }
    }

    public function test_section_editing_visibility_escaping_and_cross_page_isolation(): void
    {
        $this->actingAs(User::factory()->create());
        $page = ServicePage::where('page_key', 'quality-compliance')->first();
        $section = $page->sections()->where('section_key', 'introduction')->first();
        $url = route('admin.services.sections.update', [$page->page_key, $section]);
        $data = ['heading' => '<script>alert(1)</script>', 'body_paragraphs' => ['Edited introduction'], 'is_enabled' => 1];
        $this->put($url, $data)->assertSessionHasNoErrors();
        $this->get('/quality-compliance')->assertSee($data['heading'])->assertDontSee($data['heading'], false)->assertSee('Edited introduction');
        $this->get('/ziproh-academy')->assertDontSee('Edited introduction');
        $this->put($url, array_replace($data, ['is_enabled' => 0]))->assertSessionHasNoErrors();
        $this->get('/quality-compliance')->assertDontSee('Edited introduction');
        $this->put($url, array_replace($data, ['body_paragraphs' => []]))->assertSessionHasErrors('body_paragraphs');
        $this->put($url, array_replace($data, ['body_paragraphs' => [1 => 'Wrong paragraph index']]))->assertSessionHasErrors('body_paragraphs');
        $this->put(route('admin.services.sections.update', ['ziproh-academy', $section]), $data)->assertNotFound();
    }

    public function test_offer_card_edits_render_and_keep_fixed_diagram_structure(): void
    {
        $this->actingAs(User::factory()->create());
        $card = OfferCard::first();
        $data = $card->only(['title', 'tagline', 'description', 'button_text', 'button_url']);
        $data['button_text'] = 'Discover this offer';
        $data['title'] = "ZIPROH\nUpdated service";
        $this->put(route('admin.offer.cards.update', $card), $data)->assertSessionHasNoErrors();
        $this->get('/the-ziproh-offer')->assertSee('Discover this offer')->assertSee("ZIPROH<br>\nUpdated service", false);
        $this->put(route('admin.offer.cards.update', $card), array_replace($data, ['button_url' => 'services.academy']))->assertSessionHasErrors('button_url');
        $page = OfferPage::first();
        $this->put(route('admin.offer.update'), array_replace($this->payload($page), ['intro_heading' => 'Editable offer heading']))->assertSessionHasNoErrors();
        $this->get('/the-ziproh-offer')->assertSee('Editable offer heading');
    }

    public function test_offer_hub_description_matches_the_existing_database_limit(): void
    {
        $this->actingAs(User::factory()->create());
        $page = OfferPage::first();
        $this->put(route('admin.offer.update'), array_replace($this->payload($page), ['hub_description' => str_repeat('x', 255)]))
            ->assertSessionHasNoErrors();
        $this->assertSame(255, strlen($page->fresh()->hub_description));
        $this->put(route('admin.offer.update'), array_replace($this->payload($page), ['hub_description' => str_repeat('x', 256)]))
            ->assertSessionHasErrors('hub_description');
        $this->assertSame(255, strlen($page->fresh()->hub_description));
        $response = $this->get(route('admin.offer.edit'))->assertOk()->assertSee('Introduction')->assertDontSee('Introductionn');
        $document = new \DOMDocument;
        @$document->loadHTML($response->getContent());
        $xpath = new \DOMXPath($document);
        $this->assertSame('255', $xpath->query('//textarea[@name="hub_description"]')->item(0)->getAttribute('maxlength'));
    }

    public function test_only_academy_loads_programmes_on_the_public_side(): void
    {
        foreach (ServicePage::all() as $page) {
            $this->get('/'.$page->page_key)->assertOk()->assertViewHas('cmsPage',
                fn (ServicePage $loaded) => $loaded->relationLoaded('courses') === ($page->page_key === 'ziproh-academy'));
        }
    }

    public function test_page_and_seo_failure_preserves_previous_uploads_and_database_content(): void
    {
        $this->actingAs(User::factory()->create());
        $page = ServicePage::where('page_key', 'ziproh-academy')->first();
        $url = route('admin.services.update', $page->page_key);
        $this->put($url, $this->payload($page) + ['hero_image' => $this->png(1920, 480, 100), 'og_image' => $this->png(1200, 630, 100)])
            ->assertSessionHasNoErrors();
        $page->refresh()->load('seo');
        $this->uploads = [[$page->hero_image_path, 'academy'], [$page->seo->og_image_path, 'academy']];
        $beforeFiles = glob(public_path('uploads/academy/*')) ?: [];
        $beforePage = $page->getAttributes();
        $beforeSeo = $page->seo->getAttributes();
        $event = 'eloquent.saving: '.PageSeo::class;
        Event::listen($event, fn () => throw new \RuntimeException('Simulated SEO failure'));
        $this->withoutExceptionHandling();
        try {
            $this->put($url, array_replace($this->payload($page), [
                'hero_title' => 'Must roll back', 'hero_image' => $this->png(1920, 480, 90), 'og_image' => $this->png(1200, 630, 90),
            ]));
            $this->fail('Expected the simulated SEO failure.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Simulated SEO failure', $exception->getMessage());
        } finally {
            Event::forget($event);
        }
        $this->assertSame($beforeFiles, glob(public_path('uploads/academy/*')) ?: []);
        $this->assertSame($beforePage, $page->fresh()->getAttributes());
        $this->assertSame($beforeSeo, $page->fresh()->seo->getAttributes());
        foreach ($this->uploads as [$path]) {
            $this->assertFileExists(public_path($path));
        }
    }

    public function test_section_illustration_dimensions_alt_and_replacement(): void
    {
        $this->actingAs(User::factory()->create());
        $section = ServiceSection::where('section_key', 'more-than-a-course')->first();
        $url = route('admin.services.sections.update', ['ziproh-academy', $section]);
        $data = $section->only(['heading', 'body_paragraphs', 'image_alt', 'is_enabled']);
        $this->put($url, $data + ['image' => $this->png(519, 408, 100)])->assertSessionHasErrors('image');
        $this->put($url, array_replace($data, ['image_alt' => '']))->assertSessionHasErrors('image_alt');
        $this->put($url, $data + ['image' => $this->png(520, 408, 100)])->assertSessionHasNoErrors();
        $path = $section->fresh()->image_path;
        $this->uploads[] = [$path, 'academy'];
        $this->assertFileExists(public_path($path));
        $this->get('/ziproh-academy')->assertSee(asset($path), false)->assertSee($section->image_alt);
        $this->put($url, $data + ['image' => $this->png(520, 408, 90)])->assertSessionHasNoErrors();
        $this->uploads[] = [$section->fresh()->image_path, 'academy'];
        $this->assertFileDoesNotExist(public_path($path));
    }

    public function test_digital_illustrations_accept_matching_portrait_ratio_and_reject_wrong_ratio(): void
    {
        $this->actingAs(User::factory()->create());
        $page = ServicePage::where('page_key', 'digital-transformation')->first();
        $section = $page->sections()->where('section_key', 'introduction')->first();
        $url = route('admin.services.sections.update', [$page->page_key, $section]);
        $data = $section->only(['heading', 'body_paragraphs', 'image_alt', 'is_enabled']);
        $this->put($url, $data + ['image' => $this->png(500, 500, 100)])->assertSessionHasErrors('image');
        $this->put($url, $data + ['image' => $this->png(872, 1345, 100)])->assertSessionHasNoErrors();
        $path = $section->fresh()->image_path;
        $this->uploads[] = [$path, 'digital-transformation'];
        $this->assertFileExists(public_path($path));
    }

    public function test_failed_page_save_rolls_back_database_and_removes_new_upload(): void
    {
        $this->actingAs(User::factory()->create());
        $page = ServicePage::where('page_key', 'ziproh-academy')->first();
        $before = glob(public_path('uploads/academy/*')) ?: [];
        $event = 'eloquent.saving: '.ServicePage::class;
        Event::listen($event, fn () => throw new \RuntimeException('Simulated database save failure'));
        $this->withoutExceptionHandling();
        try {
            $this->put(route('admin.services.update', $page->page_key), $this->payload($page) + ['hero_image' => $this->png(1920, 480, 100)]);
            $this->fail('Expected the simulated failure.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Simulated database save failure', $exception->getMessage());
        } finally {
            Event::forget($event);
        }
        $this->assertSame($before, glob(public_path('uploads/academy/*')) ?: []);
        $this->assertSame('assets/img/hero-way.jpg', $page->fresh()->hero_image_path);
    }

    public function test_checklist_crud_ordering_ajax_toggle_delete_and_scoping(): void
    {
        $this->actingAs(User::factory()->create());
        $section = ServiceSection::where('section_key', 'support')->first();
        $params = [$section->page->page_key, $section->id];
        $this->post(route('admin.services.items.store', $params), ['text' => 'New checklist item', 'display_order' => 1, 'is_enabled' => 1])->assertSessionHasNoErrors();
        $item = $section->items()->where('text', 'New checklist item')->first();
        $this->assertSame(1, $item->display_order);
        $ids = $section->items()->pluck('id')->reverse()->values()->all();
        $this->putJson(route('admin.services.items.reorder', $params), ['order' => $ids])->assertOk();
        $this->assertSame($ids, $section->items()->pluck('id')->all());
        $this->putJson(route('admin.services.items.reorder', $params), ['order' => [$item->id]])->assertUnprocessable();
        $recordParams = [...$params, $item->id];
        $this->put(route('admin.services.items.update', $recordParams), ['text' => 'Changed item', 'display_order' => 2, 'is_enabled' => 1])->assertSessionHasNoErrors();
        $this->assertSame(2, $item->fresh()->display_order);
        $this->patchJson(route('admin.services.items.toggle', $recordParams))->assertOk()->assertJson(['is_enabled' => false]);
        $this->get('/'.$section->page->page_key)->assertDontSee('Changed item');
        $other = ServiceSection::where('id', '!=', $section->id)->whereHas('items')->first();
        $this->deleteJson(route('admin.services.items.destroy', [$other->page->page_key, $other->id, $item->id]))->assertNotFound();
        $this->deleteJson(route('admin.services.items.destroy', $recordParams))->assertOk();
        $this->assertDatabaseMissing('service_section_items', ['id' => $item->id]);
        $this->assertSame(range(1, $section->items()->count()), $section->items()->pluck('display_order')->all());
    }

    public function test_yajra_search_sort_and_item_ids_are_correct(): void
    {
        $this->actingAs(User::factory()->create());
        $section = ServiceSection::where('section_key', 'pathways')->first();
        $url = route('admin.services.items.index', [$section->page->page_key, $section->id]);
        $query = ['draw' => 1, 'start' => 0, 'length' => 10, 'columns' => [
            ['data' => 'display_order', 'name' => 'display_order', 'searchable' => 'true', 'orderable' => 'true'],
            ['data' => 'content', 'name' => 'text', 'searchable' => 'true', 'orderable' => 'true'],
        ], 'order' => [['column' => 0, 'dir' => 'desc']]];
        $response = $this->getJson($url.'?'.http_build_query($query), ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->assertJsonPath('recordsTotal', 8);
        $this->assertSame($section->items()->reorder()->orderByDesc('display_order')->pluck('id')->all(), array_column($response->json('data'), 'id'));
        $query['search'] = ['value' => 'Executive', 'regex' => 'false'];
        $this->getJson($url.'?'.http_build_query($query), ['X-Requested-With' => 'XMLHttpRequest'])->assertOk()->assertJsonPath('recordsFiltered', 1);
    }

    public function test_seeder_reruns_preserve_edits_disabled_and_deleted_records(): void
    {
        OfferPage::first()->update([
            'hero_title' => 'Edited offer', 'hero_image_path' => 'uploads/offer/custom.jpg',
            'hero_accessible_label' => null, 'intro_heading' => 'Edited introduction',
            'intro_paragraph_1' => 'Edited first paragraph', 'intro_paragraph_2' => 'Edited second paragraph',
            'hub_title' => 'Edited hub', 'hub_description' => 'Edited hub description',
            'connection_heading' => 'Edited connection', 'connection_paragraph' => 'Edited connection description',
            'logic_heading' => 'Edited logic', 'logic_paragraph' => 'Edited logic description',
            'cta_heading' => 'Edited CTA', 'cta_description' => 'Edited CTA description',
            'cta_button_text' => 'Edited button', 'cta_button_url' => '/custom-offer', 'is_published' => false,
        ]);
        foreach (ServicePage::all() as $index => $page) {
            $page->update([
                'hero_title' => 'Edited '.$page->page_key, 'hero_image_path' => 'uploads/services/custom.jpg',
                'hero_accessible_label' => null, 'is_published' => false,
                'cta_heading' => 'Edited CTA', 'cta_description' => 'Edited CTA description',
                'cta_button_text' => 'Edited CTA button', 'cta_button_url' => '/custom-cta',
                'enquiry_button_text' => 'Edited enquiry',
                'enquiry_button_url' => $index % 2 === 0 ? '/custom/'.$page->page_key : 'https://example.com/'.$page->page_key,
            ]);
            $section = $page->sections()->first();
            $section->update([
                'heading' => 'Edited section', 'body_paragraphs' => ['Edited paragraph'],
                'image_path' => 'uploads/services/section.jpg', 'image_alt' => 'Edited alt',
                'display_order' => 99, 'is_enabled' => false,
            ]);
            $page->sections()->where('section_key', 'support')->first()?->delete();
        }
        ServiceSectionItem::first()->update(['text' => 'Edited item', 'display_order' => 99, 'is_enabled' => false]);
        ServiceSectionItem::orderByDesc('id')->first()->delete();
        OfferCard::first()->update([
            'title' => 'Edited card', 'tagline' => 'Edited tagline', 'description' => 'Edited card description',
            'button_text' => 'Edited button', 'button_url' => '/custom-card', 'display_order' => 99,
        ]);
        OfferCard::orderByDesc('id')->first()->delete();
        AcademyCourse::first()->update([
            'title' => 'Edited course', 'tagline' => 'Edited tagline', 'thumbnail_path' => 'uploads/academy/custom.jpg',
            'thumbnail_alt' => 'Edited alt', 'pdf_path' => 'uploads/academy/custom.pdf',
            'button_text' => 'Edited button', 'display_order' => 99, 'is_enabled' => false,
        ]);
        AcademyCourse::orderByDesc('id')->first()->delete();
        foreach (PageSeo::all() as $seo) {
            $seo->update([
                'meta_title' => 'Edited SEO', 'meta_description' => 'Edited description', 'meta_keywords' => 'edited,keywords',
                'canonical_url' => 'https://example.com/'.$seo->page_key, 'robots' => 'noindex,nofollow',
                'og_title' => 'Edited OG title', 'og_description' => 'Edited OG description',
                'og_image_path' => 'uploads/services/og.jpg',
            ]);
        }

        $models = [OfferPage::class, OfferCard::class, ServicePage::class, ServiceSection::class,
            ServiceSectionItem::class, AcademyCourse::class, PageSeo::class];
        $before = [];
        foreach ($models as $model) {
            $before[$model] = $model::orderBy('id')->get()->toJson();
        }
        $this->travel(1)->days();

        foreach ([OfferSeeder::class, QualityComplianceSeeder::class, AcademySeeder::class,
            ComplianceCentreSeeder::class, DigitalTransformationSeeder::class,
            OfferServicesSeeder::class, OfferServicesSeeder::class] as $seeder) {
            $this->seed($seeder);
            foreach ($models as $model) {
                $this->assertSame($before[$model], $model::orderBy('id')->get()->toJson(), $seeder.' changed '.$model);
            }
        }
    }

    public function test_seeder_reruns_do_not_repopulate_empty_collections(): void
    {
        OfferCard::query()->delete();
        AcademyCourse::query()->delete();
        ServiceSectionItem::query()->delete();
        ServiceSection::query()->delete();

        for ($run = 0; $run < 2; $run++) {
            $this->seed(OfferServicesSeeder::class);
            $this->assertSame(0, OfferCard::count());
            $this->assertSame(0, AcademyCourse::count());
            $this->assertSame(0, ServiceSection::count());
            $this->assertSame(0, ServiceSectionItem::count());
        }
    }

    public function test_image_upload_limits_replacement_and_safe_cleanup(): void
    {
        $this->actingAs(User::factory()->create());
        $page = ServicePage::where('page_key', 'ziproh-academy')->first();
        $url = route('admin.services.update', $page->page_key);
        foreach ([['hero_image', 1919, 480, 100], ['hero_image', 1920, 480, 201], ['og_image', 1200, 629, 100], ['og_image', 1200, 630, 201]] as [$field, $w, $h, $kb]) {
            $this->put($url, $this->payload($page) + [$field => $this->png($w, $h, $kb)])->assertSessionHasErrors($field);
        }
        $this->put($url, $this->payload($page) + ['hero_image' => $this->png(1920, 480, 100), 'og_image' => $this->png(1200, 630, 100)])->assertSessionHasNoErrors();
        $old = $page->fresh()->hero_image_path;
        $og = $page->fresh()->seo->og_image_path;
        $this->uploads = [[$old, 'academy'], [$og, 'academy']];
        $this->assertFileExists(public_path($old));
        $this->put($url, $this->payload($page) + ['hero_image' => $this->png(1920, 480, 90), 'remove_og_image' => 1])->assertSessionHasNoErrors();
        $new = $page->fresh()->hero_image_path;
        $this->uploads[] = [$new, 'academy'];
        $this->assertFileDoesNotExist(public_path($old));
        $this->assertFileDoesNotExist(public_path($og));
        $this->assertFileExists(public_path($new));
        OfferServiceUpload::delete('assets/img/hero-way.jpg', 'academy');
        $this->assertFileExists(public_path('assets/img/hero-way.jpg'));
    }

    public function test_programme_pdf_upload_edit_toggle_order_delete_and_validation(): void
    {
        $this->actingAs(User::factory()->create());
        $payload = ['title' => 'New programme', 'tagline' => 'Practical learning', 'thumbnail_alt' => 'Programme flyer', 'button_text' => 'View details', 'display_order' => 1, 'is_enabled' => 1];
        $this->post(route('admin.academy.courses.store'), $payload)->assertSessionHasErrors(['thumbnail', 'pdf']);
        $this->post(route('admin.academy.courses.store'), $payload + ['thumbnail' => $this->png(909, 682, 100), 'pdf' => UploadedFile::fake()->create('bad.txt', 10, 'text/plain')])->assertSessionHasErrors(['thumbnail', 'pdf']);
        $this->post(route('admin.academy.courses.store'), $payload + ['thumbnail' => $this->png(910, 682, 100), 'pdf' => $this->pdf()])->assertSessionHasNoErrors();
        $record = AcademyCourse::where('title', 'New programme')->firstOrFail();
        $this->uploads = [[$record->thumbnail_path, 'academy'], [$record->pdf_path, 'academy']];
        $this->assertFileExists(public_path($record->pdf_path));
        $this->get('/ziproh-academy')->assertSee('data-pdf-title="New programme"', false)->assertSee(asset($record->pdf_path), false);
        $oldPdf = $record->pdf_path;
        $this->put(route('admin.academy.courses.update', $record->id), $payload + ['pdf' => $this->pdf()])->assertSessionHasNoErrors();
        $this->uploads[] = [$record->fresh()->pdf_path, 'academy'];
        $this->assertFileDoesNotExist(public_path($oldPdf));
        $this->patchJson(route('admin.academy.courses.toggle', $record->id))->assertOk()->assertJson(['is_enabled' => false]);
        $this->get('/ziproh-academy')->assertDontSee('New programme');
        $ids = AcademyCourse::orderBy('display_order')->pluck('id')->reverse()->values()->all();
        $this->putJson(route('admin.academy.courses.reorder'), ['order' => $ids])->assertOk();
        $this->deleteJson(route('admin.academy.courses.destroy', $record->id))->assertOk();
        $this->assertFileDoesNotExist(public_path($record->thumbnail_path));
        $this->assertFileDoesNotExist(public_path($record->fresh()?->pdf_path ?? $this->uploads[2][0]));
        $this->assertSame([1, 2], AcademyCourse::orderBy('display_order')->pluck('display_order')->all());
    }

    private function payload($page): array
    {
        $payload = collect($page->getAttributes())->except(['id', 'page_key', 'hero_image_path', 'created_at', 'updated_at'])->all() + ['robots' => 'index,follow'];
        if ($page instanceof ServicePage) {
            $predefined = '/contact?enquiry='.$page->page_key;
            $payload['enquiry_destination'] = $page->enquiry_button_url === $predefined ? $predefined : 'other';
            $payload['enquiry_custom_url'] = $page->enquiry_button_url;
        }

        return $payload;
    }

    private function png(int $width, int $height, int $size): UploadedFile
    {
        $chunk = fn ($type, $data) => pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
        $png = "\x89PNG\r\n\x1a\n".$chunk('IHDR', pack('NNC5', $width, $height, 8, 2, 0, 0, 0));
        $png .= $chunk('IDAT', gzcompress(str_repeat("\0".str_repeat("\0\0\0", $width), $height))).$chunk('IEND', '');

        return UploadedFile::fake()->createWithContent('image.png', str_pad($png, max(strlen($png), $size * 1024), "\0"));
    }

    private function pdf(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('programme.pdf', "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF\n");
    }
}
