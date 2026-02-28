<?php
// ==============================================
// KONFIGURASI DATABASE
// File: includes/config.php
// ==============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mental_health_expert');

define('SITE_NAME', 'MindCare - Sistem Pakar Kesehatan Mental');
define('SITE_URL', 'http://localhost/mental-health-expert');

// Koneksi PDO
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            die('<div style="padding:20px;color:red;font-family:sans-serif;">
                <h3>❌ Koneksi Database Gagal</h3>
                <p>' . htmlspecialchars($e->getMessage()) . '</p>
                <p>Pastikan database <strong>mental_health_expert</strong> sudah dibuat dan konfigurasi di <code>includes/config.php</code> sudah benar.</p>
            </div>');
        }
    }
    return $pdo;
}

// Session helper
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . SITE_URL . '/user/dashboard.php');
        exit;
    }
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Flash message
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// CF Combination Formula
function combineCF($cf1, $cf2) {
    return $cf1 + $cf2 * (1 - $cf1);
}

// Interpretasi CF
function interpretasiCF($cf) {
    if ($cf >= 0.8) return ['label' => 'Sangat Yakin', 'color' => 'danger', 'icon' => '🔴'];
    if ($cf >= 0.6) return ['label' => 'Yakin', 'color' => 'warning', 'icon' => '🟠'];
    if ($cf >= 0.4) return ['label' => 'Cukup Yakin', 'color' => 'info', 'icon' => '🔵'];
    if ($cf >= 0.2) return ['label' => 'Sedikit Yakin', 'color' => 'secondary', 'icon' => '⚪'];
    return ['label' => 'Tidak Terindikasi', 'color' => 'light', 'icon' => '✅'];
}

// Generate kode konsultasi
function generateKodeKonsultasi() {
    return 'KNS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
}
