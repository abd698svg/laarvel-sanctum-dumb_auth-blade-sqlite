<?php
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SignupController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LogoutController;

// Show signup form
Route::get('/', [SignupController::class, 'create'])->name('signup.create');

// Handle signup form submission -from the button-
Route::post('/signup', [SignupController::class, 'store'])->name('signup.store');

Route::get('/login-page', [LoginController::class, 'create'])->name('login.create');

Route::post('/login', [LoginController::class, 'store'])->name('login.store');

// Protected routes - require authentication
Route::middleware('auth:sanctum')->group(function () {
    
});

Route::get('/home', [HomeController::class, 'create'])->name('home.create');

Route::post('/home', [LogoutController::class, 'store'])->name('home.store');
