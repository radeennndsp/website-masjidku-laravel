<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Masjid Raya' }} - {{ config('app.name', 'Masjidku') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Top Bar -->
            <div class="flex justify-between items-center py-2 text-sm text-gray-600 border-b border-gray-100">
                <div class="flex items-center space-x-4">
                    <span>📅 {{ now()->format('d M Y') }}</span>
                    @if($todayPrayerTime ?? null)
                        <span>🕐 Sholat berikutnya: {{ $nextPrayer ?? 'Subuh' }}</span>
                    @endif
                </div>
                <div class="flex items-center space-x-4">
                    <span>☎️ (021) 1234-5678</span>
                    <a href="#" class="text-green-600 hover:text-green-700">🌐 العربية</a>
                </div>
            </div>

            <!-- Main Navigation -->
            <nav class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold mr-3">
                        M
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">Masjid Raya</h1>
                        <p class="text-xs text-gray-600">Membangun Umat Menuju Ridho Allah</p>
                    </div>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-green-600 font-medium {{ request()->routeIs('home') ? 'text-green-600' : '' }}">
                        Beranda
                    </a>
                    <div class="relative group">
                        <button class="text-gray-700 hover:text-green-600 font-medium flex items-center">
                            Profil
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <a href="{{ route('profile.history') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sejarah</a>
                            <a href="{{ route('profile.vision-mission') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Visi & Misi</a>
                            <a href="{{ route('profile.structure') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Struktur</a>
                            <a href="{{ route('profile.facilities') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Fasilitas</a>
                        </div>
                    </div>
                    <div class="relative group">
                        <button class="text-gray-700 hover:text-green-600 font-medium flex items-center">
                            Jadwal
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <a href="{{ route('schedule.prayer') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sholat</a>
                            <a href="{{ route('schedule.kajian') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Kajian</a>
                            <a href="{{ route('schedule.events') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Event</a>
                        </div>
                    </div>
                    <div class="relative group">
                        <button class="text-gray-700 hover:text-green-600 font-medium flex items-center">
                            Program
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <a href="{{ route('programs.education') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Pendidikan</a>
                            <a href="{{ route('programs.social') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sosial</a>
                            <a href="{{ route('programs.services') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Layanan</a>
                        </div>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="text-gray-700 hover:text-green-600 font-medium {{ request()->routeIs('announcements.*') ? 'text-green-600' : '' }}">
                        Informasi
                    </a>
                    <a href="{{ route('donations.index') }}" class="text-gray-700 hover:text-green-600 font-medium {{ request()->routeIs('donations.*') ? 'text-green-600' : '' }}">
                        Donasi
                    </a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-green-600 font-medium {{ request()->routeIs('contact') ? 'text-green-600' : '' }}">
                        Kontak
                    </a>
                </div>

                <!-- Quick Actions -->
                <div class="hidden md:flex items-center space-x-4">
                    <input type="search" placeholder="Cari..." class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                    <a href="{{ route('donations.index') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition duration-200">
                        💰 Donasi
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-700 hover:text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </nav>

            <!-- Mobile Navigation -->
            <div id="mobile-menu" class="md:hidden hidden border-t border-gray-200 py-4">
                <div class="flex flex-col space-y-4">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-green-600 font-medium">Beranda</a>
                    <a href="{{ route('profile.index') }}" class="text-gray-700 hover:text-green-600 font-medium">Profil</a>
                    <a href="{{ route('schedule.index') }}" class="text-gray-700 hover:text-green-600 font-medium">Jadwal</a>
                    <a href="{{ route('programs.index') }}" class="text-gray-700 hover:text-green-600 font-medium">Program</a>
                    <a href="{{ route('announcements.index') }}" class="text-gray-700 hover:text-green-600 font-medium">Informasi</a>
                    <a href="{{ route('donations.index') }}" class="text-gray-700 hover:text-green-600 font-medium">Donasi</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-green-600 font-medium">Kontak</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Mosque Info -->
                <div class="col-span-1">
                    <div class="flex items-center mb-4">
                        <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center text-white font-bold mr-2">
                            M
                        </div>
                        <h3 class="text-lg font-bold">Masjid Raya</h3>
                    </div>
                    <p class="text-gray-300 text-sm mb-4">
                        Membangun umat menuju ridho Allah SWT melalui kegiatan keagamaan, sosial, dan pendidikan.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2z"/>
                                <path d="M12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10z"/>
                                <circle cx="17.5" cy="6.5" r="1"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Menu Utama</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white text-sm">Beranda</a></li>
                        <li><a href="{{ route('profile.index') }}" class="text-gray-300 hover:text-white text-sm">Profil Masjid</a></li>
                        <li><a href="{{ route('schedule.index') }}" class="text-gray-300 hover:text-white text-sm">Jadwal Kegiatan</a></li>
                        <li><a href="{{ route('programs.index') }}" class="text-gray-300 hover:text-white text-sm">Program</a></li>
                        <li><a href="{{ route('announcements.index') }}" class="text-gray-300 hover:text-white text-sm">Informasi</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Layanan</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('donations.index') }}" class="text-gray-300 hover:text-white text-sm">Donasi Online</a></li>
                        <li><a href="{{ route('programs.services') }}" class="text-gray-300 hover:text-white text-sm">Layanan Nikah</a></li>
                        <li><a href="{{ route('programs.services') }}" class="text-gray-300 hover:text-white text-sm">Layanan Jenazah</a></li>
                        <li><a href="{{ route('programs.education') }}" class="text-gray-300 hover:text-white text-sm">Pendidikan TPA</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-white text-sm">Kontak</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak</h4>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <svg class="w-4 h-4 text-green-600 mt-1 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <p class="text-gray-300 text-sm">Jl. Raya Masjid No. 123, Jakarta Pusat</p>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <p class="text-gray-300 text-sm">(021) 1234-5678</p>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-gray-300 text-sm">info@masjidraya.id</p>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-8 border-gray-700">

            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">
                    © {{ date('Y') }} Masjid Raya. Semua hak cipta dilindungi.
                </p>
                <div class="flex items-center space-x-4 mt-4 md:mt-0">
                    <a href="#" class="text-gray-400 hover:text-white text-sm">Kebijakan Privasi</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>