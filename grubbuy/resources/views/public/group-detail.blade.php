@extends('layouts.buyer')
@section('title', $product->name . ' — GroupBuy')

@section('content')
@php
    $now = now('Asia/Jakarta');
    $isOpen = $buyGroup->isOpenAtServerClock($now);
    $isScheduled = $buyGroup->status === 'scheduled' && $now->lessThan($buyGroup->starts_at);
    $isClosed = $buyGroup->status === 'closed' || $now->greaterThanOrEqualTo($buyGroup->ends_at);
    $hasActiveOrder = $viewerOrder && $viewerOrder->status === 'joined';
    $sim = $summary['simulation'];
@endphp

<div class="gb-container" style="padding: 12px 24px 40px;">
    <div class="mb-3">
        <a href="{{ route('catalog') }}" class="gb-btn gb-btn-outline gb-btn-xs">
            <x-icon name="arrow-left" :size="14" />
            <span>Kembali ke Katalog</span>
        </a>
    </div>

    <div class="gb-detail-grid">
        {{-- Kolom Kiri: Foto Produk, Identitas Toko, Deskripsi, dan Tabel Tingkat Diskon --}}
        <div style="display: flex; flex-direction: column; gap: 16px;">
            <section class="gb-card gb-card-pad">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; align-items: start;">
                    <div style="background:#F1F5F9;border:1px solid var(--gb-border);border-radius:14px;padding:12px;display:flex;align-items:center;justify-content:center;">
                        <img src="{{ $product->imageUrl() }}" alt="Foto {{ $product->name }}" style="width:100%;max-height:240px;object-fit:contain;">
                    </div>

                    <div>
                        <div class="flex items-center gap-2 flex-wrap mb-2">
                            <x-status-badge type="group" :status="$isClosed ? 'closed' : ($isScheduled ? 'scheduled' : $buyGroup->status)" :isFull="$summary['is_full']" />
                            <span class="gb-badge gb-badge-primary">
                                <x-icon name="target" :size="14" />
                                <span>Dasar Hitung: {{ $buyGroup->basisLabel() }}</span>
                            </span>
                        </div>

                        <h1 class="gb-page-title" style="font-size: 1.55rem; margin-bottom: 8px;">{{ $product->name }}</h1>

                        <div class="flex items-center gap-2 flex-wrap mb-3">
                            <x-icon :name="$product->category?->icon ?: 'tag'" :size="16" class="gb-verified-icon" />
                            <span class="gb-label-sm" style="font-weight: 600;">Kategori: {{ $product->category?->name }}</span>
                        </div>

                        <p style="margin: 0 0 12px; color: var(--gb-muted); font-size: 0.94rem;">
                            {{ $product->description }}
                        </p>

                        <div style="display:grid;grid-template-columns:repeat(3, 1fr);gap:10px;padding:10px 12px;background:#F8FAFC;border:1px solid var(--gb-border);border-radius:10px;font-size:0.84rem;">
                            <div>
                                <div class="gb-muted">Pembeli</div>
                                <strong>{{ $summary['participants_count'] }} orang</strong>
                            </div>
                            <div>
                                <div class="gb-muted">Terjual</div>
                                <strong>{{ $summary['units_ordered'] }} / {{ $summary['quota'] }} unit</strong>
                            </div>
                            <div>
                                <div class="gb-muted">Sisa Stok Promo</div>
                                <strong>{{ $summary['remaining_quota'] > 0 ? $summary['remaining_quota'] . ' unit' : 'Sold Out' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Tabel Tingkat Diskon --}}
            <section class="gb-card" aria-label="Tingkat diskon grup">
                <div class="gb-card-header">
                    <div>
                        <h2 class="gb-section-title">Harga Grosir Bertingkat</h2>
                        <div class="gb-label-sm" style="font-size: 0.8rem;">
                            Dihitung berdasarkan <strong>{{ strtolower($buyGroup->basisLabel()) }}</strong>. Hanya satu tingkat tertinggi yang terpenuhi yang digunakan.
                        </div>
                    </div>
                </div>
                <div class="gb-table-wrap">
                    <table class="gb-table">
                        <thead>
                            <tr>
                                <th>Jumlah Pembelian</th>
                                <th>Potongan</th>
                                <th class="num-right">Harga Satuan</th>
                                <th>Status Promo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="{{ $summary['discount_percent'] === 0 ? 'gb-tier-row-active' : '' }}">
                                <td>Sebelum tingkat 1</td>
                                <td>0% (Harga Normal)</td>
                                <td class="num-right">{{ \App\Support\Format::rupiah($summary['base_price']) }}</td>
                                <td>
                                    @if($summary['discount_percent'] === 0)
                                        <span class="gb-badge gb-badge-primary">Harga aktif saat ini</span>
                                    @else
                                        <span class="gb-muted">Terlampaui</span>
                                    @endif
                                </td>
                            </tr>
                            @foreach($summary['tiers'] as $tier)
                                @php
                                    $isActiveRow = $summary['active_tier'] && $summary['active_tier']->id === $tier->id;
                                    $tierPrice = app(\App\Services\PricingService::class)->unitPriceForDiscount($summary['base_price'], $tier->discount_percent);
                                @endphp
                                <tr class="{{ $isActiveRow ? 'gb-tier-row-active' : '' }}">
                                    <td>&ge; {{ $tier->min_threshold }} {{ $summary['basis_noun'] }}</td>
                                    <td>Hemat {{ $tier->discount_percent }}%</td>
                                    <td class="num-right">{{ \App\Support\Format::rupiah($tierPrice) }}</td>
                                    <td>
                                        @if($isActiveRow)
                                            <span class="gb-badge gb-badge-primary">Harga aktif saat ini</span>
                                        @elseif($summary['metric_count'] >= $tier->min_threshold)
                                            <span class="gb-muted">Terlampaui</span>
                                        @else
                                            <span class="gb-muted">{{ $tier->min_threshold - $summary['metric_count'] }} {{ $summary['basis_noun'] }} lagi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        {{-- Kolom Kanan: Panel Harga, Hitung Mundur WIB, dan Formulir Pemesanan --}}
        <aside id="groupEstimator"
               class="gb-card gb-card-pad"
               data-base-price="{{ $summary['base_price'] }}"
               data-basis="{{ $buyGroup->discount_basis }}"
               data-current-units="{{ $summary['units_ordered'] }}"
               data-current-participants="{{ $summary['participants_count'] }}"
               data-viewer-qty="{{ $hasActiveOrder ? $viewerOrder->quantity : 0 }}"
               data-viewer-active="{{ $hasActiveOrder ? '1' : '0' }}"
               data-tiers='@json($tiersJson)'>

            <div class="mb-3" style="padding-bottom: 12px; border-bottom: 1px solid var(--gb-border);">
                <div class="gb-label-sm">
                    Harga normal:
                    <span class="{{ $summary['discount_percent'] > 0 ? 'gb-strike' : '' }}">
                        {{ \App\Support\Format::rupiah($summary['base_price']) }}
                    </span>
                </div>
                <div class="flex items-center justify-between flex-wrap gap-2 mt-1">
                    <div>
                        <span class="gb-label-sm" style="display:block;font-size:0.76rem;">
                            {{ $isClosed ? 'Harga Final Terkunci' : 'Harga Promo Saat Ini' }}
                        </span>
                        <span style="font-size: 1.5rem; font-weight: 800; color: var(--gb-blue);" class="tabular">
                            {{ \App\Support\Format::rupiah($summary['unit_price']) }}
                        </span>
                    </div>
                    <span class="gb-badge {{ $summary['discount_percent'] > 0 ? 'gb-badge-success' : 'gb-badge-neutral' }}">
                        {{ $summary['discount_percent'] > 0 ? '-' . $summary['discount_percent'] . '%' : 'Harga Normal' }}
                    </span>
                </div>

                <div class="mt-3">
                    <div class="gb-quota-meta">
                        <span>{{ $summary['units_ordered'] }}/{{ $summary['quota'] }} terjual ({{ $summary['participants_count'] }} pembeli)</span>
                        <span>{{ $summary['progress_display'] }}%</span>
                    </div>
                    <div class="gb-progress-track">
                        <div class="gb-progress-fill" style="width: {{ min(100, $summary['progress_percent']) }}%;"></div>
                    </div>
                    <div class="gb-label-sm" style="font-size: 0.8rem;">
                        @if($isClosed)
                            Promo berakhir pada {{ \App\Support\Format::dateTime($buyGroup->closed_at ?? $buyGroup->ends_at) }}
                        @elseif($summary['next_tier'])
                            @if($summary['next_tier_unreachable'])
                                <span style="color:#B45309;font-weight:600;">Peringatan: Sisa stok promo ({{ $summary['remaining_quota'] }} unit) tidak mencukupi untuk menambah {{ $summary['needed_for_next'] }} pembeli baru menuju diskon {{ $summary['next_tier']->discount_percent }}%.</span>
                            @else
                                <strong>{{ $summary['needed_for_next'] }} {{ $summary['basis_noun'] }} lagi</strong> &rarr; <strong>Hemat {{ $summary['next_tier']->discount_percent }}%</strong>
                            @endif
                        @else
                            <span style="color:#166534;font-weight:700;">Diskon maksimal -{{ $summary['discount_percent'] }}% aktif!</span>
                        @endif
                    </div>
                </div>

                <div class="mt-3" style="padding:10px 12px;background:#F8FAFC;border-radius:10px;border:1px solid var(--gb-border);font-size:0.82rem;">
                    <div class="flex justify-between">
                        <span class="gb-muted">Mulai Promo</span>
                        <strong>{{ \App\Support\Format::dateTime($buyGroup->starts_at) }}</strong>
                    </div>
                    <div class="flex justify-between mt-1">
                        <span class="gb-muted">Berakhir</span>
                        <strong>{{ \App\Support\Format::dateTime($buyGroup->ends_at) }}</strong>
                    </div>
                    @if($isOpen)
                        <div class="flex justify-between mt-1">
                            <span class="gb-muted">Sisa Waktu</span>
                            <strong style="color:var(--gb-blue);"
                                    data-countdown-end="{{ $buyGroup->ends_at->timestamp }}"
                                    data-server-now="{{ $now->timestamp }}">
                                {{ $buyGroup->ends_at->diffForHumans() }}
                            </strong>
                        </div>
                    @endif
                </div>
            </div>

            @if($isClosed)
                <div class="gb-alert gb-alert-info">
                    <x-icon name="lock" :size="18" />
                    <div>Periode promo produk ini telah berakhir. Pemesanan baru, perubahan jumlah, dan pembatalan sudah ditutup.</div>
                </div>
                @if($viewerOrder && $viewerOrder->status !== 'cancelled')
                    <a href="{{ route('buyer.orders.show', $viewerOrder) }}" class="gb-btn gb-btn-primary w-full">
                        Lihat Invoice &amp; Pesanan Saya
                    </a>
                @endif
            @elseif($isScheduled)
                <div class="gb-alert gb-alert-warning">
                    <x-icon name="calendar" :size="18" />
                    <div>Produk ini segera hadir dan dapat dibeli mulai <strong>{{ \App\Support\Format::dateTime($buyGroup->starts_at) }}</strong>.</div>
                </div>
            @elseif($isAdmin)
                <div class="gb-alert gb-alert-warning">
                    <x-icon name="shield-check" :size="18" />
                    <div>Anda sedang masuk sebagai Administrator pengelola toko. Gunakan akun pembeli untuk melakukan pemesanan.</div>
                </div>
                <a href="{{ route('admin.groups.show', $buyGroup) }}" class="gb-btn gb-btn-outline w-full">Kelola Grup di Panel Admin</a>
            @elseif(! auth()->check())
                <div class="gb-guide-note mb-3">
                    <x-icon name="info" :size="18" />
                    <div>Silakan masuk terlebih dahulu untuk membeli produk ini. Anda akan dikembalikan ke halaman ini setelah masuk.</div>
                </div>
                <a href="{{ route('login', ['redirect' => '/grup-beli/' . $buyGroup->id]) }}" class="gb-btn gb-btn-primary w-full">
                    Masuk untuk Membeli
                </a>
            @elseif(($summary['is_full'] || $product->available_stock <= 0) && ! $hasActiveOrder)
                <div class="gb-alert gb-alert-warning">
                    <x-icon name="lock" :size="18" />
                    <div>Stok promo produk ini sudah habis (Sold Out).</div>
                </div>
                <span class="gb-btn w-full is-disabled" aria-disabled="true">Sold Out</span>
            @else
                @php
                    $user = auth()->user();
                    $maxOrderable = $summary['remaining_quota'] + ($hasActiveOrder ? $viewerOrder->quantity : 0);
                    $maxStock = $product->available_stock + ($hasActiveOrder ? $viewerOrder->quantity : 0);
                    $maxInput = max(1, min($maxOrderable, $maxStock));
                @endphp

                @if($hasActiveOrder)
                    <div class="gb-alert gb-alert-success">
                        <x-icon name="check-circle" :size="18" />
                        <div>Pesanan kamu tercatat sebanyak <strong>{{ $viewerOrder->quantity }} unit</strong> (No. Invoice: <strong>{{ $viewerOrder->order_number }}</strong>). Jumlah masih dapat diubah atau dibatalkan sebelum promo berakhir.</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('buyer.groups.join', $buyGroup) }}">
                    @csrf

                    <div class="gb-field">
                        <label for="orderQuantityInput" class="gb-label">Jumlah Pembelian (maks. {{ $maxInput }} unit)</label>
                        <input id="orderQuantityInput" type="number" name="quantity" min="1" max="{{ $maxInput }}"
                               value="{{ old('quantity', $defaultQty) }}" required
                               class="gb-input @error('quantity') is-invalid @enderror">
                        @error('quantity') <span class="gb-error-msg">{{ $message }}</span> @enderror
                    </div>

                    @if($sim)
                        <div style="background:var(--gb-blue-soft);border:1px solid var(--gb-blue-border);border-radius:10px;padding:12px;margin-bottom:14px;font-size:0.85rem;">
                            <div style="font-weight:700;color:var(--gb-navy);margin-bottom:6px;">Simulasi Harga Pesananmu</div>
                            <div class="flex justify-between">
                                <span class="gb-muted">Harga satuan</span>
                                <strong id="estAfterUnit">{{ \App\Support\Format::rupiah($sim['unit_price']) }} / unit</strong>
                            </div>
                            <div class="flex justify-between mt-1">
                                <span class="gb-muted">Potongan harga</span>
                                <strong id="estAfterDisc" style="color:var(--gb-blue);">{{ $sim['discount_percent'] > 0 ? 'Hemat ' . $sim['discount_percent'] . '%' : 'Harga Normal' }}</strong>
                            </div>
                            <div class="flex justify-between mt-1">
                                <span class="gb-muted">Kamu hemat</span>
                                <strong id="estAfterSavings" style="color:#166534;">{{ \App\Support\Format::rupiah($sim['savings_total']) }}</strong>
                            </div>
                            <div class="flex justify-between mt-2" style="padding-top:6px;border-top:1px solid var(--gb-blue-border);font-size:0.95rem;">
                                <strong>Estimasi Subtotal</strong>
                                <strong id="estAfterTotal" style="color:var(--gb-blue);">{{ \App\Support\Format::rupiah($sim['total_price']) }}</strong>
                            </div>
                        </div>
                    @endif

                    <div class="gb-field">
                        <label for="recName" class="gb-label">Nama Penerima</label>
                        <input id="recName" type="text" name="recipient_name" required
                               value="{{ old('recipient_name', $hasActiveOrder ? $viewerOrder->recipient_name : $user->name) }}"
                               class="gb-input @error('recipient_name') is-invalid @enderror">
                        @error('recipient_name') <span class="gb-error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="gb-field">
                        <label for="recPhone" class="gb-label">Nomor Telepon Penerima</label>
                        <input id="recPhone" type="text" name="recipient_phone" required
                               value="{{ old('recipient_phone', $hasActiveOrder ? $viewerOrder->recipient_phone : $user->phone) }}"
                               class="gb-input @error('recipient_phone') is-invalid @enderror">
                        @error('recipient_phone') <span class="gb-error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="gb-field">
                        <label for="recAddr" class="gb-label">Alamat Pengiriman Pesanan Ini</label>
                        <textarea id="recAddr" name="shipping_address" required
                                  class="gb-textarea @error('shipping_address') is-invalid @enderror">{{ old('shipping_address', $hasActiveOrder ? $viewerOrder->shipping_address : $user->address) }}</textarea>
                        @error('shipping_address') <span class="gb-error-msg">{{ $message }}</span> @enderror
                    </div>

                    <div class="gb-guide-note mb-3">
                        <x-icon name="alert-circle" :size="17" />
                        <div>Bayar setelah periode promo berakhir sesuai diskon tertinggi yang tercapai bersama.</div>
                    </div>

                    <button type="submit" class="gb-btn gb-btn-primary w-full">
                        {{ $hasActiveOrder ? 'Perbarui Pesanan' : 'Beli Sekarang' }}
                    </button>
                </form>

                @if($hasActiveOrder)
                    <form method="POST" action="{{ route('buyer.orders.cancel', $viewerOrder) }}" class="mt-2"
                          data-confirm="Batalkan pesanan Anda pada promo ini? Cadangan stok Anda akan dilepaskan.">
                        @csrf
                        <button type="submit" class="gb-btn gb-btn-danger-outline w-full">
                            Batalkan Pesanan
                        </button>
                    </form>
                @endif
            @endif
        </aside>
    </div>
</div>
@endsection
