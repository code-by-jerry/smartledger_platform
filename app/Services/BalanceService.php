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
        $gst = (float) ($transaction->gst_amount ?? 0);
        $amount = (float) $transaction->amount + $itemTotal + $gst;

        // Money in / settles obligation / returns reduce debit obligation
        if (in_array($transaction->trans_type, ['Amount Received', 'Amount Paid', 'Sales Return', 'Purchase Return'], true)) {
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
        return in_array($transType, ['Item Out', 'Item In', 'Sales Return', 'Purchase Return'], true);
    }

    public static function isCreditType(string $transType): bool
    {
        return in_array($transType, ['Amount Received', 'Amount Paid', 'Sales Return', 'Purchase Return'], true);
    }

    public static function openingDelta(Party $party): float
    {
        $opening = (float) ($party->opening_balance ?? 0);
        if ($opening == 0.0) {
            return 0.0;
        }

        $type = $party->opening_balance_type ?: 'get';

        // credit - debit space: negative = "You will get" for customer / "You will give" for supplier
        if ((int) $party->party_type === 1) {
            return $type === 'get' ? -$opening : $opening;
        }

        return $type === 'give' ? -$opening : $opening;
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

        $opening = self::openingDelta($party);

        return [
            'totalCredit' => $totalCredit,
            'totalDebit' => $totalDebit,
            'openingDelta' => $opening,
            'balance' => ($totalCredit - $totalDebit) + $opening,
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

    /**
     * Human-readable direction for a party balance ("You will get" / "You will give" / "Settled").
     *
     * Note: credit = Amount Received/Paid, debit = Item Out/In, balance = credit - debit.
     * - Customer (party_type = 1): negative balance => customer owes us ("You will get"); positive => advance ("You will give").
     * - Supplier (party_type = 2): negative balance => we owe supplier ("You will give"); positive => advance ("You will get").
     */
    public static function labelForParty(int $partyType, float $balance): string
    {
        if (round($balance, 2) == 0.0) {
            return 'Settled';
        }

        if ($partyType === 1) {
            return $balance < 0 ? 'You will get' : 'You will give';
        }

        return $balance < 0 ? 'You will give' : 'You will get';
    }

    /**
     * True when the net direction is "You will get", false for "You will give", null when settled.
     */
    public static function isGetForParty(int $partyType, float $balance): ?bool
    {
        if (round($balance, 2) == 0.0) {
            return null;
        }

        return $partyType === 1 ? $balance < 0 : $balance > 0;
    }
}
