<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'title' => 'Kajian Tafsir Al-Quran Juz 30',
                'description' => 'Kajian mendalam tentang tafsir surat-surat pendek dalam Juz 30 yang sering dibaca dalam sholat sehari-hari. Kajian dipimpin oleh Ustadz Dr. Muhammad Ridwan, M.A.',
                'type' => 'kajian',
                'start_datetime' => Carbon::now()->addDays(3)->setTime(19, 30),
                'end_datetime' => Carbon::now()->addDays(3)->setTime(21, 0),
                'location' => 'Ruang Utama Masjid',
                'speaker' => 'Ustadz Dr. Muhammad Ridwan, M.A.',
                'capacity' => 200,
                'registered_count' => 45,
                'is_free' => true,
                'requires_registration' => false,
                'status' => 'published'
            ],
            [
                'title' => 'Pelatihan Manasik Haji dan Umroh',
                'description' => 'Pelatihan lengkap tentang tata cara pelaksanaan ibadah haji dan umroh, dilengkapi dengan praktik langsung dan sesi tanya jawab.',
                'type' => 'event_khusus',
                'start_datetime' => Carbon::now()->addDays(7)->setTime(8, 0),
                'end_datetime' => Carbon::now()->addDays(7)->setTime(16, 0),
                'location' => 'Aula Masjid',
                'speaker' => 'Tim Pembimbing Haji Masjid Al-Hikmah',
                'capacity' => 100,
                'registered_count' => 78,
                'fee' => 50000,
                'is_free' => false,
                'requires_registration' => true,
                'status' => 'published',
                'contact_info' => [
                    'phone' => '(021) 1234-5678',
                    'whatsapp' => '+628123456789',
                    'email' => 'haji@masjidraya-alhikmah.id'
                ]
            ],
            [
                'title' => 'Pengajian Rutin Ahad Pagi',
                'description' => 'Pengajian rutin setiap hari Ahad pagi dengan tema "Akhlak Mulia dalam Kehidupan Berkeluarga". Terbuka untuk seluruh keluarga muslim.',
                'type' => 'pengajian',
                'start_datetime' => Carbon::now()->addDays(5)->setTime(8, 0),
                'end_datetime' => Carbon::now()->addDays(5)->setTime(10, 0),
                'location' => 'Ruang Utama Masjid',
                'speaker' => 'Ustadz Ahmad Fauzi, Lc.',
                'capacity' => 300,
                'registered_count' => 0,
                'is_free' => true,
                'requires_registration' => false,
                'status' => 'published'
            ],
            [
                'title' => 'Layanan Akad Nikah',
                'description' => 'Layanan akad nikah dengan suasana khusyuk di masjid. Paket lengkap termasuk dokumentasi dan konsultasi pra-nikah.',
                'type' => 'nikah',
                'start_datetime' => Carbon::now()->addDays(14)->setTime(10, 0),
                'end_datetime' => Carbon::now()->addDays(14)->setTime(12, 0),
                'location' => 'Aula Utama Masjid',
                'speaker' => 'KUA Jakarta Pusat',
                'capacity' => 150,
                'registered_count' => 1,
                'fee' => 500000,
                'is_free' => false,
                'requires_registration' => true,
                'status' => 'published',
                'requirements' => 'Surat nikah dari KUA, fotokopi KTP mempelai, pas foto 4x6',
                'contact_info' => [
                    'phone' => '(021) 1234-5678',
                    'whatsapp' => '+628123456789'
                ]
            ],
            [
                'title' => 'Kelas TPA untuk Anak-anak',
                'description' => 'Program pendidikan Al-Quran untuk anak-anak usia 6-12 tahun. Metode pembelajaran menyenangkan dengan pendekatan modern.',
                'type' => 'tpa',
                'start_datetime' => Carbon::now()->addDays(1)->setTime(15, 30),
                'end_datetime' => Carbon::now()->addDays(1)->setTime(17, 0),
                'location' => 'Ruang TPA Lantai 2',
                'speaker' => 'Tim Pengajar TPA Al-Hikmah',
                'capacity' => 50,
                'registered_count' => 35,
                'fee' => 100000,
                'is_free' => false,
                'requires_registration' => true,
                'status' => 'published'
            ]
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}
