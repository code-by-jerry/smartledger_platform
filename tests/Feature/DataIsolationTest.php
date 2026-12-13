<?php

use App\Livewire\Pages\Customer;
use App\Livewire\Pages\Products;
use App\Livewire\Pages\Supplier;
use App\Livewire\Pages\Transac;
use App\Models\Party;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Livewire\Livewire;

it('prevents user B from accessing user A routes and PDFs', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $partyA = Party::create([
        'user_id' => $userA->id,
        'party_type' => 1,
        'name' => 'Secret Customer A',
        'is_active' => true,
    ]);

    $this->actingAs($userB)
        ->get(route('transaction.page', $partyA->id))
        ->assertNotFound();

    $this->actingAs($userB)
        ->get(route('transactions.pdf', $partyA->id))
        ->assertNotFound();
});

it('prevents user B from editing or deleting user A records via Livewire', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $customerA = Party::create([
        'user_id' => $userA->id,
        'party_type' => 1,
        'name' => 'Customer A',
        'is_active' => true,
    ]);

    $supplierA = Party::create([
        'user_id' => $userA->id,
        'party_type' => 2,
        'name' => 'Supplier A',
        'is_active' => true,
    ]);

    $productA = Product::create([
        'user_id' => $userA->id,
        'name' => 'Product A',
        'unit' => 'pcs',
        'sale_price' => 100,
        'stock_qty' => 10,
        'is_active' => true,
    ]);

    $txnA = Transaction::create([
        'party_id' => $customerA->id,
        'trans_type' => 'Item Out',
        'amount' => 500,
        'desc' => 'Test',
        'date' => now(),
        'active_id' => true,
    ]);

    expect(fn () => Livewire::actingAs($userB)
        ->test(Customer::class)
        ->set('vid', $customerA->id)
        ->call('trashData')
    )->toThrow(ModelNotFoundException::class);

    expect(fn () => Livewire::actingAs($userB)
        ->test(Supplier::class)
        ->set('vid', $supplierA->id)
        ->call('trashData')
    )->toThrow(ModelNotFoundException::class);

    expect(fn () => Livewire::actingAs($userB)
        ->test(Products::class)
        ->call('edit', $productA->id)
    )->toThrow(ModelNotFoundException::class);

    $customerB = Party::create([
        'user_id' => $userB->id,
        'party_type' => 1,
        'name' => 'Customer B',
        'is_active' => true,
    ]);

    expect(fn () => Livewire::actingAs($userB)
        ->test(Transac::class, ['id' => $customerB->id])
        ->set('vid', $txnA->id)
        ->call('trashData')
    )->toThrow(ModelNotFoundException::class);

    expect(Party::find($customerA->id))->not->toBeNull();
    expect(Party::find($supplierA->id))->not->toBeNull();
    expect(Product::find($productA->id))->not->toBeNull();
    expect(Transaction::find($txnA->id))->not->toBeNull();
});
