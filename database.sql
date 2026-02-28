-- ============================================
-- DATABASE: Sistem Pakar Kesehatan Mental
-- Metode: Certainty Factor
-- ============================================

CREATE DATABASE IF NOT EXISTS `mental_health_expert` 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `mental_health_expert`;

-- ============================================
-- TABLE: users
-- ============================================
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','user') DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: penyakit (gangguan mental)
-- ============================================
CREATE TABLE `penyakit` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode` VARCHAR(10) NOT NULL UNIQUE,
  `nama` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT,
  `saran` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: gejala
-- ============================================
CREATE TABLE `gejala` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode` VARCHAR(10) NOT NULL UNIQUE,
  `nama` VARCHAR(150) NOT NULL,
  `deskripsi` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- TABLE: cf_pakar (relasi gejala-penyakit + CF)
-- ============================================
CREATE TABLE `cf_pakar` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `penyakit_id` INT NOT NULL,
  `gejala_id` INT NOT NULL,
  `cf_value` DECIMAL(3,1) NOT NULL,
  FOREIGN KEY (`penyakit_id`) REFERENCES `penyakit`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`gejala_id`) REFERENCES `gejala`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `uq_penyakit_gejala` (`penyakit_id`, `gejala_id`)
) ENGINE=InnoDB;

