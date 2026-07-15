<?php

use App\Models\Party;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransController;

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
])->group(function () {
    Route::redirect('/dashboard', '/')->name('dashboard.redirect');

    Route::get('/dash', function () {
        $customers = Party::where('party_type', 1)->where('user_id', auth()->id())->where('is_active', true)->get();
        $suppliers = Party::where('party_type', 2)->where('user_id', auth()->id())->where('is_active', true)->get();

        return view('dashboard', compact('customers', 'suppliers'));
    })->name('dash');

    Route::get('reg-users', App\Livewire\RegisterUser\Index::class)->name('register-users');
    Route::get('/download-customers-pdf', [\App\Http\Controllers\CustomerReportController::class, 'exportPDF'])->name('customers.pdf');
    Route::get('/download-suppliers-pdf', [\App\Http\Controllers\SupplierReportController::class, 'exportPDF'])->name('supplier.pdf');
    Route::get('/transactions/pdf/{partyId}', [TransController::class, 'generatePDF'])->name('transactions.pdf');

    Route::get('/', App\Livewire\Pages\Dashboard::class)->name('dashboard');
    Route::get('customers', App\Livewire\Pages\Customer::class)->name('customer.page');
    Route::get('suppliers', App\Livewire\Pages\Supplier::class)->name('supplier.page');
    Route::get('transactions/{id}', App\Livewire\Pages\Transac::class)->name('transaction.page');
    Route::get('aging', App\Livewire\Pages\Aging::class)->name('aging.page');
    Route::get('products', App\Livewire\Pages\Products::class)->name('products.page');
});
