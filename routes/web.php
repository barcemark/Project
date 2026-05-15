<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('/property', 'Property')->name('property');
    Route::view('/management', 'management')->name('management');
    Route::view('/analytics', 'analytics')->name('analytics');
    Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction');
    Route::post('/transaction-notifications', [TransactionController::class, 'store'])->name('transaction-notifications.store');
    Route::patch('/transaction-notifications/{transactionNotification}/read', [TransactionController::class, 'markRead'])->name('transaction-notifications.read');
    Route::patch('/transaction-notifications/read-all', [TransactionController::class, 'markAllRead'])->name('transaction-notifications.read-all');
    Route::view('/cashflow', 'cashflow')->name('cashflow');
    Route::get('/customer', [CustomerController::class, 'index'])->name('customer');
    Route::get('/customer/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customer', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/message', [InquiryController::class, 'index'])->name('message');
    Route::get('/message/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
    Route::post('/message/{inquiry}/reply', [InquiryController::class, 'reply'])->name('inquiries.reply');
    Route::patch('/inquiries/{inquiry}/read', [InquiryController::class, 'markRead'])->name('inquiries.read');
    Route::patch('/inquiries/read-all', [InquiryController::class, 'markAllRead'])->name('inquiries.read-all');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Property Routes

use App\Http\Controllers\PropertyController;

Route::get('home', [PropertyController::class, 'home']);

Route::middleware(['auth'])->group(function () {
    Route::get('/create', [PropertyController::class, 'create']);
    Route::post('/store', [PropertyController::class, 'store']);
});
