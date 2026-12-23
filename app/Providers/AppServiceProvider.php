<?php

namespace App\Providers;

use App\Console\Commands\GenerateSitemap;
use App\Models\AdditionalPage;
use App\Models\CaseStudy;
use App\Models\InsightArticle;
use App\Models\PageSeo;
use App\Observers\SitemapObserver;
use App\Models\CookiePreferencePage;
use App\Models\Footer;
use App\Models\Seo;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(\App\Support\WebsiteSettings::class);
        $this->app->scoped(SitemapObserver::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([...array_keys(GenerateSitemap::FIXED_PAGES), AdditionalPage::class, InsightArticle::class, CaseStudy::class, PageSeo::class] as $model) {
            $model::observe(SitemapObserver::class);
        }
        $this->app->terminating(function () {
            if ($this->app->resolved(SitemapObserver::class)) {
                $this->app->make(SitemapObserver::class)->generateIfPending();
            }
        });

        \Illuminate\Support\Facades\Mail::extend('authenticated-smtp', function (array $config) {
            $transport = new \App\Mail\AuthenticatedSmtpTransport($config['host'], (int) $config['port'], false);
            $transport->setAutoTls(true)->setRequireTls(true);
            $transport->setUsername((string) $config['username'])->setPassword((string) $config['password']);
            $transport->getStream()->setTimeout($config['timeout'] ?? 30);
            if (! empty($config['local_domain'])) {
                $transport->setLocalDomain($config['local_domain']);
            }
            return $transport;
        });

        \Illuminate\Support\Facades\RateLimiter::for('public-submissions', function (\Illuminate\Http\Request $request) {
            $route = $request->route()->getName();
            $email = $request->input('email');
            return [
                \Illuminate\Cache\RateLimiting\Limit::perMinute(config('public_submissions.ip.minute'))->by($route.':ip:'.$request->ip()),
                \Illuminate\Cache\RateLimiting\Limit::perMinute(config('public_submissions.email.minute'))->by($route.':email:'.hash('sha256', is_string($email) ? strtolower(trim($email)) : '')),
                \Illuminate\Cache\RateLimiting\Limit::perHour(config('public_submissions.ip.hour'))->by($route.':ip-hour:'.$request->ip()),
                \Illuminate\Cache\RateLimiting\Limit::perDay(config('public_submissions.ip.day'))->by($route.':ip-day:'.$request->ip()),
                \Illuminate\Cache\RateLimiting\Limit::perHour(config('public_submissions.email.hour'))->by($route.':email-hour:'.hash('sha256', is_string($email) ? strtolower(trim($email)) : '')),
                \Illuminate\Cache\RateLimiting\Limit::perDay(config('public_submissions.email.day'))->by($route.':email-day:'.hash('sha256', is_string($email) ? strtolower(trim($email)) : '')),
            ];
        });

        View::composer(['layouts.front', 'partials.front.header', 'partials.front.footer', 'layouts.admin', 'layouts.app'], function ($view) {
            $view->with('websiteSettings', app(\App\Support\WebsiteSettings::class)->all());
        });

        View::composer(['partials.front.header', 'partials.front.navigation', 'partials.front.footer'], function ($view) {
            $navigation = app(\App\Support\PublicNavigation::class);
            $view->with($navigation->all());
            $view->with('publicNavigation', $navigation);
        });

        View::composer('includes.website.footer', function ($view) {

            $cookiePage = CookiePreferencePage::where('published', 1)->first();
            $footerRecords = Footer::query()
                ->where('published', true)
                ->orderBy('display_order')
                ->get()
                ->groupBy(fn($item) => $item->section . '_' . (int) $item->is_link);

            $companyblurb = $footerRecords->get('1_0')?->first();

            $companyIntro = $footerRecords->get('2_0')?->first();
            $companyLinks = $footerRecords->get('2_1', collect());

            $london = $footerRecords->get('3_0')?->first();
            $accra = $footerRecords->get('4_0')?->first();

            $connectIntro = $footerRecords->get('5_0')?->first();
            $connectLinks = $footerRecords->get('5_1', collect());

            $legalIntro = $footerRecords->get('6_0')?->first();
            $legalLinks = $footerRecords->get('6_1', collect());

            $newsletter = $footerRecords->get('7_0')?->first();

            $copyright = $footerRecords->get('8_0')?->first();

            $view->with([
                'cookiePage' => $cookiePage,
                'companyblurb' => $companyblurb,
                'companyIntro' => $companyIntro,
                'companyLinks' => $companyLinks,
                'london' => $london,
                'accra' => $accra,
                'connectIntro' => $connectIntro,
                'connectLinks' => $connectLinks,
                'legalIntro' => $legalIntro,
                'legalLinks' => $legalLinks,
                'newsletter' => $newsletter,
                'copyright' => $copyright,
            ]);
        });

        View::composer('layouts.appweb', function ($view) {
            $path = '/' . ltrim(request()->path(), '/');

            if ($path === '/.') {
                $path = '/';
            }

            $seo = Seo::where('page_url', $path)->first();

            $view->with('seo', $seo);
        });
    }
}
