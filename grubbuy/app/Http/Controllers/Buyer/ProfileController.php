<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Modul Orang 1 (F11): Profil pembeli, kata sandi, dan alamat pengiriman utama.
 */
class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('buyer.profile', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'current_password' => ['nullable', 'required_with:new_password', 'string'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Alamat email tersebut sudah digunakan akun lain.',
            'phone.required' => 'Nomor kontak wajib diisi.',
            'address.required' => 'Alamat utama wajib diisi.',
            'current_password.required_with' => 'Masukkan kata sandi lama untuk mengganti kata sandi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! empty($validated['new_password'])) {
            if (! Hash::check((string) $validated['current_password'], $user->password)) {
                return back()
                    ->withInput($request->except(['current_password', 'new_password', 'new_password_confirmation']))
                    ->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.']);
            }
            $user->password = $validated['new_password'];
        }

        // Perubahan alamat profil tidak mengubah shipping_address pada pesanan lama
        $user->name = trim($validated['name']);
        $user->email = Str::lower(trim($validated['email']));
        $user->phone = trim($validated['phone']);
        $user->address = trim($validated['address']);
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui. Alamat pada pesanan lama tetap terjaga sesuai data saat memesan.');
    }
}
