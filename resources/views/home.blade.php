@extends('layouts.app')

@section('title', 'GEARBOX — Sewa Kamera, Lensa & Peralatan Produksi')

@section('content')
<!-- Hero Section (Carbon Black #111827) -->
<section class="bg-[#111827] text-white border-b border-slate-800 py-10 lg:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <!-- Left Hero Content -->
            <div class="lg:col-span-7 space-y-4">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-white uppercase leading-tight">
                    PRO EQUIPMENT RENTAL FOR <span class="text-blue-500">VISUAL CREATORS</span>
                </h1>

                <p class="text-slate-300 text-xs sm:text-sm max-w-xl leading-relaxed">
                    Wujudkan hasil visual terbaik dengan koleksi kamera mirrorless, lensa sinematik, lighting studio, dan perangkat audio profesional. Semua unit terkalibrasi, terawat rutin, dan siap pakai untuk produksi film, konten komersial, maupun liputan event Anda.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('catalog.index') }}" class="px-5 py-2.5 rounded-md text-xs font-bold uppercase tracking-wider bg-blue-600 hover:bg-blue-700 text-white transition shadow-sm inline-flex items-center space-x-2">
                        <span>Jelajahi Katalog Peralatan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="px-4 py-2.5 rounded-md text-xs font-bold uppercase tracking-wider bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition">
                            Daftar Akun
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-md text-xs font-bold uppercase tracking-wider bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition">
                            Buka Dashboard Saya
                        </a>
                    @endguest
                </div>
            </div>

            <!-- Right Hero Technical Stat Cards -->
            <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                
                <!-- Kartu Ringkasan 1: Koleksi Peralatan -->
                <div class="p-4 rounded-lg bg-slate-900 border border-slate-800">
                    <span class="text-[10px] font-mono tracking-widest text-slate-400 uppercase block">KOLEKSI UNIT</span>
                    <div class="font-mono text-3xl font-black text-white mt-1">
                        {{ $totalEquipments }} <span class="text-xs font-normal text-blue-400">MODEL</span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1 leading-snug">
                        Koleksi kamera mirrorless, lensa, lighting, dan stabilizer terkalibrasi.
                    </p>
                </div>

                <!-- Kartu Ringkasan 2: Kategori Peralatan -->
                <div class="p-4 rounded-lg bg-slate-900 border border-slate-800">
                    <span class="text-[10px] font-mono tracking-widest text-slate-400 uppercase block">KATEGORI PRODUKSI</span>
                    <div class="font-mono text-3xl font-black text-white mt-1">
                        {{ $totalCategories }} <span class="text-xs font-normal text-blue-400">KATEGORI</span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1 leading-snug">
                        Klasifikasi peralatan terstruktur untuk memudahkan perencanaan proyek.
                    </p>
                </div>

                <!-- Technical Specification Banner -->
                <div class="p-3.5 rounded-lg bg-slate-900/60 border border-slate-800 sm:col-span-2 flex items-center justify-between text-xs font-mono text-slate-400">
                    <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                        <span>QUALITY CONTROL 100% TERINSPEKSI SEBELUM SERAH TERIMA</span>
                    </div>
                    <span class="text-[10px] text-blue-400 uppercase font-bold">READY TO SHOOT</span>
                </div>

            </div>

        </div>
    </div>
</section>

