@extends('layouts.buyer')
@section('title', 'Katalog Grup Beli — GroupBuy')

@section('content')
<div class="gb-container" style="padding: 16px 24px 36px;">
    <div class="flex justify-between items-center flex-wrap gap-2 mb-3">
        <div>
            <h1 class="gb-page-title" style="font-size: 1.65rem;">Katalog Produk</h1>
            <div class="gb-label-sm">
                Temukan produk pilihan dengan diskon grosir kolektif. Filter dan urutan harga mengikuti <strong>harga promo yang sedang berlaku</strong>.
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('catalog') }}" class="gb-card gb-card-pad mb-4" aria-label="Filter katalog">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 12px; align-items: end;">
            <div>
                <label for="fQ" class="gb-label">Cari Produk</label>
                <input id="fQ" type="search" name="q" value="{{ $filters['q'] }}" class="gb-input" placeholder="Ketik nama produk...">
            </div>

            <div>
                <label for="fKat" class="gb-label">Kategori</label>
                <select id="fKat" name="kategori" class="gb-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->name }}" @selected(mb_strtolower($filters['kategori']) === mb_strtolower($cat->name) || $filters['kategori'] === $cat->slug)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="fStatus" class="gb-label">Status Promo</label>
                <select id="fStatus" name="status" class="gb-select">
                    <option value="all" @selected($filters['status'] === 'all')>Semua Status</option>
                    <option value="active" @selected($filters['status'] === 'active')>Sedang Berlangsung</option>
                    <option value="scheduled" @selected($filters['status'] === 'scheduled')>Segera Hadir</option>
                    <option value="closed" @selected($filters['status'] === 'closed')>Berakhir</option>
                </select>
            </div>

            <div>
                <label for="fMin" class="gb-label">Harga Min (Rp)</label>
                <input id="fMin" type="number" min="0" step="1000" name="min_price" value="{{ $filters['min_price'] }}" class="gb-input" placeholder="0">
            </div>

            <div>
                <label for="fMax" class="gb-label">Harga Maks (Rp)</label>
                <input id="fMax" type="number" min="0" step="1000" name="max_price" value="{{ $filters['max_price'] }}" class="gb-input" placeholder="Tanpa batas">
            </div>

            <div>
                <label for="fSort" class="gb-label">Urutkan</label>
                <select id="fSort" name="sort" class="gb-select">
                    <option value="closing_soon" @selected($filters['sort'] === 'closing_soon')>Segera Berakhir</option>
                    <option value="newest" @selected($filters['sort'] === 'newest')>Produk Terbaru</option>
                    <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Harga Termurah</option>
                    <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Harga Tertinggi</option>
                </select>
            </div>
        </div>

        <div class="flex justify-between items-center flex-wrap gap-2 mt-3">
            <span class="gb-label-sm">Menampilkan <strong>{{ $groups->total() }}</strong> produk</span>
            <div class="flex gap-2">
                <a href="{{ route('catalog') }}" class="gb-btn gb-btn-outline gb-btn-sm">Reset Filter</a>
                <button type="submit" class="gb-btn gb-btn-primary gb-btn-sm">
                    <x-icon name="search" :size="15" />
                    <span>Terapkan Filter</span>
                </button>
            </div>
        </div>
    </form>

    @if($groups->isNotEmpty())
        <div class="gb-card">
            <div class="gb-groups-grid">
                @foreach($groups as $group)
                    <x-group-card :group="$group" :viewerOrderMap="$viewerOrderMap" />
                @endforeach
            </div>
            <x-pagination :paginator="$groups" />
        </div>
    @else
        <div class="gb-card gb-empty">
            <div class="gb-empty-icon"><x-icon name="search" :size="24" /></div>
            <h2 style="font-size: 1.15rem; margin-bottom: 6px;">Produk tidak ditemukan</h2>
            <p class="gb-label-sm" style="margin: 0 0 16px;">Ubah kata kunci pencarian, sesuaikan rentang harga, atau reset filter.</p>
            <a href="{{ route('catalog') }}" class="gb-btn gb-btn-primary gb-btn-sm">Reset Filter</a>
        </div>
    @endif
</div>
@endsection
