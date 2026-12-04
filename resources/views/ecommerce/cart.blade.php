@extends('layouts.app')
@section('content')
<h1 class="mb-4">Keranjang</h1>
@if($items->isEmpty())<p>Keranjang masih kosong.</p><a class="btn btn-dark" href="{{ route('front.product') }}">Lihat katalog</a>
@else
<form action="{{ route('front.update_cart') }}" method="post">@csrf
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr></thead><tbody>
    @foreach($items as $item)<tr><td>{{ $item['product']->name }}</td><td>Rp {{ number_format($item['product']->price, 0, ',', '.') }}</td><td><input aria-label="Jumlah {{ $item['product']->name }}" class="form-control quantity" type="number" name="quantities[{{ $item['product']->id }}]" value="{{ $item['qty'] }}" min="0" max="100" required></td><td>Rp {{ number_format($item['product']->price * $item['qty'], 0, ',', '.') }}</td></tr>@endforeach
    </tbody></table></div>
    <p class="small text-secondary">Isi jumlah 0 untuk menghapus produk.</p><button class="btn btn-outline-dark">Perbarui keranjang</button>
</form>
<div class="text-end mt-4"><p class="fs-4">Subtotal Rp {{ number_format($subtotal, 0, ',', '.') }}</p><a class="btn btn-dark" href="{{ route('front.checkout') }}">Lanjut checkout</a></div>
@endif
@endsection
