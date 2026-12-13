<?php

namespace App\Http\Controllers;

use App\Models\Party;
use App\Models\Transaction;
use App\Services\BalanceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransController extends Controller
{
    public function generatePDF(Request $request, $partyId)
    {
        $party = Party::ownedBy()->findOrFail($partyId);

        $searchTerm = $request->query('searchTerm');
        $dateFilter = $request->query('dateFilter', 'all');
        $startDate = $request->query('startDate');
        $endDate = $request->query('endDate');

        $query = Transaction::where('party_id', $party->id);

        if ($searchTerm) {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('trans_type', 'like', '%' . $searchTerm . '%')
                    ->orWhere('payment_method', 'like', '%' . $searchTerm . '%')
                    ->orWhere('bill_no', 'like', '%' . $searchTerm . '%')
                    ->orWhere('desc', 'like', '%' . $searchTerm . '%')
                    ->orWhere('date', 'like', '%' . $searchTerm . '%')
                    ->orWhere('amount', 'like', '%' . $searchTerm . '%');
            });
        }

        if ($dateFilter != 'all') {
            switch ($dateFilter) {
                case 'today':
                    $query->whereDate('date', Carbon::today());
                    break;
                case 'yesterday':
                    $query->whereDate('date', Carbon::yesterday());
                    break;
                case 'last_15_days':
                    $query->whereDate('date', '>=', Carbon::now()->subDays(15));
                    break;
                case 'last_30_days':
                    $query->whereDate('date', '>=', Carbon::now()->subDays(30));
                    break;
                case 'last_90_days':
                    $query->whereDate('date', '>=', Carbon::now()->subDays(90));
                    break;
                case 'last_180_days':
                    $query->whereDate('date', '>=', Carbon::now()->subDays(180));
                    break;
                case 'custom_range':
                    if ($startDate && $endDate) {
                        $startDate = Carbon::parse($startDate)->startOfDay();
                        $endDate = Carbon::parse($endDate)->endOfDay();
                        $query->whereBetween('date', [$startDate, $endDate]);
                    }
                    break;
            }
        }

        $transactions = $query->orderBy('date', 'asc')->get()->map(function ($transaction) {
            $parts = BalanceService::creditAndDebit($transaction);
            $transaction->items = is_string($transaction->items)
                ? (json_decode($transaction->items, true) ?? [])
                : ($transaction->items ?? []);
            $transaction->item_amount_total = BalanceService::itemTotal($transaction->items);
            $transaction->credit = $parts['credit'];
            $transaction->debit = $parts['debit'];

            return $transaction;
        });

        $cumulativeBalance = 0;
        foreach ($transactions as $transaction) {
            $cumulativeBalance += $transaction->credit - $transaction->debit;
            $transaction->balance = $cumulativeBalance;
        }

        $totalCredit = $transactions->sum('credit');
        $totalDebit = $transactions->sum('debit');
        $totalBalance = $transactions->last()->balance ?? 0;

        $pdf = Pdf::loadView('pdf.transactionReport', [
            'transactions' => $transactions,
            'party' => $party,
            'totalCredit' => $totalCredit,
            'totalDebit' => $totalDebit,
            'totalBalance' => $totalBalance,
        ]);

        return $pdf->stream('transactions.pdf');
    }

    public function generateInvoicePDF(int $transactionId)
    {
        $transaction = Transaction::where('id', $transactionId)
            ->whereHas('party', fn ($q) => $q->ownedBy())
            ->with('party.business')
            ->firstOrFail();

        $items = is_string($transaction->items)
            ? (json_decode($transaction->items, true) ?? [])
            : ($transaction->items ?? []);

        $subtotal = (float) $transaction->amount + BalanceService::itemTotal($items);
        $grandTotal = $subtotal + (float) ($transaction->gst_amount ?? 0);

        $pdf = Pdf::loadView('pdf.invoice', [
            'transaction' => $transaction,
            'party' => $transaction->party,
            'business' => $transaction->party?->business,
            'items' => $items,
            'subtotal' => $subtotal,
            'grandTotal' => $grandTotal,
        ]);

        $filename = ($transaction->invoice_number ?: 'document-' . $transaction->id) . '.pdf';

        return $pdf->stream($filename);
    }
}
