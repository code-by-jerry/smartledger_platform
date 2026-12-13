<?php

use App\Livewire\GlobalSearch;
use App\Livewire\Pages\Transac;
use App\Models\Party;
use App\Models\Product;
use App\Models\User;
use Livewire\Livewire;

it('removes legacy /dash route', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/dash')
        ->assertNotFound();
});

it('searches owned customers and suppliers by name or phone in GlobalSearch', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    Party::create([
        'user_id' => $userA->id,
        'party_type' => 1,
        'name' => 'Ramesh Traders',
        'phone' => '9876543210',
        'is_active' => true,
    ]);

    Party::create([
        'user_id' => $userB->id,
        'party_type' => 1,
        'name' => 'Other User Party',
        'phone' => '9876500000',
        'is_active' => true,
    ]);

    Livewire::actingAs($userA)
        ->test(GlobalSearch::class)
        ->set('query', '98765')
        ->assertSee('Ramesh Traders')
        ->assertDontSee('Other User Party');
});

it('opens quick Sale/Payment entry with today date and creates quick product inline', function () {
    $user = User::factory()->create();
    $customer = Party::create([
        'user_id' => $user->id,
        'party_type' => 1,
        'name' => 'Buyer',
        'is_active' => true,
    ]);

    Livewire::actingAs($user)
        ->test(Transac::class, ['id' => $customer->id])
        ->call('openEntry', 'Item Out')
        ->assertSet('trans_type', 'Item Out')
        ->assertSet('date', now()->format('Y-m-d'))
        ->assertSet('showEditModal', true)
        ->set('quickProductName', 'Instant Tea')
        ->set('quickProductSalePrice', 45)
        ->set('quickProductStock', 12)
        ->call('createQuickProduct')
        ->assertHasNoErrors();

    $product = Product::where('name', 'Instant Tea')->first();
    expect($product)->not->toBeNull();
    expect((float) $product->stock_qty)->toBe(12.0);
});
