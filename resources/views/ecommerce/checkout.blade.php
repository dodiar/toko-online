@extends('layouts.app')
@section('content')
<h1 class="mb-4">Checkout</h1>
@if($items->isEmpty())<p>Tambahkan produk ke keranjang terlebih dahulu.</p>
@else
<div class="row g-5"><div class="col-md-7">
<form action="{{ route('front.store_checkout') }}" method="post">@csrf
    <p>Pesanan untuk {{ auth('customer')->user()->name }}</p>
    <label for="customer_phone" class="form-label">Nomor telepon</label><input class="form-control mb-3" id="customer_phone" name="customer_phone" value="{{ old('customer_phone', auth('customer')->user()->phone_number) }}" required maxlength="30">
    <label for="customer_address" class="form-label">Alamat lengkap</label><textarea class="form-control mb-3" id="customer_address" name="customer_address" required maxlength="1000">{{ old('customer_address', auth('customer')->user()->address) }}</textarea>
    <div data-region-picker data-province="{{ old('province_id') }}" data-city="{{ old('city_id') }}" data-district="{{ old('district_id') }}"></div>
    <button class="btn btn-dark mt-4">Buat pesanan</button>
</form></div><div class="col-md-5"><div class="summary">
    <h2 class="h5">Ringkasan pesanan</h2>
    @foreach($items as $item)<p>{{ $item['product']->name }} &times; {{ $item['qty'] }}</p>@endforeach
    <hr><p>Subtotal Rp {{ number_format($subtotal, 0, ',', '.') }}</p>
    <p>Ongkir flat Rp {{ number_format(config('shop.shipping_flat_cost'), 0, ',', '.') }}</p>
    <p class="fs-4">Total Rp {{ number_format($subtotal + config('shop.shipping_flat_cost'), 0, ',', '.') }}</p>
</div></div></div>
@endif
@endsection
