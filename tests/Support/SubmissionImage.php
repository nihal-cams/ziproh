<?php

namespace Tests\Support;

use Illuminate\Http\Testing\File;
use Illuminate\Http\UploadedFile;

class SubmissionImage
{
    /** Use real image bytes without requiring GD to generate test uploads. */
    public static function upload(string $name): File
    {
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $extension = $extension === 'jpeg' ? 'jpg' : $extension;

        return UploadedFile::fake()->createWithContent($name, file_get_contents(
            dirname(__DIR__).'/Fixtures/submission-images/sample.'.$extension
        ));
    }
}
