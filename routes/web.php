<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ServiceController;
use App\Http\Middleware\AdminAuthenticated;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/offers/{slug}', [ServiceController::class, 'showOffer'])->name('offers.show');
Route::get('/calculator', [PageController::class, 'calculator'])->name('calculator');
Route::get('/testimonials', [PageController::class, 'testimonials'])->name('testimonials');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

Route::post('/email-otp/send', [EmailVerificationController::class, 'send'])
    ->middleware('throttle:4,1')
    ->name('email-otp.send');
Route::post('/email-otp/verify', [EmailVerificationController::class, 'verify'])
    ->middleware('throttle:8,1')
    ->name('email-otp.verify');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('contact.store');
Route::post('/careers', [CareerController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('careers.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.submit');

    Route::middleware(AdminAuthenticated::class)->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::patch('/contacts/{enquiry}/status', [AdminDashboardController::class, 'updateContactStatus'])->name('contacts.status');
        Route::delete('/contacts/{enquiry}', [AdminDashboardController::class, 'destroyContact'])->name('contacts.destroy');

        Route::patch('/careers/{application}/status', [AdminDashboardController::class, 'updateCareerStatus'])->name('careers.status');
        Route::delete('/careers/{application}', [AdminDashboardController::class, 'destroyCareer'])->name('careers.destroy');
        Route::get('/careers/{application}/resume', [AdminDashboardController::class, 'downloadResume'])->name('careers.resume');
    });
});

// Legacy .html redirects so bookmarked URLs continue to work seamlessly
Route::redirect('/index.html', '/', 301);
Route::redirect('/about.html', '/about', 301);
Route::redirect('/services.html', '/services', 301);
Route::redirect('/calculator.html', '/calculator', 301);
Route::redirect('/testimonials.html', '/testimonials', 301);
Route::redirect('/faq.html', '/faq', 301);
Route::redirect('/contact.html', '/contact', 301);
Route::get('/service-{slug}.html', fn (string $slug) => redirect()->route('services.show', $slug, 301));
