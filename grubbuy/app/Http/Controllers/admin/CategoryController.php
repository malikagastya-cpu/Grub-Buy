<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Modul Raiswa: Kelola kategori produk oleh administrator.
 */
class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        $editing = null;
        if ($editId = $request->query('edit')) {
            $editing = Category::query()->find($editId);
        }

        return view('admin.categories.index', compact('categories', 'editing'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'icon' => ['required', 'string', Rule::in(['laptop', 'shirt', 'box', 'coffee', 'book', 'tag', 'grid'])],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori ini sudah terdaftar.',
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'kategori';
        $slug = $baseSlug;
        $i = 2;
        while (Category::query()->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$i}";
            $i++;
        }

        Category::query()->create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'icon' => $validated['icon'],
            'description' => $validated['description'] ? trim($validated['description']) : null,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori produk berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($category->id)],
            'icon' => ['required', 'string', Rule::in(['laptop', 'shirt', 'box', 'coffee', 'book', 'tag', 'grid'])],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'name.unique' => 'Nama kategori ini sudah digunakan.',
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'kategori';
        $slug = $baseSlug;
        $i = 2;
        while (Category::query()->where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $slug = "{$baseSlug}-{$i}";
            $i++;
        }

        $category->update([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'icon' => $validated['icon'],
            'description' => $validated['description'] ? trim($validated['description']) : null,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori produk berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki produk terkait.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
