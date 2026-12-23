<?php

namespace App\Console\Commands;

use App\Models\AboutPage;
use App\Models\AdditionalPage;
use App\Models\CaseStudy;
use App\Models\CaseStudyPage;
use App\Models\ContactCareerPage;
use App\Models\HomePage;
use App\Models\InsightArticle;
use App\Models\InsightPage;
use App\Models\LegalPage;
use App\Models\OfferPage;
use App\Models\RoadmapPage;
use App\Models\ServicePage;
use App\Models\ZiprohWayPage;
use App\Rules\AdditionalPageSlug;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

#[Signature('sitemap:generate')]
#[Description('Generate the public ZIPROH XML sitemap')]
class GenerateSitemap extends Command
{
    public const FIXED_PAGES = [
        HomePage::class => ['home'],
        AboutPage::class => ['about'],
        ZiprohWayPage::class => ['the-ziproh-way'],
        RoadmapPage::class => ['our-roadmap'],
        OfferPage::class => ['the-ziproh-offer'],
        ServicePage::class => ['quality-compliance', 'ziproh-academy', 'compliance-centre', 'digital-transformation'],
        InsightPage::class => ['insights'],
        CaseStudyPage::class => ['case-studies'],
        ContactCareerPage::class => ['contact', 'join-community', 'partner-with-ziproh', 'careers', 'career-application', 'become-associate'],
        LegalPage::class => ['privacy-policy', 'terms-and-conditions', 'accessibility'],
    ];

    public function handle(): int
    {
        // Serialize reads and writes so an older build cannot overwrite a newer one.
        $lock = fopen(storage_path('framework/sitemap.lock'), 'c');
        try {
            if (! flock($lock, LOCK_EX)) {
                throw new RuntimeException('Could not lock the sitemap for generation.');
            }
            $sitemap = $this->build();
            File::replace(config('sitemap.output_path', public_path('sitemap.xml')), $sitemap->render());
        } finally {
            fclose($lock);
        }

        $this->info('Generated the ZIPROH sitemap with '.count($sitemap->getTags()).' URLs.');

        return self::SUCCESS;
    }

    private function build(): Sitemap
    {
        $pages = AdditionalPage::query()->where('is_published', true)
            ->selectRaw("page_key, slug, updated_at, 'additional' as kind");

        foreach (self::FIXED_PAGES as $model => $keys) {
            $pages->unionAll($model::query()->where('is_published', true)->whereIn('page_key', $keys)
                ->selectRaw("page_key, page_key as slug, updated_at, 'fixed' as kind"));
        }

        foreach (['insights' => InsightArticle::class, 'case-studies' => CaseStudy::class] as $prefix => $model) {
            $pages->unionAll($model::query()->where('is_enabled', true)
                ->whereHas('page', fn ($query) => $query->where('page_key', $prefix)->where('is_published', true))
                ->selectRaw('page_key, slug, updated_at, ? as kind', [$prefix]));
        }

        $rows = DB::query()->fromSub($pages, 'pages')
            ->leftJoin('page_seos as seo', 'seo.page_key', '=', 'pages.page_key')
            ->orderBy('pages.kind')->orderBy('pages.slug')
            ->get(['pages.*', 'seo.robots', 'seo.updated_at as seo_updated_at']);

        $sitemap = Sitemap::create();
        $base = rtrim(config('app.url'), '/');
        foreach ($rows as $row) {
            if (preg_match('/\b(noindex|none)\b/i', $row->robots ?? '')
                || ! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', $row->slug)
                || ($row->kind === 'additional' && AdditionalPageSlug::isReserved($row->slug))) {
                continue;
            }
            $path = match ($row->kind) {
                'fixed' => $row->slug === 'home' ? '/' : '/'.$row->slug,
                'additional' => '/'.$row->slug,
                default => '/'.$row->kind.'/'.$row->slug,
            };
            $url = Url::create($base.$path);
            if ($modified = max($row->updated_at, $row->seo_updated_at)) {
                $url->setLastModificationDate(Carbon::parse($modified));
            }
            $sitemap->add($url);
        }

        return $sitemap;
    }
}
