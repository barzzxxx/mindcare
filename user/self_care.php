<?php
session_start();
require_once '../includes/config.php';
requireLogin();

$db = getDB();

// Filter kategori
$kategori = $_GET['kategori'] ?? 'all';
$where = $kategori !== 'all' ? "WHERE kategori = ?" : "WHERE 1=1";
$params = $kategori !== 'all' ? [$kategori] : [];

$tips = $db->prepare("SELECT * FROM self_care_tips $where AND is_active = 1 ORDER BY created_at DESC");
$tips->execute($params);
$tipsList = $tips->fetchAll();

// Kategori list
$categories = [
    'all' => ['icon' => '🌟', 'label' => 'Semua'],
    'Mindfulness' => ['icon' => '🧘', 'label' => 'Mindfulness'],
    'Stress Management' => ['icon' => '😌', 'label' => 'Stress Management'],
    'Sleep Hygiene' => ['icon' => '😴', 'label' => 'Sleep Hygiene'],
    'Exercise' => ['icon' => '🏃', 'label' => 'Exercise'],
    'Nutrition' => ['icon' => '🥗', 'label' => 'Nutrition'],
    'Social Connection' => ['icon' => '🤝', 'label' => 'Social Connection'],
    'Breathing Exercise' => ['icon' => '🫁', 'label' => 'Breathing Exercise']
];

$pageTitle = 'Self-Care Tips';
include '../includes/header.php';
?>

<div class="container py-4 fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-lightbulb me-2 text-warning"></i>Self-Care Tips</h4>
            <p class="text-muted small mb-0">Panduan praktis untuk kesehatan mental Anda</p>
        </div>
        <a href="<?= SITE_URL ?>/user/dashboard.php" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-house me-1"></i>Dashboard
        </a>
    </div>

    <!-- Filter Kategori -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($categories as $key => $cat): ?>
                <a href="?kategori=<?= $key ?>" 
                   class="btn btn-sm <?= $kategori === $key ? 'btn-primary' : 'btn-outline-secondary' ?> rounded-pill">
                    <?= $cat['icon'] ?> <?= $cat['label'] ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Tips Cards -->
    <?php if (empty($tipsList)): ?>
    <div class="text-center py-5 text-muted">
        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
        Belum ada tips untuk kategori ini.
    </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach ($tipsList as $tip): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 hover-lift">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div style="font-size: 2.5rem"><?= $tip['icon'] ?></div>
                        <span class="badge bg-light text-dark border"><?= $tip['durasi_baca'] ?> min</span>
                    </div>
                    <h5 class="fw-bold mb-2"><?= sanitize($tip['judul']) ?></h5>
                    <span class="badge bg-primary mb-3"><?= $tip['kategori'] ?></span>
                    <div class="small text-muted" style="white-space: pre-line; line-height: 1.6">
                        <?= nl2br(sanitize($tip['konten'])) ?>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="bi bi-calendar3 me-1"></i>
                        <?= date('d M Y', strtotime($tip['created_at'])) ?>
                    </small>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Call to Action -->
    <div class="card mt-5 border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="card-body text-white text-center py-5">
            <h4 class="fw-bold mb-3">💚 Ingat: Self-Care Bukan Egois</h4>
            <p class="mb-4">Merawat diri sendiri adalah investasi terbaik untuk kesehatan mental Anda.<br>
            Mulai dari hal kecil, lakukan secara konsisten.</p>
            <div class="d-flex gap-2 justify-content-center flex-wrap">
                <a href="<?= SITE_URL ?>/user/mood_tracker.php" class="btn btn-light rounded-pill">
                    <i class="bi bi-emoji-smile me-1"></i>Catat Mood Hari Ini
                </a>
                <a href="<?= SITE_URL ?>/user/konsultasi.php" class="btn btn-outline-light rounded-pill">
                    <i class="bi bi-chat-dots me-1"></i>Mulai Konsultasi
                </a>
            </div>
        </div>
    </div>

    <!-- Hotline Darurat -->
    <div class="alert border-danger mt-4" style="background: #fef2f2;">
        <div class="d-flex align-items-start">
            <i class="bi bi-exclamation-triangle-fill text-danger fs-4 me-3"></i>
            <div>
                <strong class="text-danger">Butuh Bantuan Segera?</strong>
                <p class="small mb-2 mt-1">Jika Anda mengalami krisis mental atau pikiran untuk menyakiti diri sendiri, segera hubungi:</p>
                <div class="small">
                    📞 <strong>Hotline Kesehatan Mental 24/7:</strong><br>
                    • Kementerian Kesehatan: <strong>119 ext 8</strong><br>
                    • Into The Light: <strong>+62 812-2002-1119</strong><br>
                    • LSM Jangan Bunuh Diri: <strong>021-9696-9293</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
</style>

<?php include '../includes/footer.php'; ?>
