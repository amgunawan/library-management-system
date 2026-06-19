<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public route
Route::get('/', [HomeController::class, 'index'])->name('home');

// Protected route
Route::middleware(['auth'])->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::get('/borrow-history', [BorrowController::class, 'index'])->name('borrow.history');
});

// Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])
    ->middleware('auth')
    ->name('wishlist');

// Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Logout
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');

// Forgot password
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('auth.forgot-password');

Route::get('/register', function () {
    return view('auth.register');
})->name('auth.register');

Route::post('/forgot-password/send-otp', [ForgotPasswordController::class, 'sendOtp'])
    ->name('forgot-password.send-otp');

Route::get('/verify-email', function () {
    return view('auth.verify-email');
})->name('verify-email');

Route::post('/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])
    ->name('verify-otp');

Route::post('/resend-otp', [ForgotPasswordController::class, 'resendOtp'])
    ->name('resend-otp');

Route::get('/reset-password', function () {
    return view('auth.reset-password');
})->name('reset-password');

Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])
    ->name('reset-password.update');
