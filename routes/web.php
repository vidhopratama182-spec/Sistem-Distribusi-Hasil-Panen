<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HarvestController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\TransactionController;

Route::get('/', [AuthController::class, 'loginForm'])->name('home');
Route::get('/home', [AuthController::class, 'loginForm'])->name('welcome');

Route::get('login', [AuthController::class, 'loginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);

Route::get('register', [AuthController::class, 'registerForm'])->name('register');
Route::post('register', [AuthController::class, 'register']);

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    // Resource routes for main modules
    Route::resource('harvest', HarvestController::class);
    Route::resource('distribution', DistributionController::class);
    Route::resource('transaction', TransactionController::class);
});
