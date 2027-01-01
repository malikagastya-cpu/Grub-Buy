<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Modul Raiswa: Kelola produk, foto, harga master, stok fisik/cadangan/tersedia, dan arsip oleh admin.
 */
class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $stockFilter = (string) $request->query('stok', '');

        $query = Product::query()
            ->with(['category', 'openBuyGroup'])
            ->withCount('buyGroups');

        if ($q !== '') {
            $query->where('name', 'like', "%{$q}%");
        }

        if ($stockFilter === 'menipis') {
            $query->whereRaw('(CAST(physical_stock AS SIGNED) - CAST(reserved_stock AS SIGNED)) <= 10');
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        return view('admin.products.index', compact('products', 'q', 'stockFilter'));
    }

    public function create(): View|RedirectResponse
    {
        $categories = Category::query()->orderBy('name')->get();

        if ($categories->isEmpty()) {
            return redirect()->route('admin.categories.index')
                ->with('warning', 'Buat minimal satu kategori terlebih dahulu sebelum menambahkan produk.');
        }

        return view('admin.products.form', [
            'product' => null,
            'categories' => $categories,
            'minAllowedStock' => 0,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:1000'],
            'physical_stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'price.min' => 'Harga produk minimal Rp1.000.',
            'physical_stock.min' => 'Stok fisik tidak boleh negatif.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = 'products/' . Str::uuid() . '.' . $request->file('image')->extension();
            $request->file('image')->storeAs('', $imagePath, 'public');
        }

        $baseSlug = Str::slug($validated['name']) ?: 'produk';
        $slug = $baseSlug . '-' . Str::lower(Str::random(5));

        Product::query()->create([
            'category_id' => (int) $validated['category_id'],
            'name' => trim($validated['name']),
            'slug' => $slug,
            'image_path' => $imagePath,
            'description' => trim($validated['description']),
            'price' => (int) $validated['price'],
            'physical_stock' => (int) $validated['physical_stock'],
            'reserved_stock' => 0,
            'status' => 'active',
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $openGroup = $product->openBuyGroup;
        $minAllowedStock = max((int) $product->reserved_stock, (int) ($openGroup?->quota ?? 0));

        return view('admin.products.form', compact('product', 'categories', 'minAllowedStock'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $openGroup = $product->openBuyGroup;
        $minAllowedStock = max((int) $product->reserved_stock, (int) ($openGroup?->quota ?? 0));

        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:1000'],
            'physical_stock' => ['required', 'integer', "min:{$minAllowedStock}"],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'physical_stock.min' => "Stok fisik tidak boleh turun di bawah komitmen kuota grup aktif dan cadangan ({$minAllowedStock} unit).",
        ]);

        if ($request->hasFile('image')) {
            $imagePath = 'products/' . Str::uuid() . '.' . $request->file('image')->extension();
            $request->file('image')->storeAs('', $imagePath, 'public');
            $product->image_path = $imagePath;
        }

        $product->category_id = (int) $validated['category_id'];
        $product->name = trim($validated['name']);
        $product->description = trim($validated['description']);
        $product->price = (int) $validated['price'];
        $product->physical_stock = (int) $validated['physical_stock'];
        $product->save();

        return redirect()->route('admin.products.index')
            ->with('success', 'Data produk berhasil diperbarui. Grup yang sudah berjalan tetap memakai harga dasar saat grup dibuat.');
    }

    public function archive(Product $product): RedirectResponse
    {
        if ($product->status === 'active') {
            if ($product->openBuyGroup()->exists()) {
                return back()->with('error', 'Produk tidak dapat diarsipkan selama masih memiliki grup beli yang belum berakhir.');
            }
            $product->update(['status' => 'archived']);

            return back()->with('success', 'Produk berhasil diarsipkan dengan seluruh riwayat transaksinya tetap terjaga.');
        }

        $product->update(['status' => 'active']);

        return back()->with('success', 'Produk berhasil diaktifkan kembali.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->buyGroups()->exists()) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah memiliki riwayat grup beli. Gunakan fitur Arsipkan setelah grup berakhir.');
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk yang belum memiliki riwayat grup berhasil dihapus.');
    }
}
