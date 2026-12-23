<?php

namespace Tests\Feature;

use App\Models\ContactCareerPage;
use App\Models\GeneralSetting;
use App\Models\LegalPage;
use App\Models\User;
use App\Support\OfferServiceUpload;
use App\Support\WebsiteSettings;
use Database\Seeders\ContactSeeder;
use Database\Seeders\CommunitySeeder;
use Database\Seeders\GeneralSettingsSeeder;
use Database\Seeders\PrivacyPolicySeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class GeneralSettingsCmsTest extends TestCase
{
    use DatabaseMigrations;

    private array $paths = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ContactSeeder::class, CommunitySeeder::class, GeneralSettingsSeeder::class, PrivacyPolicySeeder::class]);
    }

    protected function tearDown(): void
    {
        foreach ($this->paths as $path) {
            OfferServiceUpload::delete($path, 'general-settings');
        }
        parent::tearDown();
    }

    private function fields(array $overrides = []): array
    {
        return array_replace(GeneralSetting::findOrFail(1)->only([
            'brand_name', 'company_name', 'company_registration_number', 'registration_jurisdiction',
            'header_logo_alt', 'footer_logo_alt', 'staff_login_text', 'staff_login_url',
            'client_login_text', 'client_login_url', 'community_button_text', 'community_button_url',
            'footer_description', 'footer_links_heading', 'footer_contact_heading', 'copyright_text',
            'facebook_url', 'instagram_url', 'linkedin_url', 'default_meta_description',
        ]), $overrides);
    }

    public function test_authentication_editor_and_no_duplicate_contact_inputs(): void
    {
        $this->get('/admin/general-settings')->assertRedirect('/admin/login');
        $this->put('/admin/general-settings', [])->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->create());
        $this->get('/admin/general-settings')->assertOk()->assertSee('Company identity')->assertSee('Branding')
            ->assertSee('Header actions')->assertSee('Footer content')->assertSee('Social media')
            ->assertSee('Website defaults')->assertSee('Edit Contact details')
            ->assertDontSee('name="address"', false)->assertDontSee('name="email"', false)
            ->assertDontSee('name="phone"', false)->assertDontSee('name="vat_number"', false)
            ->assertSee('image-field-preview--icon')->assertSee('data-image-preview-input', false);
    }

    public function test_defaults_preserve_shared_content_and_seeder_preserves_edits(): void
    {
        $this->get('/privacy-policy')->assertOk()->assertSee('ZIPROH Limited')->assertSee('Staff Login')
            ->assertSee('Client Login')->assertSee('Join the ZIPROH Community')->assertSee('Quick Links')
            ->assertSee('&copy; '.date('Y').' ZIPROH Limited | All Rights Reserved.', false)
            ->assertSee('assets/img/logo.png')->assertSee('assets/img/logo-white.png');
        GeneralSetting::findOrFail(1)->update(['company_name' => 'Edited company', 'staff_login_url' => 'https://example.test/staff']);
        $original = GeneralSetting::findOrFail(1)->getAttributes();
        $this->seed(GeneralSettingsSeeder::class);
        $this->assertSame($original, GeneralSetting::findOrFail(1)->getAttributes());
        $this->assertDatabaseCount('general_settings', 1);
        $this->get('/privacy-policy')->assertSee('Edited company')->assertSee('https://example.test/staff');
    }

    public function test_update_invalidates_cache_and_updates_shared_views_without_affecting_page_seo(): void
    {
        $this->get('/privacy-policy')->assertOk();
        $this->assertTrue(Cache::has(WebsiteSettings::CACHE_KEY));
        $page = LegalPage::firstOrFail();
        $originalSeo = $page->seo->getAttributes();
        $this->actingAs(User::factory()->create());
        $this->put('/admin/general-settings', $this->fields([
            'brand_name' => 'New brand', 'company_name' => 'New company', 'footer_description' => 'Updated footer description',
            'staff_login_url' => '/staff-portal', 'client_login_url' => 'https://example.test/client',
            'community_button_text' => 'Join our community', 'community_button_url' => '/join-community',
            'footer_links_heading' => 'Explore', 'footer_contact_heading' => 'Get in touch',
        ]))->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertFalse(Cache::has(WebsiteSettings::CACHE_KEY));
        $this->get('/privacy-policy')->assertOk()->assertSee('Updated footer description')->assertSee('New company')
            ->assertSee('Join our community')->assertSee('Explore')->assertSee('Get in touch')
            ->assertSee('href="'.url('/staff-portal').'"', false)->assertSee('https://example.test/client')
            ->assertSee('<title>Privacy Notice | ZIPROH</title>', false);
        $this->assertSame($originalSeo, $page->fresh()->seo->getAttributes());
        Route::get('/settings-test/defaults', fn () => view('front.404'));
        $this->get('/settings-test/defaults')->assertOk()->assertSee('<title>Page not found | New brand</title>', false);
    }

    public function test_validation_rejects_unsafe_urls_and_unknown_fields_cannot_change_contact_or_credentials(): void
    {
        $this->actingAs(User::factory()->create());
        $this->put('/admin/general-settings', [])->assertSessionHasErrors(['company_name', 'brand_name', 'header_logo_alt', 'footer_description', 'community_button_url', 'default_meta_description']);
        foreach (['javascript:alert(1)', '//example.test', 'contact.index'] as $url) {
            $this->put('/admin/general-settings', $this->fields(['staff_login_url' => $url, 'community_button_url' => $url, 'facebook_url' => $url]))
                ->assertSessionHasErrors(['staff_login_url', 'community_button_url', 'facebook_url']);
        }
        $details = ContactCareerPage::where('page_key', 'contact')->firstOrFail()->details;
        $this->put('/admin/general-settings', $this->fields(['company_name' => '<script>alert(1)</script>', 'id' => 7, 'email' => 'other@example.test', 'mail_password' => 'ignored']))->assertSessionHasNoErrors();
        $this->assertSame($details->email, $details->fresh()->email);
        $this->assertDatabaseCount('general_settings', 1);
        $this->assertSame(1, GeneralSetting::firstOrFail()->id);
        $this->get('/privacy-policy')->assertDontSee('<script>alert(1)</script>', false)->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_contact_editor_updates_the_single_source_and_invalidates_shared_cache(): void
    {
        $this->get('/privacy-policy')->assertOk()->assertSee('admin@ziproh.com');
        $page = ContactCareerPage::where('page_key', 'contact')->firstOrFail();
        $this->actingAs(User::factory()->create());
        $this->put('/admin/contact', [
            'hero_title' => $page->hero_title, 'hero_accessible_label' => $page->hero_accessible_label,
            'is_published' => 0, 'copy' => $page->copy, 'address' => "New address\nLondon", 'phone' => '+44 (0)20 1234 5678',
            'email' => 'public@example.test', 'vat_number' => '00012345', 'robots' => 'index,follow',
        ])->assertSessionHasNoErrors();
        $this->assertFalse(Cache::has(WebsiteSettings::CACHE_KEY));
        $this->get('/privacy-policy')->assertOk()->assertSee('New address')->assertSee('public@example.test')
            ->assertSee('tel:+4402012345678', false)->assertSee('00012345');
        $this->get('/contact')->assertNotFound();
        $this->assertArrayNotHasKey('email', GeneralSetting::findOrFail(1)->getAttributes());
    }

    public function test_request_memoization_and_warm_cache_avoid_repeated_settings_queries(): void
    {
        $reader = app(WebsiteSettings::class);
        $reader->forget();
        DB::enableQueryLog();
        $reader->all();
        $queries = DB::getQueryLog();
        $this->assertCount(2, $queries);
        $reader->all();
        $this->assertCount(2, DB::getQueryLog());
        request()->attributes->remove(WebsiteSettings::CACHE_KEY);
        (new WebsiteSettings)->all();
        $this->assertCount(2, DB::getQueryLog());
        DB::disableQueryLog();
    }

    public function test_optional_social_icons_and_missing_record_fallback(): void
    {
        $this->actingAs(User::factory()->create());
        $this->put('/admin/general-settings', $this->fields(['facebook_url' => null, 'instagram_url' => null]))->assertSessionHasNoErrors();
        $this->get('/privacy-policy')->assertDontSee('ZIPROH on Facebook')->assertDontSee('ZIPROH on Instagram')
            ->assertSee('ZIPROH on LinkedIn')->assertSee('target="_blank" rel="noopener noreferrer"', false);
        GeneralSetting::whereKey(1)->delete();
        app(WebsiteSettings::class)->forget();
        $this->get('/privacy-policy')->assertOk()->assertSee('ZIPROH Limited')->assertSee('ZIPROH on Instagram');
    }

    public function test_global_metadata_fallback_is_escaped_and_page_descriptions_take_priority(): void
    {
        $this->actingAs(User::factory()->create());
        $this->put('/admin/general-settings', $this->fields([
            'brand_name' => '<script>alert(1)</script>',
            'default_meta_description' => '"><script>alert(2)</script>',
        ]))->assertSessionHasNoErrors();
        Route::get('/settings-test/layout-fallback', fn () => \Illuminate\Support\Facades\Blade::render(
            "@extends('layouts.front') @section('content')<p>Example</p>@endsection"
        ));
        $this->get('/settings-test/layout-fallback')->assertOk()->assertDontSee('<script>alert(', false)
            ->assertSee('content="&quot;&gt;&lt;script&gt;alert(2)&lt;/script&gt;"', false);
        $this->get('/privacy-policy')->assertOk()->assertSee('How ZIPROH collects, uses and protects your personal information.')
            ->assertDontSee('<script>alert(', false);
    }

    public function test_logo_favicon_validation_replacement_and_original_assets_are_preserved(): void
    {
        $this->actingAs(User::factory()->create());
        $this->put('/admin/general-settings', $this->fields([
            'header_logo' => UploadedFile::fake()->image('wrong.png', 100, 100),
            'footer_logo' => UploadedFile::fake()->image('large.png', 440, 148)->size(201),
            'favicon' => UploadedFile::fake()->image('wrong.png', 32, 32),
        ]))->assertSessionHasErrors(['header_logo', 'footer_logo', 'favicon']);
        $this->put('/admin/general-settings', $this->fields([
            'header_logo' => UploadedFile::fake()->image('logo.jpg', 435, 140),
            'favicon' => UploadedFile::fake()->image('favicon.png', 128, 128)->size(101),
        ]))->assertSessionHasErrors(['header_logo', 'favicon']);
        $this->put('/admin/general-settings', $this->fields([
            'header_logo' => UploadedFile::fake()->image('header.png', 870, 280),
            'footer_logo' => UploadedFile::fake()->image('footer.png', 880, 296),
            'favicon' => UploadedFile::fake()->image('favicon.png', 128, 128),
        ]))->assertSessionHasNoErrors();
        $settings = GeneralSetting::findOrFail(1);
        foreach (['header_logo_path', 'footer_logo_path', 'favicon_path'] as $field) {
            $this->paths[] = $settings->$field;
            $this->assertStringStartsWith('uploads/general-settings/', $settings->$field);
            $this->assertFileExists(public_path($settings->$field));
        }
        $icon = $settings->favicon_path;
        $this->get('/privacy-policy')->assertSee($icon);
        $this->get('/admin/general-settings')->assertSee($icon);
        $this->post('/admin/logout');
        $this->get('/admin/login')->assertOk()->assertSee($icon);
        $this->actingAs(User::factory()->create());
        $this->put('/admin/general-settings', $this->fields(['favicon' => UploadedFile::fake()->image('new.png', 128, 128)]))->assertSessionHasNoErrors();
        $this->paths[] = GeneralSetting::findOrFail(1)->favicon_path;
        $this->assertFileDoesNotExist(public_path($icon));
        foreach (['logo.png', 'logo-white.png', 'favicon.png'] as $asset) {
            $this->assertFileExists(public_path('assets/img/'.$asset));
        }
    }

    public function test_failed_save_preserves_settings_cache_and_removes_new_files(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/privacy-policy');
        $before = GeneralSetting::findOrFail(1)->getAttributes();
        $files = glob(public_path('uploads/general-settings/*')) ?: [];
        Event::listen('eloquent.saving: '.GeneralSetting::class, function () {
            throw new \RuntimeException('Simulated database failure');
        });
        try {
            $this->put('/admin/general-settings', $this->fields(['company_name' => 'Changed', 'favicon' => UploadedFile::fake()->image('icon.png', 128, 128)]))->assertServerError();
        } finally {
            Event::forget('eloquent.saving: '.GeneralSetting::class);
        }
        $this->assertSame($before, GeneralSetting::findOrFail(1)->getAttributes());
        $this->assertSame($files, glob(public_path('uploads/general-settings/*')) ?: []);
        $this->assertSame('ZIPROH Limited', Cache::get(WebsiteSettings::CACHE_KEY)['company_name']);
    }
}
