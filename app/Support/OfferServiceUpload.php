<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class OfferServiceUpload
{
    private const DIRECTORIES = ['offer', 'quality-compliance', 'academy', 'compliance-centre', 'digital-transformation'];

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
        if (is_file(public_path($path))) {
            unlink(public_path($path));
        }
    }

    /** Keep file changes and database updates consistent, including failed transactions. */
    public static function save(string $directory, callable $callback): mixed
    {
        $new = [];
        $old = [];
        $replace = function ($record, string $field, ?UploadedFile $file, bool $remove = false, bool $pdf = false) use ($directory, &$new, &$old) {
            if (! $file && ! $remove) {
                return;
            }
            $old[] = $record->$field;
            $record->$field = $file ? self::upload($file, $directory, $pdf) : null;
            if ($record->$field) {
                $new[] = $record->$field;
            }
        };
        try {
            $result = DB::transaction(fn () => $callback($replace));
        } catch (\Throwable $exception) {
            foreach ($new as $path) {
                self::delete($path, $directory);
            }
            throw $exception;
        }
        foreach ($old as $path) {
            if (! in_array($path, $new, true)) {
                self::delete($path, $directory);
            }
        }

        return $result;
    }
}
