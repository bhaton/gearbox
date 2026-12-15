<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Tampilkan daftar seluruh kategori peralatan kamera & event.
     */
    public function index(): View
    {
        $categories = Category::withCount('equipments')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Tampilkan formulir tambah kategori baru.
     */
    public function create(): View
    {
        return view('admin.categories.create');
    }

    /**
     * Simpan data kategori baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah terdaftar.',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')->with(
            'success',
            'Kategori "' . $validated['name'] . '" berhasil ditambahkan!'
        );
    }

    /**
     * Tampilkan formulir edit kategori.
     */
    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Perbarui data kategori peralatan.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')->with(
            'success',
            'Kategori "' . $category->name . '" berhasil diperbarui!'
        );
    }

    /**
     * Hapus kategori peralatan dengan pengecekan relasi peralatan.
     */
    public function destroy(Category $category): RedirectResponse
    {
        // Cegah penghapusan jika kategori masih memiliki relasi data peralatan
        if ($category->equipments()->exists()) {
            $count = $category->equipments()->count();
            return back()->with(
                'error',
                'Gagal menghapus: Kategori "' . $category->name . '" masih menampung ' . $count . ' unit peralatan kamera. Harap pindahkan atau kosongkan peralatan terkait terlebih dahulu.'
            );
        }

        $categoryName = $category->name;
        $category->delete();

        return redirect()->route('admin.categories.index')->with(
            'success',
            'Kategori "' . $categoryName . '" berhasil dihapus.'
        );
    }
}
