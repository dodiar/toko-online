<h1 class="h3">{{ $order->invoice }}</h1><p>{{ $order->status_label }}</p>
<p>{{ $order->customer_name }} &middot; {{ $order->customer_phone }}</p><p>{{ $order->customer_address }}<br>{{ $order->district->name }}, {{ $order->district->city->name }}, {{ $order->district->city->province->name }}</p>
<div class="table-responsive"><table class="table"><thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead><tbody>
@foreach($order->details as $detail)<tr><td>{{ $detail->product_name }}</td><td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td><td>{{ $detail->qty }}</td><td>Rp {{ number_format($detail->price * $detail->qty, 0, ',', '.') }}</td></tr>@endforeach
</tbody></table></div>
<p>Ongkir ({{ $order->shipping }}) Rp {{ number_format($order->cost, 0, ',', '.') }}</p><p class="fs-4">Total Rp {{ number_format($order->total, 0, ',', '.') }}</p>
@if($order->tracking_number)<p>Nomor resi {{ $order->tracking_number }}</p>@endif
