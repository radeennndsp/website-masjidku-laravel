<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Program;
use Carbon\Carbon;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = [
            [
                'name' => 'TPA (Taman Pendidikan Al-Quran)',
                'description' => 'Program pendidikan Al-Quran untuk anak-anak usia 4-12 tahun dengan metode pembelajaran yang menyenangkan dan interaktif. Anak-anak akan belajar membaca, menulis, dan menghafal Al-Quran.',
                'category' => 'pendidikan',
                'type' => 'tpa',
                'schedule' => [
                    'senin' => '15:30-17:00',
                    'selasa' => '15:30-17:00',
                    'rabu' => '15:30-17:00',
                    'kamis' => '15:30-17:00',
                    'jumat' => 'libur',
                    'sabtu' => '08:00-10:00',
                    'minggu' => '08:00-10:00'
                ],
                'coordinator' => 'Ustadzah Siti Aminah, S.Pd.I',
                'contact' => '+628123456789',
                'capacity' => 100,
                'current_participants' => 78,
                'fee' => 100000,
                'is_free' => false,
                'is_active' => true,
                'is_featured' => true,
                'requires_registration' => true,
                'benefits' => [
                    'Belajar baca tulis Al-Quran',
                    'Hafalan surat-surat pendek',
                    'Pendidikan akhlak dan adab',
                    'Kegiatan fun learning',
                    'Sertifikat kelulusan'
                ]
            ],
            [
                'name' => 'Program Tahfidz Al-Quran',
                'description' => 'Program menghafal Al-Quran untuk remaja dan dewasa dengan bimbingan ustadz berpengalaman. Target hafalan minimal 5 juz per tahun dengan metode talaqqi dan muraja\'ah.',
                'category' => 'pendidikan',
                'type' => 'tahfidz',
                'schedule' => [
                    'senin' => '19:30-21:00',
                    'rabu' => '19:30-21:00',
                    'jumat' => '19:30-21:00',
                    'sabtu' => '06:00-07:30',
                    'minggu' => '06:00-07:30'
                ],
                'coordinator' => 'Ustadz Hafidz Muhammad, M.A',
                'contact' => '+628123456790',
                'capacity' => 30,
                'current_participants' => 25,
                'fee' => 250000,
                'is_free' => false,
                'is_active' => true,
                'is_featured' => true,
                'requires_registration' => true,
                'benefits' => [
                    'Bimbingan hafalan dengan metode terpadu',
                    'Talaqqi langsung dengan ustadz',
                    'Program muraja\'ah terjadwal',
                    'Evaluasi hafalan berkala',
                    'Sertifikat tahfidz'
                ]
            ],
            [
                'name' => 'Bantuan Sosial untuk Dhuafa',
                'description' => 'Program bantuan rutin untuk keluarga kurang mampu berupa sembako, bantuan pendidikan, dan beasiswa. Disalurkan setiap bulan kepada 50 keluarga binaan.',
                'category' => 'sosial',
                'type' => 'bantuan_sosial',
                'schedule' => [
                    'distribusi' => 'Setiap tanggal 15',
                    'pendaftaran' => 'Buka sepanjang tahun'
                ],
                'coordinator' => 'Bapak Supriyanto, S.E',
                'contact' => '+628123456791',
                'capacity' => 50,
                'current_participants' => 45,
                'is_free' => true,
                'is_active' => true,
                'is_featured' => true,
                'requires_registration' => true,
                'requirements' => 'KTP, Kartu Keluarga, Surat Keterangan Tidak Mampu'
            ],
            [
                'name' => 'Layanan Pernikahan Islami',
                'description' => 'Layanan lengkap untuk pernikahan Islami meliputi akad nikah, konsultasi pra-nikah, dan bimbingan keluarga sakinah. Tersedia paket lengkap dengan dokumentasi.',
                'category' => 'layanan',
                'type' => 'layanan_nikah',
                'coordinator' => 'Ustadz Ahmad Fauzi, Lc.',
                'contact' => '+628123456792',
                'fee' => 500000,
                'is_free' => false,
                'is_active' => true,
                'is_featured' => true,
                'requires_registration' => true,
                'benefits' => [
                    'Akad nikah di masjid',
                    'Konsultasi pra-nikah',
                    'Dokumentasi foto dan video',
                    'Sertifikat nikah',
                    'Bimbingan keluarga sakinah'
                ]
            ],
            [
                'name' => 'Kajian Fiqh Kontemporer',
                'description' => 'Kajian rutin setiap Ahad pagi membahas permasalahan fiqh dalam kehidupan modern. Dipimpin oleh ustadz berpengalaman dengan metode diskusi interaktif.',
                'category' => 'keagamaan',
                'type' => 'kajian_rutin',
                'schedule' => [
                    'minggu' => '08:00-10:00'
                ],
                'coordinator' => 'Ustadz Dr. Syafii Rahman, M.A',
                'contact' => '+628123456793',
                'is_free' => true,
                'is_active' => true,
                'is_featured' => true,
                'requires_registration' => false
            ]
        ];

        foreach ($programs as $program) {
            Program::create($program);
        }
    }
}
