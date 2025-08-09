<?php

use App\Http\Controllers\authController\RegisterController;
use Illuminate\Support\Facades\Route;

// Registration routes
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

// Login routes
Route::get('/login', [RegisterController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [RegisterController::class, 'login'])->name('login');

// Dashboard route (protected)
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Logout route
Route::get('/logout', function () {
    \Illuminate\Support\Facades\Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login.form')->with('status', 'Logged out successfully.');
})->name('logout');

// Default route
Route::get('/', function () {
    return redirect()->route('login.form');
});