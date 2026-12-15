@extends('layouts.app')

@section('title', 'Profil Saya — GEARBOX')

@section('content')
<!-- Header Banner (Carbon Black #111827) -->
<div class="bg-[#111827] text-white py-6 border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-white">
            Profil & Informasi Akun
        </h1>
        <p class="text-xs text-slate-400 mt-0.5">Kelola data identitas pribadi, kontak nomor WhatsApp, dan foto profil Anda</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: User Identity Card (4 Cols) -->
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-white rounded-lg border border-slate-200 p-6 shadow-none text-center">
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-lg object-cover border border-slate-300 mx-auto bg-slate-900 mb-3">

                <h2 class="text-base font-bold text-slate-900 tracking-tight">{{ $user->name }}</h2>
                <div class="text-xs text-slate-500 mt-0.5">{{ $user->email }}</div>

                <div class="mt-2.5">
                    <span class="px-2.5 py-0.5 rounded border border-blue-200 bg-blue-50 text-blue-700 text-xs font-semibold uppercase">
                        Role: {{ $user->role }}
                    </span>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100 text-left text-xs space-y-2">
                    <div class="flex justify-between text-slate-600">
                        <span class="text-slate-400">Nomor WhatsApp:</span>
                        <span class="font-medium text-slate-900">{{ $user->phone ?: 'Tidak diisi' }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span class="text-slate-400">Terdaftar:</span>
                        <span class="text-slate-900">{{ $user->created_at ? $user->created_at->format('d/m/Y') : '—' }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span class="text-slate-400">Total Transaksi:</span>
                        <span class="font-bold text-blue-600">{{ $user->rentals()->count() }} kali</span>
                    </div>
                </div>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-lg p-3.5 text-xs text-slate-600">
                <span class="font-bold text-slate-800">Catatan:</span> Kontak nomor telepon/WhatsApp digunakan oleh hub operasional untuk koordinasi serah terima peralatan.
            </div>
        </div>

        <!-- Right: Edit Form Card (8 Cols) -->
        <div class="lg:col-span-8">
            <div class="bg-white rounded-lg border border-slate-200 p-6 shadow-none">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-5 pb-2.5 border-b border-slate-100">
                    Perbarui Informasi Pribadi
                </h3>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <!-- Name Field -->
                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                            Nama Lengkap <span class="text-slate-400">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                            class="block w-full py-2 px-3 border border-slate-300 rounded-md text-xs focus:ring-1 focus:ring-blue-600">
                    </div>

                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                            Alamat Email <span class="text-slate-400">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="block w-full py-2 px-3 border border-slate-300 rounded-md text-xs focus:ring-1 focus:ring-blue-600">
                    </div>

                    <!-- Phone Field -->
                    <div>
                        <label for="phone" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                            Nomor Telepon / WhatsApp
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                            placeholder="0812xxxxxxxx"
                            class="block w-full py-2 px-3 border border-slate-300 rounded-md text-xs focus:ring-1 focus:ring-blue-600">
                    </div>

                    <!-- Avatar Upload -->
                    <div class="p-4 rounded-lg bg-slate-50 border border-slate-200 space-y-3">
                        <label class="block text-xs font-semibold uppercase text-slate-700">
                            Foto Profil / Avatar
                        </label>

                        <div class="flex items-center gap-3">
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-12 h-12 rounded object-cover border border-slate-300 bg-slate-900">
                            
                            <div class="flex-grow space-y-1">
                                <input type="file" name="avatar" id="avatar" accept="image/jpeg,image/png,image/jpg,image/webp"
                                    class="block w-full text-xs text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded file:border file:border-slate-300 file:text-xs file:bg-white file:text-slate-700 hover:file:bg-slate-50 cursor-pointer">
                                <p class="text-[11px] text-slate-400">Format: JPG, PNG, WEBP (maks. 2MB).</p>
                            </div>
                        </div>

                        @if($user->avatar)
                            <div class="pt-2 border-t border-slate-200">
                                <label class="flex items-center text-xs text-slate-700 cursor-pointer">
                                    <input type="checkbox" name="delete_avatar" value="1" class="w-3.5 h-3.5 text-blue-600 rounded border-slate-300 mr-2 focus:ring-blue-500">
                                    <span>Hapus foto profil saat ini</span>
                                </label>
                            </div>
                        @endif
                    </div>

                    <!-- Optional Password Change Section -->
                    <div class="pt-3 border-t border-slate-100">
                        <h4 class="text-xs font-semibold uppercase text-slate-700 mb-2">
                            Ubah Kata Sandi <span class="text-slate-400 font-normal lowercase">(kosongkan jika tidak diubah)</span>
                        </h4>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label for="current_password" class="block text-[11px] font-semibold text-slate-500 mb-1">
                                    Sandi Saat Ini
                                </label>
                                <input type="password" id="current_password" name="current_password"
                                    class="block w-full py-1.5 px-2.5 border border-slate-300 rounded-md text-xs focus:ring-1 focus:ring-blue-600">
                            </div>

                            <div>
                                <label for="password" class="block text-[11px] font-semibold text-slate-500 mb-1">
                                    Sandi Baru
                                </label>
                                <input type="password" id="password" name="password"
                                    class="block w-full py-1.5 px-2.5 border border-slate-300 rounded-md text-xs focus:ring-1 focus:ring-blue-600">
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-[11px] font-semibold text-slate-500 mb-1">
                                    Konfirmasi Sandi
                                </label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="block w-full py-1.5 px-2.5 border border-slate-300 rounded-md text-xs focus:ring-1 focus:ring-blue-600">
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-3 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 rounded-md bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs uppercase tracking-wider transition shadow-sm">
                            Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
