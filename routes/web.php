<?php

use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminLoanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\WishlistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public route
Route::get('/', [HomeController::class, 'index'])->name('home');

// Admin role
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');
});

// Protected route
Route::middleware(['auth'])->group(function () {
    // User role
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/books/{book}', [BookController::class, 'index'])->name('book.details');
    Route::post('/loans/{book}', [BookController::class, 'loan'])->name('loan-book');
    Route::get('/loan-history', [LoanController::class, 'index'])->name('loan-history');

    // Admin role
    Route::get('/admin/book-management', [AdminBookController::class, 'index'])->name('admin.book-management');
    Route::get('admin/book-management/{book}/edit-book', [AdminBookController::class, 'editBook'])->name('admin.edit-book-details');
    Route::put('/admin/book-management/{book}/update-book', [AdminBookController::class, 'updateBook'])->name('admin.update-book-details');
    Route::delete('/admin/book-management/{book}/delete-book', [AdminBookController::class, 'deleteBook'])->name('admin.delete-book');
    Route::get('admin/book-management/add-book', [AdminBookController::class, 'addBook'])->name('admin.add-book');
    Route::post('admin/book-management/save-book', [AdminBookController::class, 'saveBook'])->name('admin.save-book');
    Route::get('admin/book-management/manage-genres', [AdminBookController::class, 'manageCategory'])->name('admin.manage-genres');
    Route::post('admin/book-management/add-genre', [AdminBookController::class, 'addCategory'])->name('admin.add-genre');
    Route::put('/admin/book-management/{category}/update-genre', [AdminBookController::class, 'updateCategory'])->name('admin.update-genre');
    Route::delete('/admin/book-management/{category}/delete-genre', [AdminBookController::class, 'deleteCategory'])->name('admin.delete-genre');
    Route::get('/admin/loan-transactions', [AdminLoanController::class, 'index'])->name('admin.loan-transactions');
    Route::post('/admin/loan-transactions/{loan}/confirm-return', [AdminLoanController::class, 'confirmReturn'])->name('admin.loan-confirm-return');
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

// Register
Route::get('/register', function () {
    return view('auth.register');
})->name('auth.register');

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

// Forgot password
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('auth.forgot-password');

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
