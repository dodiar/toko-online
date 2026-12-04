@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-4"><h1>Produk</h1><a class="btn btn-dark align-self-center" href="{{ route('product.create') }}">Tambah produk</a></div>
<form method="get" class="d-flex gap-2 mb-4"><label for="q" class="visually-hidden">Cari produk</label><input id="q" class="form-control" name="q" value="{{ request('q') }}" placeholder="Cari nama produk"><button class="btn btn-outline-dark">Cari</button></form>
<div class="table-responsive"><table class="table"><thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@foreach($products as $product)<tr><td>{{ $product->name }}</td><td>{{ $product->category->name }}</td><td>Rp {{ number_format($product->price, 0, ',', '.') }}</td><td>{{ $product->status ? 'Aktif' : 'Draft' }}</td><td><div class="d-flex gap-3"><a href="{{ route('product.edit', $product) }}">Edit</a><form action="{{ route('product.destroy', $product) }}" method="post">@csrf @method('delete')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></div></td></tr>@endforeach
</tbody></table></div>{{ $products->links() }}
@endsection
