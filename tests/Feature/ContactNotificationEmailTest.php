<?php

namespace Tests\Feature;

use App\Mail\PublicSubmissionMail;
use Database\Seeders\ContactSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactNotificationEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_layout_escapes_content_and_preserves_multiline_values(): void
    {
        $mail = new PublicSubmissionMail('Contact Us', 'test-reference', [
            'email' => 'visitor@example.test', 'name' => '<script>alert(1)</script>',
            'message' => "First line\nSecond line", 'org_type' => 'Care home', 'consent' => true,
        ], [], 'contact');
        $html = $mail->render();
        $this->assertStringContainsString('New Contact Us enquiry', $html);
        $this->assertStringContainsString('ZIPROH Limited', $html);
        $this->assertStringContainsString('bgcolor="#2e6fff"', $html);
        $this->assertStringContainsString('<!--[if mso]>', $html);
        $this->assertStringContainsString('Organisation type', $html);
        $this->assertStringContainsString('Consent to be contacted', $html);
        $this->assertStringContainsString('Yes</p>', $html);
        $this->assertStringContainsString('First line<br', $html);
        $this->assertStringContainsString('Second line', $html);
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringContainsString('&lt;script&gt;alert(1)&lt;/script&gt;', $html);
        $this->assertSame('emails.submissions.plain', $mail->content()->text);
    }

    public function test_all_other_notifications_use_the_shared_branded_layout(): void
    {
        $titles = [
            'join-community' => 'New community membership submission',
            'partner-with-ziproh' => 'New partnership enquiry',
            'career-application' => 'New career application',
            'become-associate' => 'New associate application',
        ];
        foreach ([null, 'join-community', 'partner-with-ziproh', 'career-application', 'become-associate'] as $type) {
            $mail = new PublicSubmissionMail('Existing heading', 'reference', ['email' => 'visitor@example.test'], [], $type);
            $this->assertSame('emails.submissions.notification', $mail->content()->view);
            $html = $mail->render();
            $this->assertStringNotContainsString('New Contact Us enquiry', $html);
            $this->assertStringContainsString('bgcolor="#2e6fff"', $html);
            $this->assertStringContainsString('ZIPROH Limited', $html);
            $this->assertStringContainsString('<!--[if mso]>', $html);
            $this->assertStringContainsString('visitor@example.test', $html);
            $this->assertStringContainsString($titles[$type] ?? 'Existing heading', $html);
            $this->assertSame('emails.submissions.plain', $mail->content()->text);
        }
    }

    public function test_contact_submission_sends_new_template_and_preserves_delivery_and_database_behaviour(): void
    {
        $this->seed(ContactSeeder::class);
        config(['mail.mailers.smtp.username' => 'test', 'mail.mailers.smtp.password' => 'test', 'mail.mailers.smtp.require_tls' => true]);
        $transport = new ArrayTransport;
        Mail::mailer('smtp')->setSymfonyTransport($transport);
        $recipient = config('contact_careers.contact.recipient');
        $this->withSession(['_token' => 'contact-email-ui-test']);
        $page = $this->get('/contact')->assertOk();
        $data = [
            'submission_key' => $page->viewData('submissionKey'),
            'submission_signature' => $page->viewData('submissionSignature'),
            'name' => 'Test visitor', 'email' => 'visitor@example.test', 'phone' => '02012345678',
            'organisation' => 'Test organisation', 'role' => 'Manager', 'org_type' => 'Care home',
            'help_with' => 'Something else', 'message' => "Test enquiry\nSecond line", 'contact_method' => 'Email', 'consent' => 'on',
        ];
        $response = $this->postJson('/contact', $data)->assertOk();
        $this->postJson('/contact', $data)->assertOk()->assertJsonPath('reference', $response->json('reference'));
        $this->assertCount(1, $transport->messages());
        $mail = $transport->messages()->first()->getOriginalMessage();
        $this->assertSame($recipient, $mail->getTo()[0]->getAddress());
        $this->assertSame('visitor@example.test', $mail->getReplyTo()[0]->getAddress());
        $this->assertStringContainsString('ZIPROH – Contact Us – ', $mail->getSubject());
        $this->assertStringContainsString('New Contact Us enquiry', $mail->getHtmlBody());
        $this->assertStringContainsString('Test organisation', $mail->getHtmlBody());
        $this->assertStringContainsString('Test enquiry', $mail->getTextBody());
        $this->assertCount(0, $mail->getAttachments());
        $this->assertDatabaseCount('contact_enquiries', 1);
        $this->assertDatabaseHas('contact_enquiries', ['email' => 'visitor@example.test', 'notification_status' => 'sent', 'message' => "Test enquiry\nSecond line"]);
    }
}
