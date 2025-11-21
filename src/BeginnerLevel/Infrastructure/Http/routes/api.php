<?php

use BeginnerLevel\Infrastructure\Http\Controllers\VowelController;
use Illuminate\Support\Facades\Route;

/**
 * BeginnerLevel API Routes
 *
 * These routes are loaded by BeginnerLevelServiceProvider
 * and are already under the /api prefix
 * Final routes: /api/beginner/vowels/*
 */

Route::middleware('api')->prefix('api/beginner')->group(function () {
    // Vowel routes
    Route::prefix('vowels')->group(function () {
        Route::get('/', [VowelController::class, 'getAllBeginnerVowels']);
        Route::get('/random', [VowelController::class, 'getRandomVowel']);
        Route::get('/difficulty/{difficulty}', [VowelController::class, 'getByDifficulty']);
    });
});
