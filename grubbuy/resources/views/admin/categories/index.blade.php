@extends('layouts.admin')
@section('title', 'Kategori Produk — Admin GroupBuy')
@section('page_title', 'Kategori Produk')
@section('page_subtitle', 'Kelola pengelompokan katalog produk agar mudah ditemukan pembeli')

@section('content')
@php
    $iconOptions = [
        'shirt' => 'Pakaian & Tas',
        'box' => 'Rumah & Kemasan',
        'book' => 'Buku & Alat Tulis',
        'coffee' => 'Makanan & Minuman',
        'laptop' => 'Elektronik & Komputer',
        'tag' => 'Label Umum',
        'grid' => 'Serba-serbi',
    ];
@endphp

<div class="gb-detail-grid">
    <section class="gb-card">
        <div class="gb-card-header">
            <h2 class="gb-section-title">Daftar Kategori ({{ $categories->count() }})</h2>
        </div>

        <div class="gb-table-wrap">
            <table class="gb-table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th class="num-right">Produk</th>
                        <th class="num-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                        <tr>
                            <td>
                                <div class="flex items-center gap-2">
                                    <span class="gb-kpi-icon" style="width:32px;height:32px;"><x-icon :name="$cat->icon ?: 'tag'" :size="16" /></span>
                                    <div>
                                        <div style="font-weight: 700;">{{ $cat->name }}</div>
                                        <div class="gb-label-sm" style="font-size: 0.74rem;">/{{ $cat->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $cat->description ?: '-' }}</td>
                            <td class="num-right">{{ $cat->products_count }}</td>
                            <td class="num-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.categories.index', ['edit' => $cat->id]) }}" class="gb-btn gb-btn-outline gb-btn-xs">
                                        <x-icon name="edit" :size="13" />
                                        <span>Ubah</span>
                                    </a>
                                    @if($cat->products_count === 0)
                                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}"
                                              data-confirm="Hapus kategori {{ $cat->name }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="gb-btn gb-btn-danger gb-btn-xs" aria-label="Hapus kategori {{ $cat->name }}">
                                                <x-icon name="trash" :size="13" />
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="gb-empty">Belum ada kategori produk. Tambahkan kategori pertama di samping.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <aside class="gb-card gb-card-pad">
        <div class="flex justify-between items-center mb-3">
            <h2 class="gb-section-title">{{ $editing ? 'Ubah Kategori' : 'Tambah Kategori Baru' }}</h2>
            @if($editing)
                <a href="{{ route('admin.categories.index') }}" class="gb-btn gb-btn-outline gb-btn-xs">Batal</a>
            @endif
        </div>

        <form method="POST" action="{{ $editing ? route('admin.categories.update', $editing) : route('admin.categories.store') }}">
            @csrf
            @if($editing)
                @method('PUT')
            @endif

            <div class="gb-field">
                <label for="catName" class="gb-label">Nama Kategori</label>
                <input id="catName" type="text" name="name" required maxlength="100"
                       value="{{ old('name', $editing?->name) }}"
                       class="gb-input @error('name') is-invalid @enderror"
                       placeholder="Contoh: Alat Tulis">
                @error('name') <span class="gb-error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="gb-field">
                <label for="catIcon" class="gb-label">Ikon Kategori</label>
                <select id="catIcon" name="icon" required class="gb-select @error('icon') is-invalid @enderror">
                    @foreach($iconOptions as $iconKey => $iconLabel)
                        <option value="{{ $iconKey }}" @selected(old('icon', $editing?->icon ?? 'tag') === $iconKey)>{{ $iconLabel }}</option>
                    @endforeach
                </select>
                @error('icon') <span class="gb-error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="gb-field">
                <label for="catDesc" class="gb-label">Deskripsi Singkat (Opsional)</label>
                <textarea id="catDesc" name="description" maxlength="255"
                          class="gb-textarea @error('description') is-invalid @enderror"
                          placeholder="Penjelasan singkat produk dalam kategori ini">{{ old('description', $editing?->description) }}</textarea>
                @error('description') <span class="gb-error-msg">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="gb-btn gb-btn-primary w-full">
                {{ $editing ? 'Simpan Perubahan' : 'Tambahkan Kategori' }}
            </button>
        </form>
    </aside>
</div>
@endsection
