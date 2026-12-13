<div class="space-y-3">
    <div class="bg-white px-3 py-2.5 border border-zoho-border rounded-md flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-base font-semibold text-gray-900">
                {{ $partyType == '2' ? 'Payables Aging (You will give)' : 'Receivables Aging (You will get)' }}
            </h1>
            <p class="text-xs text-zoho-muted mt-0.5">
                {{ $partyType == '2'
                    ? 'Outstanding supplier balances — You will give (Item In unpaid by Amount Paid)'
                    : 'Outstanding customer balances — You will get (Item Out unpaid by Amount Received)' }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <select wire:model.live="partyType" class="text-sm border-zoho-border rounded-md py-1.5 px-2">
                <option value="1">Customers</option>
                <option value="2">Suppliers</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
        <div class="bg-white px-3 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">0–30 days</p>
            <p class="text-lg font-semibold text-emerald-600 mt-1">₹{{ number_format($totals['current'], 2) }}</p>
        </div>
        <div class="bg-white px-3 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">31–60 days</p>
            <p class="text-lg font-semibold text-amber-600 mt-1">₹{{ number_format($totals['days_31_60'], 2) }}</p>
        </div>
        <div class="bg-white px-3 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">61–90 days</p>
            <p class="text-lg font-semibold text-orange-600 mt-1">₹{{ number_format($totals['days_61_90'], 2) }}</p>
        </div>
        <div class="bg-white px-3 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">90+ days</p>
            <p class="text-lg font-semibold text-rose-600 mt-1">₹{{ number_format($totals['days_90_plus'], 2) }}</p>
        </div>
        <div class="bg-white px-3 py-3 rounded-md border border-zoho-border col-span-2 md:col-span-1">
            <p class="text-xs text-zoho-muted">Total outstanding</p>
            <p class="text-lg font-semibold text-gray-900 mt-1">₹{{ number_format($totals['total'], 2) }}</p>
        </div>
    </div>

    <!-- Mobile Aging Cards -->
    <div class="md:hidden space-y-2.5">
        @forelse($rows as $row)
            <div class="bg-white p-3 rounded-md border border-zoho-border space-y-2">
                <div class="flex items-start justify-between gap-2">
                    <a href="{{ route('transaction.page', $row['party_id']) }}" wire:navigate class="font-semibold text-gray-900 hover:text-zoho-blue">
                        {{ $row['name'] }}
                        @if($row['phone'])<div class="text-xs font-normal text-zoho-muted">{{ $row['phone'] }}</div>@endif
                    </a>
                    <span class="font-semibold text-sm text-gray-900">₹{{ number_format($row['total'], 2) }}</span>
                </div>
                <div class="grid grid-cols-4 gap-1.5 pt-1.5 border-t border-gray-100 text-[11px]">
                    <div><span class="text-zoho-muted block">0–30</span><span class="font-medium text-emerald-600">₹{{ number_format($row['current'], 0) }}</span></div>
                    <div><span class="text-zoho-muted block">31–60</span><span class="font-medium text-amber-600">₹{{ number_format($row['days_31_60'], 0) }}</span></div>
                    <div><span class="text-zoho-muted block">61–90</span><span class="font-medium text-orange-600">₹{{ number_format($row['days_61_90'], 0) }}</span></div>
                    <div><span class="text-zoho-muted block">90+</span><span class="font-medium text-rose-600">₹{{ number_format($row['days_90_plus'], 0) }}</span></div>
                </div>
            </div>
        @empty
            <div class="bg-white p-6 rounded-md border border-zoho-border text-center text-xs text-zoho-muted">
                No outstanding balances in this aging report.
            </div>
        @endforelse
    </div>

    <div class="hidden md:block bg-white border border-zoho-border rounded-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-zoho-border text-[11px] uppercase tracking-wide text-zoho-muted">
                <tr>
                    <th class="px-3 py-2 text-left">Party</th>
                    <th class="px-3 py-2 text-right">0–30</th>
                    <th class="px-3 py-2 text-right">31–60</th>
                    <th class="px-3 py-2 text-right">61–90</th>
                    <th class="px-3 py-2 text-right">90+</th>
                    <th class="px-3 py-2 text-right">Total</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse($rows as $row)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2.5">
                            <a href="{{ route('transaction.page', $row['party_id']) }}" wire:navigate class="font-medium text-gray-900 hover:text-zoho-blue">{{ $row['name'] }}</a>
                            @if($row['phone'])
                                <div class="text-xs text-zoho-muted">{{ $row['phone'] }}</div>
                            @endif
                        </td>
                        <td class="px-3 py-2.5 text-right text-emerald-600">₹{{ number_format($row['current'], 2) }}</td>
                        <td class="px-3 py-2.5 text-right text-amber-600">₹{{ number_format($row['days_31_60'], 2) }}</td>
                        <td class="px-3 py-2.5 text-right text-orange-600">₹{{ number_format($row['days_61_90'], 2) }}</td>
                        <td class="px-3 py-2.5 text-right text-rose-600">₹{{ number_format($row['days_90_plus'], 2) }}</td>
                        <td class="px-3 py-2.5 text-right font-semibold text-gray-900">₹{{ number_format($row['total'], 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3 py-8 text-center text-xs text-zoho-muted">No outstanding balances in this aging report.</td>
                    </tr>
                @endforelse
                </tbody>
                @if($rows->count())
                    <tfoot class="bg-gray-50 border-t border-zoho-border text-sm font-semibold">
                    <tr>
                        <td class="px-3 py-2.5">Total</td>
                        <td class="px-3 py-2.5 text-right">₹{{ number_format($totals['current'], 2) }}</td>
                        <td class="px-3 py-2.5 text-right">₹{{ number_format($totals['days_31_60'], 2) }}</td>
                        <td class="px-3 py-2.5 text-right">₹{{ number_format($totals['days_61_90'], 2) }}</td>
                        <td class="px-3 py-2.5 text-right">₹{{ number_format($totals['days_90_plus'], 2) }}</td>
                        <td class="px-3 py-2.5 text-right">₹{{ number_format($totals['total'], 2) }}</td>
                    </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
