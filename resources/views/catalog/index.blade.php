@extends('layouts.app')

@section('title', 'Katalog Peralatan — GEARBOX')

@section('content')
<!-- Header Ringkas Sejajar -->
<div class="bg-[#111827] text-white py-6 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-white">
                    Katalog Peralatan Kamera & Event
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">Koleksi kamera mirrorless, lensa, lighting studio, dan stabilizer produksi</p>
            </div>
            <div class="flex items-center space-x-3 text-xs">
                <span class="font-mono text-[11px] text-slate-400 border border-slate-800 px-3 py-1.5 rounded bg-slate-900">
                    TOTAL: <strong class="text-blue-400">{{ $equipments->total() }}</strong> MODEL UNIT
                </span>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Toolbar Filter 1 Baris Menyatu -->
    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-sm mb-8">
        <form action="{{ route('catalog.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
            
            <!-- Input Pencarian -->
            <div class="sm:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </div>
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari kamera, lensa, lighting, audio..."
                    class="block w-full pl-9 pr-3 py-2 border border-slate-300 rounded-md text-xs placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600">
            </div>

            <!-- Dropdown Kategori -->
            <div class="sm:col-span-3">
                <select name="category" class="block w-full py-2 px-3 border border-slate-300 rounded-md text-xs bg-white focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600">
                    <option value="">Kategori (Semua)</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>
                            {{ $category->name }} ({{ $category->equipments_count }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Dropdown Filter Ketersediaan -->
            <div class="sm:col-span-2">
                <select name="availability" class="block w-full py-2 px-3 border border-slate-300 rounded-md text-xs bg-white focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600">
                    <option value="">Ketersediaan (Semua)</option>
                    <option value="tersedia" {{ ($availability ?? '') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="habis" {{ ($availability ?? '') === 'habis' ? 'selected' : '' }}>Habis</option>
                </select>
            </div>

            <!-- Tombol Filter & Reset -->
            <div class="sm:col-span-2 flex items-center gap-1.5">
                <button type="submit" class="w-full py-2 px-4 rounded-md text-xs font-bold uppercase tracking-wider bg-blue-600 hover:bg-blue-700 text-white transition shadow-sm">
                    Filter
                </button>
                @if(!empty($search) || !empty($categoryId) || !empty($availability))
                    <a href="{{ route('catalog.index') }}" title="Reset Filter" class="p-2 rounded-md border border-slate-300 text-slate-500 hover:bg-slate-100 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Active Filter Indicators -->
    @if(!empty($search) || !empty($categoryId) || !empty($availability))
        <div class="flex items-center space-x-2 mb-6 text-xs text-slate-500 font-mono">
            <span>FILTER AKTIF:</span>
            @if(!empty($search))
                <span class="inline-flex items-center px-2 py-0.5 rounded border border-blue-200 bg-blue-50 text-blue-700 text-[11px]">
                    "{{ $search }}"
                </span>
            @endif
            @if(!empty($categoryId))
                @php $catSelected = $categories->firstWhere('id', $categoryId); @endphp
                @if($catSelected)
                    <span class="inline-flex items-center px-2 py-0.5 rounded border border-slate-300 bg-slate-100 text-slate-800 text-[11px]">
                        {{ strtoupper($catSelected->name) }}
                    </span>
                @endif
            @endif
            @if(!empty($availability))
                <span class="inline-flex items-center px-2 py-0.5 rounded border border-slate-300 bg-slate-100 text-slate-800 text-[11px]">
                    STATUS: {{ strtoupper($availability) }}
                </span>
            @endif
        </div>
    @endif

    <!-- Grid 4 Kolom: Equipment Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse($equipments as $item)
            <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-none hover:border-blue-500 transition duration-150 flex flex-col group">
                
                <!-- Frame Foto Alat Bersih (Aspect 4/3 bg-white object-contain) -->
                <div class="relative aspect-[4/3] bg-white border-b border-slate-200 p-4 flex items-center justify-center overflow-hidden">
                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" loading="lazy" decoding="async" class="w-full h-full object-contain">
                </div>

                <!-- Equipment Details -->
                <div class="p-4 flex flex-col flex-grow">
                    <!-- Row: Category Tag Boxed (Left) & Availability Badge (Right) -->
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="px-2 py-0.5 rounded border border-slate-300 bg-slate-50 text-[10px] font-mono font-bold uppercase text-slate-700">
                            {{ $item->category->name }}
                        </span>

                        @if($item->stock > 0)
                            <span class="px-2 py-0.5 rounded border border-blue-200 bg-blue-50 text-[10px] font-mono font-bold text-blue-600">
                                TERSEDIA
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded border border-slate-200 bg-slate-100 text-[10px] font-mono text-slate-400 line-through">
                                HABIS
                            </span>
                        @endif
                    </div>

                    <!-- Title & Brand -->
                    <div class="text-[11px] font-mono font-semibold uppercase text-slate-400">{{ $item->brand }}</div>
                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition line-clamp-1 mt-0.5">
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
        @empty
            <div class="col-span-1 sm:col-span-2 lg:col-span-4 text-center py-16 bg-white rounded-lg border border-dashed border-slate-300">
                <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
                <div class="text-sm font-bold text-slate-700">Peralatan Tidak Ditemukan</div>
                <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain atau ubah filter kategori pencarian.</p>
                <a href="{{ route('catalog.index') }}" class="mt-4 inline-block px-4 py-2 rounded-md bg-slate-900 text-white font-bold text-xs uppercase tracking-wider hover:bg-slate-800 transition">
                    Tampilkan Semua Unit
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $equipments->links() }}
    </div>

</div>
@endsection
