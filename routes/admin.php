<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ZiprohWayController;
use App\Http\Controllers\Admin\ZiprohWayFeelCardController;
use App\Http\Controllers\Admin\ZiprohWayJourneyStepController;
use App\Http\Controllers\Admin\RoadmapController;
use App\Http\Controllers\Admin\RoadmapStageController;
use App\Http\Controllers\Admin\RoadmapItemController;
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
});
