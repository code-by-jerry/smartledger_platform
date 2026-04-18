<?php

namespace App\Livewire\Pages;

use App\Models\Party;
use Livewire\Component;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render()
    {
        $userId = auth()->id();

        $customers = Party::where('party_type', 1)
            ->where('user_id', $userId)
            ->where('is_active', true)
            ->get();

        $suppliers = Party::where('party_type', 2)
            ->where('user_id', $userId)
            ->where('is_active', true)
            ->get();

        $partyIds = $customers->pluck('id')->merge($suppliers->pluck('id'))->toArray();

        $allTransactions = Transaction::with('party')
            ->whereIn('party_id', $partyIds)
            ->orderBy('created_at', 'desc')
            ->get();

        $recentTransactions = $allTransactions->take(10);
        $totalTransactions = $allTransactions->count();
        $totalAmount = $allTransactions->sum('amount');
        $totalReceived = $allTransactions->where('trans_type', 'Amount Received')->sum('amount');
        $totalDisbursed = $allTransactions->where('trans_type', 'Item Out')->sum('amount');
        $averageTransaction = $totalTransactions ? $totalAmount / $totalTransactions : 0;

        $transactionTypeCounts = [
            'Amount Received' => $allTransactions->where('trans_type', 'Amount Received')->count(),
            'Item Out' => $allTransactions->where('trans_type', 'Item Out')->count(),
        ];

        $transactionTypeAmounts = [
            'Amount Received' => $allTransactions->where('trans_type', 'Amount Received')->sum('amount'),
            'Item Out' => $allTransactions->where('trans_type', 'Item Out')->sum('amount'),
        ];

        $monthlyData = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyTransactions = $allTransactions->filter(fn($transaction) =>
                $transaction->created_at->year === $date->year &&
                $transaction->created_at->month === $date->month
            );

            $monthlyData->push([
                'month' => $date->format('M Y'),
                'count' => $monthlyTransactions->count(),
                'amount' => $monthlyTransactions->sum('amount'),
            ]);
        }

        $transactionGroups = $allTransactions->groupBy('party_id');

        $customers = $customers->map(function ($customer) use ($transactionGroups) {
            $transactions = $transactionGroups->get($customer->id, collect());
            $totalCredit = 0;
            $totalDebit = 0;

            foreach ($transactions as $transaction) {
                $items = json_decode($transaction->items, true) ?? [];
                $itemTotal = array_sum(array_map(fn($item) => ($item['item_quantity'] ?? 0) * ($item['item_price'] ?? 0), $items));

                if ($transaction->trans_type === 'Amount Received') {
                    $totalCredit += $transaction->amount + $itemTotal;
                } elseif ($transaction->trans_type === 'Item Out') {
                    $totalDebit += $transaction->amount + $itemTotal;
                }
            }

            $customer->totalCredit = $totalCredit;
            $customer->totalDebit = $totalDebit;
            $customer->balance = $totalCredit - $totalDebit;

            return $customer;
        });

        $suppliers = $suppliers->map(function ($supplier) use ($transactionGroups) {
            $transactions = $transactionGroups->get($supplier->id, collect());
            $totalCredit = 0;
            $totalDebit = 0;

            foreach ($transactions as $transaction) {
                $items = json_decode($transaction->items, true) ?? [];
                $itemTotal = array_sum(array_map(fn($item) => ($item['item_quantity'] ?? 0) * ($item['item_price'] ?? 0), $items));

                if ($transaction->trans_type === 'Amount Received') {
                    $totalCredit += $transaction->amount + $itemTotal;
                } elseif ($transaction->trans_type === 'Item Out') {
                    $totalDebit += $transaction->amount + $itemTotal;
                }
            }

            $supplier->totalCredit = $totalCredit;
            $supplier->totalDebit = $totalDebit;
            $supplier->balance = $totalCredit - $totalDebit;

            return $supplier;
        });

        $customerBalance = $customers->sum('balance');
        $supplierBalance = $suppliers->sum('balance');

        $customerReceivable = $customers->where('balance', '>', 0)->sum('balance');
        $customerPayable = abs($customers->where('balance', '<', 0)->sum('balance'));
        $supplierReceivable = $suppliers->where('balance', '>', 0)->sum('balance');
        $supplierPayable = abs($suppliers->where('balance', '<', 0)->sum('balance'));

        $topCustomers = $customers->sortByDesc('balance')->take(5);
        $topSuppliers = $suppliers->sortByDesc('balance')->take(5);

        return view('livewire.pages.dashboard')->layout('layouts.web')->with([
            'customers' => $customers,
            'suppliers' => $suppliers,
            'customerBalance' => $customerBalance,
            'supplierBalance' => $supplierBalance,
            'totalTransactions' => $totalTransactions,
            'totalAmount' => $totalAmount,
            'totalReceived' => $totalReceived,
            'totalDisbursed' => $totalDisbursed,
            'averageTransaction' => $averageTransaction,
            'customerReceivable' => $customerReceivable,
            'customerPayable' => $customerPayable,
            'supplierReceivable' => $supplierReceivable,
            'supplierPayable' => $supplierPayable,
            'recentTransactions' => $recentTransactions,
            'monthlyData' => $monthlyData,
            'transactionTypeCounts' => $transactionTypeCounts,
            'transactionTypeAmounts' => $transactionTypeAmounts,
            'topCustomers' => $topCustomers,
            'topSuppliers' => $topSuppliers,
        ]);
    }
}
