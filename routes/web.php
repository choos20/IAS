<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BudgetController;

/*
|--------------------------------------------------------------------------
| Public Routes (Guest)
|--------------------------------------------------------------------------
*/
Route::get('/', function () { return view('home'); })->name('login');
Route::get('/signup', function () { return view('signup'); })->name('register');
Route::get('/forgot-password', function () { return view('forgot'); })->name('forgot');

Route::post('/signup', [SignupController::class, 'store'])->name('register.store');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/forgot-password', function () {
    return redirect()->route('forgot')->withErrors(['email' => 'Password reset not configured.']);
})->name('forgot.submit');

/*
|--------------------------------------------------------------------------
| Protected Routes (Auth Required)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin-only routes
    Route::middleware('admin')->group(function () {
        // User Management
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');

        // Resources
        Route::resource('events', EventController::class);
        Route::resource('news', NewsController::class);
        Route::resource('members', MemberController::class);
        Route::resource('budget', BudgetController::class);
    });
});

/*
|--------------------------------------------------------------------------
| OTP / Password Reset Placeholders
|--------------------------------------------------------------------------
*/
Route::get('/verify-otp', function () { return view('verify_otp'); })->name('verify.otp');
Route::post('/verify-otp', function () {
    return redirect()->route('verify.otp')->withErrors(['otp' => 'OTP verification not configured.']);
})->name('verify.otp.submit');

Route::get('/reset-password', function () { return view('reset_password'); })->name('reset.password');
Route::post('/reset-password', function () {
    return redirect()->route('reset.password')->withErrors(['password' => 'Password reset not configured.']);
})->name('reset.password.submit');

Route::get('/verify-login-otp', [AuthController::class, 'showLoginOtp'])->name('verify.login.otp');
Route::post('/verify-login-otp', [AuthController::class, 'verifyLoginOtp'])->name('verify.login.otp.submit');
