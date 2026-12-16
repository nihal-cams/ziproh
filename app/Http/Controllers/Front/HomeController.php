<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\CaseStudyPage;
use App\Models\HomePage;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $page = HomePage::where('page_key', 'home')->with([
            'seo',
            'heroSlides' => fn ($query) => $query->where('is_enabled', true),
            'providerCards' => fn ($query) => $query->where('is_enabled', true),
            'clarityItems' => fn ($query) => $query->where('is_enabled', true),
            'supportItems' => fn ($query) => $query->where('is_enabled', true),
            'offerCards' => fn ($query) => $query->where('is_enabled', true),
            'caseStudies' => fn ($query) => $query->where('is_enabled', true)
                ->withWhereHas('study', fn ($study) => $study->where('is_enabled', true)),
        ])->firstOrFail();
        abort_unless($page->is_published, 404);
        $seo = $page->seo;
        $testimonials = Testimonial::where('is_enabled', true)->orderBy('display_order')->orderBy('id')->get();

        $showCaseStudies = CaseStudyPage::where('page_key', 'case-studies')->where('is_published', true)->exists();

        return view('front.home', compact('page', 'seo', 'testimonials', 'showCaseStudies'));
    }
}
