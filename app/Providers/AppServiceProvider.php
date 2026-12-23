<?php

namespace App\Providers;

use App\Console\Commands\GenerateSitemap;
use App\Mail\AuthenticatedSmtpTransport;
use App\Models\AdditionalPage;
use App\Models\CaseStudy;
use App\Models\InsightArticle;
use App\Models\PageSeo;
use App\Observers\SitemapObserver;
use App\Support\PublicNavigation;
use App\Support\WebsiteSettings;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(WebsiteSettings::class);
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

        Mail::extend('authenticated-smtp', function (array $config) {
            $transport = new AuthenticatedSmtpTransport($config['host'], (int) $config['port'], false);
            $transport->setAutoTls(true)->setRequireTls(true);
            $transport->setUsername((string) $config['username'])->setPassword((string) $config['password']);
            $transport->getStream()->setTimeout($config['timeout'] ?? 30);
            if (! empty($config['local_domain'])) {
                $transport->setLocalDomain($config['local_domain']);
            }
            return $transport;
        });

        RateLimiter::for('public-submissions', function (Request $request) {
            $route = $request->route()->getName();
            $email = $request->input('email');
            $emailHash = hash('sha256', is_string($email) ? strtolower(trim($email)) : '');
            $ip = $request->ip();

            return [
                Limit::perMinute(config('public_submissions.ip.minute'))->by($route.':ip:'.$ip),
                Limit::perMinute(config('public_submissions.email.minute'))->by($route.':email:'.$emailHash),
                Limit::perHour(config('public_submissions.ip.hour'))->by($route.':ip-hour:'.$ip),
                Limit::perDay(config('public_submissions.ip.day'))->by($route.':ip-day:'.$ip),
                Limit::perHour(config('public_submissions.email.hour'))->by($route.':email-hour:'.$emailHash),
                Limit::perDay(config('public_submissions.email.day'))->by($route.':email-day:'.$emailHash),
            ];
        });

        View::composer(['layouts.front', 'partials.front.header', 'partials.front.footer', 'layouts.admin', 'layouts.app'], function ($view) {
            $view->with('websiteSettings', app(WebsiteSettings::class)->all());
        });

        View::composer(['partials.front.header', 'partials.front.navigation', 'partials.front.footer'], function ($view) {
            $navigation = app(PublicNavigation::class);
            $view->with($navigation->all());
            $view->with('publicNavigation', $navigation);
        });
    }
}
