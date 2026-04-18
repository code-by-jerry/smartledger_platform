{{--<x-layouts.master>--}}

<div class="space-y-8">
    <!-- Header -->
    <div class="bg-[#FCF8F0] p-8 rounded-[28px] mb-6 border border-[#E4DED3] shadow-[0_22px_70px_-40px_rgba(15,23,42,0.25)]">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-serif font-semibold text-slate-900">Dashboard Analytics</h1>
                <p class="text-slate-600 mt-2 max-w-2xl">A clean business overview with focused customer, supplier and transaction intelligence.</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-slate-500">Last updated</p>
                <p class="text-sm font-medium text-slate-700">{{ now()->format('M d, Y H:i') }}</p>
            </div>
        </div>
    </div>

    <!-- Primary Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-7 rounded-[26px] shadow-[0_20px_60px_-40px_rgba(15,23,42,0.16)] border border-[#E4E0D6] hover:shadow-[0_24px_80px_-40px_rgba(15,23,42,0.20)] transition-shadow duration-300">
            <p class="text-sm font-medium text-slate-500">Total Customers</p>
            <p class="text-4xl font-serif font-semibold text-slate-900 mt-4">{{ $customers->count() }}</p>
            <p class="text-sm text-amber-700 mt-3">Active customer records</p>
        </div>

        <div class="bg-white p-7 rounded-[26px] shadow-[0_20px_60px_-40px_rgba(15,23,42,0.16)] border border-[#E4E0D6] hover:shadow-[0_24px_80px_-40px_rgba(15,23,42,0.20)] transition-shadow duration-300">
            <p class="text-sm font-medium text-slate-500">Total Suppliers</p>
            <p class="text-4xl font-serif font-semibold text-slate-900 mt-4">{{ $suppliers->count() }}</p>
            <p class="text-sm text-amber-700 mt-3">Active supplier records</p>
        </div>

        <div class="bg-white p-7 rounded-[26px] shadow-[0_20px_60px_-40px_rgba(15,23,42,0.16)] border border-[#E4E0D6] hover:shadow-[0_24px_80px_-40px_rgba(15,23,42,0.20)] transition-shadow duration-300">
            <p class="text-sm font-medium text-slate-500">Total Transactions</p>
            <p class="text-4xl font-serif font-semibold text-slate-900 mt-4">{{ $totalTransactions }}</p>
            <p class="text-sm text-slate-500 mt-3">All transaction events included</p>
        </div>

        <div class="bg-white p-7 rounded-[26px] shadow-[0_20px_60px_-40px_rgba(15,23,42,0.16)] border border-[#E4E0D6] hover:shadow-[0_24px_80px_-40px_rgba(15,23,42,0.20)] transition-shadow duration-300">
            <p class="text-sm font-medium text-slate-500">Total Received</p>
            <p class="text-4xl font-serif font-semibold text-amber-700 mt-4">₹{{ number_format($totalReceived, 2) }}</p>
            <p class="text-sm text-slate-500 mt-3">Incoming payments and receipts</p>
        </div>

        <div class="bg-white p-7 rounded-[26px] shadow-[0_20px_60px_-40px_rgba(15,23,42,0.16)] border border-[#E4E0D6] hover:shadow-[0_24px_80px_-40px_rgba(15,23,42,0.20)] transition-shadow duration-300">
            <p class="text-sm font-medium text-slate-500">Total Disbursed</p>
            <p class="text-4xl font-serif font-semibold text-rose-600 mt-4">₹{{ number_format($totalDisbursed, 2) }}</p>
            <p class="text-sm text-slate-500 mt-3">Outgoing item and payment flows</p>
        </div>

        <div class="bg-white p-7 rounded-[26px] shadow-[0_20px_60px_-40px_rgba(15,23,42,0.16)] border border-[#E4E0D6] hover:shadow-[0_24px_80px_-40px_rgba(15,23,42,0.20)] transition-shadow duration-300">
            <p class="text-sm font-medium text-slate-500">Average Transaction Value</p>
            <p class="text-4xl font-serif font-semibold text-slate-900 mt-4">₹{{ number_format($averageTransaction, 2) }}</p>
            <p class="text-sm text-slate-500 mt-3">Average value per transaction</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-7 rounded-[28px] shadow-[0_22px_70px_-40px_rgba(15,23,42,0.18)] border border-[#E4E0D6]">
            <h3 class="text-lg font-serif font-semibold text-slate-900 mb-5">Receivables / Payables</h3>
            <div class="grid grid-cols-1 gap-4">
                <div class="rounded-3xl border border-[#F0E7D8] p-5 bg-[#FEF9F2]">
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Customer Receivable</p>
                    <p class="mt-3 text-2xl font-serif font-semibold text-amber-700">₹{{ number_format($customerReceivable, 2) }}</p>
                </div>
                <div class="rounded-3xl border border-[#F0E7D8] p-5 bg-[#FEF6F5]">
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Supplier Payable</p>
                    <p class="mt-3 text-2xl font-serif font-semibold text-rose-700">₹{{ number_format($supplierPayable, 2) }}</p>
                </div>
                <div class="rounded-3xl border border-[#F0E7D8] p-5 bg-[#F3F8FF]">
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Customer Payable</p>
                    <p class="mt-3 text-2xl font-serif font-semibold text-slate-900">₹{{ number_format($customerPayable, 2) }}</p>
                </div>
                <div class="rounded-3xl border border-[#F0E7D8] p-5 bg-[#F8F4FF]">
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Supplier Receivable</p>
                    <p class="mt-3 text-2xl font-serif font-semibold text-violet-700">₹{{ number_format($supplierReceivable, 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-7 rounded-[28px] shadow-[0_22px_70px_-40px_rgba(15,23,42,0.18)] border border-[#E4E0D6]">
            <h3 class="text-lg font-serif font-semibold text-slate-900 mb-5">Net Balance Snapshot</h3>
            <div class="grid grid-cols-1 gap-4">
                <div class="rounded-3xl p-5 bg-[#FAF7F2] border border-[#F0E7D8]">
                    <p class="text-sm text-slate-500">Customer total balance</p>
                    <p class="text-2xl font-serif font-semibold {{ $customerBalance >= 0 ? 'text-amber-700' : 'text-rose-700' }} mt-3">₹{{ number_format(abs($customerBalance), 2) }}</p>
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400 mt-2">{{ $customerBalance >= 0 ? 'Net receivable' : 'Net payable' }}</p>
                </div>
                <div class="rounded-3xl p-5 bg-[#FAF7F2] border border-[#F0E7D8]">
                    <p class="text-sm text-slate-500">Supplier total balance</p>
                    <p class="text-2xl font-serif font-semibold {{ $supplierBalance >= 0 ? 'text-amber-700' : 'text-rose-700' }} mt-3">₹{{ number_format(abs($supplierBalance), 2) }}</p>
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400 mt-2">{{ $supplierBalance >= 0 ? 'Net receivable' : 'Net payable' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-7 rounded-[28px] shadow-[0_22px_70px_-40px_rgba(15,23,42,0.18)] border border-[#E4E0D6]">
            <h3 class="text-lg font-serif font-semibold text-slate-900 mb-5">Activity Snapshot</h3>
            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-3xl p-5 bg-[#F4F7FB] border border-[#E9EEF5]">
                    <p class="text-sm text-slate-500">Customers</p>
                    <p class="text-2xl font-serif font-semibold text-slate-900 mt-3">{{ $customers->count() }}</p>
                </div>
                <div class="rounded-3xl p-5 bg-[#F8F2FB] border border-[#EFE4F7]">
                    <p class="text-sm text-slate-500">Suppliers</p>
                    <p class="text-2xl font-serif font-semibold text-slate-900 mt-3">{{ $suppliers->count() }}</p>
                </div>
                <div class="rounded-3xl p-5 bg-[#F6FBF6] border border-[#E6F2EA]">
                    <p class="text-sm text-slate-500">Received</p>
                    <p class="text-2xl font-serif font-semibold text-amber-700 mt-3">₹{{ number_format($totalReceived, 2) }}</p>
                </div>
                <div class="rounded-3xl p-5 bg-[#FFF5F5] border border-[#F5E2E2]">
                    <p class="text-sm text-slate-500">Disbursed</p>
                    <p class="text-2xl font-serif font-semibold text-rose-700 mt-3">₹{{ number_format($totalDisbursed, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-7 rounded-[28px] shadow-[0_22px_70px_-40px_rgba(15,23,42,0.18)] border border-[#E4E0D6]">
            <h3 class="text-lg font-serif font-semibold text-slate-900 mb-4">Transaction Count Trend</h3>
            <canvas id="transactionTrendChart" width="400" height="220"></canvas>
        </div>

        <div class="bg-white p-7 rounded-[28px] shadow-[0_22px_70px_-40px_rgba(15,23,42,0.18)] border border-[#E4E0D6]">
            <h3 class="text-lg font-serif font-semibold text-slate-900 mb-4">Transaction Value Trend</h3>
            <canvas id="transactionValueChart" width="400" height="220"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-7 rounded-[28px] shadow-[0_22px_70px_-40px_rgba(15,23,42,0.18)] border border-[#E4E0D6]">
            <h3 class="text-lg font-serif font-semibold text-slate-900 mb-4">Transaction Type Breakdown</h3>
            <canvas id="transactionTypeChart" width="400" height="220"></canvas>
            <div class="mt-6 grid grid-cols-2 gap-3">
                @foreach($transactionTypeCounts as $type => $count)
                <div class="rounded-[24px] border border-[#E8E4DD] p-4 bg-[#FAF7F0]">
                    <p class="text-sm font-medium text-slate-600">{{ $type }}</p>
                    <p class="text-xl font-serif font-semibold text-slate-900 mt-2">{{ $count }}</p>
                    <p class="text-sm text-slate-500 mt-1">₹{{ number_format($transactionTypeAmounts[$type] ?? 0, 2) }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white p-7 rounded-[28px] shadow-[0_22px_70px_-40px_rgba(15,23,42,0.18)] border border-[#E4E0D6]">
            <h3 class="text-lg font-serif font-semibold text-slate-900 mb-4">Party Distribution</h3>
            <canvas id="partyChart" width="400" height="220"></canvas>
            <div class="mt-6 grid grid-cols-2 gap-3">
                <div class="rounded-[24px] border border-[#E8E4DD] p-4 bg-[#EFF6FF]">
                    <p class="text-sm font-medium text-slate-600">Customers</p>
                    <p class="text-2xl font-serif font-semibold text-slate-900 mt-2">{{ $customers->count() }}</p>
                </div>
                <div class="rounded-[24px] border border-[#E8E4DD] p-4 bg-[#F5F3FF]">
                    <p class="text-sm font-medium text-slate-600">Suppliers</p>
                    <p class="text-2xl font-serif font-semibold text-slate-900 mt-2-slate-900 mt-2">{{ $suppliers->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-7 rounded-[28px] shadow-[0_22px_70px_-40px_rgba(15,23,42,0.18)] border border-[#E4E0D6]">
            <h3 class="text-lg font-serif font-semibold text-slate-900 mb-4">Top Customers by Balance</h3>
            <div class="space-y-4">
                @forelse($topCustomers as $customer)
                <div class="flex items-center justify-between p-4 bg-[#F8F6F2] rounded-[24px] border border-[#E8E2D7]">
                    <div class="flex items-center gap-3">
                        <div class="h-11 w-11 rounded-full bg-[#EFF2FF] flex items-center justify-center text-slate-900 font-semibold">{{ substr($customer->name, 0, 1) }}</div>
                        <div>
                            <p class="font-medium text-slate-900">{{ $customer->name }}</p>
                            <p class="text-sm text-slate-500">Customer balance</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold {{ $customer->balance >= 0 ? 'text-amber-700' : 'text-rose-700' }}">₹{{ number_format($customer->balance, 2) }}</p>
                        <p class="text-xs text-slate-500">Received ₹{{ number_format($customer->totalCredit, 2) }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slate-500">No customer balance data available yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white p-7 rounded-[28px] shadow-[0_22px_70px_-40px_rgba(15,23,42,0.18)] border border-[#E4E0D6]">
            <h3 class="text-lg font-serif font-semibold text-slate-900 mb-4">Top Suppliers by Balance</h3>
            <div class="space-y-4">
                @forelse($topSuppliers as $supplier)
                <div class="flex items-center justify-between p-4 bg-[#F7F3FD] rounded-[24px] border border-[#E9E4F6]">
                    <div class="flex items-center gap-3">
                        <div class="h-11 w-11 rounded-full bg-[#F3E8FF] flex items-center justify-center text-purple-700 font-semibold">{{ substr($supplier->name, 0, 1) }}</div>
                        <div>
                            <p class="font-medium text-slate-900">{{ $supplier->name }}</p>
                            <p class="text-sm text-slate-500">Supplier balance</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold {{ $supplier->balance >= 0 ? 'text-amber-700' : 'text-rose-700' }}">₹{{ number_format($supplier->balance, 2) }}</p>
                        <p class="text-xs text-slate-500">Spent ₹{{ number_format($supplier->totalDebit, 2) }}</p>
                    </div>
                </div>
                @empty
                <p class="text-sm text-slatee-500">No supplier balance data available yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="bg-[#FEF9F2] rounded-[28px] border border-[#E5DED1] shadow-[0_24px_90px_-50px_rgba(15,23,42,0.16)]">
        <div class="p-6 border-b border-[#E4DED3]">
            <h3 class="text-lg font-serif font-semibold text-slate-900">Recent Transactions</h3>
            <p class="text-slate-600 mt-1">Latest activity across all parties</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-[0.15em]">Party</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-[0.15em]">Party Type</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-[0.15em]">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-[0.15em]">Transaction Type</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-[0.15em]">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-[0.15em]">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse($recentTransactions as $transaction)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                        <span class="text-sm font-medium text-gray-700">{{ substr($transaction->party->name ?? 'N/A', 0, 1) }}</span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $transaction->party->name ?? 'N/A' }}</div>
                                    <div class="text-sm text-gray-500">{{ $transaction->party->party_type == 1 ? 'Customer' : 'Supplier' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $transaction->party->party_type == 1 ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">{{ $transaction->party->party_type == 1 ? 'Customer' : 'Supplier' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">₹{{ number_format($transaction->amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $transaction->trans_type == 'Amount Received' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">{{ $transaction->trans_type }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $transaction->created_at->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap"><span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-800">{{ $transaction->trans_type == 'Amount Received' ? 'Completed' : 'Processed' }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">No recent transactions available.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200 text-right">
            <a href="{{ route('customer.page') }}" class="text-blue-600 hover:text-blue-800 font-medium">View all transactions →</a>
        </div>
    </div>

    <!-- Chart.js Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const monthlyLabels = @json($monthlyData->pluck('month'));
            const monthlyCounts = @json($monthlyData->pluck('count'));
            const monthlyAmounts = @json($monthlyData->pluck('amount'));
            const transactionTypeLabels = @json(array_keys($transactionTypeCounts));
            const transactionTypeCounts = @json(array_values($transactionTypeCounts));
            const partyCounts = @json([$customers->count(), $suppliers->count()]);

            const transactionTrendCtx = document.getElementById('transactionTrendChart').getContext('2d');
            new Chart(transactionTrendCtx, {
                type: 'line',
                data: {
                    labels: monthlyLabels,
                    datasets: [{
                        label: 'Transaction Count',
                        data: monthlyCounts,
                        borderColor: 'rgb(98, 68, 34)',
                        backgroundColor: 'rgba(191, 153, 0, 0.18)',
                        tension: 0.35,
                        fill: true,
                        pointRadius: 5,
                        pointBackgroundColor: 'rgb(98, 68, 34)'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: { callbacks: { label: function(context) { return `${context.parsed.y} transactions`; } } }
                    },
                    scales: { y: { beginAtZero: true, grid: { color: 'rgba(148, 163, 184, 0.15)' }, ticks: { color: '#475569' } }, x: { grid: { color: 'rgba(148, 163, 184, 0.12)' }, ticks: { color: '#475569' } } }
                }
            });

            const transactionValueCtx = document.getElementById('transactionValueChart').getContext('2d');
            new Chart(transactionValueCtx, {
                type: 'bar',
                data: {
                    labels: monthlyLabels,
                    datasets: [{
                        label: 'Transaction Value',
                        data: monthlyAmounts,
                        backgroundColor: 'rgba(98, 68, 34, 0.72)',
                        borderColor: 'rgb(98, 68, 34)',
                        borderWidth: 1,
                        borderRadius: 8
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
                            grid: { color: 'rgba(148, 163, 184, 0.15)' },
                            ticks: { callback: function(value) { return `₹${value.toLocaleString()}`; }, color: '#475569' }
                        },
                        x: {
                            grid: { color: 'rgba(148, 163, 184, 0.12)' },
                            ticks: { color: '#475569' }
                        }
                    }
                }
            });

            const transactionTypeCtx = document.getElementById('transactionTypeChart').getContext('2d');
            new Chart(transactionTypeCtx, {
                type: 'doughnut',
                data: {
                    labels: transactionTypeLabels,
                    datasets: [{
                        data: transactionTypeCounts,
                        backgroundColor: ['rgb(186, 135, 30)', 'rgb(79, 70, 229)'],
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom', labels: { color: '#334155' } } }
                }
            });

            const partyCtx = document.getElementById('partyChart').getContext('2d');
            new Chart(partyCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Customers', 'Suppliers'],
                    datasets: [{
                        data: partyCounts,
                        backgroundColor: ['rgb(56, 65, 93)', 'rgb(124, 58, 237)'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'bottom', labels: { color: '#334155' } } }
                }
            });
        });
    </script>
</div>
