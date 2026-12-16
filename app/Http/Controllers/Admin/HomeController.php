<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomePage;
use App\Models\PageSeo;
use App\Support\HomeImage;
use App\Support\WebDestination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function edit(): View
    {
        $page = HomePage::where('page_key', 'home')->with('seo')->firstOrFail();

        return view('admin.home.edit', compact('page'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'about_eyebrow' => ['required', 'string', 'max:255'],
            'about_heading' => ['required', 'string', 'max:255'],
            'about_paragraph_1' => ['required', 'string', 'max:5000'],
            'about_paragraph_2' => ['required', 'string', 'max:5000'],
            'about_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=634,height=420', 'max:300'],
            'about_image_alt' => ['required', 'string', 'max:255'],
            'about_button_text' => ['required', 'string', 'max:255'],
            'about_button_url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }],
            'provider_heading' => ['required', 'string', 'max:255'],
            'provider_description' => ['required', 'string', 'max:5000'],
            'clarity_heading' => ['required', 'string', 'max:255'],
            'clarity_background_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=1920,height=456', 'max:200'],
            'clarity_background_accessible_label' => ['nullable', 'string', 'max:255'],
            'support_heading' => ['required', 'string', 'max:255'],
            'support_description' => ['required', 'string', 'max:5000'],
            'support_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=537,height=358', 'max:300'],
            'support_image_alt' => ['required', 'string', 'max:255'],
            'offer_eyebrow' => ['required', 'string', 'max:255'],
            'offer_eyebrow_url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }],
            'offer_heading' => ['required', 'string', 'max:255'],
            'offer_description' => ['required', 'string', 'max:5000'],
            'way_heading' => ['required', 'string', 'max:255'],
            'way_description' => ['required', 'string', 'max:5000'],
            'way_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=513,height=511', 'max:300'],
            'way_image_alt' => ['required', 'string', 'max:255'],
            'way_button_text' => ['required', 'string', 'max:255'],
            'way_button_url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }],
            'experience_eyebrow' => ['required', 'string', 'max:255'],
            'experience_heading' => ['required', 'string', 'max:255'],
            'experience_description' => ['required', 'string', 'max:5000'],
            'experience_button_text' => ['required', 'string', 'max:255'],
            'experience_button_url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }],
            'testimonials_eyebrow' => ['required', 'string', 'max:255'],
            'testimonials_heading' => ['required', 'string', 'max:255'],
            'cta_heading' => ['required', 'string', 'max:255'],
            'cta_description' => ['required', 'string', 'max:5000'],
            'cta_button_text' => ['required', 'string', 'max:255'],
            'cta_button_url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'meta_keywords' => ['nullable', 'string', 'max:2000'],
            'canonical_url' => ['nullable', 'string', 'max:255', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }],
            'robots' => ['required', Rule::in([
                'index,follow',
                'noindex,follow',
                'index,nofollow',
                'noindex,nofollow',
            ])],
            'og_title' => ['nullable', 'string', 'max:70'],
            'og_description' => ['nullable', 'string', 'max:170'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=1200,height=630', 'max:200'],
            'is_published' => ['required', 'boolean'],
            'remove_og_image' => ['nullable', 'boolean'],
        ], [
            'about_image.dimensions' => 'About image must meet these pixel dimensions: width 634, height 420.',
            'about_image.max' => 'About image must be 300 KB or smaller.',
            'about_image.mimes' => 'About image must be JPG, PNG, or WebP.',
            'clarity_background_image.dimensions' => 'Background image must meet these pixel dimensions: width 1920, height 456.',
            'clarity_background_image.max' => 'Background image must be 200 KB or smaller.',
            'clarity_background_image.mimes' => 'Background image must be JPG, PNG, or WebP.',
            'support_image.dimensions' => 'Support image must meet these pixel dimensions: width 537, height 358.',
            'support_image.max' => 'Support image must be 300 KB or smaller.',
            'support_image.mimes' => 'Support image must be JPG, PNG, or WebP.',
            'way_image.dimensions' => 'Way image must meet these pixel dimensions: width 513, height 511.',
            'way_image.max' => 'Way image must be 300 KB or smaller.',
            'way_image.mimes' => 'Way image must be JPG, PNG, or WebP.',
            'og_image.dimensions' => 'OG image must meet these pixel dimensions: width 1200, height 630.',
            'og_image.max' => 'OG image must be 200 KB or smaller.',
            'og_image.mimes' => 'OG image must be JPG, PNG, or WebP.',
        ]);

        $newImages = [];
        $oldImages = [];
        try {
            DB::transaction(function () use ($request, $validated, &$newImages, &$oldImages) {
                $page = HomePage::where('page_key', 'home')->lockForUpdate()->firstOrFail();
                $seo = PageSeo::firstOrNew(['page_key' => 'home']);
                $page->fill(collect($validated)->only([
                    'about_eyebrow',
                    'about_heading',
                    'about_paragraph_1',
                    'about_paragraph_2',
                    'about_image_alt',
                    'about_button_text',
                    'about_button_url',
                    'provider_heading',
                    'provider_description',
                    'clarity_heading',
                    'clarity_background_accessible_label',
                    'support_heading',
                    'support_description',
                    'support_image_alt',
                    'offer_eyebrow',
                    'offer_eyebrow_url',
                    'offer_heading',
                    'offer_description',
                    'way_heading',
                    'way_description',
                    'way_image_alt',
                    'way_button_text',
                    'way_button_url',
                    'experience_eyebrow',
                    'experience_heading',
                    'experience_description',
                    'experience_button_text',
                    'experience_button_url',
                    'testimonials_eyebrow',
                    'testimonials_heading',
                    'cta_heading',
                    'cta_description',
                    'cta_button_text',
                    'cta_button_url',
                ])->all());
                $page->is_published = $request->boolean('is_published');
                $seo->fill(collect($validated)->only([
                    'meta_title',
                    'meta_description',
                    'meta_keywords',
                    'canonical_url',
                    'robots',
                    'og_title',
                    'og_description',
                ])->all());
                if ($request->hasFile('about_image')) {
                    $oldImages[] = $page->about_image_path;
                    $page->about_image_path = $newImages[] = HomeImage::upload($request->file('about_image'));
                }
                if ($request->hasFile('clarity_background_image')) {
                    $oldImages[] = $page->clarity_background_image_path;
                    $page->clarity_background_image_path = $newImages[] = HomeImage::upload($request->file('clarity_background_image'));
                }
                if ($request->hasFile('support_image')) {
                    $oldImages[] = $page->support_image_path;
                    $page->support_image_path = $newImages[] = HomeImage::upload($request->file('support_image'));
                }
                if ($request->hasFile('way_image')) {
                    $oldImages[] = $page->way_image_path;
                    $page->way_image_path = $newImages[] = HomeImage::upload($request->file('way_image'));
                }
                if ($request->hasFile('og_image')) {
                    $oldImages[] = $seo->og_image_path;
                    $seo->og_image_path = $newImages[] = HomeImage::upload($request->file('og_image'));
                }
                if (! $request->hasFile('og_image') && $request->boolean('remove_og_image')) {
                    $oldImages[] = $seo->og_image_path;
                    $seo->og_image_path = null;
                }

                $page->save();
                $seo->save();
            });
        } catch (\Throwable $exception) {
            foreach ($newImages as $path) {
                HomeImage::delete($path);
            }
            throw $exception;
        }

        foreach ($oldImages as $path) {
            HomeImage::delete($path);
        }

        return back()->with('success', 'Home page content has been updated.');
    }
}
