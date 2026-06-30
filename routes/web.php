<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/reports/cashflow', [ReportController::class, 'cashflow'])->name('reports.cashflow');

    Route::resource('transactions', TransactionController::class)->except(['show']);

    Route::resource('categories', CategoryController::class)
        ->except(['show'])
        ->middleware('role:owner');

    Route::resource('users', UserController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
});

Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/register', fn () => redirect()->route('users.index'))->name('register');
    Route::post('/register', [UserController::class, 'store'])->name('register.submit');
});
