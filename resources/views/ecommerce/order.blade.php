@extends('layouts.app')
@section('content')
@include('orders.summary')
<a class="btn btn-outline-dark mb-4" href="{{ route('customer.order_pdf', $order->invoice) }}">Unduh invoice PDF</a>
@if($order->status === 0)
<section class="summary"><h2 class="h4">Konfirmasi pembayaran transfer</h2>
<p class="text-secondary">Hubungi pengelola toko untuk rekening tujuan, lalu unggah bukti transfer sesuai total invoice.</p>
<form method="post" action="{{ route('customer.savePayment', $order->invoice) }}" enctype="multipart/form-data">@csrf
@foreach(['name' => 'Nama pengirim', 'transfer_to' => 'Bank dan rekening tujuan', 'transfer_date' => 'Tanggal transfer', 'amount' => 'Nominal transfer'] as $field => $label)
    <label class="form-label" for="{{ $field }}">{{ $label }}</label><input id="{{ $field }}" class="form-control mb-3" name="{{ $field }}" type="{{ $field === 'transfer_date' ? 'date' : ($field === 'amount' ? 'number' : 'text') }}" value="{{ old($field, $field === 'amount' ? $order->total : '') }}" required>
@endforeach
<label for="proof" class="form-label">Bukti transfer JPG, PNG, atau WebP, maksimal 2 MB</label><input id="proof" class="form-control mb-3" type="file" name="proof" accept="image/jpeg,image/png,image/webp" required><button class="btn btn-dark">Kirim konfirmasi</button>
</form></section>
@endif
@if($order->status === 3 && !$order->return)
<form action="{{ route('customer.order_accept', $order->invoice) }}" method="post" class="mb-4">@csrf<button class="btn btn-success">Pesanan sudah diterima</button></form>
@endif
@if(in_array($order->status, [3,4], true) && !$order->return)
<details class="summary"><summary>Ajukan retur</summary><form action="{{ route('customer.return', $order->invoice) }}" method="post" enctype="multipart/form-data" class="mt-3">@csrf @method('put')
<label for="reason" class="form-label">Alasan</label><textarea id="reason" class="form-control mb-3" name="reason" required></textarea>
<label for="refund_transfer" class="form-label">Rekening pengembalian dana</label><input id="refund_transfer" class="form-control mb-3" name="refund_transfer" required>
<label for="photo" class="form-label">Foto produk JPG, PNG, atau WebP, maksimal 2 MB</label><input id="photo" class="form-control mb-3" type="file" name="photo" accept="image/jpeg,image/png,image/webp" required><button class="btn btn-dark">Kirim retur</button>
</form></details>
@endif
@if($order->return)<p>Retur {{ [0 => 'menunggu pemeriksaan', 1 => 'disetujui', 2 => 'ditolak'][$order->return->status] }}. {{ $order->return->reason }}</p>@endif
@endsection
