<?php

namespace Tests\Feature;

use App\Models\LegalPage;
use App\Models\PageSeo;
use App\Models\User;
use App\Support\LegalPageContent;
use App\Support\OfferServiceUpload;
use Database\Seeders\AccessibilitySeeder;
use Database\Seeders\PrivacyPolicySeeder;
use Database\Seeders\TermsAndConditionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class LegalPagesCmsTest extends TestCase
{
    use RefreshDatabase;

    private const SEEDERS = [PrivacyPolicySeeder::class, TermsAndConditionsSeeder::class, AccessibilitySeeder::class];

    private array $uploads = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(self::SEEDERS);
    }

    protected function tearDown(): void
    {
        foreach ($this->uploads as [$path, $directory]) {
            OfferServiceUpload::delete($path, $directory);
        }
        parent::tearDown();
    }

    private function fields(LegalPage $page): array
    {
        return $page->only([
            'hero_title', 'hero_accessible_label', 'body', 'cta_heading', 'cta_description',
            'cta_button_text', 'cta_button_url', 'is_published',
        ]) + ['last_updated_on' => $page->last_updated_on->format('Y-m-d'), 'robots' => 'index,follow'];
    }

    public function test_seeded_content_matches_original_pages_and_routes(): void
    {
        $fixtures = json_decode(file_get_contents(base_path('tests/Fixtures/legal-pages.json')), true);
        $this->assertSame(3, LegalPage::count());
        foreach ($fixtures as $key => $fixture) {
            $page = LegalPage::where('page_key', $key)->firstOrFail();
            $text = html_entity_decode(preg_replace('/<[^>]*>/u', ' ', $page->body), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $text = trim(preg_replace('/\s+/u', ' ', $text));
            $this->assertSame($fixture['body_sha256'], hash('sha256', $text));
            $this->assertSame($fixture['tables'], substr_count($page->body, '<table'));
            foreach ($fixture['headings'] as $heading) {
                $this->assertStringContainsString($heading, $page->body);
            }
            $this->get('/'.$key)->assertOk()->assertSee($fixture['title'])
                ->assertSee('Last updated: 16 November 2026')
                ->assertSee('page-hero page-hero--sm', false)->assertSee('class="legal reveal"', false)
                ->assertSee('mailto:admin@ziproh.com', false)->assertSee('tel:03300434260', false)
                ->assertSee($fixture['description'])->assertSee('Contact ZIPROH')
                ->assertSee('href="'.url('/contact').'"', false);
            $this->get('/'.$key.'.html')->assertStatus(301)->assertRedirect('/'.$key);
            $this->assertSame('/'.$key, $page->seo->canonical_url);
            $this->assertSame('index,follow', $page->seo->robots);
        }
    }

    public function test_admin_access_and_page_key_restrictions(): void
    {
        foreach (LegalPage::all() as $page) {
            $this->get('/admin/'.$page->page_key)->assertRedirect(route('admin.login'));
            $this->put('/admin/'.$page->page_key, $this->fields($page))->assertRedirect(route('admin.login'));
        }
        $this->actingAs(User::factory()->create());
        foreach (array_keys(LegalPage::PAGES) as $key) {
            $this->get('/admin/'.$key)->assertOk()->assertSee('data-legal-editor', false)
                ->assertSee('name="last_updated_on"', false)->assertSee('Search and social metadata')
                ->assertSee('name="is_published"', false)->assertSee('name="_token"', false);
        }
        $this->get('/admin/not-a-legal-page')->assertNotFound();
    }

    public function test_admin_updates_content_cta_seo_and_publication_for_each_page(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (LegalPage::all() as $page) {
            $others = LegalPage::whereKeyNot($page->id)->get()->toArray();
            $data = array_replace($this->fields($page), [
                'hero_title' => 'Edited '.$page->page_key,
                'hero_accessible_label' => null,
                'body' => '<h2>Updated heading</h2><p>Updated policy</p><ul><li>List entry</li></ul>',
                'cta_button_text' => 'Ask ZIPROH', 'cta_button_url' => '/contact?enquiry=legal',
                'meta_title' => 'Updated metadata', 'meta_description' => 'Updated legal description',
                'meta_keywords' => 'ziproh, policies', 'canonical_url' => '/'.$page->page_key,
                'og_title' => 'Updated social title', 'og_description' => 'Updated social description',
                'robots' => 'noindex,follow',
            ]);
            $this->put('/admin/'.$page->page_key, $data)->assertSessionHasNoErrors()->assertSessionHas('success');
            $this->get('/'.$page->page_key)->assertOk()->assertSee('Updated policy')->assertSee('List entry')
                ->assertSee('Updated metadata')->assertSee('Updated legal description')->assertSee('Updated social title')
                ->assertSee('noindex,follow')->assertSee('Ask ZIPROH')->assertSee('/contact?enquiry=legal', false)
                ->assertSee('aria-label="Edited '.$page->page_key.'"', false)->assertSee('Last updated: 16 November 2026');
            $this->assertSame($others, LegalPage::whereKeyNot($page->id)->get()->toArray());
            $data['is_published'] = 0;
            $this->put('/admin/'.$page->page_key, $data)->assertSessionHasNoErrors();
            $this->get('/'.$page->page_key)->assertNotFound();
            $this->get('/admin/'.$page->page_key)->assertOk();
            $data['is_published'] = 1;
            $this->put('/admin/'.$page->page_key, $data)->assertSessionHasNoErrors();
            $this->get('/'.$page->page_key)->assertOk();
        }
    }

    public function test_rich_text_is_sanitised_and_retains_policy_formatting(): void
    {
        $input = '<h2 onclick="alert(1)">Heading</h2><p style="color:red">Paragraph <strong>bold</strong> <em>italic</em></p>'
            .'<ol><li>First</li></ol><a href="mailto:admin@ziproh.com">Email</a><a href="tel:03300434260">Call</a>'
            .'<a href="/contact">Local</a><a href="https://example.test" target="_blank">External</a>'
            .'<table><thead><tr><th scope="col">Purpose</th></tr></thead><tbody><tr><td>Entry</td></tr></tbody></table>'
            .'<script>alert(1)</script><iframe src="https://example.test"></iframe><img src="x" onerror="alert(1)">'
            .'<a href="javascript:alert(1)">Unsafe</a><a href="data:text/html,evil">Data</a>';
        $clean = LegalPageContent::clean($input);
        foreach (['onclick', 'onerror', '<script', '<iframe', '<img', 'javascript:', 'data:text', 'style='] as $unsafe) {
            $this->assertStringNotContainsString($unsafe, $clean);
        }
        foreach (['<h2>Heading</h2>', '<strong>bold</strong>', '<em>italic</em>', '<ol>', 'mailto:admin@ziproh.com',
            'tel:03300434260', 'href="/contact"', 'rel="noopener noreferrer"', 'class="table-responsive"',
            'class="table table-compact table-bordered align-middle"', '<thead>', '<tbody>', 'scope="col"'] as $safe) {
            $this->assertStringContainsString($safe, $clean);
        }
        $this->assertSame($clean, LegalPageContent::clean($clean));
        $this->actingAs(User::factory()->create());
        $page = LegalPage::firstOrFail();
        $this->put('/admin/'.$page->page_key, array_replace($this->fields($page), ['body' => $input]))->assertSessionHasNoErrors();
        $this->assertSame($clean, $page->fresh()->body);
    }

    public function test_required_fields_empty_editor_and_destinations_are_validated(): void
    {
        $this->actingAs(User::factory()->create());
        $page = LegalPage::firstOrFail();
        $url = '/admin/'.$page->page_key;
        $this->put($url, [])->assertSessionHasErrors(['hero_title', 'last_updated_on', 'body', 'cta_heading', 'cta_description', 'cta_button_text', 'cta_button_url', 'robots']);
        foreach (['<p><br></p>', '<p>&nbsp;</p>', '<script>alert(1)</script>'] as $body) {
            $this->put($url, array_replace($this->fields($page), ['body' => $body]))->assertSessionHasErrors('body');
        }
        foreach (['javascript:alert(1)', '//example.test', 'contact.index'] as $invalid) {
            $this->put($url, array_replace($this->fields($page), ['cta_button_url' => $invalid, 'canonical_url' => $invalid]))
                ->assertSessionHasErrors(['cta_button_url', 'canonical_url']);
        }
        $this->put($url, array_replace($this->fields($page), ['cta_button_url' => 'https://example.test/contact']))->assertSessionHasNoErrors();
        $this->assertSame('https://example.test/contact', $page->fresh()->cta_button_url);
    }

    public function test_reseeding_preserves_custom_content_date_seo_and_publishing(): void
    {
        foreach (LegalPage::all() as $page) {
            $page->update(['body' => '<p>Administrator content</p>', 'last_updated_on' => '2026-12-01', 'is_published' => false]);
            $page->seo->update(['meta_title' => 'Administrator title', 'robots' => 'noindex,nofollow']);
        }
        $pages = LegalPage::all()->toArray();
        $seo = PageSeo::orderBy('id')->get()->toArray();
        $this->seed(self::SEEDERS);
        $this->assertSame($pages, LegalPage::all()->toArray());
        $this->assertSame($seo, PageSeo::orderBy('id')->get()->toArray());
    }

    public function test_upload_dimensions_sizes_replacement_and_removal(): void
    {
        $this->actingAs(User::factory()->create());
        $page = LegalPage::firstOrFail();
        $url = '/admin/'.$page->page_key;
        $directory = 'legal/'.$page->page_key;
        $originalHero = public_path($page->hero_image_path);
        $this->put($url, $this->fields($page) + [
            'hero_image' => UploadedFile::fake()->image('hero.jpg', 1920, 480)->size(150),
            'og_image' => UploadedFile::fake()->image('social.png', 1200, 630)->size(150),
        ])->assertSessionHasNoErrors();
        $hero = $page->fresh()->hero_image_path;
        $og = $page->fresh()->seo->og_image_path;
        $this->uploads[] = [$hero, $directory];
        $this->uploads[] = [$og, $directory];
        $this->assertStringStartsWith('uploads/'.$directory.'/', $hero);
        $this->assertFileExists(public_path($hero));
        $this->assertFileExists(public_path($og));
        $this->assertFileExists($originalHero);
        $this->put($url, $this->fields($page) + [
            'hero_image' => UploadedFile::fake()->image('wrong.jpg', 100, 100),
            'og_image' => UploadedFile::fake()->image('large.jpg', 1200, 630)->size(201),
        ])->assertSessionHasErrors(['hero_image', 'og_image']);
        $this->put($url, $this->fields($page) + [
            'hero_image' => UploadedFile::fake()->image('new.jpg', 1920, 480)->size(150), 'remove_og_image' => 1,
        ])->assertSessionHasNoErrors();
        $this->uploads[] = [$page->fresh()->hero_image_path, $directory];
        $this->assertFileDoesNotExist(public_path($hero));
        $this->assertFileDoesNotExist(public_path($og));
        $this->assertNull($page->fresh()->seo->og_image_path);
        $this->assertFileExists($originalHero);
    }

    public function test_failed_database_save_rolls_back_uploaded_images(): void
    {
        $this->actingAs(User::factory()->create());
        $page = LegalPage::firstOrFail();
        $directory = public_path('uploads/legal/'.$page->page_key);
        $before = glob($directory.'/*') ?: [];
        $original = $page->getAttributes();
        Event::listen('eloquent.saving: '.PageSeo::class, function () {
            throw new \RuntimeException('Simulated SEO save failure');
        });
        try {
            $this->put('/admin/'.$page->page_key, $this->fields($page) + [
                'hero_image' => UploadedFile::fake()->image('hero.jpg', 1920, 480)->size(150),
            ])->assertServerError();
        } finally {
            Event::forget('eloquent.saving: '.PageSeo::class);
        }
        $this->assertSame($original, $page->fresh()->getAttributes());
        $this->assertSame($before, glob($directory.'/*') ?: []);
    }
}