<!-- Section Slider Otomatis Seluruh Katalog Peralatan (Hardware-Accelerated CSS Marquee) -->
<section class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-3 border-b border-slate-200">
        <div>
            <div class="flex items-center space-x-2">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                <h2 class="text-lg font-bold uppercase tracking-tight text-slate-900">Katalog Peralatan Pilihan</h2>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">Koleksi kamera mirrorless, lensa sinematik, lighting studio, dan perlengkapan produksi audio-visual</p>
        </div>
        <div>
            <!-- Link ke Semua Katalog -->
            <a href="{{ route('catalog.index') }}" class="text-xs font-mono font-bold uppercase text-blue-600 hover:text-blue-700 transition flex items-center space-x-1">
                <span>SEMUA KATALOG</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Carousel Container with Floating Left/Right Navigation & Edge Fade Mask -->
    <div class="relative group/carousel py-3">
        
        <!-- Floating Left Arrow Button -->
        <button type="button" id="carousel-prev" 
            class="absolute left-1 sm:left-2 top-1/2 -translate-y-1/2 z-30 w-11 h-11 rounded-full bg-white/95 hover:bg-slate-900 text-slate-800 hover:text-white border border-slate-300 hover:border-slate-900 shadow-lg flex items-center justify-center transition-all duration-200 focus:outline-none"
            title="Geser ke kiri" aria-label="Geser ke kiri">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
            </svg>
        </button>

        <!-- Floating Right Arrow Button -->
        <button type="button" id="carousel-next" 
            class="absolute right-1 sm:right-2 top-1/2 -translate-y-1/2 z-30 w-11 h-11 rounded-full bg-white/95 hover:bg-slate-900 text-slate-800 hover:text-white border border-slate-300 hover:border-slate-900 shadow-lg flex items-center justify-center transition-all duration-200 focus:outline-none"
            title="Geser ke kanan" aria-label="Geser ke kanan">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
            </svg>
        </button>

        <!-- Marquee Mask Viewport -->
        <div class="marquee-wrapper relative overflow-hidden">
            <div id="marquee-shifter" class="transition-transform duration-500 ease-out will-change-transform">
                <div id="marquee-track" class="marquee-track">
                    @forelse([1, 2] as $set)
                        @foreach($featuredEquipments as $item)
                            <div class="w-[280px] sm:w-[310px] flex-shrink-0 bg-white rounded-lg border border-slate-200 overflow-hidden shadow-none hover:border-blue-500 transition duration-150 flex flex-col group/card">
                                
                                <!-- Frame Foto Alat Bersih (Aspect 4/3 bg-white object-contain) -->
                                <div class="relative aspect-[4/3] bg-white border-b border-slate-200 p-4 flex items-center justify-center overflow-hidden">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy" decoding="async" class="w-full h-full object-contain pointer-events-none select-none">
                                </div>

                                <!-- Equipment Details -->
                                <div class="p-4 flex flex-col flex-grow">
                                    <!-- Row: Category Tag Boxed (Left) & Availability Badge (Right) -->
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <span class="px-2 py-0.5 rounded border border-slate-300 bg-slate-50 text-[10px] font-mono font-bold uppercase text-slate-700 truncate max-w-[150px]">
                                            {{ $item->category->name }}
                                        </span>

                                        @if($item->stock > 0)
                                            <span class="px-2 py-0.5 rounded border border-blue-200 bg-blue-50 text-[10px] font-mono font-bold text-blue-600 whitespace-nowrap">
                                                TERSEDIA
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded border border-slate-200 bg-slate-100 text-[10px] font-mono text-slate-400 line-through whitespace-nowrap">
                                                HABIS
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Title & Brand -->
                                    <div class="text-[11px] font-mono font-semibold uppercase text-slate-400">{{ $item->brand }}</div>
                                    <h3 class="text-sm font-bold text-slate-900 group-hover/card:text-blue-600 transition line-clamp-1 mt-0.5" title="{{ $item->name }}">
                                        <a href="{{ route('catalog.show', $item->id) }}">{{ $item->name }}</a>
                                    </h3>

                                    <!-- Monospace Specification Block -->
                                    <div class="mt-3 p-2.5 rounded bg-slate-50 border border-slate-200 text-[11px] font-mono text-slate-600 space-y-1">
                                        <div class="flex justify-between">
                                            <span class="text-slate-400">UNIT ID</span>
                                            <span class="font-bold text-slate-800">EQ-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-slate-400">STOK FISIK</span>
                                            <span class="font-bold {{ $item->stock > 0 ? 'text-slate-800' : 'text-slate-400' }}">{{ $item->stock }} UNIT</span>
                                        </div>
                                        <div class="flex justify-between pt-1 border-t border-slate-200">
                                            <span class="text-slate-400 uppercase">Tarif Sewa Harian</span>
                                            <span class="font-bold text-blue-700">Rp {{ number_format($item->daily_rate, 0, ',', '.') }}</span>
                                        </div>
                                    </div>

                                    <!-- Action Button: Full-width Solid Cobalt Blue #2563EB -->
                                    <div class="mt-4 pt-2">
                                        <a href="{{ route('catalog.show', $item->id) }}" class="w-full flex items-center justify-center py-2 px-3 rounded-md text-xs font-bold uppercase tracking-wider bg-blue-600 hover:bg-blue-700 text-white transition shadow-sm">
                                            <span>SEWA SEKARANG</span>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        @endforeach
                    @empty
                        <div class="w-full text-center py-10 bg-white rounded-lg border border-dashed border-slate-300 text-slate-400 text-xs">
                            Belum ada peralatan yang ditambahkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hardware-Accelerated CSS Marquee Styling (Slow & Relaxed Pace) -->
<style>
    @keyframes gearbox-slide-marquee {
        0% {
            transform: translate3d(0, 0, 0);
        }
        100% {
            transform: translate3d(-50%, 0, 0);
        }
    }

    .marquee-track {
        display: flex;
        gap: 1.25rem;
        width: max-content;
        will-change: transform;
        animation: gearbox-slide-marquee 120s linear infinite;
    }

    /* Pause on hover secara instan & bebas jeda */
    .group\/carousel:hover .marquee-track,
    .marquee-track:hover,
    .marquee-track.is-paused {
        animation-play-state: paused !important;
    }

    /* Efek gradien halus di ujung kiri dan kanan */
    .marquee-wrapper {
        mask-image: linear-gradient(to right, transparent 0%, black 3%, black 97%, transparent 100%);
        -webkit-mask-image: linear-gradient(to right, transparent 0%, black 3%, black 97%, transparent 100%);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const track = document.getElementById('marquee-track');
        const shifter = document.getElementById('marquee-shifter');
        const prevBtn = document.getElementById('carousel-prev');
        const nextBtn = document.getElementById('carousel-next');

        if (!track || !shifter) return;

        let shiftX = 0;
        let resumeTimer = null;

        // Fungsi jeda sementara saat tombol ditekan agar user bisa memeriksa unit
        function pauseTemporarily(ms = 4000) {
            track.classList.add('is-paused');
            if (resumeTimer) clearTimeout(resumeTimer);
            resumeTimer = setTimeout(function () {
                track.classList.remove('is-paused');
            }, ms);
        }

        // Tombol Geser Kiri Manual (Prev)
        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                pauseTemporarily(4000);
                shiftX += 330;
                shifter.style.transform = `translate3d(${shiftX}px, 0, 0)`;
            });
        }

        // Tombol Geser Kanan Manual (Next)
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                pauseTemporarily(4000);
                shiftX -= 330;
                shifter.style.transform = `translate3d(${shiftX}px, 0, 0)`;
            });
        }

        // Dukungan Sentuh Mobile / Tablet
        const wrapper = document.querySelector('.marquee-wrapper');
        if (wrapper) {
            wrapper.addEventListener('touchstart', function () {
                track.classList.add('is-paused');
            }, { passive: true });

            wrapper.addEventListener('touchend', function () {
                pauseTemporarily(2500);
            }, { passive: true });
        }
    });
</script>
@endsection
