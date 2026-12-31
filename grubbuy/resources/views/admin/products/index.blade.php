@extends('layouts.admin')
@section('title', 'Produk & Stok — Admin GroupBuy')
@section('page_title', 'Produk & Stok')
@section('page_subtitle', 'Kelola master produk, harga dasar, stok fisik, dan stok cadangan grup beli')

@section('topbar_actions')
    <a href="{{ route('admin.products.create') }}" class="gb-btn gb-btn-outline gb-btn-sm">
        <x-icon name="plus" :size="15" />
        <span>Tambah Produk</span>
    </a>
@endsection

@section('content')
<div class="gb-card">
    <div class="gb-card-header">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex gap-2 flex-wrap">
            <input type="search" name="q" value="{{ $q }}" class="gb-input" style="min-height:38px;width:250px;" placeholder="Cari nama produk...">
            <select name="stok" class="gb-select" style="min-height:38px;width:190px;">
                <option value="" @selected($stockFilter === '')>Semua Kondisi Stok</option>
                <option value="menipis" @selected($stockFilter === 'menipis')>Stok Tersedia &le; 10</option>
            </select>
            <button type="submit" class="gb-btn gb-btn-primary gb-btn-sm">Saring</button>
        </form>

        <a href="{{ route('admin.products.create') }}" class="gb-btn gb-btn-primary gb-btn-sm">
            <x-icon name="plus" :size="15" />
            <span>Tambah Produk Baru</span>
        </a>
    </div>

    <div class="gb-table-wrap">
        <table class="gb-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th class="num-right">Harga Master</th>
                    <th class="num-right">Stok Fisik</th>
                    <th class="num-right">Dicadangkan</th>
                    <th class="num-right">Tersedia</th>
                    <th>Status</th>
                    <th class="num-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $prod)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2">
                                <img src="{{ $prod->imageUrl() }}" alt="{{ $prod->name }}"
                                     style="width:46px;height:46px;object-fit:cover;border-radius:8px;border:1px solid var(--gb-border);background:#F8FAFC;flex-shrink:0;">
                                <div>
                                    <div style="font-weight: 700;">{{ $prod->name }}</div>
                                    <div class="gb-label-sm" style="font-size: 0.74rem;">
                                        @if($prod->openBuyGroup)
                                            <a href="{{ route('admin.groups.show', $prod->openBuyGroup) }}" style="color:var(--gb-blue);font-weight:600;">
                                                Grup berjalan (#{{ $prod->openBuyGroup->id }})
                                            </a>
                                        @else
                                            {{ $prod->buy_groups_count }} riwayat grup
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $prod->category?->name ?? '-' }}</td>
                        <td class="num-right" style="white-space: nowrap;"><strong>{{ \App\Support\Format::rupiah($prod->price) }}</strong></td>
                        <td class="num-right">{{ $prod->physical_stock }}</td>
                        <td class="num-right">{{ $prod->reserved_stock }}</td>
                        <td class="num-right">
                            <strong style="color: {{ $prod->available_stock <= 10 ? '#B45309' : '#166534' }};">
                                {{ $prod->available_stock }}
                            </strong>
                        </td>
                        <td>
                            @if($prod->status === 'active')
                                <x-status-badge type="custom" label="Aktif" tone="success" icon="check-circle" />
                            @else
                                <x-status-badge type="custom" label="Diarsipkan" tone="neutral" icon="slash" />
                            @endif
                        </td>
                        <td class="num-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.products.edit', $prod) }}" class="gb-btn gb-btn-outline gb-btn-xs">Ubah</a>

                                @if(!$prod->openBuyGroup)
                                    <form method="POST" action="{{ route('admin.products.archive', $prod) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="gb-btn gb-btn-outline gb-btn-xs">
                                            {{ $prod->status === 'active' ? 'Arsipkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif

                                @if($prod->buy_groups_count === 0)
                                    <form method="POST" action="{{ route('admin.products.destroy', $prod) }}"
                                          data-confirm="Hapus permanen produk {{ $prod->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="gb-btn gb-btn-danger gb-btn-xs" aria-label="Hapus produk {{ $prod->name }}">
                                            <x-icon name="trash" :size="13" />
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="gb-empty">Belum ada produk yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-pagination :paginator="$products" />
</div>
@endsection