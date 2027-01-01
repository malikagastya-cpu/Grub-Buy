<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GroupBuy — Sistem Pembelian Kolektif Diskon Bertingkat')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/groupbuy.css') }}">
    @stack('styles')
</head>
<body>
    <a href="#main-content" class="skip-link">Langsung ke konten utama</a>

    @php
        $authUser = auth()->user();
    @endphp

    <header class="gb-topbar">
        <div class="gb-container gb-topbar-inner">
            <a href="{{ route('home') }}" class="gb-brand">
                <img src="{{ asset('images/brand/groupbuy-logo.png') }}" alt="Logo GroupBuy" class="gb-brand-logo-img">
                <span>
                    <span class="gb-brand-title">GroupBuy</span>
                    <span class="gb-brand-sub">Belanja Bareng, Makin Hemat</span>
                </span>
            </a>

            <nav class="gb-main-nav" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="gb-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
                <a href="{{ route('catalog') }}" class="gb-nav-link {{ request()->routeIs('catalog', 'groups.*') ? 'is-active' : '' }}">Katalog</a>
            </nav>

            <form action="{{ route('catalog') }}" method="GET" class="gb-nav-search" role="search">
                <label for="topSearchInput" class="sr-only">Cari produk</label>
                <div class="gb-search-box">
                    <x-icon name="search" :size="16" class="gb-muted" />
                    <input id="topSearchInput" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk favoritmu...">
                    <button type="submit" class="gb-search-btn" aria-label="Cari">Cari</button>
                </div>
            </form>

            <div class="gb-topbar-actions">
                @guest
                    <a href="{{ route('login') }}" class="gb-btn gb-btn-outline-light gb-btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="gb-btn gb-btn-primary gb-btn-sm">Daftar</a>
                @else
                    @if($authUser->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="gb-btn gb-btn-primary gb-btn-sm">Panel Admin</a>
                    @else
                        <a href="{{ route('buyer.orders.index') }}" class="gb-icon-action {{ request()->routeIs('buyer.orders.*') ? 'is-active' : '' }}">
                            <x-icon name="receipt" :size="18" />
                            <span>Pesanan Saya</span>
                        </a>
                    @endif

                    <details class="gb-dropdown">
                        <summary>
                            <span class="gb-avatar-chip">{{ $authUser->initial() }}</span>
                            <span>{{ \Illuminate\Support\Str::limit($authUser->name, 16) }}</span>
                            <x-icon name="chevron-down" :size="15" />
                        </summary>
                        <div class="gb-dropdown-menu">
                            <div style="padding: 8px 12px; border-bottom: 1px solid var(--gb-border); margin-bottom: 4px;">
                                <div style="font-weight: 700; font-size: 0.88rem;">{{ $authUser->name }}</div>
                                <div class="gb-label-sm" style="font-size: 0.76rem;">{{ $authUser->email }}</div>
                            </div>
                            @if($authUser->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="gb-dropdown-item">
                                    <x-icon name="shield-check" :size="16" />
                                    <span>Panel Admin</span>
                                </a>
                            @else
                                <a href="{{ route('buyer.orders.index') }}" class="gb-dropdown-item">
                                    <x-icon name="receipt" :size="16" />
                                    <span>Pesanan Saya</span>
                                </a>
                            @endif
                            <a href="{{ route('buyer.profile.edit') }}" class="gb-dropdown-item">
                                <x-icon name="user" :size="16" />
                                <span>Profil &amp; Alamat</span>
                            </a>
                            <div class="gb-dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="gb-dropdown-item" style="color: #DC2626;">
                                    <x-icon name="logout" :size="16" />
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </details>
                @endguest
            </div>

            <button type="button" class="gb-mobile-toggle" data-mobile-nav-toggle aria-expanded="false" aria-controls="mobileBuyerNav" aria-label="Buka menu navigasi">
                <x-icon name="menu" :size="22" />
            </button>
        </div>

        {{-- Pencarian & Menu untuk HP --}}
        <div id="mobileBuyerNav" class="gb-mobile-drawer-nav">
            <form action="{{ route('catalog') }}" method="GET" class="mb-3" role="search">
                <label for="mobileSearchInput" class="sr-only">Cari produk</label>
                <div class="gb-search-box">
                    <x-icon name="search" :size="16" class="gb-muted" />
                    <input id="mobileSearchInput" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk favoritmu...">
                    <button type="submit" class="gb-search-btn">Cari</button>
                </div>
            </form>
            <div style="display: flex; flex-direction: column; gap: 6px;">
                <a href="{{ route('home') }}" class="gb-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
                <a href="{{ route('catalog') }}" class="gb-nav-link {{ request()->routeIs('catalog', 'groups.*') ? 'is-active' : '' }}">Katalog</a>
                @guest
                    <div class="flex gap-2 mt-2">
                        <a href="{{ route('login') }}" class="gb-btn gb-btn-outline-light w-full">Masuk</a>
                        <a href="{{ route('register') }}" class="gb-btn gb-btn-primary w-full">Daftar</a>
                    </div>
                @else
                    @if($authUser->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="gb-nav-link">Panel Admin</a>
                    @else
                        <a href="{{ route('buyer.orders.index') }}" class="gb-nav-link">Pesanan Saya</a>
                    @endif
                    <a href="{{ route('buyer.profile.edit') }}" class="gb-nav-link">Profil Saya</a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="gb-btn gb-btn-danger w-full">Keluar</button>
                    </form>
                @endguest
            </div>
        </div>
    </header>

    <main id="main-content" style="flex: 1;">
        <div class="gb-container" style="padding-top: 14px;">
            <x-alerts />
        </div>
        @yield('content')
    </main>

    <footer class="gb-footer">
        <div class="gb-container">
            <div class="gb-footer-grid">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <img src="{{ asset('images/brand/groupbuy-logo.png') }}" alt="Logo GroupBuy" class="gb-brand-logo-img gb-brand-logo-sm">
                        <strong style="color:#FFFFFF;font-size:1.1rem;">GroupBuy</strong>
                    </div>
                    <p style="margin: 0 0 8px; max-width: 520px;">
                        Platform Pembelian Kolektif dengan Diskon Bertingkat Berbasis Web. Pembeli memesan bersama selama periode grup terbuka dan memperoleh satu harga akhir terbaik saat grup ditutup.
                    </p>
                    <p style="margin: 0; font-size: 0.8rem; color: #94A3B8;">
                        UAS Pemrograman Web &middot; <strong>Kelompok Percik</strong> (Malik Agastya Mansha, Raiswa Ali Rabbani, Yusuf Satyanegara Handoyo).
                    </p>
                </div>
                <div>
                    <strong style="color:#FFFFFF;display:block;margin-bottom:8px;">Navigasi</strong>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <a href="{{ route('home') }}">Beranda</a>
                        <a href="{{ route('catalog') }}">Katalog Produk</a>
                    </div>
                </div>
                <div>
                    <strong style="color:#FFFFFF;display:block;margin-bottom:8px;">Akun</strong>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        @auth
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}">Panel Admin</a>
                            @else
                                <a href="{{ route('buyer.orders.index') }}">Pesanan Saya</a>
                            @endif
                            <a href="{{ route('buyer.profile.edit') }}">Profil &amp; Alamat</a>
                        @else
                            <a href="{{ route('login') }}">Masuk Akun</a>
                            <a href="{{ route('register') }}">Daftar Pembeli</a>
                        @endauth
                    </div>
                </div>
            </div>
            <div class="flex justify-between items-center flex-wrap gap-2" style="padding-top:14px;font-size:0.78rem;color:#94A3B8;">
                <span>&copy; {{ date('Y') }} GroupBuy &mdash; Kelompok Percik. Seluruh waktu dalam WIB (Asia/Jakarta).</span>
                <span>Simulasi transaksi perkuliahan &mdash; tidak memproses transfer uang nyata.</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/groupbuy.js') }}"></script>
    @stack('scripts')
</body>
</html>
