<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GEARBOX — Sewa Kamera, Lensa & Peralatan Produksi')</title>

    <!-- Favicon (Gear-Aperture Icon) -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon-192.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        cobalt: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            200: '#BFDBFE',
                            500: '#3B82F6',
                            600: '#2563EB',
                            700: '#1D4ED8',
                            800: '#1E40AF',
                        },
                        carbon: {
                            800: '#1F2937',
                            900: '#111827',
                            950: '#0B0F17',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="flex flex-col min-h-screen bg-slate-50 text-slate-900 font-sans antialiased selection:bg-blue-600 selection:text-white">

    <!-- Top Navbar (Carbon Black #111827, h-16) -->
    <header class="sticky top-0 z-50 bg-[#111827] border-b border-slate-800 text-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="flex items-center group mr-2" title="GEARBOX - Beranda">
                        <img src="{{ asset('images/logo-dark.png') }}" alt="GEARBOX - Pro Equipment Rental" class="h-10 w-auto object-contain">
                        <span class="sr-only">GEARBOX</span>
                    </a>

                    <!-- Desktop Nav Links -->
                    <nav class="hidden md:flex items-center space-x-1 pl-4 border-l border-slate-800">
                        <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-md text-xs font-semibold uppercase tracking-wider transition {{ request()->routeIs('home') ? 'bg-slate-800 text-blue-400' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            Beranda
                        </a>
                        <a href="{{ route('catalog.index') }}" class="px-3 py-1.5 rounded-md text-xs font-semibold uppercase tracking-wider transition {{ request()->routeIs('catalog.*') ? 'bg-slate-800 text-blue-400' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                            Katalog Alat
                        </a>

                        @auth
                            @if(auth()->user()->isCustomer())
                                <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-md text-xs font-semibold uppercase tracking-wider transition {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-blue-400' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                    Dashboard Saya
                                </a>
                                <a href="{{ route('rentals.index') }}" class="px-3 py-1.5 rounded-md text-xs font-semibold uppercase tracking-wider transition {{ request()->routeIs('rentals.*') ? 'bg-slate-800 text-blue-400' : 'text-slate-300 hover:text-white hover:bg-slate-800/60' }}">
                                    Penyewaan Saya
                                </a>
                            @endif
                        @endauth
                    </nav>
                </div>

                <!-- Auth Buttons / User Profile -->
                <div class="hidden md:flex items-center space-x-3">
                    @auth
                        <div class="flex items-center space-x-3">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition">
                                    Panel Admin
                                </a>
                            @endif

                            <a href="{{ route('profile.show') }}" class="flex items-center space-x-2.5 p-1 rounded-lg hover:bg-slate-800 transition group">
                                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-lg object-cover border border-slate-700 bg-slate-800">
                                <div class="text-left text-xs">
                                    <div class="font-bold text-slate-200 group-hover:text-blue-400 transition">{{ Str::limit(auth()->user()->name, 14) }}</div>
                                    <div class="font-mono text-[10px] text-slate-400 uppercase">{{ auth()->user()->role }}</div>
                                </div>
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" title="Keluar Akun" class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wider text-slate-300 hover:text-white hover:bg-slate-800 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider bg-blue-600 hover:bg-blue-500 text-white transition shadow-sm">
                            Daftar Akun
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Toggle Button -->
                <div class="flex md:hidden items-center">
                    <button type="button" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="p-2 rounded-lg text-slate-300 hover:text-white hover:bg-slate-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Nav Dropdown -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 pt-2 border-t border-slate-800 space-y-1">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-xs font-semibold uppercase text-slate-200 hover:bg-slate-800">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="block px-3 py-2 rounded-md text-xs font-semibold uppercase text-slate-200 hover:bg-slate-800">Katalog Alat</a>
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-md text-xs font-semibold uppercase text-slate-200 hover:bg-slate-800">Dashboard Saya</a>
                        <a href="{{ route('rentals.index') }}" class="block px-3 py-2 rounded-md text-xs font-semibold uppercase text-slate-200 hover:bg-slate-800">Penyewaan Saya</a>
                    @endif
                    <a href="{{ route('profile.show') }}" class="block px-3 py-2 rounded-md text-xs font-semibold uppercase text-blue-400 hover:bg-slate-800">Profil ({{ auth()->user()->name }})</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-md text-xs font-semibold uppercase text-slate-300 hover:bg-slate-800 hover:text-white">Keluar</button>
                    </form>
                @else
                    <div class="pt-2 border-t border-slate-800 flex flex-col space-y-1.5">
                        <a href="{{ route('login') }}" class="w-full text-center px-3 py-2 rounded-lg text-xs font-bold uppercase bg-slate-800 text-white">Masuk</a>
                        <a href="{{ route('register') }}" class="w-full text-center px-3 py-2 rounded-lg text-xs font-bold uppercase bg-blue-600 text-white">Daftar Akun</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Global Flash Notifications -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if(session('success'))
            <div class="flex items-center justify-between p-4 mb-3 rounded-lg bg-white border border-slate-200 border-l-4 border-l-[#2563EB] shadow-sm text-sm text-[#111827]">
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-[#2563EB] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-slate-400 hover:text-slate-600 p-1" title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center justify-between p-4 mb-3 rounded-lg bg-white border border-slate-200 border-l-4 border-l-[#111827] shadow-sm text-sm text-[#111827]">
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-[#111827] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-slate-400 hover:text-slate-600 p-1" title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 mb-3 rounded-lg bg-white border border-slate-200 border-l-4 border-l-[#111827] shadow-sm text-sm text-[#111827]">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center space-x-2 font-semibold">
                        <svg class="w-5 h-5 text-[#111827] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                        </svg>
                        <span>Harap periksa kembali kesalahan input berikut:</span>
                    </div>
                    <button type="button" onclick="this.closest('.border-l-4').remove()" class="text-slate-400 hover:text-slate-600 p-1" title="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <ul class="list-disc list-inside pl-6 space-y-0.5 text-xs text-slate-600">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer (Carbon Black #111827) -->
    <footer class="bg-[#111827] border-t border-slate-800 text-slate-400 text-xs mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                
                <!-- Kolom Kiri (Brand) -->
                <div class="md:col-span-2 space-y-3">
                    <div class="flex items-center space-x-2.5">
                        <img src="{{ asset('images/logo-dark.png') }}" alt="GEARBOX" class="h-9 w-auto object-contain">
                        <span class="sr-only">GEARBOX</span>
                    </div>
                    <p class="text-slate-400 max-w-md leading-relaxed text-xs">
                        Penyewaan kamera mirrorless, lensa sinematik, lighting studio, dan perlengkapan produksi audio-visual untuk kebutuhan komersial maupun event.
                    </p>
                </div>

                <!-- Kolom Tengah (NAVIGASI) -->
                <div>
                    <h4 class="text-white font-bold mb-3 tracking-wider text-xs uppercase font-mono">NAVIGASI</h4>
                    <ul class="space-y-1.5 text-xs text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition">Beranda</a></li>
                        <li><a href="{{ route('catalog.index') }}" class="hover:text-blue-400 transition">Katalog Peralatan</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-blue-400 transition">Masuk</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-blue-400 transition">Daftar Akun</a></li>
                    </ul>
                </div>

                <!-- Kolom Kanan (LOKASI STUDIO) -->
                <div>
                    <h4 class="text-white font-bold mb-3 tracking-wider text-xs uppercase font-mono">LOKASI STUDIO</h4>
                    <ul class="space-y-1.5 text-xs text-slate-400">
                        <li class="font-medium text-slate-200">Studio GEARBOX</li>
                        <li>Jl. Raya Dramaga No. 45, Bogor</li>
                        <li class="font-mono text-slate-300">Setiap Hari · 08.00 – 21.00 WIB</li>
                        <li class="font-mono text-blue-400">Telp / WhatsApp: (0251) 8622-450</li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-500">
                <div>&copy; 2026 GEARBOX. Seluruh hak cipta dilindungi.</div>
                <div class="font-mono mt-2 sm:mt-0">Reservasi Online · Pengambilan & Pembayaran di Studio</div>
            </div>
        </div>
    </footer>

</body>
</html>
