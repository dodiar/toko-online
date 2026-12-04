<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Invoice {{ $order->invoice }}</title><style>body{font-family:DejaVu Sans,sans-serif;font-size:11px}table{width:100%;border-collapse:collapse}th,td{padding:8px;border-bottom:1px solid #ccc;text-align:left}</style></head><body>
<h1>Toko Online</h1><h2>{{ $order->invoice }}</h2><p>{{ $order->customer_name }}<br>{{ $order->customer_address }}</p>
<table><thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>@foreach($order->details as $detail)<tr><td>{{ $detail->product_name }}</td><td>{{ number_format($detail->price, 0, ',', '.') }}</td><td>{{ $detail->qty }}</td><td>{{ number_format($detail->price * $detail->qty, 0, ',', '.') }}</td></tr>@endforeach</tbody></table>
<p>Ongkir Rp {{ number_format($order->cost, 0, ',', '.') }}</p><h3>Total Rp {{ number_format($order->total, 0, ',', '.') }}</h3><p>Status {{ $order->status_label }}</p>
</body></html>
