<?php

namespace App\Livewire\Pages;

use App\Exports\SupplierExport;
use App\Models\Party;
use App\Services\BalanceService;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class Supplier extends Component
{
    use WithPagination;

    public $showEditModal = false;
    public bool $showDeleteModal = false;
    public $vid = '';
    public $party_type = 2;
    public $name = '';
    public $phone = '';
    public $email = '';
    public $adrs_1 = '';
    public $gstin = '';
    public $other = '';
    public $opening_balance = 0;
    public $opening_balance_type = 'give';
    public $is_active = true;
    public $search = '';
    public $start_date;
    public $end_date;

    public function rules(): array
    {
        return [
            'party_type' => 'required|in:1,2',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'adrs_1' => 'nullable|string|max:500',
            'gstin' => 'nullable|string|max:20',
            'other' => 'nullable|string|max:50',
            'opening_balance' => 'nullable|numeric|min:0',
            'opening_balance_type' => 'nullable|in:get,give',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function validationAttributes()
    {
        return [
            'party_type' => 'Party Type',
            'name' => 'Name',
            'phone' => 'Phone',
            'email' => 'Email',
            'adrs_1' => 'Address',
            'gstin' => 'GSTIN',
            'other' => 'Status',
            'is_active' => 'Active Status',
        ];
    }

    public function save()
    {
        $this->showEditModal = true;
    }

    public function getSave()
    {
        abort_unless(auth()->user()->canEditRecords(), 403);
        $this->validate();

        if ($this->other == 'Closed') {
            $this->is_active = 0;
        }

        $payload = [
            'party_type' => $this->party_type,
            'name' => $this->name,
            'phone' => $this->phone ?: null,
            'email' => $this->email ?: null,
            'adrs_1' => $this->adrs_1 ?: null,
            'gstin' => $this->gstin ?: null,
            'other' => $this->other ?: 'New',
            'opening_balance' => $this->opening_balance ?: 0,
            'opening_balance_type' => $this->opening_balance_type ?: 'give',
            'user_id' => auth()->id(),
            'business_id' => auth()->user()->business_id,
            'is_active' => $this->is_active ? 1 : 0,
        ];

        if ($this->vid == '') {
            Party::create($payload);
            $message = 'Saved';
        } else {
            $obj = Party::ownedBy()->findOrFail($this->vid);
            $obj->update($payload);
            $message = 'Updated';
        }

        $this->dispatch('notify', ...['type' => 'success', 'content' => $message . ' Successfully']);
        $this->clearFields();
        $this->showEditModal = false;
    }

    public function edit($id): void
    {
        $this->clearFields();
        $this->getObj($id);
        $this->showEditModal = true;
    }

    public function getObj($id)
    {
        if (! $id) {
            return null;
        }

        $obj = Party::ownedBy()->find($id);
        if (! $obj) {
            return null;
        }

        $this->vid = $obj->id;
        $this->party_type = $obj->party_type;
        $this->name = $obj->name;
        $this->phone = $obj->phone;
        $this->email = $obj->email;
        $this->adrs_1 = $obj->adrs_1;
        $this->gstin = $obj->gstin;
        $this->other = $obj->other;
        $this->opening_balance = $obj->opening_balance ?? 0;
        $this->opening_balance_type = $obj->opening_balance_type ?: 'give';
        $this->is_active = $obj->is_active;

        return $obj;
    }

    public function clearFields(): void
    {
        $this->vid = '';
        $this->party_type = 2;
        $this->name = '';
        $this->phone = '';
        $this->email = '';
        $this->adrs_1 = '';
        $this->gstin = '';
        $this->other = '';
        $this->opening_balance = 0;
        $this->opening_balance_type = 'give';
        $this->is_active = true;
    }

    public function getDelete($id): void
    {
        if ($id) {
            $this->clearFields();
            $this->getObj($id);
            $this->showDeleteModal = true;
        }
    }

    public function trashData()
    {
        abort_unless(auth()->user()->canDeleteRecords(), 403);
        if ($this->vid) {
            $obj = Party::ownedBy()->findOrFail($this->vid);
            if ($obj->transactions()->exists()) {
                $this->dispatch('notify', ...['type' => 'error', 'content' => 'Cannot delete supplier with transaction history.']);
                $this->showDeleteModal = false;
                $this->clearFields();
                return;
            }
            $obj->delete();
            $this->showDeleteModal = false;
            $this->clearFields();
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function applyDateFilter()
    {
        $this->resetPage();
    }

    public function export()
    {
        $query = Party::ownedBy()
            ->where('is_active', true)
            ->where('party_type', 2)
            ->with('transactions')
            ->get();

        $totalCreditSum = 0;
        $totalDebitSum = 0;
        $balanceSum = 0;

        foreach ($query as $party) {
            BalanceService::applyToParty($party, $party->transactions);
            $totalCreditSum += $party->totalCredit;
            $totalDebitSum += $party->totalDebit;
            $balanceSum += $party->balance;
        }

        $fileName = 'supplier_balances_' . now()->format('Y_m_d_H_i_s') . '.xlsx';

        return Excel::download(
            new SupplierExport($query, $totalCreditSum, $totalDebitSum, $balanceSum),
            $fileName
        );
    }

    public function render()
    {
        $query = Party::ownedBy()->where('party_type', 2);

        if ($this->is_active === false) {
            $query->where('is_active', false);
        } else {
            $query->where('is_active', true);
        }

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('phone', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('gstin', 'like', '%' . $this->search . '%')
                    ->orWhere('other', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->start_date && $this->end_date) {
            $startDate = Carbon::parse($this->start_date)->startOfDay();
            $endDate = Carbon::parse($this->end_date)->endOfDay();
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $list = $query->with('transactions')->paginate(10);

        $totalCreditSum = 0;
        $totalDebitSum = 0;
        $balanceSum = 0;

        foreach ($list as $party) {
            BalanceService::applyToParty($party, $party->transactions);
            $totalCreditSum += $party->totalCredit;
            $totalDebitSum += $party->totalDebit;
            $balanceSum += $party->balance;
        }

        return view('livewire.pages.supplier')->layout('layouts.web')->with([
            'list' => $list,
            'totalCreditSum' => $totalCreditSum,
            'totalDebitSum' => $totalDebitSum,
            'balanceSum' => $balanceSum,
        ]);
    }

    public function toggleInactiveFilter()
    {
        $this->is_active = ! $this->is_active;
        $this->resetPage();
    }
}
