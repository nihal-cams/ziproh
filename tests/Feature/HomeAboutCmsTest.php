<?php

namespace Tests\Feature;

use App\Models\AboutAccreditation;
use App\Models\AboutBringItem;
use App\Models\AboutPage;
use App\Models\AboutSocialInitiative;
use App\Models\AboutValue;
use App\Models\AboutWorkingPrinciple;
use App\Models\CaseStudy;
use App\Models\HomeCaseStudy;
use App\Models\HomeClarityItem;
use App\Models\HomeHeroSlide;
use App\Models\HomeOfferCard;
use App\Models\HomePage;
use App\Models\HomeProviderCard;
use App\Models\HomeSupportItem;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\AboutImage;
use App\Support\HomeImage;
use App\Support\TestimonialImage;
use Database\Seeders\AboutSeeder;
use Database\Seeders\CaseStudySeeder;
use Database\Seeders\HomeSeeder;
use DOMDocument;
use DOMXPath;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HomeAboutCmsTest extends TestCase
{
    use RefreshDatabase;

    private array $uploadedPaths = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([CaseStudySeeder::class, HomeSeeder::class, AboutSeeder::class]);
    }

    protected function tearDown(): void
    {
        foreach ($this->uploadedPaths as $path) {
            HomeImage::delete($path);
            AboutImage::delete($path);
            TestimonialImage::delete($path);
        }
        parent::tearDown();
    }

    public static function pages(): array
    {
        return [['home', '/', HomePage::class], ['about', '/about', AboutPage::class]];
    }

    public static function collections(): array
    {
        return [
            ['home.slides', HomeHeroSlide::class, 3, 'heading'],
            ['home.provider-cards', HomeProviderCard::class, 4, 'title'],
            ['home.clarity-items', HomeClarityItem::class, 3, 'description'],
            ['home.support-items', HomeSupportItem::class, 12, 'description'],
            ['home.offer-cards', HomeOfferCard::class, 4, 'title'],
            ['home.case-studies', HomeCaseStudy::class, 2, 'button_text'],
            ['about.values', AboutValue::class, 7, 'title'],
            ['about.bring-items', AboutBringItem::class, 7, 'description'],
            ['about.working-principles', AboutWorkingPrinciple::class, 9, 'title'],
            ['about.accreditations', AboutAccreditation::class, 3, 'name'],
            ['about.social-initiatives', AboutSocialInitiative::class, 2, 'title'],
            ['testimonials', Testimonial::class, 6, 'person_name'],
        ];
    }

    #[DataProvider('pages')]
    public function test_public_seed_content_matches_static_reference(string $key, string $url, string $model): void
    {
        $response = $this->get($url)->assertOk();
        $fixture = file_get_contents(base_path('tests/Fixtures/'.$key.'-public.html'));
        $this->assertSame($this->contentText($fixture), $this->contentText($response->getContent()));
        $this->assertSame($this->links($fixture), $this->links($response->getContent()));
        $expectedImages = $this->images($fixture);
        foreach ($expectedImages as &$image) {
            $image[1] = self::iconAlts()[$image[0]] ?? $image[1];
        }
        unset($image);
        $this->assertSame($expectedImages, $this->images($response->getContent()));
        $response->assertSee('data-testi-autoplay="6000"', false)
            ->assertSee('data-testi="prev"', false)->assertSee('data-testi="next"', false);
        $this->assertSame($key === 'home' ? 7 : 6, substr_count($response->getContent(), 'aria-roledescription="slide"'));
        $this->get($key === 'home' ? '/index.html' : '/about.html')->assertRedirect($url);
    }

    #[DataProvider('pages')]
    public function test_editor_auth_validation_seo_and_publication(string $key, string $url, string $model): void
    {
        $this->get(route('admin.'.$key.'.edit'))->assertRedirect(route('admin.login'));
        $this->put(route('admin.'.$key.'.update'), [])->assertRedirect(route('admin.login'));
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.'.$key.'.edit'))->assertOk()->assertSee('Publishing')->assertSee('data-image-preview-input', false)
            ->assertSee('fa-floppy-disk', false)->assertSee('required-indicator', false)
            ->assertSee('© '.date('Y').' ZIPROH. All Rights Reserved.');
        $payload = $this->pagePayload($key, $model);
        $this->put(route('admin.'.$key.'.update'), [])->assertSessionHasErrors(['is_published', 'robots']);
        $destination = $key === 'home' ? 'cta_button_url' : 'social_button_url';
        foreach (['home.index', '//evil.test/path', 'javascript:alert(1)', '/has space', '/bad\\path'] as $invalid) {
            $this->put(route('admin.'.$key.'.update'), array_replace($payload, [$destination => $invalid, 'canonical_url' => $invalid]))
                ->assertSessionHasErrors([$destination, 'canonical_url']);
        }
        $heading = $key === 'home' ? 'about_heading' : 'intro_heading';
        $this->put(route('admin.'.$key.'.update'), array_replace($payload, [
            $heading => 'Edited public heading', $destination => '/contact?enquiry=general',
            'meta_title' => 'Edited page SEO', 'canonical_url' => $url,
        ]))->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->get($url)->assertOk()->assertSee('Edited public heading')->assertSee('<title>Edited page SEO</title>', false)
            ->assertSee('href="'.e(url('/contact?enquiry=general')).'"', false);
        $this->put(route('admin.'.$key.'.update'), array_replace($payload, ['is_published' => 0]))->assertSessionHasNoErrors();
        $this->get($url)->assertNotFound();
    }

    #[DataProvider('collections')]
    public function test_collection_crud_ajax_ordering_and_seed_preservation(string $resource, string $model, int $count, string $content): void
    {
        $r = 'admin.'.$resource;
        $this->assertSame($count, $model::count());
        $record = $model::orderBy('display_order')->firstOrFail();
        $this->get(route($r.'.index'))->assertRedirect(route('admin.login'));
        $this->deleteJson(route($r.'.destroy', $record))->assertUnauthorized();
        $this->actingAs(User::factory()->create());
        $this->get(route($r.'.index'))->assertOk()->assertSee('contentRecordDeleteModal')
            ->assertSee('cms-listings.js')->assertSee('cms-listings.css');
        $this->get(route($r.'.create'))->assertOk()->assertSee('fa-floppy-disk');
        $this->get(route($r.'.edit', $record))->assertOk();
        $this->getJson(route($r.'.index').'?draw=1&start=0&length=10', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertJsonPath('recordsTotal', $count)->assertJsonStructure(['data' => [['content', 'status', 'actions']]]);
        $payload = $record->only(array_diff($record->getFillable(), ['id', 'home_page_id', 'about_page_id', 'image_path', 'image_width', 'image_height']));
        $payload[$content] = 'Edited repeatable content';
        $payload['display_order'] = $count;
        $this->put(route($r.'.update', $record), $payload)->assertSessionHasNoErrors();
        $this->assertSame($count, $record->fresh()->display_order);
        $this->assertSame('Edited repeatable content', $record->fresh()->$content);
        $this->patchJson(route($r.'.toggle', $record))->assertOk()->assertJsonPath('is_enabled', false);
        $order = $model::orderByDesc('display_order')->pluck('id')->all();
        $this->putJson(route($r.'.reorder'), ['order' => $order])->assertOk();
        $this->assertSame($order, $model::orderBy('display_order')->pluck('id')->all());
        $this->putJson(route($r.'.reorder'), ['order' => [$order[0]]])->assertUnprocessable();
        $payload['display_order'] = 1;
        $payload['is_enabled'] = 1;
        if ($record->image_path) {
            $payload['image'] = $this->validImage($model);
        }
        if ($model === HomeCaseStudy::class) {
            $payload['case_study_id'] = CaseStudy::whereNotIn('id', HomeCaseStudy::pluck('case_study_id'))->firstOrFail()->id;
        }
        $this->post(route($r.'.store'), $payload)->assertSessionHasNoErrors();
        $created = $model::orderByDesc('id')->firstOrFail();
        if ($created->image_path) {
            $this->uploadedPaths[] = $created->image_path;
            $this->assertFileExists(public_path($created->image_path));
        }
        $this->assertSame($count + 1, $model::count());
        $this->deleteJson(route($r.'.destroy', $created))->assertOk()->assertJsonStructure(['message']);
        if ($created->image_path) {
            $this->assertFileDoesNotExist(public_path($created->image_path));
        }
        $this->seed([HomeSeeder::class, AboutSeeder::class]);
        $this->assertSame($count, $model::count());
        $this->assertSame('Edited repeatable content', $record->fresh()->$content);
        $this->assertFalse($record->fresh()->is_enabled);
        $model::query()->delete();
        $this->seed([HomeSeeder::class, AboutSeeder::class]);
        $this->assertSame(0, $model::count());
    }

    public function test_shared_testimonials_update_both_pages_and_empty_collections_are_safe(): void
    {
        $testimonial = Testimonial::firstOrFail();
        $testimonial->update(['quote' => 'Shared CMS testimonial']);
        foreach (['/', '/about'] as $url) {
            $this->get($url)->assertOk()->assertSee('Shared CMS testimonial');
        }
        Testimonial::query()->update(['is_enabled' => false]);
        HomeHeroSlide::query()->update(['is_enabled' => false]);
        $this->get('/')->assertOk()->assertDontSee('class="testi reveal"', false);
        $this->get('/')->assertDontSee('id="heroCarousel"', false);
        $this->get('/about')->assertOk()->assertDontSee('class="testi reveal"', false);
        HomeHeroSlide::query()->update(['is_enabled' => true]);
        $response = $this->get('/')->assertOk()->assertSee('Independent assurance you can trust');
        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
    }

    public function test_removed_hero_controls_are_absent_from_schema_forms_and_public_rendering(): void
    {
        $this->assertFalse(Schema::hasColumn('home_pages', 'hero_carousel_label'));
        $this->assertFalse(Schema::hasColumn('home_hero_slides', 'image_position'));
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.home.edit'))->assertOk()->assertDontSee('Carousel accessible label')->assertDontSee('hero_carousel_label');
        $this->get(route('admin.home.slides.create'))->assertOk()->assertDontSee('image_position');
        $slide = HomeHeroSlide::firstOrFail();
        $this->get(route('admin.home.slides.edit', $slide))->assertOk()->assertDontSee('image_position');
        $payload = $slide->only(array_diff($slide->getFillable(), ['home_page_id', 'image_path']));
        $this->put(route('admin.home.slides.update', $slide), $payload)->assertSessionHasNoErrors();
        HomeHeroSlide::query()->update(['is_enabled' => true]);
        $response = $this->get('/')->assertOk()->assertSee('aria-label="ZIPROH highlights"', false)->assertDontSee('hero-slide__media--top');
        $this->assertSame(3, substr_count($response->getContent(), 'class="hero-slide__media"'));
    }

    public function test_icon_previews_have_contrast_and_seeded_alts_preserve_custom_edits(): void
    {
        $this->actingAs(User::factory()->create());
        foreach ([
            ['home.provider-cards', HomeProviderCard::class, 'hand-shake.png'],
            ['home.offer-cards', HomeOfferCard::class, 'shield.png'],
            ['about.values', AboutValue::class, 'tick.png'],
        ] as [$resource, $model, $sample]) {
            $record = $model::firstOrFail();
            $this->get(route('admin.'.$resource.'.create'))->assertOk()
                ->assertSee('image-field-preview--icon')->assertSee(asset('assets/img/'.$sample), false)
                ->assertSee('Sample icon preview.')->assertSee('data-image-preview-input', false);
            $this->get(route('admin.'.$resource.'.edit', $record))->assertOk()
                ->assertSee('image-field-preview--icon')->assertSee(asset($record->image_path), false);
            foreach ($model::all() as $card) {
                $this->assertSame(self::iconAlts()[basename($card->image_path)], $card->image_alt);
            }
            $record->update(['image_alt' => null]);
            $custom = $model::orderBy('id')->skip(1)->firstOrFail();
            $custom->update(['title' => 'Admin edited title', 'image_alt' => 'Administrator supplied alt text']);
            $this->seed([HomeSeeder::class, AboutSeeder::class]);
            $this->assertSame(self::iconAlts()[basename($record->image_path)], $record->fresh()->image_alt);
            $this->assertSame('Administrator supplied alt text', $custom->fresh()->image_alt);
            $this->assertSame('Admin edited title', $custom->fresh()->title);
        }
    }

    public function test_home_recreation_does_not_duplicate_or_recreate_shared_testimonials(): void
    {
        $testimonials = Testimonial::orderBy('id')->get()->toArray();
        HomePage::query()->delete();
        $this->seed(HomeSeeder::class);
        $this->assertSame($testimonials, Testimonial::orderBy('id')->get()->toArray());
        Testimonial::query()->delete();
        HomePage::query()->delete();
        $this->seed(HomeSeeder::class);
        $this->assertSame(0, Testimonial::count());
    }

    private static function iconAlts(): array
    {
        return [
            'hand-shake.png' => 'Handshake icon representing trusted experience',
            'men-work.png' => 'Team icon representing specialist support',
            'audit.png' => 'Audit checklist icon representing evidence into action',
            'support.png' => 'Support icon representing connected support',
            'shield.png' => 'Shield icon for ZIPROH Quality & Compliance',
            'motarboard.png' => 'Graduation cap icon for ZIPROH Academy',
            'clipboard.png' => 'Clipboard icon for ZIPROH Compliance Centre',
            'interactive.png' => 'Digital interaction icon for ZIPROH Digital Transformation',
            'tick.png' => 'Authenticity value icon',
            'hand-shake-2.png' => 'Reliability value icon',
            'trust.png' => 'Trust value icon',
            'innovation.png' => 'Innovation value icon',
            'book.png' => 'Openness value icon',
            'support-2.png' => 'Collaboration value icon',
            'empathy.png' => 'Empathy value icon',
        ];
    }

    public function test_page_upload_validation_replacement_and_seeder_preserve_admin_content(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (self::pages() as [$key, $url, $model]) {
            $payload = $this->pagePayload($key, $model);
            $field = $key === 'home' ? 'about_image' : 'hero_image';
            [$w, $h] = $key === 'home' ? [634, 420] : [1480, 986];
            $this->put(route('admin.'.$key.'.update'), array_replace($payload, [$field => UploadedFile::fake()->image('wrong.jpg', 10, 10)]))->assertSessionHasErrors($field);
            $limit = $key === 'home' ? 300 : 200;
            $this->put(route('admin.'.$key.'.update'), array_replace($payload, [$field => UploadedFile::fake()->image('large.jpg', $w, $h)->size($limit + 1)]))->assertSessionHasErrors($field);
            $this->put(route('admin.'.$key.'.update'), array_replace($payload, ['og_image' => UploadedFile::fake()->image('wrong.jpg', 10, 10)]))->assertSessionHasErrors('og_image');
            $paths = [];
            for ($i = 0; $i < 2; $i++) {
                $this->put(route('admin.'.$key.'.update'), array_replace($payload, [
                    $field => UploadedFile::fake()->image('valid.jpg', $w, $h),
                    'og_image' => UploadedFile::fake()->image('social.jpg', 1200, 630),
                ]))->assertSessionHasNoErrors();
                $page = $model::firstOrFail();
                foreach ([$page->{$field.'_path'}, $page->seo->og_image_path] as $path) {
                    $this->uploadedPaths[] = $path;
                    $this->assertMatchesRegularExpression('#^uploads/'.$key.'/[a-f0-9-]+\.jpg$#', $path);
                    $this->assertFileExists(public_path($path));
                }
                foreach ($paths as $old) {
                    $this->assertFileDoesNotExist(public_path($old));
                }
                $paths = [$page->{$field.'_path'}, $page->seo->og_image_path];
            }
            $destination = $key === 'home' ? 'cta_button_url' : 'social_button_url';
            $page->update([$destination => 'https://example.test/custom']);
            $page->seo->update(['meta_title' => 'Custom SEO']);
            $this->seed([HomeSeeder::class, AboutSeeder::class]);
            $this->assertSame('https://example.test/custom', $page->fresh()->$destination);
            $this->assertSame('Custom SEO', $page->fresh()->seo->meta_title);
            $this->put(route('admin.'.$key.'.update'), array_replace($payload, ['remove_og_image' => 1]))->assertSessionHasNoErrors();
            $this->assertNull($page->fresh()->seo->og_image_path);
            $this->assertFileDoesNotExist(public_path($paths[1]));
        }
        HomeImage::delete('assets/img/home-about.jpg');
        AboutImage::delete('assets/img/about-phone.jpg');
        TestimonialImage::delete('uploads/testimonials/../../assets/img/logo.png');
        $this->assertFileExists(public_path('assets/img/home-about.jpg'));
        $this->assertFileExists(public_path('assets/img/about-phone.jpg'));
    }

    public function test_database_failure_rolls_back_content_and_cleans_new_uploads(): void
    {
        $this->actingAs(User::factory()->create());
        $before = glob(public_path('uploads/home/*')) ?: [];
        $page = HomePage::firstOrFail();
        DB::statement("CREATE TRIGGER reject_home_seo BEFORE UPDATE ON page_seos WHEN NEW.page_key = 'home' BEGIN SELECT RAISE(ABORT, 'Test failure'); END;");
        $payload = $this->pagePayload('home', HomePage::class);
        $this->withoutExceptionHandling();
        try {
            $this->put(route('admin.home.update'), array_replace($payload, [
                'meta_title' => 'Trigger SEO update', 'about_heading' => 'Must roll back', 'about_image' => UploadedFile::fake()->image('valid.jpg', 634, 420),
            ]));
            $this->fail('Expected the simulated database failure.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString('Test failure', $exception->getMessage());
        }
        $this->assertSame($page->about_heading, $page->fresh()->about_heading);
        $this->assertSame($before, glob(public_path('uploads/home/*')) ?: []);
    }

    public function test_repeatable_images_reject_invalid_types_dimensions_and_sizes(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (self::collections() as [$resource, $model]) {
            $record = $model::firstOrFail();
            if (! $record->image_path) {
                continue;
            }
            $payload = $record->only(array_diff($record->getFillable(), ['home_page_id', 'about_page_id', 'image_path', 'image_width', 'image_height']));
            $route = route('admin.'.$resource.'.update', $record);
            $this->put($route, array_merge($payload, ['image' => UploadedFile::fake()->create('invalid.svg', 1, 'image/svg+xml')]))->assertSessionHasErrors('image');
            $wrong = str_contains($resource, 'accreditations') || $resource === 'testimonials' || str_contains($resource, 'social-initiatives')
                ? UploadedFile::fake()->image('too-wide.jpg', 2100, 100)
                : UploadedFile::fake()->image('wrong.jpg', 10, 10);
            $this->put($route, array_merge($payload, ['image' => $wrong]))->assertSessionHasErrors('image');
            $this->put($route, array_merge($payload, ['image' => $this->validImage($model)->size(2049)]))->assertSessionHasErrors('image');
            $this->assertStringStartsWith('assets/', $record->fresh()->image_path);
        }
    }

    public function test_failed_card_creation_removes_uploaded_file(): void
    {
        $this->actingAs(User::factory()->create());
        $before = glob(public_path('uploads/home/*')) ?: [];
        DB::statement("CREATE TRIGGER reject_home_card BEFORE INSERT ON home_provider_cards BEGIN SELECT RAISE(ABORT, 'Card save failed'); END;");
        $this->withoutExceptionHandling();
        try {
            $this->post(route('admin.home.provider-cards.store'), [
                'title' => 'Rollback card', 'description' => 'This record must not be saved.',
                'image_alt' => '', 'display_order' => 1, 'is_enabled' => 1,
                'image' => UploadedFile::fake()->image('valid.jpg', 48, 48),
            ]);
            $this->fail('Expected the simulated database failure.');
        } catch (QueryException $exception) {
            $this->assertStringContainsString('Card save failed', $exception->getMessage());
        }
        $this->assertDatabaseMissing('home_provider_cards', ['title' => 'Rollback card']);
        $this->assertSame($before, glob(public_path('uploads/home/*')) ?: []);
    }

    private function pagePayload(string $key, string $model): array
    {
        $page = $model::with('seo')->firstOrFail();
        $payload = $page->only(array_filter($page->getFillable(), fn ($field) => ! str_ends_with($field, '_path') && $field !== 'page_key'));

        return array_merge($payload, $page->seo->only(['meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'robots', 'og_title', 'og_description']));
    }

    private function validImage(string $model): UploadedFile
    {
        [$width, $height] = match ($model) {
            HomeHeroSlide::class => [1125, 640],
            HomeProviderCard::class, HomeOfferCard::class => [48, 48],
            AboutValue::class => [42, 42],
            default => [400, 200],
        };

        return UploadedFile::fake()->image('valid.jpg', $width, $height);
    }

    private function xpath(string $html): DOMXPath
    {
        $dom = new DOMDocument;
        @$dom->loadHTML('<meta charset="utf-8">'.$html);

        return new DOMXPath($dom);
    }

    private function contentText(string $html): array
    {
        $nodes = $this->xpath($html)->query('//main//h1 | //main//h2 | //main//h3 | //main//p | //main//li | //main//cite | //main//div[contains(concat(" ", normalize-space(@class), " "), " way-item ")]');
        $text = [];
        foreach ($nodes as $node) {
            $text[] = trim(preg_replace('/\s+/u', ' ', str_replace("\xc2\xa0", ' ', $node->textContent)));
        }

        return $text;
    }

    private function links(string $html): array
    {
        $links = [];
        foreach ($this->xpath($html)->query('//main//a[@href]') as $node) {
            $href = $node->getAttribute('href');
            $path = parse_url($href, PHP_URL_PATH);
            $path = '/'.ltrim(preg_replace('/\.html$/', '', $path), '/');
            if ($path === '/index') {
                $path = '/';
            }
            $links[] = $path.(parse_url($href, PHP_URL_FRAGMENT) ? '#'.parse_url($href, PHP_URL_FRAGMENT) : '');
        }

        return $links;
    }

    private function images(string $html): array
    {
        $images = [];
        foreach ($this->xpath($html)->query('//main//img') as $node) {
            $images[] = [basename(parse_url($node->getAttribute('src'), PHP_URL_PATH)), $node->getAttribute('alt')];
        }

        return $images;
    }
}
