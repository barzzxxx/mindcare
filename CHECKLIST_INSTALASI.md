# ✅ Checklist Instalasi MindCare v2.0

## 📦 Persiapan

### File yang Harus Ada
- [ ] `sql/database.sql` - Schema database utama
- [ ] `sql/update_fitur_baru.sql` - Update v2.0
- [ ] `sql/sample_data_mood.sql` - Sample data (opsional)
- [ ] `includes/config.php` - File konfigurasi
- [ ] Semua file di folder `user/`, `admin/`, `css/`, `js/`

### Software Requirements
- [ ] PHP 7.4+ atau 8.x terinstall
- [ ] MySQL 5.7+ atau MariaDB 10+ terinstall
- [ ] Web server (Apache/XAMPP/Laragon) running
- [ ] Browser modern (Chrome, Firefox, Edge)

---

## 🗄️ Setup Database

### Langkah 1: Buat Database
```sql
CREATE DATABASE mental_health_expert;
```
- [ ] Database `mental_health_expert` sudah dibuat

### Langkah 2: Import Schema Utama
Via phpMyAdmin:
- [ ] Buka phpMyAdmin
- [ ] Pilih database `mental_health_expert`
- [ ] Klik tab "Import"
- [ ] Pilih file `sql/database.sql`
- [ ] Klik "Go"
- [ ] Sukses tanpa error

Via Command Line:
```bash
mysql -u root -p mental_health_expert < sql/database.sql
```
- [ ] Command berhasil dijalankan

### Langkah 3: Import Update v2.0
Via phpMyAdmin:
- [ ] Pilih database `mental_health_expert`
- [ ] Klik tab "Import"
- [ ] Pilih file `sql/update_fitur_baru.sql`
- [ ] Klik "Go"
- [ ] Sukses tanpa error

Via Command Line:
```bash
mysql -u root -p mental_health_expert < sql/update_fitur_baru.sql
```
- [ ] Command berhasil dijalankan

### Langkah 4: (Opsional) Import Sample Data
```bash
mysql -u root -p mental_health_expert < sql/sample_data_mood.sql
```
- [ ] Sample data mood tracker terisi (opsional)

### Verifikasi Tabel
Cek tabel berikut sudah ada:
- [ ] `users` (dengan kolom baru: tanggal_lahir, jenis_kelamin, dll)
- [ ] `penyakit`
- [ ] `gejala`
- [ ] `cf_pakar`
- [ ] `konsultasi`
- [ ] `konsultasi_detail`
- [ ] `mood_tracker` ← BARU
- [ ] `konsultasi_catatan` ← BARU
- [ ] `self_care_tips` ← BARU
- [ ] `user_reminder` ← BARU

---

## ⚙️ Konfigurasi

### Edit `includes/config.php`
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');           // ← Sesuaikan
define('DB_PASS', '');               // ← Sesuaikan
define('DB_NAME', 'mental_health_expert');
define('SITE_URL', 'http://localhost/mental-health-expert'); // ← Sesuaikan
```

Checklist:
- [ ] `DB_HOST` sudah benar
- [ ] `DB_USER` sudah benar
- [ ] `DB_PASS` sudah benar (kosongkan jika tidak ada password)
- [ ] `DB_NAME` = `mental_health_expert`
- [ ] `SITE_URL` sesuai dengan lokasi folder Anda

---

## 🌐 Akses Aplikasi

### URL Aplikasi
- [ ] Buka browser
- [ ] Akses: `http://localhost/mental-health-expert`
- [ ] Halaman landing page muncul tanpa error

### Test Login Admin
- [ ] Klik "Masuk"
- [ ] Email: `admin@mental.id`
- [ ] Password: `password`
- [ ] Berhasil login ke dashboard admin

### Test Login User
- [ ] Logout dari admin
- [ ] Login dengan Email: `budi@email.com`
- [ ] Password: `password`
- [ ] Berhasil login ke dashboard user

---

## 🧪 Testing Fitur Baru

### 1. Navigasi Menu
- [ ] Menu "Mood Tracker" muncul di navbar
- [ ] Menu "Self-Care" muncul di navbar
- [ ] Menu "Profil Saya" muncul di dropdown user

### 2. Dashboard User
- [ ] Quick Actions (4 gradient cards) muncul
- [ ] Status Mental Terakhir card muncul (jika ada konsultasi)
- [ ] Grafik Riwayat CF muncul (jika ada konsultasi)
- [ ] Reminder badge muncul (jika 14+ hari tidak konsultasi)

### 3. Profil User
- [ ] Akses menu "Profil Saya"
- [ ] Form profil muncul dengan semua field
- [ ] Isi data: nama, email, tanggal lahir, gender, dll
- [ ] Simpan → Berhasil tanpa error
- [ ] Data tersimpan dan muncul saat reload

### 4. Mood Tracker
- [ ] Akses menu "Mood Tracker"
- [ ] Slider mood 1-10 berfungsi
- [ ] Emoji berubah sesuai mood level
- [ ] Isi catatan & aktivitas
- [ ] Simpan → Berhasil
- [ ] Grafik mood muncul (jika ada data)
- [ ] Statistik muncul (rata-rata, tertinggi, terendah)
- [ ] Riwayat mood muncul di bawah

### 5. Self-Care Tips
- [ ] Akses menu "Self-Care"
- [ ] 10 tips muncul dalam cards
- [ ] Filter kategori berfungsi
- [ ] Konten tips lengkap dan terbaca
- [ ] Hotline darurat muncul di bawah

