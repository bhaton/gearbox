<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RentalController extends Controller
{
    /**
     * Tampilkan riwayat penyewaan milik customer yang sedang login.
     */
    public function index(): View
    {
        $user = Auth::user();

        $stats = [
            'total' => $user->rentals()->count(),
            'pending' => $user->rentals()->where('status', 'pending')->count(),
            'approved' => $user->rentals()->where('status', 'approved')->count(),
            'rejected' => $user->rentals()->where('status', 'rejected')->count(),
            'returned' => $user->rentals()->where('status', 'returned')->count(),
        ];

        $rentals = $user->rentals()
            ->with(['equipment.category'])
            ->latest('id')
            ->paginate(10);

        $approvedRentals = $user->rentals()
            ->with(['equipment.category'])
            ->where('status', 'approved')
            ->latest('id')
            ->get();

        return view('customer.rentals.index', compact('stats', 'rentals', 'approvedRentals'));
    }

    /**
     * Proses pengajuan penyewaan dengan transaksi aman dan row locking.
     */
    public function store(Request $request, Equipment $equipment): RedirectResponse
    {
        $validated = $request->validate([
            'rental_date' => ['required', 'date', 'after_or_equal:today'],
            'due_date' => ['required', 'date', 'after_or_equal:rental_date'],
        ], [
            'rental_date.required' => 'Tanggal mulai sewa wajib dipilih.',
            'rental_date.after_or_equal' => 'Tanggal mulai sewa minimal hari ini.',
            'due_date.required' => 'Batas tanggal pengembalian wajib dipilih.',
            'due_date.after_or_equal' => 'Batas tanggal pengembalian harus sama atau setelah tanggal mulai sewa.',
        ]);

        try {
            DB::transaction(function () use ($equipment, $validated) {
                // Lock data peralatan untuk mencegah race condition ketersediaan stok
                $lockedEquipment = Equipment::where('id', $equipment->id)->lockForUpdate()->firstOrFail();

                if ($lockedEquipment->stock < 1) {
                    throw new \RuntimeException('Maaf, stok unit untuk peralatan ini sedang habis.');
                }

                Rental::create([
                    'user_id' => Auth::id(),
                    'equipment_id' => $lockedEquipment->id,
                    'rental_date' => $validated['rental_date'],
                    'due_date' => $validated['due_date'],
                    'status' => 'pending',
                ]);

                // Kurangi stok peralatan sebanyak 1
                $lockedEquipment->decrement('stock', 1);
            });

            return redirect()->route('rentals.index')->with(
                'success',
                'Pengajuan sewa untuk ' . $equipment->name . ' berhasil diajukan! Menunggu peninjauan dan persetujuan admin.'
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat memproses pengajuan sewa: ' . $e->getMessage());
        }
    }
}
