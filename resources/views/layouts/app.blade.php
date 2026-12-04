<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toko Online')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
<header class="border-bottom bg-white">
    <nav class="container py-3 d-flex flex-wrap align-items-center gap-3" aria-label="Navigasi utama">
        <a class="brand me-auto" href="{{ route('front.index') }}">Toko Online<span class="brand-dot">.</span></a>
        <a href="{{ route('front.product') }}">Katalog</a>
        <a href="{{ route('front.list_cart') }}">Keranjang ({{ array_sum(session('cart', [])) }})</a>
        @auth('customer')
            <a href="{{ route('customer.dashboard') }}">Pesanan saya</a>
            <a href="{{ route('customer.settingForm') }}">Profil</a>
            <a href="{{ route('customer.affiliate') }}">Afiliasi</a>
            <form action="{{ route('customer.logout') }}" method="post">@csrf<button class="btn btn-sm btn-outline-dark">Keluar pelanggan</button></form>
        @else
            <a href="{{ route('customer.login') }}">Masuk pelanggan</a>
        @endauth
        @auth('web')
            <a href="{{ route('home') }}">Admin</a>
            <form action="{{ route('logout') }}" method="post">@csrf<button class="btn btn-sm btn-outline-dark">Keluar admin</button></form>
        @endauth
    </nav>
</header>
<main class="container py-4 py-md-5">
    @if(request()->is('administrator/*'))
        <nav class="admin-nav mb-4 d-flex flex-wrap gap-3" aria-label="Administrasi">
            <a href="{{ route('home') }}">Dashboard</a>
            <a href="{{ route('category.index') }}">Kategori</a>
            <a href="{{ route('product.index') }}">Produk</a>
            <a href="{{ route('product.bulk') }}">Impor produk</a>
            <a href="{{ route('orders.index') }}">Pesanan</a>
            <a href="{{ route('report.index', 'order') }}">Laporan pesanan</a>
            <a href="{{ route('report.index', 'return') }}">Laporan retur</a>
        </nav>
    @endif
    @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>
<footer class="container border-top py-4 d-flex justify-content-between gap-3 flex-wrap text-secondary">
    <span>&copy; {{ date('Y') }} Toko Online</span><a href="{{ route('login') }}">Masuk administrator</a>
</footer>
</body>
</html>
