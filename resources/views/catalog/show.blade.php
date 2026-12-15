@extends('layouts.app')

@section('title', $equipment->name . ' — GEARBOX')

@section('content')
<!-- Breadcrumbs -->
<div class="bg-white border-b border-slate-200 py-3 text-xs text-slate-500 font-mono">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center space-x-2">
        <a href="{{ route('home') }}" class="hover:text-blue-600 transition">BERANDA</a>
        <span>/</span>
        <a href="{{ route('catalog.index') }}" class="hover:text-blue-600 transition">KATALOG</a>
        <span>/</span>
        <span class="text-slate-900 font-bold uppercase truncate max-w-xs">{{ $equipment->name }}</span>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Column: Media & Spesifikasi Teknis (7 Cols) -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Frame Foto Peralatan Bersih (bg-white object-contain) -->
            <div class="bg-white rounded-lg border border-slate-200 overflow-hidden p-6 flex items-center justify-center relative aspect-[4/3]">
                <img src="{{ $equipment->image_url }}" alt="{{ $equipment->name }}" class="w-full h-full max-h-[380px] object-contain">
                <div class="absolute bottom-3 left-3">
                    <span class="px-2.5 py-1 rounded border border-slate-200 bg-white/90 text-slate-800 font-mono text-[10px] font-bold uppercase shadow-sm">
                        BRAND: {{ $equipment->brand }}
                    </span>
                </div>
            </div>

            <!-- Tabel Spesifikasi & Kelengkapan Paket -->
            <div class="bg-white rounded-lg border border-slate-200 p-6 shadow-sm">
                <div class="flex items-center space-x-2 mb-4 pb-2 border-b border-slate-100">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                    </svg>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900">
                        Spesifikasi & Rincian Kelengkapan Paket
                    </h3>
                </div>

                <div class="text-xs text-slate-700 leading-relaxed whitespace-pre-line bg-slate-50 p-4 rounded border border-slate-200 font-mono">
                    {{ $equipment->specifications ?: "Belum ada rincian spesifikasi tambahan untuk unit ini. Seluruh paket sewa dijamin siap digunakan dan telah melewati tahapan inspeksi sensor serta fungsi tombol sebelum diserahterimakan." }}
                </div>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 pt-4 border-t border-slate-100 font-mono text-[11px] text-slate-600">
                    <div class="flex items-center space-x-2">
                        <span class="text-blue-600 font-bold">[OK]</span>
                        <span>SENSOR TERKALIBRASI</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-blue-600 font-bold">[OK]</span>
                        <span>BATERAI TERISI PENUH</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-blue-600 font-bold">[OK]</span>
                        <span>TERMASUK HARDCASE/TAS</span>
                    </div>
                </div>
            </div>

            <!-- Ketentuan Sewa Teknis -->
            <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 text-xs text-slate-700 space-y-1.5">
                <div class="font-mono font-bold text-slate-900 uppercase">
                    KETENTUAN OPERASIONAL SEWA
                </div>
                <ul class="list-disc list-inside space-y-1 text-slate-600 pl-1 text-[11px]">
                    <li>Wajib melampirkan minimal 2 kartu identitas resmi asli saat serah terima unit di hub.</li>
                    <li>Durasi sewa minimal adalah 1 hari (24 jam) terhitung dari waktu pengambilan unit.</li>
                    <li>Keterlambatan pengembalian unit dikenakan denda overcharge per jam sesuai kebijakan rental.</li>
                </ul>
            </div>

        </div>

        <!-- Right Column: Form Pengajuan Sewa & Kalkulator (5 Cols) -->
        <div class="lg:col-span-5">
            <div class="sticky top-20 bg-white rounded-lg border border-slate-200 shadow-sm p-6">
                
                <!-- Header Info -->
                <div class="flex items-center justify-between mb-2">
                    <span class="px-2 py-0.5 rounded border border-slate-300 bg-slate-50 text-[10px] font-mono font-bold uppercase text-slate-700">
                        {{ $equipment->category->name }}
                    </span>

                    @if($equipment->stock > 0)
                        <span class="px-2 py-0.5 rounded border border-blue-200 bg-blue-50 text-[10px] font-mono font-bold text-blue-600">
                            TERSEDIA ({{ $equipment->stock }} UNIT)
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded border border-slate-200 bg-slate-100 text-[10px] font-mono text-slate-400 line-through">
                            STOK HABIS
                        </span>
                    @endif
                </div>

                <h1 class="text-xl font-bold text-slate-900 tracking-tight mb-1">
                    {{ $equipment->name }}
                </h1>
                <div class="font-mono text-xs text-slate-400 uppercase mb-4">
                    BRAND: {{ $equipment->brand }} | UNIT ID: EQ-{{ str_pad($equipment->id, 3, '0', STR_PAD_LEFT) }}
                </div>

                <!-- Price Box -->
                <div class="bg-slate-50 p-3.5 rounded-lg border border-slate-200 mb-5 flex items-baseline justify-between">
                    <div>
                        <span class="text-[10px] font-mono font-semibold uppercase text-slate-400 block">Tarif Sewa Reguler</span>
                        <div class="font-mono text-xl font-bold text-blue-700 mt-0.5">
                            Rp {{ number_format($equipment->daily_rate, 0, ',', '.') }}
                            <span class="text-[11px] font-normal text-slate-500">/ HARI</span>
                        </div>
                    </div>
                    <div class="font-mono text-[10px] font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">
                        NON-DEPOSIT
                    </div>
                </div>

                <!-- Form Pengajuan Sewa -->
                @if($equipment->stock > 0)
                    @auth
                        @if(auth()->user()->isCustomer())
                            <form action="{{ route('rentals.store', $equipment->id) }}" method="POST" class="space-y-4" id="rental-form">
                                @csrf

                                <!-- Tanggal Mulai Sewa -->
                                <div>
                                    <label for="rental_date" class="block font-mono text-[11px] font-bold uppercase text-slate-700 mb-1">
                                        Tanggal Mulai Sewa
                                    </label>
                                    <input type="date" id="rental_date" name="rental_date"
                                        min="{{ date('Y-m-d') }}"
                                        value="{{ old('rental_date', date('Y-m-d')) }}"
                                        required
                                        onchange="calculateTotal()"
                                        class="block w-full px-3 py-2 border border-slate-300 rounded-md text-xs font-mono text-slate-800 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600">
                                </div>

                                <!-- Tanggal Batas Pengembalian -->
                                <div>
                                    <label for="due_date" class="block font-mono text-[11px] font-bold uppercase text-slate-700 mb-1">
                                        Tanggal Batas Pengembalian
                                    </label>
                                    <input type="date" id="due_date" name="due_date"
                                        min="{{ date('Y-m-d') }}"
                                        value="{{ old('due_date', date('Y-m-d', strtotime('+1 day'))) }}"
                                        required
                                        onchange="calculateTotal()"
                                        class="block w-full px-3 py-2 border border-slate-300 rounded-md text-xs font-mono text-slate-800 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600">
                                </div>

                                <!-- Ringkasan Kalkulasi Biaya (Live JavaScript) -->
                                <div class="p-3.5 bg-slate-50 rounded-lg border border-slate-200 font-mono text-xs space-y-2">
                                    <div class="flex justify-between text-slate-500 text-[11px]">
                                        <span>DURASI OPERASIONAL:</span>
                                        <span id="calc-days" class="font-bold text-slate-900">1 HARI</span>
                                    </div>
                                    <div class="flex justify-between text-slate-500 text-[11px]">
                                        <span>TARIF HARIAN:</span>
                                        <span class="text-slate-900">Rp {{ number_format($equipment->daily_rate, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="p-2.5 rounded bg-white border border-slate-200 text-center font-mono text-xs">
                                        <span class="text-slate-500 text-[10px] block uppercase mb-0.5">Rincian Perhitungan</span>
                                        <span id="calc-formula" class="font-bold text-slate-900">
                                            Rp {{ number_format($equipment->daily_rate, 0, ',', '.') }} &times; 1 Hari = Rp {{ number_format($equipment->daily_rate, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="pt-2 border-t border-slate-200 flex justify-between items-baseline">
                                        <span class="font-bold uppercase text-slate-900">TOTAL ESTIMASI:</span>
                                        <span id="calc-total" class="font-black text-blue-700 text-sm">
                                            Rp {{ number_format($equipment->daily_rate, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <button type="submit" class="w-full py-3 px-4 rounded-md bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs uppercase tracking-wider transition shadow-sm flex items-center justify-center space-x-2">
                                    <span>AJUKAN PENYEWAAN SEKARANG</span>
                                </button>
                            </form>
                        @else
                            <div class="p-3.5 rounded-lg bg-blue-50 border border-blue-200 text-xs text-blue-800">
                                <span class="font-bold uppercase font-mono">MODE ADMIN:</span> Anda sedang masuk sebagai administrator. Pengelolaan stok dan transaksi dilakukan melalui panel admin.
                            </div>
                        @endif
                    @else
                        <!-- Guest Prompt -->
                        <div class="space-y-2.5">
                            <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-700 leading-relaxed">
                                <span class="font-bold text-slate-900">Ingin menyewa peralatan ini?</span> Silakan masuk ke akun atau buat akun baru untuk memproses jadwal sewa.
                            </div>
                            <a href="{{ route('login') }}" class="w-full py-2.5 px-3 rounded-md bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider text-center block transition">
                                Masuk untuk Mengajukan Sewa
                            </a>
                            <a href="{{ route('register') }}" class="w-full py-2 px-3 rounded-md bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-bold text-xs uppercase tracking-wider text-center block transition">
                                Buat Akun Penyewa Baru
                            </a>
                        </div>
                    @endauth
                @else
                    <!-- Out of stock notice (Neutral) -->
                    <div class="p-4 rounded-lg bg-slate-100 border border-slate-200 text-center space-y-1">
                        <div class="text-slate-800 font-bold text-xs uppercase font-mono">Unit Sedang Tidak Tersedia</div>
                        <p class="text-[11px] text-slate-500 leading-snug">
                            Seluruh stok fisik unit ini sedang berada dalam masa sewa aktif. Silakan hubungi kami untuk reservasi periode berikutnya.
                        </p>
                    </div>
                @endif

            </div>
        </div>

    </div>
</div>

<script>
    const dailyRate = {{ (int) $equipment->daily_rate }};

    function calculateTotal() {
        const rentalDateInput = document.getElementById('rental_date');
        const dueDateInput = document.getElementById('due_date');

        if (!rentalDateInput || !dueDateInput) return;

        const start = new Date(rentalDateInput.value);
        const end = new Date(dueDateInput.value);

        if (isNaN(start.getTime()) || isNaN(end.getTime())) return;

        if (end < start) {
            dueDateInput.value = rentalDateInput.value;
            calculateTotal();
            return;
        }

        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // inclusive of start day
        const total = diffDays * dailyRate;

        document.getElementById('calc-days').innerText = diffDays + ' HARI';
        const formattedDaily = 'Rp ' + dailyRate.toLocaleString('id-ID');
        const formattedTotal = 'Rp ' + total.toLocaleString('id-ID');
        const formulaElem = document.getElementById('calc-formula');
        if (formulaElem) {
            formulaElem.innerText = formattedDaily + ' \u00D7 ' + diffDays + ' Hari = ' + formattedTotal;
        }
        document.getElementById('calc-total').innerText = formattedTotal;
    }

    document.addEventListener('DOMContentLoaded', calculateTotal);
</script>
@endsection
