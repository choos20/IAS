<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

// Resource routes for IM101 controllers
Route::resource('events', App\Http\Controllers\EventController::class);
Route::resource('news', App\Http\Controllers\NewsController::class);
Route::resource('members', App\Http\Controllers\MemberController::class);
Route::resource('budget', App\Http\Controllers\BudgetController::class);
