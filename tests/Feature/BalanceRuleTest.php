<?php

use App\Livewire\Pages\Dashboard;
use App\Models\Party;
use App\Models\Transaction;
use App\Models\User;
use App\Services\BalanceService;
use Livewire\Livewire;

it('labels unpaid customer sales as You will get and customer advances as You will give', function () {
    // Customer owes 1000 (Item Out 1000 -> balance -1000)
    expect(BalanceService::labelForParty(1, -1000.0))->toBe('You will get');
    expect(BalanceService::isGetForParty(1, -1000.0))->toBeTrue();

    // Customer overpaid / advance 200 (balance +200)
    expect(BalanceService::labelForParty(1, 200.0))->toBe('You will give');
    expect(BalanceService::isGetForParty(1, 200.0))->toBeFalse();

    // Settled
    expect(BalanceService::labelForParty(1, 0.0))->toBe('Settled');
    expect(BalanceService::isGetForParty(1, 0.0))->toBeNull();
});

it('labels unpaid supplier purchases as You will give and supplier advances as You will get', function () {
    // We owe supplier 500 (Item In 500 -> balance -500)
    expect(BalanceService::labelForParty(2, -500.0))->toBe('You will give');
    expect(BalanceService::isGetForParty(2, -500.0))->toBeFalse();

    // Advance paid to supplier 300 (balance +300)
    expect(BalanceService::labelForParty(2, 300.0))->toBe('You will get');
    expect(BalanceService::isGetForParty(2, 300.0))->toBeTrue();
});

it('shows You will get on Dashboard for unpaid customer sales', function () {
    $user = User::factory()->create();
    $customer = Party::create([
        'user_id' => $user->id,
        'party_type' => 1,
        'name' => 'Test Customer',
        'is_active' => true,
    ]);

    Transaction::create([
        'party_id' => $customer->id,
        'trans_type' => 'Item Out',
        'amount' => 1500,
        'desc' => 'Credit sale',
        'date' => now(),
        'active_id' => true,
    ]);

    Livewire::actingAs($user)
        ->test(Dashboard::class)
        ->assertViewHas('customerReceivable', 1500.0)
        ->assertViewHas('customerPayable', 0.0)
        ->assertSee('You will get');
});
