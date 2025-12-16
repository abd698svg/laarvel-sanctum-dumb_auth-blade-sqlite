<?php
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SignupController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\HomeController;

// Show signup form
Route::get('/', [SignupController::class, 'create'])->name('signup.create');

// Handle signup form submission -from the button-
Route::post('/signup', [SignupController::class, 'store'])->name('signup.store');

Route::get('/login-page', [LoginController::class, 'create'])->name('login.create');

Route::post('/login', [LoginController::class, 'store'])->name('login.store');

// Protected routes - require authentication
Route::middleware([\App\Http\Middleware\TokenAuth::class])->group(function () {
    Route::get('/home', [HomeController::class, 'create'])->name('home.create');
    Route::post('/home', [LogoutController::class, 'store'])->name('logout.store');
});


// i want to protect routes to make them require authentication in pure token sanctum
// not using cookies or session

