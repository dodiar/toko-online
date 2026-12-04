@extends('layouts.app')
@section('content')
<div class="auth-panel mx-auto"><h1 class="h2 mb-4">{{ $token ? 'Atur password baru' : 'Lupa password' }}</h1>
<form method="post" action="{{ route(($customer ? 'customer.' : '').'password.'.($token ? 'update' : 'email')) }}">@csrf
    <label for="email" class="form-label">Email</label><input id="email" class="form-control mb-3" type="email" name="email" value="{{ old('email', request('email')) }}" required>
    @if($token)
    <input type="hidden" name="token" value="{{ $token }}">
    <label for="password" class="form-label">Password minimal 12 karakter</label><input id="password" class="form-control mb-3" type="password" name="password" minlength="12" required autocomplete="new-password">
    <label for="password_confirmation" class="form-label">Ulangi password</label><input id="password_confirmation" class="form-control mb-3" type="password" name="password_confirmation" required autocomplete="new-password">
    @endif
    <button class="btn btn-dark">{{ $token ? 'Simpan password' : 'Kirim tautan reset' }}</button>
</form></div>
@endsection
