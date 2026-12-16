<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseStudyPage;
use App\Models\PageSeo;
use App\Support\CaseStudyImage;
use App\Support\OfferServiceValidation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CaseStudiesController extends Controller
{
    public function edit(): View
    {
        $page = CaseStudyPage::where('page_key', 'case-studies')->with('seo')->firstOrFail();

        return view('admin.case-studies.edit', compact('page'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_accessible_label' => ['nullable', 'string', 'max:255'],
            'hero_image' => OfferServiceValidation::configuredImage('case_hero'),
            'remove_hero_image' => ['nullable', 'boolean'],
            'intro_heading' => ['required', 'string', 'max:255'],
            'intro_description' => ['required', 'string', 'max:5000'],
            'expand_summary_label' => ['required', 'string', 'max:255'],
            'collapse_summary_label' => ['required', 'string', 'max:255'],
            'read_more_label' => ['required', 'string', 'max:255'],
            'cta_heading' => ['required', 'string', 'max:255'],
            'cta_description' => ['required', 'string', 'max:5000'],
            'cta_button_text' => ['required', 'string', 'max:255'],
            'cta_button_url' => OfferServiceValidation::destination(),
            'is_published' => ['nullable', 'boolean'],
        ] + OfferServiceValidation::seo());
        $uploads = new CaseStudyImage;
        try {
            DB::transaction(function () use ($request, $data, $uploads) {
                $page = CaseStudyPage::where('page_key', 'case-studies')->lockForUpdate()->firstOrFail();
                $page->fill(Arr::except($data, array_merge(array_keys(OfferServiceValidation::seo()), ['hero_image', 'remove_hero_image'])));
                $page->is_published = $request->boolean('is_published');
                $uploads->replace($page, 'hero_image_path', $request->file('hero_image'), $request->boolean('remove_hero_image'));
                $page->save();
                $seo = PageSeo::firstOrNew(['page_key' => $page->page_key]);
                $seo->fill(Arr::only($data, OfferServiceValidation::SEO_TEXT_FIELDS));
                $uploads->replace($seo, 'og_image_path', $request->file('og_image'), $request->boolean('remove_og_image'));
                $seo->save();
            });
        } catch (\Throwable $exception) {
            $uploads->rollback();
            throw $exception;
        }
        $uploads->commit();

        return back()->with('success', 'Case Studies page content and SEO updated.');
    }
}
