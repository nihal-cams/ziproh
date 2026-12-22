<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\AdditionalPage;
use App\Rules\AdditionalPageSlug;
use Illuminate\Http\Response;
use Illuminate\View\View;

class AdditionalPageController extends Controller
{
    public function show(string $additionalPageSlug): View|Response
    {
        if (AdditionalPageSlug::isReserved($additionalPageSlug)) {
            return response()->view('front.404', [], 404);
        }
        $page = AdditionalPage::where('slug', $additionalPageSlug)->where('is_published', true)->with('seo')->first();
        if (! $page) {
            return response()->view('front.404', [], 404);
        }
        $seo = $page->seo;

        return view('front.additional-pages.show', compact('page', 'seo'));
    }
}
