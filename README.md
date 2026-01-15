# Website Masjidku - Sistem Manajemen Masjid Terintegrasi

Platform digital modern untuk manajemen dan informasi masjid yang komprehensif. Website Masjidku menyediakan solusi terintegrasi untuk mengelola informasi masjid, jadwal kegiatan, donasi online, dan komunikasi dengan jamaah.

## 🌟 Fitur Utama

### Core Features
- **Beranda Dinamis** - Informasi real-time waktu sholat, pengumuman terkini, dan jadwal kegiatan
- **Profil Masjid** - Sejarah, visi misi, struktur organisasi, dan fasilitas
- **Jadwal Kegiatan** - Jadwal sholat, kajian, event khusus, dan kalender hijriyah
- **Program & Layanan** - Pendidikan (TPA/TPQ), layanan pernikahan, dan layanan jenazah
- **Sistem Donasi** - Donasi online dengan berbagai metode pembayaran
- **Manajemen Informasi** - Pengumuman, berita, dan artikel islami

### Advanced Features
- Prayer Times API - Waktu sholat otomatis berdasarkan lokasi
- Multi-language Support - Bahasa Indonesia, Arab, dan Inggris
- Event Management - Pendaftaran acara besar dengan sistem terintegrasi
- Virtual Tour - Tour 360° masjid dan fasilitas
- Scholar Directory - Database ustadz dan penceramah
- SMS/WhatsApp Notification - Reminder jadwal kegiatan otomatis

## 💻 Stack Teknologi

- **Framework**: Laravel 11
- **Frontend**: Blade Templates dengan Tailwind CSS
- **Database**: MySQL/MariaDB
- **Build Tool**: Vite
- **Testing**: PHPUnit
- **Package Manager**: Composer & NPM

## 📋 Persyaratan Sistem

Sebelum memulai, pastikan Anda memiliki:

- **PHP** >= 8.2
- **Composer** >= 2.5
- **Node.js** >= 18.x & **npm** >= 9.x
- **MySQL** >= 5.7 atau **MariaDB** >= 10.3
- **Git**

## 🚀 Panduan Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/yourusername/website-masjidku-laravel.git
cd website-masjidku-laravel
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Frontend Dependencies

```bash
npm install
```

### 4. Setup Environment Configuration

Copy file `.env.example` ke `.env`:

```bash
cp .env.example .env
```

Edit file `.env` dan atur konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=website_masjidku
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Migrate Database

```bash
php artisan migrate
```

### 7. Seed Database (Opsional - untuk data sample)

```bash
php artisan db:seed
```

### 8. Build Frontend Assets

```bash
npm run build
```

Untuk development dengan hot reload:

```bash
npm run dev
```

### 9. Jalankan Development Server

```bash
php artisan serve
```

Aplikasi akan tersedia di `http://localhost:8000`

## 🔧 Konfigurasi Lanjutan

### Database Migration

Jalankan migrasi untuk membuat struktur database:

```bash
php artisan migrate --force
```

### Refresh Database (Development Only)

```bash
php artisan migrate:refresh --seed
```

### Generate Storage Link

```bash
php artisan storage:link
```

## 📁 Struktur Direktori

```
website-masjidku-laravel/
├── app/
│   ├── Http/Controllers/          # Controller aplikasi
│   ├── Models/                    # Model Eloquent
│   └── Providers/                 # Service Providers
├── config/                        # File konfigurasi
├── database/
│   ├── factories/                 # Factory untuk testing
│   ├── migrations/                # Database migrations
│   └── seeders/                   # Database seeders
├── public/                        # File publik (assets, index.php)
├── resources/
│   ├── css/                       # Stylesheet
│   ├── js/                        # JavaScript
│   └── views/                     # Blade templates
├── routes/                        # Route definitions
├── storage/                       # File storage & logs
├── tests/                         # Unit & Feature tests
├── vendor/                        # Composer dependencies
├── .env.example                   # Environment template
├── composer.json                  # PHP dependencies
├── package.json                   # NPM dependencies
├── vite.config.js                 # Vite configuration
└── tailwind.config.js             # Tailwind CSS configuration
```

## 📊 Database Models

### Model Utama

| Model | Deskripsi |
|-------|-----------|
| `User` | Pengguna sistem (admin, kontributor) |
| `MosqueProfile` | Profil dan informasi masjid |
| `PrayerTime` | Jadwal waktu sholat |
| `Announcement` | Pengumuman dan informasi terkini |
| `Event` | Event dan kegiatan khusus |
| `Program` | Program dan layanan masjid |
| `Donation` | Data donasi dan transaksi |

## 🎯 Struktur Menu Navigasi

### Primary Navigation
```
Beranda | Profil Masjid | Jadwal | Program | Informasi | Donasi | Kontak
```

### Secondary Navigation

- **Profil Masjid** → Sejarah, Visi Misi, Struktur, Fasilitas
- **Jadwal** → Sholat, Kajian, Event, Kalender Hijriyah
- **Program** → Pendidikan, Sosial, Pernikahan, Jenazah
- **Informasi** → Pengumuman, Berita, Artikel Islami
- **Donasi** → Infaq, Zakat, Wakaf, Laporan Keuangan

## 🧪 Testing

### Menjalankan Unit Tests

```bash
php artisan test
```

### Menjalankan Tests dengan Coverage Report

```bash
php artisan test --coverage
```

### Menjalankan Test File Spesifik

```bash
php artisan test tests/Feature/ExampleTest.php
```

## 📦 Build untuk Production

### Compile Assets

```bash
npm run build
```

### Optimize untuk Production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Clear Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📝 Dokumentasi Fitur

### Jadwal Sholat
- Integrasi dengan Prayer Times API untuk waktu sholat otomatis
- Tampilan real-time di beranda
- Reminder WhatsApp/SMS untuk jamaah

### Sistem Donasi
- Multiple payment gateway integration
- Laporan donasi dan keuangan
- Receipt otomatis untuk donatur

### Manajemen Event
- Pendaftaran online untuk acara
- Tracking peserta dan konfirmasi
- Notifikasi otomatis kepada peserta

## 🤝 Kontribusi

Kontribusi sangat diterima! Untuk kontribusi:

1. Fork repository ini
2. Buat branch feature (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## 📜 Lisensi

Project ini dilisensikan di bawah MIT License - lihat file [LICENSE](LICENSE) untuk detail.

## 📞 Kontak & Dukungan

- **Email**: support@website-masjidku.com
- **Website**: https://website-masjidku.com
- **Issues**: [GitHub Issues](https://github.com/yourusername/website-masjidku-laravel/issues)

## 📋 Roadmap & Progress

### Completed ✅
- [x] Setup database schema dan models
- [x] Implementasi struktur aplikasi Laravel
- [x] Blade templates dan layout dasar
- [x] Configuration environment

### In Progress 🔄
- [ ] Implementasi controller untuk semua fitur
- [ ] Seeder untuk data sample
- [ ] Frontend responsive design

### Planned 📌
- [ ] Halaman profil masjid
- [ ] Jadwal dan event management
- [ ] Sistem donasi online
- [ ] Admin dashboard
- [ ] Mobile app (React Native)
- [ ] API untuk third-party integration
- [ ] Testing dan documentation
- [ ] Deployment production

## 👥 Tim Pengembang

- **Lead Developer**: [Nama Anda]
- **Designer**: [Nama Designer]
- **Project Manager**: [Nama PM]

---

**Terakhir diupdate**: 15 Januari 2026