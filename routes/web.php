<?php

use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\AdminPageController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PolicyController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Public Website Routes (Blade SSR)
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/policy', [PageController::class, 'policy'])->name('policy');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

// Legacy .html Redirects for backward compatibility
Route::redirect('/index.html', '/', 301);
Route::redirect('/about.html', '/about', 301);
Route::redirect('/services.html', '/services', 301);
Route::redirect('/faq.html', '/faq', 301);
Route::redirect('/policy.html', '/policy', 301);
Route::redirect('/contact.html', '/contact', 301);

// Admin Authentication (Inertia + Session Auth)
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.store');
});

// Admin Panel Routes (Inertia.js + Vue 3, Zero API)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Settings & Navigation
    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/navigation', [SettingController::class, 'storeNavigation'])->name('navigation.store');
    Route::put('/navigation/{item}', [SettingController::class, 'updateNavigation'])->name('navigation.update');
    Route::delete('/navigation/{item}', [SettingController::class, 'destroyNavigation'])->name('navigation.destroy');

    // Page Editors (home, about, services, faq, policy, contact)
    Route::get('/pages/{slug}', [AdminPageController::class, 'edit'])
        ->whereIn('slug', ['home', 'about', 'services', 'faq', 'policy', 'contact'])
        ->name('pages.edit');
    Route::put('/pages/{slug}', [AdminPageController::class, 'update'])
        ->whereIn('slug', ['home', 'about', 'services', 'faq', 'policy', 'contact'])
        ->name('pages.update');

    // Home Gallery CRUD
    Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::put('/gallery/{item}', [GalleryController::class, 'update'])->name('gallery.update');
    Route::delete('/gallery/{item}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

    // About Spreads & Pillars CRUD
    Route::post('/about/spreads', [AboutController::class, 'storeSpread'])->name('about.spreads.store');
    Route::put('/about/spreads/{spread}', [AboutController::class, 'updateSpread'])->name('about.spreads.update');
    Route::delete('/about/spreads/{spread}', [AboutController::class, 'destroySpread'])->name('about.spreads.destroy');
    Route::post('/about/pillars', [AboutController::class, 'storePillar'])->name('about.pillars.store');
    Route::put('/about/pillars/{pillar}', [AboutController::class, 'updatePillar'])->name('about.pillars.update');
    Route::delete('/about/pillars/{pillar}', [AboutController::class, 'destroyPillar'])->name('about.pillars.destroy');

    // Services Menu Images, Categories & Items CRUD
    Route::post('/services/menu-images', [ServiceController::class, 'storeMenuImage'])->name('services.menu-images.store');
    Route::put('/services/menu-images/{image}', [ServiceController::class, 'updateMenuImage'])->name('services.menu-images.update');
    Route::delete('/services/menu-images/{image}', [ServiceController::class, 'destroyMenuImage'])->name('services.menu-images.destroy');
    Route::post('/services/categories', [ServiceController::class, 'storeCategory'])->name('services.categories.store');
    Route::put('/services/categories/{category}', [ServiceController::class, 'updateCategory'])->name('services.categories.update');
    Route::delete('/services/categories/{category}', [ServiceController::class, 'destroyCategory'])->name('services.categories.destroy');
    Route::post('/services/items', [ServiceController::class, 'storeService'])->name('services.items.store');
    Route::put('/services/items/{service}', [ServiceController::class, 'updateService'])->name('services.items.update');
    Route::delete('/services/items/{service}', [ServiceController::class, 'destroyService'])->name('services.items.destroy');

    // FAQs CRUD
    Route::post('/faqs', [FaqController::class, 'store'])->name('faqs.store');
    Route::put('/faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
    Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');

    // Policies CRUD
    Route::post('/policies', [PolicyController::class, 'store'])->name('policies.store');
    Route::put('/policies/{policy}', [PolicyController::class, 'update'])->name('policies.update');
    Route::delete('/policies/{policy}', [PolicyController::class, 'destroy'])->name('policies.destroy');

    // Contact Inbox
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::patch('/messages/{message}', [MessageController::class, 'update'])->name('messages.update');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

    // Media Library (Storage)
    Route::get('/media', [MediaController::class, 'index'])->name('media.index');
    Route::post('/media', [MediaController::class, 'store'])->name('media.store');
    Route::delete('/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
});
