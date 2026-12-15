<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    /**
     * Tampilkan daftar seluruh peralatan kamera & event.
     */
    public function index(Request $request): View
    {
        $search = trim($request->input('search', ''));
        $categoryId = $request->input('category_id');

        $query = Equipment::with('category')->withCount('rentals');

        if (!empty($search)) {
            $like = \Illuminate\Support\Facades\DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $like) {
                $q->where('name', $like, "%{$search}%")
                  ->orWhere('brand', $like, "%{$search}%")
                  ->orWhere('specifications', $like, "%{$search}%");
            });
        }

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        $equipments = $query->latest('id')->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.equipments.index', compact('equipments', 'categories', 'search', 'categoryId'));
    }

    /**
     * Tampilkan formulir penambahan unit peralatan baru.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.equipments.create', compact('categories'));
    }

    /**
     * Simpan data peralatan baru ke database dan upload gambar unit.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'daily_rate' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'specifications' => ['nullable', 'string'],
        ], [
            'category_id.required' => 'Kategori peralatan wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'name.required' => 'Nama peralatan wajib diisi.',
            'brand.required' => 'Merk peralatan wajib diisi.',
            'daily_rate.required' => 'Tarif sewa per hari wajib diisi.',
            'daily_rate.min' => 'Tarif sewa minimal Rp 0.',
            'stock.required' => 'Jumlah stok awal wajib diisi.',
            'stock.min' => 'Stok minimal 0.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar yang diperbolehkan: JPG, PNG, WEBP.',
            'image.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('equipments', 'public');
        }

        Equipment::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'brand' => $validated['brand'],
            'daily_rate' => $validated['daily_rate'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'specifications' => $validated['specifications'] ?? null,
        ]);

        return redirect()->route('admin.equipments.index')->with('success', 'Peralatan "' . $validated['name'] . '" berhasil ditambahkan ke katalog!');
    }

    /**
     * Tampilkan formulir edit peralatan.
     */
    public function edit(Equipment $equipment): View
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.equipments.edit', compact('equipment', 'categories'));
    }

    /**
     * Perbarui data peralatan dan ganti foto unit jika diunggah baru.
     */
    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'daily_rate' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'specifications' => ['nullable', 'string'],
        ], [
            'category_id.required' => 'Kategori peralatan wajib dipilih.',
            'name.required' => 'Nama peralatan wajib diisi.',
            'brand.required' => 'Merk peralatan wajib diisi.',
            'daily_rate.required' => 'Tarif sewa per hari wajib diisi.',
            'stock.required' => 'Jumlah stok wajib diisi.',
            'image.image' => 'File harus berupa gambar.',
        ]);

        $imagePath = $equipment->image;

        // Opsi hapus foto jika dicentang
        if ($request->boolean('delete_image')) {
            if ($equipment->image && Storage::disk('public')->exists($equipment->image)) {
                Storage::disk('public')->delete($equipment->image);
            }
            $imagePath = null;
        }

        // Upload foto baru jika ada
        if ($request->hasFile('image')) {
            if ($equipment->image && Storage::disk('public')->exists($equipment->image)) {
                Storage::disk('public')->delete($equipment->image);
            }
            $imagePath = $request->file('image')->store('equipments', 'public');
        }

        $equipment->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'brand' => $validated['brand'],
            'daily_rate' => $validated['daily_rate'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'specifications' => $validated['specifications'] ?? null,
        ]);

        return redirect()->route('admin.equipments.index')->with('success', 'Data peralatan "' . $equipment->name . '" berhasil diperbarui!');
    }

    /**
     * Hapus peralatan dengan validasi riwayat transaksi sewa.
     */
    public function destroy(Equipment $equipment): RedirectResponse
    {
        // Cegah penghapusan jika peralatan sudah pernah memiliki transaksi sewa
        if ($equipment->rentals()->exists()) {
            return back()->with(
                'error',
                'Gagal menghapus: Peralatan "' . $equipment->name . '" tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi penyewaan (Foreign Key Restriction).'
            );
        }

        if ($equipment->image && Storage::disk('public')->exists($equipment->image)) {
            Storage::disk('public')->delete($equipment->image);
        }

        $equipmentName = $equipment->name;
        $equipment->delete();

        return redirect()->route('admin.equipments.index')->with(
            'success',
            'Peralatan "' . $equipmentName . '" berhasil dihapus dari sistem.'
        );
    }
}
