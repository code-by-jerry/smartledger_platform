<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public static function applyTransactionStock(Transaction $transaction): void
    {
        DB::transaction(function () use ($transaction) {
            self::reverseTransactionStock($transaction);

            if (! in_array($transaction->trans_type, ['Item Out', 'Item In', 'Sales Return', 'Purchase Return'], true)) {
                return;
            }

            $items = is_string($transaction->items)
                ? (json_decode($transaction->items, true) ?? [])
                : ($transaction->items ?? []);

            $userId = $transaction->party?->user_id ?? auth()->id();
            $isIn = in_array($transaction->trans_type, ['Item In', 'Sales Return'], true);

            foreach ($items as $item) {
                $productId = $item['product_id'] ?? null;
                $qty = (float) ($item['item_quantity'] ?? 0);
                if (! $productId || $qty <= 0) {
                    continue;
                }

                $product = Product::ownedBy($userId)
                    ->lockForUpdate()
                    ->find($productId);

                if (! $product) {
                    continue;
                }

                if ($isIn) {
                    $product->stock_qty = (float) $product->stock_qty + $qty;
                } else {
                    if ((float) $product->stock_qty < $qty) {
                        throw ValidationException::withMessages([
                            'items' => "Insufficient stock for {$product->name} (available: {$product->stock_qty}).",
                        ]);
                    }
                    $product->stock_qty = (float) $product->stock_qty - $qty;
                }
                $product->save();

                StockMovement::create([
                    'user_id' => $product->user_id,
                    'product_id' => $product->id,
                    'transaction_id' => $transaction->id,
                    'type' => $isIn ? 'in' : 'out',
                    'quantity' => $qty,
                    'balance_after' => $product->stock_qty,
                    'note' => $transaction->trans_type . ' #' . $transaction->id,
                ]);
            }
        });
    }

    public static function reverseTransactionStock(Transaction $transaction): void
    {
        $movements = StockMovement::where('transaction_id', $transaction->id)->get();
        if ($movements->isEmpty()) {
            return;
        }

        foreach ($movements as $movement) {
            $product = Product::lockForUpdate()->find($movement->product_id);
            if ($product) {
                if ($movement->type === 'out') {
                    $product->stock_qty = (float) $product->stock_qty + (float) $movement->quantity;
                } elseif ($movement->type === 'in') {
                    $product->stock_qty = (float) $product->stock_qty - (float) $movement->quantity;
                }
                $product->save();
            }
            $movement->delete();
        }
    }

    public static function adjustStock(Product $product, float $quantity, string $type = 'adjust', ?string $note = null): void
    {
        DB::transaction(function () use ($product, $quantity, $type, $note) {
            $locked = Product::ownedBy()->lockForUpdate()->findOrFail($product->id);

            if ($type === 'in') {
                $locked->stock_qty = (float) $locked->stock_qty + abs($quantity);
            } elseif ($type === 'out') {
                if ((float) $locked->stock_qty < abs($quantity)) {
                    throw ValidationException::withMessages([
                        'adjust_qty' => "Insufficient stock for {$locked->name} (available: {$locked->stock_qty}).",
                    ]);
                }
                $locked->stock_qty = (float) $locked->stock_qty - abs($quantity);
            } else {
                if ($quantity < 0) {
                    throw ValidationException::withMessages([
                        'adjust_qty' => 'Stock quantity cannot be negative.',
                    ]);
                }
                $locked->stock_qty = $quantity;
            }

            $locked->save();

            StockMovement::create([
                'user_id' => $locked->user_id,
                'product_id' => $locked->id,
                'transaction_id' => null,
                'type' => $type,
                'quantity' => abs($quantity),
                'balance_after' => $locked->stock_qty,
                'note' => $note ?? 'Manual adjustment',
            ]);
        });
    }
}
