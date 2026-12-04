@extends('layouts.app')
@section('content')
<h1>Edit kategori</h1><form action="{{ route('category.update', $category) }}" method="post" class="auth-panel">@csrf @method('put')
<label for="name" class="form-label">Nama</label><input id="name" class="form-control mb-3" name="name" value="{{ old('name', $category->name) }}" required maxlength="100"><button class="btn btn-dark">Simpan</button></form>
@endsection
