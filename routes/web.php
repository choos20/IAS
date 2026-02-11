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
Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('forgot');

Route::post('/signup', [SignupController::class, 'store'])->name('register.store');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/forgot-password', [AuthController::class, 'sendForgotOtp'])->name('forgot.submit');

/*
|--------------------------------------------------------------------------
| Protected Routes (Auth Required)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'no-cache'])->group(function () {
    
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Read-only access for normal users
    Route::resource('events', EventController::class)->only(['index', 'show']);
    Route::resource('news', NewsController::class)->only(['index', 'show']);
    Route::resource('members', MemberController::class)->only(['index', 'show']);
    Route::resource('budget', BudgetController::class)->only(['index', 'show']);

    // Admin-only routes
    Route::middleware('admin')->group(function () {
        // User Management
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');

        // CRUD (create/update/delete) for admins
        Route::resource('events', EventController::class)->except(['index', 'show']);
        Route::resource('news', NewsController::class)->except(['index', 'show']);
        Route::resource('members', MemberController::class)->except(['index', 'show']);
        Route::resource('budget', BudgetController::class)->except(['index', 'show']);
    });
});

/*
|--------------------------------------------------------------------------
| OTP / Password Reset Placeholders
|--------------------------------------------------------------------------
*/
Route::get('/verify-otp', [AuthController::class, 'showForgotOtp'])->name('verify.otp');
Route::post('/verify-otp', [AuthController::class, 'verifyForgotOtp'])->name('verify.otp.submit');
Route::post('/verify-otp/resend', [AuthController::class, 'resendForgotOtp'])->name('verify.otp.resend');

Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('reset.password');
Route::post('/reset-password', [AuthController::class, 'resetForgotPassword'])->name('reset.password.submit');

Route::get('/verify-login-otp', [AuthController::class, 'showLoginOtp'])->name('verify.login.otp');
Route::post('/verify-login-otp', [AuthController::class, 'verifyLoginOtp'])->name('verify.login.otp.submit');
