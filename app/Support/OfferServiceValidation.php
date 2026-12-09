<?php

namespace App\Support;

use Illuminate\Validation\Rule;

class OfferServiceValidation
{
    public const SEO_TEXT_FIELDS = ['meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'robots', 'og_title', 'og_description'];

    public static function page(): array
    {
        return [
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_accessible_label' => ['nullable', 'string', 'max:255'],
            'hero_image' => self::configuredImage('hero'),
            'cta_heading' => ['required', 'string', 'max:255'],
            'cta_description' => ['required', 'string', 'max:5000'],
            'cta_button_text' => ['required', 'string', 'max:255'],
            'cta_button_url' => self::destination(),
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public static function configuredImage(string $key, bool $required = false): array
    {
        $image = config('cms_uploads.'.$key);
        $rules = self::image($image['width'], $image['height'], $image['max_kb'], $required);
        if ($image['mode'] === 'ratio') {
            $rules[3] = Rule::dimensions()->ratio($image['width'] / $image['height']);
        }

        return $rules;
    }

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
            'og_image' => self::configuredImage('og'),
            'remove_og_image' => ['nullable', 'boolean'],
        ];
    }
}
