<div class="bg-white border border-zoho-border rounded-md overflow-hidden">
    <div class="px-3 py-2.5 border-b border-zoho-border flex items-center justify-between">
        <h2 class="text-sm font-semibold text-gray-900">{{ $title ?? 'Table' }}</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-sm">
            <thead>
            <tr class="bg-gray-50 text-zoho-muted text-[11px] uppercase tracking-wide border-b border-zoho-border">
                {{ $head }}
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
