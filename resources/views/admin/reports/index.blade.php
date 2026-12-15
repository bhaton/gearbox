@extends('layouts.admin')

@section('title', 'Laporan Penyewaan — GEARBOX Admin')
@section('header-title', 'Laporan')

@section('content')
<div class="space-y-6">
    
    <!-- Printable Letterhead (Only visible when printed) -->
    <div class="print-only mb-6 border-b-2 border-slate-900 pb-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/logo-light.png') }}" alt="GEARBOX - Pro Equipment Rental" class="h-14 w-auto object-contain">
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-slate-900 uppercase">LAPORAN PENYEWAAN PERALATAN & EVENT</h1>
                    <p class="text-xs text-slate-600 font-medium">GEARBOX — Sewa Kamera, Lensa & Peralatan Produksi Audio-Visual</p>
                    <p class="text-[10px] text-slate-500 font-mono">Studio GEARBOX · Jl. Raya Dramaga No. 45, Bogor · Telp: (0251) 8622-450</p>
                </div>
            </div>
            <div class="text-right text-xs">
                <div class="font-bold uppercase tracking-wider text-slate-800">Dokumen Resmi</div>
                <div class="text-[10px] text-slate-500 font-mono mt-0.5">Dicetak: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }} WIB</div>
                <div class="text-[10px] text-slate-500">Operator: {{ auth()->user()->name }}</div>
            </div>
        </div>

        <div class="mt-4 pt-2 border-t border-slate-200 flex justify-between text-xs font-semibold text-slate-700">
            <span>Periode Laporan: {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }} s/d {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}</span>
            <span>Filter Status: {{ $status ? strtoupper($status) : 'SEMUA STATUS' }}</span>
        </div>
    </div>

    <!-- Header Actions (no-print) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Laporan Rekapitulasi Penyewaan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Filter transaksi, kalkulasi estimasi omzet, dan cetak dokumen fisik resmi</p>
        </div>
        <button type="button" onclick="window.print()" class="print-btn inline-flex items-center px-4 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24-1.056-.867-1.956-1.745-2.571M19.5 9v10.5a1.5 1.5 0 01-1.5 1.5H6a1.5 1.5 0 01-1.5-1.5V9m15 0a1.5 1.5 0 00-1.5-1.5H4.5A1.5 1.5 0 003 9m16.5 0v-.75a3 3 0 00-3-3H7.5a3 3 0 00-3 3V9m3 6.75h9m-9 3h6"/>
            </svg>
            <span>Cetak Dokumen Laporan</span>
        </button>
    </div>

    <!-- Filter Form (no-print) -->
    <div class="bg-white p-4 sm:p-5 rounded-lg border border-slate-200 shadow-sm no-print">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end text-xs">
            
            <!-- Tanggal Mulai -->
            <div class="sm:col-span-3">
                <label for="start_date" class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Tanggal Mulai
                </label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}"
                    class="block w-full py-2 px-3 border border-slate-200 rounded-lg text-xs font-mono text-slate-800 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
            </div>

            <!-- Tanggal Akhir -->
            <div class="sm:col-span-3">
                <label for="end_date" class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Tanggal Akhir
                </label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}"
                    class="block w-full py-2 px-3 border border-slate-200 rounded-lg text-xs font-mono text-slate-800 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
            </div>

            <!-- Status Dropdown -->
            <div class="sm:col-span-2">
                <label for="status" class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Status
                </label>
                <select id="status" name="status" class="block w-full py-2 px-3 border border-slate-200 rounded-lg text-xs bg-white text-slate-800 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="returned" {{ $status === 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <!-- Search Keyword -->
            <div class="sm:col-span-3">
                <label for="search" class="block font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Kata Kunci
                </label>
                <input type="text" id="search" name="search" value="{{ $search }}"
                    placeholder="Nama customer / alat..."
                    class="block w-full py-2 px-3 border border-slate-200 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
            </div>

            <!-- Filter Buttons -->
            <div class="sm:col-span-1 flex items-center gap-1.5">
                <button type="submit" class="w-full py-2 px-3 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition shadow-sm">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Rekapitulasi Cards Requirement -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 print-card">
        
        <div class="bg-white p-4 rounded-lg border border-slate-200">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 block">Total Data</span>
            <div class="text-xl font-bold font-mono text-slate-900 mt-1">{{ $recap['total'] }}</div>
            <span class="text-[10px] text-slate-500 font-medium">Transaksi</span>
        </div>

        <div class="bg-white p-4 rounded-lg border border-slate-200">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-700 block">Menunggu</span>
            <div class="text-xl font-bold font-mono text-slate-900 mt-1">{{ $recap['pending'] }}</div>
            <span class="text-[10px] text-slate-500 font-medium">Perlu review</span>
        </div>

        <div class="bg-white p-4 rounded-lg border border-slate-200">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-blue-600 block">Sedang Sewa</span>
            <div class="text-xl font-bold font-mono text-blue-600 mt-1">{{ $recap['approved'] }}</div>
            <span class="text-[10px] text-slate-500 font-medium">Unit aktif</span>
        </div>

        <div class="bg-white p-4 rounded-lg border border-slate-200">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-700 block">Dikembalikan</span>
            <div class="text-xl font-bold font-mono text-slate-900 mt-1">{{ $recap['returned'] }}</div>
            <span class="text-[10px] text-slate-500 font-medium">Selesai sewa</span>
        </div>

        <div class="bg-white p-4 rounded-lg border border-slate-200">
            <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 block">Ditolak</span>
            <div class="text-xl font-bold font-mono text-slate-500 mt-1">{{ $recap['rejected'] }}</div>
            <span class="text-[10px] text-slate-500 font-medium">Batal sewa</span>
        </div>

        <div class="bg-white p-4 rounded-lg border border-blue-200 bg-blue-50/40 col-span-2 sm:col-span-1 lg:col-span-1">
            <span class="text-[10px] font-bold uppercase tracking-wider text-blue-800 block">Total Omzet Valid</span>
            <div class="text-sm font-bold font-mono text-blue-700 mt-1">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </div>
            <span class="text-[9px] text-slate-500 font-mono">(Approved + Returned)</span>
        </div>

    </div>

    <!-- Detailed Transactions Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden print-card">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between no-print">
            <div>
                <h3 class="text-sm font-bold text-slate-900 tracking-tight">Rincian Data Transaksi Laporan</h3>
                <p class="text-[11px] text-slate-500">Menampilkan {{ $rentals->count() }} data transaksi hasil filter</p>
            </div>
            <div class="text-xs font-semibold text-slate-600">
                Nilai Estimasi Keseluruhan: <span class="font-mono text-blue-600 font-bold">Rp {{ number_format($grandTotalEstimate, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider border-b border-slate-200 text-[10px]">
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">ID Transaksi</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Unit Peralatan</th>
                        <th class="px-4 py-3">Jadwal Sewa</th>
                        <th class="px-4 py-3">Durasi</th>
                        <th class="px-4 py-3">Tarif/Hari</th>
                        <th class="px-4 py-3">Total Biaya</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($rentals as $index => $rental)
                        @php
                            $start = \Carbon\Carbon::parse($rental->rental_date);
                            $due = \Carbon\Carbon::parse($rental->due_date);
                            $days = max(1, $start->diffInDays($due) + 1);
                            $totalRate = $days * ($rental->equipment->daily_rate ?? 0);
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-4 py-3.5 font-mono text-slate-400">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-4 py-3.5 font-mono font-semibold text-slate-900 whitespace-nowrap">
                                #{{ $rental->booking_code }}
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-slate-900">{{ $rental->user->name }}</div>
                                <div class="text-[10px] font-mono text-slate-400">{{ $rental->user->phone ?: $rental->user->email }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-900">{{ $rental->equipment->name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $rental->equipment->brand }} • {{ $rental->equipment->category->name }}</div>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap font-mono text-xs">
                                <div>{{ $rental->rental_date->format('d/m/Y') }} - {{ $rental->due_date->format('d/m/Y') }}</div>
                                @if($rental->return_date)
                                    <div class="text-[10px] text-slate-900 font-semibold">Kembali: {{ $rental->return_date->format('d/m/Y') }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap font-mono text-slate-800">
                                {{ $rental->duration_days }} Hari
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap font-mono text-slate-600">
                                Rp {{ number_format($rental->equipment->daily_rate, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 font-mono font-bold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($rental->total_cost, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                @if($rental->status === 'pending')
                                    <span class="inline-block px-2 py-0.5 rounded border border-slate-300 bg-slate-100 text-[#111827] text-[10px] font-medium">
                                        Pending
                                    </span>
                                @elseif($rental->status === 'approved')
                                    <span class="inline-block px-2 py-0.5 rounded border border-blue-200 bg-blue-50 text-[#2563EB] text-[10px] font-medium">
                                        Approved
                                    </span>
                                @elseif($rental->status === 'rejected')
                                    <span class="inline-block px-2 py-0.5 rounded border border-slate-200 bg-slate-100 text-slate-400 text-[10px] line-through">
                                        Rejected
                                    </span>
                                @elseif($rental->status === 'returned')
                                    <span class="inline-block px-2 py-0.5 rounded bg-[#111827] text-white text-[10px] font-medium">
                                        Returned
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-10 text-center text-slate-400 text-xs">
                                Tidak ada data transaksi yang cocok dengan parameter filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Print Signature Section (Only visible on print) -->
    <div class="print-only mt-12 pt-8">
        <div class="flex justify-end">
            <div class="text-center w-64 text-xs space-y-16">
                <div>
                    <div>Tangerang Selatan, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</div>
                    <div class="font-bold text-slate-800">Penanggung Jawab Operasional,</div>
                </div>
                <div class="border-t border-slate-900 pt-1">
                    <div class="font-bold text-slate-900">{{ auth()->user()->name }}</div>
                    <div class="text-[10px] text-slate-500 font-mono">Administrator GEARBOX</div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
