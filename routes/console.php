<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('submissions:check-notifications', function () {
    $count = 0;
    foreach (array_keys(config('contact_careers')) as $form) {
        $count += app(\App\Support\SubmissionNotificationMonitor::class)->check($form, true);
    }
    $this->info($count.' incomplete notification attempt(s) found. No messages resent or records changed.');
})->purpose('Report stale submission notification attempts without resending email');
