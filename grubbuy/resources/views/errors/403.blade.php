@extends('layouts.buyer')
@section('title', 'Akses Ditolak (403) — GroupBuy')

@section('content')
<div class="gb-container" style="padding: 40px 24px 60px; max-width: 620px;">
    <div class="gb-card gb-empty">
        <div class="gb-empty-icon" style="background:#FEE2E2;color:#991B1B;"><x-icon name="lock" :size="26" /></div>
        <h1 class="gb-page-title" style="font-size: 1.5rem; margin-bottom: 8px;">Akses Ditolak</h1>
        <p class="gb-muted" style="margin: 0 0 18px;">
            {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman atau data ini.' }}
        </p>
        <a href="{{ route('home') }}" class="gb-btn gb-btn-primary">Kembali ke Beranda</a>
    </div>
</div>
@endsection
