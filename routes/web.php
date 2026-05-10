<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LogementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminLogementController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\CinController;
use App\Http\Controllers\UserReportController;

// ── Page publique principale ──────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// ── Langue ────────────────────────────────────────────────────────────────────
Route::get('lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// ── Google OAuth ──────────────────────────────────────────────────────────────
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('google.callback');

// ── Auth (login, register, logout…) ──────────────────────────────────────────
require __DIR__.'/auth.php';

// ── Complétion CIN (auth requis, sans middleware CIN pour éviter la boucle) ──
Route::middleware('auth')->group(function () {
    Route::get('/complete-cin', [CinController::class, 'show'])->name('cin.complete');
    Route::post('/complete-cin', [CinController::class, 'store'])->name('cin.store');
});

// ── Routes publiques logements ────────────────────────────────────────────────
Route::get('/logements', [FilterController::class, 'index'])->name('logements.index');

// ── Routes protégées : auth + CIN obligatoire ─────────────────────────────────
Route::middleware(['auth', 'cin.complete'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Logements (create, store, show, edit, update, destroy)
    Route::resource('logements', LogementController::class)->except(['index']);

    // Photos
    Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');

    // Reviews
    Route::post('/logements/{logement}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Messages
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/unread', [MessageController::class, 'unreadCount'])->name('messages.unread');
    Route::get('/logements/{logement}/messages/{other}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/logements/{logement}/messages/{other}', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/logements/{logement}/messages/{other}/poll', [MessageController::class, 'poll'])->name('messages.poll');
});

// ── Admin ─────────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Users
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::patch('users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
    Route::patch('users/{user}/verify', [AdminUserController::class, 'verify'])->name('users.verify');
    Route::patch('users/{user}/role', [AdminUserController::class, 'changeRole'])->name('users.role');

    // Logements
    Route::get('logements', [AdminLogementController::class, 'index'])->name('logements.index');
    Route::get('logements/create', [AdminLogementController::class, 'create'])->name('logements.create');
    Route::post('logements', [AdminLogementController::class, 'store'])->name('logements.store');
    Route::get('logements/{logement}', [AdminLogementController::class, 'show'])->name('logements.show');
    Route::get('logements/{logement}/edit', [AdminLogementController::class, 'edit'])->name('logements.edit');
    Route::put('logements/{logement}', [AdminLogementController::class, 'update'])->name('logements.update');
    Route::delete('logements/{logement}', [AdminLogementController::class, 'destroy'])->name('logements.destroy');
    Route::patch('logements/{logement}/approve', [AdminLogementController::class, 'approve'])->name('logements.approve');
    Route::patch('logements/{logement}/reject', [AdminLogementController::class, 'reject'])->name('logements.reject');
    Route::patch('logements/{logement}/feature', [AdminLogementController::class, 'feature'])->name('logements.feature');

    // Avis
    Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::get('reviews/{review}', [AdminReviewController::class, 'show'])->name('reviews.show');
    Route::patch('reviews/{review}/toggle', [AdminReviewController::class, 'toggle'])->name('reviews.toggle');
    Route::delete('reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    // Signalements
    Route::get('reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('reports/{report}', [AdminReportController::class, 'show'])->name('reports.show');
    Route::patch('reports/{report}/review', [AdminReportController::class, 'markReviewed'])->name('reports.review');
    Route::patch('reports/{report}/dismiss', [AdminReportController::class, 'dismiss'])->name('reports.dismiss');
    Route::delete('reports/{report}', [AdminReportController::class, 'destroy'])->name('reports.destroy');
});
// routes/web.php — dans le groupe middleware(['auth', 'cin.complete'])


Route::post('/users/{user}/report', [UserReportController::class, 'store'])->name('users.report');