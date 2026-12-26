@extends('layouts.buyer')
@section('title', 'Profil Saya — GroupBuy')

@section('content')
<div class="gb-container" style="padding: 20px 24px 44px; max-width: 820px;">
    <div class="gb-card gb-card-pad">
        <div class="flex items-center gap-3 mb-4">
            <span class="gb-avatar-chip" style="width: 56px; height: 56px; font-size: 1.25rem;">{{ $user->initial() }}</span>
            <div>
                <h1 class="gb-page-title" style="font-size: 1.5rem; margin-bottom: 2px;">Profil &amp; Alamat Pembeli</h1>
                <p class="gb-label-sm" style="margin: 0;">Perubahan kontak atau alamat di halaman ini dipakai untuk pesanan mendatang dan tidak mengubah alamat pada pesanan lama.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('buyer.profile.update') }}">
            @csrf
            @method('PUT')

            <div class="gb-form-grid">
                <div class="gb-field">
                    <label for="profName" class="gb-label">Nama Lengkap</label>
                    <input id="profName" type="text" name="name" value="{{ old('name', $user->name) }}" required class="gb-input @error('name') is-invalid @enderror">
                    @error('name') <span class="gb-error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="gb-field">
                    <label for="profEmail" class="gb-label">Alamat Email</label>
                    <input id="profEmail" type="email" name="email" value="{{ old('email', $user->email) }}" required class="gb-input @error('email') is-invalid @enderror">
                    @error('email') <span class="gb-error-msg">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="gb-field">
                <label for="profPhone" class="gb-label">Nomor Telepon</label>
                <input id="profPhone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="gb-input @error('phone') is-invalid @enderror">
                @error('phone') <span class="gb-error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="gb-field">
                <label for="profAddress" class="gb-label">Alamat Pengiriman Utama</label>
                <textarea id="profAddress" name="address" required class="gb-textarea @error('address') is-invalid @enderror">{{ old('address', $user->address) }}</textarea>
                @error('address') <span class="gb-error-msg">{{ $message }}</span> @enderror
            </div>

            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--gb-border);">
                <h2 class="gb-section-title mb-2">Ganti Kata Sandi (Opsional)</h2>
                <div class="gb-form-grid">
                    <div class="gb-field">
                        <label for="curPass" class="gb-label">Kata Sandi Saat Ini</label>
                        <input id="curPass" type="password" name="current_password" class="gb-input @error('current_password') is-invalid @enderror">
                        @error('current_password') <span class="gb-error-msg">{{ $message }}</span> @enderror
                    </div>
                    <div class="gb-field">
                        <label for="newPass" class="gb-label">Kata Sandi Baru</label>
                        <input id="newPass" type="password" name="new_password" class="gb-input @error('new_password') is-invalid @enderror">
                        @error('new_password') <span class="gb-error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="gb-field">
                    <label for="newPassConf" class="gb-label">Konfirmasi Kata Sandi Baru</label>
                    <input id="newPassConf" type="password" name="new_password_confirmation" class="gb-input">
                </div>
            </div>

            <button type="submit" class="gb-btn gb-btn-primary">Simpan Profil</button>
        </form>
    </div>
</div>
@endsection
