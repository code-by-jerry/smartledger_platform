<?php

use App\Livewire\Pages\Transac;
use App\Models\Party;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Livewire\Livewire;

it('updates stock atomically on create, edit, and delete of Item Out', function () {
    $user = User::factory()->create();
    $customer = Party::create([
        'user_id' => $user->id,
        'party_type' => 1,
        'name' => 'Buyer',
        'is_active' => true,
    ]);
    $product = Product::create([
        'user_id' => $user->id,
        'name' => 'Widget',
        'unit' => 'pcs',
        'sale_price' => 50,
        'stock_qty' => 10,
        'is_active' => true,
    ]);

    // Create Item Out qty 3 -> stock becomes 7
    Livewire::actingAs($user)
        ->test(Transac::class, ['id' => $customer->id])
        ->set('trans_type', 'Item Out')
        ->set('date', now()->format('Y-m-d'))
        ->set('amount', 0)
        ->set('items', [['product_id' => $product->id, 'item_name' => 'Widget', 'item_quantity' => 3, 'item_price' => 50]])
        ->call('getSave')
        ->assertHasNoErrors();

    expect((float) $product->fresh()->stock_qty)->toBe(7.0);
    $txn = Transaction::where('party_id', $customer->id)->firstOrFail();

    // Edit Item Out qty 3 -> 5 -> stock becomes 5
    Livewire::actingAs($user)
        ->test(Transac::class, ['id' => $customer->id])
        ->call('edit', $txn->id)
        ->set('items', [['product_id' => $product->id, 'item_name' => 'Widget', 'item_quantity' => 5, 'item_price' => 50]])
        ->call('getSave')
        ->assertHasNoErrors();

    expect((float) $product->fresh()->stock_qty)->toBe(5.0);

    // Delete Item Out -> stock restored to 10
    Livewire::actingAs($user)
        ->test(Transac::class, ['id' => $customer->id])
        ->call('getDelete', $txn->id)
        ->call('trashData');

    expect((float) $product->fresh()->stock_qty)->toBe(10.0);
});

it('blocks negative stock and rolls back transaction when Item Out exceeds available stock', function () {
    $user = User::factory()->create();
    $customer = Party::create([
        'user_id' => $user->id,
        'party_type' => 1,
        'name' => 'Buyer',
        'is_active' => true,
    ]);
    $product = Product::create([
        'user_id' => $user->id,
        'name' => 'Widget',
        'unit' => 'pcs',
        'sale_price' => 50,
        'stock_qty' => 2,
        'is_active' => true,
    ]);

    Livewire::actingAs($user)
        ->test(Transac::class, ['id' => $customer->id])
        ->set('trans_type', 'Item Out')
        ->set('date', now()->format('Y-m-d'))
        ->set('amount', 0)
        ->set('items', [['product_id' => $product->id, 'item_name' => 'Widget', 'item_quantity' => 5, 'item_price' => 50]])
        ->call('getSave')
        ->assertHasErrors(['items']);

    expect((float) $product->fresh()->stock_qty)->toBe(2.0);
    expect(Transaction::where('party_id', $customer->id)->count())->toBe(0);
});
