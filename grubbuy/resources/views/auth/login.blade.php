@extends('layouts.buyer')
@section('title', 'Masuk Akun — GroupBuy')

@section('content')
<div class="gb-container" style="padding: 28px 24px 48px; max-width: 520px;">
    <div class="gb-card gb-card-pad">
        <div style="text-align: center; margin-bottom: 20px;">
            <span class="gb-brand-logo" style="width: 46px; height: 46px; margin-bottom: 10px;">
                <x-icon name="cart" :size="24" />
            </span>
            <h1 class="gb-page-title" style="font-size: 1.5rem;">Masuk ke GroupBuy</h1>
            <p class="gb-label-sm" style="margin: 4px 0 0;">Masuk untuk mulai belanja hemat, memantau invoice pesanan, atau mengakses Panel Admin.</p>
        </div>

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="gb-field">
                <label for="loginEmail" class="gb-label">Alamat Email</label>
                <input id="loginEmail" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                       class="gb-input @error('email') is-invalid @enderror" placeholder="nama@email.com">
                @error('email')
                    <span class="gb-error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="gb-field">
                <label for="loginPassword" class="gb-label">Kata Sandi</label>
                <input id="loginPassword" type="password" name="password" required autocomplete="current-password"
                       class="gb-input @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi">
                @error('password')
                    <span class="gb-error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center gap-2 mb-3">
                <input id="rememberMe" type="checkbox" name="remember" value="1" style="width: 18px; height: 18px;">
                <label for="rememberMe" class="gb-label-sm">Ingat sesi saya di perangkat ini</label>
            </div>

            <button type="submit" class="gb-btn gb-btn-primary w-full">Masuk</button>
        </form>

        <div style="text-align: center; margin-top: 18px; padding-top: 14px; border-top: 1px solid var(--gb-border); font-size: 0.9rem;">
            Belum punya akun? <a href="{{ route('register') }}" style="font-weight: 700;">Daftar sekarang</a>
        </div>
    </div>
</div>
@endsection
