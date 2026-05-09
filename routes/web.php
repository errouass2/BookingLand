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
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/logements', [FilterController::class, 'index'])->name('logements.index');
Route::resource('logements', LogementController::class)->except(['index']);
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/logements/{logement}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});
Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy')->middleware('auth');

require __DIR__.'/auth.php';
 

Route::middleware('auth')->group(function () {
 
    // ── Reviews ──────────────────────────────────────────────────────────────
    Route::post('/logements/{logement}/reviews', [ReviewController::class, 'store'])
        ->name('reviews.store');
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])
        ->name('reviews.edit');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])
        ->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
        ->name('reviews.destroy');
 
    // ── Messages ─────────────────────────────────────────────────────────────
    Route::get('/messages', [MessageController::class, 'index'])
        ->name('messages.index');
    Route::get('/messages/unread', [MessageController::class, 'unreadCount'])
        ->name('messages.unread');
    Route::get('/logements/{logement}/messages/{other}', [MessageController::class, 'show'])
        ->name('messages.show');
        
    Route::post('/logements/{logement}/messages/{other}', [MessageController::class, 'store'])
        ->name('messages.store');
    Route::get('/logements/{logement}/messages/{other}/poll', [MessageController::class, 'poll'])
        ->name('messages.poll');
});


// Routes Google Auth
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('google.callback');
// routes/web.php
Route::get('lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');