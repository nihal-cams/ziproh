<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InsightPage;
use App\Models\PageSeo;
use App\Support\InsightsImage;
use App\Support\InsightsValidation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InsightsController extends Controller
{
    public function edit(): View
    {
        $page = InsightPage::where('page_key', 'insights')->with('seo')->firstOrFail();

        return view('admin.insights.edit', compact('page'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_accessible_label' => ['nullable', 'string', 'max:255'],
            'hero_image' => InsightsValidation::image(1920, 480, 200),
            'remove_hero_image' => ['nullable', 'boolean'],
            'intro_heading' => ['required', 'string', 'max:255'],
            'intro_description' => ['required', 'string', 'max:5000'],
            'filter_all_label' => ['required', 'string', 'max:255'],
            'empty_message' => ['required', 'string', 'max:255'],
            'read_more_label' => ['required', 'string', 'max:255'],
            'community_button_text' => ['required', 'string', 'max:255'],
            'community_button_url' => InsightsValidation::destination(),
            'cta_heading' => ['required', 'string', 'max:255'],
            'cta_description' => ['required', 'string', 'max:5000'],
            'cta_button_text' => ['required', 'string', 'max:255'],
            'cta_button_url' => InsightsValidation::destination(),
            'is_published' => ['nullable', 'boolean'],
        ] + InsightsValidation::seo(), InsightsValidation::messages());
        $uploads = new InsightsImage;
        try {
            DB::transaction(function () use ($request, $data, $uploads) {
                $page = InsightPage::where('page_key', 'insights')->lockForUpdate()->firstOrFail();
                $page->fill(Arr::except($data, array_merge(array_keys(InsightsValidation::seo()), ['hero_image', 'remove_hero_image'])));
                $page->is_published = $request->boolean('is_published');
                $uploads->replace($page, 'hero_image_path', $request->file('hero_image'), $request->boolean('remove_hero_image'));
                $page->save();
                $seo = PageSeo::firstOrNew(['page_key' => $page->page_key]);
                $seo->fill(Arr::only($data, InsightsValidation::SEO_FIELDS));
                $uploads->replace($seo, 'og_image_path', $request->file('og_image'), $request->boolean('remove_og_image'));
                $seo->save();
            });
        } catch (\Throwable $exception) {
            $uploads->rollback();
            throw $exception;
        }
        $uploads->commit();

        return back()->with('success', 'Insights page content and SEO updated.');
    }
}
