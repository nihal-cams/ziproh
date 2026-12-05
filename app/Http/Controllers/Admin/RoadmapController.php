<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageSeo;
use App\Models\RoadmapPage;
use App\Support\RoadmapImage;
use App\Support\WebDestination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoadmapController extends Controller
{
    public function edit(): View
    {
        $page = RoadmapPage::query()->where('page_key', 'our-roadmap')->with('seo')->firstOrFail();

        return view('admin.roadmap.edit', compact('page'));
    }

    public function update(Request $request): RedirectResponse
    {
        $page = RoadmapPage::query()->where('page_key', 'our-roadmap')->firstOrFail();
        $validated = $request->validate([
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_accessible_label' => ['nullable', 'string', 'max:255'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=1920,height=480', 'max:200'],
            'intro_link_text' => ['required', 'string', 'max:255'],
            'intro_link_url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }],
            'intro_heading' => ['required', 'string', 'max:255'],
            'intro_description' => ['required', 'string', 'max:5000'],
            'cta_heading' => ['required', 'string', 'max:255'],
            'cta_description' => ['required', 'string', 'max:2000'],
            'cta_button_text' => ['required', 'string', 'max:255'],
            'cta_button_url' => ['required', 'string', 'max:2048', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }],
            'is_published' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:170'],
            'meta_keywords' => ['nullable', 'string', 'max:2000'],
            'canonical_url' => ['nullable', 'string', 'max:255', function (string $attribute, mixed $value, \Closure $fail): void {
                if (! WebDestination::isValid($value)) {
                    $fail('Enter a local path beginning with / or a valid HTTP/HTTPS URL.');
                }
            }],
            'robots' => ['required', Rule::in(['index,follow', 'noindex,follow', 'index,nofollow', 'noindex,nofollow'])],
            'og_title' => ['nullable', 'string', 'max:70'],
            'og_description' => ['nullable', 'string', 'max:170'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:width=1200,height=630', 'max:200'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'remove_og_image' => ['nullable', 'boolean'],
        ], [
            'hero_image.image' => 'Choose a valid image for the hero.',
            'hero_image.dimensions' => 'The hero image must be exactly 1920 × 480 pixels.',
            'hero_image.max' => 'The hero image must be 200 KB or smaller.',
            'og_image.image' => 'Choose a valid image for the social preview.',
            'og_image.dimensions' => 'The social preview image must be exactly 1200 × 630 pixels.',
            'og_image.max' => 'The social preview image must be 200 KB or smaller.',
        ]);

        $oldHero = $page->hero_image_path;
        $oldOg = $page->seo?->og_image_path;
        $newHero = null;
        $newOg = null;
        try {
            DB::transaction(function () use ($request, $page, $validated, &$oldHero, &$oldOg, &$newHero, &$newOg) {
                RoadmapPage::whereKey($page->id)->lockForUpdate()->firstOrFail();
                $page->refresh()->load('seo');
                $oldHero = $page->hero_image_path;
                $oldOg = $page->seo?->og_image_path;
                if ($request->boolean('remove_hero_image') && $oldHero && str_starts_with($oldHero, 'uploads/roadmap/')) {
                    $page->hero_image_path = null;
                }
                if ($request->hasFile('hero_image')) {
                    $page->hero_image_path = $newHero = RoadmapImage::upload($request->file('hero_image'));
                }
                $page->fill(collect($validated)->except([
                    'hero_image', 'og_image', 'meta_title', 'meta_description', 'meta_keywords', 'canonical_url',
                    'robots', 'og_title', 'og_description', 'remove_hero_image', 'remove_og_image',
                ])->all());
                $page->is_published = $request->boolean('is_published');
                $page->save();

                $seo = PageSeo::firstOrNew(['page_key' => 'our-roadmap']);
                $seo->fill(collect($validated)->only([
                    'meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'robots', 'og_title', 'og_description',
                ])->all());
                if ($request->boolean('remove_og_image') && $oldOg && str_starts_with($oldOg, 'uploads/roadmap/')) {
                    $seo->og_image_path = null;
                }
                if ($request->hasFile('og_image')) {
                    $seo->og_image_path = $newOg = RoadmapImage::upload($request->file('og_image'));
                }
                $seo->save();
            });
        } catch (\Throwable $exception) {
            RoadmapImage::delete($newHero);
            RoadmapImage::delete($newOg);
            throw $exception;
        }

        if (($request->hasFile('hero_image') || $request->boolean('remove_hero_image')) && $oldHero !== $page->hero_image_path) {
            RoadmapImage::delete($oldHero);
        }
        if (($request->hasFile('og_image') || $request->boolean('remove_og_image')) && $oldOg !== $page->fresh()->seo?->og_image_path) {
            RoadmapImage::delete($oldOg);
        }

        return back()->with('success', 'Our Roadmap page content has been updated.');
    }
}
