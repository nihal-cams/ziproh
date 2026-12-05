<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;

class RoadmapImage
{
    public static function upload(UploadedFile $file): string
    {
        $directory = public_path('uploads/roadmap');
        if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
            throw new RuntimeException('Roadmap upload directory could not be created.');
        }

        $extension = strtolower($file->extension());
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            throw new RuntimeException('The uploaded image type is not supported.');
        }

        $filename = Str::uuid().'.'.$extension;
        $file->move($directory, $filename);

        return 'uploads/roadmap/'.$filename;
    }

    public static function delete(?string $relativePath): void
    {
        if (! $relativePath || ! preg_match('#^uploads/roadmap/[a-f0-9-]+\.(jpg|jpeg|png|webp)$#i', $relativePath)) {
            return;
        }

        $path = public_path($relativePath);
        if (is_file($path)) {
            unlink($path);
        }
    }
}
