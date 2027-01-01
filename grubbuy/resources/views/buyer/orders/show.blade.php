@extends('layouts.buyer')
@section('title', 'Invoice ' . $order->order_number . ' — GroupBuy')

@section('content')
@php
    $group = $order->buyGroup;
    $isOpen = $group && $group->isOpenAtServerClock();
    $latestRejected = $order->payments->firstWhere('status', 'rejected');
@endphp

<div class="gb-container" style="padding: 16px 24px 44px;">
    <div class="flex justify-between items-center flex-wrap gap-2 mb-3">
        <div>
            <a href="{{ route('buyer.orders.index') }}" class="gb-btn gb-btn-outline gb-btn-xs mb-2">
                <x-icon name="arrow-left" :size="14" />
                <span>Kembali ke Pesanan Saya</span>
            </a>
            <h1 class="gb-page-title" style="font-size: 1.5rem;">Invoice {{ $order->order_number }}</h1>
            <div class="gb-label-sm">Dipesan pada {{ \App\Support\Format::dateTime($order->created_at) }}</div>
        </div>
        <x-status-badge type="order" :status="$order->status" />
    </div>

    @if($order->status === 'awaiting_payment' && $latestRejected)
        <div class="gb-alert gb-alert-danger">
            <x-icon name="alert-circle" :size="18" />
            <div>
                <strong>Bukti pembayaran sebelumnya ditolak:</strong> {{ $latestRejected->rejection_reason }}<br>
                Silakan unggah ulang bukti yang benar sebelum batas waktu <strong>{{ \App\Support\Format::dateTime($order->payment_due_at) }}</strong>.
            </div>
        </div>
    @endif

    <div class="gb-detail-grid">
        <div style="display: flex; flex-direction: column; gap: 16px;">
            <section class="gb-card gb-card-pad">
                <h2 class="gb-section-title mb-3">Rincian Produk &amp; Biaya</h2>
                <div class="flex items-center gap-3 pb-3 mb-3" style="border-bottom: 1px solid var(--gb-border);">
                    <img src="{{ $group?->product?->imageUrl() ?? asset('images/products/placeholder.png') }}" alt=""
                         style="width: 68px; height: 68px; border-radius: 10px; object-fit: cover; background: #F1F5F9;">
                    <div>
                        <div style="font-weight: 800; font-size: 1.05rem;">{{ $order->product_name_snapshot }}</div>
                        <div class="gb-label-sm">Dasar hitung grup: {{ $group?->basisLabel() }}</div>
                        @if($group)
                            <a href="{{ route('groups.show', $group) }}" style="font-size: 0.82rem; font-weight: 700;">Lihat halaman produk &rarr;</a>
                        @endif
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 8px; font-size: 0.9rem;">
                    <div class="flex justify-between">
                        <span class="gb-muted">Harga normal satuan</span>
                        <span class="tabular">{{ \App\Support\Format::rupiah($order->base_unit_price) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="gb-muted">Jumlah pembelian</span>
                        <strong>{{ $order->quantity }} unit</strong>
                    </div>

                    @if($order->total_amount !== null)
                        <div class="flex justify-between">
                            <span class="gb-muted">Diskon promo akhir</span>
                            <strong style="color: var(--gb-blue);">{{ $order->final_discount_percent }}%</strong>
                        </div>
                        <div class="flex justify-between">
                            <span class="gb-muted">Harga final satuan</span>
                            <strong class="tabular">{{ \App\Support\Format::rupiah($order->final_unit_price) }}</strong>
                        </div>
                        <div class="flex justify-between">
                            <span class="gb-muted">Total kamu hemat</span>
                            <strong style="color: #166534;" class="tabular">{{ \App\Support\Format::rupiah($order->savingsAmount()) }}</strong>
                        </div>
                        <div class="flex justify-between" style="padding-top: 10px; border-top: 1px solid var(--gb-border); font-size: 1.05rem;">
                            <strong>Total Pembayaran</strong>
                            <strong style="color: var(--gb-blue);" class="tabular">{{ \App\Support\Format::rupiah($order->total_amount) }}</strong>
                        </div>
                    @else
                        <div class="flex justify-between">
                            <span class="gb-muted">Estimasi harga saat ini ({{ $groupSummary['discount_percent'] }}%)</span>
                            <strong class="tabular">{{ \App\Support\Format::rupiah($groupSummary['unit_price']) }} / unit</strong>
                        </div>
                        <div class="flex justify-between" style="padding-top: 10px; border-top: 1px solid var(--gb-border);">
                            <strong>Estimasi Total Belanja</strong>
                            <strong style="color: var(--gb-blue);" class="tabular">{{ \App\Support\Format::rupiah($groupSummary['unit_price'] * $order->quantity) }}</strong>
                        </div>
                    @endif
                </div>
            </section>

            <section class="gb-card gb-card-pad" aria-label="Riwayat pesanan">
                <h2 class="gb-section-title mb-3">Riwayat Status Pesanan</h2>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @forelse($order->events as $ev)
                        <div style="padding-left: 12px; border-left: 3px solid var(--gb-blue);">
                            <div style="font-size: 0.88rem; font-weight: 700;">{{ $ev->description }}</div>
                            <div class="gb-label-sm" style="font-size: 0.76rem;">
                                {{ \App\Support\Format::dateTime($ev->created_at) }}
                                &middot; Oleh: {{ $ev->actor?->name ?? 'Sistem Otomatis' }}
                            </div>
                        </div>
                    @empty
                        <div class="gb-label-sm">Belum ada catatan riwayat.</div>
                    @endforelse
                </div>
            </section>
        </div>

        <aside style="display: flex; flex-direction: column; gap: 16px;">
            <section class="gb-card gb-card-pad">
                <h2 class="gb-section-title mb-2">Alamat Pengiriman</h2>
                <div style="font-size: 0.9rem;">
                    <div style="font-weight: 700;">{{ $order->recipient_name }}</div>
                    <div class="gb-muted">{{ $order->recipient_phone }}</div>
                    <p style="margin: 8px 0 0;">{{ $order->shipping_address }}</p>
                </div>

                @if($order->tracking_number)
                    <div style="margin-top: 14px; padding-top: 12px; border-top: 1px solid var(--gb-border); font-size: 0.88rem;">
                        <div class="gb-muted">Informasi Pengiriman</div>
                        <div>Ekspedisi: <strong>{{ $order->courier_name }}</strong></div>
                        <div>No. Resi: <strong>{{ $order->tracking_number }}</strong></div>
                        @if($order->shipped_at)
                            <div class="gb-label-sm" style="font-size: 0.76rem;">Dikirim {{ \App\Support\Format::dateTime($order->shipped_at) }}</div>
                        @endif
                    </div>
                @endif
            </section>

            <section class="gb-card gb-card-pad">
                <h2 class="gb-section-title mb-3">Tindakan Berikutnya</h2>

                @if($order->status === 'joined' && $isOpen)
                    <p class="gb-label-sm" style="margin: 0 0 12px;">
                        Periode grup masih berlangsung sampai <strong>{{ \App\Support\Format::dateTime($group->ends_at) }}</strong>. Pembayaran baru dibuka setelah grup ditutup.
                    </p>
                    <a href="{{ route('groups.show', $group) }}" class="gb-btn gb-btn-outline w-full mb-2">Ubah Jumlah / Alamat</a>
                    <form method="POST" action="{{ route('buyer.orders.cancel', $order) }}"
                          data-confirm="Batalkan pesanan ini? Cadangan stok Anda akan dilepaskan.">
                        @csrf
                        <button type="submit" class="gb-btn gb-btn-danger-outline w-full">Batalkan Pesanan</button>
                    </form>
                @elseif($order->status === 'awaiting_payment')
                    <p class="gb-label-sm" style="margin: 0 0 12px;">
                        Batas unggah bukti pembayaran: <strong>{{ \App\Support\Format::dateTime($order->payment_due_at) }}</strong>.
                    </p>
                    <a href="{{ route('buyer.orders.payment', $order) }}" class="gb-btn gb-btn-primary w-full">
                        {{ $latestRejected ? 'Unggah Ulang Bukti Bayar' : 'Bayar Sekarang' }}
                    </a>
                @elseif($order->status === 'payment_review')
                    <div class="gb-guide-note">
                        <x-icon name="clock" :size="18" />
                        <div>Bukti pembayaran Anda sedang diperiksa admin. Tagihan tidak akan kedaluwarsa selama proses pemeriksaan.</div>
                    </div>
                @elseif(in_array($order->status, ['paid', 'processing'], true))
                    <div class="gb-alert gb-alert-success" style="margin: 0;">
                        <x-icon name="check-circle" :size="18" />
                        <div>Pembayaran lunas pada {{ \App\Support\Format::dateTime($order->paid_at) }}. Menunggu pengelola mengemas barang dan mengisi nomor resi.</div>
                    </div>
                @elseif($order->status === 'shipped')
                    <p class="gb-label-sm" style="margin: 0 0 12px;">
                        Pesanan telah dikirim. Konfirmasi setelah barang benar-benar Anda terima.
                    </p>
                    <form method="POST" action="{{ route('buyer.orders.complete', $order) }}"
                          data-confirm="Konfirmasi bahwa barang pesanan ini sudah Anda terima dengan baik?">
                        @csrf
                        <button type="submit" class="gb-btn gb-btn-success w-full">Pesanan Diterima</button>
                    </form>
                @elseif($order->status === 'completed')
                    <div class="gb-alert gb-alert-success" style="margin: 0;">
                        <x-icon name="check-circle" :size="18" />
                        <div>Pesanan selesai diterima pada {{ \App\Support\Format::dateTime($order->completed_at) }}.</div>
                    </div>
                @elseif($order->status === 'cancelled')
                    <p class="gb-label-sm" style="margin: 0 0 10px;">Pesanan ini telah dibatalkan.</p>
                    @if($isOpen)
                        <a href="{{ route('groups.show', $group) }}" class="gb-btn gb-btn-primary w-full">Beli Lagi</a>
                    @endif
                @elseif($order->status === 'expired')
                    <div class="gb-alert gb-alert-danger" style="margin: 0;">
                        <x-icon name="x-circle" :size="18" />
                        <div>Tagihan kedaluwarsa karena melewati tenggat 24 jam tanpa bukti pembayaran.</div>
                    </div>
                @endif
            </section>

            @if($order->payments->isNotEmpty())
                <section class="gb-card gb-card-pad">
                    <h2 class="gb-section-title mb-2">Percobaan Bukti Pembayaran</h2>
                    @foreach($order->payments as $pay)
                        <div style="padding: 10px 0; border-bottom: 1px solid #EEF2F8; font-size: 0.84rem;">
                            <div class="flex justify-between items-center">
                                <strong>Percobaan #{{ $pay->attempt_number }} &middot; {{ \App\Support\Format::rupiah($pay->submitted_amount) }}</strong>
                                <span class="gb-badge gb-badge-{{ $pay->status === 'approved' ? 'success' : ($pay->status === 'rejected' ? 'danger' : 'warning') }}">
                                    {{ $pay->status === 'approved' ? 'Disetujui' : ($pay->status === 'rejected' ? 'Ditolak' : 'Diperiksa') }}
                                </span>
                            </div>
                            @if($pay->rejection_reason)
                                <div style="color: #991B1B; margin-top: 4px;">Alasan: {{ $pay->rejection_reason }}</div>
                            @endif
                            <div class="mt-1">
                                <a href="{{ route('media.payment-proof', $pay) }}" target="_blank" rel="noopener">Lihat berkas bukti saya &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif
        </aside>
    </div>
</div>
@endsection
