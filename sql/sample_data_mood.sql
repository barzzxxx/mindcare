-- ============================================
-- SAMPLE DATA: Mood Tracker
-- Data contoh untuk demo (opsional)
-- ============================================

USE `mental_health_expert`;

-- Sample mood data untuk user Budi (user_id = 2)
-- 30 hari terakhir dengan variasi mood

INSERT INTO `mood_tracker` (`user_id`, `tanggal`, `mood_level`, `catatan`, `aktivitas`) VALUES
(2, DATE_SUB(CURDATE(), INTERVAL 29 DAY), 6, 'Hari yang cukup baik, kerja tidak terlalu berat', 'Kerja, olahraga ringan'),
(2, DATE_SUB(CURDATE(), INTERVAL 28 DAY), 7, 'Merasa produktif hari ini', 'Kerja, meeting'),
(2, DATE_SUB(CURDATE(), INTERVAL 27 DAY), 5, 'Agak lelah, banyak deadline', 'Kerja lembur'),
(2, DATE_SUB(CURDATE(), INTERVAL 26 DAY), 4, 'Stress karena project menumpuk', 'Kerja, skip makan siang'),
(2, DATE_SUB(CURDATE(), INTERVAL 25 DAY), 5, 'Mulai membaik setelah istirahat', 'Kerja, tidur siang'),
(2, DATE_SUB(CURDATE(), INTERVAL 24 DAY), 7, 'Weekend! Bisa santai', 'Nonton film, jalan-jalan'),
(2, DATE_SUB(CURDATE(), INTERVAL 23 DAY), 8, 'Hari yang menyenangkan bersama keluarga', 'Quality time keluarga'),
(2, DATE_SUB(CURDATE(), INTERVAL 22 DAY), 6, 'Kembali kerja, masih semangat', 'Kerja'),
(2, DATE_SUB(CURDATE(), INTERVAL 21 DAY), 6, 'Hari biasa saja', 'Kerja, gym'),
(2, DATE_SUB(CURDATE(), INTERVAL 20 DAY), 5, 'Mulai merasa jenuh', 'Kerja'),
(2, DATE_SUB(CURDATE(), INTERVAL 19 DAY), 4, 'Konflik dengan rekan kerja', 'Kerja, bad mood'),
(2, DATE_SUB(CURDATE(), INTERVAL 18 DAY), 3, 'Hari yang berat, banyak masalah', 'Kerja, stress'),
(2, DATE_SUB(CURDATE(), INTERVAL 17 DAY), 4, 'Masih belum pulih sepenuhnya', 'Kerja'),
(2, DATE_SUB(CURDATE(), INTERVAL 16 DAY), 5, 'Mulai lebih baik setelah ngobrol dengan teman', 'Kerja, hangout'),
(2, DATE_SUB(CURDATE(), INTERVAL 15 DAY), 6, 'Mood membaik', 'Kerja, olahraga'),
(2, DATE_SUB(CURDATE(), INTERVAL 14 DAY), 7, 'Dapat apresiasi dari atasan', 'Kerja, happy'),
(2, DATE_SUB(CURDATE(), INTERVAL 13 DAY), 7, 'Produktif dan fokus', 'Kerja'),
(2, DATE_SUB(CURDATE(), INTERVAL 12 DAY), 8, 'Weekend lagi! Excited', 'Traveling'),
(2, DATE_SUB(CURDATE(), INTERVAL 11 DAY), 9, 'Liburan singkat, sangat menyenangkan', 'Traveling, refreshing'),
(2, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 7, 'Kembali kerja dengan energi baru', 'Kerja'),
(2, DATE_SUB(CURDATE(), INTERVAL 9 DAY), 7, 'Masih semangat', 'Kerja, gym'),
(2, DATE_SUB(CURDATE(), INTERVAL 8 DAY), 6, 'Hari yang normal', 'Kerja'),
(2, DATE_SUB(CURDATE(), INTERVAL 7 DAY), 6, 'Cukup baik', 'Kerja, nonton'),
(2, DATE_SUB(CURDATE(), INTERVAL 6 DAY), 5, 'Mulai lelah lagi', 'Kerja'),
(2, DATE_SUB(CURDATE(), INTERVAL 5 DAY), 5, 'Biasa saja', 'Kerja'),
(2, DATE_SUB(CURDATE(), INTERVAL 4 DAY), 6, 'Lumayan produktif', 'Kerja, meeting'),
(2, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 7, 'Hari yang baik', 'Kerja, dinner dengan teman'),
(2, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 8, 'Weekend! Santai di rumah', 'Istirahat, hobi'),
(2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 7, 'Hari Minggu yang menyenangkan', 'Keluarga, masak'),
(2, CURDATE(), 7, 'Memulai minggu dengan semangat', 'Kerja, olahraga pagi');

-- Catatan: Data ini untuk user_id = 2 (Budi)
-- Jika ingin untuk user lain, ganti user_id sesuai kebutuhan
-- Atau hapus file ini jika tidak ingin sample data

