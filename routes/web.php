<?php

use App\Http\Controllers\Front\CaseStudyController;
use App\Http\Controllers\Front\HomeController;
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
Route::get('/contact', [PageController::class, 'show'])->defaults('page', 'contact')->name('contact.index');
Route::get('/join-community', [PageController::class, 'show'])->defaults('page', 'join-community')->name('contact.community');
Route::get('/partner-with-ziproh', [PageController::class, 'show'])->defaults('page', 'partner-with-ziproh')->name('contact.partner');
Route::get('/careers', [PageController::class, 'show'])->defaults('page', 'careers')->name('careers.index');
Route::get('/join-us', [PageController::class, 'show'])->defaults('page', 'join-us')->name('careers.join-us');
Route::get('/career-application', [PageController::class, 'show'])->defaults('page', 'career-application')->name('careers.application');
Route::get('/become-associate', [PageController::class, 'show'])->defaults('page', 'become-associate')->name('careers.associate');
Route::get('/privacy-policy', [PageController::class, 'show'])->defaults('page', 'privacy-policy')->name('legal.privacy-policy');
Route::get('/terms-and-conditions', [PageController::class, 'show'])->defaults('page', 'terms-and-conditions')->name('legal.terms');
Route::get('/accessibility', [PageController::class, 'show'])->defaults('page', 'accessibility')->name('legal.accessibility');

Route::get('/case-studies', [CaseStudyController::class, 'index'])->name('case-studies.index');
Route::get('/case-studies/{slug}', [CaseStudyController::class, 'show'])
    ->whereIn('slug', ['complex-care-growth', 'cqc-registration', 'inspection-readiness', 'safeguarding-assurance', 'service-turnaround'])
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
Route::redirect('/join-us.html', '/join-us', 301);
Route::redirect('/career-application.html', '/career-application', 301);
Route::redirect('/become-associate.html', '/become-associate', 301);
Route::redirect('/privacy-policy.html', '/privacy-policy', 301);
Route::redirect('/terms-and-conditions.html', '/terms-and-conditions', 301);
Route::redirect('/accessibility.html', '/accessibility', 301);
Route::redirect('/case-study-complex-care-growth.html', '/case-studies/complex-care-growth', 301);
Route::redirect('/case-study-cqc-registration.html', '/case-studies/cqc-registration', 301);
Route::redirect('/case-study-inspection-readiness.html', '/case-studies/inspection-readiness', 301);
Route::redirect('/case-study-safeguarding-assurance.html', '/case-studies/safeguarding-assurance', 301);
Route::redirect('/case-study-service-turnaround.html', '/case-studies/service-turnaround', 301);

Route::fallback(fn () => response()->view('front.404', [], 404));
