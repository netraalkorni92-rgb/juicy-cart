@extends('layouts.app')

@section('title', 'Katalog Buah — Juicy Cart')

@section('content')
    <div class="wrap">
        <x-banner-carousel :banners="$banners" :interval="5000" />

        <ul class="strip">
            <li><strong>Diantar sampai rumah</strong><span>Kurir internal Juicy Cart</span></li>
            <li><strong>Bayar aman</strong><span>Lewat Midtrans atau tunai</span></li>
            <li><strong>Lacak langsung</strong><span>Posisi kurir di peta</span></li>
            <li><strong>Eceran atau per peti</strong><span>Mulai 500 g</span></li>
        </ul>

          <h1 class="page-title">Pilih buah, kami antar.</h1>

        <ul class="pg" aria-label="Daftar buah">
            @foreach ($products as $p)
                @php
                    $habis = !is_null($p['stock_g']) && $p['stock_g'] < 500;
                    $harga = $p['price_peti'] ? 'Rp' . number_format($p['price_peti'], 0, ',', '.') : '[HARGA]';
                @endphp
                <li class="pc {{ $habis ? 'is-out' : '' }}">
                    <div class="pc-img">
                        <img src="{{ asset($p['image']) }}" alt="{{ $p['name'] }}" width="300" height="300" loading="lazy">
                    </div>
                    <h2 class="pc-name">{{ $p['name'] }}</h2>
                    <p class="pc-price">{{ $harga }} <span>per peti</span></p>

                    @if ($habis)
                        <p class="pc-note">Sisa kurang dari 500 g, belum bisa dibeli.</p>
                        <button type="button" class="pc-btn" disabled>Tidak tersedia</button>
                    @else
                        <button type="button" class="pc-btn" data-open
                                data-product="{{ json_encode($p + ['image_url' => asset($p['image'])]) }}">
                            Pilih
                        </button>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>

    @include('catalog._product-dialog')

    <div id="toast" class="toast" role="status" aria-live="polite"></div>
@endsection