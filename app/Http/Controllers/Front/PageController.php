<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Models\OfferPage;
use App\Models\PageSeo;
use App\Models\RoadmapPage;
use App\Models\ServicePage;
use App\Models\Testimonial;
use App\Models\ZiprohWayPage;
use Illuminate\View\View;

class PageController extends Controller
{
    /** Map fixed public page keys to their Blade views. */
    private const PAGES = [
        'about' => 'front.pages.about',
        'the-ziproh-way' => 'front.pages.the-ziproh-way',
        'our-roadmap' => 'front.pages.our-roadmap',
        'the-ziproh-offer' => 'front.pages.the-ziproh-offer',
        'complete-provider-management' => 'front.services.complete-provider-management',
        'quality-compliance' => 'front.services.quality-compliance',
        'compliance-centre' => 'front.services.compliance-centre',
        'digital-transformation' => 'front.services.digital-transformation',
        'ziproh-academy' => 'front.services.ziproh-academy',
        'contact' => 'front.contact.index',
        'join-community' => 'front.contact.community',
        'partner-with-ziproh' => 'front.contact.partner',
        'careers' => 'front.careers.index',
        'join-us' => 'front.careers.join-us',
        'career-application' => 'front.careers.application',
        'become-associate' => 'front.careers.associate',
        'privacy-policy' => 'front.legal.privacy-policy',
        'terms-and-conditions' => 'front.legal.terms-and-conditions',
        'accessibility' => 'front.legal.accessibility',
    ];

    public function show(string $page): View
    {
        abort_unless(isset(self::PAGES[$page]), 404);

        if ($page === 'about') {
            $page = AboutPage::where('page_key', 'about')->with([
                'seo',
                'values' => fn ($query) => $query->where('is_enabled', true),
                'bringItems' => fn ($query) => $query->where('is_enabled', true),
                'workingPrinciples' => fn ($query) => $query->where('is_enabled', true),
                'accreditations' => fn ($query) => $query->where('is_enabled', true),
                'socialInitiatives' => fn ($query) => $query->where('is_enabled', true),
            ])->firstOrFail();
            abort_unless($page->is_published, 404);
            $seo = $page->seo;
            $testimonials = Testimonial::where('is_enabled', true)->orderBy('display_order')->orderBy('id')->get();

            return view('front.pages.about', compact('page', 'seo', 'testimonials'));
        }

        if ($page === 'the-ziproh-way') {
            $way = ZiprohWayPage::query()->where('page_key', $page)->with([
                'seo',
                'journeySteps' => fn ($query) => $query->where('is_enabled', true),
                'feelCards' => fn ($query) => $query->where('is_enabled', true),
            ])->first();
            abort_if($way && ! $way->is_published, 404);
            $seo = $way?->seo ?? PageSeo::where('page_key', $page)->first();

            return view(self::PAGES[$page], compact('way', 'seo'));
        }

        if ($page === 'our-roadmap') {
            $roadmap = RoadmapPage::where('page_key', $page)->with([
                'seo',
                'stages.items' => fn ($query) => $query->where('is_enabled', true),
            ])->firstOrFail();
            abort_unless($roadmap->is_published, 404);
            $seo = $roadmap->seo;

            return view(self::PAGES[$page], compact('roadmap', 'seo'));
        }

        if ($page === 'the-ziproh-offer' || array_key_exists($page, config('offer_services'))) {
            $model = $page === 'the-ziproh-offer' ? OfferPage::class : ServicePage::class;
            $relations = $page === 'the-ziproh-offer' ? ['seo', 'cards'] : [
                'seo', 'sections.items' => fn ($query) => $query->where('is_enabled', true),
            ];
            if ($page === 'ziproh-academy') {
                $relations['courses'] = fn ($query) => $query->where('is_enabled', true);
            }
            $cmsPage = $model::where('page_key', $page)->with($relations)->firstOrFail();
            abort_unless($cmsPage->is_published, 404);
            $seo = $cmsPage->seo;
            $sections = $page === 'the-ziproh-offer' ? collect() : $cmsPage->sections->keyBy('section_key');
            $offerCards = $page === 'the-ziproh-offer' ? $cmsPage->cards->keyBy('card_key') : collect();

            return view(self::PAGES[$page], compact('cmsPage', 'seo', 'sections', 'offerCards'));
        }

        return view(self::PAGES[$page]);
    }
}
