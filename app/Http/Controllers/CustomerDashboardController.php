<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard utama customer.
     */
    public function index(): View
    {
        $user = Auth::user();

        $stats = [
            'total' => $user->rentals()->count(),
            'pending' => $user->rentals()->where('status', 'pending')->count(),
            'approved' => $user->rentals()->where('status', 'approved')->count(),
            'returned' => $user->rentals()->where('status', 'returned')->count(),
        ];

        $recentRentals = $user->rentals()
            ->with(['equipment.category'])
            ->latest('id')
            ->take(5)
            ->get();

        $approvedRentals = $user->rentals()
            ->with(['equipment.category'])
            ->where('status', 'approved')
            ->latest('id')
            ->get();

        return view('customer.dashboard', compact('user', 'stats', 'recentRentals', 'approvedRentals'));
    }
}
