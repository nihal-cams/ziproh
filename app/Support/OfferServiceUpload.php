<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class OfferServiceUpload
{
    private const DIRECTORIES = [
        'offer', 'quality-compliance', 'academy', 'contact-careers', 'compliance-centre', 'digital-transformation',
        'legal/privacy-policy', 'legal/terms-and-conditions', 'legal/accessibility', 'additional-pages', 'general-settings',
    ];

    private array $newPaths = [];

    private array $oldPaths = [];

    public function __construct(private readonly string $directory) {}

    public static function upload(UploadedFile $file, string $directory, bool $pdf = false): string
    {
        if (! in_array($directory, self::DIRECTORIES, true)) {
            throw new RuntimeException('Unsupported upload directory.');
        }
        $extension = strtolower($file->extension());
        if (! in_array($extension, $pdf ? ['pdf'] : ['jpg', 'jpeg', 'png', 'webp'], true)) {
            throw new RuntimeException('Unsupported file type.');
        }
        $path = public_path('uploads/'.$directory);
        if (! is_dir($path) && ! mkdir($path, 0755, true) && ! is_dir($path)) {
            throw new RuntimeException('The upload directory could not be created.');
        }
        $filename = Str::uuid().'.'.$extension;
        $file->move($path, $filename);

        return 'uploads/'.$directory.'/'.$filename;
    }

    public static function delete(?string $path, string $directory): void
    {
        if (! in_array($directory, self::DIRECTORIES, true) || ! $path ||
            ! preg_match('#^uploads/'.preg_quote($directory, '#').'/[a-f0-9-]{36}\.(jpg|jpeg|png|webp|pdf)$#i', $path)) {
            return;
        }
        if (is_file(public_path($path)) && ! @unlink(public_path($path))) {
            Log::warning('CMS upload cleanup failed.', ['path' => $path]);
        }
    }

    public function replace(Model $record, string $field, ?UploadedFile $file, bool $remove = false, bool $pdf = false): void
    {
        if (! $file && ! $remove) {
            return;
        }
        $this->oldPaths[] = $record->$field;
        $record->$field = $file ? self::upload($file, $this->directory, $pdf) : null;
        if ($record->$field) {
            $this->newPaths[] = $record->$field;
        }
    }

    // Only remove replaced files after the database transaction succeeds.
    public function commit(): void
    {
        foreach (array_unique($this->oldPaths) as $path) {
            if (! in_array($path, $this->newPaths, true)) {
                self::delete($path, $this->directory);
            }
        }
    }

    public function rollback(): void
    {
        foreach ($this->newPaths as $path) {
            self::delete($path, $this->directory);
        }
    }
}
