@extends('layouts.app')
@section('content')
<div class="auth-panel mx-auto"><h1 class="h2 mb-4">Daftar pelanggan</h1>
<form method="post" action="{{ route('customer.register') }}">@csrf
    <label for="name" class="form-label">Nama</label><input id="name" class="form-control mb-3" name="name" value="{{ old('name') }}" required maxlength="100">
    <label for="email" class="form-label">Email</label><input id="email" class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
    <label for="password" class="form-label">Password minimal 12 karakter</label><input id="password" class="form-control mb-3" type="password" name="password" minlength="12" required autocomplete="new-password">
    <label for="password_confirmation" class="form-label">Ulangi password</label><input id="password_confirmation" class="form-control mb-4" type="password" name="password_confirmation" required autocomplete="new-password">
    <button class="btn btn-dark">Daftar</button>
</form></div>
@endsection
