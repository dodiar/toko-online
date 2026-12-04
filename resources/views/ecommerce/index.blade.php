@extends('layouts.app')
@section('content')
<div class="shop-intro mb-5">
    <p class="text-uppercase small text-secondary mb-2">Koleksi pilihan</p>
    <h1>{{ $category?->name ?? 'Kebutuhan sehari-hari,
tersedia di sini.' }}</h1>
    <p class="text-secondary mt-3">Pilih produk, tambahkan ke keranjang, dan pesan dengan mudah.</p>
</div>
<div class="row g-4">
    <aside class="col-lg-3">
        <form action="{{ route('front.product') }}" method="get" class="mb-4">
            <label for="search" class="form-label">Cari produk</label>
            <div class="input-group"><input id="search" class="form-control" name="q" value="{{ request('q') }}"><button class="btn btn-dark">Cari</button></div>
        </form>
        <h2 class="h6">Kategori</h2>
        <a class="d-block py-2" href="{{ route('front.product') }}">Semua produk</a>
        @foreach($navigationCategories as $item)<a class="d-block py-2" href="{{ route('front.category', $item->slug) }}">{{ $item->name }}</a>@endforeach
    </aside>
    <section class="col-lg-9" aria-label="Daftar produk">
        <div class="row g-4">
        @forelse($products as $product)
            <article class="col-sm-6 col-xl-4">
                <a class="product-link" href="{{ route('front.show_product', $product->slug) }}">
                    @if($product->image)<img class="product-image" src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                    @else<div class="product-placeholder" aria-label="Foto belum tersedia">{{ $product->category->name }}</div>@endif
                    <p class="small text-secondary mt-3 mb-1">{{ $product->category->name }}</p>
                    <h2 class="h5">{{ $product->name }}</h2>
                    <p class="fw-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </a>
            </article>
        @empty<p>Belum ada produk yang sesuai pencarian.</p>@endforelse
        </div>
        {{ $products->links() }}
    </section>
</div>
@endsection
