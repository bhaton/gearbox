@extends('layouts.admin')

@section('title', 'Manajemen Peralatan — GEARBOX Admin')
@section('header-title', 'Koleksi Peralatan Kamera & Event')

@section('content')
<div class="space-y-5">
    
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold uppercase tracking-tight text-slate-900">
                Koleksi Peralatan Kamera & Event
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola seluruh data kamera, lensa, lighting, dan perlengkapan sewa</p>
        </div>
        <a href="{{ route('admin.equipments.create') }}" class="inline-flex items-center px-3.5 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs uppercase tracking-wider transition shadow-sm space-x-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            <span>Tambah Peralatan Baru</span>
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-3 rounded-lg border border-slate-200 shadow-none">
        <form action="{{ route('admin.equipments.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
            <div class="sm:col-span-6 relative">
                <input type="text" name="search" value="{{ $search }}"
                    placeholder="Cari nama alat, merk, atau spesifikasi..."
                    class="block w-full px-3 py-1.5 border border-slate-300 rounded-md text-xs placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-600">
            </div>

            <div class="sm:col-span-4">
                <select name="category_id" class="block w-full py-1.5 px-3 border border-slate-300 rounded-md text-xs bg-white focus:outline-none focus:ring-1 focus:ring-blue-600">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2 flex items-center gap-1.5">
                <button type="submit" class="w-full py-1.5 px-3 rounded-md bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase font-mono transition">
                    Filter
                </button>
                @if(!empty($search) || !empty($categoryId))
                    <a href="{{ route('admin.equipments.index') }}" class="p-1.5 rounded-md border border-slate-300 text-slate-500 hover:bg-slate-100 text-xs">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Equipments Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-none overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider border-b border-slate-200 text-[10px]">
                        <th class="px-4 py-3.5">UNIT ALAT</th>
                        <th class="px-4 py-3.5">KATEGORI</th>
                        <th class="px-4 py-3.5">TARIF / HARI</th>
                        <th class="px-4 py-3.5">STOK</th>
                        <th class="px-4 py-3.5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($equipments as $equipment)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3.5 text-sm">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $equipment->image_url }}" alt="{{ $equipment->name }}" class="w-10 h-10 rounded object-contain bg-white flex-shrink-0 border border-slate-200">
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.equipments.edit', $equipment->id) }}" class="font-bold text-slate-900 hover:text-blue-600 transition truncate block" title="Edit {{ $equipment->name }}">
                                            {{ $equipment->name }}
                                        </a>
                                        <div class="font-mono text-[11px] text-slate-400">
                                            {{ $equipment->brand }} • ID: EQ-{{ str_pad($equipment->id, 3, '0', STR_PAD_LEFT) }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-sm whitespace-nowrap">
                                <span class="inline-block px-2.5 py-0.5 rounded border border-slate-300 bg-slate-50 text-[11px] font-semibold text-slate-700">
                                    {{ $equipment->category->name }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-sm font-mono font-bold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($equipment->daily_rate, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 text-sm whitespace-nowrap">
                                @if($equipment->stock > 0)
                                    <span class="inline-block px-2.5 py-0.5 rounded border border-blue-200 bg-blue-50 text-[#2563EB] font-mono text-[11px] font-medium">
                                        {{ $equipment->stock }} Unit
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-0.5 rounded border border-slate-200 bg-slate-100 text-slate-400 font-mono text-[11px] line-through">
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-sm text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.equipments.edit', $equipment->id) }}" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded border border-slate-300 bg-white text-xs font-semibold text-[#111827] hover:border-[#2563EB] hover:text-[#2563EB] transition shadow-sm" title="Edit Unit Peralatan">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    <form action="{{ route('admin.equipments.destroy', $equipment->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus unit {{ $equipment->name }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded border border-slate-300 bg-white text-xs font-semibold text-slate-600 hover:bg-[#111827] hover:text-white hover:border-[#111827] transition shadow-sm" title="Hapus Unit Peralatan">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                Belum ada peralatan yang tersimpan dalam sistem.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($equipments->hasPages())
            <div class="p-3 border-t border-slate-100">
                {{ $equipments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
