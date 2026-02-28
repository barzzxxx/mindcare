# 📝 Changelog - MindCare

## [2.1.0] - 2024-02-28

### 🎯 Admin Features

#### Dashboard Analytics (Enhanced)
- **Stats Cards Baru**
  - User Aktif (30 hari terakhir)
  - Konsultasi Hari Ini
  
- **Grafik Tren Konsultasi**
  - Line chart interaktif (Chart.js)
  - Data 30 hari terakhir
  - Gradient fill & tooltip
  
- **Top 10 Gejala Paling Sering**
  - Ranking gejala dengan progress bar
  - Menampilkan kode + nama gejala
  - Jumlah kemunculan
  
- **Rata-rata CF per Gangguan**
  - Tabel statistik lengkap
  - Avg CF, jumlah kasus, level badge
  - Evaluasi akurasi diagnosis

#### Manajemen User (CRUD Lengkap)
- **Daftar User** dengan info lengkap
  - Nama, email, role
  - Total konsultasi
  - Terakhir konsultasi
  - Tanggal registrasi
  
- **Tambah User Baru**
  - Modal form
  - Validasi lengkap
  - Password auto-hash (bcrypt)
  
- **Edit User**
  - Update nama, email, role
  - Password opsional
  - Pre-filled form
  
- **Hapus User**
  - Konfirmasi dialog
  - Cascade delete konsultasi
  - Proteksi hapus akun sendiri
  
- **Search & Pagination**
  - Cari nama/email
  - 15 user per halaman
  - Maintain query saat pindah halaman

### 🗂️ File Changes
- **New:** `admin/users.php` - Manajemen user
- **Modified:** `admin/dashboard.php` - Enhanced analytics
- **Modified:** `includes/admin_sidebar.php` - Menu baru
- **New:** `FITUR_ADMIN_BARU.md` - Dokumentasi

### 🔒 Security
- Admin tidak bisa hapus akun sendiri
- Password hashing dengan bcrypt
- Prepared statements
- Input sanitization
- Role-based access control

---

## [2.0.0] - 2024-02-28

### 🎉 Fitur Baru

#### User Features
- **Mood Tracker** - Jurnal harian dengan grafik tren mood 30 hari terakhir
  - Slider interaktif 1-10 dengan emoji dinamis
  - Catatan perasaan & aktivitas harian
  - Statistik: rata-rata, tertinggi, terendah mood
  - Grafik line chart dengan Chart.js
  
- **Self-Care Tips** - Panduan praktis kesehatan mental
  - 10+ tips dengan 7 kategori
  - Filter berdasarkan kategori
  - Durasi baca per tips
  - Hotline darurat kesehatan mental
  
- **Profil User Lengkap** - Data pribadi yang lebih detail
  - Tanggal lahir & perhitungan umur otomatis
  - Jenis kelamin, pekerjaan, no. telepon, alamat
  - Riwayat medis (opsional)
  - Kontak darurat (nama, telepon, hubungan)
  
- **Catatan Pribadi** - Refleksi di setiap hasil konsultasi
  - Form textarea di halaman hasil
  - Editable kapan saja
  - Timestamp update otomatis
  
- **Reminder Konsultasi** - Pengingat berkala
  - Badge otomatis jika 14+ hari tidak konsultasi
  - Muncul di dashboard user
  
- **Perbandingan Status** - Tracking progress
  - Membandingkan CF konsultasi sekarang vs sebelumnya
  - Indikator naik/turun/stabil
  - Interpretasi perubahan kondisi

#### Dashboard Enhancements
- **Status Mental Terakhir** - Card dengan emoji & interpretasi
- **Grafik Riwayat CF** - Line chart 10 konsultasi terakhir
- **Quick Actions** - 4 gradient cards untuk akses cepat
- **Grafik Tren CF Lengkap** - Di halaman riwayat dengan statistik

#### Navigation
- Menu baru: Mood Tracker, Self-Care
- Dropdown menu: Profil Saya
- Quick action cards di dashboard

