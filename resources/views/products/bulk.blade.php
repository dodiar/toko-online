@extends('layouts.app')
@section('content')
<h1 class="mb-4">Impor produk</h1><p>Unggah XLSX dengan baris pertama berisi <code>name</code>, <code>description</code>, <code>price</code>, <code>weight</code>. Harga dalam rupiah dan berat dalam gram. Maksimal 5 MB.</p>
<form action="{{ route('product.saveBulk') }}" method="post" enctype="multipart/form-data" class="summary mb-4">@csrf
<label for="category_id" class="form-label">Kategori</label><select id="category_id" class="form-select mb-3" name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select>
<label for="file" class="form-label">File XLSX</label><input id="file" class="form-control mb-3" type="file" name="file" accept=".xlsx" required><button class="btn btn-dark">Jadwalkan impor</button></form>
<details class="summary"><summary>Impor dari API marketplace</summary><p class="mt-3">Atur endpoint dan token layanan pada environment sebelum menggunakan integrasi ini.</p>
<form action="{{ route('product.marketplace') }}" method="post">@csrf
<label for="market_category" class="form-label">Kategori</label><select id="market_category" class="form-select mb-3" name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select>
<label for="username" class="form-label">Username toko</label><input id="username" class="form-control mb-3" name="username" required><button class="btn btn-dark">Jadwalkan sinkronisasi</button></form></details>
@endsection
