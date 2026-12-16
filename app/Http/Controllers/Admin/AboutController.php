<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Models\PageSeo;
use App\Support\AboutImage;
use App\Support\WebDestination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function edit(): View
    {
        $page = AboutPage::where('page_key', 'about')->with('seo')->firstOrFail();

        return view('admin.about.edit', compact('page'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=1480,height=986', 'max:200'],
            'hero_accessible_label' => ['nullable', 'string', 'max:255'],
            'testimonials_heading' => ['required', 'string', 'max:255'],
            'intro_heading' => ['required', 'string', 'max:255'],
            'intro_paragraph_1' => ['required', 'string', 'max:5000'],
            'intro_paragraph_2' => ['required', 'string', 'max:5000'],
            'founder_heading' => ['required', 'string', 'max:255'],
            'founder_paragraph_1' => ['required', 'string', 'max:5000'],
            'founder_paragraph_2' => ['required', 'string', 'max:5000'],
            'founder_paragraph_3' => ['required', 'string', 'max:5000'],
            'founder_paragraph_4' => ['required', 'string', 'max:5000'],
            'founder_statement' => ['required', 'string', 'max:5000'],
            'founder_name' => ['required', 'string', 'max:255'],
            'founder_role' => ['required', 'string', 'max:255'],
            'promise_heading' => ['required', 'string', 'max:255'],
            'promise_subheading' => ['required', 'string', 'max:255'],
            'promise_description' => ['required', 'string', 'max:5000'],
            'drives_heading' => ['required', 'string', 'max:255'],
            'vision_label' => ['required', 'string', 'max:255'],
            'vision_heading' => ['required', 'string', 'max:255'],
            'vision_description' => ['required', 'string', 'max:5000'],
            'vision_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=1895,height=830', 'max:2048'],
            'vision_image_alt' => ['required', 'string', 'max:255'],
            'mission_label' => ['required', 'string', 'max:255'],
            'mission_heading' => ['required', 'string', 'max:255'],
            'mission_description' => ['required', 'string', 'max:5000'],
            'mission_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=636,height=254', 'max:300'],
            'mission_image_alt' => ['required', 'string', 'max:255'],
            'values_heading' => ['required', 'string', 'max:255'],
            'bring_heading' => ['required', 'string', 'max:255'],
            'bring_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=1026,height=1092', 'max:300'],
            'bring_image_alt' => ['required', 'string', 'max:255'],
            'experience_heading' => ['required', 'string', 'max:255'],
            'experience_paragraph_1' => ['required', 'string', 'max:5000'],
            'experience_paragraph_2' => ['required', 'string', 'max:5000'],
            'working_heading' => ['required', 'string', 'max:255'],
            'accreditations_heading' => ['required', 'string', 'max:255'],
            'social_heading' => ['required', 'string', 'max:255'],
            'social_subheading' => ['required', 'string', 'max:255'],
            'social_description' => ['required', 'string', 'max:5000'],
            'social_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=520,height=403', 'max:200'],
            'social_image_alt' => ['required', 'string', 'max:255'],
            'social_button_text' => ['required', 'string', 'max:255'],
            'social_button_url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }],
            'social_closing_statement' => ['required', 'string', 'max:5000'],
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
            'hero_image.dimensions' => 'Hero image must meet these pixel dimensions: width 1480, height 986.',
            'hero_image.max' => 'Hero image must be 200 KB or smaller.',
            'hero_image.mimes' => 'Hero image must be JPG, PNG, or WebP.',
            'vision_image.dimensions' => 'Vision image must meet these pixel dimensions: width 1895, height 830.',
            'vision_image.max' => 'Vision image must be 2048 KB or smaller.',
            'vision_image.mimes' => 'Vision image must be JPG, PNG, or WebP.',
            'mission_image.dimensions' => 'Mission image must meet these pixel dimensions: width 636, height 254.',
            'mission_image.max' => 'Mission image must be 300 KB or smaller.',
            'mission_image.mimes' => 'Mission image must be JPG, PNG, or WebP.',
            'bring_image.dimensions' => 'Bring image must meet these pixel dimensions: width 1026, height 1092.',
            'bring_image.max' => 'Bring image must be 300 KB or smaller.',
            'bring_image.mimes' => 'Bring image must be JPG, PNG, or WebP.',
            'social_image.dimensions' => 'Social image must meet these pixel dimensions: width 520, height 403.',
            'social_image.max' => 'Social image must be 200 KB or smaller.',
            'social_image.mimes' => 'Social image must be JPG, PNG, or WebP.',
            'og_image.dimensions' => 'OG image must meet these pixel dimensions: width 1200, height 630.',
            'og_image.max' => 'OG image must be 200 KB or smaller.',
            'og_image.mimes' => 'OG image must be JPG, PNG, or WebP.',
        ]);

        $newImages = [];
        $oldImages = [];
        try {
            DB::transaction(function () use ($request, $validated, &$newImages, &$oldImages) {
                $page = AboutPage::where('page_key', 'about')->lockForUpdate()->firstOrFail();
                $seo = PageSeo::firstOrNew(['page_key' => 'about']);
                $page->fill(collect($validated)->only([
                    'hero_title',
                    'hero_accessible_label',
                    'testimonials_heading',
                    'intro_heading',
                    'intro_paragraph_1',
                    'intro_paragraph_2',
                    'founder_heading',
                    'founder_paragraph_1',
                    'founder_paragraph_2',
                    'founder_paragraph_3',
                    'founder_paragraph_4',
                    'founder_statement',
                    'founder_name',
                    'founder_role',
                    'promise_heading',
                    'promise_subheading',
                    'promise_description',
                    'drives_heading',
                    'vision_label',
                    'vision_heading',
                    'vision_description',
                    'vision_image_alt',
                    'mission_label',
                    'mission_heading',
                    'mission_description',
                    'mission_image_alt',
                    'values_heading',
                    'bring_heading',
                    'bring_image_alt',
                    'experience_heading',
                    'experience_paragraph_1',
                    'experience_paragraph_2',
                    'working_heading',
                    'accreditations_heading',
                    'social_heading',
                    'social_subheading',
                    'social_description',
                    'social_image_alt',
                    'social_button_text',
                    'social_button_url',
                    'social_closing_statement',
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
                if ($request->hasFile('hero_image')) {
                    $oldImages[] = $page->hero_image_path;
                    $page->hero_image_path = $newImages[] = AboutImage::upload($request->file('hero_image'));
                }
                if ($request->hasFile('vision_image')) {
                    $oldImages[] = $page->vision_image_path;
                    $page->vision_image_path = $newImages[] = AboutImage::upload($request->file('vision_image'));
                }
                if ($request->hasFile('mission_image')) {
                    $oldImages[] = $page->mission_image_path;
                    $page->mission_image_path = $newImages[] = AboutImage::upload($request->file('mission_image'));
                }
                if ($request->hasFile('bring_image')) {
                    $oldImages[] = $page->bring_image_path;
                    $page->bring_image_path = $newImages[] = AboutImage::upload($request->file('bring_image'));
                }
                if ($request->hasFile('social_image')) {
                    $oldImages[] = $page->social_image_path;
                    $page->social_image_path = $newImages[] = AboutImage::upload($request->file('social_image'));
                }
                if ($request->hasFile('og_image')) {
                    $oldImages[] = $seo->og_image_path;
                    $seo->og_image_path = $newImages[] = AboutImage::upload($request->file('og_image'));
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
                AboutImage::delete($path);
            }
            throw $exception;
        }

        foreach ($oldImages as $path) {
            AboutImage::delete($path);
        }

        return back()->with('success', 'About page content has been updated.');
    }
}
