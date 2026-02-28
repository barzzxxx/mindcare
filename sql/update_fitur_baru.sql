-- ============================================
-- UPDATE DATABASE: Fitur Baru
-- Mood Tracker, Profil User, Catatan, Tips
-- ============================================

USE `mental_health_expert`;

-- ============================================
-- UPDATE TABLE: users (tambah kolom profil)
-- ============================================
ALTER TABLE `users` 
ADD COLUMN `tanggal_lahir` DATE NULL AFTER `password`,
ADD COLUMN `jenis_kelamin` ENUM('L','P','Lainnya') NULL AFTER `tanggal_lahir`,
ADD COLUMN `pekerjaan` VARCHAR(100) NULL AFTER `jenis_kelamin`,
ADD COLUMN `no_telp` VARCHAR(20) NULL AFTER `pekerjaan`,
ADD COLUMN `alamat` TEXT NULL AFTER `no_telp`,
ADD COLUMN `riwayat_medis` TEXT NULL AFTER `alamat`,
ADD COLUMN `kontak_darurat_nama` VARCHAR(100) NULL AFTER `riwayat_medis`,
ADD COLUMN `kontak_darurat_telp` VARCHAR(20) NULL AFTER `kontak_darurat_nama`,
ADD COLUMN `kontak_darurat_hubungan` VARCHAR(50) NULL AFTER `kontak_darurat_telp`;

-- ============================================
-- TABLE: mood_tracker (jurnal harian)
-- ============================================
CREATE TABLE IF NOT EXISTS `mood_tracker` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `tanggal` DATE NOT NULL,
  `mood_level` TINYINT NOT NULL CHECK (mood_level BETWEEN 1 AND 10),
  `catatan` TEXT NULL,
  `aktivitas` VARCHAR(255) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `uq_user_tanggal` (`user_id`, `tanggal`)
) ENGINE=InnoDB;

