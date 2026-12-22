<?php

use App\Http\Controllers\Front\CaseStudyController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\AdditionalPageController;
use App\Http\Controllers\Front\ContactCareerController;
use App\Http\Controllers\Front\SubmissionController;
use App\Http\Controllers\Front\InsightsController;
use App\Http\Controllers\Front\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home.index');

Route::get('/about', [PageController::class, 'show'])->defaults('page', 'about')->name('about.index');
Route::get('/the-ziproh-way', [PageController::class, 'show'])->defaults('page', 'the-ziproh-way')->name('way.index');
Route::get('/our-roadmap', [PageController::class, 'show'])->defaults('page', 'our-roadmap')->name('roadmap.index');
Route::get('/the-ziproh-offer', [PageController::class, 'show'])->defaults('page', 'the-ziproh-offer')->name('the-ziproh-offer.index');
Route::get('/complete-provider-management', [PageController::class, 'show'])->defaults('page', 'complete-provider-management')->name('services.complete-provider-management');
Route::get('/quality-compliance', [PageController::class, 'show'])->defaults('page', 'quality-compliance')->name('services.quality-compliance');
Route::get('/compliance-centre', [PageController::class, 'show'])->defaults('page', 'compliance-centre')->name('services.compliance-centre');
Route::get('/digital-transformation', [PageController::class, 'show'])->defaults('page', 'digital-transformation')->name('services.digital-transformation');
Route::get('/ziproh-academy', [PageController::class, 'show'])->defaults('page', 'ziproh-academy')->name('services.academy');
Route::get('/contact', [ContactCareerController::class, 'show'])->defaults('pageKey', 'contact')->name('contact.index');
Route::post('/contact', [SubmissionController::class, 'contact'])->middleware('throttle:public-submissions')->name('contact.index.submit');
Route::get('/join-community', [ContactCareerController::class, 'show'])->defaults('pageKey', 'join-community')->name('contact.community');
Route::post('/join-community', [SubmissionController::class, 'community'])->middleware('throttle:public-submissions')->name('contact.community.submit');
Route::get('/partner-with-ziproh', [ContactCareerController::class, 'show'])->defaults('pageKey', 'partner-with-ziproh')->name('contact.partner');
Route::post('/partner-with-ziproh', [SubmissionController::class, 'partnership'])->middleware('throttle:public-submissions')->name('contact.partner.submit');
Route::get('/careers', [ContactCareerController::class, 'show'])->defaults('pageKey', 'careers')->name('careers.index');
Route::get('/career-application', [ContactCareerController::class, 'show'])->defaults('pageKey', 'career-application')->name('careers.application');
Route::post('/career-application', [SubmissionController::class, 'careerApplication'])->middleware('throttle:public-submissions')->name('careers.application.submit');
Route::get('/become-associate', [ContactCareerController::class, 'show'])->defaults('pageKey', 'become-associate')->name('careers.associate');
Route::post('/become-associate', [SubmissionController::class, 'associate'])->middleware('throttle:public-submissions')->name('careers.associate.submit');
Route::get('/privacy-policy', [PageController::class, 'show'])->defaults('page', 'privacy-policy')->name('legal.privacy-policy');
Route::get('/terms-and-conditions', [PageController::class, 'show'])->defaults('page', 'terms-and-conditions')->name('legal.terms');
Route::get('/accessibility', [PageController::class, 'show'])->defaults('page', 'accessibility')->name('legal.accessibility');

Route::get('/case-studies', [CaseStudyController::class, 'index'])->name('case-studies.index');
Route::get('/case-studies/{slug}', [CaseStudyController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('case-studies.show');

Route::get('/insights', [InsightsController::class, 'index'])->name('insights.index');
Route::get('/insights/{slug}', [InsightsController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')
    ->name('insights.show');

Route::redirect('/index.html', '/', 301);
Route::redirect('/case-studies.html', '/case-studies', 301);
Route::redirect('/insights.html', '/insights', 301);
Route::get('/insight-{slug}.html', [InsightsController::class, 'legacy'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('insights.legacy');
Route::redirect('/about.html', '/about', 301);
Route::redirect('/the-ziproh-way.html', '/the-ziproh-way', 301);
Route::redirect('/our-roadmap.html', '/our-roadmap', 301);
Route::redirect('/the-ziproh-offer.html', '/the-ziproh-offer', 301);
Route::redirect('/complete-provider-management.html', '/complete-provider-management', 301);
Route::redirect('/quality-compliance.html', '/quality-compliance', 301);
Route::redirect('/compliance-centre.html', '/compliance-centre', 301);
Route::redirect('/digital-transformation.html', '/digital-transformation', 301);
Route::redirect('/ziproh-academy.html', '/ziproh-academy', 301);
Route::redirect('/contact.html', '/contact', 301);
Route::redirect('/join-community.html', '/join-community', 301);
Route::redirect('/partner-with-ziproh.html', '/partner-with-ziproh', 301);
Route::redirect('/careers.html', '/careers', 301);
Route::redirect('/career-application.html', '/career-application', 301);
Route::redirect('/become-associate.html', '/become-associate', 301);
Route::redirect('/privacy-policy.html', '/privacy-policy', 301);
Route::redirect('/terms-and-conditions.html', '/terms-and-conditions', 301);
Route::redirect('/accessibility.html', '/accessibility', 301);
Route::get('/case-study-{slug}.html', [CaseStudyController::class, 'legacy'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('case-studies.legacy');

Route::get('/{additionalPageSlug}', [AdditionalPageController::class, 'show'])
    ->where('additionalPageSlug', '(?!admin(?:/|$))[a-z0-9]+(?:-[a-z0-9]+)*')->name('additional-pages.show');

Route::fallback(fn () => response()->view('front.404', [], 404));