-- ============================================
-- TABLE: konsultasi (header)
-- ============================================
CREATE TABLE `konsultasi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `kode_konsultasi` VARCHAR(20) NOT NULL UNIQUE,
  `tanggal` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `hasil_penyakit_id` INT,
  `cf_hasil` DECIMAL(5,4),
  `kesimpulan` TEXT,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`hasil_penyakit_id`) REFERENCES `penyakit`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================
-- TABLE: konsultasi_detail (jawaban gejala)
-- ============================================
CREATE TABLE `konsultasi_detail` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `konsultasi_id` INT NOT NULL,
  `gejala_id` INT NOT NULL,
  `cf_user` DECIMAL(3,1) NOT NULL,
  FOREIGN KEY (`konsultasi_id`) REFERENCES `konsultasi`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`gejala_id`) REFERENCES `gejala`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- DATA: Admin default
-- ============================================
INSERT INTO `users` (`nama`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@mental.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Budi Santoso', 'budi@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');
-- Default password: "password"

-- ============================================
-- DATA: Penyakit / Gangguan Mental
-- ============================================
INSERT INTO `penyakit` (`kode`, `nama`, `deskripsi`, `saran`) VALUES
('P001', 'Stres', 
 'Stres adalah respons tubuh terhadap tekanan atau tuntutan dari lingkungan sekitar yang melebihi kemampuan individu untuk mengatasinya.', 
 'Lakukan relaksasi seperti meditasi atau deep breathing. Atur waktu istirahat yang cukup. Batasi penggunaan media sosial. Bicarakan masalah dengan orang terpercaya. Pertimbangkan konsultasi dengan psikolog jika gejala berlanjut.'),
('P002', 'Kecemasan', 
 'Kecemasan (anxiety) adalah perasaan khawatir, takut, atau gelisah yang berlebihan dan sulit dikendalikan, seringkali tanpa penyebab yang jelas.',
 'Latihan pernapasan dalam secara rutin. Hindari kafein dan alkohol. Olahraga teratur minimal 30 menit sehari. Praktikkan mindfulness. Jangan ragu berkonsultasi dengan profesional kesehatan mental.'),
('P003', 'Depresi Ringan', 
 'Depresi ringan ditandai dengan perasaan sedih yang berkepanjangan, kehilangan minat terhadap aktivitas, dan penurunan energi yang mempengaruhi kehidupan sehari-hari.',
 'Pertahankan rutinitas harian yang terstruktur. Lakukan aktivitas fisik ringan. Jaga koneksi sosial dengan keluarga dan teman. Hindari menyendiri terlalu lama. Segera konsultasikan dengan dokter atau psikolog.'),
('P004', 'Insomnia', 
 'Insomnia adalah gangguan tidur berupa kesulitan memulai tidur, mempertahankan tidur, atau terbangun terlalu dini yang berdampak pada aktivitas harian.',
 'Terapkan jadwal tidur yang konsisten. Hindari gadget 1 jam sebelum tidur. Buat kamar tidur nyaman dan gelap. Hindari kafein setelah sore hari. Lakukan ritual relaksasi sebelum tidur.'),
('P005', 'Burnout', 
 'Burnout adalah kondisi kelelahan fisik, emosional, dan mental yang ekstrem akibat tekanan kerja atau tanggung jawab yang berkepanjangan.',
 'Ambil jeda istirahat dari pekerjaan. Delegasikan tugas yang bisa dilimpahkan. Tetapkan batasan jam kerja yang jelas. Lakukan hobi atau aktivitas yang menyenangkan. Bicarakan dengan atasan tentang beban kerja.');

-- ============================================
-- DATA: Gejala (20 gejala)
-- ============================================
INSERT INTO `gejala` (`kode`, `nama`, `deskripsi`) VALUES
('G01', 'Sulit tidur', 'Kesulitan memulai atau mempertahankan tidur di malam hari'),
('G02', 'Mudah marah', 'Emosi tidak stabil, mudah tersulut amarah atas hal-hal kecil'),
('G03', 'Cemas berlebihan', 'Rasa khawatir atau takut yang tidak proporsional terhadap situasi'),
('G04', 'Sulit konsentrasi', 'Kesulitan memusatkan perhatian pada pekerjaan atau aktivitas'),
('G05', 'Nafsu makan menurun', 'Tidak ada selera makan atau makan lebih sedikit dari biasanya'),
('G06', 'Sering merasa sedih', 'Perasaan sedih yang mendalam dan berlangsung terus-menerus'),
('G07', 'Mudah lelah', 'Cepat merasa kelelahan fisik maupun mental meski aktivitas tidak berat'),
('G08', 'Jantung berdebar', 'Detak jantung terasa cepat atau tidak teratur tanpa sebab fisik jelas'),
('G09', 'Merasa putus asa', 'Tidak memiliki harapan atau optimisme terhadap masa depan'),
('G10', 'Tidak semangat', 'Kehilangan motivasi dan antusias dalam menjalani aktivitas sehari-hari'),
('G11', 'Sering terbangun malam', 'Tidur tidak nyenyak, sering terbangun di tengah malam'),
('G12', 'Keringat dingin berlebihan', 'Berkeringat berlebihan terutama saat cemas atau tanpa aktivitas fisik'),
('G13', 'Menarik diri dari sosial', 'Menghindari interaksi sosial, lebih suka menyendiri'),
('G14', 'Pikiran negatif berulang', 'Pikiran buruk atau pesimis yang terus berulang dan sulit dihentikan'),
('G15', 'Sakit kepala sering', 'Sakit kepala yang sering muncul tanpa sebab medis yang jelas'),
('G16', 'Merasa tidak berharga', 'Perasaan diri tidak berguna, tidak berarti, atau menjadi beban orang lain'),
('G17', 'Gangguan pencernaan', 'Perut mual, kembung, atau tidak nyaman karena tekanan emosional'),
('G18', 'Merasa tertekan', 'Perasaan terbebani, tertekan, atau seperti tertindih tanpa alasan jelas'),
('G19', 'Kelelahan ekstrem', 'Kelelahan luar biasa bahkan setelah istirahat cukup, tidak bisa pulih'),
('G20', 'Ketegangan otot', 'Otot terasa tegang, kaku, terutama di area leher, bahu, dan punggung');

-- ============================================
-- DATA: CF Pakar (relasi gejala-penyakit)
-- ============================================

-- STRES (P001)
INSERT INTO `cf_pakar` (`penyakit_id`, `gejala_id`, `cf_value`) VALUES
(1, 2, 0.8),  -- Mudah marah
(1, 1, 0.6),  -- Sulit tidur
(1, 4, 0.8),  -- Sulit konsentrasi
(1, 7, 0.7),  -- Mudah lelah
(1, 15, 0.6), -- Sakit kepala sering
(1, 17, 0.5), -- Gangguan pencernaan
(1, 18, 0.9), -- Merasa tertekan
(1, 20, 0.6); -- Ketegangan otot

-- KECEMASAN (P002)
INSERT INTO `cf_pakar` (`penyakit_id`, `gejala_id`, `cf_value`) VALUES
(2, 3, 0.9),  -- Cemas berlebihan
(2, 8, 0.8),  -- Jantung berdebar
(2, 1, 0.7),  -- Sulit tidur
(2, 12, 0.7), -- Keringat dingin
(2, 14, 0.8), -- Pikiran negatif
(2, 15, 0.5), -- Sakit kepala
(2, 17, 0.6), -- Gangguan pencernaan
(2, 4, 0.6);  -- Sulit konsentrasi

-- DEPRESI RINGAN (P003)
INSERT INTO `cf_pakar` (`penyakit_id`, `gejala_id`, `cf_value`) VALUES
(3, 6, 0.9),  -- Sering merasa sedih
(3, 9, 0.8),  -- Merasa putus asa
(3, 10, 0.8), -- Tidak semangat
(3, 13, 0.7), -- Menarik diri dari sosial
(3, 16, 0.9), -- Merasa tidak berharga
(3, 5, 0.7),  -- Nafsu makan menurun
(3, 7, 0.6),  -- Mudah lelah
(3, 14, 0.7); -- Pikiran negatif

-- INSOMNIA (P004)
INSERT INTO `cf_pakar` (`penyakit_id`, `gejala_id`, `cf_value`) VALUES
(4, 1, 0.9),  -- Sulit tidur
(4, 11, 0.9), -- Sering terbangun malam
(4, 7, 0.7),  -- Mudah lelah
(4, 4, 0.6),  -- Sulit konsentrasi
(4, 2, 0.5),  -- Mudah marah
(4, 15, 0.5), -- Sakit kepala
(4, 14, 0.6); -- Pikiran negatif

-- BURNOUT (P005)
INSERT INTO `cf_pakar` (`penyakit_id`, `gejala_id`, `cf_value`) VALUES
(5, 19, 0.9), -- Kelelahan ekstrem
(5, 10, 0.8), -- Tidak semangat
(5, 7, 0.8),  -- Mudah lelah
(5, 13, 0.7), -- Menarik diri dari sosial
(5, 4, 0.7),  -- Sulit konsentrasi
(5, 18, 0.8), -- Merasa tertekan
(5, 2, 0.6),  -- Mudah marah
(5, 5, 0.6);  -- Nafsu makan menurun
