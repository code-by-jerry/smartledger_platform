<div class="space-y-4">
    <!-- Header -->
    <div class="bg-white px-4 py-3 rounded-md border border-zoho-border flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-lg font-semibold text-gray-900">Dashboard</h1>
            <p class="text-xs text-zoho-muted mt-0.5">
                Business overview — {{ $customers->count() }} customers · {{ $suppliers->count() }} suppliers · {{ number_format($totalTransactions) }} transactions
            </p>
        </div>
        <div class="text-left sm:text-right">
            <p class="text-xs text-zoho-muted">Last updated</p>
            <p class="text-xs font-medium text-gray-700">{{ now()->format('M d, Y H:i') }}</p>
        </div>
    </div>

    <!-- Primary KPIs (4 focused cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
        <div class="bg-white px-4 py-3.5 rounded-md border border-zoho-border">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-zoho-muted">Total Sales (Item Out)</p>
                <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-rose-50 text-rose-700">{{ $transactionTypeCounts['Item Out'] ?? 0 }} txns</span>
            </div>
            <p class="text-2xl font-semibold text-gray-900 mt-1.5">₹{{ number_format($totalDisbursed, 2) }}</p>
            <p class="text-xs text-zoho-muted mt-1.5">
                Received: <span class="font-medium text-emerald-600">₹{{ number_format($totalReceived, 2) }}</span>
            </p>
        </div>

        <div class="bg-white px-4 py-3.5 rounded-md border border-zoho-border">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-zoho-muted">Total Purchases (Item In)</p>
                <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-violet-50 text-violet-700">{{ $transactionTypeCounts['Item In'] ?? 0 }} txns</span>
            </div>
            <p class="text-2xl font-semibold text-gray-900 mt-1.5">₹{{ number_format($totalPurchased, 2) }}</p>
            <p class="text-xs text-zoho-muted mt-1.5">
                Paid: <span class="font-medium text-blue-600">₹{{ number_format($totalPaid, 2) }}</span>
            </p>
        </div>

        <div class="bg-white px-4 py-3.5 rounded-md border border-zoho-border">
            @php $custGet = \App\Services\BalanceService::isGetForParty(1, $customerBalance); @endphp
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-zoho-muted">Customer Net Balance</p>
                <span class="text-[11px] font-medium px-2 py-0.5 rounded {{ $custGet === null ? 'bg-gray-100 text-gray-700' : ($custGet ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700') }}">
                    {{ \App\Services\BalanceService::labelForParty(1, $customerBalance) }}
                </span>
            </div>
            <p class="text-2xl font-semibold {{ $custGet === null ? 'text-gray-900' : ($custGet ? 'text-emerald-600' : 'text-rose-600') }} mt-1.5">₹{{ number_format(abs($customerBalance), 2) }}</p>
            <p class="text-xs text-zoho-muted mt-1.5 truncate">
                Get ₹{{ number_format($customerReceivable, 0) }} · Give ₹{{ number_format($customerPayable, 0) }}
            </p>
        </div>

        <div class="bg-white px-4 py-3.5 rounded-md border border-zoho-border">
            @php $suppGet = \App\Services\BalanceService::isGetForParty(2, $supplierBalance); @endphp
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-zoho-muted">Supplier Net Balance</p>
                <span class="text-[11px] font-medium px-2 py-0.5 rounded {{ $suppGet === null ? 'bg-gray-100 text-gray-700' : ($suppGet ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700') }}">
                    {{ \App\Services\BalanceService::labelForParty(2, $supplierBalance) }}
                </span>
            </div>
            <p class="text-2xl font-semibold {{ $suppGet === null ? 'text-gray-900' : ($suppGet ? 'text-emerald-600' : 'text-rose-600') }} mt-1.5">₹{{ number_format(abs($supplierBalance), 2) }}</p>
            <p class="text-xs text-zoho-muted mt-1.5 truncate">
                Give ₹{{ number_format($supplierPayable, 0) }} · Get ₹{{ number_format($supplierReceivable, 0) }}
            </p>
        </div>
    </div>

    <!-- Trends Charts -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-3">
        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Transaction Value Trend</h3>
                    <p class="text-xs text-zoho-muted">Last 6 months volume</p>
                </div>
                <span class="text-xs font-medium text-gray-700">Avg ₹{{ number_format($averageTransaction, 2) }} / txn</span>
            </div>
            <canvas id="transactionValueChart" width="400" height="190"></canvas>
        </div>

        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Transaction Count Trend</h3>
                    <p class="text-xs text-zoho-muted">Last 6 months activity</p>
                </div>
                <span class="text-xs font-medium text-gray-700">{{ number_format($totalTransactions) }} total</span>
            </div>
            <canvas id="transactionTrendChart" width="400" height="190"></canvas>
        </div>
    </div>

    <!-- Aging Bar + Operations Summary -->
    @php
        $agingTotal = max((float) ($agingTotals['total'] ?? 0), 0);
        $agingCurrentPct = $agingTotal > 0 ? ($agingTotals['current'] / $agingTotal) * 100 : 0;
        $aging31Pct = $agingTotal > 0 ? ($agingTotals['days_31_60'] / $agingTotal) * 100 : 0;
        $aging61Pct = $agingTotal > 0 ? ($agingTotals['days_61_90'] / $agingTotal) * 100 : 0;
        $aging90Pct = $agingTotal > 0 ? ($agingTotals['days_90_plus'] / $agingTotal) * 100 : 0;
    @endphp
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">
        <div class="bg-white p-4 rounded-md border border-zoho-border lg:col-span-2 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900">Customer Receivables Aging</h3>
                        <p class="text-xs text-zoho-muted">Outstanding total: <span class="font-semibold text-gray-900">₹{{ number_format($agingTotals['total'], 2) }}</span></p>
                    </div>
                    <a href="{{ route('aging.page') }}" wire:navigate class="text-xs font-medium text-zoho-blue hover:underline">View report →</a>
                </div>

                <!-- Visual Progress Bar -->
                <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden flex my-4">
                    <div class="bg-emerald-500 h-full" style="width: {{ number_format($agingCurrentPct, 2) }}%" title="0-30 days"></div>
                    <div class="bg-amber-400 h-full" style="width: {{ number_format($aging31Pct, 2) }}%" title="31-60 days"></div>
                    <div class="bg-orange-500 h-full" style="width: {{ number_format($aging61Pct, 2) }}%" title="61-90 days"></div>
                    <div class="bg-rose-500 h-full" style="width: {{ number_format($aging90Pct, 2) }}%" title="90+ days"></div>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-3 border-t border-gray-100">
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                        <span class="text-xs text-zoho-muted">0–30 days</span>
                    </div>
                    <p class="text-sm font-semibold text-gray-900 mt-1">₹{{ number_format($agingTotals['current'], 2) }}</p>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                        <span class="text-xs text-zoho-muted">31–60 days</span>
                    </div>
                    <p class="text-sm font-semibold text-gray-900 mt-1">₹{{ number_format($agingTotals['days_31_60'], 2) }}</p>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-orange-500"></span>
                        <span class="text-xs text-zoho-muted">61–90 days</span>
                    </div>
                    <p class="text-sm font-semibold text-gray-900 mt-1">₹{{ number_format($agingTotals['days_61_90'], 2) }}</p>
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                        <span class="text-xs text-zoho-muted">90+ days</span>
                    </div>
                    <p class="text-sm font-semibold text-rose-600 mt-1">₹{{ number_format($agingTotals['days_90_plus'], 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-semibold text-gray-900">Inventory &amp; Parties</h3>
                <a href="{{ route('products.page') }}" wire:navigate class="text-xs font-medium text-zoho-blue hover:underline">Manage →</a>
            </div>
            <div class="divide-y divide-gray-100 text-sm">
                <div class="py-2 flex items-center justify-between">
                    <span class="text-xs text-zoho-muted">Active Products</span>
                    <span class="font-semibold text-gray-900">{{ $productCount }}</span>
                </div>
                <div class="py-2 flex items-center justify-between">
                    <span class="text-xs text-zoho-muted">Low Stock Items</span>
                    <span class="font-semibold {{ $lowStockCount > 0 ? 'text-amber-600' : 'text-gray-900' }}">{{ $lowStockCount }}</span>
                </div>
                <div class="py-2 flex items-center justify-between">
                    <span class="text-xs text-zoho-muted">Active Customers</span>
                    <span class="font-semibold text-gray-900">{{ $customers->count() }}</span>
                </div>
                <div class="py-2 flex items-center justify-between">
                    <span class="text-xs text-zoho-muted">Active Suppliers</span>
                    <span class="font-semibold text-gray-900">{{ $suppliers->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Breakdown Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Transaction Type Breakdown</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div class="max-h-48 flex items-center justify-center">
                    <canvas id="transactionTypeChart" width="220" height="220"></canvas>
                </div>
                <div class="divide-y divide-gray-100 text-xs">
                    @foreach($transactionTypeCounts as $type => $count)
                    <div class="py-2 flex items-center justify-between gap-2">
                        <div>
                            <p class="font-medium text-gray-800">{{ $type }}</p>
                            <p class="text-[11px] text-zoho-muted">{{ $count }} transactions</p>
                        </div>
                        <p class="font-semibold text-gray-900">₹{{ number_format($transactionTypeAmounts[$type] ?? 0, 2) }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Party Distribution</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div class="max-h-48 flex items-center justify-center">
                    <canvas id="partyChart" width="220" height="220"></canvas>
                </div>
                <div class="divide-y divide-gray-100 text-xs">
                    <div class="py-2.5 flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-800">Customers</p>
                            <p class="text-[11px] text-zoho-muted">Active accounts</p>
                        </div>
                        <p class="text-base font-semibold text-gray-900">{{ $customers->count() }}</p>
                    </div>
                    <div class="py-2.5 flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-800">Suppliers</p>
                            <p class="text-[11px] text-zoho-muted">Active vendors</p>
                        </div>
                        <p class="text-base font-semibold text-gray-900">{{ $suppliers->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Parties -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-2">Top Customers by Balance</h3>
            <div class="divide-y divide-gray-100">
                @forelse($topCustomers as $customer)
                <div class="flex items-center justify-between py-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="h-7 w-7 rounded-full bg-gray-100 flex items-center justify-center text-xs font-semibold text-gray-700 shrink-0">{{ substr($customer->name, 0, 1) }}</div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $customer->name }}</p>
                            <p class="text-[11px] text-zoho-muted">Received ₹{{ number_format($customer->totalCredit, 2) }}</p>
                        </div>
                    </div>
                    <div class="text-right shrink-0 pl-2">
                        <p class="text-sm font-semibold {{ $customer->balance >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">₹{{ number_format($customer->balance, 2) }}</p>
                    </div>
                </div>
                @empty
                <p class="text-xs text-zoho-muted py-2">No customer balance data available yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white p-4 rounded-md border border-zoho-border">
            <h3 class="text-sm font-semibold text-gray-900 mb-2">Top Suppliers by Balance</h3>
            <div class="divide-y divide-gray-100">
                @forelse($topSuppliers as $supplier)
                <div class="flex items-center justify-between py-2.5">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="h-7 w-7 rounded-full bg-gray-100 flex items-center justify-center text-xs font-semibold text-gray-700 shrink-0">{{ substr($supplier->name, 0, 1) }}</div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $supplier->name }}</p>
                            <p class="text-[11px] text-zoho-muted">Purchased ₹{{ number_format($supplier->totalDebit, 2) }}</p>
                        </div>
                    </div>
                    <div class="text-right shrink-0 pl-2">
                        <p class="text-sm font-semibold {{ $supplier->balance >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">₹{{ number_format($supplier->balance, 2) }}</p>
                    </div>
                </div>
                @empty
                <p class="text-xs text-zoho-muted py-2">No supplier balance data available yet.</p>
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
            <a href="{{ route('customer.page') }}" wire:navigate class="text-xs font-medium text-zoho-blue hover:underline whitespace-nowrap">View all →</a>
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

    <script>
        (function() {
            const initDashboardCharts = () => {
                if (typeof Chart === 'undefined') {
                    return;
                }

                const trendCanvas = document.getElementById('transactionTrendChart');
                const valueCanvas = document.getElementById('transactionValueChart');
                const typeCanvas = document.getElementById('transactionTypeChart');
                const partyCanvas = document.getElementById('partyChart');

                if (!trendCanvas || !valueCanvas || !typeCanvas || !partyCanvas) {
                    return;
                }

                [trendCanvas, valueCanvas, typeCanvas, partyCanvas].forEach((canvas) => {
                    const existing = Chart.getChart(canvas);
                    if (existing) {
                        existing.destroy();
                    }
                });

                const monthlyLabels = @json($monthlyData->pluck('month'));
                const monthlyCounts = @json($monthlyData->pluck('count'));
                const monthlyAmounts = @json($monthlyData->pluck('amount'));
                const transactionTypeLabels = @json(array_keys($transactionTypeCounts));
                const transactionTypeCounts = @json(array_values($transactionTypeCounts));
                const partyCounts = @json([$customers->count(), $suppliers->count()]);

                const gridColor = 'rgba(229, 231, 235, 0.9)';
                const tickColor = '#6b7280';

                new Chart(trendCanvas.getContext('2d'), {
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
                            tooltip: { callbacks: { label: (context) => `${context.parsed.y} transactions` } }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor } },
                            x: { grid: { color: gridColor }, ticks: { color: tickColor } }
                        }
                    }
                });

                new Chart(valueCanvas.getContext('2d'), {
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
                            tooltip: { callbacks: { label: (context) => `₹${context.parsed.y.toLocaleString()}` } }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: gridColor },
                                ticks: { callback: (value) => `₹${value.toLocaleString()}`, color: tickColor }
                            },
                            x: { grid: { color: gridColor }, ticks: { color: tickColor } }
                        }
                    }
                });

                new Chart(typeCanvas.getContext('2d'), {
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

                new Chart(partyCanvas.getContext('2d'), {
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
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initDashboardCharts, { once: true });
            } else {
                initDashboardCharts();
            }
            document.addEventListener('livewire:navigated', initDashboardCharts, { once: true });
        })();
    </script>
</div>
