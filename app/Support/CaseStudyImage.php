<?php

namespace App\Support;

use App\Models\CaseStudy;
use App\Models\CaseStudyPage;
use App\Models\PageSeo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class CaseStudyImage
{
    private array $newPaths = [];

    private array $oldPaths = [];

    public function replace(Model $record, string $field, ?UploadedFile $file, bool $remove = false): void
    {
        if (! $file && ! $remove) {
            return;
        }
        $this->oldPaths[] = $record->$field;
        $record->$field = null;
        if ($file) {
            $extension = strtolower($file->extension());
            if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                throw new RuntimeException('Unsupported image type.');
            }
            $directory = public_path('uploads/case-studies');
            if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
                throw new RuntimeException('The Case Studies upload directory could not be created.');
            }
            $filename = Str::uuid().'.'.$extension;
            $file->move($directory, $filename);
            $record->$field = 'uploads/case-studies/'.$filename;
            $this->newPaths[] = $record->$field;
        }
    }

    public function commit(): void
    {
        foreach (array_unique($this->oldPaths) as $path) {
            self::delete($path);
        }
    }

    public function rollback(): void
    {
        foreach ($this->newPaths as $path) {
            self::delete($path);
        }
    }

    public static function delete(?string $path): void
    {
        if (! $path || ! preg_match('#^uploads/case-studies/[a-f0-9-]{36}\.(jpg|jpeg|png|webp)$#i', $path)) {
            return;
        }
        if (CaseStudy::where('image_path', $path)->exists() || CaseStudyPage::where('hero_image_path', $path)->exists() ||
            PageSeo::where('og_image_path', $path)->exists()) {
            return;
        }
        if (is_file(public_path($path)) && ! @unlink(public_path($path))) {
            Log::warning('Case Studies image cleanup failed.', ['path' => $path]);
        }
    }
}
