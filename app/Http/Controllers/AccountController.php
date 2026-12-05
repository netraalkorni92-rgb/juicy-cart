<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller
{
     // CONTOH data pelanggan. Nanti ganti dengan auth()->user().
    private function user(): array
    {
        return session('akun_contoh', [
            'name'           => 'Budi Santoso',
            'email'          => 'budi@contoh.com',
            'phone'          => '081200000000',
            'phone_verified' => true,
            'address'        => 'Jl. Raya Banjaran No. 1 (contoh)',
            'avatar'         => 'images/avatar-contoh.jpg',
        ]);
    }

    public function show()
    {
        return view('account.show', ['user' => $this->user()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'email', 'max:255'],
            'phone'   => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'address' => ['required', 'string', 'max:500'],
            'avatar'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required'    => 'Nama wajib diisi.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email belum benar.',
            'phone.required'   => 'Nomor WhatsApp wajib diisi.',
            'phone.regex'      => 'Gunakan nomor Indonesia, contoh 081234567890.',
            'address.required' => 'Alamat wajib diisi.',
            'avatar.image'     => 'File harus berupa gambar.',
            'avatar.mimes'     => 'Format foto harus JPG, PNG, atau WebP.',
            'avatar.max'       => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $this->user();

        // Nomor WhatsApp berubah: harus diverifikasi ulang lewat OTP
        $phoneChanged = $data['phone'] !== $user['phone'];

        $user = array_merge($user, [
            'name'           => $data['name'],
            'email'          => $data['email'],
            'phone'          => $data['phone'],
            'address'        => $data['address'],
            'phone_verified' => $phoneChanged ? false : $user['phone_verified'],
        ]);

        if ($request->input('remove_avatar') === '1') {
            $user['avatar'] = null;
        }
        // TODO: simpan file foto ($request->file('avatar')) setelah database dan login siap.

        session(['akun_contoh' => $user]);

        return redirect()->route('akun')->with('status', 'Perubahan tersimpan.');
    }

    public function password(Request $request)
    {
        $request->validateWithBag('password', [
            'current_password' => ['required'],
            'password'         => ['required', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi lama wajib diisi.',
            'password.required'         => 'Kata sandi baru wajib diisi.',
            'password.min'              => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed'        => 'Konfirmasi kata sandi tidak sama.',
        ]);

        // TODO setelah login jadi: tambahkan aturan 'current_password' pada validasi di atas,
        // lalu simpan: $request->user()->update(['password' => Hash::make($request->password)]);

        return redirect()->route('akun')
            ->with('status', 'Contoh tampilan: kata sandi baru belum benar-benar tersimpan sampai fitur login selesai.');
    }
}
