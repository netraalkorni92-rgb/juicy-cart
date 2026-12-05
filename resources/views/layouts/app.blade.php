<!doctype html>
<html lang="id">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="cart-url" content="{{ route('keranjang.store') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Juicy Cart')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=Figtree:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/juicycart.css') }}">
</head>
<body>
    <div class="topbar">
        <div class="wrap topbar-in">
            <span>Diantar kurir Juicy Cart</span>
            <span>Sampai 10 km: tanpa minimal belanja</span>
            <span>Jl. Raya Banjaran</span> {{-- ganti sesuai cabang --}}
        </div>
    </div>

    <header class="site-header">
        <div class="wrap header-in">
            <a class="brand" href="{{ url('/') }}" aria-label="Juicy Cart, ke beranda">
                <img src="{{ asset('images/logo.png') }}" alt="Juicy Cart" width="78" height="52">
            </a>

            <nav class="nav" aria-label="Menu utama">
                <a href="{{ url('/katalog') }}" class="{{ request()->is('katalog') ? 'is-active' : '' }}">Katalog</a>
                <a href="{{ route('lacak') }}" class="{{ request()->routeIs('lacak') ? 'is-active' : '' }}">Lacak pesanan</a>
                <a href="{{ route('riwayat') }}" class="{{ request()->routeIs('riwayat') ? 'is-active' : '' }}">Riwayat</a>
            </nav>

            <div class="header-actions">
               <a class="icon-btn {{ request()->routeIs('akun*') ? 'is-active' : '' }}" href="{{ route('akun') }}" aria-label="Akun">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></svg>
                </a>

                     @php $cartCount = collect(session('cart', []))->sum('qty'); @endphp
                <a class="icon-btn {{ request()->routeIs('keranjang') ? 'is-active' : '' }}" href="{{ route('keranjang') }}" aria-label="Keranjang, {{ $cartCount }} barang">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h2l2.4 11h10.2L20 7H6.2"/><circle cx="9" cy="19.5" r="1.5"/><circle cx="17" cy="19.5" r="1.5"/></svg>
                    <span class="cart-badge" data-cart-count @if (!$cartCount) hidden @endif>{{ $cartCount }}</span>
                </a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    @stack('scripts')
    <script src="{{ asset('js/cart.js') }}" defer></script>
    <script src="{{ asset('js/banner-carousel.js') }}" defer></script>
    <script src="{{ asset('js/banner-carousel.js') }}" defer></script>
    <script src="{{ asset('js/product-dialog.js') }}" defer></script>
</body>
</html>