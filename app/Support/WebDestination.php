<?php

namespace App\Support;

class WebDestination
{
    public static function isValid(mixed $value): bool
    {
        if (! is_string($value) || $value === '' || trim($value) !== $value) {
            return false;
        }

        if (str_starts_with($value, '/') && ! str_starts_with($value, '//')) {
            return ! preg_match('/[\s\\\\\x00-\x1F\x7F]/', $value);
        }

        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true) && filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    public static function toUrl(string $value): string
    {
        return str_starts_with($value, '/') && ! str_starts_with($value, '//')
            ? url(ltrim($value, '/'))
            : $value;
    }
}