-- ============================================
-- TABLE: konsultasi_catatan (catatan pribadi)
-- ============================================
CREATE TABLE IF NOT EXISTS `konsultasi_catatan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `konsultasi_id` INT NOT NULL,
  `catatan` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`konsultasi_id`) REFERENCES `konsultasi`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- TABLE: self_care_tips (tips kesehatan mental)
-- ============================================
CREATE TABLE IF NOT EXISTS `self_care_tips` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `judul` VARCHAR(200) NOT NULL,
  `kategori` ENUM('Mindfulness','Stress Management','Sleep Hygiene','Exercise','Nutrition','Social Connection','Breathing Exercise') NOT NULL,
  `konten` TEXT NOT NULL,
  `icon` VARCHAR(10) DEFAULT '💡',
  `durasi_baca` TINYINT DEFAULT 3 COMMENT 'dalam menit',
  `is_active` BOOLEAN DEFAULT TRUE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: user_reminder (pengingat konsultasi)
-- ============================================
CREATE TABLE IF NOT EXISTS `user_reminder` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `interval_hari` TINYINT DEFAULT 14 COMMENT 'interval reminder dalam hari',
  `is_active` BOOLEAN DEFAULT TRUE,
  `last_reminded` TIMESTAMP NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- DATA: Self-Care Tips (contoh)
-- ============================================
INSERT INTO `self_care_tips` (`judul`, `kategori`, `konten`, `icon`, `durasi_baca`) VALUES
('Teknik Pernapasan 4-7-8', 'Breathing Exercise', 
 'Teknik pernapasan 4-7-8 membantu menenangkan sistem saraf:\n\n1. Tarik napas melalui hidung selama 4 detik\n2. Tahan napas selama 7 detik\n3. Hembuskan perlahan melalui mulut selama 8 detik\n4. Ulangi 3-4 kali\n\nLakukan saat merasa cemas atau sebelum tidur.', 
 '🫁', 3),

('Mindful Morning Routine', 'Mindfulness', 
 'Mulai hari dengan mindfulness:\n\n• Bangun 10 menit lebih awal\n• Duduk tenang, fokus pada napas\n• Tetapkan 1 intensi positif untuk hari ini\n• Hindari langsung cek HP\n• Minum air putih hangat\n• Stretching ringan 5 menit\n\nRutinitas pagi yang tenang membentuk mood sepanjang hari.', 
 '🌅', 4),

('Sleep Hygiene Checklist', 'Sleep Hygiene', 
 'Tips tidur berkualitas:\n\n✓ Tidur & bangun di jam yang sama setiap hari\n✓ Hindari kafein setelah jam 2 siang\n✓ Matikan gadget 1 jam sebelum tidur\n✓ Buat kamar gelap, sejuk (18-22°C)\n✓ Hindari olahraga berat 3 jam sebelum tidur\n✓ Tulis worry list jika pikiran tidak tenang\n\nTidur cukup = mental sehat!', 
 '😴', 4),

('Grounding Technique 5-4-3-2-1', 'Stress Management', 
 'Teknik grounding untuk mengatasi kecemasan akut:\n\nSebutkan:\n5 hal yang bisa kamu LIHAT\n4 hal yang bisa kamu SENTUH\n3 hal yang bisa kamu DENGAR\n2 hal yang bisa kamu CIUM\n1 hal yang bisa kamu RASAKAN\n\nTeknik ini membawa fokus kembali ke saat ini dan mengurangi overthinking.', 
 '🧘', 3),

('Gerakan Ringan untuk Mood', 'Exercise', 
 'Olahraga ringan melepaskan endorfin:\n\n• Jalan kaki 15-30 menit\n• Yoga atau stretching\n• Dance dengan musik favorit\n• Naik turun tangga\n• Jumping jacks 2 menit\n\nTidak perlu gym! Gerakan ringan sudah cukup untuk meningkatkan mood dan energi.', 
 '🏃', 3),

('Nutrisi untuk Mental Health', 'Nutrition', 
 'Makanan yang mendukung kesehatan mental:\n\n🥑 Omega-3: Ikan salmon, kacang walnut\n🍌 Tryptophan: Pisang, telur, kalkun\n🥬 Folate: Sayuran hijau, alpukat\n🫐 Antioksidan: Blueberry, dark chocolate\n🥜 Magnesium: Kacang almond, bayam\n\nHindari: Gula berlebih, alkohol, junk food.\n\nGut health = Mental health!', 
 '🥗', 5),

('Membangun Koneksi Sosial', 'Social Connection', 
 'Manusia adalah makhluk sosial:\n\n• Hubungi 1 teman/keluarga setiap hari\n• Join komunitas dengan minat yang sama\n• Volunteer untuk kegiatan sosial\n• Batasi social media, perbanyak tatap muka\n• Jangan ragu minta bantuan saat butuh\n\nKoneksi sosial yang kuat adalah proteksi terbaik untuk mental health.', 
 '🤝', 4),

('Journaling untuk Clarity', 'Mindfulness', 
 'Menulis jurnal membantu memproses emosi:\n\n📝 Morning Pages: Tulis 3 halaman setiap pagi\n📝 Gratitude Journal: 3 hal yang disyukuri hari ini\n📝 Worry Dump: Tuangkan semua kekhawatiran\n📝 Future Self Letter: Tulis surat untuk diri masa depan\n\nMenulis = Terapi gratis yang bisa dilakukan kapan saja.', 
 '📔', 4),

('Digital Detox Challenge', 'Stress Management', 
 'Kurangi screen time untuk mental yang lebih sehat:\n\n• No phone 1 jam setelah bangun\n• Matikan notifikasi non-penting\n• Screen-free meals\n• No gadget di kamar tidur\n• 1 hari penuh tanpa social media/minggu\n\nOverload informasi = Kelelahan mental. Beri otak waktu istirahat!', 
 '📵', 3),

('Progressive Muscle Relaxation', 'Breathing Exercise', 
 'Teknik relaksasi otot progresif:\n\n1. Duduk/berbaring nyaman\n2. Tegang otot kaki 5 detik, lepaskan\n3. Lanjut ke betis, paha, perut, dada\n4. Tangan, lengan, bahu, leher, wajah\n5. Rasakan perbedaan tegang vs rileks\n\nEfektif untuk mengurangi ketegangan fisik akibat stress.', 
 '💆', 5);

