@extends('layouts.app')
@section('content')
<h1 class="mb-4">Kategori</h1><form action="{{ route('category.store') }}" method="post" class="d-flex flex-wrap gap-2 mb-4">@csrf
<label for="name" class="visually-hidden">Nama kategori baru</label><input id="name" class="form-control w-auto" name="name" placeholder="Nama kategori baru" required maxlength="100">
<label for="parent_id" class="visually-hidden">Kategori induk</label><select id="parent_id" class="form-select w-auto" name="parent_id"><option value="">Tanpa induk</option>@foreach($navigationCategories as $item)<option value="{{ $item->id }}">{{ $item->name }}</option>@endforeach</select><button class="btn btn-dark">Tambah</button></form>
<div class="table-responsive"><table class="table"><thead><tr><th>Nama</th><th>Induk</th><th>Aksi</th></tr></thead><tbody>
@foreach($categories as $category)<tr><td>{{ $category->name }}</td><td>{{ $category->parent?->name ?? '—' }}</td><td><div class="d-flex gap-3"><a href="{{ route('category.edit', $category) }}">Edit</a><form action="{{ route('category.destroy', $category) }}" method="post">@csrf @method('delete')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></div></td></tr>@endforeach
</tbody></table></div>{{ $categories->links() }}
@endsection
