@extends('layouts.app')
@section('content')
<div class="auth-panel mx-auto">
<h1 class="h2 mb-4">Masuk {{ $customer ? 'pelanggan' : 'administrator' }}</h1>
<form method="post" action="{{ $customer ? route('customer.post_login') : route('login') }}">@csrf
    <label for="email" class="form-label">Email</label><input id="email" class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
    <label for="password" class="form-label">Password</label><input id="password" class="form-control mb-3" type="password" name="password" required autocomplete="current-password">
    <label class="d-block mb-3"><input type="checkbox" name="remember" value="1"> Ingat saya</label><button class="btn btn-dark w-100">Masuk</button>
</form>
<a class="d-block mt-3" href="{{ route($customer ? 'customer.password.request' : 'password.request') }}">Lupa password?</a>
@if($customer)<a class="d-block mt-3" href="{{ route('customer.register') }}">Buat akun pelanggan</a>@endif
</div>
@endsection
