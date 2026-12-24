<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <title>Invoice #{{ $order->order_number }} - Dosbros</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 2rem;
            background: #f3f4f6;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .invoice-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f3f4f6;
        }
        .invoice-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #10b981;
        }
        .invoice-details {
            text-align: right;
        }
        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        .info-group h3 {
            font-size: 0.875rem;
            color: #64748b;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .info-group p {
            margin: 0;
            font-weight: 500;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }
        .invoice-table th {
            background: #f8fafc;
            padding: 0.75rem;
            text-align: left;
            font-weight: 600;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
        }
        .invoice-table td {
            padding: 0.75rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .invoice-total {
            text-align: right;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 2px solid #f3f4f6;
        }
        .total-row {
            display: flex;
            justify-content: flex-end;
            gap: 2rem;
            margin-bottom: 0.5rem;
        }
        .total-label {
            color: #64748b;
            font-weight: 500;
        }
        .total-value {
            font-weight: 700;
            font-size: 1.25rem;
            color: #10b981;
        }
        .print-btn {
            display: block;
            width: 100%;
            padding: 1rem;
            background: #10b981;
            color: white;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            border-radius: 8px;
            margin-top: 2rem;
            cursor: pointer;
            border: none;
        }
        @media print {
            body { background: white; padding: 0; }
            .invoice-container { box-shadow: none; padding: 0; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <div>
                <div class="invoice-logo">Dosbros</div>
                @php $site = \App\Models\SiteSetting::values(); @endphp
                <p>{{ $site['address'] }}<br>WhatsApp {{ $site['whatsapp'] }}</p>
            </div>
            <div class="invoice-details">
                <h1 style="margin: 0; font-size: 1.5rem; color: #1e293b;">INVOICE</h1>
                <p style="margin: 0.25rem 0; color: #64748b;">#{{ $order->order_number }}</p>
                <p style="margin: 0; color: #64748b;">{{ $order->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <div class="invoice-info">
            <div class="info-group">
                <h3>Ditagihkan Kepada</h3>
                <p>{{ $order->customer->name }}</p>
                <p>{{ $order->customer->phone }}</p>
                <p>{{ $order->address->full_address ?? $order->customer->address ?? '-' }}</p>
            </div>
            <div class="info-group" style="text-align: right;">
                <h3>Status Pembayaran</h3>
                <p style="color: {{ $order->payment_status == 'lunas' ? '#15803d' : '#c2410c' }}; font-weight: 700;">
                    {{ strtoupper($order->payment_status_label) }}
                </p>
            </div>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Qty</th>
                    <th>Harga Satuan</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->item_name }}{{ $item->material ? ' (' . $item->material . ')' : '' }}</td>
                        <td>{{ $item->amount_label }}</td>
                        <td>Rp {{ number_format($item->price_per_unit, 0, ',', '.') }}</td>
                        <td style="text-align: right;">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="invoice-total">
            <div class="total-row">
                <span class="total-label">Subtotal</span>
                <span class="total-value" style="font-size: 1rem;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
            @if($order->additional_charge > 0)
                <div class="total-row">
                    <span class="total-label">Biaya Tambahan</span>
                    <span class="total-value" style="font-size: 1rem;">Rp {{ number_format($order->additional_charge, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="total-row" style="margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px solid #e2e8f0;">
                <span class="total-label">Total Tagihan</span>
                <span class="total-value">Rp {{ number_format($order->final_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <button onclick="window.print()" class="print-btn">Cetak Invoice</button>
    </div>
</body>
</html>
