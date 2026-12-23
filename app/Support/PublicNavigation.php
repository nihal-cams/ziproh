<?php

namespace App\Support;

use App\Models\AdditionalPage;
use App\Rules\AdditionalPageSlug;
use Illuminate\Support\Facades\DB;

class PublicNavigation
{
    public const CACHE_KEY = 'navigation.public_pages';

    public function all(): array
    {
        $request = request();
        if (! $request->attributes->has(self::CACHE_KEY)) {
            $query = null;
            foreach ([
                'home_pages', 'about_pages', 'ziproh_way_pages', 'roadmap_pages', 'offer_pages',
                'service_pages', 'insight_pages', 'case_study_pages', 'contact_career_pages', 'legal_pages',
            ] as $table) {
                $pages = DB::table($table)->select('page_key', 'is_published');
                $query = $query ? $query->unionAll($pages) : $pages;
            }

            $publishedPages = array_fill_keys([
                'home', 'about', 'the-ziproh-way', 'our-roadmap', 'the-ziproh-offer',
                'quality-compliance', 'ziproh-academy', 'compliance-centre', 'digital-transformation',
                'insights', 'case-studies', 'contact', 'join-community', 'partner-with-ziproh',
                'careers', 'career-application', 'become-associate',
                'privacy-policy', 'terms-and-conditions', 'accessibility',
            ], false);
            $publishedPages = array_replace($publishedPages,
                $query->pluck('is_published', 'page_key')->map(fn ($value) => (bool) $value)->all());
            $additionalPages = AdditionalPage::orderBy('display_order')->orderBy('id')
                ->get(['id', 'page_key', 'name', 'slug', 'is_published'])
                ->reject(fn ($page) => AdditionalPageSlug::isReserved($page->slug));

            $destinations = [];
            foreach ($publishedPages as $key => $published) {
                $destinations[$key === 'home' ? '/' : '/'.$key] = $published;
            }
            foreach ($additionalPages as $page) {
                $destinations['/'.$page->slug] = (bool) $page->is_published;
            }

            $request->attributes->set(self::CACHE_KEY, [
                'publishedPages' => $publishedPages,
                'additionalFooterPages' => $additionalPages->where('is_published', true),
                'destinations' => $destinations,
            ]);
        }

        return $request->attributes->get(self::CACHE_KEY);
    }

    public function allowsDestination(?string $destination): bool
    {
        if (! $destination || str_starts_with($destination, '#')) {
            return true;
        }

        $url = parse_url($destination);
        $base = parse_url(url('/'));
        if ($url === false || (isset($url['host']) && (
            strcasecmp($url['host'], $base['host'] ?? '') !== 0
            || ($url['port'] ?? null) !== ($base['port'] ?? null)
        ))) {
            return true;
        }

        $path = '/'.ltrim($url['path'] ?? '/', '/');
        $basePath = rtrim($base['path'] ?? '', '/');
        if (isset($url['host']) && $basePath !== '' && ($path === $basePath || str_starts_with($path, $basePath.'/'))) {
            $path = substr($path, strlen($basePath)) ?: '/';
        }
        $path = rtrim($path, '/') ?: '/';
        $data = $this->all();

        return $data['destinations'][$path] ?? true;
    }
}
