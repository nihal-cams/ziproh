<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssociateSubmissionRequest;
use App\Http\Requests\CareerApplicationSubmissionRequest;
use App\Http\Requests\CommunitySubmissionRequest;
use App\Http\Requests\ContactSubmissionRequest;
use App\Http\Requests\PartnershipSubmissionRequest;
use App\Mail\PublicSubmissionMail;
use App\Models\ContactCareerPage;
use App\Support\SubmissionContentReceipt;
use App\Support\SubmissionUploadCleanup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SubmissionController extends Controller
{
    public function contact(ContactSubmissionRequest $request): JsonResponse|RedirectResponse
    {
        return $this->receive($request, 'contact');
    }

    public function community(CommunitySubmissionRequest $request): JsonResponse|RedirectResponse
    {
        return $this->receive($request, 'join-community');
    }

    public function partnership(PartnershipSubmissionRequest $request): JsonResponse|RedirectResponse
    {
        return $this->receive($request, 'partner-with-ziproh');
    }

    public function careerApplication(CareerApplicationSubmissionRequest $request): JsonResponse|RedirectResponse
    {
        return $this->receive($request, 'career-application');
    }

    public function associate(AssociateSubmissionRequest $request): JsonResponse|RedirectResponse
    {
        return $this->receive($request, 'become-associate');
    }

    private function receive(FormRequest $request, string $key): JsonResponse|RedirectResponse
    {
        $page = ContactCareerPage::where('page_key', $key)->where('is_published', true)->firstOrFail();
        $definition = config("contact_careers.$key");
        if (isset($definition['form_section'])) {
            abort_unless($page->sections()->where('label', $definition['form_section'])->where('is_enabled', true)->exists(), 404);
        }
        $model = 'App\\Models\\'.$definition['model'];
        $token = $request->validated('submission_key');
        $signature = $page->submissionSignature($token, $request->session()->token());
        if (! hash_equals($signature, $request->string('submission_signature')->toString())) {
            throw ValidationException::withMessages(['submission_key' => 'Refresh the page and try again.']);
        }

        $validated = $request->validated();
        $fields = Arr::except($validated, ['submission_key', 'submission_signature', 'website_check', 'cv', 'supporting_documents']);
        $fields['consent'] = true;
        if (isset($fields['conflict'])) {
            $fields['conflict'] = true;
        }
        $files = isset($validated['cv']) ? [$validated['cv'], ...($validated['supporting_documents'] ?? [])] : [];
        try {
            [$record, $new] = app(SubmissionContentReceipt::class)->accept($model, $key, $token, $fields, $files, $page->consentWording());
            if ($new) {
                try {
                    if (blank(config('mail.mailers.smtp.username')) || blank(config('mail.mailers.smtp.password'))
                        || ! config('mail.mailers.smtp.require_tls')) {
                        throw new \RuntimeException('Authenticated SMTP with required TLS must be configured.');
                    }
                    $sent = Mail::mailer('smtp')->to($definition['recipient'])->send(
                        new PublicSubmissionMail($definition['title'], $record->reference, $fields, array_values($files), $key)
                    );
                    $status = $sent ? 'sent' : 'failed';
                    rescue(fn () => Log::info('Submission SMTP result.', [
                        'reference' => $record->reference,
                        'page' => $key,
                        'recipient' => $definition['recipient'],
                        'status' => $status,
                        'smtp_host' => config('mail.mailers.smtp.host'),
                        'smtp_port' => config('mail.mailers.smtp.port'),
                        'from_address' => config('mail.from.address'),
                        'ehlo_domain' => config('mail.mailers.smtp.local_domain'),
                        'tls_required' => config('mail.mailers.smtp.require_tls'),
                        'transport' => get_debug_type(Mail::mailer('smtp')->getSymfonyTransport()),
                        'message_id' => $sent?->getMessageId(),
                    ]), report: false);
                } catch (\Throwable $exception) {
                    // Transport diagnostics may contain credentials, message bodies or applicant data.
                    $status = 'failed';
                    rescue(fn () => Log::warning('Submission SMTP failed.', [
                        'reference' => $record->reference,
                        'page' => $key,
                        'recipient' => $definition['recipient'],
                        'exception_type' => get_class($exception),
                        'smtp_code' => is_numeric($exception->getCode()) ? (int) $exception->getCode() : null,
                    ]), report: false);
                }
                $record->update([
                    'notification_status' => $status, 'notification_sent_at' => $status === 'sent' ? now('UTC') : null,
                    'notification_failure' => $status === 'failed' ? 'delivery_unconfirmed' : null,
                ]);
            }
        } finally {
            app(SubmissionUploadCleanup::class)->clean($files, $key, isset($record) ? $record->reference : null);
        }

        $message = $page->copy['success_message'];
        if ($record->notification_status !== 'sent') {
            $message = 'Your details have been recorded. Reference: '.$record->reference.'.';
            if ($files) {
                $message .= ' Document delivery is unconfirmed. Please contact jobs@ziproh.com with your reference.';
            }
        }
        $next = (string) Str::uuid();

        return $request->expectsJson()
            ? response()->json(['message' => $message, 'reference' => $record->reference, 'notification_status' => $record->notification_status, 'submission_key' => $next,
                'submission_signature' => $page->submissionSignature($next, $request->session()->token())])
            : to_route($definition['route'])->with('submission_receipt', $message)->with('submission_notification_status', $record->notification_status);
    }
}
