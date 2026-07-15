<?php

namespace App\Services;

use App\Models\Party;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AgingService
{
    /**
     * FIFO aging of outstanding balances.
     * Customers: Item Out unpaid by Amount Received (receivable).
     * Suppliers: Item In unpaid by Amount Paid (payable).
     * Uses debit entries settled by credit entries chronologically.
     */
    public static function forUser(?int $userId = null, int $partyType = 1): array
    {
        $userId ??= auth()->id();

        $parties = Party::query()
            ->where('user_id', $userId)
            ->where('party_type', $partyType)
            ->where('is_active', true)
            ->with(['transactions' => fn ($q) => $q->where('active_id', true)->orderBy('date')->orderBy('id')])
            ->get();

        $rows = collect();
        $totals = [
            'current' => 0.0,
            'days_31_60' => 0.0,
            'days_61_90' => 0.0,
            'days_90_plus' => 0.0,
            'total' => 0.0,
        ];

        foreach ($parties as $party) {
            $aged = self::ageParty($party->transactions, $party);
            if ($aged['total'] <= 0) {
                continue;
            }

            $rows->push($aged);
            $totals['current'] += $aged['current'];
            $totals['days_31_60'] += $aged['days_31_60'];
            $totals['days_61_90'] += $aged['days_61_90'];
            $totals['days_90_plus'] += $aged['days_90_plus'];
            $totals['total'] += $aged['total'];
        }

        return [
            'rows' => $rows->sortByDesc('total')->values(),
            'totals' => $totals,
        ];
    }

    public static function ageParty(Collection $transactions, Party $party): array
    {
        $openDebits = [];

        foreach ($transactions as $transaction) {
            $parts = BalanceService::creditAndDebit($transaction);

            if ($parts['debit'] > 0) {
                $openDebits[] = [
                    'date' => Carbon::parse($transaction->date),
                    'remaining' => $parts['debit'],
                ];
            }

            if ($parts['credit'] > 0) {
                $creditLeft = $parts['credit'];
                foreach ($openDebits as &$debit) {
                    if ($creditLeft <= 0) {
                        break;
                    }
                    if ($debit['remaining'] <= 0) {
                        continue;
                    }
                    $applied = min($debit['remaining'], $creditLeft);
                    $debit['remaining'] -= $applied;
                    $creditLeft -= $applied;
                }
                unset($debit);
            }
        }

        $buckets = [
            'current' => 0.0,
            'days_31_60' => 0.0,
            'days_61_90' => 0.0,
            'days_90_plus' => 0.0,
        ];

        $today = Carbon::today();
        foreach ($openDebits as $debit) {
            if ($debit['remaining'] <= 0) {
                continue;
            }
            $days = $debit['date']->diffInDays($today);
            if ($days <= 30) {
                $buckets['current'] += $debit['remaining'];
            } elseif ($days <= 60) {
                $buckets['days_31_60'] += $debit['remaining'];
            } elseif ($days <= 90) {
                $buckets['days_61_90'] += $debit['remaining'];
            } else {
                $buckets['days_90_plus'] += $debit['remaining'];
            }
        }

        $total = array_sum($buckets);

        return [
            'party_id' => $party->id,
            'name' => $party->name,
            'phone' => $party->phone,
            'current' => round($buckets['current'], 2),
            'days_31_60' => round($buckets['days_31_60'], 2),
            'days_61_90' => round($buckets['days_61_90'], 2),
            'days_90_plus' => round($buckets['days_90_plus'], 2),
            'total' => round($total, 2),
        ];
    }
}
