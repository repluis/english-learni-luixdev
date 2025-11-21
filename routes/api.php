<?php

use Illuminate\Support\Facades\Route;
use BeginnerLevel\Infrastructure\Http\Controllers\VowelController;
use Words\Infrastructure\Http\Controllers\WordController;

// ==================== BEGINNER LEVEL MODULE ROUTES ====================
// Prefix: /api/beginner (the /api is already applied by bootstrap/app.php)
Route::prefix('beginner')->group(function () {
    // Vowel routes
    Route::prefix('vowels')->group(function () {
        Route::get('/', [VowelController::class, 'getAllBeginnerVowels']);
        Route::get('/random', [VowelController::class, 'getRandomVowel']);
        Route::get('/difficulty/{difficulty}', [VowelController::class, 'getByDifficulty']);
    });
});

// ==================== WORDS MODULE ROUTES ====================
// Prefix: /api/words
Route::prefix('words')->group(function () {
    Route::get('/', [WordController::class, 'index']);
    Route::get('/categories', [WordController::class, 'getAllCategories']);
    Route::get('/featured', [WordController::class, 'getFeatured']);
    Route::get('/search', [WordController::class, 'search']);
    Route::get('/category/{category}', [WordController::class, 'getByCategory']);
    Route::get('/{id}', [WordController::class, 'show']);
    Route::post('/', [WordController::class, 'store']);
    Route::delete('/{id}', [WordController::class, 'destroy']);
});

