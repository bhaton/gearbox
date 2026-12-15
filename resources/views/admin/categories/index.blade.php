@extends('layouts.admin')

@section('title', 'Manajemen Kategori — GEARBOX Admin')
@section('header-title', 'Kategori Peralatan')

@section('content')
<div class="space-y-6">
    
    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Kategori Peralatan Kamera & Event</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola taksonomi kategori untuk pengelompokan katalog peralatan sewa</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition space-x-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            <span>Tambah Kategori Baru</span>
        </a>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-lg border border-slate-200 shadow-sm overflow-hidden">
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider border-b border-slate-200 text-[10px]">
                        <th class="px-4 py-3.5">ID</th>
                        <th class="px-4 py-3.5">NAMA KATEGORI</th>
                        <th class="px-4 py-3.5">DESKRIPSI</th>
                        <th class="px-4 py-3.5">JUMLAH UNIT</th>
                        <th class="px-4 py-3.5 text-right">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3.5 text-sm font-mono font-semibold text-slate-400 whitespace-nowrap">
                                #{{ $category->id }}
                            </td>
                            <td class="px-4 py-3.5 text-sm font-bold text-slate-900 whitespace-nowrap">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="hover:text-blue-600 transition">
                                    {{ $category->name }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5 text-sm text-slate-500 max-w-xs truncate">
                                {{ $category->description ?: '—' }}
                            </td>
                            <td class="px-4 py-3.5 text-sm whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-mono font-medium {{ $category->equipments_count > 0 ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                                    {{ $category->equipments_count }} Unit
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-sm text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded border border-slate-300 bg-white text-xs font-semibold text-[#111827] hover:border-[#2563EB] hover:text-[#2563EB] transition shadow-sm" title="Edit Kategori">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ $category->name }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded border border-slate-300 bg-white text-xs font-semibold text-slate-600 hover:bg-[#111827] hover:text-white hover:border-[#111827] transition shadow-sm" title="Hapus Kategori">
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
                            <td colspan="5" class="py-10 text-center text-slate-400 text-xs">
                                Belum ada kategori peralatan yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
