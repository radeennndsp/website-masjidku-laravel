@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Pengaturan</h1>
            <p class="mt-2 text-gray-600">Kelola pengaturan website masjid</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Settings Navigation -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Menu Pengaturan</h3>
                        <nav class="space-y-2">
                            <a href="{{ route('settings.general') }}"
                               class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-gray-50 hover:text-green-600">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                                </svg>
                                Pengaturan Umum
                            </a>
                            <a href="{{ route('settings.display') }}"
                               class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-gray-50 hover:text-green-600">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                Pengaturan Tampilan
                            </a>
                            <a href="{{ route('settings.notifications') }}"
                               class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-gray-50 hover:text-green-600">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5-5-5h5v-13a3 3 0 00-3-3H7a3 3 0 00-3 3v13z"></path>
                                </svg>
                                Pengaturan Notifikasi
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Settings Content -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6">
                        <div class="text-center py-12">
                            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                            </svg>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Selamat Datang di Pengaturan</h3>
                            <p class="text-gray-600 mb-6">Pilih salah satu menu di sebelah kiri untuk mengatur website masjid</p>

                            <!-- Quick Settings Cards -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
                                <a href="{{ route('settings.general') }}" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                    <div class="text-green-600 mb-2">
                                        <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
                                        </svg>
                                    </div>
                                    <h4 class="font-semibold text-gray-900">Pengaturan Umum</h4>
                                    <p class="text-sm text-gray-600 mt-1">Atur informasi dasar masjid</p>
                                </a>

                                <a href="{{ route('settings.display') }}" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                    <div class="text-green-600 mb-2">
                                        <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <h4 class="font-semibold text-gray-900">Pengaturan Tampilan</h4>
                                    <p class="text-sm text-gray-600 mt-1">Customize tampilan website</p>
                                </a>

                                <a href="{{ route('settings.notifications') }}" class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                    <div class="text-green-600 mb-2">
                                        <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5-5-5h5v-13a3 3 0 00-3-3H7a3 3 0 00-3 3v13z"></path>
                                        </svg>
                                    </div>
                                    <h4 class="font-semibold text-gray-900">Notifikasi</h4>
                                    <p class="text-sm text-gray-600 mt-1">Kelola sistem notifikasi</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection