<?php

use App\Modules\Admin\Http\Controllers\AboutSectionController;
use App\Modules\Admin\Http\Controllers\ContactSectionController;
use App\Modules\Admin\Http\Controllers\CtaSectionController;
use App\Modules\Admin\Http\Controllers\DashboardController;
use App\Modules\Admin\Http\Controllers\DirectionCardController;
use App\Modules\Admin\Http\Controllers\FocusAreaController;
use App\Modules\Admin\Http\Controllers\GalleryItemController;
use App\Modules\Admin\Http\Controllers\HeroSectionController;
use App\Modules\Admin\Http\Controllers\HeroSlideController;
use App\Modules\Admin\Http\Controllers\OwnerMessageController;
use App\Modules\Admin\Http\Controllers\NavigationItemController;
use App\Modules\Admin\Http\Controllers\SectionSettingsController;
use App\Modules\Admin\Http\Controllers\SiteSettingsController;
use App\Modules\Admin\Http\Controllers\StatisticController;
use App\Modules\Auth\Http\Controllers\AuthenticatedSessionController;
use App\Modules\Website\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Keep old/default login links working while the canonical admin login URL remains /admin/login.
Route::redirect('/login', '/admin/login')->name('legacy.login');

Route::get('/admin/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/admin/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
Route::post('/admin/session-expired', [AuthenticatedSessionController::class, 'expired'])->name('session.expired');

Route::post('/admin/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin', 'admin.idle'])->group(function (): void {
    Route::post('/session/heartbeat', [AuthenticatedSessionController::class, 'heartbeat'])->name('session.heartbeat');
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::post('/navigation-items/{navigation_item}/move', [NavigationItemController::class, 'move'])->name('navigation-items.move');
    Route::resource('navigation-items', NavigationItemController::class)->except('show');

    Route::get('/site-settings', [SiteSettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/site-settings', [SiteSettingsController::class, 'update'])->name('settings.update');
    Route::put('/section-settings/{section}', [SectionSettingsController::class, 'update'])
        ->whereIn('section', ['focus', 'direction', 'gallery'])
        ->name('section-settings.update');

    Route::put('/hero-content', [HeroSectionController::class, 'update'])->name('hero-content.update');
    Route::resource('hero-slides', HeroSlideController::class)->except('show');
    Route::resource('statistics', StatisticController::class)->except('show');

    Route::get('/about', [AboutSectionController::class, 'edit'])->name('about.edit');
    Route::put('/about', [AboutSectionController::class, 'update'])->name('about.update');

    Route::resource('focus-areas', FocusAreaController::class)->except('show');
    Route::resource('direction-cards', DirectionCardController::class)->except('show');

    Route::get('/owner-message', [OwnerMessageController::class, 'edit'])->name('owner-message.edit');
    Route::put('/owner-message', [OwnerMessageController::class, 'update'])->name('owner-message.update');

    Route::resource('gallery-items', GalleryItemController::class)->except('show');

    Route::get('/contact', [ContactSectionController::class, 'edit'])->name('contact.edit');
    Route::put('/contact', [ContactSectionController::class, 'update'])->name('contact.update');

    Route::get('/call-to-action', [CtaSectionController::class, 'edit'])->name('cta.edit');
    Route::put('/call-to-action', [CtaSectionController::class, 'update'])->name('cta.update');
});