### 6. Konsultasi & Catatan
- [ ] Lakukan konsultasi baru
- [ ] Lihat hasil konsultasi
- [ ] Scroll ke "Catatan Pribadi"
- [ ] Tulis catatan → Simpan
- [ ] Catatan tersimpan dan muncul saat reload
- [ ] Edit catatan → Update berhasil

### 7. Perbandingan Status
- [ ] Lakukan konsultasi kedua (dengan gejala berbeda)
- [ ] Lihat hasil konsultasi kedua
- [ ] Card "Perbandingan Status" muncul
- [ ] Menampilkan CF sebelumnya vs sekarang
- [ ] Badge naik/turun/stabil muncul
- [ ] Interpretasi perubahan muncul

### 8. Grafik Riwayat
- [ ] Akses menu "Riwayat"
- [ ] Grafik Tren CF muncul di atas
- [ ] Statistik (rata-rata, tertinggi, terendah, tren) muncul
- [ ] Tabel riwayat muncul di bawah

---

## 🎨 Visual Check

### Responsiveness
- [ ] Buka di desktop → Layout rapi
- [ ] Buka di tablet (resize browser) → Layout responsive
- [ ] Buka di mobile (resize browser) → Layout mobile-friendly

### Grafik
- [ ] Grafik mood tracker muncul dengan benar
- [ ] Grafik CF di dashboard muncul
- [ ] Grafik tren CF di riwayat muncul
- [ ] Tooltip grafik berfungsi saat hover
- [ ] Warna grafik sesuai (gradient, color-coded points)

### Interaktivitas
- [ ] Hover effect pada cards berfungsi (hover-lift)
- [ ] Slider mood tracker smooth
- [ ] Dropdown menu berfungsi
- [ ] Alert/flash message muncul setelah aksi
- [ ] Button hover effects berfungsi

---

## 🐛 Troubleshooting

### Jika Menu Baru Tidak Muncul
- [ ] Clear cache browser (Ctrl+F5)
- [ ] Hard reload (Ctrl+Shift+R)
- [ ] Cek apakah `includes/header.php` sudah terupdate

### Jika Grafik Tidak Muncul
- [ ] Cek koneksi internet (Chart.js dari CDN)
- [ ] Buka Console browser (F12) → Lihat error
- [ ] Pastikan ada data konsultasi/mood

### Jika Error 500
- [ ] Cek `includes/config.php` → Database credentials
- [ ] Cek error log PHP
- [ ] Pastikan semua tabel sudah dibuat

### Jika Data Tidak Tersimpan
- [ ] Cek Console browser → Lihat error
- [ ] Cek apakah tabel baru sudah dibuat
- [ ] Cek permission database user

---

## 📊 Verifikasi Data

### Cek Data di Database
Via phpMyAdmin atau MySQL:

```sql
-- Cek kolom baru di users
DESCRIBE users;

-- Cek tabel mood_tracker
SELECT * FROM mood_tracker LIMIT 5;

-- Cek tabel self_care_tips
SELECT COUNT(*) FROM self_care_tips; -- Harus 10

-- Cek tabel konsultasi_catatan
DESCRIBE konsultasi_catatan;
```

- [ ] Kolom baru di `users` ada
- [ ] Tabel `mood_tracker` ada
- [ ] Tabel `self_care_tips` ada dengan 10 data
- [ ] Tabel `konsultasi_catatan` ada

---

## 📚 Dokumentasi

### Baca Dokumentasi
- [ ] `README.md` - Overview sistem
- [ ] `FITUR_BARU.md` - Detail fitur baru
- [ ] `QUICK_START.md` - Panduan cepat
- [ ] `CHANGELOG.md` - Catatan perubahan
- [ ] `SUMMARY_FITUR_BARU.md` - Summary lengkap

---

## ✅ Final Check

### Semua Fitur Berfungsi
- [ ] Login & Logout
- [ ] Dashboard dengan grafik
- [ ] Profil user lengkap
- [ ] Mood tracker dengan grafik
- [ ] Self-care tips
- [ ] Konsultasi
- [ ] Catatan pribadi
- [ ] Perbandingan status
- [ ] Riwayat dengan grafik tren
- [ ] Reminder badge

### Performance
- [ ] Halaman load cepat (<3 detik)
- [ ] Tidak ada error di Console browser
- [ ] Grafik render dengan smooth
- [ ] Form submit responsive

### Security
- [ ] Password di-hash (bcrypt)
- [ ] SQL injection protected (prepared statements)
- [ ] XSS protected (sanitize function)
- [ ] Session management berfungsi

---

## 🎉 Selesai!

Jika semua checklist di atas sudah ✅, maka:

**🎊 INSTALASI BERHASIL! 🎊**

Sistem MindCare v2.0 sudah siap digunakan dengan semua fitur baru:
- 😊 Mood Tracker
- 💡 Self-Care Tips
- 👤 Profil Lengkap
- 📝 Catatan Pribadi
- 🔔 Reminder
- 📊 Grafik & Analytics

---

## 📞 Support

Jika ada masalah:
1. Cek dokumentasi di `FITUR_BARU.md`
2. Cek troubleshooting di `QUICK_START.md`
3. Cek Console browser untuk error
4. Cek error log PHP/MySQL

---

**Version:** 2.0.0  
**Last Updated:** 28 Februari 2024  
**Status:** ✅ PRODUCTION READY
