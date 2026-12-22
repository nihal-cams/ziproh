<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use App\Support\OfferServiceUpload;
use App\Support\OfferServiceValidation;
use App\Support\WebsiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GeneralSettingController extends Controller
{
    public function edit(): View
    {
        $settings = GeneralSetting::find(1) ?? new GeneralSetting(config('general_settings.defaults'));
        $contact = app(WebsiteSettings::class)->all()['contact'];

        return view('admin.general-settings.edit', compact('settings', 'contact'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'brand_name' => ['required', 'string', 'max:150'],
            'company_name' => ['required', 'string', 'max:150'],
            'company_registration_number' => ['required', 'string', 'max:50'],
            'registration_jurisdiction' => ['required', 'string', 'max:150'],
            'header_logo_alt' => ['required', 'string', 'max:150'],
            'footer_logo_alt' => ['required', 'string', 'max:150'],
            'header_logo' => ['nullable', 'image', 'mimes:png,webp', 'max:200', Rule::dimensions()->ratio(435 / 140)],
            'footer_logo' => ['nullable', 'image', 'mimes:png,webp', 'max:200', Rule::dimensions()->ratio(440 / 148)],
            'favicon' => ['nullable', 'image', 'mimes:png', 'max:100', 'dimensions:width=128,height=128'],
            'staff_login_text' => ['required', 'string', 'max:80'],
            'client_login_text' => ['required', 'string', 'max:80'],
            'community_button_text' => ['required', 'string', 'max:80'],
            'staff_login_url' => OfferServiceValidation::destination(false),
            'client_login_url' => OfferServiceValidation::destination(false),
            'community_button_url' => OfferServiceValidation::destination(),
            'footer_description' => ['required', 'string', 'max:1500'],
            'footer_links_heading' => ['required', 'string', 'max:150'],
            'footer_contact_heading' => ['required', 'string', 'max:150'],
            'copyright_text' => ['required', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'instagram_url' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'linkedin_url' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'default_meta_description' => ['required', 'string', 'max:170'],
        ]);
        $uploads = new OfferServiceUpload('general-settings');
        try {
            DB::transaction(function () use ($request, $data, $uploads) {
                $settings = GeneralSetting::whereKey(1)->lockForUpdate()->first()
                    ?? new GeneralSetting(config('general_settings.defaults'));
                $settings->id = 1;
                $settings->fill(Arr::except($data, ['header_logo', 'footer_logo', 'favicon']));
                $uploads->replace($settings, 'header_logo_path', $request->file('header_logo'));
                $uploads->replace($settings, 'footer_logo_path', $request->file('footer_logo'));
                $uploads->replace($settings, 'favicon_path', $request->file('favicon'));
                $settings->save();
            });
        } catch (\Throwable $exception) {
            $uploads->rollback();
            throw $exception;
        }
        $uploads->commit();
        DB::afterCommit(fn () => app(WebsiteSettings::class)->forget());

        return back()->with('success', 'General settings updated.');
    }
}
