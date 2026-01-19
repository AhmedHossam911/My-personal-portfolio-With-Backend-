<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SocialLinkController;
use App\Http\Middleware\TrackVisits;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes with Visit Tracking
Route::middleware([TrackVisits::class])->group(function () {
    Route::get('/', [PortfolioController::class, 'index'])->name('home');
    Route::post('/contact', [PortfolioController::class, 'storeMessage'])->name('contact.store');
    Route::post('/chat', [App\Http\Controllers\ChatController::class, 'chat'])->name('chat');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Dashboard Routes
Route::middleware(['auth'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    // Projects
    Route::resource('projects', ProjectController::class)->except(['show']);

    // Messages
    Route::patch('messages/{message}/unread', [MessageController::class, 'markUnread'])->name('messages.unread');
    Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);

    // Certificates
    Route::resource('certificates', App\Http\Controllers\CertificateController::class)->except(['show']);

    // Sections
    Route::resource('sections', App\Http\Controllers\SectionController::class)->except(['show']);

    // Skills
    Route::resource('skills', App\Http\Controllers\SkillController::class)->except(['show']);

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Social Links
    Route::get('/settings/social', [SocialLinkController::class, 'index'])->name('social.index');
    Route::put('/settings/social/bulk', [SocialLinkController::class, 'bulkUpdate'])->name('social.bulk');
    Route::put('/settings/social/{socialLink}', [SocialLinkController::class, 'update'])->name('social.update');
    Route::patch('/settings/social/{socialLink}/toggle', [SocialLinkController::class, 'toggle'])->name('social.toggle');
});
