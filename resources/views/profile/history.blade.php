@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-r from-green-800 to-green-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl font-bold mb-4">Sejarah {{ $profile->name ?? 'Masjid Raya' }}</h1>
            <p class="text-xl text-green-100">
                Perjalanan dan perkembangan masjid dari masa ke masa
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Navigation -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden sticky top-8">
                <div class="p-4 bg-green-50 border-b border-green-100">
                    <h3 class="font-semibold text-green-900">Menu Profil</h3>
                </div>
                <nav class="p-4">
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('profile.index') }}" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-green-700 hover:bg-green-50 rounded-md">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2 0h4M9 7h6m-6 4h6m-6 4h6m-6 4h6"></path>
                                </svg>
                                Profil Umum
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile.history') }}" class="flex items-center px-3 py-2 text-sm font-medium text-green-700 bg-green-100 rounded-md">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Sejarah
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile.vision-mission') }}" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-green-700 hover:bg-green-50 rounded-md">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                                Visi & Misi
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile.structure') }}" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-green-700 hover:bg-green-50 rounded-md">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                Struktur Organisasi
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile.facilities') }}" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-green-700 hover:bg-green-50 rounded-md">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2 0h4M9 7h6m-6 4h6m-6 4h6m-6 4h6"></path>
                                </svg>
                                Fasilitas
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3">
            @if($profile && $profile->history)
                <!-- Timeline Section -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-8">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900">Perjalanan Sejarah</h2>
                        <p class="text-gray-600 mt-1">Kronologi pembangunan dan perkembangan masjid</p>
                    </div>
                    <div class="p-6">
                        <div class="prose prose-lg max-w-none">
                            {!! nl2br(e($profile->history)) !!}
                        </div>
                    </div>
                </div>

                <!-- Timeline Milestones -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <h2 class="text-xl font-bold text-gray-900">Timeline Penting</h2>
                    </div>
                    <div class="p-6">
                        <!-- Timeline -->
                        <div class="relative">
                            <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-green-200"></div>

                            <!-- Timeline Item 1 -->
                            <div class="relative flex items-start mb-8">
                                <div class="absolute left-0 w-8 h-8 bg-green-600 rounded-full flex items-center justify-center">
                                    <span class="text-white text-xs font-bold">1</span>
                                </div>
                                <div class="ml-12">
                                    <div class="bg-green-50 rounded-lg p-4">
                                        <h3 class="text-lg font-semibold text-green-900 mb-2">1985 - Pendirian Masjid</h3>
                                        <p class="text-green-700">Masjid Raya Al-Hikmah didirikan oleh sekelompok masyarakat muslim yang peduli akan pentingnya tempat ibadah yang representatif.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Timeline Item 2 -->
                            <div class="relative flex items-start mb-8">
                                <div class="absolute left-0 w-8 h-8 bg-green-600 rounded-full flex items-center justify-center">
                                    <span class="text-white text-xs font-bold">2</span>
                                </div>
                                <div class="ml-12">
                                    <div class="bg-blue-50 rounded-lg p-4">
                                        <h3 class="text-lg font-semibold text-blue-900 mb-2">1985-1987 - Pembangunan</h3>
                                        <p class="text-blue-700">Pembangunan masjid dimulai dengan gotong royong masyarakat sekitar dan donasi dari berbagai pihak.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Timeline Item 3 -->
                            <div class="relative flex items-start mb-8">
                                <div class="absolute left-0 w-8 h-8 bg-green-600 rounded-full flex items-center justify-center">
                                    <span class="text-white text-xs font-bold">3</span>
                                </div>
                                <div class="ml-12">
                                    <div class="bg-purple-50 rounded-lg p-4">
                                        <h3 class="text-lg font-semibold text-purple-900 mb-2">1987 - Peresmian</h3>
                                        <p class="text-purple-700">Masjid ini resmi dibuka untuk umum dan menjadi salah satu landmark keagamaan di Jakarta Pusat.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Timeline Item 4 -->
                            <div class="relative flex items-start mb-8">
                                <div class="absolute left-0 w-8 h-8 bg-green-600 rounded-full flex items-center justify-center">
                                    <span class="text-white text-xs font-bold">4</span>
                                </div>
                                <div class="ml-12">
                                    <div class="bg-orange-50 rounded-lg p-4">
                                        <h3 class="text-lg font-semibold text-orange-900 mb-2">1995 - Renovasi Pertama</h3>
                                        <p class="text-orange-700">Dilakukan renovasi dan perluasan fasilitas untuk menampung jamaah yang semakin banyak.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Timeline Item 5 -->
                            <div class="relative flex items-start mb-8">
                                <div class="absolute left-0 w-8 h-8 bg-green-600 rounded-full flex items-center justify-center">
                                    <span class="text-white text-xs font-bold">5</span>
                                </div>
                                <div class="ml-12">
                                    <div class="bg-teal-50 rounded-lg p-4">
                                        <h3 class="text-lg font-semibold text-teal-900 mb-2">2005 - Program Pendidikan</h3>
                                        <p class="text-teal-700">Dimulainya program TPA dan Tahfidz Al-Quran untuk meningkatkan pendidikan agama masyarakat sekitar.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Timeline Item 6 -->
                            <div class="relative flex items-start">
                                <div class="absolute left-0 w-8 h-8 bg-green-600 rounded-full flex items-center justify-center">
                                    <span class="text-white text-xs font-bold">6</span>
                                </div>
                                <div class="ml-12">
                                    <div class="bg-pink-50 rounded-lg p-4">
                                        <h3 class="text-lg font-semibold text-pink-900 mb-2">2020 - Modernisasi</h3>
                                        <p class="text-pink-700">Implementasi sistem digital untuk pengelolaan masjid dan layanan online untuk jamaah.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h2m10 0V3a2 2 0 00-2-2h-4a2 2 0 00-2 2v4m6 0a2 2 0 012 2v5a2 2 0 01-2 2h-2a2 2 0 01-2-2V7a2 2 0 012-2h2z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold">40 Tahun</h3>
                                <p class="text-green-100">Melayani Umat</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold">2.500+</h3>
                                <p class="text-blue-100">Kapasitas Jamaah</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 text-white">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H3m2 0h4M9 7h6m-6 4h6m-6 4h6m-6 4h6"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-semibold">15+</h3>
                                <p class="text-purple-100">Program Aktif</p>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- No History Data -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-12 text-center">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Sejarah Belum Tersedia</h3>
                        <p class="text-gray-600">Informasi sejarah masjid belum diatur. Silakan hubungi administrator.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection