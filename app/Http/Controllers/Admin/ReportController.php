<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman laporan transaksi penyewaan dengan filter, rekapitulasi pendapatan, dan mode cetak.
     */
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');
        $search = trim($request->input('search', ''));

        // Validasi rentang tanggal jika diisi
        if (!empty($startDate) && !empty($endDate) && $endDate < $startDate) {
            $endDate = $startDate;
        }

        $query = Rental::with(['user', 'equipment.category']);

        if (!empty($startDate)) {
            $query->whereDate('rental_date', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $query->whereDate('rental_date', '<=', $endDate);
        }

        if (!empty($status) && in_array($status, ['pending', 'approved', 'rejected', 'returned'])) {
            $query->where('status', $status);
        }

        if (!empty($search)) {
            $like = \Illuminate\Support\Facades\DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $like) {
                $q->whereHas('user', function ($uq) use ($search, $like) {
                    $uq->where('name', $like, "%{$search}%")
                       ->orWhere('email', $like, "%{$search}%");
                })->orWhereHas('equipment', function ($eq) use ($search, $like) {
                    $eq->where('name', $like, "%{$search}%")
                       ->orWhere('brand', $like, "%{$search}%");
                });
            });
        }

        // Ambil data untuk laporan
        $rentals = $query->latest('rental_date')->get();

        // Rekapitulasi per status
        $recap = [
            'total' => $rentals->count(),
            'pending' => $rentals->where('status', 'pending')->count(),
            'approved' => $rentals->where('status', 'approved')->count(),
            'rejected' => $rentals->where('status', 'rejected')->count(),
            'returned' => $rentals->where('status', 'returned')->count(),
        ];

        // Estimasi total pendapatan (dari transaksi approved & returned)
        $totalRevenue = $rentals->whereIn('status', ['approved', 'returned'])->sum(function ($rental) {
            $start = Carbon::parse($rental->rental_date);
            $due = Carbon::parse($rental->due_date);
            $days = max(1, $start->diffInDays($due) + 1);
            return $days * ($rental->equipment->daily_rate ?? 0);
        });

        // Estimasi total nilai semua transaksi yang tampil
        $grandTotalEstimate = $rentals->sum(function ($rental) {
            $start = Carbon::parse($rental->rental_date);
            $due = Carbon::parse($rental->due_date);
            $days = max(1, $start->diffInDays($due) + 1);
            return $days * ($rental->equipment->daily_rate ?? 0);
        });

        return view('admin.reports.index', compact(
            'rentals',
            'recap',
            'totalRevenue',
            'grandTotalEstimate',
            'startDate',
            'endDate',
            'status',
            'search'
        ));
    }
}
