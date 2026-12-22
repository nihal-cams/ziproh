<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubmissionContentReceipt
{
    public function fingerprint(string $form, array $fields, array $files): string
    {
        foreach ($fields as $name => $value) {
            if (is_string($value)) {
                $fields[$name] = trim(str_replace(["\r\n", "\r"], "\n", $value));
            }
        }
        $fields['email'] = strtolower($fields['email']);
        ksort($fields);
        $cv = $files ? hash_file('sha256', $files[0]->getRealPath()) : null;
        $support = array_map(fn ($file) => hash_file('sha256', $file->getRealPath()), array_slice($files, 1));
        sort($support);

        return hash_hmac('sha256', json_encode([$form, $fields, $cv, $support], JSON_THROW_ON_ERROR), config('app.key'));
    }

    /** Claim the receipt and create the submission together; send mail only after this commits. */
    public function accept(string $model, string $form, string $token, array $fields, array $files, string $consent): array
    {
        $fingerprint = $this->fingerprint($form, $fields + ['consent_wording' => $consent], $files);

        return DB::transaction(function () use ($model, $form, $token, $fields, $consent, $fingerprint) {
            if ($existing = $model::where('submission_key', $token)->lockForUpdate()->first()) {
                return [$existing, false];
            }
            // Bound request-time housekeeping; the current fingerprint is renewed under its row lock.
            $expired = DB::table('submission_content_receipts')->where('expires_at', '<=', now('UTC'))
                ->where('fingerprint', '!=', $fingerprint)->orderBy('id')
                ->limit(config('public_submissions.receipt_cleanup_limit'))->pluck('id');
            DB::table('submission_content_receipts')->whereIn('id', $expired)->where('expires_at', '<=', now('UTC'))->delete();
            DB::table('submission_content_receipts')->insertOrIgnore([
                'fingerprint' => $fingerprint, 'form_key' => $form, 'expires_at' => now('UTC')->addMinutes(config('public_submissions.duplicate_minutes')),
            ]);
            $receipt = DB::table('submission_content_receipts')->where('fingerprint', $fingerprint)->lockForUpdate()->first();
            if ($receipt->submission_id && $receipt->expires_at > now('UTC')->format('Y-m-d H:i:s')) {
                if ($existing = $model::lockForUpdate()->find($receipt->submission_id)) {
                    return [$existing, false];
                }
            }
            // A retry with the original token remains idempotent even after the content window expires.
            $record = $model::firstOrCreate(['submission_key' => $token], $fields + [
                'reference' => (string) Str::uuid(), 'accepted_at' => now('UTC'), 'consent_wording' => $consent,
                'notification_status' => 'processing', 'notification_attempted_at' => now('UTC'),
            ]);
            DB::table('submission_content_receipts')->where('id', $receipt->id)->update([
                'submission_id' => $record->id, 'expires_at' => now('UTC')->addMinutes(config('public_submissions.duplicate_minutes')),
            ]);

            return [$record, $record->wasRecentlyCreated];
        }, 3);
    }
}
