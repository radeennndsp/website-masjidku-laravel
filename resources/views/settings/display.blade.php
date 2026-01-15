@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-4">
                <li>
                    <a href="{{ route('settings.index') }}" class="text-gray-500 hover:text-gray-700">Pengaturan</a>
                </li>
                <li>
                    <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </li>
                <li>
                    <span class="text-gray-900">Pengaturan Tampilan</span>
                </li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Pengaturan Tampilan</h1>
            <p class="mt-2 text-gray-600">Customize tampilan dan tema website masjid</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-6">
                <form>
                    <!-- Theme Settings -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Tema Website</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="border border-gray-300 rounded-lg p-4 cursor-pointer hover:border-green-500 transition-colors">
                                <input type="radio" name="theme" value="green" class="sr-only" checked>
                                <div class="flex items-center justify-center h-16 bg-green-600 rounded-md mb-3">
                                    <span class="text-white font-bold">Green</span>
                                </div>
                                <div class="text-center">
                                    <span class="text-sm font-medium text-gray-900">Hijau (Default)</span>
                                    <div class="text-xs text-gray-500 mt-1">Tema warna hijau untuk masjid</div>
                                </div>
                                <div class="mt-3 text-center">
                                    <span class="inline-block w-3 h-3 bg-green-600 border-2 border-white rounded-full shadow"></span>
                                </div>
                            </label>

                            <label class="border border-gray-300 rounded-lg p-4 cursor-pointer hover:border-blue-500 transition-colors">
                                <input type="radio" name="theme" value="blue" class="sr-only">
                                <div class="flex items-center justify-center h-16 bg-blue-600 rounded-md mb-3">
                                    <span class="text-white font-bold">Blue</span>
                                </div>
                                <div class="text-center">
                                    <span class="text-sm font-medium text-gray-900">Biru</span>
                                    <div class="text-xs text-gray-500 mt-1">Tema warna biru</div>
                                </div>
                                <div class="mt-3 text-center">
                                    <span class="inline-block w-3 h-3 bg-blue-600 border-2 border-white rounded-full shadow"></span>
                                </div>
                            </label>

                            <label class="border border-gray-300 rounded-lg p-4 cursor-pointer hover:border-purple-500 transition-colors">
                                <input type="radio" name="theme" value="purple" class="sr-only">
                                <div class="flex items-center justify-center h-16 bg-purple-600 rounded-md mb-3">
                                    <span class="text-white font-bold">Purple</span>
                                </div>
                                <div class="text-center">
                                    <span class="text-sm font-medium text-gray-900">Ungu</span>
                                    <div class="text-xs text-gray-500 mt-1">Tema warna ungu</div>
                                </div>
                                <div class="mt-3 text-center">
                                    <span class="inline-block w-3 h-3 bg-purple-600 border-2 border-white rounded-full shadow"></span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Layout Settings -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pengaturan Layout</h3>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Mode Gelap</label>
                                    <p class="text-sm text-gray-500">Aktifkan mode gelap untuk website</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-green-600"></div>
                                </label>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Sticky Navigation</label>
                                    <p class="text-sm text-gray-500">Navigation tetap terlihat saat scroll</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-green-600"></div>
                                </label>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Animasi Transisi</label>
                                    <p class="text-sm text-gray-500">Aktifkan animasi halus pada website</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-green-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Homepage Settings -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pengaturan Beranda</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="hero_title" class="block text-sm font-medium text-gray-700 mb-2">Judul Hero Section</label>
                                <input type="text" id="hero_title" name="hero_title" value="Selamat Datang di Masjid Raya"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="hero_subtitle" class="block text-sm font-medium text-gray-700 mb-2">Subtitle Hero Section</label>
                                <input type="text" id="hero_subtitle" name="hero_subtitle" value="Membangun Umat Menuju Ridho Allah"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Tampilkan Jadwal Sholat</label>
                                    <p class="text-sm text-gray-500">Menampilkan jadwal sholat di beranda</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-green-600"></div>
                                </label>
                            </div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Tampilkan Pengumuman Terbaru</label>
                                    <p class="text-sm text-gray-500">Menampilkan pengumuman terbaru di beranda</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-green-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Settings -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pengaturan Footer</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="footer_text" class="block text-sm font-medium text-gray-700 mb-2">Teks Footer</label>
                                <textarea id="footer_text" name="footer_text" rows="2"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">© 2024 Masjid Raya. Semua hak cipta dilindungi.</textarea>
                            </div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <label class="text-sm font-medium text-gray-700">Tampilkan Link Media Sosial</label>
                                    <p class="text-sm text-gray-500">Menampilkan ikon media sosial di footer</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" value="" class="sr-only peer" checked>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 dark:peer-focus:ring-green-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-green-600"></div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="flex justify-end">
                        <button type="submit"
                                class="bg-green-600 text-white px-6 py-2 rounded-md font-medium hover:bg-green-700 transition duration-200">
                            🎨 Simpan Tampilan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection