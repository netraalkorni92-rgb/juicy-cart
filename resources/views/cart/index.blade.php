@extends('layouts.app')

@section('title', 'Keranjang — Juicy Cart')

@section('content')
<div class="wrap">
    <h1 class="page-title">Keranjang</h1>

    @if (session('status'))
        <p class="alert" role="status" style="margin:0 0 16px">{{ session('status') }}</p>
    @endif

    @if (empty($lines))
        <div class="cart-box cart-empty">
            <strong>Keranjangmu masih kosong.</strong>
            <p class="muted" style="margin:0 0 8px">Pilih buah dulu di katalog, lalu kembali ke sini.</p>
            <a class="btn-main" href="{{ route('catalog') }}">Lihat katalog</a>
        </div>
    @else
    <div class="cart">

        {{-- ===== Daftar barang ===== --}}
        <section class="cart-box" aria-label="Isi keranjang">
            <div class="cart-head" aria-hidden="true">
                <span>Produk</span><span>Jumlah</span><span>Total</span><span></span>
            </div>

            <ul class="cl">
                @foreach ($lines as $l)
                <li class="cl-row">
                    <div class="cl-prod">
                        <div class="cl-thumb"><img src="{{ asset($l['image']) }}" alt="" width="72" height="72"></div>
                        <div>
                            <h2 class="cl-name">{{ $l['name'] }}</h2>
                            <p class="cl-meta">
                                {{ $l['unit_label'] }} ·
                                {{ $l['unit_price'] === null ? '[HARGA]' : 'Rp' . number_format(round($l['unit_price']), 0, ',', '.') }}
                            </p>
                            @if ($l['over'])
                                <p class="cl-warn">
                                    {{ $l['max'] < 1 ? 'Stok satuan ini habis. Hapus barang ini.' : 'Stok hanya cukup untuk ' . $l['max'] . '. Kurangi jumlahnya.' }}
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- Jumlah: tombol - dan + langsung memperbarui --}}
                    <form class="cl-qty" method="POST" action="{{ route('keranjang.update', $l['key']) }}">
                        @csrf
                        @method('PATCH')
                        <div class="step">
                            <button type="submit" name="qty" value="{{ $l['qty'] - 1 }}" aria-label="Kurangi {{ $l['name'] }}" @disabled($l['qty'] <= 1)>−</button>
                            <output aria-live="polite">{{ $l['qty'] }}</output>
                            <button type="submit" name="qty" value="{{ $l['qty'] + 1 }}" aria-label="Tambah {{ $l['name'] }}" @disabled($l['qty'] >= $l['max'])>+</button>
                        </div>
                    </form>

                    <div class="cl-tot">{{ $l['total'] === null ? '[TOTAL]' : 'Rp' . number_format($l['total'], 0, ',', '.') }}</div>

                    <form class="cl-del" method="POST" action="{{ route('keranjang.destroy', $l['key']) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="del-btn" aria-label="Hapus {{ $l['name'] }}">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3"/></svg>
                        </button>
                    </form>
                </li>
                @endforeach
            </ul>
        </section>

        {{-- ===== Ringkasan pesanan ===== --}}
        <aside class="cart-sum" aria-labelledby="sum-title">
            <h2 id="sum-title">Ringkasan pesanan</h2>

            <div class="sum-row">
                <span>Subtotal</span>
                <strong>{{ $known ? 'Rp' . number_format($subtotal, 0, ',', '.') : '[SUBTOTAL]' }}</strong>
            </div>
            <div class="sum-row">
                <span>Ongkir</span>
                <span class="muted">Dihitung setelah pilih alamat</span>
            </div>
            <div class="sum-row sum-total">
                <span>Total sementara</span>
                <strong>{{ $known ? 'Rp' . number_format($subtotal, 0, ',', '.') : '[TOTAL]' }}</strong>
            </div>

            <p class="muted" style="margin:0">
                Minimal belanja mengikuti jarak antar: sampai 10 km tanpa minimal, 10–25 km minimal Rp100.000 atau 1 peti,
                25–50 km minimal 3 peti. Dicek saat checkout.
            </p>

            {{-- Tujuan tombol diganti ke halaman checkout di langkah berikutnya --}}
            <a class="btn-main" href="#" @if ($blocked) aria-disabled="true" @endif>Lanjut ke checkout</a>
            <a class="btn-line" href="{{ route('catalog') }}">Tambah belanjaan</a>
        </aside>

    </div>
    @endif
</div>
@endsection