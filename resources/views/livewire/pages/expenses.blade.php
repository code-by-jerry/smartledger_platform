<div class="space-y-3">
    <div class="bg-white px-3 py-2.5 border border-zoho-border rounded-md flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-base font-semibold text-gray-900">Expenses &amp; Profit</h1>
            <p class="text-xs text-zoho-muted mt-0.5">Track business expenses and net profit</p>
        </div>
        <button type="button" wire:click="save"
                class="px-3 py-2 rounded-md bg-zoho-blue text-white text-sm font-medium hover:bg-blue-700">
            + Add Expense
        </button>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white px-4 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Net Sales</p>
            <p class="text-lg font-semibold text-gray-900 mt-1">₹{{ number_format($netSales, 2) }}</p>
        </div>
        <div class="bg-white px-4 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Net Purchases</p>
            <p class="text-lg font-semibold text-gray-900 mt-1">₹{{ number_format($netPurchases, 2) }}</p>
        </div>
        <div class="bg-white px-4 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Expenses</p>
            <p class="text-lg font-semibold text-rose-600 mt-1">₹{{ number_format($totalExpenses, 2) }}</p>
        </div>
        <div class="bg-white px-4 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Net Profit</p>
            <p class="text-lg font-semibold {{ $netProfit >= 0 ? 'text-emerald-600' : 'text-rose-600' }} mt-1">₹{{ number_format($netProfit, 2) }}</p>
        </div>
    </div>

    <div class="bg-white border border-zoho-border rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-zoho-border text-[11px] uppercase text-zoho-muted">
                    <tr>
                        <th class="px-3 py-2 text-left">Date</th>
                        <th class="px-3 py-2 text-left">Category</th>
                        <th class="px-3 py-2 text-left">Mode</th>
                        <th class="px-3 py-2 text-right">Amount</th>
                        <th class="px-3 py-2 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($list as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 text-xs text-zoho-muted whitespace-nowrap">{{ $row->date->format('d M Y') }}</td>
                            <td class="px-3 py-2">
                                <div class="font-medium text-gray-900">{{ $row->category }}</div>
                                @if($row->note)<div class="text-xs text-zoho-muted">{{ $row->note }}</div>@endif
                            </td>
                            <td class="px-3 py-2 text-xs text-gray-700">{{ $row->payment_method }}</td>
                            <td class="px-3 py-2 text-right font-semibold text-rose-600 whitespace-nowrap">₹{{ number_format($row->amount, 2) }}</td>
                            <td class="px-3 py-2 text-center whitespace-nowrap">
                                <x-button.edit wire:click="edit({{ $row->id }})"/>
                                <x-button.delete wire:click="getDelete({{ $row->id }})"/>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-8 text-center text-xs text-zoho-muted">No expenses recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="my-4">{{ $list->links() }}</div>
    <x-modal.delete/>

    <x-forms.create :id="$vid">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <x-input.floating label="Category (e.g. Rent, Salary)" wire:model="category"/>
                @error('category') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <x-input.floating label="Amount" type="number" step="0.01" inputmode="decimal" wire:model="amount"/>
                @error('amount') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <x-input.modal-select label="Payment Method" wire:model="payment_method">
                <option value="Cash">Cash</option>
                <option value="UPI">UPI</option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Cheque">Cheque</option>
                <option value="Card">Card</option>
            </x-input.modal-select>
            <x-input.floating label="Date" type="date" wire:model="date"/>
            <div class="sm:col-span-2">
                <x-input.floating label="Note" wire:model="note"/>
            </div>
        </div>
    </x-forms.create>
</div>
