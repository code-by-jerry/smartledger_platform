<?php

use App\Livewire\Pages\CashBook;
use App\Livewire\Pages\Customer;
use App\Livewire\Pages\Expenses;
use App\Livewire\Pages\Transac;
use App\Livewire\RegisterUser\Index as RegisterUserIndex;
use App\Models\Party;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use App\Services\BalanceService;
use Livewire\Livewire;

it('shares business data with staff and enforces role permissions', function () {
    $owner = User::factory()->create(['is_admin' => true, 'role' => 'owner']);
    $business = $owner->ensureBusiness();

    Livewire::actingAs($owner)
        ->test(RegisterUserIndex::class)
        ->set('name', 'Cashier Staff')
        ->set('email', 'cashier@shop.test')
        ->set('password', 'secret1234')
        ->set('password_confirmation', 'secret1234')
        ->set('role', 'staff')
        ->call('save')
        ->assertHasNoErrors();

    $staff = User::where('email', 'cashier@shop.test')->firstOrFail();
    expect($staff->business_id)->toBe($business->id);
    expect($staff->role)->toBe('staff');

    $party = Party::create([
        'user_id' => $owner->id,
        'business_id' => $business->id,
        'party_type' => 1,
        'name' => 'Shared Customer',
        'is_active' => true,
    ]);

    // Staff can view and edit, but cannot delete
    $this->actingAs($staff)->get(route('transaction.page', $party->id))->assertOk();

    Livewire::actingAs($staff)
        ->test(Customer::class)
        ->set('vid', $party->id)
        ->call('trashData')
        ->assertForbidden();

    // Viewer cannot save
    $viewer = User::factory()->create(['business_id' => $business->id, 'role' => 'viewer']);
    Livewire::actingAs($viewer)
        ->test(Customer::class)
        ->set('name', 'Blocked')
        ->call('getSave')
        ->assertForbidden();
});

it('includes opening balance in party balance and running balance', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(Customer::class)
        ->set('name', 'Opening Cust')
        ->set('opening_balance', 500)
        ->set('opening_balance_type', 'get')
        ->call('getSave')
        ->assertHasNoErrors();

    $party = Party::where('name', 'Opening Cust')->firstOrFail();
    $summary = BalanceService::forParty($party);
    expect($summary['balance'])->toBe(-500.0);
    expect(BalanceService::labelForParty(1, $summary['balance']))->toBe('You will get');

    Transaction::create([
        'party_id' => $party->id,
        'trans_type' => 'Amount Received',
        'amount' => 200,
        'desc' => 'Partial',
        'date' => now(),
        'active_id' => true,
    ]);

    $summaryAfter = BalanceService::forParty($party);
    expect($summaryAfter['balance'])->toBe(-300.0);
});

it('handles sales returns, GST calculation, auto invoice numbers, and invoice PDF', function () {
    $user = User::factory()->create();
    $business = $user->ensureBusiness();
    $customer = Party::create([
        'user_id' => $user->id,
        'business_id' => $business->id,
        'party_type' => 1,
        'name' => 'GST Buyer',
        'is_active' => true,
    ]);
    $product = Product::create([
        'user_id' => $user->id,
        'business_id' => $business->id,
        'name' => 'Cable',
        'unit' => 'pcs',
        'hsn_code' => '8544',
        'gst_rate' => 18,
        'sale_price' => 100,
        'stock_qty' => 10,
        'is_active' => true,
    ]);

    // Sale of 2 * 100 = 200 + 18% GST (36 -> 18 CGST + 18 SGST)
    Livewire::actingAs($user)
        ->test(Transac::class, ['id' => $customer->id])
        ->call('openEntry', 'Item Out')
        ->set('amount', 0)
        ->set('items', [[
            'product_id' => $product->id,
            'item_name' => 'Cable',
            'item_quantity' => 2,
            'item_price' => 100,
            'hsn_code' => '8544',
            'gst_rate' => 18,
        ]])
        ->call('getSave')
        ->assertHasNoErrors();

    $sale = Transaction::where('party_id', $customer->id)->firstOrFail();
    expect($sale->invoice_number)->toStartWith('INV-');
    expect((float) $sale->gst_amount)->toBe(36.0);
    expect((float) $sale->cgst_amount)->toBe(18.0);
    expect((float) $sale->sgst_amount)->toBe(18.0);
    expect((float) $product->fresh()->stock_qty)->toBe(8.0);

    // Invoice PDF renders cleanly
    $this->actingAs($user)
        ->get(route('transactions.invoice', $sale->id))
        ->assertOk();

    // Sales return of 1 unit restores stock to 9 and reduces balance
    Livewire::actingAs($user)
        ->test(Transac::class, ['id' => $customer->id])
        ->call('openEntry', 'Sales Return')
        ->set('amount', 0)
        ->set('items', [[
            'product_id' => $product->id,
            'item_name' => 'Cable',
            'item_quantity' => 1,
            'item_price' => 100,
            'hsn_code' => '8544',
            'gst_rate' => 18,
        ]])
        ->call('getSave')
        ->assertHasNoErrors();

    expect((float) $product->fresh()->stock_qty)->toBe(9.0);
});

it('tracks expenses, profit, and daily cash book by payment mode', function () {
    $user = User::factory()->create();
    $customer = Party::create([
        'user_id' => $user->id,
        'party_type' => 1,
        'name' => 'Cash Buyer',
        'is_active' => true,
    ]);

    Transaction::create([
        'party_id' => $customer->id,
        'trans_type' => 'Item Out',
        'amount' => 1000,
        'desc' => 'Sale',
        'date' => now(),
        'active_id' => true,
    ]);

    Transaction::create([
        'party_id' => $customer->id,
        'trans_type' => 'Amount Received',
        'amount' => 800,
        'payment_method' => 'UPI',
        'desc' => 'UPI receipt',
        'date' => now(),
        'active_id' => true,
    ]);

    Livewire::actingAs($user)
        ->test(Expenses::class)
        ->set('category', 'Shop Rent')
        ->set('amount', 300)
        ->set('payment_method', 'Cash')
        ->set('date', now()->format('Y-m-d'))
        ->call('getSave')
        ->assertHasNoErrors()
        ->assertViewHas('netSales', 1000.0)
        ->assertViewHas('totalExpenses', 300.0)
        ->assertViewHas('netProfit', 700.0);

    Livewire::actingAs($user)
        ->test(CashBook::class)
        ->assertViewHas('totalIn', 800.0)
        ->assertViewHas('totalOut', 300.0)
        ->assertViewHas('netCash', 500.0);
});
