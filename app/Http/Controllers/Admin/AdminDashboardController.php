<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Tampilkan halaman utama Dashboard Administrator GEARBOX.
     */
    public function index(): View
    {
        // 4 Kartu Ringkasan Sistem
        $systemStats = [
            'equipment_types' => Equipment::count(),
            'equipment_units' => Equipment::sum('stock'),
            'categories' => Category::count(),
            'customers' => User::where('role', 'customer')->count(),
            'rentals' => Rental::count(),
        ];

        // 4 Kartu Status Transaksi Penyewaan
        $rentalStats = [
            'pending' => Rental::where('status', 'pending')->count(),
            'approved' => Rental::where('status', 'approved')->count(),
            'rejected' => Rental::where('status', 'rejected')->count(),
            'returned' => Rental::where('status', 'returned')->count(),
        ];

        // 5 Transaksi Penyewaan Terbaru
        $recentRentals = Rental::with(['user', 'equipment.category'])
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('systemStats', 'rentalStats', 'recentRentals'));
    }
}
