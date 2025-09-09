<?php

namespace App\Livewire\Transaction;

use App\Exports\TransactionsExport;
use App\Imports\TransactionsImport;
use App\Models\Party;
use App\Models\Transaction;
use App\Models\TransType;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

//use function Termwind\render;

class Index extends Component
{
    use WithPagination;
    use WithFileUploads;
    public $file;
    public $showEditModal = false;
    public bool $showDeleteModal = false;
    public $vid;
    public $party_id = '';      // Refers to 'party_id' from the table, might relate to the party's primary key
    public $trans_type = 'Item Out';    // Refers to 'trans_type' (e.g., 'Pay' or 'Receive')
    public $desc = '';          // Refers to 'desc' (description of the transaction)
    public $date = '';          // Refers to 'date' (transaction date)
    public $image = '';         // Refers to 'image' (could be a file path or base64 encoded image)
    public $dateFilter = 'all'; // Default option
    public $start_date;
    public $end_date;
    public $active_id = true;
    public $party_type = true;
    public $items = [];
    public $grandTotal = 0;
    public $amount = 0;
    public $searchTerm = '';
    public $showImageModal = false;
    public $selectedImage = '';
//    public $list;

    public function rules(): array
    {
        return [
            'party_id' => 'required|exists:parties,id',
            'trans_type' => 'required|string|in:Item Out,Amount Received',
            'desc' => 'nullable|string', // Description can be null or a string
            'date' => 'required|date', // Ensure the date is a valid date
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validation for image file types
            'amount' => 'required|numeric|min:0', // Ensure the amount is a positive number (no negative transactions)
            'active_id' => 'nullable|boolean', // Assuming is_active is a boolean flag, can be true or false
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'items' => 'nullable|array',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.item_quantity' => 'required|numeric|min:0.01',
            'items.*.item_price' => 'required|numeric|min:0',
        ];
    }

    public function messages()
    {
        return [
            'party_id.required' => 'Party is required.',
            'party_id.exists' => 'The selected party is invalid.',
            'trans_type.required' => 'Transaction type is required.',
            'trans_type.in' => 'Transaction type must be either "Item Out" or "Amount Received".',
            'desc.string' => 'Description must be a string.',
            'date.required' => 'Date is required.',
            'date.date' => 'Date must be a valid date.',
            'image.image' => 'File must be an image.',
            'image.mimes' => 'Image must be a file of type: jpeg, png, jpg, gif, svg.',
            'image.max' => 'Image may not be greater than 2MB.',
            'amount.required' => 'Amount is required.',
            'amount.numeric' => 'Amount must be a numeric value.',
            'amount.min' => 'Amount must be a positive number.',
            'active_id.boolean' => 'Active status must be true or false.',
            'items.*.item_name.required' => 'Item name is required.',
            'items.*.item_quantity.required' => 'Item quantity is required.',
            'items.*.item_quantity.min' => 'Item quantity must be greater than 0.',
            'items.*.item_price.required' => 'Item price is required.',
            'items.*.item_price.min' => 'Item price must be a positive number.',
        ];
    }

    public function validationAttributes()
    {
        return [
            'party_id' => 'Party ID',
            'trans_type' => 'Transac Type',
            'desc' => 'Description',
            'date' => 'Date',
            'image' => 'Image',
            'amount' => 'Amount',
            'active_id' => 'Active Status',
        ];
    }

    public $party;
    public $transaction_type;

    public function mount($id)
    {
        $this->party_id = $id;
        $this->party = Party::find($this->party_id);
        $this->party_type = $this->party->party_type ?? 'unknown';
        $this->transaction_type = TransType::all();
        
        // Ensure party_id is always set
        if (!$this->party_id) {
            throw new \Exception('Party ID is required');
        }
        
        // Initialize form fields with default values
        $this->date = now()->format('Y-m-d');
        $this->trans_type = 'Item Out';
        $this->amount = 0;
        $this->desc = '';
        $this->active_id = true;
        $this->items = [];
        $this->addItem(); // Add one default item
    }

    public function addItem()
    {
        $this->items[] = [
            'item_name' => '',
            'item_quantity' => 1,
            'item_price' => 0.00,
        ];
    }

