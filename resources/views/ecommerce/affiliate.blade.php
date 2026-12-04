@extends('layouts.app')
@section('content')
<h1>Afiliasi</h1><p>Bagikan tautan afiliasi dari halaman detail produk. Komisi pesanan selesai sebesar 10% dari subtotal, maksimal Rp 10.000 per pesanan.</p>
<div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th><th>Komisi</th><th>Status</th></tr></thead><tbody>
@forelse($orders as $order)<tr><td>{{ $order->invoice }}</td><td>Rp {{ number_format($order->commission, 0, ',', '.') }}</td><td>{{ $order->ref_status ? 'Dicairkan' : 'Menunggu pencairan manual' }}</td></tr>@empty<tr><td colspan="3">Belum ada komisi dari pesanan selesai.</td></tr>@endforelse
</tbody></table></div>{{ $orders->links() }}
@endsection
