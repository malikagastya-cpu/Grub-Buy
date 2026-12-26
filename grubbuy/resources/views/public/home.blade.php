@extends('layouts.buyer')
@section('title', 'GroupBuy — Belanja Bareng, Harga Makin Hemat')

@section('content')
<div class="gb-container gb-home-wrap">
    {{-- Area Pembuka Lebar Penuh (Tanpa Kartu Buka Toko) --}}
    <section class="gb-hero-banner" aria-label="Pengantar GroupBuy">
        <div>
            <h1>Belanja bareng, harga makin hemat</h1>
            <p style="max-width: 620px;">
                Pesan produk pilihan bersama pembeli lain sebelum promo berakhir dan nikmati harga grosir termurah dari diskon tertinggi yang tercapai.
            </p>
            <div class="flex gap-2 flex-wrap">
                <a href="#daftar-grup" class="gb-btn gb-btn-primary">
                    <x-icon name="users" :size="18" />
                    <span>Belanja Sekarang</span>
                    <x-icon name="arrow-right" :size="16" />
                </a>
                <a href="{{ route('catalog') }}" class="gb-btn gb-btn-outline-light">
                    <span>Lihat Semua Produk</span>
                </a>
            </div>
        </div>
        <div class="gb-hero-illust">
            <img src="{{ asset('images/illustrations/hero-cart.svg') }}" alt="Ilustrasi keranjang belanja bersama berisi paket dan label diskon persen">
        </div>
    </section>

    {{-- Baris Manfaat Singkat --}}
    <section class="gb-benefits-bar" aria-label="Keunggulan belanja bersama">
        <div class="gb-benefit-item">
            <span class="gb-benefit-icon"><x-icon name="tag" :size="18" /></span>
            <div>
                <div class="gb-benefit-title">Harga Grosir Bertingkat</div>
                <div class="gb-benefit-desc">Makin banyak terjual, harga makin turun</div>
            </div>
        </div>
        <div class="gb-benefit-item">
            <span class="gb-benefit-icon"><x-icon name="users" :size="18" /></span>
            <div>
                <div class="gb-benefit-title">Satu Harga Termurah</div>
                <div class="gb-benefit-desc">Semua pembeli dapat diskon tertinggi yang sama</div>
            </div>
        </div>
        <div class="gb-benefit-item">
            <span class="gb-benefit-icon"><x-icon name="box" :size="18" /></span>
            <div>
                <div class="gb-benefit-title">Stok Pasti Aman</div>
                <div class="gb-benefit-desc">Stok langsung dikunci saat kamu memesan</div>
            </div>
        </div>
        <div class="gb-benefit-item">
            <span class="gb-benefit-icon"><x-icon name="bolt" :size="18" /></span>
            <div>
                <div class="gb-benefit-title">Bayar Setelah Harga Final</div>
                <div class="gb-benefit-desc">Tagihan terbit otomatis saat promo berakhir</div>
            </div>
        </div>
    </section>

    {{-- Deretan Kategori Berikon dari Database --}}
    <section class="gb-cat-row" aria-label="Filter kategori produk">
        <span class="gb-cat-heading">Kategori Pilihan</span>
        <div class="gb-cat-scroll">
            <a href="{{ route('home', ['tab' => $activeTab]) }}" class="gb-cat-pill {{ $selectedCategory === '' ? 'is-active' : '' }}">
                <x-icon name="grid" :size="15" />
                <span>Semua</span>
            </a>
            @foreach($categories as $cat)
                @php
                    $isSelected = mb_strtolower($selectedCategory) === mb_strtolower($cat->name) || $selectedCategory === $cat->slug;
                @endphp
                <a href="{{ route('home', ['tab' => $activeTab, 'kategori' => $cat->name]) }}" class="gb-cat-pill {{ $isSelected ? 'is-active' : '' }}">
                    <x-icon :name="$cat->icon ?: 'tag'" :size="15" />
                    <span>{{ $cat->name }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Area Utama Daftar Grup Beli --}}
    <section id="daftar-grup" class="gb-card" aria-label="Daftar grup beli">
        <div class="gb-tabs-bar">
            <div class="gb-tabs-list" role="tablist">
                <a href="{{ route('home', array_filter(['tab' => 'active', 'kategori' => $selectedCategory])) }}"
                   class="gb-tab-link {{ $activeTab === 'active' ? 'is-active' : '' }}">
                    <span>Sedang Berlangsung ({{ $tabCounts['active'] }})</span>
                </a>
                <a href="{{ route('home', array_filter(['tab' => 'scheduled', 'kategori' => $selectedCategory])) }}"
                   class="gb-tab-link {{ $activeTab === 'scheduled' ? 'is-active' : '' }}">
                    <span>Segera Hadir ({{ $tabCounts['scheduled'] }})</span>
                </a>
                <a href="{{ route('home', array_filter(['tab' => 'closed', 'kategori' => $selectedCategory])) }}"
                   class="gb-tab-link {{ $activeTab === 'closed' ? 'is-active' : '' }}">
                    <span>Berakhir ({{ $tabCounts['closed'] }})</span>
                </a>
            </div>

            <a href="{{ route('catalog', array_filter(['status' => $activeTab, 'kategori' => $selectedCategory])) }}"
               style="font-size: 0.875rem; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                <span>Lihat semua produk</span>
                <x-icon name="arrow-right" :size="15" />
            </a>
        </div>

        @if($mainGroups->isNotEmpty())
            <div class="gb-groups-grid">
                @foreach($mainGroups as $group)
                    <x-group-card :group="$group" :viewerOrderMap="$viewerOrderMap" />
                @endforeach
            </div>
        @else
            <div class="gb-empty">
                <div class="gb-empty-icon"><x-icon name="box" :size="24" /></div>
                <h3 style="font-size: 1.05rem; margin-bottom: 6px;">Belum ada produk pada filter ini</h3>
                <p class="gb-label-sm" style="margin: 0 0 14px;">Coba pilih kategori lain atau cek tab promo lainnya.</p>
                @if($selectedCategory !== '')
                    <a href="{{ route('home', ['tab' => $activeTab]) }}" class="gb-btn gb-btn-outline gb-btn-sm">Semua Kategori</a>
                @endif
            </div>
        @endif

        <div class="gb-tier-strip">
            <div>
                <div style="font-size: 0.875rem; font-weight: 700;">Skema Diskon Grosir Kolektif</div>
                <div class="gb-label-sm" style="font-size: 0.76rem;">Makin ramai pesanan terkumpul, makin besar potongan harga untuk semua pembeli</div>
            </div>
            <div class="gb-tier-pills">
                <div class="gb-tier-chip">1–4 &middot; <strong>Harga Normal</strong></div>
                <div class="gb-tier-chip">5–9 &middot; <strong style="color:var(--gb-blue);">Hemat 5%</strong></div>
                <div class="gb-tier-chip">10–19 &middot; <strong style="color:var(--gb-blue);">Hemat 10%</strong></div>
                <div class="gb-tier-chip is-top">&ge; 20 &middot; <strong>Hemat 20%</strong></div>
            </div>
        </div>
    </section>

    {{-- Seksi Tambahan Kondisional: Hampir Mencapai Diskon Berikutnya --}}
    @if($nearlyNextTierGroups->count() >= 2)
        <section class="gb-card mt-2" aria-label="Selangkah lagi diskon lebih besar">
            <div class="gb-card-header">
                <div>
                    <h2 class="gb-section-title">Selangkah Lagi Diskon Lebih Besar!</h2>
                    <div class="gb-label-sm" style="font-size: 0.8rem;">Tinggal beberapa pesanan lagi untuk membuka harga promo berikutnya</div>
                </div>
                <a href="{{ route('catalog', ['sort' => 'closing_soon']) }}" style="font-size: 0.875rem; font-weight: 700;">
                    Lihat Semua Promo &rarr;
                </a>
            </div>
            <div class="gb-groups-grid">
                @foreach($nearlyNextTierGroups as $group)
                    <x-group-card :group="$group" :viewerOrderMap="$viewerOrderMap" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
