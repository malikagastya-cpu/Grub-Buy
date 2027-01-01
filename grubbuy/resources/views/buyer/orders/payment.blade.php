@extends('layouts.buyer')
@section('title', 'Pembayaran Invoice ' . $order->order_number . ' — GroupBuy')

@section('content')
@php
    $latestRejected = $order->payments->firstWhere('status', 'rejected');
    $hasPending = $order->status === 'payment_review' || $order->payments->contains('status', 'pending');
@endphp

<div class="gb-container" style="padding: 20px 24px 44px; max-width: 840px;">
    <div class="mb-3">
        <a href="{{ route('buyer.orders.show', $order) }}" class="gb-btn gb-btn-outline gb-btn-xs">
            <x-icon name="arrow-left" :size="14" />
            <span>Kembali ke Detail Invoice</span>
        </a>
    </div>

    <div class="gb-card gb-card-pad">
        <h1 class="gb-page-title" style="font-size: 1.5rem; margin-bottom: 4px;">Pembayaran Invoice {{ $order->order_number }}</h1>
        <p class="gb-label-sm mb-3">
            Simulasi pembayaran tugas kuliah &mdash; tidak ada transfer uang sungguhan. Unggah gambar bukti simulasi sesuai total tagihan yang terkunci.
        </p>

        @if($latestRejected && $order->status === 'awaiting_payment')
            <div class="gb-alert gb-alert-danger">
                <x-icon name="x-circle" :size="18" />
                <div>
                    <strong>Bukti sebelumnya ditolak admin:</strong> {{ $latestRejected->rejection_reason }}<br>
                    Pastikan nominal yang diinput sama persis dengan total akhir (<strong>{{ \App\Support\Format::rupiah($order->total_amount) }}</strong>) dan unggah berkas JPG/PNG yang jelas sebelum <strong>{{ \App\Support\Format::dateTime($order->payment_due_at) }}</strong>.
                </div>
            </div>
        @endif

        <div style="background: #F8FAFC; border: 1px solid var(--gb-border); border-radius: 12px; padding: 16px; margin-bottom: 18px; font-size: 0.92rem;">
            <div class="flex justify-between mb-1">
                <span class="gb-muted">Produk</span>
                <strong>{{ $order->product_name_snapshot }}</strong>
            </div>
            <div class="flex justify-between mb-1">
                <span class="gb-muted">Harga normal satuan</span>
                <span class="tabular">{{ \App\Support\Format::rupiah($order->base_unit_price) }}</span>
            </div>
            <div class="flex justify-between mb-1">
                <span class="gb-muted">Harga promo final ({{ $order->final_discount_percent }}%)</span>
                <span class="tabular">{{ \App\Support\Format::rupiah($order->final_unit_price) }} / unit</span>
            </div>
            <div class="flex justify-between mb-1">
                <span class="gb-muted">Jumlah pembelian</span>
                <strong>{{ $order->quantity }} unit</strong>
            </div>
            <div class="flex justify-between mb-2">
                <span class="gb-muted">Total kamu hemat</span>
                <strong style="color: #166534;" class="tabular">{{ \App\Support\Format::rupiah($order->savingsAmount()) }}</strong>
            </div>
            <div class="flex justify-between" style="padding-top: 10px; border-top: 1px solid var(--gb-border); font-size: 1.1rem;">
                <strong>Total Tagihan</strong>
                <strong style="color: var(--gb-blue);" class="tabular">{{ \App\Support\Format::rupiah($order->total_amount) }}</strong>
            </div>
            <div class="flex justify-between mt-2" style="font-size: 0.82rem;">
                <span class="gb-muted">Batas waktu pembayaran</span>
                <strong style="color: #92400E;">{{ \App\Support\Format::dateTime($order->payment_due_at) }}</strong>
            </div>
        </div>

        @if($hasPending)
            <div class="gb-alert gb-alert-info">
                <x-icon name="clock" :size="18" />
                <div>Bukti pembayaran Anda sudah diterima dan sedang menunggu keputusan admin. Anda tidak perlu mengirim bukti kedua.</div>
            </div>
        @elseif($order->status === 'awaiting_payment')
            <div class="gb-guide-note mb-3">
                <x-icon name="info" :size="18" />
                <div>
                    <strong>Petunjuk Simulasi:</strong> Rekening simulasi BCA 1234567890 a.n. Escrow Akademik GroupBuy. Isi nominal tepat <strong>{{ $order->total_amount }}</strong> dan pilih berkas tangkapan layar/foto JPG atau PNG (maksimal 2 MB). Berkas disimpan secara privat.
                </div>
            </div>

            <form method="POST" action="{{ route('buyer.orders.payment.submit', $order) }}" enctype="multipart/form-data">
                @csrf

                <div class="gb-form-grid">
                    <div class="gb-field">
                        <label for="payAmount" class="gb-label">Nominal Pembayaran (Rupiah Bulat)</label>
                        <input id="payAmount" type="number" name="submitted_amount" required
                               value="{{ old('submitted_amount', $order->total_amount) }}"
                               class="gb-input @error('submitted_amount') is-invalid @enderror">
                        @error('submitted_amount') <span class="gb-error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="gb-field">
                        <label for="payNote" class="gb-label">Catatan / Nama Pengirim Simulasi</label>
                        <input id="payNote" type="text" name="sender_note"
                               value="{{ old('sender_note', auth()->user()->name) }}"
                               class="gb-input @error('sender_note') is-invalid @enderror"
                               placeholder="Contoh: Transfer a.n. Budi">
                        @error('sender_note') <span class="gb-error-msg">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="gb-field">
                    <label for="proofFile" class="gb-label">Berkas Bukti Pembayaran (JPG atau PNG, maks. 2 MB)</label>
                    <input id="proofFile" type="file" name="proof_file" required accept="image/jpeg,image/png"
                           data-preview-target="proofImgPreview"
                           class="gb-input @error('proof_file') is-invalid @enderror">
                    @error('proof_file') <span class="gb-error-msg">{{ $message }}</span> @enderror
                    <img id="proofImgPreview" src="" alt="Pratinjau bukti" style="display:none;margin-top:10px;max-height:180px;border-radius:10px;border:1px solid var(--gb-border);">
                </div>

                <button type="submit" class="gb-btn gb-btn-primary">
                    <x-icon name="upload" :size="17" />
                    <span>Konfirmasi &amp; Kirim Bukti Bayar</span>
                </button>
            </form>
        @else
            <div class="gb-alert gb-alert-info">
                Status pesanan saat ini: <strong>{{ \App\Support\Format::orderStatusMeta($order->status)['label'] }}</strong>.
            </div>
        @endif
    </div>
</div>
@endsection
