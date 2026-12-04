@extends('layouts.app')
@section('content')
<h1 class="mb-4">Pesanan</h1><form method="get" class="d-flex flex-wrap gap-2 mb-4">
<label for="q" class="visually-hidden">Cari invoice</label><input id="q" class="form-control w-auto" name="q" value="{{ request('q') }}" placeholder="Cari invoice">
<label for="status" class="visually-hidden">Status</label><select id="status" class="form-select w-auto" name="status"><option value="">Semua status</option>@foreach(\App\Models\Order::STATUSES as $value => $label)<option value="{{ $value }}" @selected((string)request('status') === (string)$value)>{{ $label }}</option>@endforeach</select><button class="btn btn-dark">Filter</button></form>
<div class="table-responsive"><table class="table"><thead><tr><th>Invoice</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr></thead><tbody>
@forelse($orders as $order)<tr><td><a href="{{ route('orders.view', $order->invoice) }}">{{ $order->invoice }}</a></td><td>{{ $order->customer_name }}</td><td>Rp {{ number_format($order->total, 0, ',', '.') }}</td><td>{{ $order->status_label }}</td></tr>@empty<tr><td colspan="4">Belum ada pesanan.</td></tr>@endforelse
</tbody></table></div>{{ $orders->links() }}
@endsection
