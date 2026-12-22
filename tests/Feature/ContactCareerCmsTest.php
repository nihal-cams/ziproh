<?php

namespace Tests\Feature;

use App\Models\ContactCareerPage;
use App\Models\User;
use Database\Seeders\AssociateSeeder;
use Database\Seeders\CareerApplicationSeeder;
use Database\Seeders\CareersSeeder;
use Database\Seeders\CommunitySeeder;
use Database\Seeders\ContactSeeder;
use Database\Seeders\PartnershipSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ContactCareerCmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([ContactSeeder::class, CommunitySeeder::class, PartnershipSeeder::class,
            CareersSeeder::class, CareerApplicationSeeder::class, AssociateSeeder::class]);
    }

    public static function forms(): array
    {
        $common = ['name' => 'Test applicant', 'organisation' => 'Example', 'role' => 'Manager'];
        $job = ['full_name' => 'Test applicant', 'right_to_work' => 'Yes'];

        return [
            ['contact', $common + ['org_type' => 'Care', 'help_with' => 'Something else', 'message' => 'Test enquiry', 'contact_method' => 'Email']],
            ['join-community', $common + ['org_type' => 'Care home', 'interest' => 'Sector insight']],
            ['partner-with-ziproh', $common + ['partnership_type' => 'Complementary expertise', 'message' => 'Test enquiry']],
            ['career-application', $job + ['town' => 'London', 'area' => 'Registered Manager', 'motivation' => 'Test motivation']],
            ['become-associate', $job + ['coverage' => 'London', 'background' => 'Manager', 'experience' => '2–5 years', 'registration' => 'Professional registration',
                'regulated_experience' => 'Care', 'specialisms' => 'Quality', 'mock_experience' => 'Reviews', 'dbs' => 'No current DBS', 'availability' => 'Weekdays',
                'expertise' => 'Care', 'conflict' => 'on']],
        ];
    }

    private function credentials(string $key): array
    {
        $this->withSession(['_token' => 'session-specific-test-token']);
        $form = $this->get('/'.$key)->assertOk();

        return ['submission_key' => $form->viewData('submissionKey'), 'submission_signature' => $form->viewData('submissionSignature')];
    }

    #[DataProvider('forms')]
    public function test_submission_receipt_email_and_admin_listing(string $key, array $fields): void
    {
        Log::spy();
        config(['mail.mailers.smtp.username' => 'test', 'mail.mailers.smtp.password' => 'test', 'mail.mailers.smtp.require_tls' => true]);
        $transport = new ArrayTransport;
        Mail::mailer('smtp')->setSymfonyTransport($transport);
        $definition = config("contact_careers.$key");
        $fields += $this->credentials($key) + ['email' => 'applicant@example.test', 'phone' => '+44 123456789', 'consent' => 'on'];
        $recruitment = in_array($key, ['career-application', 'become-associate'], true);
        if ($recruitment) {
            $fields['cv'] = UploadedFile::fake()->createWithContent('original.pdf', "%PDF-1.7\nsample\n%%EOF");
            $fields['supporting_documents'] = [UploadedFile::fake()->createWithContent('extra.pdf', "%PDF-1.7\nextra\n%%EOF")];
        }
        $this->get('/'.$key)->assertOk()->assertSee('submission_signature');
        $response = $this->postJson('/'.$key, $fields)->assertOk();
        Log::shouldHaveReceived('info')->once()->with('Submission SMTP result.', \Mockery::on(
            fn (array $context) => $context['reference'] === $response->json('reference')
                && $context['recipient'] === $definition['recipient']
                && $context['status'] === 'sent'
                && is_string($context['message_id'])
                && ! array_intersect(['password', 'username', 'fields', 'message', 'debug', 'exception'], array_keys($context))
        ));
        $this->postJson('/'.$key, $fields)->assertOk()->assertJsonPath('reference', $response->json('reference'));
        // A fresh form token must not bypass the content receipt, including attachment-bearing forms.
        $duplicate = array_replace($fields, $this->credentials($key));
        $this->postJson('/'.$key, $duplicate)->assertOk()->assertJsonPath('reference', $response->json('reference'));
        $this->assertCount(1, $transport->messages());
        $mail = $transport->messages()->first()->getOriginalMessage();
        $this->assertSame($definition['recipient'], $mail->getTo()[0]->getAddress());
        $this->assertSame('applicant@example.test', $mail->getReplyTo()[0]->getAddress());
        $this->assertCount($recruitment ? 2 : 0, $mail->getAttachments());
        $this->assertStringContainsString('applicant@example.test', $mail->getHtmlBody());
        $this->assertStringContainsString('applicant@example.test', $mail->getTextBody());
        $this->assertDatabaseCount($definition['table'], 1);
        $this->assertDatabaseHas($definition['table'], ['notification_status' => 'sent', 'email' => 'applicant@example.test']);
        $model = 'App\\Models\\'.$definition['model'];
        $stored = $model::firstOrFail();
        foreach (['created_at', 'updated_at', 'accepted_at', 'notification_attempted_at', 'notification_sent_at'] as $timestamp) {
            $this->assertInstanceOf(\Carbon\CarbonImmutable::class, $stored->$timestamp);
            $this->assertSame('UTC', $stored->$timestamp->timezoneName);
        }
        $accepted = $stored->accepted_at;
        $stored->update(['notification_status' => 'sent']);
        $this->assertTrue($accepted->equalTo($stored->fresh()->accepted_at));

        $this->get('/admin/submissions/'.$key)->assertRedirect();
        $recordId = DB::table($definition['table'])->value('id');
        $this->deleteJson('/admin/submissions/'.$key.'/'.$recordId)->assertUnauthorized();
        $this->assertDatabaseCount($definition['table'], 1);
        $this->actingAs(User::factory()->create());
        $this->get('/admin/'.$key)->assertOk()->assertSee('Search and social metadata');
        $this->get('/admin/submissions/'.$key)->assertOk();
        $rows = $this->getJson('/admin/submissions/'.$key.'?draw=1&length=10', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertJsonPath('recordsTotal', 1)->json('data');
        $this->assertArrayNotHasKey('submission_key', $rows[0]);
        $this->assertStringContainsString('text-bg-success', $rows[0]['notification_status']);
        $this->assertStringContainsString('Sent</span>', $rows[0]['notification_status']);
        $this->assertStringContainsString('btn btn-sm btn-outline-primary', $rows[0]['actions']);
        $this->getJson('/admin/submissions/'.$key.'?draw=2&length=10&delivery=sent', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertJsonPath('recordsFiltered', 1);
        $this->getJson('/admin/submissions/'.$key.'?draw=3&length=10&delivery=failed', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertJsonPath('recordsFiltered', 0);
        $this->get('/admin/submissions/'.$key.'/'.$rows[0]['id'])->assertOk()->assertSee('applicant@example.test')->assertDontSee('original.pdf');
        foreach ([
            ['2026-07-14 23:30:00', '15 Jul 2026, 12:30 AM', '2026-07-15'],
            ['2026-12-14 23:30:00', '14 Dec 2026, 11:30 PM', '2026-12-14'],
        ] as [$utc, $display, $localDate]) {
            $timestamps = array_fill_keys(['created_at', 'updated_at', 'accepted_at', 'notification_attempted_at', 'notification_sent_at'], $utc);
            DB::table($definition['table'])->where('id', $recordId)->update($timestamps);
            $this->getJson('/admin/submissions/'.$key.'?draw=4&length=10&from='.$localDate.'&to='.$localDate, ['X-Requested-With' => 'XMLHttpRequest'])
                ->assertOk()->assertJsonPath('recordsFiltered', 1)->assertJsonPath('data.0.created_at', $display);
            $detail = $this->get('/admin/submissions/'.$key.'/'.$recordId)->assertOk();
            foreach (array_keys($timestamps) as $field) {
                $this->assertSame($display, $detail->viewData('fields')[$field]);
            }
            $this->assertDatabaseHas($definition['table'], ['id' => $recordId] + $timestamps);
        }
        $this->assertStringContainsString('js-delete-record', $rows[0]['actions']);
        $this->assertStringContainsString(route('admin.submissions.destroy', [$key, $recordId]), $rows[0]['actions']);
        $this->deleteJson('/admin/submissions/not-a-submission-type/'.$recordId)->assertStatus(405);
        $this->assertDatabaseCount($definition['table'], 1);
        $this->deleteJson('/admin/submissions/'.$key.'/'.$recordId)->assertOk()
            ->assertJsonPath('message', 'Submission deleted successfully.');
        $this->assertDatabaseCount($definition['table'], 0);
        $this->deleteJson('/admin/submissions/'.$key.'/'.$recordId)->assertNotFound();
        $this->get('/admin/submissions/'.$key.'/'.$recordId)->assertNotFound();
    }

    #[DataProvider('forms')]
    public function test_honeypot_position_attributes_and_bot_rejection(string $key, array $fields): void
    {
        $credentials = $this->credentials($key);
        $html = $this->get('/'.$key)->assertOk()->getContent();
        $document = new \DOMDocument;
        $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new \DOMXPath($document);
        $inputs = $xpath->query('//form[@data-ziproh-form]//input[not(@type="hidden")]');
        $this->assertSame(in_array($key, ['career-application', 'become-associate'], true) ? 'full_name' : 'name', $inputs->item(0)->getAttribute('name'));
        $this->assertSame('email', $inputs->item(1)->getAttribute('name'));
        $honeypot = $inputs->item(2);
        $this->assertSame('website_check', $honeypot->getAttribute('name'));
        $this->assertCount(1, $xpath->query('//form[@data-ziproh-form]//input[@name="website_check"]'));
        $this->assertSame('-1', $honeypot->getAttribute('tabindex'));
        $this->assertSame('off', $honeypot->getAttribute('autocomplete'));
        $wrapper = $honeypot->parentNode->parentNode;
        $this->assertTrue($wrapper->hasAttribute('hidden'));
        $this->assertSame('true', $wrapper->getAttribute('aria-hidden'));

        Mail::fake();
        $data = $fields + $credentials + [
            'email' => 'honeypot@example.test', 'phone' => '02012345678',
            'consent' => 'on', 'website_check' => 'bot-filled-value',
        ];
        if (in_array($key, ['career-application', 'become-associate'], true)) {
            $data['cv'] = UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.7\n%%EOF");
        }
        $this->postJson('/'.$key, $data)->assertUnprocessable()->assertJsonValidationErrors('website_check');
        $this->assertDatabaseCount(config('contact_careers.'.$key.'.table'), 0);
        $this->assertDatabaseCount('submission_content_receipts', 0);
        Mail::assertNothingSent();
    }

    public function test_failed_mail_keeps_details_and_rejects_spam_forged_tokens_and_invalid_files(): void
    {
        Log::spy();
        config(['mail.mailers.smtp.password' => null]);
        $data = $this->credentials('career-application') + self::forms()[3][1] + ['email' => 'candidate@example.test', 'phone' => '02012345678', 'consent' => 'on'];
        $data['cv'] = UploadedFile::fake()->createWithContent('wrong.pdf', 'Not a PDF');
        $this->postJson('/career-application', $data)->assertUnprocessable()->assertJsonValidationErrors('cv');
        $data['cv'] = UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.5\n%%EOF");
        $this->postJson('/career-application', $data + ['supporting_documents' => array_fill(0, 6, $data['cv'])])
            ->assertUnprocessable()->assertJsonValidationErrors('supporting_documents');
        $this->postJson('/career-application', $data + ['website_check' => 'spam'])->assertUnprocessable();
        $this->postJson('/career-application', array_replace($data, ['submission_signature' => str_repeat('0', 64)]))->assertUnprocessable();
        $this->assertDatabaseCount('career_applications', 0);
        $this->postJson('/career-application', $data)->assertOk()->assertJsonFragment(['message' => 'Your details have been recorded. Reference: '.DB::table('career_applications')->value('reference').'. Document delivery is unconfirmed. Please contact jobs@ziproh.com with your reference.']);
        $this->assertDatabaseHas('career_applications', ['notification_status' => 'failed']);
        Log::shouldHaveReceived('warning')->once()->with('Submission SMTP failed.', \Mockery::on(
            fn (array $context) => $context['page'] === 'career-application'
                && $context['exception_type'] === \RuntimeException::class
                && array_keys($context) === ['reference', 'page', 'recipient', 'exception_type', 'smtp_code']
        ));
        $this->postJson('/career-application', $data)->assertTooManyRequests();
    }

    public function test_word_validation_accepts_docx_and_rejects_renamed_archives_and_oversized_files(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'ziproh-test-');
        try {
            $zip = new \ZipArchive;
            $zip->open($path, \ZipArchive::OVERWRITE);
            $zip->addFromString('word/document.xml', '<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body/></w:document>');
            $zip->addFromString('[Content_Types].xml', '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
            $zip->close();
            $data = $this->credentials('career-application') + self::forms()[3][1] + ['email' => 'candidate@example.test', 'phone' => '02012345678', 'consent' => 'on'];
            $docx = UploadedFile::fake()->createWithContent('cv.docx', file_get_contents($path));
            $data['cv'] = $docx;
            config(['mail.mailers.smtp.password' => null]);
            $this->postJson('/career-application', $data)->assertOk();
            $zip->open($path);
            $zip->deleteName('word/document.xml');
            $zip->close();
            $data['cv'] = UploadedFile::fake()->createWithContent('archive.docx', file_get_contents($path));
            $this->postJson('/career-application', $data)->assertUnprocessable()->assertJsonValidationErrors('cv');
            $data['cv'] = UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.7\n%%EOF")->size(2049);
            $this->postJson('/career-application', $data)->assertUnprocessable()->assertJsonValidationErrors('cv');
        } finally {
            unlink($path);
        }
    }

    public function test_community_editor_uses_page_cta_and_preserves_content_when_reseeded(): void
    {
        $this->actingAs(User::factory()->create());
        $page = ContactCareerPage::where('page_key', 'join-community')->firstOrFail();
        $removed = ['submit_button', 'name_label', 'email_label', 'organisation_label',
            'role_label', 'org_type_label', 'interest_label', 'consent_label'];
        $editor = $this->get('/admin/join-community')->assertOk()
            ->assertSee('fa-list-ul')->assertSee('fa-inbox')
            ->assertSeeInOrder(['>Page CTA</h2>', 'CTA Heading', 'CTA Description', 'CTA URL', 'CTA Button'], false)
            ->assertDontSee('name="sections[', false)->assertSee('name="is_published"', false);
        foreach ($removed as $field) {
            $editor->assertDontSee('name="copy['.$field.']"', false);
        }
        $data = ['hero_title' => $page->hero_title, 'copy' => $page->copy,
            'robots' => 'index,follow', 'is_published' => 1];
        $data['copy']['cta_heading'] = 'Custom community CTA';
        $data['copy']['cta_url'] = '/contact?enquiry=community';
        $this->put('/admin/join-community', $data)->assertSessionHasNoErrors();
        $this->get('/join-community')->assertOk()->assertSee('Custom community CTA')
            ->assertSee('/contact?enquiry=community', false)->assertSee($page->consentWording())
            ->assertSee('Join ZIPROH Community')->assertSee('What are you most interested in?');
        $data['copy']['cta_url'] = 'javascript:alert(1)';
        $this->put('/admin/join-community', $data)->assertSessionHasErrors('copy.cta_url');
        $page->refresh();
        $page->copy = $page->copy + array_fill_keys($removed, 'Obsolete label');
        $page->save();
        $page->sections()->create(['label' => 'Membership and form', 'is_enabled' => false]);
        $page->items()->firstOrFail()->delete();
        $this->seed(CommunitySeeder::class);
        $page->refresh();
        $this->assertSame('Custom community CTA', $page->copy['cta_heading']);
        $this->assertSame('/contact?enquiry=community', $page->copy['cta_url']);
        $this->assertSame(3, $page->items()->count());
        $this->assertSame(0, $page->sections()->count());
        $this->assertSame([], array_intersect($removed, array_keys($page->copy)));
        $data['copy'] = $page->copy;
        $data['is_published'] = 0;
        $this->put('/admin/join-community', $data)->assertSessionHasNoErrors();
        $this->get('/join-community')->assertNotFound();
    }

    public function test_partnership_editor_uses_page_cta_and_preserves_content_when_reseeded(): void
    {
        $this->actingAs(User::factory()->create());
        $page = ContactCareerPage::where('page_key', 'partner-with-ziproh')->firstOrFail();
        $removed = ['submit_button', 'name_label', 'email_label', 'phone_label', 'organisation_label',
            'role_label', 'partnership_type_label', 'message_label', 'consent_label'];
        $editor = $this->get('/admin/partner-with-ziproh')->assertOk()
            ->assertSee('fa-list-ul')->assertSee('fa-inbox')
            ->assertSeeInOrder(['>Page CTA</h2>', 'CTA Heading', 'CTA Description', 'CTA URL', 'CTA Button'], false)
            ->assertDontSee('name="sections[', false)->assertSee('name="is_published"', false);
        foreach ($removed as $field) {
            $editor->assertDontSee('name="copy['.$field.']"', false);
        }
        $data = ['hero_title' => $page->hero_title, 'copy' => $page->copy,
            'robots' => 'index,follow', 'is_published' => 1];
        $data['copy']['cta_heading'] = 'Custom partnership CTA';
        $data['copy']['cta_url'] = '/contact?enquiry=partnership';
        $this->put('/admin/partner-with-ziproh', $data)->assertSessionHasNoErrors();
        $this->get('/partner-with-ziproh')->assertOk()->assertSee('Custom partnership CTA')
            ->assertSee('/contact?enquiry=partnership', false)->assertSee($page->consentWording())
            ->assertSee('Discuss a partnership')->assertSee('Brief description of your proposal');
        $data['copy']['cta_url'] = 'javascript:alert(1)';
        $this->put('/admin/partner-with-ziproh', $data)->assertSessionHasErrors('copy.cta_url');
        $page->refresh();
        $page->copy = $page->copy + array_fill_keys($removed, 'Obsolete label');
        $page->save();
        $page->sections()->create(['label' => 'Partnerships and form', 'is_enabled' => false]);
        $page->items()->firstOrFail()->delete();
        $this->seed(PartnershipSeeder::class);
        $page->refresh();
        $this->assertSame('Custom partnership CTA', $page->copy['cta_heading']);
        $this->assertSame('/contact?enquiry=partnership', $page->copy['cta_url']);
        $this->assertSame(3, $page->items()->count());
        $this->assertSame(0, $page->sections()->count());
        $this->assertSame([], array_intersect($removed, array_keys($page->copy)));
        $data['copy'] = $page->copy;
        $data['is_published'] = 0;
        $this->put('/admin/partner-with-ziproh', $data)->assertSessionHasNoErrors();
        $this->get('/partner-with-ziproh')->assertNotFound();
    }

    public function test_contact_editor_uses_page_publishing_and_fixed_form_labels(): void
    {
        $this->actingAs(User::factory()->create());
        $page = ContactCareerPage::where('page_key', 'contact')->firstOrFail();
        $editor = $this->get('/admin/contact')->assertOk()
            ->assertSeeInOrder(['>Hero</h2>', '>Intro</h2>', 'copy[intro_heading]', 'copy[intro_description]', '>Contact details</h2>'], false)
            ->assertSee('fa-list-ul')->assertSee('fa-inbox')
            ->assertDontSee('name="sections[', false)->assertSee('name="is_published"', false);
        foreach (['submit_button', 'name_label', 'email_label', 'phone_label', 'organisation_label',
            'role_label', 'org_type_label', 'help_with_label', 'message_label', 'consent_label'] as $field) {
            $editor->assertDontSee('name="copy['.$field.']"', false);
        }
        $public = $this->get('/contact')->assertOk()->assertSee($page->consentWording());
        $this->assertNotEmpty($page->consentWording());
        $public->assertSee('Send enquiry')->assertSee('Brief description of your enquiry');
        $data = $page->details->only(['address', 'email', 'phone', 'vat_number']) + [
            'hero_title' => $page->hero_title, 'copy' => $page->copy,
            'robots' => 'index,follow', 'is_published' => 0,
        ];
        $data['copy']['intro_heading'] = 'Updated contact intro';
        $this->put('/admin/contact', $data)->assertSessionHasNoErrors();
        $this->get('/contact')->assertNotFound();
        $data['is_published'] = 1;
        $this->put('/admin/contact', $data)->assertSessionHasNoErrors();
        $this->get('/contact')->assertOk()->assertSee('Updated contact intro');
    }

    public function test_career_editors_and_relocated_vacancy_fields(): void
    {
        $this->actingAs(User::factory()->create());
        foreach (['careers', 'career-application', 'become-associate'] as $key) {
            $editor = $this->get('/admin/'.$key)->assertOk()
                ->assertDontSee('name="sections[', false)->assertSee('name="is_published"', false)
                ->assertSee('fa-inbox');
            $page = ContactCareerPage::where('page_key', $key)->firstOrFail();
            $this->assertSame(0, $page->sections()->count());
            if ($key !== 'careers') {
                foreach (['submit_button', 'consent_label', 'full_name_label', 'cv_label', 'supporting_documents_label', 'conflict_statement', 'conflict_label'] as $removed) {
                    $editor->assertDontSee('name="copy['.$removed.']"', false);
                    $this->assertArrayNotHasKey($removed, $page->copy);
                }
                $public = $this->get('/'.$key)->assertOk()->assertSee('Supporting documents')->assertSee('Submit Application');
                if ($key === 'become-associate') {
                    $public->assertSee('Conflict-of-interest declaration:')
                        ->assertSee('I declare that I have no conflicts of interest that would prevent me from acting impartially as a ZIPROH Associate.');
                    $keys = array_keys($page->copy);
                    $this->assertSame('assurance_note', $keys[array_search('journey_heading', $keys, true) + 1]);
                    $editor->assertSeeInOrder(['Journey Heading', 'Assurance Note', 'Form Heading']);
                }
            }
        }
        $page = ContactCareerPage::where('page_key', 'careers')->firstOrFail();
        $job = $page->vacancies()->firstOrFail();
        $fields = ['description_heading', 'responsibilities_heading', 'qualifications_heading', 'information_heading', 'apply_button'];
        foreach (['/admin/careers/items/create', '/admin/careers/items/'.$job->id.'/edit'] as $url) {
            $form = $this->get($url)->assertOk();
            foreach ($fields as $field) {
                $form->assertSee('name="'.$field.'"', false);
                $this->assertNotEmpty($job->$field);
                $this->assertArrayNotHasKey($field, $page->copy);
            }
        }
        $data = $job->toArray();
        $data['apply_destination'] = $job->apply_button_url;
        $data['description_heading'] = '';
        $this->put('/admin/careers/items/'.$job->id, $data)->assertSessionHasErrors('description_heading');
        $job->description_heading = 'Preserved vacancy heading';
        $job->save();
        $this->seed(CareersSeeder::class);
        $this->assertSame('Preserved vacancy heading', $job->fresh()->description_heading);
    }

    public function test_vacancy_destinations_and_role_preselection(): void
    {
        $this->actingAs(User::factory()->create());
        $page = ContactCareerPage::where('page_key', 'careers')->firstOrFail();
        $job = $page->vacancies()->firstOrFail();
        $url = '/admin/careers/items/'.$job->id;
        $data = $job->toArray();
        $this->get($url.'/edit')->assertOk()->assertSee('Apply Button Text')->assertSee('Apply Button Destination');
        foreach (config('career_roles') as $key => $label) {
            $destination = '/career-application?role='.$key;
            $this->put($url, $data + ['apply_destination' => $destination, 'apply_custom_url' => 'javascript:ignored'])
                ->assertSessionHasNoErrors();
            $this->assertSame($destination, $job->fresh()->apply_button_url);
            $this->get('/careers')->assertOk()->assertSee($destination, false);
            $this->get($destination)->assertOk()->assertViewHas('selectedRole', $label);
        }
        foreach (['/contact?enquiry=careers', 'https://example.test/jobs', 'http://example.test/jobs'] as $custom) {
            $this->put($url, $data + ['apply_destination' => 'other', 'apply_custom_url' => $custom])->assertSessionHasNoErrors();
            $this->assertSame($custom, $job->fresh()->apply_button_url);
            $this->get('/careers')->assertOk()->assertSee($custom, false);
            $this->get($url.'/edit')->assertOk()->assertSee('value="other" selected', false)->assertSee($custom, false);
        }
        foreach (['', 'javascript:alert(1)', '//example.test/jobs', 'careers.application'] as $invalid) {
            $this->put($url, $data + ['apply_destination' => 'other', 'apply_custom_url' => $invalid])
                ->assertSessionHasErrors('apply_custom_url');
        }
        $this->put($url, $data + ['apply_destination' => '/career-application?role=unknown'])
            ->assertSessionHasErrors('apply_destination');
        $saved = $job->fresh()->apply_button_url;
        $this->seed(CareersSeeder::class);
        $this->assertSame($saved, $job->fresh()->apply_button_url);
        $this->withSession(['_old_input' => ['area' => 'Other']])->get('/career-application?role=registered-manager')
            ->assertOk()->assertViewHas('selectedRole', 'Other');
    }

    public function test_vacancy_edits_and_page_publishing_survive_reseeding(): void
    {
        $this->actingAs(User::factory()->create());
        $page = ContactCareerPage::where('page_key', 'careers')->firstOrFail();
        $this->assertSame(4, $page->vacancies()->count());
        $this->get('/admin/careers/items')->assertOk();
        $this->get('/admin/careers/items/create')->assertOk();
        $job = $page->vacancies()->firstOrFail();
        $this->put('/admin/careers/items/'.$job->id, array_replace($job->toArray(), ['title' => 'Updated vacancy', 'display_order' => 2, 'apply_destination' => $job->apply_button_url, 'description_heading' => 'Custom job description', 'apply_button' => 'Apply for this role']))
            ->assertSessionHasNoErrors();
        $this->get('/careers')->assertSee('Updated vacancy')->assertSee('Custom job description')->assertSee('Apply for this role');
        $this->get('/career-application')->assertSee('Updated vacancy');
        $this->patchJson('/admin/careers/items/'.$job->id.'/toggle')->assertJsonPath('is_enabled', false);
        $this->get('/career-application')->assertDontSee('Updated vacancy');
        $this->deleteJson('/admin/careers/items/'.$job->id)->assertOk();
        $this->seed(CareersSeeder::class);
        $this->assertSame(3, $page->vacancies()->count());
        $this->put('/admin/careers', ['hero_title' => 'New careers', 'copy' => $page->copy, 'robots' => 'index,follow', 'is_published' => 0])
            ->assertSessionHasNoErrors();
        $this->get('/careers')->assertNotFound();
    }
}
