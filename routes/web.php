<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransController;

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
])->group(function () {
    Route::redirect('/dashboard', '/')->name('dashboard.redirect');

    Route::get('reg-users', App\Livewire\RegisterUser\Index::class)->name('register-users');
    Route::get('/download-customers-pdf', [\App\Http\Controllers\CustomerReportController::class, 'exportPDF'])->name('customers.pdf');
    Route::get('/download-suppliers-pdf', [\App\Http\Controllers\SupplierReportController::class, 'exportPDF'])->name('supplier.pdf');
    Route::get('/transactions/pdf/{partyId}', [TransController::class, 'generatePDF'])->name('transactions.pdf');
    Route::get('/transactions/invoice/{transactionId}', [TransController::class, 'generateInvoicePDF'])->name('transactions.invoice');

    Route::get('/', App\Livewire\Pages\Dashboard::class)->name('dashboard');
    Route::get('customers', App\Livewire\Pages\Customer::class)->name('customer.page');
    Route::get('suppliers', App\Livewire\Pages\Supplier::class)->name('supplier.page');
    Route::get('transactions/{id}', App\Livewire\Pages\Transac::class)->name('transaction.page');
    Route::get('aging', App\Livewire\Pages\Aging::class)->name('aging.page');
    Route::get('products', App\Livewire\Pages\Products::class)->name('products.page');
    Route::get('cash-book', App\Livewire\Pages\CashBook::class)->name('cash-book.page');
    Route::get('expenses', App\Livewire\Pages\Expenses::class)->name('expenses.page');
});
