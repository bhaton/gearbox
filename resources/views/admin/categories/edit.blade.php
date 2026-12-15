@extends('layouts.admin')

@section('title', 'Edit Kategori — ' . $category->name . ' — GEARBOX Admin')
@section('header-title', 'Edit Kategori Peralatan')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <div class="font-mono text-xs text-blue-600 font-semibold mb-1">#CAT-{{ str_pad($category->id, 2, '0', STR_PAD_LEFT) }}</div>
            <h2 class="text-xl font-bold text-slate-900 tracking-tight">Perbarui Kategori: {{ $category->name }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">Edit nama dan deskripsi klasifikasi kategori peralatan</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            <span>Kembali ke Daftar</span>
        </a>
    </div>

    <div class="bg-white rounded-lg border border-slate-200 p-6 sm:p-8">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                    Nama Kategori <span class="text-slate-400">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required
                    class="block w-full py-2.5 px-3.5 border border-slate-200 rounded-lg text-xs text-slate-800 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                    Deskripsi Kategori <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                </label>
                <textarea id="description" name="description" rows="4"
                    class="block w-full py-2.5 px-3.5 border border-slate-200 rounded-lg text-xs text-slate-800 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">{{ old('description', $category->description) }}</textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="{{ route('admin.categories.index') }}" class="px-4 py-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition">
                    Perbarui Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