    public function removeItem($index)
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
        $this->calculateGrandTotal();
    }
    
    public function calculateGrandTotal()
    {
        $this->grandTotal = 0;
        
        if (is_array($this->items)) {
            foreach ($this->items as $item) {
                if (is_array($item)) {
                    $quantity = is_numeric($item['item_quantity'] ?? 0) ? (float)$item['item_quantity'] : 0;
                    $price = is_numeric($item['item_price'] ?? 0) ? (float)$item['item_price'] : 0;
                    $this->grandTotal += $quantity * $price;
                }
            }
        }
        
        // Auto-update amount if it's an Item Out transaction
        if ($this->trans_type == 'Item Out') {
            $this->amount = $this->grandTotal;
        }
    }
    
    public function updatedItems()
    {
        $this->calculateGrandTotal();
    }
    
    public function updatedTransType()
    {
        if ($this->trans_type == 'Item Out') {
            $this->calculateGrandTotal();
        } else {
            // For Amount Received, reset amount to 0 if it was auto-calculated
            if ($this->amount == $this->grandTotal) {
                $this->amount = 0;
            }
        }
    }
    
    public function updatedAmount()
    {
        // If it's an Item Out transaction and amount is manually changed, 
        // we might want to recalculate or validate
        if ($this->trans_type == 'Item Out' && $this->amount != $this->grandTotal) {
            // Allow manual override but show a warning
            $this->dispatch('notify', ...['type' => 'warning', 'content' => 'Amount manually overridden. Items total: ₹' . number_format($this->grandTotal, 2)]);
        }
    }

    public function save()
    {
        $this->clearFields();
        $this->showEditModal = true;
    }
    
    public function updated($propertyName)
    {
        // Clear any previous errors when user starts typing
        $this->clearErrorBag();
        
        // Handle specific property updates
        if (str_starts_with($propertyName, 'items.')) {
            $this->calculateGrandTotal();
        }
    }

    public function getSave()
    {
        try {
            // Validate the form data
            $this->validate();
            
            // Additional validation for Item Out transactions
            if ($this->trans_type == 'Item Out') {
                if (empty($this->items)) {
                    $this->addError('items', 'At least one item is required for Item Out transactions.');
                    return;
                }
                
                // Validate that all items have required fields
                foreach ($this->items as $index => $item) {
                    if (empty($item['item_name'])) {
                        $this->addError("items.{$index}.item_name", 'Item name is required.');
                        return;
                    }
                    if (!is_numeric($item['item_quantity']) || $item['item_quantity'] <= 0) {
                        $this->addError("items.{$index}.item_quantity", 'Valid quantity is required.');
                        return;
                    }
                    if (!is_numeric($item['item_price']) || $item['item_price'] < 0) {
                        $this->addError("items.{$index}.item_price", 'Valid price is required.');
                        return;
                    }
                }
            }
            
            // Handle image upload
            $imagePath = null;
            if ($this->image) {
                try {
                    $imagePath = $this->image->store('transaction-images', 'public');
                } catch (\Exception $e) {
                    $this->addError('image', 'Failed to upload image: ' . $e->getMessage());
                    return;
                }
            }
            
            if ($this->vid == "") {
                // Create new transaction
                Transaction::create([
                    'party_id' => $this->party_id,
                    'trans_type' => $this->trans_type,
                    'desc' => $this->desc ?: '-',
                    'date' => $this->date ? Carbon::parse($this->date) : Carbon::now(),
                    'amount' => $this->amount,
                    'items' => json_encode($this->items),
                    'active_id' => $this->active_id ? 1 : 0,
                    'image' => $imagePath,
                ]);
                $message = "Saved";
            } else {
                // Update existing transaction
                $obj = Transaction::find($this->vid);
                if ($obj) {
                    $obj->party_id = $this->party_id;
                    $obj->trans_type = $this->trans_type;
                    $obj->desc = $this->desc ?: '-';
                    $obj->date = $this->date ? Carbon::parse($this->date) : Carbon::now();
                    $obj->amount = $this->amount;
                    $obj->items = json_encode($this->items);
                    $obj->active_id = $this->active_id ? 1 : 0;
                    if ($imagePath) {
                        $obj->image = $imagePath;
                    }
                    $obj->save();
                    $message = "Updated";
                } else {
                    throw new \Exception('Transaction not found');
                }
            }

            $this->dispatch('notify', ...['type' => 'success', 'content' => $message . ' Successfully']);
            session()->flash('success', '"' . $this->trans_type . '" has been ' . $message . '.');
            
            // Close modal first
            $this->showEditModal = false;
            
            // Clear fields and refresh data
            $this->clearFields();
            
            // Refresh the component data without redirecting
            $this->mount($this->party_id);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->dispatch('notify', ...['type' => 'error', 'content' => 'Please fix the validation errors.']);
            throw $e;
        } catch (\Exception $e) {
            $this->dispatch('notify', ...['type' => 'error', 'content' => 'An error occurred: ' . $e->getMessage()]);
        }
    }

    public function edit($id): void
    {
        $this->clearFields();
        $this->getObj($id);
        $this->calculateGrandTotal();
        $this->showEditModal = true;
    }

    public function getObj($id)
    {
        if ($id) {
            $obj = Transaction::find($id);
            if ($obj) {
                $this->vid = $obj->id;
                $this->party_id = $obj->party_id;
                $this->trans_type = $obj->trans_type;
                $this->desc = $obj->desc;
                $this->date = $obj->date ? $obj->date->format('Y-m-d') : now()->format('Y-m-d');
                $this->items = json_decode($obj->items, true) ?? [];
                $this->image = $obj->image; // Keep existing image path
                $this->amount = $obj->amount;
                $this->active_id = $obj->active_id == 1;
                return $obj;
            }
        }
        return null;
    }

