<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

class SubmissionUploadCleanup
{
    public function clean(array $files, string $form, ?string $reference): void
    {
        foreach ($files as $index => $file) {
            $path = $file->getRealPath();
            if (! $path || ! $this->isUpload($path)) {
                continue;
            }
            if (! $this->remove($path)) {
                rescue(fn () => Log::warning('Submission temporary upload cleanup failed.', [
                    'page' => $form, 'reference' => $reference, 'attachment_position' => $index + 1,
                ]), report: false);
            }
        }
    }

    protected function isUpload(string $path): bool
    {
        return is_uploaded_file($path);
    }

    protected function remove(string $path): bool
    {
        return @unlink($path);
    }
}
