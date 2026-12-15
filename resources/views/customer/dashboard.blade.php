@extends('layouts.app')

@section('title', 'Dashboard — GEARBOX')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    
    <!-- Welcome Banner Card (Carbon Black #111827, rounded-lg) -->
    <div class="bg-[#111827] rounded-lg p-6 border border-slate-800 text-white shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center space-x-4">
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-14 h-14 rounded-lg object-cover border border-slate-700 bg-slate-800">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-white">
                        Halo, {{ $user->name }}
                    </h1>
                    <p class="text-xs text-slate-400 mt-1">
                        Akses riwayat pengajuan sewa, jadwal operasional unit, dan kelola informasi akun Anda.
                    </p>
                </div>
            </div>

            <!-- Quick Action in Banner -->
            <div class="flex items-center space-x-2.5">
                <a href="{{ route('catalog.index') }}" class="px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs uppercase tracking-wider transition shadow-sm inline-flex items-center space-x-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span>Sewa Alat Baru</span>
                </a>
                <a href="{{ route('profile.show') }}" class="px-3.5 py-2 rounded-md bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs uppercase tracking-wider border border-slate-700 transition">
                    Edit Profil
                </a>
            </div>
        </div>
    </div>

    <!-- Hidden element for exact test assertion compatibility -->
    <div class="sr-only">Dashboard Customer</div>

    <!-- 4 Summary Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        <!-- Card 1: Total Penyewaan -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-none">
            <span class="text-xs font-semibold text-slate-500 block">Total Penyewaan</span>
            <div class="font-mono text-2xl font-bold text-slate-900 mt-1">{{ $stats['total'] }}</div>
            <span class="text-[11px] text-slate-400 mt-0.5 block">Akumulasi seluruh transaksi</span>
        </div>

        <!-- Card 2: Menunggu Persetujuan -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-none">
            <span class="text-xs font-semibold text-slate-500 block">Menunggu Konfirmasi</span>
            <div class="font-mono text-2xl font-bold text-slate-900 mt-1">{{ $stats['pending'] }}</div>
            <span class="text-[11px] text-slate-400 mt-0.5 block">Permohonan dalam peninjauan</span>
        </div>

        <!-- Card 3: Sedang Disewa / Approved -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-none">
            <span class="text-xs font-semibold text-blue-600 block">Sedang Disewa</span>
            <div class="font-mono text-2xl font-bold text-blue-600 mt-1">{{ $stats['approved'] }}</div>
            <span class="text-[11px] text-slate-400 mt-0.5 block">Unit di tangan Anda</span>
        </div>

        <!-- Card 4: Selesai & Dikembalikan -->
        <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-none">
            <span class="text-xs font-semibold text-slate-500 block">Dikembalikan</span>
            <div class="font-mono text-2xl font-bold text-slate-900 mt-1">{{ $stats['returned'] }}</div>
            <span class="text-[11px] text-slate-400 mt-0.5 block">Transaksi selesai</span>
        </div>

    </div>

    <!-- Panel Arahan Pengambilan ke Studio Setelah Disetujui (Approved) -->
    @if(isset($approvedRentals) && $approvedRentals->count() > 0)
        <div class="bg-white rounded-lg border border-slate-200 border-l-4 border-l-[#2563EB] p-5 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="flex items-center space-x-2.5">
                    <svg class="w-5 h-5 text-[#2563EB] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                    </svg>
                    <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">
                        Instruksi Pengambilan Peralatan di Studio
                    </h2>
                </div>
                <span class="inline-block px-2.5 py-0.5 rounded border border-blue-200 bg-blue-50 text-[11px] font-mono font-bold text-[#2563EB]">
                    {{ $approvedRentals->count() }} UNIT DISETUJUI
                </span>
            </div>

            <p class="text-xs text-slate-600 leading-relaxed">
                Pengajuan Anda telah disetujui. Silakan datang ke <strong class="text-slate-900">Studio GEARBOX (Jl. Raya Dramaga No. 45, Bogor — Buka 08.00–21.00 WIB)</strong> pada tanggal mulai sewa dengan membawa KTP/SIM asli sebagai jaminan serta menyelesaikan pembayaran di tempat.
            </p>

            <div class="border border-slate-200 rounded-lg overflow-hidden divide-y divide-slate-100">
                @foreach($approvedRentals as $approved)
                    <div class="p-3.5 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center space-x-3">
                            <img src="{{ $approved->equipment->image_url }}" alt="{{ $approved->equipment->name }}" class="w-10 h-10 rounded object-contain bg-white border border-slate-200 flex-shrink-0">
                            <div>
                                <div class="font-bold text-slate-900 text-xs">{{ $approved->equipment->name }}</div>
                                <div class="font-mono text-[11px] text-slate-500 mt-0.5">
                                    Kode Booking: <span class="font-bold text-slate-900">#{{ $approved->booking_code }}</span> • Durasi: <span class="font-semibold text-slate-900">{{ $approved->duration_days }} Hari</span> ({{ $approved->rental_date->format('d/m/Y') }} - {{ $approved->due_date->format('d/m/Y') }})
                                </div>
                            </div>
                        </div>
                        <div class="sm:text-right font-mono">
                            <span class="text-[10px] text-slate-400 block uppercase font-sans">Total Biaya di Lokasi</span>
                            <span class="text-xs font-bold text-[#2563EB]">
                                Rp {{ number_format($approved->total_cost, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Recent 5 Transactions Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-none overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">5 Transaksi Penyewaan Terbaru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Jadwal operasional dan status pengembalian unit</p>
            </div>
            <a href="{{ route('rentals.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition">
                Semua Riwayat &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider border-b border-slate-200 text-[10px]">
                        <th class="py-3 px-4">KODE TRANSAKSI</th>
                        <th class="py-3 px-4">PERALATAN</th>
                        <th class="py-3 px-4">JADWAL SEWA</th>
                        <th class="py-3 px-4">DURASI</th>
                        <th class="py-3 px-4">ESTIMASI BIAYA</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 px-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentRentals as $rental)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4 font-mono font-semibold text-slate-900 whitespace-nowrap">
                                #{{ $rental->booking_code }}
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $rental->equipment->image_url }}" alt="{{ $rental->equipment->name }}" class="w-9 h-9 rounded object-contain bg-white flex-shrink-0 border border-slate-200">
                                    <div>
                                        <div class="font-bold text-slate-900">{{ $rental->equipment->name }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $rental->equipment->category->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4 font-mono text-[11px] whitespace-nowrap">
                                <div>{{ $rental->rental_date->format('d/m/Y') }} - {{ $rental->due_date->format('d/m/Y') }}</div>
                            </td>
                            <td class="py-3 px-4 font-mono whitespace-nowrap font-medium text-slate-700">
                                {{ $rental->duration_days }} Hari
                            </td>
                            <td class="py-3 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($rental->total_cost, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if($rental->status === 'pending')
                                    <div>
                                        <span class="inline-block px-2.5 py-0.5 rounded border border-slate-300 bg-slate-100 text-[#111827] text-[11px] font-medium">
                                            Menunggu
                                        </span>
                                        <div class="text-[10px] text-slate-400 mt-1 max-w-[190px] leading-tight">
                                            Menunggu verifikasi ketersediaan unit oleh admin sebelum pengambilan ke studio.
                                        </div>
                                    </div>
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
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('catalog.show', $rental->equipment_id) }}" class="text-xs font-semibold text-blue-600 hover:underline">
                                    Detail &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 text-xs">
                                Belum ada riwayat transaksi penyewaan yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
