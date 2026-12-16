<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactSubmissionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DonationAdminController;
use App\Http\Controllers\Admin\GalleryAdminController;
use App\Http\Controllers\Admin\PageAdminController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportAdminController;
use App\Http\Controllers\Admin\SeoAdminController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SitemapAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SlugController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/programmes', [PageController::class, 'programmes'])->name('programmes');
Route::get('/impact', [PageController::class, 'impact'])->name('impact');
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::post('/donate', [DonationController::class, 'start'])->name('donate.start');
Route::get('/donations/callback', [DonationController::class, 'callback'])->name('donations.callback');
Route::post('/payments/paystack/webhook', [DonationController::class, 'webhook'])->name('payments.paystack.webhook');
Route::get('/donations/{reference}', [DonationController::class, 'show'])->name('donations.show');

Route::get('/sitemap.xml', [SitemapController::class, 'xml'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Admin dashboard routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('dashboard', [DashboardController::class, 'index']);

        // Contact submissions
        Route::get('submissions', [ContactSubmissionController::class, 'index'])->name('submissions.index');
        Route::get('submissions/{submission}', [ContactSubmissionController::class, 'show'])->name('submissions.show');
        Route::patch('submissions/{submission}/status', [ContactSubmissionController::class, 'updateStatus'])->name('submissions.status');
        Route::delete('submissions/{submission}', [ContactSubmissionController::class, 'destroy'])->name('submissions.destroy');

        // Donations
        Route::get('donations', [DonationAdminController::class, 'index'])->name('donations.index');
        Route::get('donations/{donation}', [DonationAdminController::class, 'show'])->name('donations.show');
        Route::patch('donations/{donation}/status', [DonationAdminController::class, 'updateStatus'])->name('donations.status');
        Route::delete('donations/{donation}', [DonationAdminController::class, 'destroy'])->name('donations.destroy');

        // Reports
        Route::resource('reports', ReportAdminController::class)->except(['show']);

        // Gallery
        Route::resource('gallery', GalleryAdminController::class)->except(['show']);

        // Legal / content pages
        Route::resource('pages', PageAdminController::class)->except(['show']);

        // SEO
        Route::resource('seo', SeoAdminController::class)
            ->parameters(['seo' => 'seoMeta'])
            ->except(['show']);

        // Sitemap entries
        Route::get('sitemap', [SitemapAdminController::class, 'index'])->name('sitemap.index');
        Route::post('sitemap', [SitemapAdminController::class, 'store'])->name('sitemap.store');
        Route::put('sitemap/{entry}', [SitemapAdminController::class, 'update'])->name('sitemap.update');
        Route::delete('sitemap/{entry}', [SitemapAdminController::class, 'destroy'])->name('sitemap.destroy');

        // Settings
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        // Profile
        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    });
});

/*
|--------------------------------------------------------------------------
| Root-level slug catch-all (legal pages, reports, custom pages)
|--------------------------------------------------------------------------
*/

Route::get('/{slug}', SlugController::class)
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('slug');
