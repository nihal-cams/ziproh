<?php

namespace App\Support;

use App\Models\GeneralSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class WebsiteSettings
{
    public const CACHE_KEY = 'general-settings.public.v1';

    public function all(): array
    {
        $request = request();
        if (! $request->attributes->has(self::CACHE_KEY)) {
            $data = Cache::remember(self::CACHE_KEY, now()->addHour(), function () {
                $settings = GeneralSetting::find(1);
                $contact = DB::table('contact_page_details')
                    ->join('contact_career_pages', 'contact_career_pages.id', '=', 'contact_page_details.contact_career_page_id')
                    ->where('contact_career_pages.page_key', 'contact')
                    ->select('contact_page_details.address', 'contact_page_details.email', 'contact_page_details.phone', 'contact_page_details.vat_number')->first();

                return array_replace(config('general_settings.defaults'), $settings?->only(array_keys(config('general_settings.defaults'))) ?? [])
                    + ['contact' => $contact ? (array) $contact : config('general_settings.contact_fallback')];
            });
            $request->attributes->set(self::CACHE_KEY, $data);
        }

        return $request->attributes->get(self::CACHE_KEY);
    }

    public function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
        request()->attributes->remove(self::CACHE_KEY);
    }
}
