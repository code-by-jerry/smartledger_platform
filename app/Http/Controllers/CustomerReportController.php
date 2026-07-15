<?php

namespace App\Http\Controllers;

use App\Models\Party;
use App\Models\Transaction;
use App\Services\BalanceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CustomerReportController extends Controller
{
    public function exportPDF(Request $request)
    {
        $query = Party::ownedBy()
            ->where('is_active', true)
            ->where('party_type', 1);

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('phone', 'like', '%' . $request->search . '%')
                    ->orWhere('adrs_1', 'like', '%' . $request->search . '%')
                    ->orWhere('gstin', 'like', '%' . $request->search . '%')
                    ->orWhere('other', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->start_date && $request->end_date) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $list = $query->with('transactions')->get();

        $totalCreditSum = 0;
        $totalDebitSum = 0;
        $balanceSum = 0;

        foreach ($list as $party) {
            BalanceService::applyToParty($party, $party->transactions);
            $totalCreditSum += $party->totalCredit;
            $totalDebitSum += $party->totalDebit;
            $balanceSum += $party->balance;
        }

        $pdf = PDF::loadView('pdf.customerReport', [
            'list' => $list,
            'totalCreditSum' => $totalCreditSum,
            'totalDebitSum' => $totalDebitSum,
            'balanceSum' => $balanceSum,
            'reportTitle' => 'CUSTOMER CREDIT DEBIT REPORT',
        ]);

        return $pdf->stream('customers.pdf');
    }
}