### 🗄️ Database Changes

#### Tabel Baru
- `mood_tracker` - Jurnal harian mood
- `konsultasi_catatan` - Catatan pribadi konsultasi
- `self_care_tips` - Tips kesehatan mental
- `user_reminder` - Pengingat (reserved untuk fitur mendatang)

#### Kolom Baru di `users`
- `tanggal_lahir`, `jenis_kelamin`, `pekerjaan`
- `no_telp`, `alamat`, `riwayat_medis`
- `kontak_darurat_nama`, `kontak_darurat_telp`, `kontak_darurat_hubungan`

### 🎨 UI/UX Improvements
- Hover effect untuk cards (hover-lift)
- Gradient cards untuk quick actions
- Emoji dinamis di mood tracker
- Color-coded mood points di grafik
- Responsive design untuk semua fitur baru

### 📚 Documentation
- `FITUR_BARU.md` - Dokumentasi lengkap fitur baru
- `QUICK_START.md` - Panduan cepat instalasi & testing
- `CARA_UPDATE.txt` - Instruksi update singkat
- `sql/update_fitur_baru.sql` - Script update database
- `sql/sample_data_mood.sql` - Sample data untuk demo

### 🔧 Technical
- Chart.js 4.4.0 untuk visualisasi grafik
- Vanilla JavaScript untuk interaktivitas
- CSS custom untuk hover effects
- Prepared statements untuk keamanan

---

## [1.0.0] - 2024-01-15

### ✨ Fitur Awal

#### Core Features
- Sistem pakar dengan metode Certainty Factor
- 5 jenis gangguan mental (Stres, Kecemasan, Depresi, Insomnia, Burnout)
- 20 gejala dengan CF Pakar
- Konsultasi interaktif dengan slider CF User
- Perhitungan CF otomatis dengan kombinasi

#### User Features
- Registrasi & Login
- Dashboard dengan statistik
- Form konsultasi dengan 20 gejala
- Hasil diagnosis dengan interpretasi
- Grafik CF per penyakit
- Tabel detail perhitungan
- Saran & rekomendasi
- Riwayat konsultasi dengan pagination
- Print hasil konsultasi

#### Admin Features
- Dashboard dengan statistik
- CRUD Penyakit
- CRUD Gejala
- CRUD CF Pakar
- Lihat semua konsultasi
- Detail konsultasi (modal)
- Filter & pencarian

#### UI/UX
- Bootstrap 5.3.2
- Bootstrap Icons
- Google Fonts (Inter)
- Gradient design
- Responsive layout
- Smooth animations
- Dark navbar

#### Database
- MySQL dengan PDO
- 5 tabel utama
- Foreign keys & constraints
- Sample data lengkap

---

## 🔮 Roadmap

### [2.1.0] - Planned
- [ ] Export PDF hasil konsultasi
- [ ] Email reminder otomatis
- [ ] Dashboard analytics untuk admin
- [ ] Manajemen user untuk admin

### [2.2.0] - Future
- [ ] Chatbot FAQ
- [ ] Dark mode toggle
- [ ] Multi-language (ID/EN)
- [ ] Mobile app (PWA)

### [3.0.0] - Long Term
- [ ] AI-powered recommendations
- [ ] Telemedicine integration
- [ ] Wearable device integration
- [ ] Community forum

---

## 📊 Statistics

### Version 2.0.0
- **New Files:** 7 (3 PHP pages, 3 SQL files, 1 MD doc)
- **Modified Files:** 5 (dashboard, hasil, riwayat, header, style.css)
- **New Database Tables:** 4
- **New Database Columns:** 9
- **Lines of Code Added:** ~2000+
- **New Features:** 6 major features

---

## 🙏 Credits

**Developer:** MindCare Team  
**Framework:** PHP Native + Bootstrap 5  
**Libraries:** Chart.js, Bootstrap Icons  
**Method:** Certainty Factor (CF)  

---

**Last Updated:** 28 Februari 2024
