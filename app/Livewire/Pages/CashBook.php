<?php

namespace App\Livewire\Pages;

use App\Models\Expense;
use App\Models\Party;
use App\Models\Transaction;
use App\Services\BalanceService;
use Carbon\Carbon;
use Livewire\Component;

class CashBook extends Component
{
    public string $dateFilter = 'today';
    public string $paymentMethod = 'all';

    public function render()
    {
        $partyIds = Party::ownedBy()->pluck('id');

        $txnQuery = Transaction::with('party:id,name,party_type')
            ->whereIn('party_id', $partyIds)
            ->where('active_id', true)
            ->whereIn('trans_type', ['Amount Received', 'Amount Paid']);

        $expQuery = Expense::ownedBy();

        $this->applyDate($txnQuery, 'date');
        $this->applyDate($expQuery, 'date');

        if ($this->paymentMethod !== 'all') {
            $txnQuery->where('payment_method', $this->paymentMethod);
            $expQuery->where('payment_method', $this->paymentMethod);
        }

        $transactions = $txnQuery->orderBy('date', 'desc')->get();
        $expenses = $expQuery->orderBy('date', 'desc')->get();

        $entries = collect();
        $totalIn = 0.0;
        $totalOut = 0.0;
        $byMode = [];

        foreach ($transactions as $txn) {
            $amt = (float) $txn->amount + BalanceService::itemTotal($txn->items);
            $mode = $txn->payment_method ?: 'Cash';
            $isIn = $txn->trans_type === 'Amount Received';

            if ($isIn) {
                $totalIn += $amt;
                $byMode[$mode] = ($byMode[$mode] ?? 0) + $amt;
            } else {
                $totalOut += $amt;
                $byMode[$mode] = ($byMode[$mode] ?? 0) - $amt;
            }

            $entries->push([
                'date' => Carbon::parse($txn->date),
                'label' => $txn->party?->name ?? 'Party',
                'category' => $txn->trans_type,
                'mode' => $mode,
                'in' => $isIn ? $amt : 0.0,
                'out' => $isIn ? 0.0 : $amt,
                'note' => $txn->desc !== '-' ? $txn->desc : ($txn->invoice_number ?? ''),
            ]);
        }

        foreach ($expenses as $exp) {
            $amt = (float) $exp->amount;
            $mode = $exp->payment_method ?: 'Cash';
            $totalOut += $amt;
            $byMode[$mode] = ($byMode[$mode] ?? 0) - $amt;

            $entries->push([
                'date' => Carbon::parse($exp->date),
                'label' => $exp->category,
                'category' => 'Expense',
                'mode' => $mode,
                'in' => 0.0,
                'out' => $amt,
                'note' => $exp->note ?? '',
            ]);
        }

        return view('livewire.pages.cash-book')->layout('layouts.web')->with([
            'entries' => $entries->sortByDesc('date')->values(),
            'totalIn' => $totalIn,
            'totalOut' => $totalOut,
            'netCash' => $totalIn - $totalOut,
            'byMode' => $byMode,
        ]);
    }

    protected function applyDate($query, string $column): void
    {
        switch ($this->dateFilter) {
            case 'today':
                $query->whereDate($column, Carbon::today());
                break;
            case 'yesterday':
                $query->whereDate($column, Carbon::yesterday());
                break;
            case 'last_7_days':
                $query->whereDate($column, '>=', Carbon::now()->subDays(7));
                break;
            case 'last_30_days':
                $query->whereDate($column, '>=', Carbon::now()->subDays(30));
                break;
        }
    }
}
