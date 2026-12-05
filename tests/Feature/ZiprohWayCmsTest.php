<?php

namespace Tests\Feature;

use App\Models\PageSeo;
use App\Models\User;
use App\Models\ZiprohWayFeelCard;
use App\Models\ZiprohWayJourneyStep;
use App\Models\ZiprohWayPage;
use Database\Seeders\ZiprohWaySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ZiprohWayCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ZiprohWaySeeder::class);
    }

    public function test_public_page_renders_seeded_content_and_existing_contact_link(): void
    {
        $response = $this->get(route('way.index'));

        $response->assertOk()
            ->assertSee('From clarity to confidence and lasting capability.')
            ->assertSee('Understand your needs')
            ->assertSee('Grow responsibly')
            ->assertSee('Talk to ZIPROH about your organisation')
            ->assertSee(route('contact.index'), false)
            ->assertSee('aria-label="The ZIPROH Way background image"', false)
            ->assertSee('name="description"', false);
        $this->assertSame(7, ZiprohWayJourneyStep::count());
        $this->assertSame(7, ZiprohWayFeelCard::count());
    }

    public function test_admin_editor_requires_authentication(): void
    {
        $this->get(route('admin.ziproh-way.edit'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('for="name"', false)
            ->assertSee('required-indicator', false);
    }

    public function test_authenticated_admin_can_open_page_and_repeatable_content_screens(): void
    {
        $this->actingAs(User::factory()->create());

        $pageForm = $this->get(route('admin.ziproh-way.edit'));
        $pageForm
            ->assertOk()
            ->assertSee('hero_accessible_label')
            ->assertSee('Search and social metadata')
            ->assertSee('cta_button_url')
            ->assertSee('1920 × 480 px')
            ->assertSee('1200 × 630 px')
            ->assertSee('value="index,follow" selected', false)
            ->assertSee('for="hero_title">Heading <span class="required-indicator"', false)
            ->assertDontSee('for="hero_accessible_label">Background image accessible label <span class="required-indicator"', false)
            ->assertDontSee('name="hero_accessible_label" required', false)
            ->assertSee('local path beginning with / or a valid HTTP/HTTPS URL')
            ->assertDontSee('hero_image_alt')
            ->assertDontSee('contact.index')
            ->assertDontSee('>Default</option>', false);
        preg_match_all('/\sdata-image-preview-input(?=[\s>])/', $pageForm->getContent(), $previewInputs);
        $this->assertCount(2, $previewInputs[0]);
        $this->assertStringContainsString('URL.createObjectURL(file)', $pageForm->getContent());
        $this->get(route('admin.ziproh-way.steps.index'))->assertOk()->assertSee('journeyStepsTable');
        $this->get(route('admin.ziproh-way.cards.index'))->assertOk()->assertSee('feelCardsTable');
        $cardCreate = $this->get(route('admin.ziproh-way.cards.create'));
        $cardCreate->assertOk()
            ->assertSee('data-image-preview-input', false)
            ->assertSee('for="description">Card text <span class="required-indicator"', false)
            ->assertSee('for="image">Icon image <span class="required-indicator"', false)
            ->assertSee('for="display_order">Display order <span class="required-indicator"', false);

        $card = ZiprohWayFeelCard::firstOrFail();
        $this->get(route('admin.ziproh-way.cards.edit', $card))
            ->assertOk()
            ->assertDontSee('for="image">Icon image <span class="required-indicator"', false);

        $this->get(route('admin.ziproh-way.steps.create'))
            ->assertOk()
            ->assertSee('for="phase_label">Phase label <span class="required-indicator"', false)
            ->assertSee('for="title">Step title <span class="required-indicator"', false)
            ->assertSee('for="display_order">Display order <span class="required-indicator"', false);

        $steps = $this->get(route('admin.ziproh-way.steps.index').'?draw=1&start=0&length=10', [
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => 'application/json',
        ]);
        $steps->assertOk()->assertJsonPath('recordsTotal', 7)->assertJsonPath('data.0.title', 'Understand your needs');
        $this->assertStringContainsString('Edit', $steps->json('data.0.actions'));
        $this->assertStringContainsString('data-record-status', $steps->json('data.0.status'));

        $cards = $this->get(route('admin.ziproh-way.cards.index').'?draw=1&start=0&length=10', [
            'X-Requested-With' => 'XMLHttpRequest',
            'Accept' => 'application/json',
        ]);
        $cards->assertOk()->assertJsonPath('recordsTotal', 7)->assertJsonPath('data.0.description', 'You are listened to before conclusions are drawn.');
        $this->assertStringContainsString('<img src=', $cards->json('data.0.image_path'));
        $this->assertStringContainsString('data-record-status', $cards->json('data.0.status'));
    }

    public function test_admin_can_update_page_copy_and_seo(): void
    {
        $this->actingAs(User::factory()->create());

        $this->put(route('admin.ziproh-way.update'), [
            'hero_title' => 'The ZIPROH Way',
            'hero_accessible_label' => 'A calm landscape representing the ZIPROH Way',
            'intro_heading' => 'Updated introduction heading',
            'intro_paragraph_1' => 'First paragraph.',
            'intro_paragraph_2' => 'Second paragraph.',
            'journey_heading' => 'The client journey',
            'journey_description' => 'Journey intro.',
            'feel_heading' => 'What it feels like',
            'cta_heading' => 'Talk with ZIPROH',
            'cta_description' => 'CTA description.',
            'cta_button_text' => 'Contact ZIPROH',
            'cta_button_url' => 'https://example.test/contact',
            'is_published' => '1',
            'meta_title' => 'Way page metadata',
            'meta_description' => 'A custom description.',
            'canonical_url' => '/the-ziproh-way',
            'robots' => 'index,follow',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertDatabaseHas('ziproh_way_pages', ['page_key' => 'the-ziproh-way', 'intro_heading' => 'Updated introduction heading']);
        $this->assertDatabaseHas('ziproh_way_pages', ['page_key' => 'the-ziproh-way', 'hero_accessible_label' => 'A calm landscape representing the ZIPROH Way']);
        $this->assertDatabaseHas('page_seos', ['page_key' => 'the-ziproh-way', 'meta_title' => 'Way page metadata']);
        $this->assertDatabaseHas('page_seos', ['page_key' => 'the-ziproh-way', 'canonical_url' => '/the-ziproh-way']);
        $this->assertDatabaseHas('ziproh_way_pages', ['page_key' => 'the-ziproh-way', 'cta_button_url' => 'https://example.test/contact']);
        $this->get(route('way.index'))
            ->assertSee('href="https://example.test/contact"', false)
            ->assertSee('aria-label="A calm landscape representing the ZIPROH Way"', false)
            ->assertSee('<link rel="canonical" href="'.url('the-ziproh-way').'">', false);
    }

    public function test_hero_accessible_label_can_be_omitted_or_cleared(): void
    {
        $this->actingAs(User::factory()->create());

        $payload = [
            'hero_title' => 'The ZIPROH Way',
            'intro_heading' => 'Heading',
            'intro_paragraph_1' => 'First paragraph.',
            'intro_paragraph_2' => 'Second paragraph.',
            'journey_heading' => 'Journey',
            'journey_description' => 'Journey introduction.',
            'feel_heading' => 'Feel cards',
            'cta_heading' => 'CTA',
            'cta_description' => 'CTA description.',
            'cta_button_text' => 'Contact ZIPROH',
            'cta_button_url' => '/contact',
            'is_published' => '1',
            'robots' => 'index,follow',
        ];

        $this->put(route('admin.ziproh-way.update'), $payload)
            ->assertSessionHasNoErrors();

        $this->put(route('admin.ziproh-way.update'), $payload + ['hero_accessible_label' => null])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('ziproh_way_pages', [
            'page_key' => 'the-ziproh-way',
            'hero_accessible_label' => null,
        ]);

        $this->get(route('way.index'))
            ->assertOk()
            ->assertSee('aria-label="The ZIPROH Way"', false);
    }

    public function test_admin_can_create_and_disable_journey_steps(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('admin.ziproh-way.steps.store'), [
            'phase_label' => 'Phase 08', 'title' => 'New step', 'description' => 'A new journey step.',
            'display_order' => 8, 'is_enabled' => 1,
        ])->assertSessionHasNoErrors();

        $step = ZiprohWayJourneyStep::where('title', 'New step')->firstOrFail();
        $this->patch(route('admin.ziproh-way.steps.toggle', $step))->assertSessionHasNoErrors();
        $this->assertFalse($step->fresh()->is_enabled);
    }

    public function test_listing_enable_actions_toggle_records_with_json_responses(): void
    {
        $this->actingAs(User::factory()->create());

        $step = ZiprohWayJourneyStep::firstOrFail();
        $this->patchJson(route('admin.ziproh-way.steps.toggle', $step))
            ->assertOk()
            ->assertJsonPath('is_enabled', false)
            ->assertJsonPath('message', 'Journey step disabled.');
        $this->assertFalse($step->fresh()->is_enabled);

        $card = ZiprohWayFeelCard::firstOrFail();
        $this->patchJson(route('admin.ziproh-way.cards.toggle', $card))
            ->assertOk()
            ->assertJsonPath('is_enabled', false)
            ->assertJsonPath('message', 'Feel card disabled.');
        $this->assertFalse($card->fresh()->is_enabled);
    }

    public function test_listing_delete_actions_return_json_and_remove_records(): void
    {
        $this->actingAs(User::factory()->create());

        $step = ZiprohWayJourneyStep::firstOrFail();
        $this->deleteJson(route('admin.ziproh-way.steps.destroy', $step))
            ->assertOk()
            ->assertJsonPath('message', 'Journey step deleted.');
        $this->assertDatabaseMissing('ziproh_way_journey_steps', ['id' => $step->id]);

        $card = ZiprohWayFeelCard::firstOrFail();
        $this->deleteJson(route('admin.ziproh-way.cards.destroy', $card))
            ->assertOk()
            ->assertJsonPath('message', 'Feel card deleted.');
        $this->assertDatabaseMissing('ziproh_way_feel_cards', ['id' => $card->id]);
    }

    public function test_uploaded_card_image_is_stored_and_invalid_metadata_is_rejected(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('admin.ziproh-way.cards.store'), [
            'description' => 'New card description.', 'display_order' => 8, 'is_enabled' => 1,
            'image' => $this->pngUpload('icon.png', 400, 400, 80),
        ])->assertSessionHasNoErrors();

        $card = ZiprohWayFeelCard::where('description', 'New card description.')->firstOrFail();
        $this->assertStringStartsWith('uploads/ziproh-way/', $card->image_path);
        $this->assertFileExists(public_path($card->image_path));
        unlink(public_path($card->image_path));

        $this->from(route('admin.ziproh-way.edit'))->put(route('admin.ziproh-way.update'), [
            'hero_title' => 'The ZIPROH Way', 'hero_accessible_label' => 'The ZIPROH Way background image', 'intro_heading' => 'Heading', 'intro_paragraph_1' => 'A',
            'intro_paragraph_2' => 'B', 'journey_heading' => 'Journey', 'journey_description' => 'Intro',
            'feel_heading' => 'Feel', 'cta_heading' => 'CTA', 'cta_description' => 'Details',
            'cta_button_text' => 'Contact', 'meta_title' => str_repeat('x', 71),
            'cta_button_url' => '/contact', 'robots' => 'index,follow',
        ])->assertSessionHasErrors('meta_title');
    }

    public function test_named_routes_are_rejected_for_cta_and_canonical_urls(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('admin.ziproh-way.edit'))->put(route('admin.ziproh-way.update'), [
            'hero_title' => 'The ZIPROH Way', 'hero_accessible_label' => 'The ZIPROH Way background image', 'intro_heading' => 'Heading', 'intro_paragraph_1' => 'A',
            'intro_paragraph_2' => 'B', 'journey_heading' => 'Journey', 'journey_description' => 'Intro',
            'feel_heading' => 'Feel', 'cta_heading' => 'CTA', 'cta_description' => 'Details',
            'cta_button_text' => 'Contact', 'cta_button_url' => 'contact.index',
            'canonical_url' => 'way.index', 'robots' => 'index,follow',
        ])->assertSessionHasErrors(['cta_button_url', 'canonical_url']);
    }

    public function test_image_uploads_require_exact_dimensions_and_size_limits(): void
    {
        $this->actingAs(User::factory()->create());

        $validPage = [
            'hero_title' => 'The ZIPROH Way', 'hero_accessible_label' => 'The ZIPROH Way background image', 'intro_heading' => 'Heading', 'intro_paragraph_1' => 'A',
            'intro_paragraph_2' => 'B', 'journey_heading' => 'Journey', 'journey_description' => 'Intro',
            'feel_heading' => 'Feel', 'cta_heading' => 'CTA', 'cta_description' => 'Details',
            'cta_button_text' => 'Contact', 'cta_button_url' => 'contact.index', 'robots' => 'index,follow',
        ];

        $this->from(route('admin.ziproh-way.edit'))->put(route('admin.ziproh-way.update'), $validPage + [
            'hero_image' => $this->pngUpload('hero.png', 1919, 480, 100),
        ])->assertSessionHasErrors('hero_image');

        $this->from(route('admin.ziproh-way.edit'))->put(route('admin.ziproh-way.update'), $validPage + [
            'og_image' => $this->pngUpload('social.png', 1200, 630, 201),
        ])->assertSessionHasErrors('og_image');

        $this->from(route('admin.ziproh-way.edit'))->put(route('admin.ziproh-way.update'), $validPage + [
            'hero_image' => $this->pngUpload('hero-large.png', 1920, 480, 201),
        ])->assertSessionHasErrors('hero_image');

        $this->post(route('admin.ziproh-way.cards.store'), [
            'description' => 'Wrong-size card.', 'display_order' => 8, 'is_enabled' => 1,
            'image' => $this->pngUpload('wrong.png', 400, 399, 80),
        ])->assertSessionHasErrors('image');

        $this->post(route('admin.ziproh-way.cards.store'), [
            'description' => 'Oversized card.', 'display_order' => 8, 'is_enabled' => 1,
            'image' => $this->pngUpload('large.png', 400, 400, 101),
        ])->assertSessionHasErrors('image');
    }

    private function pngUpload(string $name, int $width, int $height, int $sizeKilobytes): UploadedFile
    {
        $row = "\0".str_repeat("\0\0\0", $width);
        $imageData = str_repeat($row, $height);
        $png = "\x89PNG\r\n\x1a\n";
        $png .= $this->pngChunk('IHDR', pack('NNC5', $width, $height, 8, 2, 0, 0, 0));
        $png .= $this->pngChunk('IDAT', gzcompress($imageData));
        $png .= $this->pngChunk('IEND', '');

        $minimumLength = $sizeKilobytes * 1024;
        if (strlen($png) < $minimumLength) {
            $png .= str_repeat("\0", $minimumLength - strlen($png));
        }

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    private function pngChunk(string $type, string $data): string
    {
        return pack('N', strlen($data)).$type.$data.pack('N', crc32($type.$data));
    }
}
