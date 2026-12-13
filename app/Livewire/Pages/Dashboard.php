<?php

namespace App\Livewire\Pages;

use App\Models\Party;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\AgingService;
use App\Services\BalanceService;
use Livewire\Component;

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
        $totalPaid = $allTransactions->where('trans_type', 'Amount Paid')->sum('amount');
        $totalDisbursed = $allTransactions->where('trans_type', 'Item Out')->sum('amount');
        $totalPurchased = $allTransactions->where('trans_type', 'Item In')->sum('amount');
        $averageTransaction = $totalTransactions ? $totalAmount / $totalTransactions : 0;

        $transactionTypeCounts = [
            'Item Out' => $allTransactions->where('trans_type', 'Item Out')->count(),
            'Amount Received' => $allTransactions->where('trans_type', 'Amount Received')->count(),
            'Item In' => $allTransactions->where('trans_type', 'Item In')->count(),
            'Amount Paid' => $allTransactions->where('trans_type', 'Amount Paid')->count(),
        ];

        $transactionTypeAmounts = [
            'Item Out' => $allTransactions->where('trans_type', 'Item Out')->sum('amount'),
            'Amount Received' => $allTransactions->where('trans_type', 'Amount Received')->sum('amount'),
            'Item In' => $allTransactions->where('trans_type', 'Item In')->sum('amount'),
            'Amount Paid' => $allTransactions->where('trans_type', 'Amount Paid')->sum('amount'),
        ];

        $monthlyData = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthlyTransactions = $allTransactions->filter(fn ($transaction) =>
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
            return BalanceService::applyToParty(
                $customer,
                $transactionGroups->get($customer->id, collect())
            );
        });

        $suppliers = $suppliers->map(function ($supplier) use ($transactionGroups) {
            return BalanceService::applyToParty(
                $supplier,
                $transactionGroups->get($supplier->id, collect())
            );
        });

        $customerBalance = $customers->sum('balance');
        $supplierBalance = $suppliers->sum('balance');

        // Customer: negative balance = unpaid Item Out (You will get); positive = advance (You will give)
        $customerReceivable = abs($customers->where('balance', '<', 0)->sum('balance'));
        $customerPayable = $customers->where('balance', '>', 0)->sum('balance');
        // Supplier: negative balance = unpaid Item In (You will give); positive = advance (You will get)
        $supplierPayable = abs($suppliers->where('balance', '<', 0)->sum('balance'));
        $supplierReceivable = $suppliers->where('balance', '>', 0)->sum('balance');

        $topCustomers = $customers->sortByDesc('balance')->take(5);
        $topSuppliers = $suppliers->sortByDesc('balance')->take(5);

        $agingTotals = [
            'current' => 0.0,
            'days_31_60' => 0.0,
            'days_61_90' => 0.0,
            'days_90_plus' => 0.0,
            'total' => 0.0,
        ];

        foreach ($customers as $customer) {
            $activeTxns = $transactionGroups->get($customer->id, collect())
                ->where('active_id', true)
                ->sortBy([['date', 'asc'], ['id', 'asc']]);

            $aged = AgingService::ageParty($activeTxns, $customer);
            if ($aged['total'] <= 0) {
                continue;
            }

            $agingTotals['current'] += $aged['current'];
            $agingTotals['days_31_60'] += $aged['days_31_60'];
            $agingTotals['days_61_90'] += $aged['days_61_90'];
            $agingTotals['days_90_plus'] += $aged['days_90_plus'];
            $agingTotals['total'] += $aged['total'];
        }

        $productStats = Product::ownedBy($userId)
            ->where('is_active', true)
            ->selectRaw('COUNT(*) as total_count, SUM(CASE WHEN stock_qty <= low_stock_alert THEN 1 ELSE 0 END) as low_stock_count')
            ->first();

        $productCount = (int) ($productStats->total_count ?? 0);
        $lowStockCount = (int) ($productStats->low_stock_count ?? 0);

        return view('livewire.pages.dashboard')->layout('layouts.web')->with([
            'customers' => $customers,
            'suppliers' => $suppliers,
            'customerBalance' => $customerBalance,
            'supplierBalance' => $supplierBalance,
            'totalTransactions' => $totalTransactions,
            'totalAmount' => $totalAmount,
            'totalReceived' => $totalReceived,
            'totalPaid' => $totalPaid,
            'totalDisbursed' => $totalDisbursed,
            'totalPurchased' => $totalPurchased,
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
            'agingTotals' => $agingTotals,
            'productCount' => $productCount,
            'lowStockCount' => $lowStockCount,
        ]);
    }
}
