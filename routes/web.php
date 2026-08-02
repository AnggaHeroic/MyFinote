<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\TransactionController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::view('/wallets', 'wallets.index')
    ->name('wallets.index');

Route::view('/transactions', 'transactions.index')
    ->name('transactions.index');

Route::view('/reports', 'reports.index')
    ->name('reports.index');

Route::resource('wallets', WalletController::class)
    ->except('show');