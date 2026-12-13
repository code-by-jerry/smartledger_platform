<?php

namespace App\Livewire\Pages;

use App\Exports\TransactionsExport;
use App\Imports\TransactionsImport;
use App\Models\Party;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransType;
use App\Services\BalanceService;
use App\Services\InventoryService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class Transac extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $file;
    public $showEditModal = false;
    public bool $showDeleteModal = false;
    public $vid;
    public $party_id = '';
    public $trans_type = 'Item Out';
    public $desc = '';
    public $date = '';
    public $image = '';
    public $bill_no = '';
    public $payment_method = '';
    public $dateFilter = 'all';
    public $start_date;
    public $end_date;
    public $active_id = true;
    public $party_type = true;
    public $items = [];
    public $grandTotal = 0;
    public $amount = 0;
    public $searchTerm = '';
    public $productSearch = '';
    public $showQuickProduct = false;
    public $quickProductName = '';
    public $quickProductSalePrice = 0;
    public $quickProductPurchasePrice = 0;
    public $quickProductStock = 0;
    public $party;
    public $transaction_type;

    public function rules(): array
    {
        return [
            'party_id' => 'required|exists:parties,id',
            'trans_type' => 'required|string|in:Item Out,Amount Received,Item In,Amount Paid',
            'desc' => 'nullable|string',
            'date' => 'required|date',
            'image' => 'nullable',
            'bill_no' => 'nullable|string|max:50',
            'payment_method' => 'nullable|string|max:50',
            'amount' => 'required|numeric|min:0',
            'active_id' => 'nullable|boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'items' => 'nullable|array',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.item_name' => 'nullable|string|max:255',
            'items.*.item_quantity' => 'nullable|numeric|min:0',
            'items.*.item_price' => 'nullable|numeric|min:0',
        ];
    }

    public function validationAttributes()
    {
        return [
            'party_id' => 'Party',
            'trans_type' => 'Transaction Type',
            'desc' => 'Description',
            'date' => 'Date',
            'image' => 'Image',
            'bill_no' => 'Bill No',
            'payment_method' => 'Payment Method',
            'amount' => 'Amount',
            'active_id' => 'Active Status',
        ];
    }

    public function mount($id)
    {
        $this->party_id = $id;
        $this->party = Party::ownedBy()->findOrFail($this->party_id);
        $this->transaction_type = TransType::all();
        $this->date = now()->format('Y-m-d');
        // Supplier default: purchase; Customer default: sale
        $this->trans_type = ((int) $this->party->party_type === 2) ? 'Item In' : 'Item Out';
    }

    public function addItem()
    {
        $this->items[] = [
            'product_id' => '',
            'item_no' => '',
            'item_name' => '',
            'item_quantity' => 1,
            'item_price' => 0.00,
            'item_total' => 0.00,
        ];
    }

    public function updatedItems($value, $key)
    {
        // When product selected: items.0.product_id
        if (str_ends_with($key, 'product_id') && $value) {
            $index = (int) explode('.', $key)[0];
            $product = Product::ownedBy()->find($value);
            if ($product && isset($this->items[$index])) {
                $this->items[$index]['item_name'] = $product->name;
                $this->items[$index]['item_price'] = $this->trans_type === 'Item In'
                    ? (float) $product->purchase_price
                    : (float) $product->sale_price;
            }
        }
    }

    public function openEntry(string $transType): void
    {
        $this->clearFields();
        $this->trans_type = $transType;
        $this->date = now()->format('Y-m-d');
        if (BalanceService::hasLineItems($transType) && empty($this->items)) {
            $this->addItem();
        }
        $this->showEditModal = true;
    }

    public function createQuickProduct(): void
    {
        $this->validate([
            'quickProductName' => 'required|string|max:255',
            'quickProductSalePrice' => 'nullable|numeric|min:0',
            'quickProductPurchasePrice' => 'nullable|numeric|min:0',
            'quickProductStock' => 'nullable|numeric|min:0',
        ]);

        $product = Product::create([
            'user_id' => auth()->id(),
            'name' => $this->quickProductName,
            'unit' => 'pcs',
            'sale_price' => $this->quickProductSalePrice ?: 0,
            'purchase_price' => $this->quickProductPurchasePrice ?: 0,
            'stock_qty' => 0,
            'low_stock_alert' => 0,
            'is_active' => true,
        ]);

        if ((float) ($this->quickProductStock ?: 0) > 0) {
            InventoryService::adjustStock($product, (float) $this->quickProductStock, 'in', 'Opening stock (quick add)');
            $product->refresh();
        }

        $price = $this->trans_type === 'Item In'
            ? (float) $product->purchase_price
            : (float) $product->sale_price;

        $this->items[] = [
            'product_id' => $product->id,
            'item_no' => '',
            'item_name' => $product->name,
            'item_quantity' => 1,
            'item_price' => $price,
            'item_total' => $price,
        ];

        $this->reset(['showQuickProduct', 'quickProductName', 'quickProductSalePrice', 'quickProductPurchasePrice', 'quickProductStock']);
        $this->dispatch('notify', ...['type' => 'success', 'content' => 'Product added']);
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function save()
    {
        $this->showEditModal = true;
    }

    public function getSave()
    {
        $this->validate();

        Party::ownedBy()->findOrFail($this->party_id);

        if (! BalanceService::hasLineItems($this->trans_type)) {
            $this->items = [];
        }

        $payload = [
            'party_id' => $this->party_id,
            'trans_type' => $this->trans_type,
            'desc' => $this->desc ?: '-',
            'date' => $this->date ? Carbon::parse($this->date) : Carbon::now(),
            'amount' => $this->amount,
            'bill_no' => $this->bill_no ?: null,
            'payment_method' => $this->payment_method ?: null,
            'items' => json_encode($this->items),
            'active_id' => $this->active_id ? 1 : 0,
        ];

        if ($this->vid == '') {
            if ($this->image && ! is_string($this->image)) {
                $payload['image'] = $this->image->store('transactions', 'public');
            }
            DB::transaction(function () use ($payload) {
                $obj = Transaction::create($payload);
                $obj->load('party');
                InventoryService::applyTransactionStock($obj);
            });
            $message = 'Saved';
        } else {
            $obj = Transaction::where('id', $this->vid)
                ->whereHas('party', fn ($q) => $q->ownedBy())
                ->firstOrFail();

            if ($this->image && ! is_string($this->image)) {
                $payload['image'] = $this->image->store('transactions', 'public');
            }

            DB::transaction(function () use ($obj, $payload) {
                $obj->update($payload);
                $obj->refresh()->load('party');
                InventoryService::applyTransactionStock($obj);
            });
            $message = 'Updated';
        }

        $this->dispatch('notify', ...['type' => 'success', 'content' => $message . ' Successfully']);
        session()->flash('success', '"' . $this->trans_type . '" has been ' . $message . '.');
        $this->showEditModal = false;
        $this->clearFields();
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

        $obj = Transaction::where('id', $id)
            ->whereHas('party', fn ($q) => $q->ownedBy())
            ->first();

        if (! $obj) {
            return null;
        }

        $this->vid = $obj->id;
        $this->party_id = $obj->party_id;
        $this->trans_type = $obj->trans_type;
        $this->desc = $obj->desc;
        $this->date = $obj->date ? Carbon::parse($obj->date)->format('Y-m-d') : '';
        $this->items = json_decode($obj->items, true) ?? [];
        $this->image = $obj->image;
        $this->bill_no = $obj->bill_no;
        $this->payment_method = $obj->payment_method;
        $this->amount = $obj->amount;
        $this->active_id = $obj->active_id;

        return $obj;
    }

    public function clearFields(): void
    {
        $this->vid = '';
        $this->desc = '';
        $this->date = now()->format('Y-m-d');
        $this->image = '';
        $this->bill_no = '';
        $this->payment_method = '';
        $this->amount = '';
        $this->active_id = 1;
        $this->items = [];
        $this->trans_type = ((int) ($this->party->party_type ?? 1) === 2) ? 'Item In' : 'Item Out';
    }

    public function getDelete($id)
    {
        if ($id) {
            $this->clearFields();
            $this->getObj($id);
            $this->showDeleteModal = true;
        }
    }

    public function trashData()
    {
        if ($this->vid) {
            DB::transaction(function () {
                $obj = Transaction::where('id', $this->vid)
                    ->whereHas('party', fn ($q) => $q->ownedBy())
                    ->firstOrFail();
                InventoryService::reverseTransactionStock($obj);
                $obj->delete();
            });
            $this->showDeleteModal = false;
            $this->clearFields();
        }
    }

    public function applyDateFilter()
    {
        $this->resetPage();
    }

    public function updatedSearchTerm()
    {
        $this->resetPage();
    }

    public function updatedDateFilter()
    {
        $this->resetPage();
    }

    public function import()
    {
        $this->validate([
            'file' => 'required|mimes:xlsx,csv',
        ]);

        Party::ownedBy()->findOrFail($this->party_id);

        $path = $this->file->getRealPath();
        $fileHash = hash_file('sha256', $path);
        $userId = auth()->id();

        if (DB::table('import_logs')->where('user_id', $userId)->where('file_hash', $fileHash)->exists()) {
            $this->addError('file', 'This file has already been imported.');
            return;
        }

        DB::transaction(function () use ($path, $userId, $fileHash) {
            Excel::import(new TransactionsImport((int) $this->party_id), $path);

            DB::table('import_logs')->insert([
                'user_id' => $userId,
                'party_id' => (int) $this->party_id,
                'file_hash' => $fileHash,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        $this->reset('file');
        session()->flash('message', 'Transactions imported successfully!');
    }

    public function export()
    {
        Party::ownedBy()->findOrFail($this->party_id);

        $transactions = $this->filteredQuery()
            ->orderBy('date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $fileName = 'transactions_' . now()->format('Y_m_d_H_i_s') . '.xlsx';

        return Excel::download(new TransactionsExport($transactions), $fileName);
    }

    protected function filteredQuery()
    {
        $query = Transaction::where('party_id', $this->party_id)
            ->where('active_id', true);

        if ($this->searchTerm) {
            $query->where(function ($query) {
                $query->where('trans_type', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('desc', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('bill_no', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('payment_method', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('date', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('amount', 'like', '%' . $this->searchTerm . '%');
            });
        }

        if ($this->dateFilter != 'all') {
            switch ($this->dateFilter) {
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
                    if ($this->start_date && $this->end_date) {
                        $startDate = Carbon::parse($this->start_date)->startOfDay();
                        $endDate = Carbon::parse($this->end_date)->endOfDay();
                        $query->whereBetween('date', [$startDate, $endDate]);
                    }
                    break;
            }
        }

        return $query;
    }

    public function render()
    {
        $allActive = Transaction::where('party_id', $this->party_id)
            ->where('active_id', true)
            ->orderBy('date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $partyTotals = BalanceService::summarize($allActive);

        $hasFilters = trim((string) $this->searchTerm) !== '' || $this->dateFilter !== 'all';
        $allFiltered = $hasFilters
            ? $this->filteredQuery()->orderBy('date', 'asc')->orderBy('id', 'asc')->get()
            : $allActive;

        $filterTotals = $hasFilters ? BalanceService::summarize($allFiltered) : $partyTotals;

        $perPage = 10;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage();
        $offset = ($currentPage - 1) * $perPage;
        $priorOnFilter = $allFiltered->take($offset);
        $openingBalance = BalanceService::summarize($priorOnFilter)['balance'];

        $pageRows = BalanceService::withRunningBalances(
            $allFiltered->slice($offset, $perPage)->values(),
            $openingBalance
        );

        $list = (new \Illuminate\Pagination\LengthAwarePaginator(
            $pageRows,
            $allFiltered->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url()]
        ))->withQueryString();

        return view('livewire.pages.transac')->layout('layouts.web')->with([
            'party' => $this->party,
            'list' => $list,
            'products' => $this->showEditModal
                ? Product::ownedBy()
                    ->where('is_active', true)
                    ->when(trim((string) $this->productSearch) !== '', function ($q) {
                        $term = '%' . trim((string) $this->productSearch) . '%';
                        $q->where(fn ($sub) => $sub->where('name', 'like', $term)->orWhere('sku', 'like', $term));
                    })
                    ->orderBy('name')
                    ->get()
                : collect(),
            'openingBalance' => $openingBalance,
            'filterTotals' => $filterTotals,
            'partyTotals' => $partyTotals,
        ]);
    }
}
