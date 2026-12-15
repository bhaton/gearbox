<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Tampilkan katalog peralatan dengan pencarian, filter kategori, dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim($request->input('search', ''));
        $categoryId = $request->input('category');
        $availability = $request->input('availability');

        $query = Equipment::with('category');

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

        if ($availability === 'tersedia') {
            $query->where('stock', '>', 0);
        } elseif ($availability === 'habis') {
            $query->where('stock', '<=', 0);
        }

        $equipments = $query->latest('id')->paginate(12)->withQueryString();
        $categories = Category::withCount('equipments')->orderBy('name')->get();

        return view('catalog.index', compact('equipments', 'categories', 'search', 'categoryId', 'availability'));
    }

    /**
     * Tampilkan detail peralatan tertentu dan formulir pengajuan sewa.
     */
    public function show(int|string $id): View
    {
        $equipment = Equipment::with('category')->findOrFail($id);

        $relatedEquipments = Equipment::with('category')
            ->where('category_id', $equipment->category_id)
            ->where('id', '!=', $equipment->id)
            ->take(3)
            ->get();

        return view('catalog.show', compact('equipment', 'relatedEquipments'));
    }
}
