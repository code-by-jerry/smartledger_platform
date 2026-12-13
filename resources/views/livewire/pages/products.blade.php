<div>
    <div class="bg-white px-3 py-2.5 border border-zoho-border rounded-md flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center mb-3">
        <div>
            <x-forms.head header="Products"/>
            @if($lowStockCount > 0)
                <p class="text-xs text-amber-600 mt-0.5">{{ $lowStockCount }} product(s) at or below low-stock alert</p>
            @endif
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <x-filter.search wire:model.live.debounce.300ms="search"/>
            <button wire:click="save"
                    class="px-3 py-2 rounded-md bg-zoho-blue text-white text-sm font-medium hover:bg-blue-700">
                + Add Product
            </button>
        </div>
    </div>

    <!-- Mobile Product Cards -->
    <div class="md:hidden space-y-2.5">
        @forelse($list as $row)
            <div class="bg-white p-3 rounded-md border border-zoho-border space-y-2">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="font-semibold text-gray-900 truncate">{{ $row->name }}</p>
                        <p class="text-xs text-zoho-muted">{{ $row->sku ?: 'No SKU' }} · {{ $row->unit }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-sm font-semibold text-gray-900">₹{{ number_format($row->sale_price, 2) }}</p>
                        <p class="text-xs {{ $row->isLowStock() ? 'text-amber-600 font-medium' : 'text-zoho-muted' }}">
                            Stock: {{ number_format($row->stock_qty, 2) }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-1.5 border-t border-gray-100">
                    <button wire:click="openAdjust({{ $row->id }})" class="text-xs font-medium text-zoho-blue hover:underline">Adjust Stock</button>
                    <div class="flex items-center gap-2">
                        <x-button.edit wire:click="edit({{ $row->id }})"/>
                        <x-button.delete wire:click="getDelete({{ $row->id }})"/>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white p-6 rounded-md border border-zoho-border text-center text-xs text-zoho-muted">
                No products yet. Tap "+ Add Product" to add your first SKU.
            </div>
        @endforelse
    </div>

    <div class="hidden md:block">
    <x-table.temp title="Inventory">
        <x-slot name="head">
            <th class="px-3 py-2 text-left">SKU</th>
            <th class="px-3 py-2 text-left">Product</th>
            <th class="px-3 py-2 text-right">Stock</th>
            <th class="px-3 py-2 text-right">Sale Price</th>
            <th class="px-3 py-2 text-center">Status</th>
            <th class="px-3 py-2 text-center">Actions</th>
        </x-slot>

        @forelse($list as $row)
            <tr class="text-sm hover:bg-gray-50">
                <td class="px-3 py-2 text-zoho-muted">{{ $row->sku ?: '—' }}</td>
                <td class="px-3 py-2">
                    <div class="font-medium text-gray-900">{{ $row->name }}</div>
                    <div class="text-xs text-zoho-muted">{{ $row->unit }} · Cost ₹{{ number_format($row->purchase_price, 2) }}</div>
                </td>
                <td class="px-3 py-2 text-right">
                    <span class="font-semibold {{ $row->isLowStock() ? 'text-amber-600' : 'text-gray-900' }}">
                        {{ number_format($row->stock_qty, 2) }}
                    </span>
                    @if($row->isLowStock())
                        <span class="ml-1 inline-flex px-1.5 py-0.5 text-[10px] font-medium rounded bg-amber-50 text-amber-700">Low</span>
                    @endif
                </td>
                <td class="px-3 py-2 text-right">₹{{ number_format($row->sale_price, 2) }}</td>
                <td class="px-3 py-2 text-center">
                    @if($row->is_active)
                        <span class="inline-flex px-2 py-0.5 text-[11px] font-medium rounded bg-emerald-50 text-emerald-700">Active</span>
                    @else
                        <span class="inline-flex px-2 py-0.5 text-[11px] font-medium rounded bg-gray-100 text-gray-600">Inactive</span>
                    @endif
                </td>
                <td class="px-3 py-2 text-center space-x-1">
                    <button wire:click="openAdjust({{ $row->id }})" class="text-xs text-zoho-blue hover:underline">Stock</button>
                    <span><x-button.edit wire:click="edit({{ $row->id }})"/></span>
                    <span><x-button.delete wire:click="getDelete({{ $row->id }})"/></span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-3 py-8 text-center text-xs text-zoho-muted">No products yet. Add your first SKU.</td>
            </tr>
        @endforelse
    </x-table.temp>
    </div>

    <div class="my-4">{{ $list->links() }}</div>

    <x-modal.delete/>

    <x-forms.create :id="$vid">
        <div class="w-full flex flex-col gap-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <x-input.floating label="Name" wire:model="name"/>
                <x-input.floating label="SKU" wire:model="sku"/>
                <x-input.floating label="Unit" wire:model="unit"/>
                <x-input.floating label="HSN Code" wire:model="hsn_code"/>
                <x-input.floating label="GST Rate (%)" type="number" step="0.01" inputmode="decimal" wire:model="gst_rate"/>
                <x-input.floating label="Purchase Price" type="number" step="0.01" inputmode="decimal" wire:model="purchase_price"/>
                <x-input.floating label="Sale Price" type="number" step="0.01" inputmode="decimal" wire:model="sale_price"/>
                @if($vid == '')
                    <x-input.floating label="Opening Stock" type="number" step="0.01" inputmode="decimal" wire:model="stock_qty"/>
                @endif
                <x-input.floating label="Low Stock Alert" type="number" step="0.01" inputmode="decimal" wire:model="low_stock_alert"/>
            </div>
            @error('name') <span class="text-red-600 text-xs">{{ $message }}</span> @enderror
        </div>
    </x-forms.create>

    @if($showAdjustModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
             wire:click="$set('showAdjustModal', false)">
            <div class="bg-white rounded-md border border-zoho-border w-full max-w-md p-4 space-y-3"
                 wire:click.stop>
                <h3 class="text-sm font-semibold text-gray-900">Set stock — {{ $name }}</h3>
                <p class="text-xs text-zoho-muted">Current: {{ number_format($stock_qty, 2) }}</p>
                <x-input.floating label="New stock quantity" type="number" step="0.01" inputmode="decimal" wire:model="adjust_qty"/>
                @error('adjust_qty') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                <x-input.floating label="Note" wire:model="adjust_note"/>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showAdjustModal', false)" class="px-3 py-1.5 text-sm border border-zoho-border rounded-md">Cancel</button>
                    <button type="button" wire:click="saveAdjust" wire:loading.attr="disabled" wire:target="saveAdjust" class="px-3 py-1.5 text-sm bg-zoho-blue text-white rounded-md disabled:opacity-60">Update</button>
                </div>
            </div>
        </div>
    @endif
</div>
