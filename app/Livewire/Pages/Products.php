<?php

namespace App\Livewire\Pages;

use App\Models\Product;
use App\Services\InventoryService;
use Livewire\Component;
use Livewire\WithPagination;

class Products extends Component
{
    use WithPagination;

    public $showEditModal = false;
    public bool $showDeleteModal = false;
    public $vid = '';
    public $sku = '';
    public $name = '';
    public $unit = 'pcs';
    public $hsn_code = '';
    public $gst_rate = 0;
    public $purchase_price = 0;
    public $sale_price = 0;
    public $stock_qty = 0;
    public $low_stock_alert = 0;
    public $is_active = true;
    public $search = '';
    public $adjust_qty = 0;
    public $adjust_note = '';
    public bool $showAdjustModal = false;

    public function rules(): array
    {
        return [
            'sku' => 'nullable|string|max:50',
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:30',
            'hsn_code' => 'nullable|string|max:20',
            'gst_rate' => 'nullable|numeric|min:0|max:100',
            'purchase_price' => 'nullable|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'stock_qty' => 'nullable|numeric',
            'low_stock_alert' => 'nullable|numeric|min:0',
            'is_active' => 'nullable|boolean',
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

        $payload = [
            'user_id' => auth()->id(),
            'business_id' => auth()->user()->business_id,
            'sku' => $this->sku ?: null,
            'name' => $this->name,
            'unit' => $this->unit ?: 'pcs',
            'hsn_code' => $this->hsn_code ?: null,
            'gst_rate' => $this->gst_rate ?: 0,
            'purchase_price' => $this->purchase_price ?: 0,
            'sale_price' => $this->sale_price ?: 0,
            'low_stock_alert' => $this->low_stock_alert ?: 0,
            'is_active' => $this->is_active ? 1 : 0,
        ];

        if ($this->vid == '') {
            $opening = (float) ($this->stock_qty ?: 0);
            $payload['stock_qty'] = 0;
            $product = Product::create($payload);
            if ($opening > 0) {
                InventoryService::adjustStock($product, $opening, 'in', 'Opening stock');
            }
            $message = 'Saved';
        } else {
            $obj = Product::ownedBy()->findOrFail($this->vid);
            unset($payload['stock_qty']); // stock only via adjust / transactions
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
        $obj = Product::ownedBy()->findOrFail($id);
        $this->vid = $obj->id;
        $this->sku = $obj->sku;
        $this->name = $obj->name;
        $this->unit = $obj->unit;
        $this->hsn_code = $obj->hsn_code;
        $this->gst_rate = $obj->gst_rate ?? 0;
        $this->purchase_price = $obj->purchase_price;
        $this->sale_price = $obj->sale_price;
        $this->stock_qty = $obj->stock_qty;
        $this->low_stock_alert = $obj->low_stock_alert;
        $this->is_active = $obj->is_active;
        $this->showEditModal = true;
    }

    public function getDelete($id): void
    {
        $this->clearFields();
        $obj = Product::ownedBy()->findOrFail($id);
        $this->vid = $obj->id;
        $this->name = $obj->name;
        $this->showDeleteModal = true;
    }

    public function trashData()
    {
        abort_unless(auth()->user()->canDeleteRecords(), 403);
        if ($this->vid) {
            $obj = Product::ownedBy()->findOrFail($this->vid);
            if ($obj->movements()->exists()) {
                $this->dispatch('notify', ...['type' => 'error', 'content' => 'Cannot delete product with stock movement history.']);
                $this->showDeleteModal = false;
                $this->clearFields();
                return;
            }
            $obj->delete();
            $this->showDeleteModal = false;
            $this->clearFields();
        }
    }

    public function openAdjust($id): void
    {
        $obj = Product::ownedBy()->findOrFail($id);
        $this->vid = $obj->id;
        $this->name = $obj->name;
        $this->stock_qty = $obj->stock_qty;
        $this->adjust_qty = 0;
        $this->adjust_note = '';
        $this->showAdjustModal = true;
    }

    public function saveAdjust()
    {
        $this->validate([
            'adjust_qty' => 'required|numeric',
            'adjust_note' => 'nullable|string|max:255',
        ]);

        $product = Product::ownedBy()->findOrFail($this->vid);
        InventoryService::adjustStock(
            $product,
            (float) $this->adjust_qty,
            'adjust',
            $this->adjust_note ?: 'Stock set to ' . $this->adjust_qty
        );

        // adjustStock with type adjust sets absolute stock_qty
        $this->showAdjustModal = false;
        $this->clearFields();
        $this->dispatch('notify', ...['type' => 'success', 'content' => 'Stock updated']);
    }

    public function clearFields(): void
    {
        $this->vid = '';
        $this->sku = '';
        $this->name = '';
        $this->unit = 'pcs';
        $this->purchase_price = 0;
        $this->sale_price = 0;
        $this->stock_qty = 0;
        $this->low_stock_alert = 0;
        $this->is_active = true;
        $this->adjust_qty = 0;
        $this->adjust_note = '';
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::ownedBy()->orderBy('name');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('sku', 'like', '%' . $this->search . '%');
            });
        }

        $list = $query->paginate(12);
        $lowStockCount = Product::ownedBy()->whereColumn('stock_qty', '<=', 'low_stock_alert')->where('is_active', true)->count();

        return view('livewire.pages.products')->layout('layouts.web')->with([
            'list' => $list,
            'lowStockCount' => $lowStockCount,
        ]);
    }
}
