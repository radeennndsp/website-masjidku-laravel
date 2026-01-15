@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-r from-green-800 to-green-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl font-bold mb-4">Jadwal Kegiatan Masjid</h1>
            <p class="text-xl text-green-100">
                Jadwal sholat, kajian, dan berbagai kegiatan keagamaan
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
                    <h3 class="font-semibold text-green-900">Menu Jadwal</h3>
                </div>
                <nav class="p-4">
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('schedule.index') }}" class="flex items-center px-3 py-2 text-sm font-medium text-green-700 bg-green-100 rounded-md">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h2m10 0V3a2 2 0 00-2-2h-4a2 2 0 00-2 2v4m6 0a2 2 0 012 2v5a2 2 0 01-2 2h-2a2 2 0 01-2-2V7a2 2 0 012-2h2z"></path>
                                </svg>
                                Jadwal Umum
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('schedule.prayer') }}" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-green-700 hover:bg-green-50 rounded-md">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Jadwal Sholat
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('schedule.kajian') }}" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-green-700 hover:bg-green-50 rounded-md">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                Kajian & Pengajian
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('schedule.events') }}" class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-green-700 hover:bg-green-50 rounded-md">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h2m10 0V3a2 2 0 00-2-2h-4a2 2 0 00-2 2v4m6 0a2 2 0 012 2v5a2 2 0 01-2 2h-2a2 2 0 01-2-2V7a2 2 0 012-2h2z"></path>
                                </svg>
                                Event Khusus
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3 space-y-8">

            <!-- Today's Prayer Times -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-green-600 to-green-700 text-white">
                    <h2 class="text-xl font-bold">Jadwal Sholat Hari Ini</h2>
                    <p class="text-green-100 mt-1">{{ now()->format('l, d F Y') }}</p>
                    @if($todayPrayerTime && $todayPrayerTime->hijri_date)
                        <p class="text-green-100 text-sm">{{ $todayPrayerTime->hijri_date }}</p>
                    @endif
                </div>
                <div class="p-6">
                    @if($todayPrayerTime)
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                            <div class="text-center p-4 bg-blue-50 rounded-lg">
                                <h3 class="font-semibold text-blue-900">Subuh</h3>
                                <p class="text-2xl font-bold text-blue-700 mt-2">{{ $todayPrayerTime->fajr?->format('H:i') ?? '05:00' }}</p>
                                @if($todayPrayerTime->sunrise)
                                    <p class="text-xs text-blue-600 mt-1">Syuruq: {{ $todayPrayerTime->sunrise?->format('H:i') }}</p>
                                @endif
                            </div>
                            <div class="text-center p-4 bg-yellow-50 rounded-lg">
                                <h3 class="font-semibold text-yellow-900">Dzuhur</h3>
                                <p class="text-2xl font-bold text-yellow-700 mt-2">{{ $todayPrayerTime->dhuhr?->format('H:i') ?? '12:00' }}</p>
                            </div>
                            <div class="text-center p-4 bg-orange-50 rounded-lg">
                                <h3 class="font-semibold text-orange-900">Ashar</h3>
                                <p class="text-2xl font-bold text-orange-700 mt-2">{{ $todayPrayerTime->asr?->format('H:i') ?? '15:30' }}</p>
                            </div>
                            <div class="text-center p-4 bg-red-50 rounded-lg">
                                <h3 class="font-semibold text-red-900">Maghrib</h3>
                                <p class="text-2xl font-bold text-red-700 mt-2">{{ $todayPrayerTime->maghrib?->format('H:i') ?? '18:00' }}</p>
                            </div>
                            <div class="text-center p-4 bg-purple-50 rounded-lg">
                                <h3 class="font-semibold text-purple-900">Isya</h3>
                                <p class="text-2xl font-bold text-purple-700 mt-2">{{ $todayPrayerTime->isha?->format('H:i') ?? '19:30' }}</p>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-gray-600">Jadwal sholat hari ini belum tersedia</p>
                        </div>
                    @endif

                    <div class="mt-4 text-center">
                        <a href="{{ route('schedule.prayer') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h2m10 0V3a2 2 0 00-2-2h-4a2 2 0 00-2 2v4m6 0a2 2 0 012 2v5a2 2 0 01-2 2h-2a2 2 0 01-2-2V7a2 2 0 012-2h2z"></path>
                            </svg>
                            Lihat Jadwal Lengkap
                        </a>
                    </div>
                </div>
            </div>

            <!-- Upcoming Events This Week -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-gray-900">Kegiatan Minggu Ini</h2>
                        <a href="{{ route('schedule.events') }}" class="text-sm text-green-600 hover:text-green-700">Lihat semua</a>
                    </div>
                </div>
                <div class="p-6">
                    @if($upcomingEvents && $upcomingEvents->isNotEmpty())
                        <div class="space-y-4">
                            @foreach($upcomingEvents as $event)
                            <div class="border border-gray-200 rounded-lg p-4 hover:border-green-300 hover:bg-green-50 transition duration-200">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-start space-x-4 flex-1">
                                        <!-- Date Badge -->
                                        <div class="flex-shrink-0 text-center bg-green-100 rounded-lg p-3">
                                            <div class="text-lg font-bold text-green-800">{{ $event->start_datetime->format('d') }}</div>
                                            <div class="text-xs text-green-600 uppercase font-medium">{{ $event->start_datetime->format('M') }}</div>
                                        </div>

                                        <!-- Event Details -->
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <h3 class="font-semibold text-gray-900">{{ $event->title }}</h3>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    @if($event->type === 'kajian') bg-blue-100 text-blue-800
                                                    @elseif($event->type === 'pengajian') bg-purple-100 text-purple-800
                                                    @elseif($event->type === 'event_khusus') bg-orange-100 text-orange-800
                                                    @else bg-gray-100 text-gray-800 @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $event->type)) }}
                                                </span>
                                            </div>

                                            @if($event->description)
                                                <p class="text-sm text-gray-600 mb-2">{{ Str::limit($event->description, 100) }}</p>
                                            @endif

                                            <div class="flex flex-wrap gap-4 text-xs text-gray-500">
                                                <span class="flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    {{ $event->start_datetime->format('H:i') }}
                                                    @if($event->end_datetime)
                                                        - {{ $event->end_datetime->format('H:i') }}
                                                    @endif
                                                </span>

                                                @if($event->location)
                                                <span class="flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                    </svg>
                                                    {{ $event->location }}
                                                </span>
                                                @endif

                                                @if($event->speaker)
                                                <span class="flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                    </svg>
                                                    {{ $event->speaker }}
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex-shrink-0 ml-4">
                                        @if($event->requires_registration)
                                            @if($event->hasCapacity())
                                                <button class="bg-green-600 text-white px-3 py-1 text-xs rounded-md hover:bg-green-700 transition duration-200">
                                                    Daftar
                                                </button>
                                            @else
                                                <span class="bg-gray-300 text-gray-600 px-3 py-1 text-xs rounded-md">
                                                    Penuh
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                </div>

                                @if($event->capacity)
                                <div class="mt-3 pt-3 border-t border-gray-100">
                                    <div class="flex items-center justify-between text-xs text-gray-500">
                                        <span>Kapasitas: {{ $event->registered_count }}/{{ $event->capacity }}</span>
                                        <div class="w-24 bg-gray-200 rounded-full h-1">
                                            <div class="bg-green-600 h-1 rounded-full" style="width: {{ ($event->registered_count / $event->capacity) * 100 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h2m10 0V3a2 2 0 00-2-2h-4a2 2 0 00-2 2v4m6 0a2 2 0 012 2v5a2 2 0 01-2 2h-2a2 2 0 01-2-2V7a2 2 0 012-2h2z"></path>
                            </svg>
                            <p class="text-gray-600 mb-2">Tidak ada kegiatan minggu ini</p>
                            <p class="text-gray-500 text-sm">Silakan cek kembali minggu depan</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('schedule.prayer') }}" class="block bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg p-6 text-white hover:from-blue-600 hover:to-blue-700 transition duration-200">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <h3 class="font-semibold">Jadwal Sholat</h3>
                            <p class="text-blue-100 text-sm">Lihat jadwal lengkap</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('schedule.kajian') }}" class="block bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg p-6 text-white hover:from-purple-600 hover:to-purple-700 transition duration-200">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <div>
                            <h3 class="font-semibold">Kajian & Pengajian</h3>
                            <p class="text-purple-100 text-sm">Program keagamaan</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('schedule.events') }}" class="block bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg p-6 text-white hover:from-orange-600 hover:to-orange-700 transition duration-200">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h2m10 0V3a2 2 0 00-2-2h-4a2 2 0 00-2 2v4m6 0a2 2 0 012 2v5a2 2 0 01-2 2h-2a2 2 0 01-2-2V7a2 2 0 012-2h2z"></path>
                        </svg>
                        <div>
                            <h3 class="font-semibold">Event Khusus</h3>
                            <p class="text-orange-100 text-sm">Acara & perayaan</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection