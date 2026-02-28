# 🧠 MindCare — Sistem Pakar Kesehatan Mental Ringan
### Berbasis Metode Certainty Factor (CF) | PHP + MySQL + Bootstrap 5

---

## 📋 Deskripsi Sistem

MindCare adalah sistem pakar berbasis web yang membantu mengidentifikasi jenis gangguan kesehatan mental ringan menggunakan **Metode Certainty Factor (CF)**. Pengguna menjawab serangkaian gejala, dan sistem menghitung nilai CF untuk menentukan diagnosis yang paling mungkin.

---

## 🗂️ Struktur File

```
mental-health-expert/
├── index.php              ← Landing page
├── login.php              ← Halaman login
├── register.php           ← Halaman registrasi
├── logout.php             ← Handler logout
│
├── includes/
│   ├── config.php         ← Konfigurasi DB + helper functions
│   ├── header.php         ← Header/navbar template
│   ├── footer.php         ← Footer template
│   └── admin_sidebar.php  ← Sidebar admin
│
├── user/
│   ├── dashboard.php      ← Dashboard pengguna
│   ├── konsultasi.php     ← Form konsultasi + proses CF
│   ├── hasil.php          ← Tampilan hasil diagnosis
│   └── riwayat.php        ← Riwayat konsultasi
│
├── admin/
│   ├── dashboard.php      ← Dashboard admin
│   ├── penyakit.php       ← CRUD gangguan mental
│   ├── gejala.php         ← CRUD gejala
│   ├── cf_pakar.php       ← CRUD nilai CF pakar
│   ├── konsultasi.php     ← Lihat semua konsultasi
│   └── api_detail.php     ← AJAX detail konsultasi
│
├── css/
│   └── style.css          ← Stylesheet utama
│
├── js/
│   └── script.js          ← JavaScript interaktif
│
└── sql/
    └── database.sql       ← Script SQL lengkap (schema + data)
```

---

## ⚙️ Instalasi

### Prasyarat
- PHP 7.4+ atau 8.x
- MySQL 5.7+ / MariaDB 10+
- Web server: Apache/XAMPP/Laragon
- Browser modern

### Langkah Instalasi

#### 1. Clone / Copy project
```bash
cp -r mental-health-expert/ /var/www/html/
# atau untuk XAMPP:
# letakkan di C:/xampp/htdocs/mental-health-expert/
```

#### 2. Import Database
- Buka **phpMyAdmin**
- Buat database baru (nama bebas, misalnya `mental_health_expert`)
- Import file `sql/database.sql`

#### 3. Konfigurasi
Edit file `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // Username MySQL Anda
define('DB_PASS', '');            // Password MySQL Anda
define('DB_NAME', 'mental_health_expert');
define('SITE_URL', 'http://localhost/mental-health-expert');
```

#### 4. Jalankan
- Akses: `http://localhost/mental-health-expert`

#### 5. Update Fitur Baru (v2.0)
Jika Anda sudah punya database lama, jalankan update:
```bash
# Import file update
mysql -u root -p mental_health_expert < sql/update_fitur_baru.sql

# Atau via phpMyAdmin:
# Import file sql/update_fitur_baru.sql
```

Lihat dokumentasi lengkap di `FITUR_BARU.md`

---

## 🔑 Akun Default

| Role  | Email              | Password  |
|-------|--------------------|-----------|
| Admin | admin@mental.id    | password  |
| User  | budi@email.com     | password  |

---

## 🧮 Algoritma Certainty Factor

### Formula CF Gejala
```
CF_gejala = CF_user × CF_pakar
```
- **CF_user** = tingkat keyakinan pengguna (0.2 – 1.0)
- **CF_pakar** = nilai yang ditetapkan pakar/literatur

### Formula Kombinasi CF
```
CF_combine = CF1 + CF2 × (1 - CF1)
```
Diaplikasikan secara berulang untuk semua gejala yang relevan terhadap suatu penyakit.

### Skala Interpretasi
| Nilai CF | Interpretasi    |
|----------|-----------------|
| 0.0–0.19 | Tidak terindikasi |
| 0.2–0.39 | Sedikit yakin   |
| 0.4–0.59 | Cukup yakin     |
| 0.6–0.79 | Yakin           |
| 0.8–1.0  | Sangat yakin    |

---

## 🏥 Basis Pengetahuan

### Gangguan Mental (5 Penyakit)
1. **Stres** — tekanan berlebih terhadap tuntutan hidup
2. **Kecemasan** — rasa khawatir/takut berlebihan
3. **Depresi Ringan** — perasaan sedih berkepanjangan
4. **Insomnia** — gangguan tidur
5. **Burnout** — kelelahan ekstrem akibat tekanan kerja

### Gejala (20 Gejala)
G01–G20 mencakup: sulit tidur, mudah marah, cemas berlebihan, sulit konsentrasi, nafsu makan menurun, sering sedih, mudah lelah, jantung berdebar, putus asa, tidak semangat, sering terbangun, keringat dingin, menarik diri sosial, pikiran negatif, sakit kepala, merasa tidak berharga, gangguan pencernaan, merasa tertekan, kelelahan ekstrem, ketegangan otot.

---

## ✨ Fitur Sistem

### Pengguna
- ✅ Registrasi & Login
- ✅ **Profil Lengkap** — data pribadi, riwayat medis, kontak darurat
- ✅ **Mood Tracker** — jurnal harian dengan grafik tren mood 30 hari
- ✅ **Self-Care Tips** — 10+ panduan praktis kesehatan mental (7 kategori)
- ✅ Konsultasi dengan 20 gejala
- ✅ Slider CF User (0.2–1.0)
- ✅ Hasil diagnosis + interpretasi CF
- ✅ **Status Mental Terakhir** — menampilkan kondisi terkini dengan interpretasi
- ✅ **Grafik Riwayat CF** — visualisasi tren nilai CF dari waktu ke waktu
- ✅ **Perbandingan Status** — membandingkan hasil konsultasi dengan sebelumnya
- ✅ **Catatan Pribadi** — tambahkan catatan di setiap hasil konsultasi
- ✅ **Reminder Konsultasi** — badge otomatis jika 14+ hari tidak konsultasi
- ✅ Grafik CF per penyakit
- ✅ Tabel detail perhitungan CF
- ✅ Saran penanganan
- ✅ Riwayat konsultasi dengan statistik (rata-rata, tertinggi, terendah, tren)
- ✅ Cetak hasil

### Admin
- ✅ Dashboard dengan statistik & grafik
- ✅ **Dashboard Analytics** - Grafik tren konsultasi, top 10 gejala, avg CF
- ✅ **Manajemen User** - CRUD lengkap (tambah, edit, hapus user)
- ✅ CRUD Penyakit (gangguan mental)
- ✅ CRUD Gejala
- ✅ CRUD Nilai CF Pakar
- ✅ Lihat semua data konsultasi
- ✅ Detail konsultasi per user (modal)
- ✅ Filter & pencarian data

---

## 🛠️ Teknologi

- **Frontend**: HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons
- **Backend**: PHP 8 Native (tanpa framework)
- **Database**: MySQL / MariaDB
- **Font**: Inter (Google Fonts)
- **JavaScript**: Vanilla JS

---

## ⚠️ Disclaimer

Sistem ini dibuat untuk keperluan **akademis** dan **bukan pengganti diagnosis profesional**. Hasil konsultasi harus dikonfirmasi dengan psikolog atau tenaga kesehatan mental yang berwenang.

---

*Dibuat dengan ❤️ — Sistem Pakar Kesehatan Mental berbasis Certainty Factor*
