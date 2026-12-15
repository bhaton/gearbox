@extends('layouts.admin')

@section('title', 'Manajemen Penyewaan — GEARBOX Admin')
@section('header-title', 'Manajemen Penyewaan')

@section('content')
<div class="space-y-6">
    
    <!-- Header Title -->
    <div>
        <h2 class="text-xl font-bold text-slate-900 tracking-tight">Manajemen Penyewaan</h2>
        <p class="text-xs text-slate-500 mt-0.5">Kelola verifikasi permohonan masuk, tolak sewa, dan konfirmasi pengembalian unit fisik</p>
    </div>

    <!-- Filter Status Pills -->
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.rentals.index') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ empty($status) ? 'bg-slate-900 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Semua Status <span class="font-mono ml-1 text-[11px] opacity-80">({{ $stats['all'] }})</span>
        </a>
        <a href="{{ route('admin.rentals.index', ['status' => 'pending']) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $status === 'pending' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Menunggu <span class="font-mono ml-1 text-[11px] opacity-80">({{ $stats['pending'] }})</span>
        </a>
        <a href="{{ route('admin.rentals.index', ['status' => 'approved']) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $status === 'approved' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Disetujui / Sedang Sewa <span class="font-mono ml-1 text-[11px] opacity-80">({{ $stats['approved'] }})</span>
        </a>
        <a href="{{ route('admin.rentals.index', ['status' => 'returned']) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $status === 'returned' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Dikembalikan <span class="font-mono ml-1 text-[11px] opacity-80">({{ $stats['returned'] }})</span>
        </a>
        <a href="{{ route('admin.rentals.index', ['status' => 'rejected']) }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition {{ $status === 'rejected' ? 'bg-slate-700 text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Ditolak <span class="font-mono ml-1 text-[11px] opacity-80">({{ $stats['rejected'] }})</span>
        </a>
    </div>

    <!-- Search Box -->
    <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-sm">
        <form action="{{ route('admin.rentals.index') }}" method="GET" class="flex items-center gap-3">
            @if(!empty($status))
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="relative flex-grow">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </span>
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari berdasarkan nama customer, email, nama peralatan, atau brand..."
                    class="block w-full pl-10 pr-4 py-2 border border-slate-200 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
            </div>
            <button type="submit" class="py-2 px-4 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition">
                Cari
            </button>
            @if(!empty($search))
                <a href="{{ route('admin.rentals.index', ['status' => $status]) }}" class="py-2 px-3 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-medium transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Rentals Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider border-b border-slate-200 text-[10px]">
                        <th class="px-4 py-3.5">KODE BOOKING</th>
                        <th class="px-4 py-3.5">CUSTOMER</th>
                        <th class="px-4 py-3.5">PERALATAN</th>
                        <th class="px-4 py-3.5">JADWAL SEWA</th>
                        <th class="px-4 py-3.5">DURASI</th>
                        <th class="px-4 py-3.5">TOTAL BIAYA</th>
                        <th class="px-4 py-3.5">STATUS</th>
                        <th class="px-4 py-3.5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($rentals as $rental)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3.5 text-sm font-mono font-semibold text-slate-900 whitespace-nowrap">
                                #{{ $rental->booking_code }}
                            </td>
                            <td class="px-4 py-3.5 text-sm">
                                <div class="font-bold text-slate-900">{{ $rental->user->name }}</div>
                                <div class="text-[11px] font-mono text-slate-400">{{ $rental->user->email }}</div>
                                @if($rental->user->phone)
                                    <div class="text-[10px] text-slate-500 font-mono mt-0.5">
                                        Tel: {{ $rental->user->phone }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-sm">
                                <div class="flex items-center space-x-3 min-w-[180px]">
                                    <img src="{{ $rental->equipment->image_url }}" alt="{{ $rental->equipment->name }}" class="w-10 h-10 rounded-lg object-contain bg-white border border-slate-200 flex-shrink-0">
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-900 truncate">{{ $rental->equipment->name }}</div>
                                        <div class="text-[11px] text-slate-500 font-mono">Stok: {{ $rental->equipment->stock }} unit</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-sm whitespace-nowrap">
                                <div class="font-mono text-slate-800">{{ $rental->rental_date->format('d/m/Y') }}</div>
                                <div class="text-slate-400 text-[10px] font-mono">s/d {{ $rental->due_date->format('d/m/Y') }}</div>
                                @if($rental->return_date)
                                    <div class="text-[10px] text-slate-900 font-mono font-semibold mt-0.5">
                                        Kembali: {{ $rental->return_date->format('d/m/Y') }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-sm whitespace-nowrap font-mono text-slate-800 font-medium">
                                {{ $rental->duration_days }} Hari
                            </td>
                            <td class="px-4 py-3.5 text-sm font-mono font-bold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($rental->total_cost, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 text-sm whitespace-nowrap">
                                @if($rental->status === 'pending')
                                    <span class="inline-block px-2.5 py-0.5 rounded border border-slate-300 bg-slate-100 text-[#111827] text-[11px] font-medium">
                                        Menunggu
                                    </span>
                                @elseif($rental->status === 'approved')
                                    <span class="inline-block px-2.5 py-0.5 rounded border border-blue-200 bg-blue-50 text-[#2563EB] text-[11px] font-medium">
                                        Sedang Disewa
                                    </span>
                                @elseif($rental->status === 'rejected')
                                    <span class="inline-block px-2.5 py-0.5 rounded border border-slate-200 bg-slate-100 text-slate-400 text-[11px] line-through">
                                        Ditolak
                                    </span>
                                @elseif($rental->status === 'returned')
                                    <span class="inline-block px-2.5 py-0.5 rounded bg-[#111827] text-white text-[11px] font-medium">
                                        Dikembalikan
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-sm text-right whitespace-nowrap">
                                <!-- Action Buttons According to Status -->
                                @if($rental->status === 'pending')
                                    <div class="inline-flex items-center justify-end space-x-1.5">
                                        <!-- Tombol Setujui -->
                                        <form action="{{ route('admin.rentals.approve', $rental->id) }}" method="POST" onsubmit="return confirm('Setujui transaksi #{{ $rental->booking_code }}?')" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center space-x-1 px-2.5 py-1.5 rounded-md bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                                </svg>
                                                <span>Setujui</span>
                                            </button>
                                        </form>

                                        <!-- Tombol Tolak (+1 Stok) -->
                                        <form action="{{ route('admin.rentals.reject', $rental->id) }}" method="POST" onsubmit="return confirm('Tolak transaksi #{{ $rental->booking_code }}? Stok unit akan otomatis dikembalikan (+1).')" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="inline-flex items-center space-x-1 px-2.5 py-1.5 rounded-md border border-slate-300 bg-white hover:bg-[#111827] hover:text-white text-slate-700 font-bold text-xs shadow-sm transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                <span>Tolak</span>
                                            </button>
                                        </form>
                                    </div>
                                @elseif($rental->status === 'approved')
                                    <!-- Tombol Konfirmasi Kembali (+1 Stok & return_date = now()) -->
                                    <form action="{{ route('admin.rentals.return', $rental->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian unit #{{ $rental->booking_code }}? Stok peralatan akan otomatis bertambah (+1) dan dicatat tanggal kembali hari ini.')" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-md bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/>
                                            </svg>
                                            <span>Konfirmasi Kembali</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-400 italic text-[11px] font-mono">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400 text-xs">
                                Tidak ada transaksi yang sesuai dengan filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rentals->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $rentals->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
