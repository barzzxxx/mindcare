<?php
// File: includes/admin_sidebar.php
$current = basename($_SERVER['PHP_SELF']);
$menu = [
    ['icon' => 'speedometer2',      'label' => 'Dashboard',         'file' => 'dashboard.php',  'href' => SITE_URL . '/admin/dashboard.php'],
    ['icon' => 'people-fill',       'label' => 'Manajemen User',    'file' => 'users.php',      'href' => SITE_URL . '/admin/users.php'],
    ['icon' => 'heart-pulse',       'label' => 'Kelola Penyakit',   'file' => 'penyakit.php',   'href' => SITE_URL . '/admin/penyakit.php'],
    ['icon' => 'list-check',        'label' => 'Kelola Gejala',     'file' => 'gejala.php',     'href' => SITE_URL . '/admin/gejala.php'],
    ['icon' => 'percent',           'label' => 'CF Pakar',          'file' => 'cf_pakar.php',   'href' => SITE_URL . '/admin/cf_pakar.php'],
    ['icon' => 'file-earmark-text', 'label' => 'Data Konsultasi',   'file' => 'konsultasi.php', 'href' => SITE_URL . '/admin/konsultasi.php'],
];
?>
<div class="mb-3">
    <div class="fw-bold text-white small mb-1" style="letter-spacing:1px; font-size:0.7rem; opacity:0.7">NAVIGASI</div>
</div>
<?php foreach ($menu as $m): ?>
<a href="<?= $m['href'] ?>" class="nav-link <?= $current === $m['file'] ? 'active' : '' ?>">
    <i class="bi bi-<?= $m['icon'] ?>"></i><?= $m['label'] ?>
</a>
<?php endforeach; ?>

<hr style="border-color: rgba(255,255,255,0.1); margin: 1rem 0">
<a href="<?= SITE_URL ?>/logout.php" class="nav-link text-danger">
    <i class="bi bi-box-arrow-right"></i>Keluar
</a>
