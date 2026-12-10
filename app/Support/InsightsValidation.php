<?php

namespace App\Support;

use Illuminate\Validation\Rule;

class InsightsValidation
{
    public const SEO_FIELDS = ['meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'robots', 'og_title', 'og_description'];

    public static function destination(bool $required = true, int $max = 2048): array
    {
        return [$required ? 'required' : 'nullable', 'string', 'max:'.$max,
            function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }];
    }

    public static function image(int $width, int $height, int $max, bool $required = false): array
    {
        return [$required ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp',
            "dimensions:width={$width},height={$height}", 'max:'.$max];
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

    public static function messages(): array
    {
        return [
            'hero_image.dimensions' => 'The background image must be exactly 1920 × 480 pixels.',
            'hero_image.max' => 'The background image must be 200 KB or smaller.',
            'image.dimensions' => 'The article image must be exactly 1440 × 700 pixels.',
            'image.max' => 'The article image must be 500 KB or smaller.',
            'og_image.dimensions' => 'The social preview image must be exactly 1200 × 630 pixels.',
            'og_image.max' => 'The social preview image must be 200 KB or smaller.',
        ];
    }
}
