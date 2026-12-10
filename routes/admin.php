<?php

use App\Http\Controllers\Admin\AcademyCourseController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InsightArticleController;
use App\Http\Controllers\Admin\InsightCategoryController;
use App\Http\Controllers\Admin\InsightsController;
use App\Http\Controllers\Admin\OfferCardController;
use App\Http\Controllers\Admin\OfferController;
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

    Route::get('/insights', [InsightsController::class, 'edit'])->name('insights.edit');
    Route::put('/insights', [InsightsController::class, 'update'])->name('insights.update');
    Route::put('/insights/articles/reorder', [InsightArticleController::class, 'reorder'])->name('insights.articles.reorder');
    Route::resource('/insights/articles', InsightArticleController::class)->except('show')->names('insights.articles');
    Route::patch('/insights/articles/{article}/toggle', [InsightArticleController::class, 'toggle'])->name('insights.articles.toggle');
    Route::put('/insights/categories/reorder', [InsightCategoryController::class, 'reorder'])->name('insights.categories.reorder');
    Route::resource('/insights/categories', InsightCategoryController::class)->except('show')->names('insights.categories');
    Route::patch('/insights/categories/{category}/toggle', [InsightCategoryController::class, 'toggle'])->name('insights.categories.toggle');

});
