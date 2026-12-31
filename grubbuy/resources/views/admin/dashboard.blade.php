@extends('layouts.admin')
@section('title', 'Dashboard Admin — GroupBuy')
@section('page_title', 'Dashboard Admin')
@section('page_subtitle', 'Ringkasan operasional toko, verifikasi bukti pembayaran, dan pengiriman pesanan')

@section('topbar_actions')
    <form method="POST" action="{{ route('admin.groups.sync') }}">
        @csrf
        <button type="submit" class="gb-btn gb-btn-outline gb-btn-sm">
            <x-icon name="refresh" :size="15" />
            <span>Sinkronkan Grup</span>
        </button>
    </form>
@endsection

@section('content')
{{-- 4 KPI Ringkasan Operasional --}}
<section class="gb-kpi-grid-4 mb-4" aria-label="Ringkasan operasional toko">
    <a href="{{ route('admin.users.index') }}" class="gb-kpi-card">
        <span class="gb-kpi-icon"><x-icon name="users" :size="20" /></span>
        <div>
            <div class="gb-kpi-val">{{ number_format($kpis['total_users'], 0, ',', '.') }}</div>
            <div class="gb-kpi-lbl">Pembeli Terdaftar</div>
        </div>
    </a>
    <a href="{{ route('admin.products.index') }}" class="gb-kpi-card">
        <span class="gb-kpi-icon"><x-icon name="box" :size="20" /></span>
        <div>
            <div class="gb-kpi-val">{{ number_format($kpis['active_products'], 0, ',', '.') }}</div>
            <div class="gb-kpi-lbl">Produk Aktif</div>
        </div>
    </a>
    <a href="{{ route('admin.groups.index', ['status' => 'active']) }}" class="gb-kpi-card">
        <span class="gb-kpi-icon" style="background:#DBEAFE;color:#1E40AF;"><x-icon name="target" :size="20" /></span>
        <div>
            <div class="gb-kpi-val">{{ number_format($kpis['active_groups'], 0, ',', '.') }}</div>
            <div class="gb-kpi-lbl">Grup Beli Aktif</div>
        </div>
    </a>
    <a href="{{ route('admin.reports.index') }}" class="gb-kpi-card">
        <span class="gb-kpi-icon" style="background:#DCFCE7;color:#166534;"><x-icon name="wallet" :size="20" /></span>
        <div>
            <div class="gb-kpi-val">{{ \App\Support\Format::rupiah($kpis['paid_omzet']) }}</div>
            <div class="gb-kpi-lbl">Omzet Sah ({{ $kpis['paid_orders'] }} Lunas)</div>
        </div>
    </a>
</section>

