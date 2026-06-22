<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\WishlistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public route
Route::get('/', [HomeController::class, 'index'])->name('home');

// Protected route
Route::middleware(['auth'])->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/loan-history', [HistoryController::class, 'index'])->name('loan-history');
    Route::get('/books/{book}', [BookController::class, 'index'])->name('book.details');
    Route::post('/loans/{book}', [BookController::class, 'loan'])->name('loan-book');
});

// Admin & user role
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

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

    return redirect('/')
        ->with('success', 'You have been logged out successfully.');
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

Route::get('/verify-email', function (Request $request) {
    return view('auth.verify-email', [
        'mode' => $request->mode
    ]);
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

// Register
Route::post('/register', [RegisterController::class, 'register'])->name('register');

Route::post('/verify-register-otp', [RegisterController::class, 'verifyOtp'])
    ->name('verify-register-otp');

Route::post('/resend-register-otp', [RegisterController::class, 'resendOtp'])
    ->name('resend-register-otp');

Route::get('/set-password', function () {
    return view('auth.set-password');
})->name('set-password');

Route::post('/set-password', [RegisterController::class, 'accountRegister'])
    ->name('account-register');
