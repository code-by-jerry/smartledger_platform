<?php

namespace App\Exports;

use App\Models\Transaction;
use App\Services\BalanceService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class TransactionsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $transactions;

    public function __construct($transactions)
    {
        $this->transactions = $transactions;
    }

    public function collection()
    {
        $data = [];
        $totalCredit = 0;
        $totalDebit = 0;

        $partyType = (int) ($this->transactions->first()?->party?->party_type ?? 1);

        foreach ($this->transactions as $index => $transaction) {
            $items = json_decode($transaction->items, true) ?? [];
            $parts = BalanceService::creditAndDebit($transaction);
            $debit = $parts['debit'];
            $credit = $parts['credit'];

            $totalDebit += $debit;
            $totalCredit += $credit;
            $running = $totalCredit - $totalDebit;

            $data[] = [
                'Serial' => $index + 1,
                'Type' => $transaction->trans_type,
                'Items' => collect($items)->pluck('item_name')->implode(', '),
                'Quantity' => collect($items)->sum('item_quantity'),
                'Debit' => $debit ? '₹ ' . number_format($debit, 2) : '',
                'Credit' => $credit ? '₹ ' . number_format($credit, 2) : '',
                'Balance' => '₹ ' . number_format(abs($running), 2) . ' (' . BalanceService::labelForParty($partyType, $running) . ')',
                'Date' => $transaction->date,
            ];
        }

        $finalBal = $totalCredit - $totalDebit;
        $data[] = [
            'Serial' => '',
            'Type' => 'Total',
            'Items' => '',
            'Quantity' => '',
            'Debit' => '₹ ' . number_format($totalDebit, 2),
            'Credit' => '₹ ' . number_format($totalCredit, 2),
            'Balance' => '₹ ' . number_format(abs($finalBal), 2) . ' (' . BalanceService::labelForParty($partyType, $finalBal) . ')',
            'Date' => '',
        ];

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'Serial',
            'Type',
            'Items',
            'Quantity',
            'Debit',
            'Credit',
            'Balance',
            'Date',
        ];
    }
}
