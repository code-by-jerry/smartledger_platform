<?php

namespace App\Imports;

use App\Models\Transaction;
use App\Services\InventoryService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TransactionsImport implements ToCollection, WithHeadingRow
{
    public function __construct(protected int $partyId)
    {
    }

    public function collection(Collection $rows): void
    {
        $errors = [];
        $prepared = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2; // +1 for 1-based, +1 for heading row
            $data = $row instanceof Collection ? $row->toArray() : (array) $row;

            // Skip completely empty rows
            if (collect($data)->filter(fn ($v) => $v !== null && $v !== '')->isEmpty()) {
                continue;
            }

            $validator = Validator::make($data, [
                'trans_type' => 'required|string|in:Item Out,Amount Received,Item In,Amount Paid',
                'amount' => 'required|numeric|min:0',
                'date' => 'nullable|date',
                'desc' => 'nullable|string',
                'bill_no' => 'nullable|string|max:50',
                'payment_method' => 'nullable|string|max:50',
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $msg) {
                    $errors[] = "Row {$rowNumber}: {$msg}";
                }
                continue;
            }

            $items = null;
            if (! empty($data['items'])) {
                $decoded = is_string($data['items']) ? json_decode($data['items'], true) : $data['items'];
                if (! is_array($decoded)) {
                    $errors[] = "Row {$rowNumber}: items must be valid JSON.";
                    continue;
                }
                $items = json_encode($decoded);
            }

            $prepared[] = [
                'party_id' => $this->partyId,
                'amount' => $data['amount'],
                'trans_type' => $data['trans_type'],
                'desc' => $data['desc'] ?? '-',
                'date' => ! empty($data['date']) ? Carbon::parse($data['date']) : now(),
                'bill_no' => $data['bill_no'] ?? null,
                'payment_method' => $data['payment_method'] ?? null,
                'items' => $items,
                'active_id' => isset($data['active_id']) ? (int) (bool) $data['active_id'] : 1,
            ];
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['file' => $errors]);
        }

        DB::transaction(function () use ($prepared) {
            foreach ($prepared as $payload) {
                $txn = Transaction::create($payload);
                $txn->load('party');
                InventoryService::applyTransactionStock($txn);
            }
        });
    }
}
