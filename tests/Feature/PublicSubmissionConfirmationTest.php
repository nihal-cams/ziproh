<?php

namespace Tests\Feature;

use Database\Seeders\AssociateSeeder;
use Database\Seeders\CareerApplicationSeeder;
use Database\Seeders\CareersSeeder;
use Database\Seeders\CommunitySeeder;
use Database\Seeders\ContactSeeder;
use Database\Seeders\PartnershipSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicSubmissionConfirmationTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_forms_expose_confirmation_dialog_and_explicit_delivery_status(): void
    {
        $this->seed([ContactSeeder::class, CommunitySeeder::class, PartnershipSeeder::class, CareersSeeder::class, CareerApplicationSeeder::class, AssociateSeeder::class]);
        config(['mail.mailers.smtp.username' => 'test', 'mail.mailers.smtp.password' => 'test', 'mail.mailers.smtp.require_tls' => true]);
        Mail::mailer('smtp')->setSymfonyTransport(new ArrayTransport);
        foreach (ContactCareerCmsTest::forms() as [$key, $fields]) {
            $this->withSession(['_token' => 'confirmation-test']);
            $page = $this->get('/'.$key)->assertOk()->assertSee('id="submissionSuccessModal"', false)
                ->assertSee('aria-describedby="submissionSuccessMessage"', false)->assertSee('data-success-close', false);
            $this->assertSame(1, substr_count($page->getContent(), 'id="submissionSuccessModal"'));
            $data = $fields + ['submission_key' => $page->viewData('submissionKey'), 'submission_signature' => $page->viewData('submissionSignature'),
                'email' => $key.'@example.test', 'phone' => '02012345678', 'consent' => 'on'];
            if (in_array($key, ['career-application', 'become-associate'], true)) {
                $data['cv'] = UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.7\n%%EOF");
            }
            $this->postJson('/'.$key, $data)->assertOk()->assertJsonPath('notification_status', 'sent');
            // A separately accepted receipt with failed email must retain the warning response.
            $page = $this->get('/'.$key)->assertOk();
            $data['submission_key'] = $page->viewData('submissionKey');
            $data['submission_signature'] = $page->viewData('submissionSignature');
            $data['email'] = $key.'-failure@example.test';
            config(['mail.mailers.smtp.password' => null]);
            $this->postJson('/'.$key, $data)->assertOk()->assertJsonPath('notification_status', 'failed');
            config(['mail.mailers.smtp.password' => 'test']);
        }
    }

    public function test_confirmed_redirect_receipts_include_the_notification_status(): void
    {
        $this->seed([ContactSeeder::class, CommunitySeeder::class, PartnershipSeeder::class, CareersSeeder::class, CareerApplicationSeeder::class, AssociateSeeder::class]);
        foreach (ContactCareerCmsTest::forms() as [$key]) {
            $response = $this->withSession(['submission_receipt' => 'Thank you. Your '.($key === 'career-application' || $key === 'become-associate' ? 'application' : 'request').' has been received. We will be in touch shortly.', 'submission_notification_status' => 'sent'])
                ->get('/'.$key)->assertOk()->assertSee('data-notification-status="sent"', false);

        }
    }
}