#region[Clear-Fields]
    public function clearFields(): void
    {
        $this->vid = '';
        $this->desc = '';
        $this->date = now()->format('Y-m-d');
        $this->image = '';
        $this->amount = 0;
        $this->active_id = true;
        $this->items = [];
        $this->addItem(); // Add one default item
    }
#endregion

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
        if ($this->vid) {
            $obj = $this->getObj($this->vid);
            $obj->delete();
            $this->showDeleteModal = false;
            $this->clearFields();
        }
    }
    
    public function viewImage($imagePath)
    {
        $this->selectedImage = $imagePath;
        $this->showImageModal = true;
    }
    
    public function getPdfUrl(): string
    {
        if (!$this->party_id) {
            return '#';
        }
        
        try {
            return route('transactions.pdf', ['partyId' => $this->party_id]) . 
                   '?searchTerm=' . urlencode($this->searchTerm) . 
                   '&dateFilter=' . urlencode($this->dateFilter) . 
                   '&startDate=' . urlencode($this->start_date) . 
                   '&endDate=' . urlencode($this->end_date);
        } catch (\Exception $e) {
            return '#';
        }
    }

    public function applyDateFilter()
    {
        $this->render();
    }

    public function import()
    {
        $this->validate([
            'file' => 'required|mimes:xlsx,csv',
        ]);

        Excel::import(new TransactionsImport, $this->file->getRealPath());

        session()->flash('message', 'Transactions imported successfully!');
    }

    public function export()
    {
        $transactions = Transaction::where('party_id', $this->party_id)
            ->where('active_id', true)
            ->orderBy('date', 'asc')
            ->get();

        $fileName = 'transactions_' . now()->format('Y_m_d_H_i_s') . '.xlsx';

        return Excel::download(new TransactionsExport($transactions), $fileName);
    }

    public function render()
    {
        $query = Transaction::where('party_id', $this->party_id)
            ->where('active_id', true);

        if ($this->searchTerm) {
            $query->where(function ($query) {
                $query->where('trans_type', 'like', '%' . $this->searchTerm . '%')
                    ->orWhere('desc', 'like', '%' . $this->searchTerm . '%')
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

        $transactions = $query->orderBy('date', 'asc')->get()->map(function ($transaction) {
            $items = json_decode($transaction->items, true) ?? [];
            $itemTotal = 0;

            foreach ($items as $item) {
                $itemTotal += ($item['item_quantity'] ?? 0) * ($item['item_price'] ?? 0);
            }

            $transaction->item_total = $itemTotal;
            return $transaction;
        });

        return view('livewire.transaction.index')->layout('layouts.app')->with([
            'party' => Party::find($this->party_id) ?: new Party(),
            'list' => $transactions,
        ]);
    }

}
