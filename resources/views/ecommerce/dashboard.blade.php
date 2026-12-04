@extends('layouts.app')
@section('content')
<h1 class="mb-4">Pesanan saya</h1>
<div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th><th>Tanggal</th><th>Total</th><th>Status</th></tr></thead><tbody>
@forelse($orders as $order)<tr><td><a href="{{ route('customer.view_order', $order->invoice) }}">{{ $order->invoice }}</a></td><td>{{ $order->created_at->format('d/m/Y') }}</td><td>Rp {{ number_format($order->total, 0, ',', '.') }}</td><td>{{ $order->status_label }}</td></tr>@empty<tr><td colspan="4">Anda belum membuat pesanan.</td></tr>@endforelse
</tbody></table></div>{{ $orders->links() }}
@endsection
