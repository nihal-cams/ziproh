<?php

namespace Database\Seeders;

use App\Models\GeneralSetting;
use App\Support\WebsiteSettings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeneralSettingsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (! GeneralSetting::whereKey(1)->exists()) {
                $settings = new GeneralSetting(config('general_settings.defaults'));
                $settings->id = 1;
                $settings->save();
            }
        });
        app(WebsiteSettings::class)->forget();
    }
}
