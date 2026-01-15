# TODO LIST - Website Masjid Raya

## Menu Utama Website Masjid Raya

### Menu Navigasi Utama:
1. **Beranda**
2. **Profil Masjid**
   - Sejarah Masjid
   - Visi & Misi
   - Struktur Organisasi
   - Fasilitas
3. **Jadwal Kegiatan**
   - Jadwal Sholat
   - Kajian & Pengajian
   - Event Khusus
   - Kalender Hijriyah
4. **Program & Layanan**
   - Pendidikan (TPA/TPQ, Tahfidz)
   - Sosial & Dakwah
   - Layanan Pernikahan
   - Layanan Jenazah
5. **Informasi**
   - Pengumuman
   - Berita
   - Artikel Islami
6. **Donasi & Zakat**
   - Infaq & Sedekah
   - Zakat
   - Wakaf
   - Laporan Keuangan
7. **Kontak**
   - Alamat & Peta
   - Nomor Telepon
   - Media Sosial

## Informasi Beranda Website Masjid Raya

### Informasi Utama (Above the Fold):
1. **Header dengan Branding**
   - Logo & Nama Masjid
   - Motto/Tagline
   - Navigasi Utama

2. **Hero Section**
   - Foto/Video Masjid
   - Waktu Sholat Hari Ini (Real-time)
   - Tanggal Hijriyah & Masehi

3. **Quick Actions**
   - Donasi Online
   - Daftar Kajian
   - Kontak Darurat

### Konten Utama Beranda:
4. **Pengumuman Terkini**
   - 3-5 pengumuman penting terbaru
   - Link ke halaman pengumuman lengkap

5. **Jadwal Kegiatan Mendatang**
   - Event minggu ini
   - Kajian rutin
   - Kegiatan khusus

6. **Galeri Aktivitas**
   - Foto kegiatan terbaru
   - Video dokumentasi

7. **Program Unggulan**
   - Highlight program utama masjid
   - Call-to-action untuk bergabung

## Struktur Navigasi & Hierarki Menu

### Primary Navigation (Header):
```
Beranda | Profil | Jadwal | Program | Informasi | Donasi | Kontak
```

### Secondary Navigation (Dropdown/Submenu):
- **Profil Masjid** → Sejarah, Visi Misi, Struktur, Fasilitas
- **Jadwal** → Sholat, Kajian, Event, Kalender
- **Program** → Pendidikan, Sosial, Pernikahan, Jenazah
- **Informasi** → Pengumuman, Berita, Artikel
- **Donasi** → Infaq, Zakat, Wakaf, Laporan

### Mobile Menu:
- Hamburger menu dengan prioritas:
  1. Waktu Sholat
  2. Donasi
  3. Jadwal Kegiatan
  4. Menu utama lainnya

## Fitur Khusus Masjid Raya

### Fitur Teknologi:
1. **Prayer Times API** - Waktu sholat otomatis berdasarkan lokasi
2. **Qibla Direction** - Penunjuk arah kiblat digital
3. **Live Streaming** - Siaran langsung sholat Jumat dan kajian
4. **Prayer Counter** - Jumlah jamaah sholat berjamaah
5. **Digital Donation** - Payment gateway untuk donasi online
6. **SMS/WhatsApp Notification** - Reminder jadwal kegiatan

### Fitur Khusus Masjid Raya:
7. **Multi-language Support** - Bahasa Indonesia, Arab, Inggris
8. **VIP Prayer Room Booking** - Reservasi ruang sholat khusus
9. **Event Management** - Pendaftaran acara besar (nikah, aqiqah)
10. **Parking Management** - Info ketersediaan parkir
11. **Mosque Tour** - Virtual tour 360° masjid
12. **Scholar Directory** - Database ustadz dan penceramah

## Layout Beranda dengan Prioritas Informasi

### Layout Structure (Top to Bottom):

**1. Header Section (Fixed)**
```
Logo + Nama Masjid | Navigasi Utama | Search | Bahasa
```

**2. Hero Banner (Fold 1)**
```
[Gambar Masjid] | [Waktu Sholat Real-time] | [Quick Donate Button]
```

**3. Critical Information Bar**
```
Pengumuman Penting | Cuaca | Jadwal Hari Ini
```

**4. Main Content Grid (3 Columns)**
```
Column 1: Jadwal Kegiatan     | Column 2: Berita Terbaru    | Column 3: Program Unggulan
Column 1: Live Streaming      | Column 2: Galeri Foto       | Column 3: Donasi Progress
```

**5. Secondary Content (2 Columns)**
```
Artikel Islami Terbaru | Testimoni & Review Jamaah
```

**6. Footer**
```
Kontak | Media Sosial | Lokasi | Newsletter Subscribe
```

### Prioritas Mobile (Responsive):
1. Waktu Sholat + Donate Button
2. Pengumuman Urgent
3. Jadwal Hari Ini
4. Live Streaming (jika ada)
5. Menu Navigasi Utama

## Status Pengerjaan

### Completed Tasks:
- [x] Analisis menu utama yang diperlukan untuk website masjid raya
- [x] Tentukan informasi penting yang harus ditampilkan di beranda
- [x] Buat struktur navigasi dan hierarki menu
- [x] Identifikasi fitur-fitur khusus untuk masjid raya
- [x] Susun layout beranda dengan prioritas informasi

### Completed Tasks:
- [x] Implementasi database schema untuk fitur-fitur tersebut
- [x] Buat model dan migration untuk tabel utama
- [x] Setup basic structure aplikasi Laravel
- [x] Implementasi controller dan route utama
- [x] Buat blade template untuk layout beranda

### Next Steps:
- [ ] Implementasi controller method untuk semua fitur
- [ ] Buat seeder untuk data sample
- [ ] Implementasi halaman profil masjid
- [ ] Implementasi halaman jadwal dan event
- [ ] Implementasi halaman program dan layanan
- [ ] Implementasi sistem donasi online
- [ ] Testing dan debugging
- [ ] Deployment dan konfigurasi production