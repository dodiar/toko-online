@extends('layouts.app')
@section('content')
<div class="row g-5">
    <div class="col-md-6">
        @if($product->image)<img class="product-image" src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
        @else<div class="product-placeholder">Foto belum tersedia</div>@endif
    </div>
    <div class="col-md-6">
        <p class="text-secondary">{{ $product->category->name }}</p><h1>{{ $product->name }}</h1>
        <p class="fs-3 my-4">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
        <p class="preserve-lines">{{ $product->description }}</p><p>Berat {{ $product->weight }} gram</p>
        <form action="{{ route('front.cart') }}" method="post" class="d-flex gap-2 my-4">@csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <label for="qty" class="visually-hidden">Jumlah</label><input id="qty" class="form-control quantity" type="number" min="1" max="100" name="qty" value="1" required>
            <button class="btn btn-dark">Tambah ke keranjang</button>
        </form>
        @auth('customer')<label for="referral" class="form-label">Tautan afiliasi Anda</label><input id="referral" class="form-control" readonly value="{{ route('front.afiliasi', [auth('customer')->id(), $product->id]) }}">@endauth
    </div>
</div>
@endsection
