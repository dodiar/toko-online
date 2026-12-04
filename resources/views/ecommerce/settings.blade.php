@extends('layouts.app')
@section('content')
<div class="auth-panel"><h1 class="mb-4">Profil pelanggan</h1><form action="{{ route('customer.setting') }}" method="post">@csrf
@foreach(['name' => 'Nama', 'phone_number' => 'Telepon', 'address' => 'Alamat'] as $field => $label)
<label for="{{ $field }}" class="form-label">{{ $label }}</label><input id="{{ $field }}" class="form-control mb-3" name="{{ $field }}" value="{{ old($field, $customer->$field) }}" {{ $field === 'name' ? 'required' : '' }}>
@endforeach
<label for="password" class="form-label">Password baru, isi jika ingin mengganti</label><input id="password" class="form-control mb-3" name="password" type="password" minlength="12" autocomplete="new-password">
<label for="password_confirmation" class="form-label">Ulangi password baru</label><input id="password_confirmation" class="form-control mb-3" name="password_confirmation" type="password" autocomplete="new-password"><button class="btn btn-dark">Simpan profil</button>
</form></div>
@endsection
