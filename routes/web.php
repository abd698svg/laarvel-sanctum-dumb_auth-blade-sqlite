<?php

use App\Http\Controllers\SignupController;
use Illuminate\Support\Facades\Route;

// Show signup form
Route::get('/', [SignupController::class, 'create'])->name('signup.create');

// Handle signup form submission
Route::post('/signup', [SignupController::class, 'store'])->name('signup.store');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('register', [SignupController::class, 'register']);
});