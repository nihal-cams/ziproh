<?php

namespace Tests\Feature;

use App\Models\AdditionalPage;
use App\Models\LegalPage;
use App\Models\PageSeo;
use App\Models\User;
use App\Rules\AdditionalPageSlug;
use App\Support\OfferServiceUpload;
use Database\Seeders\PrivacyPolicySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdditionalPagesCmsTest extends TestCase
{
    use RefreshDatabase;

    private array $paths = [];

    protected function tearDown(): void
    {
        foreach ($this->paths as $path) {
            OfferServiceUpload::delete($path, 'additional-pages');
        }
        parent::tearDown();
    }

    private function fields(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Custom information', 'slug' => 'custom-information', 'display_order' => 1,
            'hero_title' => 'Custom information', 'hero_accessible_label' => null,
            'body' => '<h2>Information</h2><p>Original content</p>',
            'cta_heading' => 'Talk to ZIPROH', 'cta_description' => 'Find out more.',
            'cta_button_text' => 'Contact ZIPROH', 'cta_button_url' => '/contact',
            'robots' => 'index,follow', 'is_published' => 1,
        ], $overrides);
    }

    private function createPage(array $overrides = []): AdditionalPage
    {
        $this->post('/admin/additional-pages', $this->fields($overrides))->assertSessionHasNoErrors()->assertRedirect('/admin/additional-pages');

        return AdditionalPage::latest('id')->firstOrFail();
    }

    public function test_admin_dashboard_is_not_shadowed_by_the_public_custom_page_route(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create());
        $this->get('/admin')->assertOk()->assertViewIs('admin.dashboard');
    }

    public function test_authentication_and_editor_structure(): void
    {
        $this->get('/admin/additional-pages')->assertRedirect('/admin/login');
        $this->post('/admin/additional-pages', [])->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create());
        $this->get('/admin/additional-pages')->assertOk()->assertSee('Add page')->assertSee('cms-listings.css');
        $this->get('/admin/additional-pages/create')->assertOk()
            ->assertSee('Hero')->assertSee('Page Content')->assertSee('Page CTA')
            ->assertSee('Search and social metadata')->assertSee('Publishing')
            ->assertSee('data-editor-label="Page Content"', false)->assertDontSee('Last Updated Date')
            ->assertDontSee('name="last_updated_on"', false);
        $page = $this->createPage();
        $this->get('/admin/additional-pages/'.$page->id.'/edit')->assertOk()->assertSee('View public page');
        $this->get('/admin/additional-pages/not-an-id/edit')->assertNotFound();
        $this->post('/admin/logout');
        $this->patchJson('/admin/additional-pages/'.$page->id.'/toggle')->assertUnauthorized();
        $this->deleteJson('/admin/additional-pages/'.$page->id)->assertUnauthorized();
    }

    public function test_new_pages_default_to_disabled_and_unknown_urls_keep_the_existing_404_design(): void
    {
        $this->actingAs(User::factory()->create());
        $fields = $this->fields();
        unset($fields['is_published']);
        $this->post('/admin/additional-pages', $fields)->assertSessionHasNoErrors();
        $this->assertFalse(AdditionalPage::firstOrFail()->is_published);
        $this->get('/custom-information')->assertNotFound()->assertSee('We could not find that page.');
        $this->get('/nonexistent-custom-url')->assertNotFound()->assertSee('We could not find that page.');
    }

    public function test_crud_seo_slug_changes_and_public_markup(): void
    {
        $this->actingAs(User::factory()->create());
        $page = $this->createPage(['meta_title' => 'Custom SEO title', 'meta_description' => 'Custom description', 'canonical_url' => '/custom-information']);
        $key = $page->page_key;
        $this->assertStringStartsWith('additional-page-', $key);
        $this->get('/custom-information')->assertOk()->assertSee('Custom SEO title')->assertSee('Custom description')
            ->assertSee('page-hero page-hero--sm', false)->assertSee('class="legal reveal"', false)
            ->assertSee('Original content')->assertDontSee('Last updated:')->assertSee('href="'.url('/contact').'"', false);
        $this->put('/admin/additional-pages/'.$page->id, $this->fields([
            'name' => 'Changed name', 'slug' => 'changed-url', 'meta_title' => 'Changed SEO',
            'body' => '<p>Updated content</p>', 'cta_button_url' => 'https://example.test/contact',
        ]))->assertSessionHasNoErrors();
        $this->assertSame($key, $page->fresh()->page_key);
        $this->assertSame('Changed SEO', $page->fresh()->seo->meta_title);
        $this->assertDatabaseCount('page_seos', 1);
        $this->get('/custom-information')->assertNotFound();
        $this->get('/changed-url')->assertOk()->assertSee('Updated content')->assertSee('https://example.test/contact');
    }

    public function test_slug_conflicts_including_disabled_records_and_future_routes(): void
    {
        $this->actingAs(User::factory()->create());
        $page = $this->createPage(['is_published' => 0]);
        foreach (['custom-information', 'about', 'contact', 'admin', 'insights', 'case-studies', 'privacy-policy', 'up', 'assets', 'uploads', 'login', 'join-us', 'additional-pages', 'robots.txt', 'Bad-Slug', 'two/levels', 'page.html', '-page', 'page--name'] as $slug) {
            $this->post('/admin/additional-pages', $this->fields(['slug' => $slug]))->assertSessionHasErrors('slug');
        }
        Route::get('/future-reserved', fn () => 'Existing route');
        Route::post('/only-post', fn () => 'Existing POST route');
        Route::get('/download-{number}', fn () => 'Download');
        foreach (['future-reserved', 'only-post', 'download-123'] as $slug) {
            $this->assertTrue(AdditionalPageSlug::isReserved($slug), $slug);
            $this->post('/admin/additional-pages', $this->fields(['slug' => $slug]))->assertSessionHasErrors('slug');
        }
        $page->update(['slug' => 'future-reserved']);
        $this->patchJson('/admin/additional-pages/'.$page->id.'/toggle')->assertUnprocessable();
        $this->assertFalse($page->fresh()->is_published);
        $this->get('/custom-information')->assertNotFound();
    }

    public function test_footer_order_enable_disable_delete_and_existing_legal_content(): void
    {
        $this->seed([PrivacyPolicySeeder::class, \Database\Seeders\TermsAndConditionsSeeder::class, \Database\Seeders\AccessibilitySeeder::class]);
        $original = LegalPage::firstOrFail()->getAttributes();
        $originalSeo = PageSeo::where('page_key', 'privacy-policy')->firstOrFail()->getAttributes();
        $this->actingAs(User::factory()->create());
        $first = $this->createPage(['name' => 'First custom page']);
        $second = $this->createPage(['name' => 'Second custom page', 'slug' => 'second-page', 'display_order' => 2]);
        $this->get('/privacy-policy')->assertSeeInOrder(['>Privacy Policy</a>', '>Terms &amp; Conditions</a>', '>Accessibility</a>', '>First custom page</a>', '>Second custom page</a>'], false);
        $this->putJson('/admin/additional-pages/reorder', ['order' => [$second->id, $first->id]])->assertOk();
        $this->get('/privacy-policy')->assertSeeInOrder(['>Second custom page</a>', '>First custom page</a>'], false);
        $this->patchJson('/admin/additional-pages/'.$first->id.'/toggle')->assertOk()->assertJsonPath('is_enabled', false);
        $this->get('/custom-information')->assertNotFound();
        $this->get('/privacy-policy')->assertDontSee('>First custom page</a>', false)->assertSee('>Second custom page</a>', false);
        $this->patchJson('/admin/additional-pages/'.$first->id.'/toggle')->assertOk()->assertJsonPath('is_enabled', true);
        $this->get('/custom-information')->assertOk();
        $this->deleteJson('/admin/additional-pages/'.$first->id)->assertOk();
        $this->get('/custom-information')->assertNotFound();
        $this->assertDatabaseMissing('page_seos', ['page_key' => $first->page_key]);
        $this->assertSame(1, $second->fresh()->display_order);
        $this->assertSame($original, LegalPage::firstOrFail()->getAttributes());
        $this->assertSame($originalSeo, PageSeo::where('page_key', 'privacy-policy')->firstOrFail()->getAttributes());
    }

    public function test_datatables_search_escape_and_numeric_form_ordering(): void
    {
        $this->actingAs(User::factory()->create());
        $first = $this->createPage(['name' => '<script>alert(1)</script>']);
        $second = $this->createPage(['name' => 'Second', 'slug' => 'second-page', 'display_order' => 2]);
        $this->put('/admin/additional-pages/'.$second->id, $this->fields(['slug' => 'second-page', 'display_order' => 1]))->assertSessionHasNoErrors();
        $this->assertSame(2, $first->fresh()->display_order);
        $this->assertSame(1, $second->fresh()->display_order);
        $this->getJson('/admin/additional-pages?draw=1&start=0&length=10', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertJsonPath('recordsTotal', 2)->assertSee('&lt;script&gt;', false);
        $this->get('/custom-information')->assertOk()->assertDontSee('<script>alert(1)</script>', false);
        $this->putJson('/admin/additional-pages/reorder', ['order' => [$first->id]])->assertUnprocessable();
        $this->putJson('/admin/additional-pages/reorder', ['order' => [$first->id, $first->id]])->assertUnprocessable();
    }

    public function test_content_and_url_validation_and_html_sanitisation(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/admin/additional-pages', [])->assertSessionHasErrors(['name', 'slug', 'body', 'display_order', 'hero_title', 'cta_heading', 'robots']);
        foreach (['<p><br></p>', '<p>&nbsp;</p>', '<script>alert(1)</script>'] as $body) {
            $this->post('/admin/additional-pages', $this->fields(['body' => $body]))->assertSessionHasErrors('body');
        }
        foreach (['javascript:alert(1)', '//example.test', 'contact.index'] as $url) {
            $this->post('/admin/additional-pages', $this->fields(['cta_button_url' => $url, 'canonical_url' => $url]))->assertSessionHasErrors(['cta_button_url', 'canonical_url']);
        }
        $page = $this->createPage(['body' => '<h2>Heading</h2><p onclick="alert(1)">Text<script>alert(1)</script></p><ul><li>Item</li></ul><table><tr><td>Cell</td></tr></table><p><a href="javascript:alert(1)">Bad</a><a href="https://example.test" target="_blank">Good</a></p>']);
        $this->assertStringNotContainsString('<script', $page->body);
        $this->assertStringNotContainsString('onclick', $page->body);
        $this->assertStringNotContainsString('javascript:', $page->body);
        $this->assertStringContainsString('table-responsive', $page->body);
        $this->assertStringContainsString('noopener noreferrer', $page->body);
        $this->assertStringContainsString('<ul><li>Item</li></ul>', $page->body);
    }

    public function test_upload_validation_replacement_deletion_and_default_asset_safety(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/admin/additional-pages', $this->fields([
            'hero_image' => UploadedFile::fake()->image('hero.jpg', 100, 100),
            'og_image' => UploadedFile::fake()->image('og.jpg', 1200, 630)->size(201),
        ]))->assertSessionHasErrors(['hero_image', 'og_image']);
        $page = $this->createPage([
            'hero_image' => UploadedFile::fake()->image('hero.jpg', 1920, 480)->size(150),
            'og_image' => UploadedFile::fake()->image('og.png', 1200, 630)->size(150),
        ]);
        $this->paths[] = $hero = $page->hero_image_path;
        $this->paths[] = $og = $page->seo->og_image_path;
        $this->assertStringStartsWith('uploads/additional-pages/', $hero);
        $this->assertFileExists(public_path($hero));
        $this->put('/admin/additional-pages/'.$page->id, $this->fields([
            'hero_image' => UploadedFile::fake()->image('new.jpg', 1920, 480)->size(150),
            'remove_og_image' => 1,
        ]))->assertSessionHasNoErrors();
        $this->paths[] = $newHero = $page->fresh()->hero_image_path;
        $this->assertFileDoesNotExist(public_path($hero));
        $this->assertFileDoesNotExist(public_path($og));
        $this->assertNull($page->fresh()->seo->og_image_path);
        $this->deleteJson('/admin/additional-pages/'.$page->id)->assertOk();
        $this->assertFileDoesNotExist(public_path($newHero));
        $this->assertFileExists(public_path('assets/img/hero-offer.jpg'));
    }

    public function test_failed_transaction_cleans_new_uploads_and_creates_no_records(): void
    {
        $this->actingAs(User::factory()->create());
        $directory = public_path('uploads/additional-pages');
        $before = glob($directory.'/*') ?: [];
        Event::listen('eloquent.saving: '.PageSeo::class, function () {
            throw new \RuntimeException('Simulated database failure');
        });
        try {
            $this->post('/admin/additional-pages', $this->fields([
                'hero_image' => UploadedFile::fake()->image('hero.jpg', 1920, 480)->size(150),
            ]))->assertServerError();
        } finally {
            Event::forget('eloquent.saving: '.PageSeo::class);
        }
        $this->assertDatabaseCount('additional_pages', 0);
        $this->assertDatabaseCount('page_seos', 0);
        $this->assertSame($before, glob($directory.'/*') ?: []);
    }
}
