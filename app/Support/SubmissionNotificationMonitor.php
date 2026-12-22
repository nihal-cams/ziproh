<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SubmissionNotificationMonitor
{
    public function check(string $form, bool $force = false): int
    {
        $definition = config('contact_careers.'.$form);
        if (! isset($definition['model'])) {
            return 0;
        }
        if (! $force && ! Cache::add('submission-monitor.check.'.$form, true, config('public_submissions.notifications.check_seconds'))) {
            return 0;
        }
        $model = 'App\\Models\\'.$definition['model'];
        $count = 0;
        $model::where('notification_status', 'processing')
            ->where('notification_attempted_at', '<=', now('UTC')->subMinutes(config('public_submissions.notifications.stale_minutes')))
            ->select(['id', 'reference', 'notification_attempted_at'])->chunkById(100, function ($records) use ($form, &$count) {
                foreach ($records as $record) {
                    $count++;
                    if (Cache::add('submission-monitor.alert.'.$form.'.'.$record->reference, true, now()->addMinutes(config('public_submissions.notifications.alert_minutes')))) {
                        Log::warning('Submission notification attempt incomplete.', [
                            'page' => $form, 'reference' => $record->reference,
                            'age_minutes' => (int) $record->notification_attempted_at->diffInMinutes(now('UTC')),
                        ]);
                    }
                }
            });

        return $count;
    }
}
