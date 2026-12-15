@extends('layouts.admin')

@section('title', 'Edit Peralatan — ' . $equipment->name . ' — GEARBOX Admin')
@section('header-title', 'Edit Data Peralatan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <span class="font-mono text-xs text-blue-600 bg-blue-50 px-2 py-0.5 rounded border border-blue-200">#GB-EQ{{ str_pad($equipment->id, 3, '0', STR_PAD_LEFT) }}</span>
                <span class="text-xs text-slate-400">•</span>
                <span class="text-xs text-slate-500 font-medium">{{ $equipment->brand }}</span>
            </div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight mt-1">{{ $equipment->name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui spesifikasi teknis, inventaris stok fisik, atau foto unit peralatan</p>
        </div>
        <a href="{{ route('admin.equipments.index') }}" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <div class="bg-white rounded-lg border border-slate-200 p-6 sm:p-8">
        <form action="{{ route('admin.equipments.update', $equipment->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Category & Brand Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="category_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kategori Peralatan <span class="text-slate-400">*</span>
                    </label>
                    <select id="category_id" name="category_id" required class="block w-full py-2.5 px-3.5 border border-slate-200 rounded-lg text-xs bg-white text-slate-800 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $equipment->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="brand" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Merk / Pabrikan <span class="text-slate-400">*</span>
                    </label>
                    <input type="text" id="brand" name="brand" value="{{ old('brand', $equipment->brand) }}" required
                        class="block w-full py-2.5 px-3.5 border border-slate-200 rounded-lg text-xs text-slate-800 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                </div>
            </div>

            <!-- Name Field -->
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nama Peralatan <span class="text-slate-400">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $equipment->name) }}" required
                    class="block w-full py-2.5 px-3.5 border border-slate-200 rounded-lg text-xs text-slate-800 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
            </div>

            <!-- Daily Rate & Stock Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="daily_rate" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Tarif Sewa Harian (Rupiah) <span class="text-slate-400">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-mono font-semibold text-slate-400">Rp</span>
                        <input type="number" id="daily_rate" name="daily_rate" value="{{ old('daily_rate', $equipment->daily_rate) }}" min="0" required
                            class="block w-full pl-10 pr-3.5 py-2.5 border border-slate-200 rounded-lg text-xs font-mono text-slate-800 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    </div>
                </div>

                <div>
                    <label for="stock" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Jumlah Stok Fisik <span class="text-slate-400">*</span>
                    </label>
                    <input type="number" id="stock" name="stock" value="{{ old('stock', $equipment->stock) }}" min="0" required
                        class="block w-full py-2.5 px-3.5 border border-slate-200 rounded-lg text-xs font-mono text-slate-800 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                </div>
            </div>

            <!-- Existing Image Preview & Upload -->
            <div class="p-5 rounded-lg bg-slate-50 border border-slate-200 space-y-4">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                    Foto Unit Saat Ini
                </label>

                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    <img src="{{ $equipment->image_url }}" alt="{{ $equipment->name }}" class="w-20 h-20 rounded-lg object-contain bg-white border border-slate-200 flex-shrink-0 p-1">
                    
                    <div class="flex-grow space-y-1">
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/webp"
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-slate-200 rounded-lg bg-white">
                        <p class="text-[11px] text-slate-400">Pilih gambar baru untuk mengganti foto saat ini (JPG, PNG, WEBP, maks 2MB).</p>
                    </div>
                </div>

                @if($equipment->image)
                    <div class="pt-3 border-t border-slate-200 flex items-center">
                        <label class="flex items-center text-xs text-slate-700 font-medium cursor-pointer">
                            <input type="checkbox" name="delete_image" value="1" class="w-4 h-4 text-blue-600 rounded border-slate-300 mr-2 focus:ring-blue-500">
                            <span>Hapus foto saat ini dan gunakan gambar default</span>
                        </label>
                    </div>
                @endif
            </div>

            <!-- Specifications -->
            <div>
                <label for="specifications" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                    Spesifikasi & Rincian Kelengkapan Paket
                </label>
                <textarea id="specifications" name="specifications" rows="5"
                    class="block w-full py-2.5 px-3.5 border border-slate-200 rounded-lg text-xs text-slate-800 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">{{ old('specifications', $equipment->specifications) }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('admin.equipments.index') }}" class="px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition shadow-sm">
                    Perbarui Peralatan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
