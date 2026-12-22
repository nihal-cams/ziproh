<?php

namespace Tests\Feature;

use App\Models\AssociateApplication;
use App\Rules\RecruitmentDocument;
use Database\Seeders\AssociateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\Transport\ArrayTransport;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Tests\Support\SubmissionImage;
use Tests\TestCase;

class AssociateImageAttachmentsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AssociateSeeder::class);
        config(['mail.mailers.smtp.username' => 'test', 'mail.mailers.smtp.password' => 'test', 'mail.mailers.smtp.require_tls' => true]);
        Mail::mailer('smtp')->setSymfonyTransport(new ArrayTransport);
    }

    private function fields(): array
    {
        $this->withSession(['_token' => 'career-image-test-session']);
        $page = $this->get('/become-associate')->assertOk();

        return [
            'submission_key' => $page->viewData('submissionKey'),
            'submission_signature' => $page->viewData('submissionSignature'),
            'full_name' => 'Image attachment test', 'email' => 'candidate@example.test',
            'phone' => '02012345678', 'town' => 'London', 'area' => 'Other',
            'right_to_work' => 'Yes', 'consent' => 'on', 'conflict' => 'on',
            'coverage' => 'London', 'background' => 'Manager', 'experience' => '2–5 years',
            'registration' => 'Professional registration', 'regulated_experience' => 'Care',
            'specialisms' => 'Quality', 'mock_experience' => 'Reviews', 'dbs' => 'No current DBS',
            'availability' => 'Weekdays', 'expertise' => 'Care',
        ];
    }

    private function storedFiles(): array
    {
        $paths = [];
        foreach ([public_path('uploads'), storage_path('app')] as $directory) {
            if (is_dir($directory)) {
                foreach (File::allFiles($directory) as $file) {
                    $paths[] = $file->getPathname();
                }
            }
        }
        sort($paths);

        return $paths;
    }

    public static function images(): array
    {
        return [['jpg', 'image/jpeg'], ['jpeg', 'image/jpeg'], ['png', 'image/png'], ['webp', 'image/webp']];
    }

    #[DataProvider('images')]
    public function test_images_are_delivered_as_real_email_attachments_without_permanent_storage(string $extension, string $mime): void
    {
        $transport = new ArrayTransport;
        Mail::mailer('smtp')->setSymfonyTransport($transport);
        $cv = SubmissionImage::upload('resume.'.$extension);
        $support = SubmissionImage::upload('support.'.$extension);
        $cvBytes = file_get_contents($cv->getRealPath());
        $supportBytes = file_get_contents($support->getRealPath());
        $before = $this->storedFiles();
        $fields = $this->fields() + ['cv' => $cv, 'supporting_documents' => [$support]];
        $response = $this->postJson('/become-associate', $fields)->assertOk();
        $this->postJson('/become-associate', $fields)->assertOk()->assertJsonPath('reference', $response->json('reference'));
        $this->assertCount(1, $transport->messages());
        $mail = $transport->messages()->first()->getOriginalMessage();
        $this->assertSame(config('contact_careers.become-associate.recipient'), $mail->getTo()[0]->getAddress());
        $attachments = $mail->getAttachments();
        $this->assertCount(2, $attachments);
        $this->assertSame('CV.'.$extension, $attachments[0]->getFilename());
        $this->assertSame('Supporting-document-1.'.$extension, $attachments[1]->getFilename());
        foreach ($attachments as $attachment) {
            $this->assertSame($mime, $attachment->getMediaType().'/'.$attachment->getMediaSubtype());
        }
        $this->assertSame($cvBytes, base64_decode($attachments[0]->bodyToString(), true));
        $this->assertSame($supportBytes, base64_decode($attachments[1]->bodyToString(), true));
        $record = AssociateApplication::firstOrFail();
        $this->assertSame('sent', $record->notification_status);
        $this->assertArrayNotHasKey('cv', $record->getAttributes());
        $this->assertArrayNotHasKey('supporting_documents', $record->getAttributes());
        $this->assertSame($before, $this->storedFiles());
    }

    public function test_forged_images_disallowed_types_sizes_and_counts_are_rejected(): void
    {
        $fields = $this->fields();
        foreach (['fake.jpg', 'fake.jpeg', 'fake.png', 'fake.webp'] as $name) {
            $this->postJson('/become-associate', array_replace($fields, ['email' => $name.'@example.test', 'cv' => UploadedFile::fake()->createWithContent($name, '<?php echo "unsafe";')]))
                ->assertUnprocessable()->assertJsonValidationErrors('cv');
        }
        $png = SubmissionImage::upload('source.png');
        $this->postJson('/become-associate', $fields + ['cv' => UploadedFile::fake()->createWithContent('wrong.jpg', file_get_contents($png->getRealPath()))])
            ->assertUnprocessable()->assertJsonValidationErrors('cv');
        $this->postJson('/become-associate', $fields + ['cv' => SubmissionImage::upload('animated.gif')])
            ->assertUnprocessable()->assertJsonValidationErrors('cv');
        $this->postJson('/become-associate', $fields + ['cv' => SubmissionImage::upload('large.png')->size(2049)])
            ->assertUnprocessable()->assertJsonValidationErrors('cv');
        $this->postJson('/become-associate', $fields + ['cv' => $png, 'supporting_documents' => [SubmissionImage::upload('large.webp')->size(2049)]])
            ->assertUnprocessable()->assertJsonValidationErrors('supporting_documents.0');
        $this->postJson('/become-associate', $fields + ['cv' => $png, 'supporting_documents' => array_fill(0, 6, $png)])
            ->assertUnprocessable()->assertJsonValidationErrors('supporting_documents');
    }

    public function test_mixed_documents_and_five_supporting_files_remain_supported(): void
    {
        $transport = new ArrayTransport;
        Mail::mailer('smtp')->setSymfonyTransport($transport);
        $this->postJson('/become-associate', $this->fields() + [
            'cv' => UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.7\n%%EOF"),
            'supporting_documents' => [
                SubmissionImage::upload('one.jpg'), SubmissionImage::upload('two.jpeg'),
                SubmissionImage::upload('three.png'), SubmissionImage::upload('four.webp'),
                UploadedFile::fake()->createWithContent('five.pdf', "%PDF-1.7\n%%EOF"),
            ],
        ])->assertOk();
        $this->assertCount(6, $transport->messages()->first()->getOriginalMessage()->getAttachments());
    }

    public function test_delivery_failure_preserves_application_and_does_not_store_images(): void
    {
        $transport = new class extends AbstractTransport
        {
            public function __toString(): string
            {
                return 'failing-test-transport';
            }

            protected function doSend(SentMessage $message): void
            {
                $message->toString();
                throw new TransportException('Simulated mail failure');
            }
        };
        Mail::mailer('smtp')->setSymfonyTransport($transport);
        $before = $this->storedFiles();
        $this->postJson('/become-associate', $this->fields() + [
            'cv' => SubmissionImage::upload('cv.webp'),
            'supporting_documents' => [SubmissionImage::upload('support.png')],
        ])->assertOk()->assertSee('Document delivery is unconfirmed.');
        $this->assertDatabaseHas('associate_applications', ['notification_status' => 'failed', 'email' => 'candidate@example.test']);
        $this->assertSame($before, $this->storedFiles());
    }

    public function test_public_fields_and_default_document_validation_remain_consistent(): void
    {
        $this->get('/become-associate')->assertOk()
            ->assertSee('accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.webp"', false)
            ->assertSee('PDF, DOC, DOCX, JPG, JPEG, PNG, WebP (Max 2 MB)')
            ->assertSee('up to 5 files, max 2 MB per file');
        $this->assertTrue(Validator::make(['file' => SubmissionImage::upload('cv.png')], ['file' => [new RecruitmentDocument]])->fails());
        $this->assertTrue(Validator::make(['file' => UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.7\n%%EOF")], ['file' => [new RecruitmentDocument]])->passes());
    }
}
