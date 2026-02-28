# 🚀 Quick Start Guide - MindCare v2.0

## 🎯 Untuk Pengguna Baru

### 1️⃣ Setup Database (5 menit)

```bash
# 1. Buat database
CREATE DATABASE mental_health_expert;

# 2. Import schema utama
mysql -u root -p mental_health_expert < sql/database.sql

# 3. Import fitur baru
mysql -u root -p mental_health_expert < sql/update_fitur_baru.sql

# 4. (Opsional) Import sample data mood tracker
mysql -u root -p mental_health_expert < sql/sample_data_mood.sql
```

**Via phpMyAdmin:**
1. Buat database `mental_health_expert`
2. Import `sql/database.sql`
3. Import `sql/update_fitur_baru.sql`
4. (Opsional) Import `sql/sample_data_mood.sql`

### 2️⃣ Konfigurasi (2 menit)

Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Password MySQL Anda
define('DB_NAME', 'mental_health_expert');
define('SITE_URL', 'http://localhost/mental-health-expert');
```

### 3️⃣ Akses Aplikasi

**URL:** `http://localhost/mental-health-expert`

**Login Admin:**
- Email: `admin@mental.id`
- Password: `password`

**Login User:**
- Email: `budi@email.com`
- Password: `password`

---

## 🎨 Untuk Pengguna Lama (Update dari v1.0)

### Update Database Saja

```bash
# Backup dulu!
mysqldump -u root -p mental_health_expert > backup.sql

# Jalankan update
mysql -u root -p mental_health_expert < sql/update_fitur_baru.sql
```

**Via phpMyAdmin:**
1. Export database (backup)
2. Import `sql/update_fitur_baru.sql`
3. Refresh browser (Ctrl+F5)

---

## 🧪 Testing Fitur Baru

### Sebagai User:

1. **Login** sebagai `budi@email.com`

2. **Lengkapi Profil**
   - Klik dropdown → Profil Saya
   - Isi data pribadi, riwayat medis, kontak darurat
   - Simpan

3. **Catat Mood Hari Ini**
   - Menu → Mood Tracker
   - Geser slider mood (1-10)
   - Tulis catatan & aktivitas
   - Simpan
   - Lihat grafik tren mood

4. **Baca Self-Care Tips**
   - Menu → Self-Care
   - Filter berdasarkan kategori
   - Baca tips praktis

5. **Lakukan Konsultasi**
   - Menu → Konsultasi
   - Jawab gejala yang dialami
   - Lihat hasil diagnosis

6. **Tambah Catatan Pribadi**
   - Di halaman hasil konsultasi
   - Scroll ke "Catatan Pribadi"
   - Tulis refleksi Anda
   - Simpan

7. **Lihat Perbandingan Status**
   - Lakukan konsultasi kedua
   - Lihat card "Perbandingan Status"
   - Cek tren naik/turun/stabil

8. **Check Reminder**
   - Jika 14+ hari tidak konsultasi
   - Badge kuning muncul di dashboard

---

## 📊 Fitur Unggulan

### 1. Mood Tracker 😊
- Jurnal harian dengan emoji interaktif
- Grafik tren 30 hari
- Statistik lengkap

### 2. Self-Care Tips 💡
- 10+ panduan praktis
- 7 kategori (Mindfulness, Stress, Sleep, dll)
- Hotline darurat

### 3. Profil Lengkap 👤
- Data pribadi detail
- Riwayat medis
- Kontak darurat

### 4. Catatan Pribadi 📝
- Refleksi di setiap konsultasi
- Editable kapan saja

### 5. Reminder & Tracking 🔔
- Badge otomatis
- Perbandingan status
- Grafik riwayat CF

---

## 🎓 Tips Penggunaan

### Untuk Demo/Presentasi:

1. **Siapkan Sample Data**
   - Import `sql/sample_data_mood.sql`
   - Grafik mood langsung terisi

2. **Lakukan 2-3 Konsultasi**
   - Dengan gejala berbeda
   - Untuk menunjukkan perbandingan status

3. **Lengkapi Profil**
   - Agar terlihat profesional

4. **Highlight Fitur Grafik**
   - Mood tracker chart
   - CF trend chart
   - Sangat visual & menarik

### Untuk Development:

1. **Check Console Browser**
   - F12 → Console
   - Pastikan tidak ada error JavaScript

2. **Test Responsive**
   - Mobile view
   - Tablet view

3. **Test All CRUD**
   - Create, Read, Update mood
   - Create catatan pribadi

---

## 🐛 Troubleshooting

### Grafik tidak muncul?
- Check koneksi internet (Chart.js dari CDN)
- Buka console browser, lihat error

### Menu baru tidak ada?
- Clear cache browser (Ctrl+F5)
- Pastikan sudah update database

### Error 500?
- Check `includes/config.php`
- Pastikan database credentials benar

### Data tidak tersimpan?
- Check tabel sudah dibuat
- Lihat error di console

---

## 📞 Support

**Dokumentasi Lengkap:** `FITUR_BARU.md`

**File Penting:**
- `sql/database.sql` - Schema utama
- `sql/update_fitur_baru.sql` - Update v2.0
- `sql/sample_data_mood.sql` - Sample data (opsional)
- `CARA_UPDATE.txt` - Instruksi singkat

---

## ✅ Checklist Instalasi

- [ ] Database dibuat
- [ ] `database.sql` diimport
- [ ] `update_fitur_baru.sql` diimport
- [ ] `config.php` sudah dikonfigurasi
- [ ] Bisa login admin & user
- [ ] Menu baru muncul (Mood Tracker, Self-Care)
- [ ] Profil bisa diakses
- [ ] Grafik muncul dengan benar
- [ ] Catatan pribadi bisa disimpan

---

**Selamat menggunakan MindCare v2.0! 🎉**

*Sistem Pakar Kesehatan Mental dengan Certainty Factor*
