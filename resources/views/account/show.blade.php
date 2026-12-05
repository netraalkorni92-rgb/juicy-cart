@extends('layouts.app')

@section('title', 'Akun Saya — Juicy Cart')

@section('content')
@php
    $initials = collect(preg_split('/\s+/', trim($user['name'])))
        ->filter()->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
@endphp

<div class="wrap">
<div class="acc">

    {{-- ===== Menu kiri ===== --}}
    <aside class="acc-side">
        <div class="acc-who">
            <span class="avatar avatar-sm {{ $user['avatar'] ? 'has-img' : '' }}" data-avatar>
                <img @if ($user['avatar']) src="{{ asset($user['avatar']) }}" @endif alt="">
                <span class="avatar-ini" aria-hidden="true">{{ $initials }}</span>
            </span>
            <div>
                <strong>{{ $user['name'] }}</strong>
                <span class="sub">{{ $user['email'] }}</span>
            </div>
        </div>

        <nav class="acc-menu" aria-label="Menu akun">
            <h2>Akun saya</h2>
            <a href="#profil" aria-current="page">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></svg>
                Profil
            </a>
            <a href="#keamanan">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/></svg>
                Keamanan
            </a>

            <h2>Pesanan</h2>
            <a href="{{ route('riwayat') }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg>
                Riwayat pesanan
            </a>
            <a href="{{ route('lacak') }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6 7-11a7 7 0 10-14 0c0 5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                Lacak pesanan
            </a>

            {{-- Nanti diganti form POST logout setelah fitur login jadi --}}
            <a href="#" class="acc-out">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/></svg>
                Keluar
            </a>
        </nav>
    </aside>

    {{-- ===== Kartu isi ===== --}}
    <section class="acc-card" aria-labelledby="acc-title">
        <h1 id="acc-title">Akun</h1>

        @if (session('status'))
            <p class="alert" role="status">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('akun.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="remove_avatar" id="remove-avatar" value="0">

            {{-- Foto + data diri --}}
            <div class="acc-sec" id="profil">
                <div class="pf">
                    <span class="avatar {{ $user['avatar'] ? 'has-img' : '' }}" data-avatar>
                        <img @if ($user['avatar']) src="{{ asset($user['avatar']) }}" @endif alt="">
                        <span class="avatar-ini" aria-hidden="true">{{ $initials }}</span>
                    </span>
                    <div>
                        <p class="pf-title">Foto profil</p>
                        <div class="pf-btns">
                            <label class="btn-main" for="avatar-file">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V5M7 9l5-5 5 5M5 20h14"/></svg>
                                Unggah foto
                            </label>
                            <input type="file" id="avatar-file" name="avatar" accept="image/jpeg,image/png,image/webp" hidden>
                            <button type="button" id="avatar-remove" class="btn-line">Hapus</button>
                        </div>
                        <p class="muted" id="avatar-msg" aria-live="polite" style="margin-top:8px">JPG, PNG, atau WebP, maksimal 2 MB.</p>
                        @error('avatar') <p class="field-err">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="field">
                    <label for="name">Nama lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user['name']) }}" autocomplete="name" required @error('name') aria-invalid="true" @enderror>
                    @error('name') <p class="field-err">{{ $message }}</p> @enderror
                </div>

                <div class="grid2">
                    <div class="field">
                        <label for="email">Email</label>
                        <div class="field-row">
                            <input id="email" name="email" type="email" value="{{ old('email', $user['email']) }}" autocomplete="email" required
                                   @unless ($errors->has('email')) readonly @endunless @error('email') aria-invalid="true" @enderror>
                            <button type="button" class="btn-line" data-edit="email" data-label="Ubah email">Ubah email</button>
                        </div>
                        @error('email') <p class="field-err">{{ $message }}</p> @enderror
                        <p class="muted">Dipakai untuk masuk ke akunmu.</p>
                    </div>

                    <div class="field">
                        <div class="label-row">
                            <label for="phone">Nomor WhatsApp</label>
                            @if ($user['phone_verified'])
                                <span class="badge">Terverifikasi</span>
                            @else
                                <span class="badge is-warn">Belum terverifikasi</span>
                            @endif
                        </div>
                        <div class="field-row">
                            <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone', $user['phone']) }}" autocomplete="tel" required
                                   @unless ($errors->has('phone')) readonly @endunless @error('phone') aria-invalid="true" @enderror>
                            <button type="button" class="btn-line" data-edit="phone" data-label="Ubah nomor">Ubah nomor</button>
                        </div>
                        @error('phone') <p class="field-err">{{ $message }}</p> @enderror
                        <p class="muted">Kode OTP dikirim lewat WhatsApp.</p>
                    </div>
                </div>

                <div class="field">
                    <label for="address">Alamat rumah</label>
                    <textarea id="address" name="address" rows="3" autocomplete="street-address" required @error('address') aria-invalid="true" @enderror>{{ old('address', $user['address']) }}</textarea>
                    @error('address') <p class="field-err">{{ $message }}</p> @enderror
                    <p class="muted">Titik antar pesanan dipilih di peta saat checkout.</p>
                </div>
            </div>

            {{-- Keamanan --}}
            <div class="acc-sec" id="keamanan">
                <div class="label-row">
                    <div>
                        <h2 style="margin:0;font-family:var(--font-head);font-weight:800;font-size:18px">Kata sandi</h2>
                        <p class="muted" style="margin:4px 0 0">Dipakai bersama email untuk masuk.</p>
                    </div>
                    <button type="button" class="btn-line" id="pw-open">Ubah kata sandi</button>
                </div>
            </div>

            <div class="acc-foot">
                <a class="btn-line" href="{{ route('akun') }}">Batal</a>
                <button type="submit" class="btn-main">Simpan perubahan</button>
            </div>
        </form>
    </section>
</div>
</div>

{{-- ===== Pop up ubah kata sandi ===== --}}
<dialog id="pw-dialog" class="pd pd-sm" aria-labelledby="pw-title" data-open="{{ $errors->password->any() ? '1' : '0' }}">
    <form method="dialog">
        <button class="pd-close" aria-label="Tutup">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </form>

    <form method="POST" action="{{ route('akun.password') }}" class="pd-info">
        @csrf
        @method('PUT')
        <h2 id="pw-title" class="pd-name">Ubah kata sandi</h2>

        <div class="field">
            <label for="current_password">Kata sandi lama</label>
            <input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
            @if ($errors->password->first('current_password')) <p class="field-err">{{ $errors->password->first('current_password') }}</p> @endif
        </div>
        <div class="field">
            <label for="password">Kata sandi baru</label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required>
            @if ($errors->password->first('password')) <p class="field-err">{{ $errors->password->first('password') }}</p> @endif
        </div>
        <div class="field">
            <label for="password_confirmation">Ulangi kata sandi baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>

        <div class="pd-foot">
            <button type="button" class="btn-line" data-close>Batal</button>
            <button type="submit" class="btn-main">Simpan kata sandi</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
    <script src="{{ asset('js/account.js') }}" defer></script>
@endpush