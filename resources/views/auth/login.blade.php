@extends('layouts.app')

@section('title', 'Masuk — GEARBOX')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6">
        
        <!-- Header & Logo -->
        <div class="text-center">
            <a href="{{ route('home') }}" class="inline-block mb-6" title="GEARBOX - Beranda">
                <img src="{{ asset('images/logo-light.png') }}" alt="GEARBOX - Pro Equipment Rental" class="h-16 w-auto mx-auto object-contain">
            </a>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                Masuk ke <span class="text-blue-600">GEARBOX</span>
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Akses riwayat penyewaan dan reservasi peralatan produksi
            </p>
        </div>

        <!-- Form Card (White surface, border-slate-200, rounded-lg) -->
        <div class="bg-white p-7 rounded-lg shadow-sm border border-slate-200">
            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Alamat Email
                    </label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        placeholder="nama@email.com"
                        class="block w-full px-3 py-2 border border-slate-300 rounded-md text-xs placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600">
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase text-slate-700 mb-1">
                        Kata Sandi
                    </label>
                    <input id="password" name="password" type="password" required
                        placeholder="••••••••"
                        class="block w-full px-3 py-2 border border-slate-300 rounded-md text-xs placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-600 focus:border-blue-600">
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" class="w-3.5 h-3.5 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                        <span class="ml-2 text-xs text-slate-600">Ingat saya</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-2.5 px-4 rounded-md text-xs font-bold uppercase tracking-wider text-white bg-blue-600 hover:bg-blue-700 transition shadow-sm">
                    Masuk Sekarang
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-slate-500">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline">
                Daftar akun penyewa baru
            </a>
        </p>

        <!-- Akun Demo & Akses Cepat -->
        <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 text-xs">
            <div class="font-bold text-slate-900 uppercase tracking-wider text-[11px] mb-2 pb-1 border-b border-slate-200">
                Informasi Akun Default
            </div>
            <div class="space-y-2 font-mono text-[11px]">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Admin:</span>
                    <span class="text-slate-900 font-bold select-all">admingearbox@gmail.com</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Customer:</span>
                    <span class="text-slate-900 font-bold select-all">sultanabdulfatah2005@gmail.com</span>
                </div>
                <div class="flex items-center justify-between pt-1 border-t border-slate-200/60">
                    <span class="text-slate-500">Kata Sandi:</span>
                    <span class="text-blue-600 font-bold select-all">12345678</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
