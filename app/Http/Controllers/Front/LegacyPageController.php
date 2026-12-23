<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class LegacyPageController
{
    public function __invoke(string $table, string $key): RedirectResponse
    {
        abort_unless(DB::table($table)->where('page_key', $key)->where('is_published', true)->exists(), 404);

        return redirect()->to($key === 'home' ? '/' : '/'.$key, 301, ['Cache-Control' => 'private, no-store']);
    }

    public function completeProviderManagement(): RedirectResponse
    {
        // This public destination is a static Blade page without a CMS publication switch.
        abort_unless(view()->exists('front.services.complete-provider-management'), 404);

        return to_route('services.complete-provider-management', [], 301);
    }
}
