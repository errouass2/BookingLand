<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\LogementController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\MessageController;

// Middleware pour protéger les routes API
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
// routes/api.php
Route::get('/logements/search', [LogementController::class, 'search']);
// Routes Google Auth (API)
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('api.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('api.google.callback');

// Routes publiques (sans authentification)
Route::prefix('logements')->group(function () {
    Route::get('/', [LogementController::class, 'index']);
    Route::get('/{logement}', [LogementController::class, 'show']);
    Route::get('/{logement}/reviews', [ReviewController::class, 'index']);
});

// Routes protégées (avec authentification)
Route::middleware('auth:sanctum')->group(function () {
    
    // Logements
    Route::prefix('logements')->group(function () {
        Route::post('/', [LogementController::class, 'store']);
        Route::put('/{logement}', [LogementController::class, 'update']);
        Route::delete('/{logement}', [LogementController::class, 'destroy']);
        
        // Reviews
        Route::post('/{logement}/reviews', [ReviewController::class, 'store']);
        Route::put('/reviews/{review}', [ReviewController::class, 'update']);
        Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);
    });
    
    // Messages
    Route::prefix('messages')->group(function () {
        Route::get('/', [MessageController::class, 'index']);
        Route::get('/unread', [MessageController::class, 'unreadCount']);
        Route::post('/{logement}/{other}', [MessageController::class, 'store']);
    });
});