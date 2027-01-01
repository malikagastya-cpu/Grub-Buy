@extends('layouts.buyer')
@section('title', 'Pesanan Saya — GroupBuy')

@section('content')
<div class="gb-container" style="padding: 16px 24px 44px;">
    <div class="mb-3">
        <h1 class="gb-page-title" style="font-size: 1.6rem;">Pesanan Saya</h1>
        <div class="gb-label-sm">Pantau status pesanan, tagihan pembayaran, pengiriman kurir, dan riwayat belanja Anda.</div>
    </div>

    <div class="gb-card">
        <div class="gb-tabs-bar" style="overflow-x: auto;">
            <div class="gb-tabs-list" style="white-space: nowrap;">
                @php
                    $tabs = [
                        'all' => 'Semua',
                        'joined' => 'Dipesan',
                        'awaiting_payment' => 'Menunggu Pembayaran',
                        'payment_review' => 'Verifikasi Pembayaran',
                        'paid_processing' => 'Dikemas',
                        'shipped' => 'Dikirim',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        'expired' => 'Kedaluwarsa',
                    ];
                @endphp
                @foreach($tabs as $key => $lbl)
                    <a href="{{ route('buyer.orders.index', ['status' => $key]) }}"
                       class="gb-tab-link {{ $filter === $key ? 'is-active' : '' }}">
                        {{ $lbl }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="gb-table-wrap">
            <table class="gb-table">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th class="num-right">Jumlah</th>
                        <th class="num-right">Total Belanja</th>
                        <th>Status</th>
                        <th class="num-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $pricing = app(\App\Services\PricingService::class); @endphp
                    @forelse($orders as $ord)
                        <tr>
                            <td style="font-weight: 700;">{{ $ord->order_number }}</td>
                            <td>{{ \App\Support\Format::date($ord->created_at) }}</td>
                            <td>
                                <div style="font-weight: 700;">{{ $ord->product_name_snapshot }}</div>
                                @if($ord->buyGroup?->product?->category)
                                    <div class="gb-label-sm" style="font-size: 0.76rem;">{{ $ord->buyGroup->product->category->name }}</div>
                                @endif
                            </td>
                            <td class="num-right">{{ $ord->quantity }} unit</td>
                            <td class="num-right">
                                @if($ord->total_amount !== null)
                                    <strong>{{ \App\Support\Format::rupiah($ord->total_amount) }}</strong>
                                @elseif($ord->buyGroup)
                                    @php $est = $pricing->summarizeGroup($ord->buyGroup)['unit_price'] * $ord->quantity; @endphp
                                    <span class="gb-muted">Est. {{ \App\Support\Format::rupiah($est) }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td><x-status-badge type="order" :status="$ord->status" /></td>
                            <td class="num-right">
                                @if($ord->status === 'awaiting_payment')
                                    <a href="{{ route('buyer.orders.payment', $ord) }}" class="gb-btn gb-btn-primary gb-btn-xs">Bayar Sekarang</a>
                                @elseif($ord->status === 'shipped')
                                    <a href="{{ route('buyer.orders.show', $ord) }}" class="gb-btn gb-btn-success gb-btn-xs">Pesanan Diterima</a>
                                @else
                                    <a href="{{ route('buyer.orders.show', $ord) }}" class="gb-btn gb-btn-outline gb-btn-xs">Lihat Invoice</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="gb-empty">
                                Belum ada pesanan pada filter status ini. <a href="{{ route('catalog') }}">Mulai Belanja</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$orders" />
    </div>
</div>
@endsection
