<div class="space-y-3">
    <div class="bg-white px-3 py-2.5 border border-zoho-border rounded-md flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-base font-semibold text-gray-900">Daily Cash Book</h1>
            <p class="text-xs text-zoho-muted mt-0.5">Money received, supplier payments, and expenses by payment mode</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <select wire:model.live="dateFilter" class="text-sm border-zoho-border rounded-md py-1.5 px-2">
                <option value="today">Today</option>
                <option value="yesterday">Yesterday</option>
                <option value="last_7_days">Last 7 days</option>
                <option value="last_30_days">Last 30 days</option>
                <option value="all">All dates</option>
            </select>
            <select wire:model.live="paymentMethod" class="text-sm border-zoho-border rounded-md py-1.5 px-2">
                <option value="all">All modes</option>
                <option value="Cash">Cash</option>
                <option value="UPI">UPI</option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="Cheque">Cheque</option>
                <option value="Card">Card</option>
                <option value="Other">Other</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="bg-white px-4 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Cash / Bank In</p>
            <p class="text-xl font-semibold text-emerald-600 mt-1">₹{{ number_format($totalIn, 2) }}</p>
        </div>
        <div class="bg-white px-4 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Cash / Bank Out</p>
            <p class="text-xl font-semibold text-rose-600 mt-1">₹{{ number_format($totalOut, 2) }}</p>
        </div>
        <div class="bg-white px-4 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Net Balance</p>
            <p class="text-xl font-semibold {{ $netCash >= 0 ? 'text-emerald-600' : 'text-rose-600' }} mt-1">₹{{ number_format($netCash, 2) }}</p>
        </div>
    </div>

    @if(!empty($byMode))
        <div class="bg-white p-3 rounded-md border border-zoho-border flex flex-wrap gap-3">
            @foreach($byMode as $mode => $net)
                <div class="px-3 py-1.5 rounded bg-gray-50 border border-zoho-border text-xs">
                    <span class="text-zoho-muted">{{ $mode }}:</span>
                    <span class="font-semibold {{ $net >= 0 ? 'text-emerald-600' : 'text-rose-600' }} ml-1">₹{{ number_format($net, 2) }}</span>
                </div>
            @endforeach
        </div>
    @endif

    <div class="bg-white border border-zoho-border rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-zoho-border text-[11px] uppercase text-zoho-muted">
                    <tr>
                        <th class="px-3 py-2 text-left">Date</th>
                        <th class="px-3 py-2 text-left">Party / Category</th>
                        <th class="px-3 py-2 text-left">Mode</th>
                        <th class="px-3 py-2 text-right">In</th>
                        <th class="px-3 py-2 text-right">Out</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($entries as $entry)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-2 text-xs text-zoho-muted whitespace-nowrap">{{ $entry['date']->format('d M Y') }}</td>
                            <td class="px-3 py-2">
                                <div class="font-medium text-gray-900">{{ $entry['label'] }}</div>
                                <div class="text-xs text-zoho-muted">{{ $entry['category'] }} @if($entry['note'])· {{ $entry['note'] }}@endif</div>
                            </td>
                            <td class="px-3 py-2 text-xs text-gray-700">{{ $entry['mode'] }}</td>
                            <td class="px-3 py-2 text-right text-emerald-600 whitespace-nowrap">{{ $entry['in'] > 0 ? '₹' . number_format($entry['in'], 2) : '' }}</td>
                            <td class="px-3 py-2 text-right text-rose-600 whitespace-nowrap">{{ $entry['out'] > 0 ? '₹' . number_format($entry['out'], 2) : '' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-8 text-center text-xs text-zoho-muted">No cash or bank entries for this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