{{-- Antrean Prioritas: Verifikasi Pembayaran & Pesanan Perlu Dikirim --}}
<div class="gb-two-col mb-4">
    <section class="gb-card" aria-label="Antrean verifikasi bukti pembayaran">
        <div class="gb-card-header" style="flex-wrap: nowrap;">
            <div class="flex items-center gap-2" style="min-width: 0;">
                <x-icon name="file-check" :size="18" class="gb-verified-icon" />
                <h2 class="gb-section-title">Verifikasi Pembayaran</h2>
                @if($pendingPaymentsTotal > 0)
                    <span class="gb-badge gb-badge-warning">{{ $pendingPaymentsTotal }}</span>
                @endif
            </div>
            <a href="{{ route('admin.payments.index') }}" style="font-size: 0.8rem; font-weight: 700; white-space: nowrap;">Lihat semua &rarr;</a>
        </div>
        <div style="padding: 12px 16px;">
            @forelse($pendingPayments as $pay)
                <div class="flex justify-between items-center gap-2" style="padding: 10px 0; border-bottom: 1px solid #EEF2F8;">
                    <div>
                        <div style="font-weight: 700;">{{ $pay->order?->order_number }}</div>
                        <div class="gb-label-sm" style="font-size: 0.76rem;">
                            {{ $pay->order?->user?->name }} &middot; <strong>{{ \App\Support\Format::rupiah($pay->submitted_amount) }}</strong>
                        </div>
                    </div>
                    <a href="{{ route('admin.payments.show', $pay) }}" class="gb-btn gb-btn-primary gb-btn-xs">Periksa bukti</a>
                </div>
            @empty
                <div class="gb-empty" style="padding: 18px 8px;">Tidak ada bukti pembayaran yang menunggu pemeriksaan.</div>
            @endforelse
        </div>
    </section>

    <section class="gb-card" aria-label="Antrean pesanan perlu dikirim">
        <div class="gb-card-header" style="flex-wrap: nowrap;">
            <div class="flex items-center gap-2" style="min-width: 0;">
                <x-icon name="truck" :size="18" class="gb-verified-icon" />
                <h2 class="gb-section-title">Pesanan Perlu Dikirim</h2>
                @if($ordersToShipTotal > 0)
                    <span class="gb-badge gb-badge-primary">{{ $ordersToShipTotal }}</span>
                @endif
            </div>
            <a href="{{ route('admin.orders.index', ['status' => 'needs_shipment']) }}" style="font-size: 0.8rem; font-weight: 700; white-space: nowrap;">Lihat semua &rarr;</a>
        </div>
        <div style="padding: 12px 16px;">
            @forelse($ordersToShip as $ordShip)
                <div class="flex justify-between items-center gap-2" style="padding: 10px 0; border-bottom: 1px solid #EEF2F8;">
                    <div>
                        <div style="font-weight: 700;">{{ $ordShip->order_number }} &middot; {{ $ordShip->product_name_snapshot }} ({{ $ordShip->quantity }})</div>
                        <div class="gb-label-sm" style="font-size: 0.76rem;">
                            Penerima: {{ $ordShip->recipient_name }} &middot; Lunas {{ \App\Support\Format::date($ordShip->paid_at) }}
                        </div>
                    </div>
                    <a href="{{ route('admin.orders.show', $ordShip) }}" class="gb-btn gb-btn-primary gb-btn-xs">Input resi</a>
                </div>
            @empty
                <div class="gb-empty" style="padding: 18px 8px;">Tidak ada pesanan lunas yang menunggu pengiriman.</div>
            @endforelse
        </div>
    </section>
</div>

{{-- Tabel Transaksi Terbaru --}}
<section class="gb-card" aria-label="Transaksi terbaru">
    <div class="gb-card-header">
        <div class="flex items-center gap-2">
            <x-icon name="receipt" :size="18" class="gb-verified-icon" />
            <h2 class="gb-section-title">Transaksi Terbaru</h2>
        </div>
        <a href="{{ route('admin.orders.index') }}" style="font-size: 0.85rem; font-weight: 700;">Kelola semua pesanan &rarr;</a>
    </div>

    <div class="gb-table-wrap">
        <table class="gb-table">
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Tanggal</th>
                    <th>Pembeli</th>
                    <th>Produk</th>
                    <th class="num-right">Total</th>
                    <th>Status</th>
                    <th class="num-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $ord)
                    <tr>
                        <td style="font-weight: 700; white-space: nowrap;">{{ $ord->order_number }}</td>
                        <td style="white-space: nowrap;">{{ \App\Support\Format::date($ord->created_at) }}</td>
                        <td>{{ $ord->user?->name }}</td>
                        <td>{{ $ord->product_name_snapshot }} ({{ $ord->quantity }} unit)</td>
                        <td class="num-right" style="white-space: nowrap;">
                            @if($ord->total_amount !== null)
                                <strong>{{ \App\Support\Format::rupiah($ord->total_amount) }}</strong>
                            @else
                                <span class="gb-muted">Menunggu grup tutup</span>
                            @endif
                        </td>
                        <td><x-status-badge type="order" :status="$ord->status" /></td>
                        <td class="num-right">
                            @if($ord->status === 'payment_review' && $ord->latestPayment)
                                <a href="{{ route('admin.payments.show', $ord->latestPayment) }}" class="gb-btn gb-btn-primary gb-btn-xs">Periksa bukti</a>
                            @else
                                <a href="{{ route('admin.orders.show', $ord) }}" class="gb-btn gb-btn-outline gb-btn-xs">Kelola</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="gb-empty">Belum ada transaksi tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
