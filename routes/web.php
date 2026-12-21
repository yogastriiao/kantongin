<?php

use App\Http\Controllers\DemoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::middleware('guest')->group(function () {
    Route::get('/login', [DemoController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.submit');
    Route::get('/register', [DemoController::class, 'show'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DemoController::class, 'show'])->name('home');
    Route::get('/pockets', [DemoController::class, 'show'])->name('pockets');
    Route::get('/pockets/{id}', [DemoController::class, 'show'])->name('pocket');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transaction-form');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transaction-store');
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('transaction-detail');
    Route::get('/transactions/{id}/edit', [TransactionController::class, 'edit'])->name('transaction-edit');
    Route::patch('/transactions/{id}', [TransactionController::class, 'update'])->name('transaction-update');
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])->name('transaction-delete');
    Route::get('/categories', [DemoController::class, 'show'])->name('categories');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
