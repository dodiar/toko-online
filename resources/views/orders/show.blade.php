@extends('layouts.app')
@section('content')
@include('orders.summary')
@if($order->payment)
<section class="summary mb-4"><h2 class="h4">Pembayaran</h2><p>{{ $order->payment->name }} — {{ $order->payment->transfer_to }} — {{ $order->payment->transfer_date }}</p><a href="{{ route('orders.attachment', [$order->invoice, 'payment']) }}">Lihat bukti transfer</a>
@if($order->status === 1)<form action="{{ route('orders.approve_payment', $order->invoice) }}" method="post" class="mt-3">@csrf<button class="btn btn-dark">Setujui pembayaran</button></form>@endif</section>
@endif
@if($order->status === 2)
<form action="{{ route('orders.shipping', $order->invoice) }}" method="post" class="summary mb-4">@csrf<label for="tracking_number" class="form-label">Nomor resi</label><input id="tracking_number" class="form-control mb-3" name="tracking_number" required maxlength="100"><button class="btn btn-dark">Kirim pesanan</button></form>
@endif
@if($order->return)
<section class="summary mb-4"><h2 class="h4">Retur</h2><p>{{ $order->return->reason }}</p><p>Rekening refund {{ $order->return->refund_transfer }}</p><a href="{{ route('orders.attachment', [$order->invoice, 'return']) }}">Lihat foto retur</a>
@if($order->return->status === 0)<form action="{{ route('orders.approve_return', $order->invoice) }}" method="post" class="mt-3">@csrf<button class="btn btn-dark" name="status" value="1">Setujui retur</button> <button class="btn btn-outline-dark" name="status" value="2">Tolak retur</button></form>
@else<p class="mt-3">Retur {{ $order->return->status === 1 ? 'disetujui' : 'ditolak' }}</p>@endif</section>
@endif
@if($order->status === 0)<form action="{{ route('orders.destroy', $order) }}" method="post">@csrf @method('delete')<button class="btn btn-outline-danger">Hapus pesanan baru</button></form>@endif
@endsection
