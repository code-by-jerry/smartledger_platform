<div>
    <div class="bg-white px-3 py-2.5 border border-zoho-border rounded-md flex flex-col gap-3 sm:flex-row sm:justify-between sm:items-center mb-3">
        {{--        <h1 class="text-xl font-semibold ">Dashboard</h1>--}}
        <x-forms.head header="Transaction"/>
        <!-- Search & Filter Container -->
        <div class="flex flex-wrap items-center gap-2">
            <!-- Search Bar -->
            <x-filter.search wire:model.live="searchTerm"/>
            <!-- Filter Button -->
            <x-filter.btn/>

            <x-button.excel wire:click="export">Excel</x-button.excel>
            @if($party_id)
                @php
                    $waPhone = preg_replace('/\D+/', '', (string) ($party->phone ?? ''));
                    $waLabel = \App\Services\BalanceService::labelForParty((int) $party->party_type, (float) $partyTotals['balance']);
                    $waText = rawurlencode("Hello {$party->name}, your current ledger balance is ₹" . number_format(abs($partyTotals['balance']), 2) . " ({$waLabel}).");
                    $waUrl = $waPhone ? "https://wa.me/{$waPhone}?text={$waText}" : "https://wa.me/?text={$waText}";
                @endphp
                <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                   class="px-3 py-1.5 rounded-md bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700">
                    WhatsApp
                </a>
                <a href="{{ route('transactions.pdf', ['partyId' => $party_id]) }}?searchTerm={{ $searchTerm }}&dateFilter={{ $dateFilter }}&startDate={{ $start_date }}&endDate={{ $end_date }}"
                   target="_blank">
                    <x-button.pdf>Pdf</x-button.pdf>
                </a>
            @else
                <button disabled class="px-4 py-2 bg-gray-400 text-white rounded-md cursor-not-allowed text-sm">
                    Pdf
                </button>
            @endif

        </div>
    </div>

    <x-filter.drop-section>
        <div class="w-full md:w-auto">
            <x-input.select
                wire:model.live="dateFilter"
                class="w-full sm:w-44" label="Sort BY Date">
                <option value="custom_range">Custom Range</option>
                <option value="today">Today</option>
                <option value="yesterday">Yesterday</option>
                <option value="last_15_days">Last 15 Days</option>
                <option value="last_30_days">Last 30 Days</option>
                <option value="last_90_days">Last 90 Days</option>
                <option value="last_180_days">Last 180 Days</option>
                <option value="all">All Dates</option>
            </x-input.select>
        </div>
        @if ($dateFilter == 'custom_range')
            <div class="w-full md:w-auto flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="w-full sm:w-auto border rounded-md">
                    <x-input.floating
                        label="Start Date"
                        type="date"
                        wire:model.live="start_date"
                    />
                </div>
                <div class="w-full sm:w-auto border rounded-md">
                    <x-input.floating
                        label="End Date"
                        type="date"
                        wire:model.live="end_date"
                    />
                </div>
            </div>
        @endif
        <div>
            <x-button.filter wire:click="applyDateFilter">Filter</x-button.filter>
        </div>
    </x-filter.drop-section>

    <!-- Two Large Primary Entry Buttons -->
    <div class="grid grid-cols-2 gap-3 mb-3">
        @if((int) $party->party_type === 1)
            <button type="button" wire:click="openEntry('Item Out')"
                    class="py-3 px-4 rounded-md bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm sm:text-base shadow-sm flex items-center justify-center gap-2">
                <span>+ Sale</span>
            </button>
            <button type="button" wire:click="openEntry('Amount Received')"
                    class="py-3 px-4 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm sm:text-base shadow-sm flex items-center justify-center gap-2">
                <span>+ Payment received</span>
            </button>
        @else
            <button type="button" wire:click="openEntry('Item In')"
                    class="py-3 px-4 rounded-md bg-violet-600 hover:bg-violet-700 text-white font-semibold text-sm sm:text-base shadow-sm flex items-center justify-center gap-2">
                <span>+ Purchase</span>
            </button>
            <button type="button" wire:click="openEntry('Amount Paid')"
                    class="py-3 px-4 rounded-md bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm sm:text-base shadow-sm flex items-center justify-center gap-2">
                <span>+ Payment made</span>
            </button>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-3">
        <x-cards.card1
            :title="$party->name . ' ' . ($party->party_type == 1 ? ' (Customer)' : ' (Supplier)')"
            :value="trim(($party->phone ?? '') . ' ' . ($party->adrs_1 ?? '') . ($party->gstin ? ' · GSTIN: '.$party->gstin : ''))">

            <x-slot name="icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="icon icon-tabler icons-tabler-outline icon-tabler-home-link">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M20.085 11.085l-8.085 -8.085l-9 9h2v7a2 2 0 0 0 2 2h4.5"/>
                    <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 1.807 1.143"/>
                    <path d="M21 21m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                    <path d="M21 16m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                    <path d="M16 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                    <path d="M21 16l-5 3l5 2"/>
                </svg>
            </x-slot>
        </x-cards.card1>

        <div class="bg-white px-3 py-3 border border-zoho-border rounded-md">
            <p class="text-xs text-zoho-muted">Party credit</p>
            <p class="text-lg font-semibold text-emerald-600 mt-1">₹{{ number_format($partyTotals['totalCredit'], 2) }}</p>
            <p class="text-xs text-zoho-muted mt-2">Party debit</p>
            <p class="text-sm font-semibold text-rose-600 mt-0.5">₹{{ number_format($partyTotals['totalDebit'], 2) }}</p>
        </div>

        <div class="bg-white px-3 py-3 border border-zoho-border rounded-md">
            @php
                $partyTypeInt = (int) $party->party_type;
                $closingIsGet = \App\Services\BalanceService::isGetForParty($partyTypeInt, (float) $partyTotals['balance']);
                $closingLabel = \App\Services\BalanceService::labelForParty($partyTypeInt, (float) $partyTotals['balance']);
            @endphp
            <p class="text-xs text-zoho-muted">Closing balance</p>
            <p class="text-xl font-semibold mt-1 {{ $closingIsGet === null ? 'text-gray-900' : ($closingIsGet ? 'text-emerald-600' : 'text-rose-600') }}">
                ₹{{ number_format(abs($partyTotals['balance']), 2) }}
            </p>
            <p class="text-[11px] font-medium {{ $closingIsGet === null ? 'text-zoho-muted' : ($closingIsGet ? 'text-emerald-600' : 'text-rose-600') }} mt-1">{{ $closingLabel }}</p>
        </div>
    </div>

    <x-forms.create :id="$vid" :max-width="'2xl'">
        <div class="w-full flex flex-col gap-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex flex-col gap-4">
                    <x-input.modal-select wire:model.live="trans_type" label="Transaction Type" class="w-full">
                        <option value="" disabled>Select Transaction Type</option>
                        @foreach($transaction_type as $type)
                            <option value="{{ $type->name }}">{{ $type->name }}</option>
                        @endforeach
                    </x-input.modal-select>
                    <div>
                        <x-input.floating label="Amount" type="number" step="0.01" inputmode="decimal" wire:model="amount"/>
                        @error('amount') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <x-input.floating label="Bill No" wire:model="bill_no"/>
                </div>
                <div class="flex flex-col gap-4">
                    <x-input.floating type="date" label="Transaction Date" wire:model="date"/>
                    <x-input.modal-select label="Payment Method" wire:model="payment_method">
                        <option value="">Select method</option>
                        <option value="Cash">Cash</option>
                        <option value="UPI">UPI</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Cheque">Cheque</option>
                        <option value="Card">Card</option>
                        <option value="Other">Other</option>
                    </x-input.modal-select>
                    <x-input.floating label="Description" wire:model="desc"/>
                    <label class="inline-flex items-center gap-2 text-xs text-gray-700">
                        <input type="checkbox" wire:model.live="is_interstate" class="rounded border-gray-300 text-zoho-blue"/>
                        <span>Interstate supply (IGST instead of CGST + SGST)</span>
                    </label>
                    <x-input.floating label="Transaction Image" wire:model="image" type="file"/>
                </div>
            </div>
            @if(\App\Services\BalanceService::hasLineItems($trans_type))
                <div class="mt-3 text-xs space-y-3 max-h-80 overflow-y-auto pr-1">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h3 class="text-sm font-semibold text-gray-900">
                            {{ $trans_type === 'Item In' ? 'Purchase items (stock in)' : 'Sale items (stock out)' }}
                        </h3>
                        <div class="flex items-center gap-2">
                            <input type="text" wire:model.live.debounce.250ms="productSearch"
                                   placeholder="Search product..."
                                   class="px-2.5 py-1 text-xs border border-zoho-border rounded-md w-36 sm:w-44" />
                            <button type="button" wire:click="$toggle('showQuickProduct')"
                                    class="px-2.5 py-1 text-xs font-medium text-zoho-blue border border-zoho-blue rounded-md hover:bg-blue-50">
                                + New Product
                            </button>
                        </div>
                    </div>

                    @if($showQuickProduct)
                        <div class="p-3 bg-blue-50/60 border border-blue-200 rounded-md space-y-2">
                            <p class="text-xs font-semibold text-gray-900">Quick Add Product</p>
                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                                <input type="text" wire:model="quickProductName" placeholder="Product name *"
                                       class="px-2 py-1.5 text-xs border border-gray-300 rounded sm:col-span-2" />
                                <input type="number" step="0.01" inputmode="decimal" wire:model="quickProductSalePrice" placeholder="Sale price"
                                       class="px-2 py-1.5 text-xs border border-gray-300 rounded" />
                                <input type="number" step="0.01" inputmode="decimal" wire:model="quickProductStock" placeholder="Opening stock"
                                       class="px-2 py-1.5 text-xs border border-gray-300 rounded" />
                            </div>
                            @error('quickProductName') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
                            <div class="flex justify-end gap-2">
                                <button type="button" wire:click="$set('showQuickProduct', false)" class="px-2.5 py-1 text-xs border border-gray-300 rounded bg-white">Cancel</button>
                                <button type="button" wire:click="createQuickProduct" class="px-2.5 py-1 text-xs bg-zoho-blue text-white rounded">Save Product</button>
                            </div>
                        </div>
                    @endif

                    @error('items')
                        <div class="p-2 rounded bg-rose-50 border border-rose-200 text-xs text-rose-700 font-medium">{{ $message }}</div>
                    @enderror

                    <table class="table-auto w-full">
                        <thead class="pb-12">
                        <tr class="border-b border-gray-400 bg-gray-100">
                            <th width="5%" class="py-2">No</th>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th width="15%" class="text-center">Total</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($items as $index => $item)
                            <tr>
                                <td class="py-4">{{ $index + 1 }}</td>
                                <td>
                                    <select wire:model.live="items.{{ $index }}.product_id"
                                            class="w-full text-xs border-gray-300 rounded-md mb-1">
                                        <option value="">Custom item</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}">
                                                {{ $product->name }} (Stock: {{ number_format($product->stock_qty, 2) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input.product-float label="Item Name" wire:model="items.{{ $index }}.item_name"/>
                                </td>
                                <td>
                                    <x-input.floating label="Quantity" type="number" step="0.01" inputmode="decimal"
                                                      wire:model.lazy="items.{{ $index }}.item_quantity"/>
                                </td>
                                <td>
                                    <x-input.floating label="Price" type="number" step="0.01" inputmode="decimal"
                                                      wire:model.lazy="items.{{ $index }}.item_price"/>
                                </td>
                                <td class="text-end pr-3 whitespace-nowrap">
                                    <span>₹ {{ number_format(($item['item_quantity'] ?? 0) * ($item['item_price'] ?? 0), 2) }}</span>
                                </td>
                                <td>
                                    <button class="text-xs text-white bg-red-600 rounded-full p-1"
                                            wire:click.prevent="removeItem({{ $index }})">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                             stroke-width="1.5" stroke="currentColor" class="size-4">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M6 18 18 6M6 6l12 12"/>
                                        </svg>

                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="4" class="text-right font-bold px-4">Grand Total:</td>
                            <td colspan="1" class="text-end font-bold pr-3 whitespace-nowrap">
                                ₹ {{ number_format(collect($items)->sum(function ($item) {
                            return ($item['item_quantity'] ?? 0) * ($item['item_price'] ?? 0);
                        }), 2) }}
                            </td>
                            <td>&nbsp;</td>
                        </tr>
                        </tfoot>
                    </table>
                    <button type="button" class="mt-2 px-3 py-1.5 bg-blue-600 text-white rounded-md text-xs font-medium" wire:click.prevent="addItem">+ Add Item</button>
                </div>
            @endif
        </div>
    </x-forms.create>

    <!-- Mobile Card List -->
    <div class="md:hidden space-y-2.5">
        @forelse($list as $row)
            @php
                $mItems = is_string($row->items) ? (json_decode($row->items, true) ?? []) : ($row->items ?? []);
                $mTypeClass = match ($row->trans_type) {
                    'Amount Received' => 'bg-emerald-50 text-emerald-700',
                    'Amount Paid' => 'bg-blue-50 text-blue-700',
                    'Item In' => 'bg-violet-50 text-violet-700',
                    default => 'bg-rose-50 text-rose-700',
                };
            @endphp
            <div class="bg-white p-3 rounded-md border border-zoho-border space-y-2">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="inline-flex px-2 py-0.5 text-[11px] font-medium rounded {{ $mTypeClass }}">{{ $row->trans_type }}</span>
                        <p class="text-xs text-zoho-muted mt-1">{{ \Carbon\Carbon::parse($row->date)->format('d M Y, h:i A') }}</p>
                    </div>
                    <div class="text-right">
                        @if(($row->debit ?? 0) > 0)
                            <p class="text-sm font-semibold text-rose-600">₹ {{ number_format($row->debit, 2) }}</p>
                        @endif
                        @if(($row->credit ?? 0) > 0)
                            <p class="text-sm font-semibold text-emerald-600">₹ {{ number_format($row->credit, 2) }}</p>
                        @endif
                        <p class="text-[11px] text-zoho-muted">Bal: ₹ {{ number_format(abs($row->running_balance), 2) }}</p>
                    </div>
                </div>
                @if(!empty($mItems))
                    <div class="text-xs text-gray-700 border-t border-gray-100 pt-1.5">
                        @foreach($mItems as $item)
                            <div>{{ $item['item_name'] ?? 'Item' }} × {{ number_format((float) ($item['item_quantity'] ?? 0), 2) }}</div>
                        @endforeach
                    </div>
                @endif
                <div class="flex items-center justify-between pt-1 border-t border-gray-100">
                    <span class="text-xs text-zoho-muted truncate">{{ $row->desc !== '-' ? $row->desc : ($row->bill_no ?: '') }}</span>
                    <div class="flex items-center gap-2 shrink-0">
                        <x-button.edit wire:click="edit({{$row->id}})"/>
                        <x-button.delete wire:click="getDelete({{$row->id}})"/>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white p-6 rounded-md border border-zoho-border text-center text-xs text-zoho-muted">
                No transactions yet. Tap one of the buttons above to record your first entry.
            </div>
        @endforelse
    </div>

    <!-- Desktop Transactions Table -->
    <div class="hidden md:block">
    <x-table.temp title="Transaction">
        <x-slot name="head">
            <th class="px-3 py-2 text-left">#</th>
            <th class="px-3 py-2 text-left">Date</th>
            <th class="px-3 py-2 text-left">Type</th>
            <th class="px-3 py-2 text-left">Items</th>
            <th class="px-3 py-2 text-left">Qty</th>
            <th class="px-3 py-2 text-left">Bill / Pay</th>
            <th class="px-3 py-2 text-right">Debit</th>
            <th class="px-3 py-2 text-right">Credit</th>
            <th class="px-3 py-2 text-right">Balance</th>
            <th class="px-3 py-2 text-center">Actions</th>
        </x-slot>

        @if($list->currentPage() > 1 || abs($openingBalance) > 0.00001)
            <tr class="border-t bg-blue-50/50 text-sm">
                <td class="px-3 py-2 text-xs font-medium text-gray-700" colspan="6">
                    Opening balance (brought forward)
                </td>
                <td class="px-3 py-2"></td>
                <td class="px-3 py-2"></td>
                <td class="px-3 py-2 text-right font-semibold text-gray-900 whitespace-nowrap">
                    ₹ {{ number_format($openingBalance, 2) }}
                </td>
                <td class="px-3 py-2"></td>
            </tr>
        @endif

        @forelse($list as $index => $row)
            @php
                $items = is_string($row->items) ? (json_decode($row->items, true) ?? []) : ($row->items ?? []);
            @endphp
            <tr class="border-t text-sm hover:bg-gray-50 align-top">
                <td class="px-3 py-2 text-zoho-muted">{{ $list->firstItem() + $index }}</td>
                <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-700">
                    {{ \Carbon\Carbon::parse($row->date)->format('d M Y') }}
                    <div class="text-[11px] text-zoho-muted">{{ \Carbon\Carbon::parse($row->date)->format('h:i A') }}</div>
                </td>
                <td class="px-3 py-2">
                    @php
                        $typeClass = match ($row->trans_type) {
                            'Amount Received' => 'bg-emerald-50 text-emerald-700',
                            'Amount Paid' => 'bg-blue-50 text-blue-700',
                            'Item In' => 'bg-violet-50 text-violet-700',
                            default => 'bg-rose-50 text-rose-700',
                        };
                    @endphp
                    <span class="inline-flex px-2 py-0.5 text-[11px] font-medium rounded {{ $typeClass }}">
                        {{ $row->trans_type }}
                    </span>
                    @if($row->desc && $row->desc !== '-')
                        <div class="text-[11px] text-zoho-muted mt-1 max-w-[140px] truncate" title="{{ $row->desc }}">{{ $row->desc }}</div>
                    @endif
                </td>
                <td class="px-3 py-2">
                    @if(!empty($items))
                        <div class="flex flex-col gap-1">
                            @foreach($items as $item)
                                <div class="text-xs font-medium text-gray-900 capitalize">
                                    {{ $item['item_name'] ?? 'N/A' }}
                                </div>
                            @endforeach
                        </div>
                    @else
                        <span class="text-xs text-zoho-muted">—</span>
                    @endif
                </td>
                <td class="px-3 py-2">
                    @if(!empty($items))
                        <div class="flex flex-col gap-1">
                            @foreach($items as $item)
                                <div class="text-xs font-medium text-gray-700">
                                    {{ number_format((float) ($item['item_quantity'] ?? 0), 2) }}
                                </div>
                            @endforeach
                        </div>
                    @else
                        <span class="text-xs text-zoho-muted">—</span>
                    @endif
                </td>
                <td class="px-3 py-2 text-xs text-gray-600">
                    @if($row->bill_no || $row->payment_method)
                        <div class="flex flex-col gap-0.5">
                            @if($row->bill_no)<span>Bill: {{ $row->bill_no }}</span>@endif
                            @if($row->payment_method)<span>{{ $row->payment_method }}</span>@endif
                        </div>
                    @else
                        <span class="text-zoho-muted">—</span>
                    @endif
                </td>
                <td class="px-3 py-2 text-right text-rose-600 whitespace-nowrap">
                    @if(($row->debit ?? 0) > 0)
                        ₹ {{ number_format($row->debit, 2) }}
                    @endif
                </td>
                <td class="px-3 py-2 text-right text-emerald-600 whitespace-nowrap">
                    @if(($row->credit ?? 0) > 0)
                        ₹ {{ number_format($row->credit, 2) }}
                    @endif
                </td>
                <td class="px-3 py-2 text-right font-medium text-gray-900 whitespace-nowrap">
                    ₹ {{ number_format($row->running_balance, 2) }}
                </td>
                <td class="px-3 py-2 text-center whitespace-nowrap">
                    <a href="{{ route('transactions.invoice', $row->id) }}" target="_blank" class="text-xs text-zoho-blue hover:underline mr-1">PDF</a>
                    <span><x-button.edit wire:click="edit({{$row->id}})"/></span>
                    <span><x-button.delete wire:click="getDelete({{$row->id}})"/></span>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="px-3 py-8 text-center text-xs text-zoho-muted">No transactions found.</td>
            </tr>
        @endforelse

        <tr class="border-t bg-gray-50 text-sm font-semibold">
            <td class="px-3 py-2.5" colspan="6">
                Filter totals
                <span class="font-normal text-xs text-zoho-muted ml-1">(all matched rows, not only this page)</span>
            </td>
            <td class="px-3 py-2.5 text-right text-rose-600">₹ {{ number_format($filterTotals['totalDebit'], 2) }}</td>
            <td class="px-3 py-2.5 text-right text-emerald-600">₹ {{ number_format($filterTotals['totalCredit'], 2) }}</td>
            <td class="px-3 py-2.5 text-right text-gray-900">₹ {{ number_format($filterTotals['balance'], 2) }}</td>
            <td class="px-3 py-2.5"></td>
        </tr>
        <tr class="bg-white text-sm">
            <td class="px-3 py-2.5" colspan="6">
                <span class="font-semibold text-gray-900">Party closing balance</span>
                <span class="text-xs text-zoho-muted ml-1">(all active transactions)</span>
            </td>
            <td class="px-3 py-2.5 text-right text-rose-600">₹ {{ number_format($partyTotals['totalDebit'], 2) }}</td>
            <td class="px-3 py-2.5 text-right text-emerald-600">₹ {{ number_format($partyTotals['totalCredit'], 2) }}</td>
            <td class="px-3 py-2.5 text-right font-semibold {{ $partyTotals['balance'] < 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                ₹ {{ number_format($partyTotals['balance'], 2) }}
            </td>
            <td class="px-3 py-2.5"></td>
        </tr>
    </x-table.temp>
    </div>
    <x-modal.delete/>

    <div class="my-5 mb-12">{{$list->links()}}</div>

{{--    <div class="my-5 mb-12">{{$list->links()}}</div>--}}

    <div class="fixed bottom-1 right-6 max-w-max py-4 ">
        <x-button.add wire:click="save">Add Transaction</x-button.add>
    </div>
</div>
