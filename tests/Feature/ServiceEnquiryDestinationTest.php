<?php

namespace Tests\Feature;

use App\Models\OfferPage;
use App\Models\ServicePage;
use App\Models\User;
use Database\Seeders\AcademySeeder;
use Database\Seeders\ComplianceCentreSeeder;
use Database\Seeders\DigitalTransformationSeeder;
use Database\Seeders\OfferServicesSeeder;
use Database\Seeders\QualityComplianceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ServiceEnquiryDestinationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(OfferServicesSeeder::class);
        $this->actingAs(User::factory()->create());
    }

    public function test_image_field_order_in_all_five_editors_and_existing_destinations_are_preserved(): void
    {
        $this->get(route('admin.offer.edit'))->assertOk()->assertSeeInOrder([
            'for="hero_title"', 'for="hero_image"', 'for="hero_accessible_label"',
        ], false);
        foreach (ServicePage::all() as $page) {
            $before = $page->getAttributes();
            $response = $this->get(route('admin.services.edit', $page->page_key))->assertOk()->assertSeeInOrder([
                'for="hero_title"', 'for="hero_image"', 'for="hero_accessible_label"',
            ], false);
            $xpath = $this->xpath($response->getContent());
            $this->assertSame(2, $xpath->query('//select[@name="enquiry_destination"]/option')->length);
            $this->assertSame('/contact?enquiry='.$page->page_key, $xpath->query('//select[@name="enquiry_destination"]/option[@selected]')->item(0)->getAttribute('value'));
            $this->assertSame('', $xpath->query('//input[@name="enquiry_custom_url"]')->item(0)->getAttribute('value'));
            $this->assertSame($before, $page->fresh()->getAttributes());
            // Existing legacy/custom destinations still remain editable as Other.
            $page->update(['enquiry_button_url' => '/contact?enquiry='.rawurlencode($page->hero_title)]);
            $xpath = $this->xpath($this->get(route('admin.services.edit', $page->page_key))->getContent());
            $this->assertSame('other', $xpath->query('//select[@name="enquiry_destination"]/option[@selected]')->item(0)->getAttribute('value'));
            $this->assertSame($page->enquiry_button_url, $xpath->query('//input[@name="enquiry_custom_url"]')->item(0)->getAttribute('value'));
        }
        $this->assertSame(1, OfferPage::count());
    }

    public function test_corresponding_seeders_update_only_the_default_destination_in_existing_records(): void
    {
        $seeders = [
            'quality-compliance' => QualityComplianceSeeder::class,
            'ziproh-academy' => AcademySeeder::class,
            'compliance-centre' => ComplianceCentreSeeder::class,
            'digital-transformation' => DigitalTransformationSeeder::class,
        ];
        foreach (ServicePage::all() as $page) {
            $page->update(['hero_title' => 'Edited '.$page->page_key, 'enquiry_button_url' => '/custom/'.$page->page_key,
                'hero_image_path' => 'assets/img/hero-offer.jpg', 'is_published' => false]);
        }
        $related = [];
        foreach (['offer_pages', 'offer_cards', 'service_sections', 'service_section_items', 'academy_courses', 'page_seos'] as $table) {
            $related[$table] = DB::table($table)->orderBy('id')->get()->toJson();
        }
        foreach ($seeders as $key => $seeder) {
            $before = ServicePage::all()->keyBy('page_key');
            $this->seed($seeder);
            foreach (ServicePage::all() as $page) {
                $expected = $before[$page->page_key]->getAttributes();
                if ($page->page_key === $key) {
                    $expected['enquiry_button_url'] = '/contact?enquiry='.$key;
                }
                unset($expected['updated_at']);
                $this->assertSame($expected, collect($page->getAttributes())->except('updated_at')->all());
            }
            // Re-running the same seeder is idempotent once the default has been applied.
            $beforeRerun = ServicePage::orderBy('id')->get()->toJson();
            $this->seed($seeder);
            $this->assertSame($beforeRerun, ServicePage::orderBy('id')->get()->toJson());
        }
        foreach ($related as $table => $before) {
            $this->assertSame($before, DB::table($table)->orderBy('id')->get()->toJson());
        }
    }

    public function test_predefined_and_custom_choices_save_and_render_correctly_for_all_four_pages(): void
    {
        foreach (ServicePage::all() as $page) {
            $predefined = '/contact?enquiry='.$page->page_key;
            $update = route('admin.services.update', $page->page_key);
            $edit = route('admin.services.edit', $page->page_key);
            $this->put($update, $this->payload($page) + [
                'enquiry_destination' => $predefined,
                'enquiry_custom_url' => 'javascript:ignored-because-not-selected',
                'enquiry_button_url' => 'javascript:ignored-direct-field',
            ])->assertSessionHasNoErrors();
            $this->assertSame($predefined, $page->fresh()->enquiry_button_url);
            $this->get('/'.$page->page_key)->assertOk()->assertSee('href="'.e(url($predefined)).'"', false);
            $xpath = $this->xpath($this->get($edit)->assertOk()->getContent());
            $this->assertSame($predefined, $xpath->query('//select[@name="enquiry_destination"]/option[@selected]')->item(0)->getAttribute('value'));
            $input = $xpath->query('//input[@name="enquiry_custom_url"]')->item(0);
            $this->assertTrue($input->hasAttribute('disabled'));
            $this->assertFalse($input->hasAttribute('required'));

            foreach (['/contact?source=custom', 'https://example.com/enquiry?service='.$page->page_key, 'http://example.com/contact'] as $custom) {
                $this->put($update, $this->payload($page) + ['enquiry_destination' => 'other', 'enquiry_custom_url' => $custom])->assertSessionHasNoErrors();
                $this->assertSame($custom, $page->fresh()->enquiry_button_url);
                $this->get('/'.$page->page_key)->assertSee('href="'.e(str_starts_with($custom, '/') ? url($custom) : $custom).'"', false);
                $xpath = $this->xpath($this->get($edit)->getContent());
                $this->assertSame('other', $xpath->query('//select[@name="enquiry_destination"]/option[@selected]')->item(0)->getAttribute('value'));
                $input = $xpath->query('//input[@name="enquiry_custom_url"]')->item(0);
                $this->assertSame($custom, $input->getAttribute('value'));
                $this->assertTrue($input->hasAttribute('required'));
                $this->assertFalse($input->hasAttribute('disabled'));
            }
        }
    }

    public function test_conditional_validation_rejects_missing_custom_and_invalid_destinations(): void
    {
        foreach (ServicePage::all() as $page) {
            $url = route('admin.services.update', $page->page_key);
            $before = $page->enquiry_button_url;
            $this->put($url, $this->payload($page))->assertSessionHasErrors('enquiry_destination');
            $this->put($url, $this->payload($page) + ['enquiry_destination' => '/contact?enquiry=wrong-page'])->assertSessionHasErrors('enquiry_destination');
            $this->put($url, $this->payload($page) + ['enquiry_destination' => 'other'])->assertSessionHasErrors('enquiry_custom_url');
            foreach (['', 'contact.index', '//example.com', 'javascript:alert(1)', 'ftp://example.com/file', '/bad path', str_repeat('a', 2049)] as $invalid) {
                $this->put($url, $this->payload($page) + ['enquiry_destination' => 'other', 'enquiry_custom_url' => $invalid])->assertSessionHasErrors('enquiry_custom_url');
            }
            $this->assertSame($before, $page->fresh()->enquiry_button_url);
        }
    }

    public function test_failed_form_submission_keeps_choice_and_custom_input(): void
    {
        $page = ServicePage::first();
        $edit = route('admin.services.edit', $page->page_key);
        $this->from($edit)->put(route('admin.services.update', $page->page_key), array_replace($this->payload($page), [
            'hero_title' => '', 'enquiry_destination' => 'other', 'enquiry_custom_url' => '/my-custom-contact',
        ]))->assertRedirect($edit)->assertSessionHasErrors('hero_title');
        $xpath = $this->xpath($this->get($edit)->getContent());
        $this->assertSame('other', $xpath->query('//select[@name="enquiry_destination"]/option[@selected]')->item(0)->getAttribute('value'));
        $this->assertSame('/my-custom-contact', $xpath->query('//input[@name="enquiry_custom_url"]')->item(0)->getAttribute('value'));
    }

    public function test_contact_form_preselects_keys_and_preserves_legacy_query_links_and_option_values(): void
    {
        foreach (config('offer_services') as $key => $definition) {
            foreach ([$key, $definition['title'], strtoupper($key)] as $query) {
                $response = $this->get('/contact?'.http_build_query(['enquiry' => $query]))->assertOk();
                $xpath = $this->xpath($response->getContent());
                $option = $xpath->query('//select[@id="help_with"]/option[@selected]');
                $this->assertSame(1, $option->length);
                $this->assertSame($definition['title'], $option->item(0)->getAttribute('value'));
                $this->assertSame($key, $option->item(0)->getAttribute('data-enquiry-key'));
            }
        }
        foreach (['/contact', '/contact?enquiry=unknown', '/contact?enquiry[]=quality-compliance'] as $url) {
            $xpath = $this->xpath($this->get($url)->assertOk()->getContent());
            $this->assertSame(0, $xpath->query('//select[@id="help_with"]/option[@selected]')->length);
        }
    }

    private function payload(ServicePage $page): array
    {
        return $page->only(array_diff($page->getFillable(), ['page_key', 'hero_image_path', 'enquiry_button_url'])) + ['robots' => 'index,follow'];
    }

    private function xpath(string $html): \DOMXPath
    {
        $document = new \DOMDocument;
        @$document->loadHTML($html);

        return new \DOMXPath($document);
    }
}
