@extends('layouts.app')

@section('title', 'Riwayat Pesanan — Juicy Cart')

@section('content')
@php $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp

<div class="wrap hist">

    <header class="hist-head">
        <div>
            <h1 class="page-title hist-title">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg>
                Riwayat pesanan
            </h1>
            <p class="muted">Semua pesananmu di Juicy Cart, dari yang terbaru.</p>
        </div>
        <a class="btn-main" href="{{ route('catalog') }}">Belanja lagi</a>
    </header>

    {{-- ===== Filter ===== --}}
    <form class="hist-filter" method="GET" action="{{ route('riwayat') }}" role="search">
        <div class="field">
            <label for="q">Cari pesanan</label>
            <input id="q" name="q" type="search" value="{{ $q }}" placeholder="Nomor pesanan atau nama buah" maxlength="60" autocomplete="off">
        </div>

        <div class="field">
            <label for="status">Status</label>
            <select id="status" name="status" onchange="this.form.submit()">
                <option value="0">Semua status</option>
                @foreach ($statuses as $n => $label)
                    <option value="{{ $n }}" @selected($status === $n)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="layanan">Layanan</label>
            <select id="layanan" name="layanan" onchange="this.form.submit()">
                <option value="">Semua layanan</option>
                @foreach ($services as $s)
                    <option value="{{ $s }}" @selected($service === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>

        <a class="btn-line" href="{{ route('riwayat') }}">Reset filter</a>
        <noscript><button class="btn-main" type="submit">Terapkan</button></noscript>
    </form>

    {{-- ===== Tabel ===== --}}
    <div class="hist-card">
        @if ($all->isEmpty())
            <div class="hist-empty">
                <strong>Belum ada pesanan.</strong>
                <p class="muted" style="margin:0 0 8px">Pesanan yang kamu buat akan tercatat di sini.</p>
                <a class="btn-main" href="{{ route('catalog') }}">Lihat katalog</a>
            </div>
        @elseif ($rows->isEmpty())
            <div class="hist-empty">
                <strong>Tidak ada pesanan yang cocok.</strong>
                <p class="muted" style="margin:0 0 8px">Coba kata kunci lain atau hapus filter.</p>
                <a class="btn-line" href="{{ route('riwayat') }}">Reset filter</a>
            </div>
        @else
            <table class="ht">
                <caption class="sr">Daftar pesanan</caption>
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Nomor pesanan</th>
                        <th scope="col">Barang</th>
                        <th scope="col">Layanan</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="num">Total</th>
                        <th scope="col"><span class="sr">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($rows as $i => $o)
                    <tr>
                        <td data-label="No">{{ $i + 1 }}</td>
                        <td data-label="Tanggal">{{ $o['date'] }}</td>
                        <td data-label="Nomor pesanan"><strong>{{ $o['number'] }}</strong></td>
                        <td data-label="Barang">
                            <span>{{ $o['summary'] }}@if ($o['extra'] > 0) <span class="more">+{{ $o['extra'] }} lainnya</span>@endif</span>
                        </td>
                        <td data-label="Layanan">{{ $o['service'] }}</td>
                        <td data-label="Status"><span class="st st-{{ $o['status'] }}">{{ $o['status_label'] }}</span></td>
                        <td data-label="Total" class="num tot">{{ $o['total'] === null ? '[TOTAL]' : $rp($o['total']) }}</td>
                        <td class="act">
                            <a class="btn-line btn-sm" href="{{ route('lacak', ['kode' => $o['number']]) }}" aria-label="Lacak pesanan {{ $o['number'] }}">Lacak</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <p class="hist-foot">Menampilkan {{ $rows->count() }} dari {{ $all->count() }} pesanan</p>
        @endif
    </div>
</div>
@endsection