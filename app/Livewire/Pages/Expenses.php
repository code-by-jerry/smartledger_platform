<?php

namespace App\Livewire\Pages;

use App\Models\Expense;
use App\Models\Party;
use App\Models\Transaction;
use App\Services\BalanceService;
use Livewire\Component;
use Livewire\WithPagination;

class Expenses extends Component
{
    use WithPagination;

    public bool $showEditModal = false;
    public bool $showDeleteModal = false;
    public $vid = '';
    public string $category = '';
    public $amount = '';
    public string $payment_method = 'Cash';
    public string $date = '';
    public string $note = '';

    public function mount(): void
    {
        $this->date = now()->format('Y-m-d');
    }

    public function rules(): array
    {
        return [
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|max:50',
            'date' => 'required|date',
            'note' => 'nullable|string|max:500',
        ];
    }

    public function save(): void
    {
        $this->clearFields();
        $this->showEditModal = true;
    }

    public function getSave(): void
    {
        abort_unless(auth()->user()->canEditRecords(), 403);
        $this->validate();

        $payload = [
            'user_id' => auth()->id(),
            'business_id' => auth()->user()->business_id,
            'category' => $this->category,
            'amount' => $this->amount,
            'payment_method' => $this->payment_method,
            'date' => $this->date,
            'note' => $this->note ?: null,
        ];

        if ($this->vid === '') {
            Expense::create($payload);
            $msg = 'Expense added';
        } else {
            Expense::ownedBy()->findOrFail($this->vid)->update($payload);
            $msg = 'Expense updated';
        }

        $this->dispatch('notify', ...['type' => 'success', 'content' => $msg]);
        $this->clearFields();
        $this->showEditModal = false;
    }

    public function edit(int $id): void
    {
        $exp = Expense::ownedBy()->findOrFail($id);
        $this->vid = $exp->id;
        $this->category = $exp->category;
        $this->amount = $exp->amount;
        $this->payment_method = $exp->payment_method;
        $this->date = $exp->date->format('Y-m-d');
        $this->note = $exp->note ?? '';
        $this->showEditModal = true;
    }

    public function getDelete(int $id): void
    {
        $exp = Expense::ownedBy()->findOrFail($id);
        $this->vid = $exp->id;
        $this->showDeleteModal = true;
    }

    public function trashData(): void
    {
        abort_unless(auth()->user()->canDeleteRecords(), 403);
        if ($this->vid) {
            Expense::ownedBy()->findOrFail($this->vid)->delete();
            $this->showDeleteModal = false;
            $this->clearFields();
        }
    }

    public function clearFields(): void
    {
        $this->vid = '';
        $this->category = '';
        $this->amount = '';
        $this->payment_method = 'Cash';
        $this->date = now()->format('Y-m-d');
        $this->note = '';
    }

    public function render()
    {
        $partyIds = Party::ownedBy()->pluck('id');
        $txns = Transaction::whereIn('party_id', $partyIds)->where('active_id', true)->get();

        $sales = $txns->where('trans_type', 'Item Out')->sum(fn ($t) => (float) $t->amount + BalanceService::itemTotal($t->items));
        $salesReturns = $txns->where('trans_type', 'Sales Return')->sum(fn ($t) => (float) $t->amount + BalanceService::itemTotal($t->items));
        $purchases = $txns->where('trans_type', 'Item In')->sum(fn ($t) => (float) $t->amount + BalanceService::itemTotal($t->items));
        $purchaseReturns = $txns->where('trans_type', 'Purchase Return')->sum(fn ($t) => (float) $t->amount + BalanceService::itemTotal($t->items));

        $netSales = $sales - $salesReturns;
        $netPurchases = $purchases - $purchaseReturns;
        $totalExpenses = (float) Expense::ownedBy()->sum('amount');
        $netProfit = ($netSales - $netPurchases) - $totalExpenses;

        return view('livewire.pages.expenses')->layout('layouts.web')->with([
            'list' => Expense::ownedBy()->orderBy('date', 'desc')->paginate(10),
            'netSales' => $netSales,
            'netPurchases' => $netPurchases,
            'totalExpenses' => $totalExpenses,
            'netProfit' => $netProfit,
        ]);
    }
}
