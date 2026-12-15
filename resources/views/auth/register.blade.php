@extends('layouts.app')

@section('title', 'Daftar Akun — GEARBOX')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6">
        
        <!-- Header & Logo -->
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-block mb-6" title="GEARBOX - Beranda">
                <img src="{{ asset('images/logo-light.png') }}?v=2" alt="GEARBOX - Pro Equipment Rental" class="h-16 w-auto mx-auto object-contain">
            </a>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                Buat Akun <span class="text-blue-600">Penyewa</span>
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Akses katalog dan pengajuan sewa peralatan kamera dan event secara praktis
            </p>
        </div>

        <!-- Form Card (White surface, border-slate-200, rounded-lg) -->
        <div class="bg-white p-7 rounded-lg shadow-sm border border-slate-200">
            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Name Input -->
                <div>
                    <label for="name" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Nama Lengkap
                    </label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                        placeholder="Nama lengkap Anda"
                        class="block w-full px-3 py-2 border border-slate-300 rounded-md text-xs placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600">
                </div>

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Alamat Email
                    </label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                        placeholder="nama@email.com"
                        class="block w-full px-3 py-2 border border-slate-300 rounded-md text-xs placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600">
                </div>

                <!-- Phone Input -->
                <div>
                    <label for="phone" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Nomor Telepon / WhatsApp <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                    </label>
                    <input id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                        placeholder="0812xxxxxxxx"
                        class="block w-full px-3 py-2 border border-slate-300 rounded-md text-xs placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600">
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Kata Sandi (Minimal 8 Karakter)
                    </label>
                    <input id="password" name="password" type="password" required
                        placeholder="••••••••"
                        class="block w-full px-3 py-2 border border-slate-300 rounded-md text-xs placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600">
                </div>

                <!-- Password Confirmation Input -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Konfirmasi Kata Sandi
                    </label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        placeholder="••••••••"
                        class="block w-full px-3 py-2 border border-slate-300 rounded-md text-xs placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600">
                </div>

                <!-- Info Role Badge -->
                <div class="p-2.5 bg-blue-50 border border-blue-200 rounded text-xs text-blue-900">
                    Akun yang didaftarkan langsung dapat digunakan untuk mengajukan sewa peralatan.
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-2.5 px-4 rounded-md text-xs font-bold uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-700 transition shadow-sm">
                    Daftar Akun Sekarang
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-slate-500">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">
                Masuk ke akun Anda
            </a>
        </p>
    </div>
</div>
@endsection
