<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Route;

class AdditionalPageSlug implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && self::isReserved($value)) {
            $fail('This URL is reserved by the website. Choose a different slug.');
        }
    }

    public static function isReserved(string $slug): bool
    {
        if (in_array($slug, [
            'admin', 'api', 'up', 'login', 'logout', 'register', 'password', 'forgot-password',
            'reset-password', 'email', 'sanctum', 'storage', 'assets', 'uploads', 'vendor',
            'build', 'sitemap', 'robots', 'additional-pages', 'join-us',
        ], true) || file_exists(public_path($slug))) {
            return true;
        }

        foreach (Route::getRoutes() as $route) {
            if ($route->isFallback || $route->getName() === 'additional-pages.show') {
                continue;
            }
            $segment = explode('/', trim($route->uri(), '/'))[0];
            if ($segment === $slug) {
                return true;
            }
            // Also protect a future root route containing a parameter, such as /download-{id}.
            if (str_contains($segment, '{') && ! str_contains($segment, '.')) {
                $pattern = preg_replace('/\\\{[^}]+\\\}/', '[^/]+', preg_quote($segment, '#'));
                if (preg_match('#^'.$pattern.'$#', $slug)) {
                    return true;
                }
            }
        }

        return false;
    }
}
