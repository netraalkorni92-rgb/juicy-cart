@extends('layouts.app')

@section('title', 'Lacak Pesanan — Juicy Cart')

@section('content')
@php $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp

<div class="wrap trk">

    <header class="trk-intro">
        <h1 class="page-title">Lacak pesanan</h1>
        <p class="muted">Masukkan nomor pesanan atau kode barcode dari invoice untuk melihat status dan posisi pesananmu.</p>
    </header>

    {{-- ===== Pencarian ===== --}}
    <form class="trk-form" method="GET" action="{{ route('lacak') }}" role="search">
        <div class="field">
            <label for="kode">Nomor pesanan atau kode barcode</label>
            <div class="field-row">
                <input id="kode" name="kode" type="search" value="{{ $kode }}" placeholder="contoh: JC-0001"
                       maxlength="40" autocomplete="off"
                       @if ($notFound) aria-invalid="true" aria-describedby="kode-err" @endif>
                <button class="btn-main" type="submit">Lacak</button>
            </div>
            @if ($notFound)
                <p id="kode-err" class="field-err" role="alert">Pesanan dengan kode {{ $kode }} tidak ditemukan. Cek lagi kodenya di invoice.</p>
            @endif
            <p class="muted">
                Untuk mencoba:
                <a href="{{ route('lacak', ['kode' => 'JC-0001']) }}">JC-0001</a> (dalam perjalanan) atau
                <a href="{{ route('lacak', ['kode' => 'JC-0002']) }}">JC-0002</a> (selesai).
            </p>
        </div>
    </form>

    @if ($order)

    {{-- ===== Detail pesanan ===== --}}
    <section class="trk-sec" aria-labelledby="det-title">
        <div class="trk-bar">
            <h2 id="det-title">Detail pesanan</h2>
            {{-- Aktif setelah invoice dibuat di langkah berikutnya --}}
            <a class="btn-main" href="#" aria-disabled="true">Unduh invoice</a>
        </div>
        <dl class="trk-meta">
            <div><dt>Nomor pesanan</dt><dd>{{ $order['number'] }}</dd></div>
            <div><dt>Waktu pesan</dt><dd>{{ $order['placed_at'] ?? '[WAKTU]' }}</dd></div>
            <div><dt>Waktu tiba</dt><dd>{{ $order['arrived_at'] ?? 'Belum tiba' }}</dd></div>
            <div><dt>Jumlah barang</dt><dd>{{ count($order['lines']) }} jenis</dd></div>
            <div><dt>Status</dt><dd><span class="badge {{ $order['finished'] ? '' : 'is-warn' }}">{{ $order['status_label'] }}</span></dd></div>
        </dl>
    </section>

    {{-- ===== Jalur status ===== --}}
    <section class="trk-sec" aria-labelledby="step-title">
        <div class="trk-bar">
            <h2 id="step-title">Perjalanan pesanan</h2>
            <p class="trk-code">Kode barcode: <strong>{{ $order['barcode'] }}</strong></p>
        </div>

        <ol class="trk-steps">
            @foreach ($order['steps'] as $s)
                <li class="trk-step is-{{ $s['state'] }}" @if ($s['state'] === 'current') aria-current="step" @endif>
                    <span class="trk-dot" aria-hidden="true">{{ $s['n'] }}</span>
                    <span class="trk-txt">
                        <strong>{{ $s['label'] }}</strong>
                        <span class="sr">{{ ['done' => ', selesai', 'current' => ', sedang berlangsung', 'todo' => ', belum'][$s['state']] }}</span>
                        <small>{{ $s['at'] ?? ($s['state'] === 'todo' ? 'Menunggu' : '[WAKTU]') }}</small>
                    </span>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- ===== Posisi kurir (hanya saat dalam perjalanan) ===== --}}
    @if ($order['in_transit'])
    <section class="trk-sec" aria-labelledby="map-title">
        <h2 id="map-title">Posisi kurir</h2>
        <div class="trk-map">
            <span>[PETA GOOGLE MAPS]</span>
            <small>Posisi kurir langsung dari GPS dipasang di sini.</small>
        </div>
        <p class="muted">Kurir: {{ $order['courier'] ?? '[NAMA KURIR]' }}</p>
    </section>
    @endif

    {{-- ===== Barang ===== --}}
    <section class="trk-sec" aria-labelledby="item-title">
        <h2 id="item-title">Barang dalam pesanan</h2>

        <div class="ti-head" aria-hidden="true">
            <span>Produk</span><span>Satuan</span><span>Jumlah</span><span>Total</span>
        </div>
        <ul class="ti">
            @foreach ($order['lines'] as $l)
                <li class="ti-row">
                    <div class="ti-prod">
                        <div class="ti-thumb">
                            @if ($l['image'])<img src="{{ asset($l['image']) }}" alt="" width="56" height="56">@endif
                        </div>
                        <div>
                            <strong class="ti-name">{{ $l['name'] }}</strong>
                            <span class="ti-sub">{{ $l['price'] === null ? '[HARGA]' : $rp($l['price']) }} per satuan</span>
                        </div>
                    </div>
                    <span class="ti-unit">{{ $l['unit'] }}</span>
                    <span class="ti-qty">× {{ $l['qty'] }}</span>
                    <span class="ti-tot">{{ $l['total'] === null ? '[TOTAL]' : $rp($l['total']) }}</span>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- ===== Ringkasan ===== --}}
    <div class="trk-cards">
        <section class="trk-card" aria-labelledby="ship-title">
            <h2 id="ship-title">Pengiriman</h2>
            <dl class="kv">
                <div><dt>Layanan</dt><dd>{{ $order['service'] }}</dd></div>
                <div><dt>Jarak rute</dt><dd>{{ $order['distance_km'] }} km</dd></div>
                <div><dt>Alamat tujuan</dt><dd>{{ $order['address'] }}</dd></div>
                <div><dt>Pembayaran</dt><dd>{{ $order['payment'] }}</dd></div>
            </dl>
        </section>

        <section class="trk-card" aria-labelledby="cost-title">
            <h2 id="cost-title">Ringkasan biaya</h2>
            <dl class="kv">
                <div><dt>Subtotal</dt><dd>{{ $order['known'] ? $rp($order['subtotal']) : '[SUBTOTAL]' }}</dd></div>
                <div><dt>Ongkir</dt><dd>{{ ($order['ongkir'] ?? null) === null ? '[ONGKIR]' : $rp($order['ongkir']) }}</dd></div>
                <div class="kv-total"><dt>Total</dt><dd>{{ $order['total'] === null ? '[TOTAL]' : $rp($order['total']) }}</dd></div>
            </dl>
        </section>
    </div>

    @endif
</div>
@endsection