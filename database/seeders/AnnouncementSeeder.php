<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Announcement;
use Carbon\Carbon;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $announcements = [
            [
                'title' => 'Pemberitahuan Perubahan Jadwal Sholat Jumat',
                'content' => 'Bersama ini kami informasikan bahwa mulai minggu depan, jadwal Sholat Jumat akan dimajukan menjadi pukul 11.30 WIB dikarenakan memasuki musim kemarau. Jamaah diharapkan hadir lebih awal untuk mendapatkan tempat yang nyaman.',
                'type' => 'urgent',
                'priority' => 'urgent',
                'is_active' => true,
                'is_featured' => true,
                'published_at' => Carbon::now()->subDays(1),
                'expires_at' => Carbon::now()->addDays(7)
            ],
            [
                'title' => 'Pendaftaran Kelas Tahfidz Al-Quran Gelombang 2',
                'content' => 'Alhamdulillah, program Tahfidz Al-Quran kami telah berjalan dengan baik. Kini dibuka pendaftaran gelombang kedua untuk periode Januari-Juni 2025. Kuota terbatas hanya 30 peserta. Biaya pendaftaran Rp 250.000 sudah termasuk mushaf dan buku panduan.',
                'type' => 'general',
                'priority' => 'high',
                'is_active' => true,
                'is_featured' => true,
                'published_at' => Carbon::now()->subDays(3)
            ],
            [
                'title' => 'Kegiatan Santunan Anak Yatim Bulan Ramadhan',
                'content' => 'Dalam rangka menyambut bulan suci Ramadhan, Masjid Raya Al-Hikmah akan mengadakan kegiatan santunan untuk 100 anak yatim di wilayah Jakarta Pusat. Kegiatan akan dilaksanakan pada hari Sabtu, 15 Maret 2025 pukul 08.00 WIB. Mari berpartisipasi dalam kegiatan mulia ini.',
                'type' => 'event',
                'priority' => 'normal',
                'is_active' => true,
                'is_featured' => true,
                'published_at' => Carbon::now()->subDays(5)
            ],
            [
                'title' => 'Renovasi Toilet dan Tempat Wudhu',
                'content' => 'Untuk meningkatkan kenyamanan jamaah, kami akan melakukan renovasi toilet dan tempat wudhu dari tanggal 1-15 Februari 2025. Selama masa renovasi, jamaah dapat menggunakan fasilitas darurat yang telah kami siapkan di bagian samping masjid.',
                'type' => 'general',
                'priority' => 'normal',
                'is_active' => true,
                'is_featured' => false,
                'published_at' => Carbon::now()->subWeek()
            ],
            [
                'title' => 'Kajian Bulanan: Fiqh Muamalah dalam Kehidupan Sehari-hari',
                'content' => 'Ustadz Dr. Ahmad Syafii akan mengisi kajian bulanan dengan tema "Fiqh Muamalah dalam Kehidupan Sehari-hari" pada hari Minggu, 2 Februari 2025 pukul 08.00-10.00 WIB. Kajian terbuka untuk umum dan gratis. Silakan datang lebih awal untuk mendapatkan tempat.',
                'type' => 'event',
                'priority' => 'normal',
                'is_active' => true,
                'is_featured' => true,
                'published_at' => Carbon::now()->subDays(2)
            ]
        ];

        foreach ($announcements as $announcement) {
            Announcement::create($announcement);
        }
    }
}
