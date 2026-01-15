<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MosqueProfile;

class MosqueProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MosqueProfile::create([
            'name' => 'Masjid Raya Al-Hikmah',
            'description' => 'Masjid Raya Al-Hikmah adalah pusat kegiatan keagamaan, sosial, dan pendidikan yang melayani umat Muslim di wilayah Jakarta Pusat. Kami berkomitmen untuk membangun umat yang beriman, bertakwa, dan berakhlak mulia.',
            'history' => 'Masjid Raya Al-Hikmah didirikan pada tahun 1985 oleh sekelompok masyarakat muslim yang peduli akan pentingnya tempat ibadah yang representatif. Pembangunan masjid ini dimulai dengan gotong royong masyarakat sekitar dan donasi dari berbagai pihak. Pada tahun 1987, masjid ini resmi dibuka untuk umum dan menjadi salah satu landmark keagamaan di Jakarta Pusat.',
            'vision' => 'Menjadi pusat pembinaan umat Islam yang unggul dalam bidang spiritual, sosial, dan pendidikan untuk mewujudkan masyarakat yang beriman, bertakwa, dan sejahtera.',
            'mission' => 'Menyelenggarakan kegiatan ibadah yang khusyuk dan berjamaah; Memberikan pendidikan agama Islam yang berkualitas; Mengembangkan program dakwah dan pembinaan umat; Melaksanakan kegiatan sosial kemasyarakatan; Memfasilitasi kegiatan pernikahan dan layanan keagamaan lainnya.',
            'address' => 'Jl. Raya Masjid No. 123, Jakarta Pusat 10710',
            'phone' => '(021) 1234-5678',
            'email' => 'info@masjidraya-alhikmah.id',
            'website' => 'https://masjidraya-alhikmah.id',
            'latitude' => -6.200000,
            'longitude' => 106.816666,
            'logo_path' => null,
            'social_media' => [
                'facebook' => 'https://facebook.com/masjidraya.alhikmah',
                'instagram' => 'https://instagram.com/masjidraya_alhikmah',
                'youtube' => 'https://youtube.com/c/MasjidRayaAlHikmah',
                'whatsapp' => '+628123456789'
            ],
            'facilities' => [
                'Ruang sholat utama kapasitas 2000 jamaah',
                'Ruang sholat wanita kapasitas 500 jamaah',
                'Tempat wudhu pria dan wanita',
                'Ruang serba guna',
                'Perpustakaan Islam',
                'Ruang TPA/TPQ',
                'Aula untuk acara pernikahan',
                'Dapur umum',
                'Parkir luas',
                'Sound system dan AC',
                'Lift untuk lansia dan disabilitas'
            ],
            'is_active' => true
        ]);
    }
}
