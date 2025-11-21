<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// BeginnerLevel Routes
Route::get('/vowel-game', function () {
    return view('welcome');
});

// Fallback for Vue Router
Route::fallback(function () {
    return view('welcome');
});
