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
                    <span class="text-gray-900">Pengaturan Umum</span>
                </li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Pengaturan Umum</h1>
            <p class="mt-2 text-gray-600">Kelola informasi dasar dan konfigurasi masjid</p>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="p-6">
                <form>
                    <!-- Informasi Masjid -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Masjid</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="mosque_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Masjid</label>
                                <input type="text" id="mosque_name" name="mosque_name" value="Masjid Raya"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="mosque_tagline" class="block text-sm font-medium text-gray-700 mb-2">Tagline</label>
                                <input type="text" id="mosque_tagline" name="mosque_tagline" value="Membangun Umat Menuju Ridho Allah"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div class="md:col-span-2">
                                <label for="mosque_description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                                <textarea id="mosque_description" name="mosque_description" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">Membangun umat menuju ridho Allah SWT melalui kegiatan keagamaan, sosial, dan pendidikan.</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Kontak -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Kontak</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Telepon</label>
                                <input type="tel" id="phone" name="phone" value="(021) 1234-5678"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                <input type="email" id="email" name="email" value="info@masjidraya.id"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                                <textarea id="address" name="address" rows="2"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">Jl. Raya Masjid No. 123, Jakarta Pusat</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Jadwal Sholat -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Pengaturan Jadwal Sholat</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            <div>
                                <label for="subuh" class="block text-sm font-medium text-gray-700 mb-2">Subuh</label>
                                <input type="time" id="subuh" name="subuh" value="04:30"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="dzuhur" class="block text-sm font-medium text-gray-700 mb-2">Dzuhur</label>
                                <input type="time" id="dzuhur" name="dzuhur" value="12:15"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="ashar" class="block text-sm font-medium text-gray-700 mb-2">Ashar</label>
                                <input type="time" id="ashar" name="ashar" value="15:30"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="maghrib" class="block text-sm font-medium text-gray-700 mb-2">Maghrib</label>
                                <input type="time" id="maghrib" name="maghrib" value="18:00"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="isya" class="block text-sm font-medium text-gray-700 mb-2">Isya</label>
                                <input type="time" id="isya" name="isya" value="19:15"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Media Sosial</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="facebook" class="block text-sm font-medium text-gray-700 mb-2">Facebook</label>
                                <input type="url" id="facebook" name="facebook" placeholder="https://facebook.com/masjidraya"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="instagram" class="block text-sm font-medium text-gray-700 mb-2">Instagram</label>
                                <input type="url" id="instagram" name="instagram" placeholder="https://instagram.com/masjidraya"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="youtube" class="block text-sm font-medium text-gray-700 mb-2">YouTube</label>
                                <input type="url" id="youtube" name="youtube" placeholder="https://youtube.com/masjidraya"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                            <div>
                                <label for="twitter" class="block text-sm font-medium text-gray-700 mb-2">Twitter</label>
                                <input type="url" id="twitter" name="twitter" placeholder="https://twitter.com/masjidraya"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                            </div>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="flex justify-end">
                        <button type="submit"
                                class="bg-green-600 text-white px-6 py-2 rounded-md font-medium hover:bg-green-700 transition duration-200">
                            💾 Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection