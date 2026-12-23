<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_submission_statistics(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
    }

    public function test_dashboard_counts_each_submission_type_and_links_to_its_listing(): void
    {
        $this->actingAs(User::factory()->create());
        $empty = $this->get('/admin')->assertOk()->assertDontSee('Total leads');
        $this->assertSame([0, 0, 0, 0, 0], collect($empty->viewData('submissionGroups'))->pluck('cards')->flatten(1)->pluck('count')->all());

        foreach (ContactCareerCmsTest::forms() as $index => [$key, $fields]) {
            unset($fields['cv'], $fields['supporting_documents']);
            $fields['consent'] = true;
            if ($key !== 'join-community') {
                $fields['phone'] = '02012345678';
            }
            if (isset($fields['conflict'])) {
                $fields['conflict'] = true;
            }
            for ($i = 0; $i <= $index; $i++) {
                DB::table(config('contact_careers.'.$key.'.table'))->insert($fields + [
                    'email' => 'dashboard@example.test',
                    'reference' => (string) Str::uuid(), 'submission_key' => (string) Str::uuid(),
                    'consent_wording' => 'Test consent',
                    'notification_status' => ['sent', 'failed', 'processing'][$i % 3],
                ]);
            }
        }

        $response = $this->get('/admin')->assertOk();
        $cards = collect($response->viewData('submissionGroups'))->pluck('cards')->flatten(1);
        $this->assertSame([1, 2, 3, 4, 5], $cards->pluck('count')->all());
        foreach ($cards as $card) {
            $response->assertSee($card['heading'])->assertSee(route('admin.submissions.index', $card['type']), false);
            $this->assertSame(DB::table(config('contact_careers.'.$card['type'].'.table'))->count(), $card['count']);
        }

        DB::enableQueryLog();
        app(DashboardController::class)->index();
        $queries = DB::getQueryLog();
        DB::disableQueryLog();
        $this->assertCount(5, $queries);
        foreach ($queries as $query) {
            $this->assertStringContainsString('count(*)', strtolower($query['query']));
        }

        DB::table('associate_applications')->where('id', DB::table('associate_applications')->value('id'))->delete();
        $updated = $this->get('/admin')->assertOk();
        $this->assertSame(4, $updated->viewData('submissionGroups')[1]['cards'][1]['count']);
    }
}
