<?php

use App\Http\Controllers\Admin\ContactCareerPageController;
use App\Http\Controllers\Admin\ContactCareerItemController;
use App\Http\Controllers\Admin\SubmissionController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\HomeHeroSlideController;
use App\Http\Controllers\Admin\HomeProviderCardController;
use App\Http\Controllers\Admin\HomeClarityItemController;
use App\Http\Controllers\Admin\HomeSupportItemController;
use App\Http\Controllers\Admin\HomeOfferCardController;
use App\Http\Controllers\Admin\HomeCaseStudyController;
use App\Http\Controllers\Admin\AboutValueController;
use App\Http\Controllers\Admin\AboutBringItemController;
use App\Http\Controllers\Admin\AboutWorkingPrincipleController;
use App\Http\Controllers\Admin\AboutAccreditationController;
use App\Http\Controllers\Admin\AboutSocialInitiativeController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\AcademyCourseController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InsightArticleController;
use App\Http\Controllers\Admin\InsightCategoryController;
use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\Admin\CaseStudiesController;
use App\Http\Controllers\Admin\InsightsController;
use App\Http\Controllers\Admin\OfferCardController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\GeneralSettingController;
use App\Http\Controllers\Admin\LegalPageController;
use App\Http\Controllers\Admin\AdditionalPageController;
use App\Models\LegalPage;
use App\Http\Controllers\Admin\RoadmapController;
use App\Http\Controllers\Admin\RoadmapItemController;
use App\Http\Controllers\Admin\RoadmapStageController;
use App\Http\Controllers\Admin\ServicePageController;
use App\Http\Controllers\Admin\ServiceSectionController;
use App\Http\Controllers\Admin\ServiceSectionItemController;
use App\Http\Controllers\Admin\ZiprohWayController;
use App\Http\Controllers\Admin\ZiprohWayFeelCardController;
use App\Http\Controllers\Admin\ZiprohWayJourneyStepController;
use Illuminate\Support\Facades\Route;

// ✅ LOGIN ROUTES (no auth middleware)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

