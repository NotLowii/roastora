<?php

use App\Http\Controllers\Creator\ProjectController as CreatorProjectController;
use App\Http\Controllers\Creator\ProjectVersionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Reviewer\ReviewController;
use App\Http\Controllers\Reviewer\ReviewVoteController;
use App\Http\Controllers\Shared\FavoriteController;
use App\Http\Controllers\Shared\FollowController;
use App\Http\Controllers\Shared\ReportController;
use Illuminate\Support\Facades\Route;

/* Public Routes */
Route::view('/', 'welcome')->name('home');
Route::view('/about', 'welcome')->name('about');
Route::view('/community-guidelines', 'welcome')->name('community.guidelines');

/* Authenticated Shared Routes */
Route::middleware('auth')->group(function (): void {
    Route::view('/dashboard', 'dashboard')->middleware('verified')->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/projects/{project}/favorite', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/projects/{project}/favorite', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
    Route::post('/users/{user}/follow', [FollowController::class, 'store'])->name('follows.store');
    Route::delete('/users/{user}/follow', [FollowController::class, 'destroy'])->name('follows.destroy');
    Route::post('/reports/{type}/{id}', [ReportController::class, 'store'])
        ->whereIn('type', ['project', 'review', 'user'])
        ->whereNumber('id')
        ->name('reports.store');

    Route::post('/reviews/{review}/helpful', [ReviewVoteController::class, 'store'])->name('reviews.helpful.store');
    Route::delete('/reviews/{review}/helpful', [ReviewVoteController::class, 'destroy'])->name('reviews.helpful.destroy');
});

/* Creator Routes */
Route::middleware(['auth', 'role:creator,admin'])
    ->prefix('creator')
    ->name('creator.')
    ->scopeBindings()
    ->group(function (): void {
        Route::get('/projects', [CreatorProjectController::class, 'index'])->name('projects.index');
        Route::post('/projects', [CreatorProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/{project}', [CreatorProjectController::class, 'show'])->name('projects.show');
        Route::post('/projects/{project}/publish', [CreatorProjectController::class, 'publish'])->name('projects.publish');
        Route::post('/projects/{project}/archive', [CreatorProjectController::class, 'archive'])->name('projects.archive');
        Route::post('/projects/{project}/versions', [ProjectVersionController::class, 'store'])->name('projects.versions.store');
        Route::post('/projects/{project}/versions/{version}/set-current', [ProjectVersionController::class, 'setCurrent'])->name('projects.versions.set-current');
    });

/* Reviewer Routes */
Route::middleware(['auth', 'role:reviewer,creator,admin'])
    ->prefix('reviewer')
    ->name('reviewer.')
    ->group(function (): void {
        Route::post('/versions/{version}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    });

/* Guest Authentication Routes */
require __DIR__.'/auth.php';
