<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda publik GEARBOX.
     */
    public function index(): View
    {
        $totalEquipments = Equipment::count();
        $totalCategories = Category::count();
        $featuredEquipments = Equipment::with('category')
            ->orderBy('id', 'asc')
            ->get();

        return view('home', compact('totalEquipments', 'totalCategories', 'featuredEquipments'));
    }
}