// ✅ PROTECTED ROUTES (auth middleware)
Route::middleware('auth')->group(function () {
    Route::get('/general-settings', [GeneralSettingController::class, 'edit'])->name('general-settings.edit');
    Route::put('/general-settings', [GeneralSettingController::class, 'update'])->name('general-settings.update');
    Route::put('/additional-pages/reorder', [AdditionalPageController::class, 'reorder'])->name('additional-pages.reorder');
    Route::patch('/additional-pages/{page}/toggle', [AdditionalPageController::class, 'toggle'])->whereNumber('page')->name('additional-pages.toggle');
    Route::resource('/additional-pages', AdditionalPageController::class)->parameters(['additional-pages' => 'page'])->except('show')->whereNumber('page')->names('additional-pages');
    Route::get('/{legalPageKey}', [LegalPageController::class, 'edit'])->whereIn('legalPageKey', array_keys(LegalPage::PAGES))->name('legal-pages.edit');
    Route::put('/{legalPageKey}', [LegalPageController::class, 'update'])->whereIn('legalPageKey', array_keys(LegalPage::PAGES))->name('legal-pages.update');
    $pageKeys = array_keys(config('contact_careers'));
    Route::get('/submissions/{type}', [SubmissionController::class, 'index'])->whereIn('type', $pageKeys)->name('submissions.index');
    Route::get('/submissions/{type}/{record}', [SubmissionController::class, 'show'])->whereIn('type', $pageKeys)->whereNumber('record')->name('submissions.show');
    Route::delete('/submissions/{type}/{record}', [SubmissionController::class, 'destroy'])->whereIn('type', $pageKeys)->whereNumber('record')->name('submissions.destroy');
    Route::prefix('{pageKey}')->where(['pageKey' => implode('|', $pageKeys)])->group(function () {
        Route::get('/', [ContactCareerPageController::class,'edit'])->name('contact-pages.edit');
        Route::put('/', [ContactCareerPageController::class,'update'])->name('contact-pages.update');
        Route::prefix('items')->controller(ContactCareerItemController::class)->name('contact-content.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'form')->name('create');
            Route::post('/', 'save')->name('store');
            Route::get('/{record}/edit', 'form')->whereNumber('record')->name('edit');
            Route::put('/{record}', 'save')->whereNumber('record')->name('update');
            Route::patch('/{record}/toggle', 'toggle')->whereNumber('record')->name('toggle');
            Route::delete('/{record}', 'destroy')->whereNumber('record')->name('destroy');
        });
    });

    Route::get('/home', [HomeController::class, 'edit'])->name('home.edit');
    Route::put('/home', [HomeController::class, 'update'])->name('home.update');
    Route::get('/about', [AboutController::class, 'edit'])->name('about.edit');
    Route::put('/about', [AboutController::class, 'update'])->name('about.update');
    Route::put('/home/slides/reorder', [HomeHeroSlideController::class, 'reorder'])->name('home.slides.reorder');
    Route::patch('/home/slides/{record}/toggle', [HomeHeroSlideController::class, 'toggle'])->name('home.slides.toggle');
    Route::resource('/home/slides', HomeHeroSlideController::class)->parameters(['slides' => 'record'])->except(['show'])->names('home.slides');
    Route::put('/home/provider-cards/reorder', [HomeProviderCardController::class, 'reorder'])->name('home.provider-cards.reorder');
    Route::patch('/home/provider-cards/{record}/toggle', [HomeProviderCardController::class, 'toggle'])->name('home.provider-cards.toggle');
    Route::resource('/home/provider-cards', HomeProviderCardController::class)->parameters(['provider-cards' => 'record'])->except(['show'])->names('home.provider-cards');
    Route::put('/home/clarity-items/reorder', [HomeClarityItemController::class, 'reorder'])->name('home.clarity-items.reorder');
    Route::patch('/home/clarity-items/{record}/toggle', [HomeClarityItemController::class, 'toggle'])->name('home.clarity-items.toggle');
    Route::resource('/home/clarity-items', HomeClarityItemController::class)->parameters(['clarity-items' => 'record'])->except(['show'])->names('home.clarity-items');
    Route::put('/home/support-items/reorder', [HomeSupportItemController::class, 'reorder'])->name('home.support-items.reorder');
    Route::patch('/home/support-items/{record}/toggle', [HomeSupportItemController::class, 'toggle'])->name('home.support-items.toggle');
    Route::resource('/home/support-items', HomeSupportItemController::class)->parameters(['support-items' => 'record'])->except(['show'])->names('home.support-items');
    Route::put('/home/offer-cards/reorder', [HomeOfferCardController::class, 'reorder'])->name('home.offer-cards.reorder');
    Route::patch('/home/offer-cards/{record}/toggle', [HomeOfferCardController::class, 'toggle'])->name('home.offer-cards.toggle');
    Route::resource('/home/offer-cards', HomeOfferCardController::class)->parameters(['offer-cards' => 'record'])->except(['show'])->names('home.offer-cards');
    Route::put('/home/case-studies/reorder', [HomeCaseStudyController::class, 'reorder'])->name('home.case-studies.reorder');
    Route::patch('/home/case-studies/{record}/toggle', [HomeCaseStudyController::class, 'toggle'])->name('home.case-studies.toggle');
    Route::resource('/home/case-studies', HomeCaseStudyController::class)->parameters(['case-studies' => 'record'])->except(['show'])->names('home.case-studies');
    Route::put('/about/values/reorder', [AboutValueController::class, 'reorder'])->name('about.values.reorder');
    Route::patch('/about/values/{record}/toggle', [AboutValueController::class, 'toggle'])->name('about.values.toggle');
    Route::resource('/about/values', AboutValueController::class)->parameters(['values' => 'record'])->except(['show'])->names('about.values');
    Route::put('/about/bring-items/reorder', [AboutBringItemController::class, 'reorder'])->name('about.bring-items.reorder');
    Route::patch('/about/bring-items/{record}/toggle', [AboutBringItemController::class, 'toggle'])->name('about.bring-items.toggle');
    Route::resource('/about/bring-items', AboutBringItemController::class)->parameters(['bring-items' => 'record'])->except(['show'])->names('about.bring-items');
    Route::put('/about/working-principles/reorder', [AboutWorkingPrincipleController::class, 'reorder'])->name('about.working-principles.reorder');
    Route::patch('/about/working-principles/{record}/toggle', [AboutWorkingPrincipleController::class, 'toggle'])->name('about.working-principles.toggle');
    Route::resource('/about/working-principles', AboutWorkingPrincipleController::class)->parameters(['working-principles' => 'record'])->except(['show'])->names('about.working-principles');
    Route::put('/about/accreditations/reorder', [AboutAccreditationController::class, 'reorder'])->name('about.accreditations.reorder');
    Route::patch('/about/accreditations/{record}/toggle', [AboutAccreditationController::class, 'toggle'])->name('about.accreditations.toggle');
    Route::resource('/about/accreditations', AboutAccreditationController::class)->parameters(['accreditations' => 'record'])->except(['show'])->names('about.accreditations');
    Route::put('/about/social-initiatives/reorder', [AboutSocialInitiativeController::class, 'reorder'])->name('about.social-initiatives.reorder');
    Route::patch('/about/social-initiatives/{record}/toggle', [AboutSocialInitiativeController::class, 'toggle'])->name('about.social-initiatives.toggle');
    Route::resource('/about/social-initiatives', AboutSocialInitiativeController::class)->parameters(['social-initiatives' => 'record'])->except(['show'])->names('about.social-initiatives');
    Route::put('/testimonials/reorder', [TestimonialController::class, 'reorder'])->name('testimonials.reorder');
    Route::patch('/testimonials/{record}/toggle', [TestimonialController::class, 'toggle'])->name('testimonials.toggle');
    Route::resource('/testimonials', TestimonialController::class)->parameters(['testimonials' => 'record'])->except(['show'])->names('testimonials');

    // Logout route
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/ziproh-way', [ZiprohWayController::class, 'edit'])->name('ziproh-way.edit');
    Route::put('/ziproh-way', [ZiprohWayController::class, 'update'])->name('ziproh-way.update');
    Route::put('/ziproh-way/steps/reorder', [ZiprohWayJourneyStepController::class, 'reorder'])->name('ziproh-way.steps.reorder');
    Route::put('/ziproh-way/cards/reorder', [ZiprohWayFeelCardController::class, 'reorder'])->name('ziproh-way.cards.reorder');
    Route::resource('/ziproh-way/steps', ZiprohWayJourneyStepController::class)
        ->parameters(['steps' => 'step'])->except(['show'])->names('ziproh-way.steps');
    Route::patch('/ziproh-way/steps/{step}/toggle', [ZiprohWayJourneyStepController::class, 'toggle'])->name('ziproh-way.steps.toggle');
    Route::resource('/ziproh-way/cards', ZiprohWayFeelCardController::class)
        ->parameters(['cards' => 'card'])->except(['show'])->names('ziproh-way.cards');
    Route::patch('/ziproh-way/cards/{card}/toggle', [ZiprohWayFeelCardController::class, 'toggle'])->name('ziproh-way.cards.toggle');
    Route::get('/roadmap', [RoadmapController::class, 'edit'])->name('roadmap.edit');
    Route::put('/roadmap', [RoadmapController::class, 'update'])->name('roadmap.update');
    Route::get('/roadmap/stages', [RoadmapStageController::class, 'index'])->name('roadmap.stages.index');
    Route::get('/roadmap/stages/{stage}/edit', [RoadmapStageController::class, 'edit'])->name('roadmap.stages.edit');
    Route::put('/roadmap/stages/{stage}', [RoadmapStageController::class, 'update'])->name('roadmap.stages.update');
    Route::put('/roadmap/items/reorder', [RoadmapItemController::class, 'reorder'])->name('roadmap.items.reorder');
    Route::resource('/roadmap/items', RoadmapItemController::class)
        ->parameters(['items' => 'item'])->except(['show'])->names('roadmap.items');
    Route::patch('/roadmap/items/{item}/toggle', [RoadmapItemController::class, 'toggle'])->name('roadmap.items.toggle');

    Route::get('/offer', [OfferController::class, 'edit'])->name('offer.edit');
    Route::put('/offer', [OfferController::class, 'update'])->name('offer.update');
    Route::get('/offer/cards', [OfferCardController::class, 'index'])->name('offer.cards.index');
    Route::get('/offer/cards/{card}/edit', [OfferCardController::class, 'edit'])->name('offer.cards.edit');
    Route::put('/offer/cards/{card}', [OfferCardController::class, 'update'])->name('offer.cards.update');

    Route::get('/services/{pageKey}', [ServicePageController::class, 'edit'])->name('services.edit');
    Route::put('/services/{pageKey}', [ServicePageController::class, 'update'])->name('services.update');
    Route::get('/services/{pageKey}/sections', [ServiceSectionController::class, 'index'])->name('services.sections.index');
    Route::get('/services/{pageKey}/sections/{section}/edit', [ServiceSectionController::class, 'edit'])->name('services.sections.edit');
    Route::put('/services/{pageKey}/sections/{section}', [ServiceSectionController::class, 'update'])->name('services.sections.update');

    Route::prefix('services/{pageKey}/sections/{section}/items')->name('services.items.')->controller(ServiceSectionItemController::class)->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('', 'store')->name('store');
        Route::put('/reorder', 'reorder')->name('reorder');
        Route::get('/{record}/edit', 'edit')->name('edit');
        Route::put('/{record}', 'update')->name('update');
        Route::delete('/{record}', 'destroy')->name('destroy');
        Route::patch('/{record}/toggle', 'toggle')->name('toggle');
    });

    Route::prefix('academy/courses')->name('academy.courses.')->controller(AcademyCourseController::class)->group(function () {
        Route::get('', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('', 'store')->name('store');
        Route::put('/reorder', 'reorder')->name('reorder');
        Route::get('/{record}/edit', 'edit')->name('edit');
        Route::put('/{record}', 'update')->name('update');
        Route::delete('/{record}', 'destroy')->name('destroy');
        Route::patch('/{record}/toggle', 'toggle')->name('toggle');
    });

    Route::get('/case-studies', [CaseStudiesController::class, 'edit'])->name('case-studies.edit');
    Route::put('/case-studies', [CaseStudiesController::class, 'update'])->name('case-studies.update');
    Route::put('/case-studies/studies/reorder', [CaseStudyController::class, 'reorder'])->name('case-studies.studies.reorder');
    Route::resource('/case-studies/studies', CaseStudyController::class)->except('show')->names('case-studies.studies');
    Route::patch('/case-studies/studies/{study}/toggle', [CaseStudyController::class, 'toggle'])->name('case-studies.studies.toggle');

    Route::get('/insights', [InsightsController::class, 'edit'])->name('insights.edit');
    Route::put('/insights', [InsightsController::class, 'update'])->name('insights.update');
    Route::put('/insights/articles/reorder', [InsightArticleController::class, 'reorder'])->name('insights.articles.reorder');
    Route::resource('/insights/articles', InsightArticleController::class)->except('show')->names('insights.articles');
    Route::patch('/insights/articles/{article}/toggle', [InsightArticleController::class, 'toggle'])->name('insights.articles.toggle');
    Route::put('/insights/categories/reorder', [InsightCategoryController::class, 'reorder'])->name('insights.categories.reorder');
    Route::resource('/insights/categories', InsightCategoryController::class)->except('show')->names('insights.categories');
    Route::patch('/insights/categories/{category}/toggle', [InsightCategoryController::class, 'toggle'])->name('insights.categories.toggle');

});
