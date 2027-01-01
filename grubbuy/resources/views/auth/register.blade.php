@extends('layouts.buyer')
@section('title', 'Daftar Pembeli — GroupBuy')

@section('content')
<div class="gb-container" style="padding: 24px 24px 48px; max-width: 640px;">
    <div class="gb-card gb-card-pad">
        <div style="margin-bottom: 18px;">
            <img src="{{ asset('images/brand/groupbuy-logo.png') }}" alt="Logo GroupBuy" class="gb-brand-logo-img" style="margin-bottom: 10px;">
            <h1 class="gb-page-title" style="font-size: 1.5rem;">Daftar Akun Baru</h1>
            <p class="gb-label-sm" style="margin: 4px 0 0;">Buat akun untuk belanja dengan harga grosir bertingkat, memantau status pengiriman, dan menyimpan alamat utama.</p>
        </div>

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            <div class="gb-form-grid">
                <div class="gb-field">
                    <label for="regName" class="gb-label">Nama Lengkap</label>
                    <input id="regName" type="text" name="name" value="{{ old('name') }}" required
                           class="gb-input @error('name') is-invalid @enderror" placeholder="Nama lengkap penerima">
                    @error('name') <span class="gb-error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="gb-field">
                    <label for="regEmail" class="gb-label">Alamat Email</label>
                    <input id="regEmail" type="email" name="email" value="{{ old('email') }}" required
                           class="gb-input @error('email') is-invalid @enderror" placeholder="nama@email.com">
                    @error('email') <span class="gb-error-msg">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="gb-field">
                <label for="regPhone" class="gb-label">Nomor Telepon / WhatsApp</label>
                <input id="regPhone" type="text" name="phone" value="{{ old('phone') }}" required
                       class="gb-input @error('phone') is-invalid @enderror" placeholder="08xxxxxxxxxx">
                @error('phone') <span class="gb-error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="gb-field">
                <label for="regAddress" class="gb-label">Alamat Pengiriman Utama</label>
                <textarea id="regAddress" name="address" required class="gb-textarea @error('address') is-invalid @enderror"
                          placeholder="Jalan, nomor rumah, kelurahan, kecamatan, kota, dan kode pos">{{ old('address') }}</textarea>
                @error('address') <span class="gb-error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="gb-form-grid">
                <div class="gb-field">
                    <label for="regPassword" class="gb-label">Kata Sandi</label>
                    <input id="regPassword" type="password" name="password" required
                           class="gb-input @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
                    @error('password') <span class="gb-error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="gb-field">
                    <label for="regPasswordConfirm" class="gb-label">Ulangi Kata Sandi</label>
                    <input id="regPasswordConfirm" type="password" name="password_confirmation" required
                           class="gb-input" placeholder="Ketik ulang kata sandi">
                </div>
            </div>

            <button type="submit" class="gb-btn gb-btn-primary w-full mt-2">Daftar Sekarang</button>
        </form>

        <div style="text-align: center; margin-top: 16px; padding-top: 14px; border-top: 1px solid var(--gb-border); font-size: 0.9rem;">
            Sudah memiliki akun? <a href="{{ route('login') }}" style="font-weight: 700;">Masuk sekarang</a>
        </div>
    </div>
</div>
@endsection
