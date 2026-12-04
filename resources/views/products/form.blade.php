@extends('layouts.app')
@section('content')
<h1 class="mb-4">{{ $product->exists ? 'Edit produk' : 'Tambah produk' }}</h1>
<form action="{{ $product->exists ? route('product.update', $product) : route('product.store') }}" method="post" enctype="multipart/form-data" class="auth-panel">@csrf @if($product->exists) @method('put') @endif
@foreach(['name' => 'Nama', 'description' => 'Deskripsi', 'price' => 'Harga dalam rupiah', 'weight' => 'Berat dalam gram'] as $field => $label)
<label for="{{ $field }}" class="form-label">{{ $label }}</label>
@if($field === 'description')<textarea id="{{ $field }}" class="form-control mb-3" name="{{ $field }}" required>{{ old($field, $product->$field) }}</textarea>
@else<input id="{{ $field }}" class="form-control mb-3" name="{{ $field }}" type="{{ in_array($field, ['price', 'weight']) ? 'number' : 'text' }}" value="{{ old($field, $product->$field) }}" required>@endif
@endforeach
<label for="category_id" class="form-label">Kategori</label><select id="category_id" class="form-select mb-3" name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select>
<label for="status" class="form-label">Status</label><select id="status" class="form-select mb-3" name="status"><option value="1" @selected(old('status', $product->status ?? 1) == 1)>Aktif</option><option value="0" @selected(old('status', $product->status ?? 1) == 0)>Draft</option></select>
<label for="image" class="form-label">Foto JPG, PNG, atau WebP, maksimal 2 MB</label><input id="image" class="form-control mb-4" type="file" name="image" accept="image/jpeg,image/png,image/webp"><button class="btn btn-dark">Simpan produk</button>
</form>
@endsection
