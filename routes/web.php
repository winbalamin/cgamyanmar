<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SeminarController;
use Illuminate\Support\Facades\Route;

/*
 |--------------------------------------------------------------------------
 | Public site
 |--------------------------------------------------------------------------
 */
Route::get('/', HomeController::class)->name('home');
Route::get('/about', AboutController::class)->name('about');
Route::get('/committee', CommitteeController::class)->name('committee');

Route::get('/seminars', [SeminarController::class, 'index'])->name('seminars.index');
Route::get('/seminars/{seminar}', [SeminarController::class, 'show'])->name('seminars.show');

Route::get('/news', [PostController::class, 'index'])->name('news.index');
Route::get('/news/{post:slug}', [PostController::class, 'show'])->name('news.show');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{gallery}', [GalleryController::class, 'show'])->name('gallery.show');

Route::get('/annual-report', [ReportController::class, 'index'])->name('reports.index');
Route::get('/annual-report/{report:year}', [ReportController::class, 'show'])->name('reports.show');

Route::get('/pages/{page:slug}', [PageController::class, 'show'])->name('pages.show');

Route::get('/membership', [MembershipController::class, 'index'])->name('membership.index');
Route::post('/membership', [MembershipController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('membership.store');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('contact.store');

Route::get('/language/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

/*
 |--------------------------------------------------------------------------
 | Admin
 |--------------------------------------------------------------------------
 */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware('admin')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', \App\Http\Controllers\Admin\DashboardController::class)->name('dashboard');

        Route::resource('seminars', \App\Http\Controllers\Admin\SeminarController::class)->except('show');
        Route::resource('posts', \App\Http\Controllers\Admin\PostController::class)->except('show');
        Route::resource('members', \App\Http\Controllers\Admin\MemberController::class)->except('show');
        Route::resource('galleries', \App\Http\Controllers\Admin\GalleryController::class)->except('show');
        Route::resource('pages', \App\Http\Controllers\Admin\PageController::class)->except('show');
        Route::resource('reports', \App\Http\Controllers\Admin\AnnualReportController::class)->except('show');
        Route::resource('milestones', \App\Http\Controllers\Admin\MilestoneController::class)->except('show');
        Route::delete('galleries/{gallery}/photos/{photo}', [\App\Http\Controllers\Admin\GalleryController::class, 'destroyPhoto'])
            ->name('galleries.photos.destroy');

        Route::get('applications', [\App\Http\Controllers\Admin\ApplicationController::class, 'index'])->name('applications.index');
        Route::put('applications/{application}', [\App\Http\Controllers\Admin\ApplicationController::class, 'update'])->name('applications.update');
        Route::delete('applications/{application}', [\App\Http\Controllers\Admin\ApplicationController::class, 'destroy'])->name('applications.destroy');

        Route::get('messages', [\App\Http\Controllers\Admin\MessageController::class, 'index'])->name('messages.index');
        Route::put('messages/{message}', [\App\Http\Controllers\Admin\MessageController::class, 'update'])->name('messages.update');
        Route::delete('messages/{message}', [\App\Http\Controllers\Admin\MessageController::class, 'destroy'])->name('messages.destroy');

        Route::get('settings', [\App\Http\Controllers\Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
