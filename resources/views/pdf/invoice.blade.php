<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $transaction->invoice_number ?? 'Document #' . $transaction->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; margin: 24px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #e5e7eb; padding-bottom: 12px; margin-bottom: 16px; }
        .title { font-size: 20px; font-weight: bold; color: #1f2937; }
        .muted { color: #6b7280; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #e5e7eb; padding: 7px 8px; text-align: left; }
        th { background-color: #f9fafb; font-size: 11px; text-transform: uppercase; color: #4b5563; }
        .right { text-align: right; }
        .totals { margin-top: 16px; width: 280px; margin-left: auto; }
        .totals td { border: none; padding: 4px 6px; }
        .totals tr.grand td { border-top: 2px solid #111827; font-weight: bold; font-size: 13px; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="title">{{ $business->name ?? config('app.name', 'SmartLedger') }}</div>
            @if(!empty($business?->gstin))<div class="muted">GSTIN: {{ $business->gstin }}</div>@endif
            @if(!empty($business?->address))<div class="muted">{{ $business->address }}</div>@endif
            @if(!empty($business?->phone))<div class="muted">Phone: {{ $business->phone }}</div>@endif
        </div>
        <div style="text-align: right;">
            <div class="title">{{ in_array($transaction->trans_type, ['Amount Received', 'Amount Paid'], true) ? 'RECEIPT' : 'TAX INVOICE' }}</div>
            <div><strong>No:</strong> {{ $transaction->invoice_number ?? ('DOC-' . $transaction->id) }}</div>
            <div class="muted">Date: {{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}</div>
            <div class="muted">Type: {{ $transaction->trans_type }}</div>
        </div>
    </div>

    <div>
        <strong>Bill To / Party:</strong> {{ $party->name }}<br>
        @if($party->phone)<span class="muted">Phone: {{ $party->phone }}</span><br>@endif
        @if($party->gstin)<span class="muted">GSTIN: {{ $party->gstin }}</span><br>@endif
        @if($party->adrs_1)<span class="muted">Address: {{ $party->adrs_1 }}</span>@endif
    </div>

    @if(!empty($items))
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item</th>
                    <th>HSN</th>
                    <th class="right">Qty</th>
                    <th class="right">Rate</th>
                    <th class="right">GST %</th>
                    <th class="right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    @php
                        $lineAmt = ((float) ($item['item_quantity'] ?? 0)) * ((float) ($item['item_price'] ?? 0));
                    @endphp
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $item['item_name'] ?? 'Item' }}</td>
                        <td>{{ $item['hsn_code'] ?? '—' }}</td>
                        <td class="right">{{ number_format((float) ($item['item_quantity'] ?? 0), 2) }}</td>
                        <td class="right">₹ {{ number_format((float) ($item['item_price'] ?? 0), 2) }}</td>
                        <td class="right">{{ number_format((float) ($item['gst_rate'] ?? 0), 2) }}%</td>
                        <td class="right">₹ {{ number_format($lineAmt, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <table class="totals">
        <tr>
            <td>Subtotal:</td>
            <td class="right">₹ {{ number_format($subtotal, 2) }}</td>
        </tr>
        @if((float) ($transaction->cgst_amount ?? 0) > 0)
            <tr>
                <td>CGST:</td>
                <td class="right">₹ {{ number_format((float) $transaction->cgst_amount, 2) }}</td>
            </tr>
            <tr>
                <td>SGST:</td>
                <td class="right">₹ {{ number_format((float) $transaction->sgst_amount, 2) }}</td>
            </tr>
        @endif
        @if((float) ($transaction->igst_amount ?? 0) > 0)
            <tr>
                <td>IGST:</td>
                <td class="right">₹ {{ number_format((float) $transaction->igst_amount, 2) }}</td>
            </tr>
        @endif
        <tr class="grand">
            <td>Grand Total:</td>
            <td class="right">₹ {{ number_format($grandTotal, 2) }}</td>
        </tr>
    </table>

    @if($transaction->desc && $transaction->desc !== '-')
        <p class="muted" style="margin-top: 20px;"><strong>Notes:</strong> {{ $transaction->desc }}</p>
    @endif
</body>
</html>
