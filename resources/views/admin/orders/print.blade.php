<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Order {{ $order->order_number }}</title>
    <style>
        body{font-family: Arial, sans-serif; font-size:12px}
        .container{max-width:720px;margin:0 auto}
        .text-right{text-align:right}
        .muted{color:#666}
        table{width:100%;border-collapse:collapse}
        th,td{padding:6px;border-bottom:1px solid #ddd}
        .totals td{border:none}
        @media print{ .no-print{ display:none } }
    </style>
    <script>window.addEventListener('load', () => window.print())</script>
    </head>
<body>
    <div class="container">
        <h3>Struk Order</h3>
        <div>
            <div><strong>No. Order:</strong> {{ $order->order_number }}</div>
            <div class="muted">{{ $order->created_at->format('d M Y H:i') }}</div>
        </div>
        <hr>
        <div>
            <div><strong>Pelanggan:</strong> {{ $order->customer?->name }} ({{ $order->customer?->phone }})</div>
            <div><strong>Layanan:</strong> {{ $order->service_type === 'pickup_delivery' ? 'Antar Jemput' : 'Drop Off' }}</div>
        </div>
        <h4>Item</h4>
        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product?->name }}</td>
                        <td class="text-right">{{ $item->quantity }} {{ $item->product?->unit }}</td>
                        <td class="text-right">Rp {{ number_format($item->unit_price,0,',','.') }}</td>
                        <td class="text-right">Rp {{ number_format($item->total_price,0,',','.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <table class="totals" style="margin-top:10px">
            <tr>
                <td class="text-right"><strong>Subtotal:</strong></td>
                <td class="text-right" style="width:140px">Rp {{ number_format($order->subtotal,0,',','.') }}</td>
            </tr>
            <tr>
                <td class="text-right"><strong>Total:</strong></td>
                <td class="text-right">Rp {{ number_format($order->total,0,',','.') }}</td>
            </tr>
        </table>
        <hr>
        <div class="muted">Terima kasih telah menggunakan layanan kami.</div>
        <div class="no-print" style="margin-top:10px"><button onclick="window.print()">Cetak</button></div>
    </div>
</body>
</html>


