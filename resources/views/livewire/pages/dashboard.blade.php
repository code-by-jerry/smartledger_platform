<div class="space-y-4">
    <!-- Header -->
    <div class="bg-white px-4 py-3 rounded-md border border-zoho-border flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-lg font-semibold text-gray-900">Dashboard</h1>
            <p class="text-xs text-zoho-muted mt-0.5">Business overview — customers, suppliers and transactions</p>
        </div>
        <div class="text-left sm:text-right">
            <p class="text-xs text-zoho-muted">Last updated</p>
            <p class="text-xs font-medium text-gray-700">{{ now()->format('M d, Y H:i') }}</p>
        </div>
    </div>

    <!-- Primary Metrics -->
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-7 gap-3">
        <div class="bg-white px-3 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Customers</p>
            <p class="text-xl font-semibold text-gray-900 mt-1">{{ $customers->count() }}</p>
        </div>
        <div class="bg-white px-3 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Suppliers</p>
            <p class="text-xl font-semibold text-gray-900 mt-1">{{ $suppliers->count() }}</p>
        </div>
        <div class="bg-white px-3 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Transactions</p>
            <p class="text-xl font-semibold text-gray-900 mt-1">{{ $totalTransactions }}</p>
        </div>
        <div class="bg-white px-3 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Received</p>
            <p class="text-xl font-semibold text-emerald-600 mt-1">₹{{ number_format($totalReceived, 2) }}</p>
        </div>
        <div class="bg-white px-3 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Paid</p>
            <p class="text-xl font-semibold text-blue-600 mt-1">₹{{ number_format($totalPaid, 2) }}</p>
        </div>
        <div class="bg-white px-3 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Sales (Item Out)</p>
            <p class="text-xl font-semibold text-rose-600 mt-1">₹{{ number_format($totalDisbursed, 2) }}</p>
        </div>
        <div class="bg-white px-3 py-3 rounded-md border border-zoho-border">
            <p class="text-xs text-zoho-muted">Purchases (Item In)</p>
            <p class="text-xl font-semibold text-violet-600 mt-1">₹{{ number_format($totalPurchased, 2) }}</p>
        </div>
    </div>

    <!-- Aging + Inventory snapshot -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-semibold text-gray-900">Customer Receivables Aging</h3>
                <a href="{{ route('aging.page') }}" class="text-xs font-medium text-zoho-blue hover:underline">View report →</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <div class="rounded border border-zoho-border px-2.5 py-2 bg-gray-50">
                    <p class="text-[11px] text-zoho-muted">0–30</p>
                    <p class="text-sm font-semibold text-emerald-600 mt-1">₹{{ number_format($agingTotals['current'], 2) }}</p>
                </div>
                <div class="rounded border border-zoho-border px-2.5 py-2 bg-gray-50">
                    <p class="text-[11px] text-zoho-muted">31–60</p>
                    <p class="text-sm font-semibold text-amber-600 mt-1">₹{{ number_format($agingTotals['days_31_60'], 2) }}</p>
                </div>
                <div class="rounded border border-zoho-border px-2.5 py-2 bg-gray-50">
                    <p class="text-[11px] text-zoho-muted">61–90</p>
                    <p class="text-sm font-semibold text-orange-600 mt-1">₹{{ number_format($agingTotals['days_61_90'], 2) }}</p>
                </div>
                <div class="rounded border border-zoho-border px-2.5 py-2 bg-gray-50">
                    <p class="text-[11px] text-zoho-muted">90+</p>
                    <p class="text-sm font-semibold text-rose-600 mt-1">₹{{ number_format($agingTotals['days_90_plus'], 2) }}</p>
                </div>
            </div>
            <p class="text-xs text-zoho-muted mt-3">Outstanding total: <span class="font-semibold text-gray-900">₹{{ number_format($agingTotals['total'], 2) }}</span></p>
        </div>

        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-semibold text-gray-900">Inventory</h3>
                <a href="{{ route('products.page') }}" class="text-xs font-medium text-zoho-blue hover:underline">Manage →</a>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div class="rounded border border-zoho-border px-3 py-3 bg-gray-50">
                    <p class="text-xs text-zoho-muted">Active products</p>
                    <p class="text-xl font-semibold text-gray-900 mt-1">{{ $productCount }}</p>
                </div>
                <div class="rounded border border-zoho-border px-3 py-3 bg-gray-50">
                    <p class="text-xs text-zoho-muted">Low stock</p>
                    <p class="text-xl font-semibold {{ $lowStockCount > 0 ? 'text-amber-600' : 'text-gray-900' }} mt-1">{{ $lowStockCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-3">
        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Receivables / Payables</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-1 gap-2">
                <div class="rounded border border-zoho-border px-3 py-2.5 bg-gray-50">
                    <p class="text-[11px] uppercase tracking-wide text-zoho-muted">Customer Receivable</p>
                    <p class="mt-1 text-base font-semibold text-emerald-600">₹{{ number_format($customerReceivable, 2) }}</p>
                </div>
                <div class="rounded border border-zoho-border px-3 py-2.5 bg-gray-50">
                    <p class="text-[11px] uppercase tracking-wide text-zoho-muted">Supplier Payable</p>
                    <p class="mt-1 text-base font-semibold text-rose-600">₹{{ number_format($supplierPayable, 2) }}</p>
                </div>
                <div class="rounded border border-zoho-border px-3 py-2.5 bg-gray-50">
                    <p class="text-[11px] uppercase tracking-wide text-zoho-muted">Customer Payable</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">₹{{ number_format($customerPayable, 2) }}</p>
                </div>
                <div class="rounded border border-zoho-border px-3 py-2.5 bg-gray-50">
                    <p class="text-[11px] uppercase tracking-wide text-zoho-muted">Supplier Receivable</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">₹{{ number_format($supplierReceivable, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Net Balance</h3>
            <div class="space-y-2">
                <div class="rounded border border-zoho-border px-3 py-3 bg-gray-50">
                    <p class="text-xs text-zoho-muted">Customer total balance</p>
                    <p class="text-lg font-semibold {{ $customerBalance >= 0 ? 'text-emerald-600' : 'text-rose-600' }} mt-1">₹{{ number_format(abs($customerBalance), 2) }}</p>
                    <p class="text-[11px] uppercase tracking-wide text-zoho-muted mt-1">{{ $customerBalance >= 0 ? 'Net receivable' : 'Net payable' }}</p>
                </div>
                <div class="rounded border border-zoho-border px-3 py-3 bg-gray-50">
                    <p class="text-xs text-zoho-muted">Supplier total balance</p>
                    <p class="text-lg font-semibold {{ $supplierBalance >= 0 ? 'text-emerald-600' : 'text-rose-600' }} mt-1">₹{{ number_format(abs($supplierBalance), 2) }}</p>
                    <p class="text-[11px] uppercase tracking-wide text-zoho-muted mt-1">{{ $supplierBalance >= 0 ? 'Net receivable' : 'Net payable' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Activity Snapshot</h3>
            <div class="grid grid-cols-2 gap-2">
                <div class="rounded border border-zoho-border px-3 py-3 bg-gray-50">
                    <p class="text-xs text-zoho-muted">Customers</p>
                    <p class="text-lg font-semibold text-gray-900 mt-1">{{ $customers->count() }}</p>
                </div>
                <div class="rounded border border-zoho-border px-3 py-3 bg-gray-50">
                    <p class="text-xs text-zoho-muted">Suppliers</p>
                    <p class="text-lg font-semibold text-gray-900 mt-1">{{ $suppliers->count() }}</p>
                </div>
                <div class="rounded border border-zoho-border px-3 py-3 bg-gray-50">
                    <p class="text-xs text-zoho-muted">Received</p>
                    <p class="text-base font-semibold text-emerald-600 mt-1">₹{{ number_format($totalReceived, 2) }}</p>
                </div>
                <div class="rounded border border-zoho-border px-3 py-3 bg-gray-50">
                    <p class="text-xs text-zoho-muted">Disbursed</p>
                    <p class="text-base font-semibold text-rose-600 mt-1">₹{{ number_format($totalDisbursed, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-3">
        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Transaction Count Trend</h3>
            <canvas id="transactionTrendChart" width="400" height="200"></canvas>
        </div>
        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Transaction Value Trend</h3>
            <canvas id="transactionValueChart" width="400" height="200"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Transaction Type Breakdown</h3>
            <canvas id="transactionTypeChart" width="400" height="200"></canvas>
            <div class="mt-3 grid grid-cols-2 gap-2">
                @foreach($transactionTypeCounts as $type => $count)
                <div class="rounded border border-zoho-border px-3 py-2.5 bg-gray-50">
                    <p class="text-xs font-medium text-gray-600">{{ $type }}</p>
                    <p class="text-base font-semibold text-gray-900 mt-1">{{ $count }}</p>
                    <p class="text-xs text-zoho-muted mt-0.5">₹{{ number_format($transactionTypeAmounts[$type] ?? 0, 2) }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Party Distribution</h3>
            <canvas id="partyChart" width="400" height="200"></canvas>
            <div class="mt-3 grid grid-cols-2 gap-2">
                <div class="rounded border border-zoho-border px-3 py-2.5 bg-gray-50">
                    <p class="text-xs font-medium text-gray-600">Customers</p>
                    <p class="text-lg font-semibold text-gray-900 mt-1">{{ $customers->count() }}</p>
                </div>
                <div class="rounded border border-zoho-border px-3 py-2.5 bg-gray-50">
                    <p class="text-xs font-medium text-gray-600">Suppliers</p>
                    <p class="text-lg font-semibold text-gray-900 mt-1">{{ $suppliers->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Top Customers by Balance</h3>
            <div class="space-y-2">
                @forelse($topCustomers as $customer)
                <div class="flex items-center justify-between px-3 py-2 rounded border border-zoho-border bg-gray-50">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="h-8 w-8 rounded-full bg-white border border-zoho-border flex items-center justify-center text-xs font-semibold text-gray-700 shrink-0">{{ substr($customer->name, 0, 1) }}</div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $customer->name }}</p>
                            <p class="text-xs text-zoho-muted">Customer balance</p>
                        </div>
                    </div>
                    <div class="text-right shrink-0 pl-2">
                        <p class="text-sm font-semibold {{ $customer->balance >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">₹{{ number_format($customer->balance, 2) }}</p>
                        <p class="text-[11px] text-zoho-muted">Received ₹{{ number_format($customer->totalCredit, 2) }}</p>
                    </div>
                </div>
                @empty
                <p class="text-xs text-zoho-muted">No customer balance data available yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Top Suppliers by Balance</h3>
            <div class="space-y-2">
                @forelse($topSuppliers as $supplier)
                <div class="flex items-center justify-between px-3 py-2 rounded border border-zoho-border bg-gray-50">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="h-8 w-8 rounded-full bg-white border border-zoho-border flex items-center justify-center text-xs font-semibold text-gray-700 shrink-0">{{ substr($supplier->name, 0, 1) }}</div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $supplier->name }}</p>
                            <p class="text-xs text-zoho-muted">Supplier balance</p>
                        </div>
                    </div>
                    <div class="text-right shrink-0 pl-2">
                        <p class="text-sm font-semibold {{ $supplier->balance >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">₹{{ number_format($supplier->balance, 2) }}</p>
                        <p class="text-[11px] text-zoho-muted">Spent ₹{{ number_format($supplier->totalDebit, 2) }}</p>
                    </div>
                </div>
                @empty
                <p class="text-xs text-zoho-muted">No supplier balance data available yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="bg-white rounded-md border border-zoho-border overflow-hidden">
        <div class="px-4 py-3 border-b border-zoho-border flex items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-semibold text-gray-900">Recent Transactions</h3>
                <p class="text-xs text-zoho-muted mt-0.5">Latest activity across all parties</p>
            </div>
            <a href="{{ route('customer.page') }}" class="text-xs font-medium text-zoho-blue hover:underline whitespace-nowrap">View all →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-sm">
                <thead class="bg-gray-50 border-b border-zoho-border">
                    <tr>
                        <th class="px-3 py-2 text-left text-[11px] font-semibold text-zoho-muted uppercase tracking-wide">Party</th>
                        <th class="px-3 py-2 text-left text-[11px] font-semibold text-zoho-muted uppercase tracking-wide">Type</th>
                        <th class="px-3 py-2 text-left text-[11px] font-semibold text-zoho-muted uppercase tracking-wide">Amount</th>
                        <th class="px-3 py-2 text-left text-[11px] font-semibold text-zoho-muted uppercase tracking-wide">Transaction</th>
                        <th class="px-3 py-2 text-left text-[11px] font-semibold text-zoho-muted uppercase tracking-wide">Date</th>
                        <th class="px-3 py-2 text-left text-[11px] font-semibold text-zoho-muted uppercase tracking-wide">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentTransactions as $transaction)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2.5 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <div class="h-7 w-7 rounded-full bg-gray-100 flex items-center justify-center text-[11px] font-medium text-gray-700">{{ substr($transaction->party->name ?? 'N/A', 0, 1) }}</div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $transaction->party->name ?? 'N/A' }}</div>
                                    <div class="text-xs text-zoho-muted">{{ $transaction->party->party_type == 1 ? 'Customer' : 'Supplier' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-2.5 whitespace-nowrap">
                            <span class="inline-flex px-2 py-0.5 text-[11px] font-medium rounded {{ $transaction->party->party_type == 1 ? 'bg-blue-50 text-blue-700' : 'bg-violet-50 text-violet-700' }}">{{ $transaction->party->party_type == 1 ? 'Customer' : 'Supplier' }}</span>
                        </td>
                        <td class="px-3 py-2.5 whitespace-nowrap text-sm font-medium text-gray-900">₹{{ number_format($transaction->amount, 2) }}</td>
                        <td class="px-3 py-2.5 whitespace-nowrap">
                            @php
                                $dashTypeClass = match ($transaction->trans_type) {
                                    'Amount Received' => 'bg-emerald-50 text-emerald-700',
                                    'Amount Paid' => 'bg-blue-50 text-blue-700',
                                    'Item In' => 'bg-violet-50 text-violet-700',
                                    default => 'bg-rose-50 text-rose-700',
                                };
                            @endphp
                            <span class="inline-flex px-2 py-0.5 text-[11px] font-medium rounded {{ $dashTypeClass }}">{{ $transaction->trans_type }}</span>
                        </td>
                        <td class="px-3 py-2.5 whitespace-nowrap text-xs text-zoho-muted">{{ $transaction->created_at->format('M d, Y') }}</td>
                        <td class="px-3 py-2.5 whitespace-nowrap"><span class="inline-flex px-2 py-0.5 text-[11px] font-medium rounded bg-gray-100 text-gray-700">Processed</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-3 py-8 text-center text-xs text-zoho-muted">No recent transactions available.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const monthlyLabels = @json($monthlyData->pluck('month'));
            const monthlyCounts = @json($monthlyData->pluck('count'));
            const monthlyAmounts = @json($monthlyData->pluck('amount'));
            const transactionTypeLabels = @json(array_keys($transactionTypeCounts));
            const transactionTypeCounts = @json(array_values($transactionTypeCounts));
            const partyCounts = @json([$customers->count(), $suppliers->count()]);

            const gridColor = 'rgba(229, 231, 235, 0.9)';
            const tickColor = '#6b7280';

            new Chart(document.getElementById('transactionTrendChart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: monthlyLabels,
                    datasets: [{
                        label: 'Transaction Count',
                        data: monthlyCounts,
                        borderColor: '#2c7be5',
                        backgroundColor: 'rgba(44, 123, 229, 0.12)',
                        tension: 0.3,
                        fill: true,
                        pointRadius: 3,
                        pointBackgroundColor: '#2c7be5'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: function(context) { return `${context.parsed.y} transactions`; } } }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } },
                        x: { grid: { color: gridColor }, ticks: { color: tickColor } }
                    }
                }
            });

            new Chart(document.getElementById('transactionValueChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: monthlyLabels,
                    datasets: [{
                        label: 'Transaction Value',
                        data: monthlyAmounts,
                        backgroundColor: 'rgba(44, 123, 229, 0.75)',
                        borderColor: '#2c7be5',
                        borderWidth: 0,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: function(context) { return `₹${context.parsed.y.toLocaleString()}`; } } }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: gridColor },
                            ticks: { callback: function(value) { return `₹${value.toLocaleString()}`; }, color: tickColor }
                        },
                        x: { grid: { color: gridColor }, ticks: { color: tickColor } }
                    }
                }
            });

            new Chart(document.getElementById('transactionTypeChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: transactionTypeLabels,
                    datasets: [{
                        data: transactionTypeCounts,
                        backgroundColor: ['#e11d48', '#10b981', '#7c3aed', '#2c7be5'],
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom', labels: { color: '#374151', boxWidth: 12, font: { size: 11 } } } }
                }
            });

            new Chart(document.getElementById('partyChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Customers', 'Suppliers'],
                    datasets: [{
                        data: partyCounts,
                        backgroundColor: ['#2c7be5', '#64748b'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom', labels: { color: '#374151', boxWidth: 12, font: { size: 11 } } } }
                }
            });
        });
    </script>
</div>
