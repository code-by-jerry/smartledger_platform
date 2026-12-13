<?php

use App\Livewire\Pages\Customer;
use App\Livewire\Pages\Products;
use App\Livewire\Pages\Transac;
use App\Models\Party;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\User;
use Livewire\Livewire;

it('blocks deleting a party with transaction history and soft deletes when empty', function () {
    $user = User::factory()->create();

    $partyWithHistory = Party::create([
        'user_id' => $user->id,
        'party_type' => 1,
        'name' => 'Has History',
        'is_active' => true,
    ]);

    Transaction::create([
        'party_id' => $partyWithHistory->id,
        'trans_type' => 'Amount Received',
        'amount' => 100,
        'desc' => 'Payment',
        'date' => now(),
        'active_id' => true,
    ]);

    Livewire::actingAs($user)
        ->test(Customer::class)
        ->set('vid', $partyWithHistory->id)
        ->call('trashData');

    expect(Party::find($partyWithHistory->id))->not->toBeNull();

    $emptyParty = Party::create([
        'user_id' => $user->id,
        'party_type' => 1,
        'name' => 'Empty Party',
        'is_active' => true,
    ]);

    Livewire::actingAs($user)
        ->test(Customer::class)
        ->set('vid', $emptyParty->id)
        ->call('trashData');

    expect(Party::find($emptyParty->id))->toBeNull();
    expect(Party::withTrashed()->find($emptyParty->id))->not->toBeNull();
});

it('blocks deleting a product with stock movement history and soft deletes transactions', function () {
    $user = User::factory()->create();
    $product = Product::create([
        'user_id' => $user->id,
        'name' => 'Tracked SKU',
        'unit' => 'pcs',
        'stock_qty' => 5,
        'is_active' => true,
    ]);

    StockMovement::create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'type' => 'in',
        'quantity' => 5,
        'balance_after' => 5,
        'note' => 'Opening',
    ]);

    Livewire::actingAs($user)
        ->test(Products::class)
        ->set('vid', $product->id)
        ->call('trashData');

    expect(Product::find($product->id))->not->toBeNull();

    $customer = Party::create([
        'user_id' => $user->id,
        'party_type' => 1,
        'name' => 'Buyer',
        'is_active' => true,
    ]);

    $txn = Transaction::create([
        'party_id' => $customer->id,
        'trans_type' => 'Amount Received',
        'amount' => 250,
        'desc' => 'Receipt',
        'date' => now(),
        'active_id' => true,
    ]);

    Livewire::actingAs($user)
        ->test(Transac::class, ['id' => $customer->id])
        ->set('vid', $txn->id)
        ->call('trashData');

    expect(Transaction::find($txn->id))->toBeNull();
    expect(Transaction::withTrashed()->find($txn->id))->not->toBeNull();
});
