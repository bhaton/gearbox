<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RentalController extends Controller
{
    /**
     * Tampilkan seluruh daftar transaksi penyewaan customer beserta filter status.
     */
    public function index(Request $request): View
    {
        $status = $request->input('status');
        $search = trim($request->input('search', ''));

        $query = Rental::with(['user', 'equipment.category']);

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

        $stats = [
            'all' => Rental::count(),
            'pending' => Rental::where('status', 'pending')->count(),
            'approved' => Rental::where('status', 'approved')->count(),
            'rejected' => Rental::where('status', 'rejected')->count(),
            'returned' => Rental::where('status', 'returned')->count(),
        ];

        $rentals = $query->latest('id')->paginate(10)->withQueryString();

        return view('admin.rentals.index', compact('rentals', 'stats', 'status', 'search'));
    }

    /**
     * Setujui pengajuan penyewaan (status -> approved).
     */
    public function approve(Rental $rental): RedirectResponse
    {
        if ($rental->status !== 'pending') {
            return back()->with('error', 'Hanya transaksi berstatus Menunggu (Pending) yang dapat disetujui.');
        }

        $rental->update([
            'status' => 'approved',
        ]);

        return back()->with(
            'success',
            'Transaksi sewa #GB-' . str_pad($rental->id, 4, '0', STR_PAD_LEFT) . ' berhasil disetujui. Unit kini berstatus sedang disewa.'
        );
    }

    /**
     * Tolak pengajuan penyewaan (status -> rejected & stok peralatan +1).
     */
    public function reject(Rental $rental): RedirectResponse
    {
        if ($rental->status !== 'pending') {
            return back()->with('error', 'Hanya transaksi berstatus Menunggu (Pending) yang dapat ditolak.');
        }

        DB::transaction(function () use ($rental) {
            $rental->update([
                'status' => 'rejected',
            ]);

            // Kembalikan stok unit peralatan +1
            $rental->equipment()->increment('stock', 1);
        });

        return back()->with(
            'success',
            'Transaksi sewa #GB-' . str_pad($rental->id, 4, '0', STR_PAD_LEFT) . ' telah ditolak dan stok unit ' . $rental->equipment->name . ' otomatis dikembalikan (+1).'
        );
    }

    /**
     * Konfirmasi pengembalian unit sewa (status -> returned, return_date = now(), stok peralatan +1).
     */
    public function returnEquipment(Rental $rental): RedirectResponse
    {
        if ($rental->status !== 'approved') {
            return back()->with('error', 'Hanya transaksi berstatus Disetujui (Sedang Disewa) yang dapat dikonfirmasi pengembaliannya.');
        }

        DB::transaction(function () use ($rental) {
            $rental->update([
                'status' => 'returned',
                'return_date' => now()->toDateString(),
            ]);

            // Tambah stok unit peralatan +1
            $rental->equipment()->increment('stock', 1);
        });

        return back()->with(
            'success',
            'Unit sewa #GB-' . str_pad($rental->id, 4, '0', STR_PAD_LEFT) . ' (' . $rental->equipment->name . ') berhasil dikonfirmasi kembali hari ini! Stok unit bertambah (+1).'
        );
    }
}
