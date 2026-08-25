<?php

use App\Http\Controllers\DashboardController;

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\WelcomeController;

use App\Http\Controllers\Creator\ProjectController as CreatorProjectController;
use App\Http\Controllers\Creator\ProjectVersionController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Reviewer\ReviewController;
use App\Http\Controllers\Reviewer\ReviewVoteController;
use App\Http\Controllers\Reviewer\ReviewCommentController;

use App\Http\Controllers\Shared\FavoriteController;
use App\Http\Controllers\Shared\FollowController;
use App\Http\Controllers\Shared\ReportController;

use Illuminate\Support\Facades\Route;

/* Public Routes */

Route::get('/', [WelcomeController::class, 'index'])
    ->name('home');

Route::get('/explore', [ExploreController::class, 'index'])
    ->name('explore');

Route::view('/about', 'about')
    ->name('about');

Route::view('/community-guidelines', 'community-guidelines')
    ->name('community.guidelines');

Route::get('/projects/{project}', [ProjectController::class, 'show'])
    ->name('project.public');


    
Route::view('/about', 'about')->name('about');

Route::view('/community-guidelines', 'community-guidelines')
    ->name('community.guidelines');



/* Authenticated Shared Routes */
Route::middleware('auth')->group(function (): void {

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('verified')
    ->name('dashboard');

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
Route::middleware('auth')
    ->prefix('creator')
    ->name('creator.')
    ->scopeBindings()
    ->group(function (): void {

        Route::get('/projects', [CreatorProjectController::class, 'index'])
            ->name('projects.index');

        Route::get('/projects/create', [CreatorProjectController::class, 'create'])
            ->name('projects.create');

        Route::post('/projects', [CreatorProjectController::class, 'store'])
            ->name('projects.store');

        Route::get('/projects/{project}', [CreatorProjectController::class, 'show'])
            ->name('projects.show');

        Route::get('/projects/{project}/edit', [CreatorProjectController::class, 'edit'])
            ->name('projects.edit');

        Route::patch('/projects/{project}', [CreatorProjectController::class, 'update'])
            ->name('projects.update');

        Route::post('/projects/{project}/publish', [CreatorProjectController::class, 'publish'])
            ->name('projects.publish');

        Route::post('/projects/{project}/archive', [CreatorProjectController::class, 'archive'])
            ->name('projects.archive');

        Route::post('/projects/{project}/versions', [ProjectVersionController::class, 'store'])
            ->name('projects.versions.store');

        Route::post(
            '/projects/{project}/versions/{version}/set-current',
            [ProjectVersionController::class, 'setCurrent']
        )->name('projects.versions.set-current');
    });


/* Reviewer Routes */
Route::middleware('auth')
    ->prefix('reviewer')
    ->name('reviewer.')
    ->group(function (): void {

        Route::post(
            '/versions/{version}/reviews',
            [ReviewController::class, 'store']
        )->name('reviews.store');

        Route::post(
            '/reviews/{review}/comments',
            [ReviewCommentController::class, 'store']
        )->name('reviews.comments.store');

        Route::delete(
            '/review-comments/{comment}',
            [ReviewCommentController::class, 'destroy']
        )->name('review-comments.destroy');
    });


/* Administrator Routes */
/* Administrator Routes */
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */

        Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])
            ->name('users.index');

        Route::patch('/users/{user}/role', [\App\Http\Controllers\Admin\UserController::class, 'updateRole'])
            ->name('users.role');

        Route::delete('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])
            ->name('users.destroy');

        /*
        |--------------------------------------------------------------------------
        | Projects
        |--------------------------------------------------------------------------
        */

        Route::get('/projects', [\App\Http\Controllers\Admin\ProjectController::class, 'index'])
            ->name('projects.index');

        Route::patch('/projects/{project}/status', [\App\Http\Controllers\Admin\ProjectController::class, 'updateStatus'])
            ->name('projects.status');

        Route::delete('/projects/{project}', [\App\Http\Controllers\Admin\ProjectController::class, 'destroy'])
            ->name('projects.destroy');

        /*
        |--------------------------------------------------------------------------
        | Reviews
        |--------------------------------------------------------------------------
        */

        Route::get('/reviews', [\App\Http\Controllers\Admin\ReviewController::class, 'index'])
            ->name('reviews.index');

        Route::delete('/reviews/{review}', [\App\Http\Controllers\Admin\ReviewController::class, 'destroy'])
            ->name('reviews.destroy');

        
        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */

        Route::get('/categories', [AdminCategoryController::class, 'index'])
            ->name('categories.index');

        Route::post('/categories', [AdminCategoryController::class, 'store'])
            ->name('categories.store');

        Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])
            ->name('categories.destroy');

        /*
        |--------------------------------------------------------------------------
        | Reports
        |--------------------------------------------------------------------------
        */

        Route::get('/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])
            ->name('reports.index');

        Route::patch('/reports/{report}/status', [\App\Http\Controllers\Admin\ReportController::class, 'updateStatus'])
            ->name('reports.status');

        Route::delete('/reports/{report}', [\App\Http\Controllers\Admin\ReportController::class, 'destroy'])
            ->name('reports.destroy');
    });

/* Guest Authentication Routes */
require __DIR__.'/auth.php';
