<?php

namespace App\Support;

use Illuminate\Validation\Rule;

class OfferServiceValidation
{
    public static function destination(bool $required = true, int $length = 2048): array
    {
        return [$required ? 'required' : 'nullable', 'string', 'max:'.$length,
            function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }];
    }

    public static function image(int $width, int $height, int $size, bool $required = false): array
    {
        return [$required ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp',
            "dimensions:width={$width},height={$height}", 'max:'.$size];
    }

    public static function seo(): array
    {
        return [
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'meta_keywords' => ['nullable', 'string', 'max:2000'],
            'canonical_url' => self::destination(false, 255),
            'robots' => ['required', Rule::in(['index,follow', 'noindex,follow', 'index,nofollow', 'noindex,nofollow'])],
            'og_title' => ['nullable', 'string', 'max:70'],
            'og_description' => ['nullable', 'string', 'max:170'],
            'og_image' => self::image(1200, 630, 200),
            'remove_og_image' => ['nullable', 'boolean'],
        ];
    }
}
