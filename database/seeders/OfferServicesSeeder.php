<?php

namespace Database\Seeders;

use App\Models\OfferPage;
use App\Models\PageSeo;
use App\Models\ServicePage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OfferServicesSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([OfferSeeder::class, QualityComplianceSeeder::class, AcademySeeder::class,
            ComplianceCentreSeeder::class, DigitalTransformationSeeder::class]);
    }

    protected function seedPage(string $key): void
    {
        $content = json_decode(file_get_contents(database_path('seeders/data/offer-services.json')), true, 512, JSON_THROW_ON_ERROR)[$key];
        DB::transaction(function () use ($key, $content) {
            $model = $key === 'the-ziproh-offer' ? OfferPage::class : ServicePage::class;
            $page = $model::firstOrCreate(['page_key' => $key], $content['page']);
            // Apply the service enquiry defaults without resetting any other CMS content.
            if ($page instanceof ServicePage) {
                $page->enquiry_button_url = $content['page']['enquiry_button_url'];
                if ($page->isDirty('enquiry_button_url')) {
                    $page->save();
                }
            }
            if ($page->wasRecentlyCreated) {
                foreach ($content['cards'] ?? [] as $card) {
                    $page->cards()->create($card);
                }
                foreach ($content['sections'] ?? [] as $sectionData) {
                    $items = $sectionData['items'];
                    unset($sectionData['items']);
                    $section = $page->sections()->create($sectionData);
                    foreach ($items as $position => $text) {
                        $section->items()->create(['text' => $text, 'display_order' => $position + 1, 'is_enabled' => true]);
                    }
                }
                foreach ($content['courses'] ?? [] as $course) {
                    $page->courses()->create($course);
                }
            }
            PageSeo::firstOrCreate(['page_key' => $key], [
                'meta_title' => $page->hero_title.' | ZIPROH', 'meta_description' => $content['meta_description'],
                'canonical_url' => '/'.$key, 'robots' => 'index,follow',
            ]);
        });
    }
}
