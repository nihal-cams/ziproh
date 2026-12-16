<?php

namespace Tests\Feature;

use App\Models\CaseStudy;
use App\Models\CaseStudyPage;
use App\Models\HomeCaseStudy;
use App\Models\HomePage;
use App\Models\User;
use Database\Seeders\CaseStudySeeder;
use Database\Seeders\HomeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CaseStudiesCmsTest extends TestCase
{
    use RefreshDatabase;

    private const ADMIN = '/admin/case-studies/studies';

    public function test_existing_placements_are_linked_in_place_and_reseeding_preserves_edits_and_deletions(): void
    {
        $this->seed(HomeSeeder::class);
        $placement = [
            'home_page_id' => HomePage::firstOrFail()->id, 'button_url' => '/case-studies#case-2',
            'number_label' => '04', 'title' => 'Archived title', 'button_text' => 'Explore',
            'style_variant' => 'blue', 'display_order' => 4, 'is_enabled' => false,
        ];
        $id = DB::table('home_case_studies')->insertGetId($placement);
        $this->seed(CaseStudySeeder::class);
        $study = CaseStudy::where('listing_anchor', 'case-2')->firstOrFail();
        $this->assertDatabaseHas('home_case_studies', $placement + ['id' => $id, 'case_study_id' => $study->id]);
        $study->update(['title' => 'Edited title', 'is_enabled' => false]);
        $study->seo->update(['meta_title' => 'Custom SEO']);
        HomeCaseStudy::findOrFail($id)->delete();
        CaseStudy::where('listing_anchor', 'case-1')->delete();
        $this->seed([CaseStudySeeder::class, HomeSeeder::class]);
        $this->assertDatabaseCount('home_case_studies', 0);
        $this->assertDatabaseCount('case_studies', 4);
        $this->assertSame('Edited title', $study->fresh()->title);
        $this->assertFalse($study->fresh()->is_enabled);
        $this->assertSame('Custom SEO', $study->fresh()->seo->meta_title);
    }

    public function test_seeded_urls_anchors_detail_content_and_admin_forms(): void
    {
        $this->seed([CaseStudySeeder::class, HomeSeeder::class]);
        $this->get(self::ADMIN)->assertRedirect(route('admin.login'));
        $this->deleteJson(self::ADMIN.'/1')->assertUnauthorized();
        $this->actingAs(User::factory()->create());
        $this->get('/admin/case-studies')->assertOk()->assertSee('Shared hero')->assertSee('Social preview image');
        $this->get(self::ADMIN)->assertOk()->assertSee('contentRecordDeleteModal');
        $this->get(self::ADMIN.'/create')->assertOk()->assertSee('Highlight 3 icon')->assertSee('682 × 362');
        $this->getJson(self::ADMIN.'?draw=1&length=10', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertJsonPath('recordsTotal', 5)->assertJsonStructure(['data' => [['actions', 'image_path', 'status', 'category_label']]]);
        $this->get('/case-studies.html')->assertRedirect('/case-studies');
        $listing = $this->get('/case-studies')->assertOk();
        foreach (CaseStudy::orderBy('display_order')->get() as $study) {
            $url = '/case-studies/'.$study->slug;
            $this->get(self::ADMIN.'/'.$study->id.'/edit')->assertOk()->assertSee($study->title);
            $listing->assertSee($study->title)->assertSee('id="'.$study->listing_anchor.'"', false)->assertSee($study->summary);
            $detail = $this->get($url)->assertOk()->assertSee($study->position_description)
                ->assertSee($study->action_description)->assertSee($study->outcome_description)->assertSee(asset($study->image_path));
            foreach ($study->highlights as $highlight) {
                $detail->assertSee($highlight['text']);
                $listing->assertSee($highlight['text']);
            }
            $this->get('/case-study-'.$study->slug.'.html')->assertStatus(301)->assertRedirect($url);
        }
    }

    public function test_slug_history_seo_home_content_and_visibility_follow_the_same_record(): void
    {
        $this->seed([CaseStudySeeder::class, HomeSeeder::class]);
        $this->actingAs(User::factory()->create());
        $study = CaseStudy::where('listing_anchor', 'case-1')->firstOrFail();
        $other = CaseStudy::where('listing_anchor', 'case-2')->firstOrFail();
        $payload = array_replace($study->toArray(), ['title' => 'Updated evidence', 'slug' => 'updated-evidence',
            'summary' => 'Revised preview summary', 'meta_title' => 'Study SEO', 'robots' => 'index,follow']);
        $this->put(self::ADMIN.'/'.$study->id, $payload)->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Updated evidence')->assertSee('Revised preview summary')->assertSee('/case-studies#case-1');
        $this->get('/case-studies')->assertSee('Updated evidence')->assertSee('Revised preview summary');
        $this->get('/case-studies/updated-evidence')->assertOk()->assertSee('<title>Study SEO</title>', false)
            ->assertSee('rel="canonical" href="'.url('/case-studies/updated-evidence').'"', false);
        foreach (['/case-studies/service-turnaround', '/case-study-service-turnaround.html'] as $alias) {
            $this->get($alias)->assertStatus(301)->assertRedirect('/case-studies/updated-evidence');
        }
        $this->put(self::ADMIN.'/'.$other->id, array_replace($payload, ['slug' => 'service-turnaround']))->assertSessionHasErrors('slug');
        $this->patchJson(self::ADMIN.'/'.$study->id.'/toggle')->assertJsonPath('is_enabled', false);
        $this->get('/')->assertDontSee('Updated evidence');
        $this->get('/case-studies')->assertDontSee('Updated evidence');
        foreach (['/case-studies/updated-evidence', '/case-studies/service-turnaround', '/case-study-service-turnaround.html'] as $url) {
            $this->get($url)->assertNotFound();
        }
        $this->patchJson(self::ADMIN.'/'.$study->id.'/toggle')->assertJsonPath('is_enabled', true);
        $this->get('/')->assertSee('Updated evidence');
        $page = CaseStudyPage::firstOrFail();
        $this->put('/admin/case-studies', $page->toArray() + ['robots' => 'invalid'])->assertSessionHasErrors('robots');
        $this->put('/admin/case-studies', array_replace($page->toArray(), ['robots' => 'index,follow',
            'is_published' => false, 'expand_summary_label' => 'Show results']))->assertSessionHasNoErrors();
        $this->get('/case-studies')->assertNotFound();
        $this->get('/case-studies/updated-evidence')->assertNotFound();
        $this->get('/')->assertOk()->assertDontSee('Updated evidence')->assertDontSee('case-studies#case-1');
    }

    public function test_hero_and_social_upload_rules_removal_and_transaction_rollback(): void
    {
        $this->seed(CaseStudySeeder::class);
        $this->actingAs(User::factory()->create());
        $page = CaseStudyPage::firstOrFail();
        $data = $page->toArray() + ['robots' => 'index,follow'];
        $this->put('/admin/case-studies', $data + [
            'hero_image' => UploadedFile::fake()->image('banner.jpg', 1920, 480)->size(251),
            'og_image' => UploadedFile::fake()->image('social.jpg', 100, 100),
        ])->assertSessionHasErrors(['hero_image', 'og_image']);
        $this->put('/admin/case-studies', $data + [
            'hero_image' => UploadedFile::fake()->image('banner.jpg', 1920, 480),
            'og_image' => UploadedFile::fake()->image('social.jpg', 1200, 630),
        ])->assertSessionHasNoErrors();
        $page->refresh()->load('seo');
        $oldHero = $page->hero_image_path;
        $oldSocial = $page->seo->og_image_path;
        $this->get('/case-studies')->assertSee(asset($oldHero))->assertSee(asset($oldSocial));
        $filesBefore = glob(public_path('uploads/case-studies/*'));
        $failOnce = true;
        \App\Models\PageSeo::saving(function () use (&$failOnce) {
            if ($failOnce) {
                $failOnce = false;
                throw new \RuntimeException('Simulated failure saving social metadata.');
            }
        });
        $this->put('/admin/case-studies', $data + [
            'hero_image' => UploadedFile::fake()->image('replacement.jpg', 1920, 480),
        ])->assertServerError();
        $this->assertSame($oldHero, $page->fresh()->hero_image_path);
        $this->assertSame($filesBefore, glob(public_path('uploads/case-studies/*')));
        $this->put('/admin/case-studies', $data + ['remove_hero_image' => true, 'remove_og_image' => true])->assertSessionHasNoErrors();
        $this->assertFileDoesNotExist(public_path($oldHero));
        $this->assertFileDoesNotExist(public_path($oldSocial));
        $this->get('/case-studies')->assertSee(asset('assets/img/hero-case.jpg'));
    }

    public function test_create_reorder_upload_cleanup_and_home_preview_deletion(): void
    {
        $this->seed([CaseStudySeeder::class, HomeSeeder::class]);
        $this->actingAs(User::factory()->create());
        $original = CaseStudy::firstOrFail();
        $data = array_replace($original->toArray(), ['slug' => 'new-case-study', 'display_order' => 1, 'robots' => 'index,follow']);
        $bad = $data;
        $bad['highlights'][1]['icon_key'] = 'unknown';
        $bad['cta_button_url'] = '//example.test';
        $bad['image'] = UploadedFile::fake()->image('wrong.jpg', 30, 30);
        $this->post(self::ADMIN, $bad)->assertSessionHasErrors(['highlights.1.icon_key', 'image', 'cta_button_url']);
        $this->post(self::ADMIN, $data)->assertSessionHasErrors('image');
        $data['image'] = UploadedFile::fake()->image('study.jpg', 682, 362)->size(201);
        $this->post(self::ADMIN, $data)->assertSessionHasErrors('image');
        $data['image'] = UploadedFile::fake()->image('study.jpg', 682, 362);
        $this->post(self::ADMIN, $data)->assertSessionHasNoErrors();
        $study = CaseStudy::where('slug', 'new-case-study')->firstOrFail();
        $this->assertSame(1, $study->display_order);
        $this->assertStringStartsWith('uploads/case-studies/', $study->image_path);
        $this->assertFileExists(public_path($study->image_path));
        $replacement = array_replace($data, ['image' => UploadedFile::fake()->image('next.jpg', 682, 362)]);
        $this->put(self::ADMIN.'/'.$study->id, $replacement)->assertSessionHasNoErrors();
        $this->assertFileDoesNotExist(public_path($study->image_path));
        $study->refresh();
        $order = CaseStudy::orderByDesc('display_order')->pluck('id')->all();
        $this->putJson(self::ADMIN.'/reorder', ['order' => [$study->id]])->assertUnprocessable();
        $this->putJson(self::ADMIN.'/reorder', ['order' => $order])->assertOk();
        $this->assertSame($order, CaseStudy::orderBy('display_order')->pluck('id')->all());
        $placement = HomeCaseStudy::firstOrFail();
        $this->post('/admin/home/case-studies', $placement->toArray())->assertSessionHasErrors('case_study_id');
        $this->post('/admin/home/case-studies', array_replace($placement->toArray(), ['case_study_id' => $study->id]))->assertSessionHasNoErrors();
        $this->get('/')->assertSee('/case-studies#'.$study->listing_anchor);
        $this->deleteJson(self::ADMIN.'/'.$study->id)->assertOk();
        $this->assertFileDoesNotExist(public_path($study->image_path));
        $this->assertDatabaseMissing('home_case_studies', ['case_study_id' => $study->id]);
        $this->assertDatabaseMissing('page_seos', ['page_key' => $study->page_key]);
        $this->assertSame([1, 2], HomeCaseStudy::orderBy('display_order')->pluck('display_order')->all());
        $this->assertFileExists(public_path($original->image_path));
    }
}
