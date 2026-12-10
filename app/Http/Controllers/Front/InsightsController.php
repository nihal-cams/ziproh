<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\InsightArticle;
use App\Models\InsightCategory;
use App\Models\InsightPage;
use App\Models\InsightSlugRedirect;
use App\Models\PageSeo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InsightsController extends Controller
{
    public function index(): View
    {
        $page = InsightPage::where('page_key', 'insights')->where('is_published', true)->with('seo')->firstOrFail();
        $categories = InsightCategory::where('is_enabled', true)->orderBy('display_order')->orderBy('id')->get();
        $articles = $page->articles()->select([
            'id', 'insight_page_id', 'insight_category_id', 'slug', 'title', 'summary', 'image_path', 'image_alt', 'display_order',
        ])->where('is_enabled', true)->whereIn('insight_category_id', $categories->modelKeys())->with('category')->get();
        $seo = $page->seo;

        return view('front.insights.index', compact('page', 'articles', 'categories', 'seo'));
    }

    public function show(string $slug): View|RedirectResponse
    {
        $page = InsightPage::where('page_key', 'insights')->where('is_published', true)->firstOrFail();
        $article = InsightArticle::where('insight_page_id', $page->id)->where('slug', $slug)->where('is_enabled', true)->with(['category', 'seo'])->first();
        if (! $article) {
            $redirect = InsightSlugRedirect::where('slug', $slug)->with('article')->first();
            abort_unless($redirect?->article?->is_enabled && $redirect->article->insight_page_id === $page->id, 404);

            return to_route('insights.show', $redirect->article->slug, 301);
        }
        $seo = $article->seo ?? new PageSeo;
        $seo->canonical_url ??= '/insights/'.$article->slug;

        return view('front.insights.show', compact('page', 'article', 'seo'));
    }

    public function legacy(string $slug): RedirectResponse
    {
        $page = InsightPage::where('page_key', 'insights')->where('is_published', true)->firstOrFail();
        $article = InsightArticle::where('slug', $slug)->where('insight_page_id', $page->id)->first()
            ?? InsightSlugRedirect::where('slug', $slug)->first()?->article;
        abort_unless($article?->is_enabled && $article->insight_page_id === $page->id, 404);

        return to_route('insights.show', $article->slug, 301);
    }
}
