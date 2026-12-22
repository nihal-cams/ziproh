<?php

namespace Tests\Feature;

use App\Models\ContactEnquiry;
use App\Rules\RecruitmentDocument;
use App\Support\SubmissionContentReceipt;
use App\Support\SubmissionNotificationMonitor;
use App\Support\SubmissionUploadCleanup;
use Database\Seeders\ContactSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Tests\Support\SubmissionImage;
use Tests\TestCase;

class SubmissionSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function data(): array
    {
        $this->withSession(['_token' => 'security-test-session']);
        $page = $this->get('/contact')->assertOk();

        return ['submission_key' => $page->viewData('submissionKey'), 'submission_signature' => $page->viewData('submissionSignature'),
            'name' => 'Test visitor', 'email' => 'visitor@example.test', 'phone' => '02012345678', 'organisation' => 'Test organisation',
            'role' => 'Manager', 'org_type' => 'Care', 'help_with' => 'Something else', 'message' => "First line\nSecond line", 'contact_method' => 'Email', 'consent' => 'on'];
    }

    public function test_content_duplicates_expire_during_requests_and_preserve_original_status(): void
    {
        $this->seed(ContactSeeder::class);
        config(['mail.mailers.smtp.username' => 'test', 'mail.mailers.smtp.password' => 'test', 'mail.mailers.smtp.require_tls' => true]);
        $transport = new ArrayTransport;
        Mail::mailer('smtp')->setSymfonyTransport($transport);
        $original = $this->data();
        $first = $this->postJson('/contact', $original)->assertOk()->json('reference');
        $duplicate = $this->data();
        $duplicate['email'] = 'VISITOR@example.test';
        $duplicate['message'] = "First line\r\nSecond line";
        $this->postJson('/contact', $duplicate)->assertOk()->assertJsonPath('reference', $first);
        $this->assertDatabaseCount('contact_enquiries', 1);
        $this->assertCount(1, $transport->messages());
        ContactEnquiry::first()->update(['notification_status' => 'failed']);
        $this->postJson('/contact', $this->data())->assertOk()->assertJsonPath('notification_status', 'failed');
        $this->assertCount(1, $transport->messages());
        $this->travel(11)->minutes();
        $this->postJson('/contact', $this->data())->assertOk();
        $this->assertDatabaseCount('contact_enquiries', 2);
        $this->assertDatabaseCount('submission_content_receipts', 1);
        $this->assertCount(2, $transport->messages());
        // Old receipt tokens remain idempotent beyond the content window.
        $this->postJson('/contact', $original)->assertOk()->assertJsonPath('reference', $first);
        DB::table('submission_content_receipts')->insert(['fingerprint' => str_repeat('a', 64), 'form_key' => 'contact', 'expires_at' => now()->subMinute()]);
        $different = $this->data();
        $different['message'] = 'A different legitimate enquiry';
        $this->postJson('/contact', $different)->assertOk();
        $this->assertDatabaseMissing('submission_content_receipts', ['fingerprint' => str_repeat('a', 64)]);
        $this->assertDatabaseCount('contact_enquiries', 3);
    }

    public function test_fingerprint_scope_attachment_order_and_content_changes(): void
    {
        $helper = new SubmissionContentReceipt;
        $fields = ['email' => 'TEST@example.test', 'message' => " hello\r\nworld "];
        $cv = UploadedFile::fake()->createWithContent('cv.pdf', '%PDF-CV');
        $a = UploadedFile::fake()->createWithContent('a.pdf', '%PDF-A');
        $b = UploadedFile::fake()->createWithContent('b.pdf', '%PDF-B');
        $fingerprint = $helper->fingerprint('career-application', $fields, [$cv, $a, $b]);
        $this->assertSame($fingerprint, $helper->fingerprint('career-application', ['message' => "hello\nworld", 'email' => 'test@example.test'], [$cv, $b, $a]));
        $this->assertNotSame($fingerprint, $helper->fingerprint('become-associate', $fields, [$cv, $a, $b]));
        $this->assertNotSame($fingerprint, $helper->fingerprint('career-application', $fields, [$cv, $a]));
        $this->assertNotSame($fingerprint, $helper->fingerprint('career-application', $fields + ['extra' => 'change'], [$cv, $a, $b]));
    }

    public function test_hourly_and_daily_limits_have_separate_counters_and_normalise_email(): void
    {
        foreach (['contact', 'join-community', 'partner-with-ziproh', 'career-application', 'become-associate'] as $form) {
            foreach (['ip' => 'hour', 'email' => 'hour', 'ip-day' => 'day', 'email-day' => 'day'] as $case => $period) {
                Cache::flush();
                foreach (['ip', 'email'] as $who) {
                    foreach (['minute', 'hour', 'day'] as $window) {
                        config(['public_submissions.'.$who.'.'.$window => 100]);
                    }
                }
                $who = str_starts_with($case, 'email') ? 'email' : 'ip';
                config(['public_submissions.'.$who.'.'.$period => 2]);
                for ($i = 0; $i < 3; $i++) {
                    $response = $this->withServerVariables(['REMOTE_ADDR' => $who === 'email' ? '192.0.2.'.($i + 1) : '192.0.2.1'])
                        ->postJson('/'.$form, ['email' => $who === 'ip' ? 'visitor'.$i.'@example.test' : ($i === 1 ? 'TEST@example.test' : 'test@example.test')]);
                    if ($i < 2) {
                        $response->assertUnprocessable();
                    } else {
                        $response->assertTooManyRequests()->assertHeader('Retry-After');
                    }
                }
            }
        }
    }

    public function test_cleanup_failures_are_reported_without_paths_or_applicant_data_and_continue(): void
    {
        Log::spy();
        $cleanup = new class extends SubmissionUploadCleanup
        {
            public int $attempts = 0;

            protected function isUpload(string $path): bool
            {
                return true;
            }

            protected function remove(string $path): bool
            {
                $this->attempts++;

                return false;
            }
        };
        $cleanup->clean([UploadedFile::fake()->create('private-name.pdf'), UploadedFile::fake()->create('second.pdf')], 'career-application', 'reference');
        $this->assertSame(2, $cleanup->attempts);
        Log::shouldHaveReceived('warning')->twice()->with('Submission temporary upload cleanup failed.', \Mockery::on(
            fn ($context) => array_keys($context) === ['page', 'reference', 'attachment_position']
        ));
    }

    public function test_monitor_is_deduplicated_and_does_not_mutate_or_resend(): void
    {
        $this->seed(ContactSeeder::class);
        config(['mail.mailers.smtp.password' => null]);
        $this->postJson('/contact', $this->data())->assertOk();
        ContactEnquiry::first()->update(['notification_status' => 'processing', 'notification_attempted_at' => now('UTC')->subMinutes(6)]);
        $before = ContactEnquiry::first()->getAttributes();
        Log::spy();
        Mail::fake();
        $monitor = new SubmissionNotificationMonitor;
        $this->assertSame(1, $monitor->check('contact'));
        $this->assertSame(0, $monitor->check('contact'));
        $this->artisan('submissions:check-notifications')->assertSuccessful();
        Log::shouldHaveReceived('warning')->once()->with('Submission notification attempt incomplete.', \Mockery::on(fn ($context) => array_keys($context) === ['page', 'reference', 'age_minutes']));
        $this->assertSame($before, ContactEnquiry::first()->getAttributes());
        Mail::assertNothingSent();
    }

    public function test_bounded_images_and_docx_xml_are_validated(): void
    {
        $image = SubmissionImage::upload('bounds.png');
        $this->assertTrue(Validator::make(['file' => $image], ['file' => [new RecruitmentDocument(true)]])->passes());
        config(['public_submissions.images.max_dimension' => 19]);
        $this->assertTrue(Validator::make(['file' => $image], ['file' => [new RecruitmentDocument(true)]])->fails());
        config(['public_submissions.images.max_dimension' => 20, 'public_submissions.images.max_pixels' => 399]);
        $this->assertTrue(Validator::make(['file' => $image], ['file' => [new RecruitmentDocument(true)]])->fails());
        config(['public_submissions.images.max_pixels' => 400]);
        $this->assertTrue(Validator::make(['file' => $image], ['file' => [new RecruitmentDocument(true)]])->passes());
        $this->assertTrue(Validator::make(['file' => UploadedFile::fake()->createWithContent('empty.pdf', '')], ['file' => [new RecruitmentDocument(true)]])->fails());
        $path = tempnam(sys_get_temp_dir(), 'ziproh-security-');
        try {
            $zip = new \ZipArchive;
            $zip->open($path, \ZipArchive::OVERWRITE);
            $zip->addFromString('[Content_Types].xml', '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
            $zip->addFromString('word/document.xml', '<invalid');
            $zip->close();
            $this->assertTrue(Validator::make(['file' => UploadedFile::fake()->createWithContent('cv.docx', file_get_contents($path))], ['file' => [new RecruitmentDocument]])->fails());
            $zip->open($path);
            $zip->addFromString('word/document.xml', '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body/></w:document>');
            $zip->close();
            $file = UploadedFile::fake()->createWithContent('cv.docx', file_get_contents($path));
            $this->assertTrue(Validator::make(['file' => $file], ['file' => [new RecruitmentDocument]])->passes());
            config(['public_submissions.docx.max_entries' => 1]);
            $this->assertTrue(Validator::make(['file' => $file], ['file' => [new RecruitmentDocument]])->fails());
        } finally {
            unlink($path);
        }
    }
}
