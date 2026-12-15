@extends('layouts.admin')

@section('title', 'Dashboard Admin — GEARBOX')
@section('header-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    
    <!-- Welcome Banner Card (Carbon Black #111827) -->
    <div class="bg-[#111827] rounded-lg p-5 border border-slate-800 text-white shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-white">
                    Selamat Datang, {{ auth()->user()->name }}
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Panel kendali operasional penyewaan kamera, manajemen inventaris, dan verifikasi transaksi
                </p>
            </div>
            <div class="flex items-center space-x-2.5">
                <a href="{{ route('admin.rentals.index', ['status' => 'pending']) }}" class="px-3.5 py-2 rounded-md bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 font-semibold text-xs transition inline-flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    <span>Tinjau Pending ({{ $rentalStats['pending'] }})</span>
                </a>
                <a href="{{ route('admin.equipments.create') }}" class="px-3.5 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs uppercase tracking-wider transition shadow-sm">
                    + Tambah Alat
                </a>
            </div>
        </div>
    </div>

    <!-- Section 1: 4 Kartu Ringkasan Sistem -->
    <div>
        <div class="flex items-center justify-between mb-2.5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">
                Ringkasan Inventaris & Sistem
            </h3>
            <span class="text-[11px] text-slate-400 font-mono">Data Terverifikasi</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            
            <!-- Card 1: Total Jenis & Unit Peralatan -->
            <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-none">
                <span class="text-xs font-semibold text-slate-500 block">Total Peralatan</span>
                <div class="font-mono text-2xl font-bold text-slate-900 mt-1">
                    {{ $systemStats['equipment_types'] }} <span class="text-xs font-normal text-slate-400">Model</span>
                </div>
                <div class="text-[11px] text-blue-700 font-semibold mt-1">
                    {{ $systemStats['equipment_units'] }} Unit Stok Fisik
                </div>
            </div>

            <!-- Card 2: Kategori Peralatan -->
            <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-none">
                <span class="text-xs font-semibold text-slate-500 block">Kategori Peralatan</span>
                <div class="font-mono text-2xl font-bold text-slate-900 mt-1">
                    {{ $systemStats['categories'] }} <span class="text-xs font-normal text-slate-400">Kategori</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-1">
                    Taksonomi Klasifikasi
                </div>
            </div>

            <!-- Card 3: Total Customer -->
            <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-none">
                <span class="text-xs font-semibold text-slate-500 block">Customer Terdaftar</span>
                <div class="font-mono text-2xl font-bold text-slate-900 mt-1">
                    {{ $systemStats['customers'] }} <span class="text-xs font-normal text-slate-400">Akun</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-1">
                    Akun Customer Aktif
                </div>
            </div>

            <!-- Card 4: Total Transaksi Penyewaan -->
            <div class="bg-white p-4 rounded-lg border border-slate-200 shadow-none">
                <span class="text-xs font-semibold text-slate-500 block">Total Penyewaan</span>
                <div class="font-mono text-2xl font-bold text-slate-900 mt-1">
                    {{ $systemStats['rentals'] }} <span class="text-xs font-normal text-slate-400">Log</span>
                </div>
                <div class="text-[11px] text-slate-500 mt-1">
                    Seluruh Riwayat Transaksi
                </div>
            </div>

        </div>
    </div>

    <!-- Section 2: 4 Kartu Status Transaksi Penyewaan -->
    <div>
        <div class="flex items-center justify-between mb-2.5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">
                Status Operasional Penyewaan
            </h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            
            <!-- Pending -->
            <a href="{{ route('admin.rentals.index', ['status' => 'pending']) }}" class="bg-white p-4 rounded-lg border border-slate-200 hover:border-slate-400 transition block group shadow-none">
                <span class="text-xs font-semibold text-slate-700 block">Menunggu Konfirmasi</span>
                <div class="font-mono text-2xl font-bold text-slate-900 mt-1">{{ $rentalStats['pending'] }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Perlu Persetujuan &rarr;</div>
            </a>

            <!-- Approved -->
            <a href="{{ route('admin.rentals.index', ['status' => 'approved']) }}" class="bg-white p-4 rounded-lg border border-slate-200 hover:border-blue-400 transition block group shadow-none">
                <span class="text-xs font-semibold text-blue-600 block">Sedang Disewa</span>
                <div class="font-mono text-2xl font-bold text-blue-600 mt-1">{{ $rentalStats['approved'] }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Unit di Tangan Customer &rarr;</div>
            </a>

            <!-- Rejected -->
            <a href="{{ route('admin.rentals.index', ['status' => 'rejected']) }}" class="bg-white p-4 rounded-lg border border-slate-200 hover:border-slate-400 transition block group shadow-none">
                <span class="text-xs font-semibold text-slate-500 block">Ditolak</span>
                <div class="font-mono text-2xl font-bold text-slate-500 mt-1">{{ $rentalStats['rejected'] }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Stok Telah Dikembalikan &rarr;</div>
            </a>

            <!-- Returned -->
            <a href="{{ route('admin.rentals.index', ['status' => 'returned']) }}" class="bg-white p-4 rounded-lg border border-slate-200 hover:border-slate-400 transition block group shadow-none">
                <span class="text-xs font-semibold text-slate-700 block">Dikembalikan</span>
                <div class="font-mono text-2xl font-bold text-slate-900 mt-1">{{ $rentalStats['returned'] }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Sewa Selesai & Lunas &rarr;</div>
            </a>

        </div>
    </div>

    <!-- Section 3: 5 Transaksi Penyewaan Terbaru -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-none overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">5 Transaksi Penyewaan Terbaru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Permohonan masuk yang memerlukan tindakan operasional</p>
            </div>
            <a href="{{ route('admin.rentals.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 transition">
                Kelola Semua Penyewaan &rarr;
            </a>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider border-b border-slate-200 text-[10px]">
                        <th class="py-3 px-4">KODE</th>
                        <th class="py-3 px-4">CUSTOMER</th>
                        <th class="py-3 px-4">PERALATAN</th>
                        <th class="py-3 px-4">JADWAL SEWA</th>
                        <th class="py-3 px-4">ESTIMASI</th>
                        <th class="py-3 px-4">STATUS</th>
                        <th class="py-3 px-4 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentRentals as $rental)
                        @php
                            $start = \Carbon\Carbon::parse($rental->rental_date);
                            $due = \Carbon\Carbon::parse($rental->due_date);
                            $days = max(1, $start->diffInDays($due) + 1);
                            $totalRate = $days * ($rental->equipment->daily_rate ?? 0);
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 font-mono font-semibold text-slate-900 whitespace-nowrap">
                                #{{ $rental->booking_code }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900">{{ $rental->user->name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $rental->user->email }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center space-x-2.5 min-w-[180px]">
                                    <img src="{{ $rental->equipment->image_url }}" alt="{{ $rental->equipment->name }}" class="w-8 h-8 rounded object-contain bg-white flex-shrink-0 border border-slate-200">
                                    <div class="font-medium text-slate-900">{{ $rental->equipment->name }}</div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-[11px] whitespace-nowrap text-slate-700">
                                {{ $rental->rental_date->format('d/m/Y') }} - {{ $rental->due_date->format('d/m/Y') }}
                                <div class="text-[10px] text-slate-400">({{ $rental->duration_days }} Hari)</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($rental->total_cost, 0, ',', '.') }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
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
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('admin.rentals.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">
                                    Kelola &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400 text-xs">
                                Belum ada transaksi penyewaan yang tercatat di sistem.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
