<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\CaseStudy;
use App\Models\CaseStudyPage;
use App\Models\CaseStudySlugRedirect;
use App\Models\PageSeo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public function index(): View
    {
        $page = CaseStudyPage::where('page_key', 'case-studies')->where('is_published', true)->with('seo')->firstOrFail();
        $studies = $page->studies()->where('is_enabled', true)->get([
            'id', 'slug', 'listing_anchor', 'title', 'category_label', 'summary', 'image_path', 'image_alt', 'highlights',
        ]);
        $seo = $page->seo ?? new PageSeo;
        $seo->canonical_url ??= '/case-studies';

        return view('front.case-studies.index', compact('page', 'studies', 'seo'));
    }

    public function show(string $slug): View|RedirectResponse
    {
        $page = CaseStudyPage::where('page_key', 'case-studies')->where('is_published', true)->firstOrFail();
        $study = CaseStudy::where('case_study_page_id', $page->id)->where('slug', $slug)->where('is_enabled', true)->with('seo')->first();
        if (! $study) {
            $redirect = CaseStudySlugRedirect::where('slug', $slug)->with('study')->first();
            abort_unless($redirect?->study?->is_enabled && $redirect->study->case_study_page_id === $page->id, 404);

            return to_route('case-studies.show', $redirect->study->slug, 301);
        }
        $seo = $study->seo ?? new PageSeo;
        $seo->canonical_url ??= '/case-studies/'.$study->slug;

        return view('front.case-studies.show', compact('page', 'study', 'seo'));
    }

    public function legacy(string $slug): RedirectResponse
    {
        $page = CaseStudyPage::where('page_key', 'case-studies')->where('is_published', true)->firstOrFail();
        $study = CaseStudy::where('slug', $slug)->where('case_study_page_id', $page->id)->first()
            ?? CaseStudySlugRedirect::where('slug', $slug)->first()?->study;
        abort_unless($study?->is_enabled && $study->case_study_page_id === $page->id, 404);

        return to_route('case-studies.show', $study->slug, 301);
    }
}
