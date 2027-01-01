@extends('layouts.admin')
@section('title', ($product ? 'Ubah Produk' : 'Tambah Produk') . ' — Admin GroupBuy')
@section('page_title', $product ? 'Ubah Data Produk' : 'Tambah Produk Baru')
@section('page_subtitle', $product ? $product->name : 'Isi informasi produk, foto, harga dasar, dan stok fisik gudang')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.products.index') }}" class="gb-btn gb-btn-outline gb-btn-xs">
        <x-icon name="arrow-left" :size="14" />
        <span>Kembali ke Daftar Produk</span>
    </a>
</div>

<div class="gb-detail-grid">
    <section class="gb-card gb-card-pad">
        <form method="POST"
              action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if($product)
                @method('PUT')
            @endif

            <div class="gb-form-grid">
                <div class="gb-field">
                    <label for="prodName" class="gb-label">Nama Produk</label>
                    <input id="prodName" type="text" name="name" required maxlength="160"
                           value="{{ old('name', $product?->name) }}"
                           class="gb-input @error('name') is-invalid @enderror"
                           placeholder="Contoh: Ransel Kanvas Komuter 22L">
                    @error('name') <span class="gb-error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="gb-field">
                    <label for="prodCategory" class="gb-label">Kategori</label>
                    <select id="prodCategory" name="category_id" required class="gb-select @error('category_id') is-invalid @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected((int) old('category_id', $product?->category_id) === $cat->id)>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="gb-error-msg">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="gb-form-grid">
                <div class="gb-field">
                    <label for="prodPrice" class="gb-label">Harga Normal / Dasar (Rp)</label>
                    <input id="prodPrice" type="number" name="price" required min="1000" step="1"
                           value="{{ old('price', $product?->price) }}"
                           class="gb-input @error('price') is-invalid @enderror"
                           placeholder="Contoh: 185000">
                    @error('price') <span class="gb-error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="gb-field">
                    <label for="prodStock" class="gb-label">Stok Fisik Gudang (Unit)</label>
                    <input id="prodStock" type="number" name="physical_stock" required min="{{ $minAllowedStock }}" step="1"
                           value="{{ old('physical_stock', $product?->physical_stock ?? 30) }}"
                           class="gb-input @error('physical_stock') is-invalid @enderror">
                    @if($minAllowedStock > 0)
                        <span class="gb-help">Minimal {{ $minAllowedStock }} unit karena ada cadangan atau kuota grup aktif.</span>
                    @endif
                    @error('physical_stock') <span class="gb-error-msg">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="gb-field">
                <label for="prodDesc" class="gb-label">Deskripsi Lengkap Produk</label>
                <textarea id="prodDesc" name="description" required rows="4"
                          class="gb-textarea @error('description') is-invalid @enderror"
                          placeholder="Jelaskan spesifikasi, bahan, ukuran, dan kelengkapan produk">{{ old('description', $product?->description) }}</textarea>
                @error('description') <span class="gb-error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="gb-field">
                <label for="prodImg" class="gb-label">Foto Produk (JPG/PNG, maks. 2 MB)</label>
                <input id="prodImg" type="file" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                       data-preview-target="prodImgPreview"
                       class="gb-input @error('image') is-invalid @enderror" style="padding: 8px;">
                @error('image') <span class="gb-error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="flex gap-2 mt-3">
                <button type="submit" class="gb-btn gb-btn-primary">
                    {{ $product ? 'Simpan Perubahan Produk' : 'Simpan Produk Baru' }}
                </button>
                <a href="{{ route('admin.products.index') }}" class="gb-btn gb-btn-outline">Batal</a>
            </div>
        </form>
    </section>

    <aside class="gb-card gb-card-pad">
        <h2 class="gb-section-title mb-3">Pratinjau Foto &amp; Aturan Stok</h2>
        <div style="border: 1px solid var(--gb-border); border-radius: 12px; padding: 12px; background: #F8FAFC; text-align: center; margin-bottom: 14px;">
            <img id="prodImgPreview"
                 src="{{ $product ? $product->imageUrl() : asset('images/products/placeholder.png') }}"
                 alt="Pratinjau foto produk"
                 style="width: 100%; max-height: 220px; object-fit: contain; border-radius: 8px;">
        </div>

        @if($product)
            <div style="font-size: 0.86rem; display: flex; flex-direction: column; gap: 6px; margin-bottom: 12px;">
                <div class="flex justify-between"><span class="gb-muted">Stok Fisik</span><strong>{{ $product->physical_stock }} unit</strong></div>
                <div class="flex justify-between"><span class="gb-muted">Sedang Dicadangkan</span><strong>{{ $product->reserved_stock }} unit</strong></div>
                <div class="flex justify-between"><span class="gb-muted">Stok Tersedia</span><strong>{{ $product->available_stock }} unit</strong></div>
            </div>
        @endif

        <div class="gb-guide-note">
            <x-icon name="shield-check" :size="18" />
            <div>Perubahan harga master hanya berlaku untuk grup beli baru. Grup beli yang sedang berjalan tetap memakai salinan harga dasar saat grup dibuka.</div>
        </div>
    </aside>
</div>
@endsection
