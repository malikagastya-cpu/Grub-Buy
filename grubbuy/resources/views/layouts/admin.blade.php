<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin — GroupBuy')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/groupbuy.css') }}">
    @stack('styles')
</head>
<body>
    <a href="#admin-main-content" class="skip-link">Langsung ke konten utama</a>

    @php
        $adminUser = auth()->user();
        $pendingPaymentsCount = \App\Models\Payment::query()->where('status', 'pending')->count();
        $ordersToShipCount = \App\Models\Order::query()->whereIn('status', ['paid', 'processing'])->count();
    @endphp

    <div id="sidebarBackdrop" class="gb-sidebar-backdrop"></div>

    <div class="gb-panel-shell">
        <aside id="panelSidebar" class="gb-sidebar" aria-label="Navigasi Panel Admin">
            <div class="gb-sidebar-head">
                <a href="{{ route('admin.dashboard') }}" class="gb-brand">
                    <img src="{{ asset('images/brand/groupbuy-logo.png') }}" alt="Logo GroupBuy" class="gb-brand-logo-img">
                    <span>
                        <span class="gb-brand-title">GroupBuy</span>
                        <span class="gb-brand-sub">Panel Admin</span>
                    </span>
                </a>
            </div>

            <nav class="gb-sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="gb-side-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <span class="gb-side-link-left"><x-icon name="home" :size="18" /><span>Dashboard</span></span>
                </a>

                <div class="gb-sidebar-section">Katalog &amp; Grup Beli</div>

                <a href="{{ route('admin.categories.index') }}" class="gb-side-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">
                    <span class="gb-side-link-left"><x-icon name="tag" :size="18" /><span>Kategori</span></span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="gb-side-link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">
                    <span class="gb-side-link-left"><x-icon name="box" :size="18" /><span>Produk &amp; Stok</span></span>
                </a>
                <a href="{{ route('admin.groups.index') }}" class="gb-side-link {{ request()->routeIs('admin.groups.*') ? 'is-active' : '' }}">
                    <span class="gb-side-link-left"><x-icon name="target" :size="18" /><span>Grup Beli</span></span>
                </a>

                <div class="gb-sidebar-section">Transaksi &amp; Pengguna</div>

                <a href="{{ route('admin.orders.index') }}" class="gb-side-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">
                    <span class="gb-side-link-left"><x-icon name="truck" :size="18" /><span>Pesanan &amp; Resi</span></span>
                    @if($ordersToShipCount > 0)
                        <span class="gb-count-dot">{{ $ordersToShipCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.payments.index') }}" class="gb-side-link {{ request()->routeIs('admin.payments.*') ? 'is-active' : '' }}">
                    <span class="gb-side-link-left"><x-icon name="file-check" :size="18" /><span>Verifikasi Bayar</span></span>
                    @if($pendingPaymentsCount > 0)
                        <span class="gb-count-dot">{{ $pendingPaymentsCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.users.index') }}" class="gb-side-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                    <span class="gb-side-link-left"><x-icon name="users" :size="18" /><span>Pengguna</span></span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="gb-side-link {{ request()->routeIs('admin.reports.*') ? 'is-active' : '' }}">
                    <span class="gb-side-link-left"><x-icon name="chart" :size="18" /><span>Laporan</span></span>
                </a>
            </nav>

            <div class="gb-sidebar-foot">
                <a href="{{ route('home') }}" class="gb-side-link">
                    <span class="gb-side-link-left"><x-icon name="arrow-left" :size="17" /><span>Lihat Beranda Publik</span></span>
                </a>
                <div style="padding: 8px 10px; background: rgba(255,255,255,0.07); border-radius: 9px; display:flex; align-items:center; justify-content:space-between; gap:8px;">
                    <div style="min-width:0;">
                        <div style="font-size:0.82rem;font-weight:700;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $adminUser?->name }}</div>
                        <div style="font-size:0.72rem;color:#94A3B8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $adminUser?->email }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="gb-btn gb-btn-outline-light gb-btn-xs" aria-label="Keluar">
                            <x-icon name="logout" :size="15" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="gb-panel-main">
            <header class="gb-panel-topbar">
                <div class="flex items-center gap-2" style="min-width: 0;">
                    <button type="button" class="gb-btn gb-btn-outline gb-btn-sm gb-panel-mobile-btn" data-sidebar-toggle aria-label="Buka menu Admin">
                        <x-icon name="menu" :size="19" />
                    </button>
                    <div style="min-width: 0;">
                        <h1 style="font-size: 1.18rem; font-weight: 800; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">@yield('page_title', 'Panel Admin')</h1>
                        @hasSection('page_subtitle')
                            <div class="gb-label-sm gb-hide-mobile" style="font-size: 0.78rem;">@yield('page_subtitle')</div>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    @yield('topbar_actions')
                    <a href="{{ route('admin.groups.create') }}" class="gb-btn gb-btn-primary gb-btn-sm">
                        <x-icon name="plus" :size="15" />
                        <span>Buat Grup</span>
                    </a>
                    <div class="flex items-center gap-2 gb-hide-mobile" style="padding-left: 8px; border-left: 1px solid var(--gb-border);">
                        <span class="gb-avatar-chip">{{ $adminUser?->initial() ?? 'A' }}</span>
                        <span style="font-weight: 700; font-size: 0.82rem; white-space: nowrap;">{{ \Illuminate\Support\Str::limit($adminUser?->name, 14) }}</span>
                    </div>
                </div>
            </header>

            <main id="admin-main-content" class="gb-panel-content">
                <x-alerts />
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/groupbuy.js') }}"></script>
    @stack('scripts')
</body>
</html>
