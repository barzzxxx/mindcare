<?php
// File: includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config.php';

$flash = getFlash();
$pageTitle = $pageTitle ?? SITE_NAME;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> | MindCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= SITE_URL ?>">
            <i class="bi bi-heart-pulse-fill text-pink me-2"></i>MindCare
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/admin/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/admin/penyakit.php"><i class="bi bi-clipboard-pulse me-1"></i>Penyakit</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/admin/gejala.php"><i class="bi bi-list-check me-1"></i>Gejala</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/admin/cf_pakar.php"><i class="bi bi-percent me-1"></i>CF Pakar</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/admin/konsultasi.php"><i class="bi bi-file-earmark-text me-1"></i>Konsultasi</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/user/dashboard.php"><i class="bi bi-house me-1"></i>Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/user/konsultasi.php"><i class="bi bi-chat-dots me-1"></i>Konsultasi</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/user/mood_tracker.php"><i class="bi bi-emoji-smile me-1"></i>Mood Tracker</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/user/self_care.php"><i class="bi bi-lightbulb me-1"></i>Self-Care</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/user/riwayat.php"><i class="bi bi-clock-history me-1"></i>Riwayat</a></li>
                    <?php endif; ?>
                    <li class="nav-item ms-2">
                        <div class="dropdown">
                            <button class="btn btn-outline-light btn-sm dropdown-toggle rounded-pill" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i><?= sanitize($_SESSION['nama']) ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                <li><span class="dropdown-item-text text-muted small"><i class="bi bi-shield-check me-1"></i><?= ucfirst($_SESSION['role']) ?></span></li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <?php if (!isAdmin()): ?>
                                <li><a class="dropdown-item" href="<?= SITE_URL ?>/user/profil.php"><i class="bi bi-person-fill me-2"></i>Profil Saya</a></li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                            </ul>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/login.php">Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm rounded-pill ms-2 px-3" href="<?= SITE_URL ?>/register.php">Daftar Gratis</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- FLASH MESSAGE -->
<?php if ($flash): ?>
<div class="container mt-3">
    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'error' ? 'danger' : $flash['type']) ?> alert-dismissible fade show d-flex align-items-center" role="alert">
        <i class="bi bi-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-triangle' ?>-fill me-2"></i>
        <?= sanitize($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>
