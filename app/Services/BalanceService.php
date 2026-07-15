<?php

namespace App\Services;

use App\Models\Party;
use App\Models\Transaction;
use Illuminate\Support\Collection;

class BalanceService
{
    public static function itemTotal(mixed $items): float
    {
        if (is_string($items)) {
            $items = json_decode($items, true) ?? [];
        }

        if (! is_array($items)) {
            return 0.0;
        }

        $total = 0.0;
        foreach ($items as $item) {
            $total += ((float) ($item['item_quantity'] ?? 0)) * ((float) ($item['item_price'] ?? 0));
        }

        return $total;
    }

    public static function creditAndDebit(Transaction $transaction): array
    {
        $itemTotal = self::itemTotal($transaction->items);
        $amount = (float) $transaction->amount + $itemTotal;

        // Money in / settles obligation
        if (in_array($transaction->trans_type, ['Amount Received', 'Amount Paid'], true)) {
            return ['credit' => $amount, 'debit' => 0.0];
        }

        // Goods out (customer) or goods in/purchase (supplier) — creates balance
        if (in_array($transaction->trans_type, ['Item Out', 'Item In'], true)) {
            return ['credit' => 0.0, 'debit' => $amount];
        }

        return ['credit' => 0.0, 'debit' => 0.0];
    }

    public static function hasLineItems(string $transType): bool
    {
        return in_array($transType, ['Item Out', 'Item In'], true);
    }

    public static function isCreditType(string $transType): bool
    {
        return in_array($transType, ['Amount Received', 'Amount Paid'], true);
    }

    public static function forParty(Party $party, ?Collection $transactions = null): array
    {
        $transactions ??= Transaction::where('party_id', $party->id)->get();

        $totalCredit = 0.0;
        $totalDebit = 0.0;

        foreach ($transactions as $transaction) {
            $parts = self::creditAndDebit($transaction);
            $totalCredit += $parts['credit'];
            $totalDebit += $parts['debit'];
        }

        return [
            'totalCredit' => $totalCredit,
            'totalDebit' => $totalDebit,
            'balance' => $totalCredit - $totalDebit,
        ];
    }

    public static function applyToParty(Party $party, ?Collection $transactions = null): Party
    {
        $totals = self::forParty($party, $transactions);
        $party->totalCredit = $totals['totalCredit'];
        $party->totalDebit = $totals['totalDebit'];
        $party->balance = $totals['balance'];

        return $party;
    }

    public static function summarize(Collection $transactions): array
    {
        $totalCredit = 0.0;
        $totalDebit = 0.0;

        foreach ($transactions as $transaction) {
            $parts = self::creditAndDebit($transaction);
            $totalCredit += $parts['credit'];
            $totalDebit += $parts['debit'];
        }

        return [
            'totalCredit' => round($totalCredit, 2),
            'totalDebit' => round($totalDebit, 2),
            'balance' => round($totalCredit - $totalDebit, 2),
        ];
    }

    /**
     * Attach credit, debit, running_balance on each transaction.
     * Starts from $openingBalance (for pagination continuity).
     */
    public static function withRunningBalances(Collection $transactions, float $openingBalance = 0.0): Collection
    {
        $running = $openingBalance;

        return $transactions->map(function ($transaction) use (&$running) {
            $parts = self::creditAndDebit($transaction);
            $transaction->credit = $parts['credit'];
            $transaction->debit = $parts['debit'];
            $transaction->item_total = self::itemTotal($transaction->items);
            $running += $parts['credit'] - $parts['debit'];
            $transaction->running_balance = round($running, 2);

            return $transaction;
        });
    }
}
