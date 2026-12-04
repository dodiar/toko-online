<div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th><th>Tanggal</th><th>Status</th><th>Total</th></tr></thead><tbody>
@foreach($orders as $order)<tr><td>{{ $order->invoice }}</td><td>{{ $order->created_at->format('d/m/Y') }}</td><td>{{ $order->status_label }}</td><td>Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr>@endforeach
</tbody></table></div><p>{{ $orders->count() }} pesanan, total Rp {{ number_format($orders->sum('total'), 0, ',', '.') }}</p>
