@extends('layouts.buyer')
@section('title', 'Halaman Tidak Ditemukan (404) — GroupBuy')

@section('content')
<div class="gb-container" style="padding: 40px 24px 60px; max-width: 620px;">
    <div class="gb-card gb-empty">
        <div class="gb-empty-icon"><x-icon name="search" :size="26" /></div>
        <h1 class="gb-page-title" style="font-size: 1.5rem; margin-bottom: 8px;">Halaman Tidak Ditemukan</h1>
        <p class="gb-muted" style="margin: 0 0 18px;">
            Halaman atau data yang Anda cari tidak tersedia atau telah dipindahkan.
        </p>
        <a href="{{ route('home') }}" class="gb-btn gb-btn-primary">Kembali ke Beranda</a>
    </div>
</div>
@endsection
