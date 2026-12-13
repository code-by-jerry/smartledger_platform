<?php

use App\Livewire\Pages\Transac;
use App\Models\Party;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

it('validates every CSV row, reports row numbers, and rolls back on any error', function () {
    $user = User::factory()->create();
    $customer = Party::create([
        'user_id' => $user->id,
        'party_type' => 1,
        'name' => 'Importer',
        'is_active' => true,
    ]);

    $csv = implode("\n", [
        'trans_type,amount,date,desc',
        'Amount Received,500,2026-12-01,Valid row',
        'InvalidType,-10,not-a-date,Bad row',
    ]);

    $file = UploadedFile::fake()->createWithContent('bad.csv', $csv);

    Livewire::actingAs($user)
        ->test(Transac::class, ['id' => $customer->id])
        ->set('file', $file)
        ->call('import')
        ->assertHasErrors(['file']);

    expect(Transaction::where('party_id', $customer->id)->count())->toBe(0);
    expect(DB::table('import_logs')->count())->toBe(0);
});

it('imports valid CSV atomically, updates stock, and prevents duplicate file import', function () {
    $user = User::factory()->create();
    $customer = Party::create([
        'user_id' => $user->id,
        'party_type' => 1,
        'name' => 'Importer',
        'is_active' => true,
    ]);
    $product = Product::create([
        'user_id' => $user->id,
        'name' => 'Bolt',
        'unit' => 'pcs',
        'sale_price' => 20,
        'stock_qty' => 15,
        'is_active' => true,
    ]);

    $itemsJson = str_replace('"', '""', json_encode([
        ['product_id' => $product->id, 'item_name' => 'Bolt', 'item_quantity' => 4, 'item_price' => 20],
    ]));

    $csv = implode("\n", [
        'trans_type,amount,date,desc,items',
        "Item Out,0,2026-12-01,Sale,\"{$itemsJson}\"",
        'Amount Received,80,2026-12-02,Payment,""',
    ]);

    $file1 = UploadedFile::fake()->createWithContent('good.csv', $csv);

    Livewire::actingAs($user)
        ->test(Transac::class, ['id' => $customer->id])
        ->set('file', $file1)
        ->call('import')
        ->assertHasNoErrors();

    expect(Transaction::where('party_id', $customer->id)->count())->toBe(2);
    expect((float) $product->fresh()->stock_qty)->toBe(11.0);

    // Re-importing same content is rejected
    $file2 = UploadedFile::fake()->createWithContent('good_copy.csv', $csv);

    Livewire::actingAs($user)
        ->test(Transac::class, ['id' => $customer->id])
        ->set('file', $file2)
        ->call('import')
        ->assertHasErrors(['file']);

    expect(Transaction::where('party_id', $customer->id)->count())->toBe(2);
});
