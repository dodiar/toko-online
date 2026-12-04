@extends('layouts.app')
@section('content')
<h1 class="mb-4">Dashboard administrator</h1><div class="row g-3">
@foreach(['Produk' => $products, 'Pelanggan' => $customers, 'Pesanan' => $orders, 'Pendapatan pesanan selesai' => 'Rp '.number_format($revenue, 0, ',', '.')] as $label => $value)
<div class="col-md-6 col-xl-3"><div class="summary h-100"><p>{{ $label }}</p><strong class="fs-3">{{ $value }}</strong></div></div>
@endforeach
</div>
@endsection
