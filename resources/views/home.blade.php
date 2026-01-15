@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-green-800 to-green-600 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-center">
            <!-- Welcome Message -->
            <div class="lg:col-span-2">
                <h1 class="text-4xl lg:text-5xl font-bold mb-4">
                    {{ $mosqueProfile->name ?? 'Masjid Raya' }}
                </h1>
                <p class="text-xl text-green-100 mb-6">
                    {{ $mosqueProfile->description ?? 'Membangun umat menuju ridho Allah SWT melalui kegiatan keagamaan, sosial, dan pendidikan.' }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('donations.index') }}" class="bg-white text-green-800 px-6 py-3 rounded-lg font-semibold hover:bg-green-50 transition duration-200">
                        💰 Donasi Sekarang
                    </a>
                    <a href="{{ route('programs.index') }}" class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-green-800 transition duration-200">
                        📚 Lihat Program
                    </a>
                </div>
            </div>

            <!-- Prayer Times Card -->
            <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-xl p-6">
                <h3 class="text-xl font-bold mb-4 text-center">Jadwal Sholat Hari Ini</h3>
                <div class="text-center mb-4">
                    <div class="text-sm text-green-100">{{ now()->format('d F Y') }}</div>
                    @if($todayPrayerTime)
                        <div class="text-xs text-green-100">{{ $todayPrayerTime->hijri_date }}</div>
                    @endif
                </div>

                @if($todayPrayerTime)
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-green-100">Subuh</span>
                        <span class="font-bold">{{ $todayPrayerTime->fajr?->format('H:i') ?? '05:00' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-green-100">Dzuhur</span>
                        <span class="font-bold">{{ $todayPrayerTime->dhuhr?->format('H:i') ?? '12:00' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-green-100">Ashar</span>
                        <span class="font-bold">{{ $todayPrayerTime->asr?->format('H:i') ?? '15:30' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-green-100">Maghrib</span>
                        <span class="font-bold">{{ $todayPrayerTime->maghrib?->format('H:i') ?? '18:00' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-green-100">Isya</span>
                        <span class="font-bold">{{ $todayPrayerTime->isha?->format('H:i') ?? '19:30' }}</span>
                    </div>
                </div>
                @else
                <div class="text-center text-green-100">
                    <p class="mb-2">Jadwal sholat belum tersedia</p>
                    <div class="text-xs">Silakan hubungi takmir masjid</div>
                </div>
                @endif

                <div class="mt-4 pt-4 border-t border-white border-opacity-20">
                    <a href="{{ route('schedule.prayer') }}" class="text-sm text-green-100 hover:text-white">
                        Lihat jadwal lengkap →
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Urgent Announcements -->
@if($urgentAnnouncements->isNotEmpty())
<section class="bg-red-50 border-l-4 border-red-500 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="w-5 h-5 text-red-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="ml-3 flex-1">
                <h3 class="text-sm font-medium text-red-800">Pengumuman Penting</h3>
                <div class="mt-2 text-sm text-red-700">
                    @foreach($urgentAnnouncements as $announcement)
                        <p class="mb-1">• {{ $announcement->title }}</p>
                    @endforeach
                </div>
                <a href="{{ route('announcements.list') }}" class="text-sm text-red-600 hover:text-red-800 font-medium">
                    Lihat detail →
                </a>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Main Content Grid -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Left Column - Events & Programs -->
            <div class="lg:col-span-2 space-y-8">

                <!-- Upcoming Events -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-gray-900">Kegiatan Mendatang</h2>
                            <a href="{{ route('schedule.events') }}" class="text-sm text-green-600 hover:text-green-700">Lihat semua</a>
                        </div>
                    </div>
                    <div class="p-6">
                        @if($upcomingEvents->isNotEmpty())
                            <div class="space-y-4">
                                @foreach($upcomingEvents as $event)
                                <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-lg">
                                    <div class="flex-shrink-0 w-16 text-center">
                                        <div class="text-lg font-bold text-green-600">{{ $event->start_datetime->format('d') }}</div>
                                        <div class="text-xs text-gray-500 uppercase">{{ $event->start_datetime->format('M') }}</div>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-medium text-gray-900">{{ $event->title }}</h3>
                                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($event->description, 100) }}</p>
                                        <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500">
                                            <span>🕐 {{ $event->start_datetime->format('H:i') }}</span>
                                            @if($event->location)
                                                <span>📍 {{ $event->location }}</span>
                                            @endif
                                            @if($event->speaker)
                                                <span>👤 {{ $event->speaker }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    @if($event->requires_registration)
                                        <div class="flex-shrink-0">
                                            <button class="bg-green-600 text-white px-3 py-1 text-xs rounded-md hover:bg-green-700">
                                                Daftar
                                            </button>
                                        </div>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h26a2 2 0 012 2v4m-4 8V7M12 15V7m10 10v-4"/>
                                </svg>
                                <p class="text-gray-500">Belum ada kegiatan yang dijadwalkan</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Featured Programs -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-gray-900">Program Unggulan</h2>
                            <a href="{{ route('programs.index') }}" class="text-sm text-green-600 hover:text-green-700">Lihat semua</a>
                        </div>
                    </div>
                    <div class="p-6">
                        @if($featuredPrograms->isNotEmpty())
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                @foreach($featuredPrograms as $program)
                                <div class="text-center">
                                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <span class="text-2xl">
                                            @switch($program->type)
                                                @case('tpa') 📚 @break
                                                @case('tahfidz') 🕌 @break
                                                @case('kajian_rutin') 🎤 @break
                                                @case('bantuan_sosial') 🤝 @break
                                                @default 📋
                                            @endswitch
                                        </span>
                                    </div>
                                    <h3 class="font-medium text-gray-900 mb-2">{{ $program->name }}</h3>
                                    <p class="text-sm text-gray-600 mb-4">{{ Str::limit($program->description, 80) }}</p>
                                    <a href="{{ route('programs.show', $program) }}" class="text-sm text-green-600 hover:text-green-700 font-medium">
                                        Pelajari lebih lanjut →
                                    </a>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                <p class="text-gray-500">Belum ada program unggulan</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column - Announcements & Quick Info -->
            <div class="space-y-8">

                <!-- Featured Announcements -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-gray-900">Pengumuman Terbaru</h2>
                            <a href="{{ route('announcements.list') }}" class="text-sm text-green-600 hover:text-green-700">Lihat semua</a>
                        </div>
                    </div>
                    <div class="p-6">
                        @if($featuredAnnouncements->isNotEmpty())
                            <div class="space-y-4">
                                @foreach($featuredAnnouncements->take(4) as $announcement)
                                <div class="border-b border-gray-100 last:border-b-0 pb-4 last:pb-0">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <h3 class="font-medium text-gray-900 text-sm mb-1">
                                                <a href="{{ route('announcements.show', $announcement) }}" class="hover:text-green-600">
                                                    {{ $announcement->title }}
                                                </a>
                                            </h3>
                                            <p class="text-xs text-gray-600 mb-2">{{ Str::limit($announcement->content, 100) }}</p>
                                            <div class="flex items-center space-x-2 text-xs text-gray-500">
                                                <span class="px-2 py-1 bg-{{ $announcement->type === 'urgent' ? 'red' : 'blue' }}-100 text-{{ $announcement->type === 'urgent' ? 'red' : 'blue' }}-800 rounded-full">
                                                    {{ ucfirst($announcement->type) }}
                                                </span>
                                                <span>{{ $announcement->published_at?->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                </svg>
                                <p class="text-gray-500">Belum ada pengumuman</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Donation Progress -->
                <div class="bg-gradient-to-br from-green-50 to-blue-50 rounded-lg p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Progress Donasi</h2>

                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-600">Donasi Bulan Ini</span>
                                <span class="font-bold text-green-600">Rp {{ number_format($monthlyDonations ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ min(($monthlyDonations ?? 0) / 50000000 * 100, 100) }}%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Target: Rp 50.000.000</p>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-600">Donasi Tahun Ini</span>
                                <span class="font-bold text-blue-600">Rp {{ number_format($yearlyDonations ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(($yearlyDonations ?? 0) / 600000000 * 100, 100) }}%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Target: Rp 600.000.000</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('donations.index') }}" class="w-full bg-green-600 text-white text-center py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition duration-200 block">
                            💰 Berdonasi Sekarang
                        </a>
                    </div>
                </div>

                <!-- Quick Contact -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Kontak Darurat</h2>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Takmir Masjid</p>
                                <p class="text-sm text-gray-600">(021) 1234-5678</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.479 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.520.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">WhatsApp</p>
                                <p class="text-sm text-gray-600">+62 812-3456-7890</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="bg-green-600 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-white mb-4">Mari Bergabung Bersama Kami</h2>
        <p class="text-xl text-green-100 mb-8">Jadilah bagian dari komunitas muslim yang aktif dalam beribadah dan berbagi kebaikan</p>
        <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-4">
            <a href="{{ route('programs.index') }}" class="bg-white text-green-600 px-8 py-3 rounded-lg font-semibold hover:bg-green-50 transition duration-200">
                🤝 Bergabung Program
            </a>
            <a href="{{ route('contact') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-green-600 transition duration-200">
                📞 Hubungi Kami
            </a>
        </div>
    </div>
</section>
@endsection