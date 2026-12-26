@props([
    'group',
    'viewerOrderMap' => [],
])

@php
    /** @var \App\Models\BuyGroup $group */
    $pricing = app(\App\Services\PricingService::class);
    $product = $group->product;
    $category = $product?->category;
    $summary = $pricing->summarizeGroup($group);
    $viewerOrder = $viewerOrderMap[$group->id] ?? null;
    $hasJoined = $viewerOrder && $viewerOrder->status !== 'cancelled';
    $isScheduled = $group->status === 'scheduled' || now('Asia/Jakarta')->lessThan($group->starts_at);
    $isClosed = in_array($group->status, ['closed', 'cancelled'], true) || now('Asia/Jakarta')->greaterThanOrEqualTo($group->ends_at);
@endphp

<article class="gb-hcard">
    <div class="gb-hcard-top">
        <a href="{{ route('groups.show', $group) }}" class="gb-hcard-thumb-wrap" aria-label="Lihat detail {{ $product?->name }}">
            <span class="gb-basis-tag">{{ $group->isParticipantBasis() ? 'Peserta' : 'Unit' }}</span>
            <img src="{{ $product?->imageUrl() }}" alt="Foto {{ $product?->name }}" loading="lazy">
        </a>

        <div>
            <h3 class="gb-hcard-title">
                <a href="{{ route('groups.show', $group) }}">{{ $product?->name }}</a>
            </h3>

            @if($category)
                <div class="gb-hcard-store">
                    <x-icon :name="$category->icon ?: 'tag'" :size="13" />
                    <span>{{ $category->name }}</span>
                </div>
            @endif

            <div class="gb-price-normal-line">
                @if($summary['discount_percent'] > 0)
                    <span class="gb-strike">{{ \App\Support\Format::rupiah($summary['base_price']) }}</span>
                @else
                    Harga normal {{ \App\Support\Format::rupiah($summary['base_price']) }}
                @endif
            </div>

            <div class="gb-price-highlight">
                <span class="gb-price-highlight-lbl">
                    {{ $group->status === 'closed' ? 'Harga Final' : 'Harga Promo' }}
                </span>
                <div class="gb-price-highlight-val">
                    <span class="gb-price-group">{{ \App\Support\Format::rupiah($summary['unit_price']) }}</span>
                    @if($summary['discount_percent'] > 0)
                        <span class="gb-disc-tag">-{{ $summary['discount_percent'] }}%</span>
                    @else
                        <span class="gb-label-sm" style="font-size: 0.74rem;">Harga Normal</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="gb-quota-meta">
            <span>{{ $summary['units_ordered'] }}/{{ $summary['quota'] }} terjual</span>
            <span>{{ $summary['progress_display'] }}%</span>
        </div>

        <div class="gb-progress-track" role="progressbar" aria-valuenow="{{ (int) round($summary['progress_percent']) }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres kuota {{ $product?->name }}">
            <div class="gb-progress-fill {{ $summary['discount_percent'] >= 20 || $group->status === 'closed' ? 'is-complete' : '' }}" style="width: {{ min(100, $summary['progress_percent']) }}%;"></div>
        </div>

        <div class="gb-next-target">
            @if($group->isParticipantBasis())
                <span>{{ $summary['participants_count'] }} pembeli &middot; </span>
            @endif

            @if($group->status === 'closed')
                <strong>Terjual {{ $summary['units_ordered'] }} unit</strong> ({{ $summary['participants_count'] }} pembeli) &middot; Hemat {{ $summary['discount_percent'] }}%
            @elseif($summary['next_tier'])
                @if($summary['next_tier_unreachable'])
                    <span style="color: #B45309;">Sisa stok promo tidak cukup untuk diskon {{ $summary['next_tier']->discount_percent }}%</span>
                @else
                    <strong>{{ $summary['needed_for_next'] }} {{ $summary['basis_noun'] }} lagi</strong> &rarr; <strong>Hemat {{ $summary['next_tier']->discount_percent }}%</strong>
                @endif
            @else
                <span style="color: #166534; font-weight: 600;">Diskon maksimal -{{ $summary['discount_percent'] }}% aktif!</span>
            @endif
        </div>
    </div>

    <div class="gb-hcard-footer">
        <div class="gb-closing-text">
            <x-icon name="clock" :size="14" />
            @if($group->status === 'closed')
                <span>Berakhir {{ \App\Support\Format::date($group->closed_at ?? $group->ends_at) }}</span>
            @elseif($isScheduled)
                <span>{{ \App\Support\Format::openingLabel($group->starts_at) }}</span>
            @else
                <span>{{ \App\Support\Format::closingLabel($group->ends_at) }}</span>
            @endif
        </div>

        @if($hasJoined)
            <a href="{{ route('buyer.orders.show', $viewerOrder) }}" class="gb-btn gb-btn-outline gb-btn-sm">
                Pesanan Saya
            </a>
        @elseif($group->status === 'closed' || $isClosed)
            <a href="{{ route('groups.show', $group) }}" class="gb-btn gb-btn-outline gb-btn-sm">
                Lihat Detail
            </a>
        @elseif($isScheduled)
            <a href="{{ route('groups.show', $group) }}" class="gb-btn gb-btn-outline gb-btn-sm">
                Segera Hadir
            </a>
        @elseif($summary['is_full'] || ($product && $product->available_stock <= 0))
            <span class="gb-btn gb-btn-sm is-disabled" aria-disabled="true">
                Sold Out
            </span>
        @else
            <a href="{{ route('groups.show', $group) }}" class="gb-btn gb-btn-primary gb-btn-sm">
                Beli
            </a>
        @endif
    </div>
</article>
