<?php
session_start();
require_once '../includes/config.php';
requireLogin();

$db = getDB();
$userId = $_SESSION['user_id'];

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $tanggal_lahir = $_POST['tanggal_lahir'] ?: null;
    $jenis_kelamin = $_POST['jenis_kelamin'] ?: null;
    $pekerjaan = trim($_POST['pekerjaan']) ?: null;
    $no_telp = trim($_POST['no_telp']) ?: null;
    $alamat = trim($_POST['alamat']) ?: null;
    $riwayat_medis = trim($_POST['riwayat_medis']) ?: null;
    $kontak_darurat_nama = trim($_POST['kontak_darurat_nama']) ?: null;
    $kontak_darurat_telp = trim($_POST['kontak_darurat_telp']) ?: null;
    $kontak_darurat_hubungan = trim($_POST['kontak_darurat_hubungan']) ?: null;
    
    // Update profil
    $stmt = $db->prepare("
        UPDATE users SET 
            nama = ?, email = ?, tanggal_lahir = ?, jenis_kelamin = ?,
            pekerjaan = ?, no_telp = ?, alamat = ?, riwayat_medis = ?,
            kontak_darurat_nama = ?, kontak_darurat_telp = ?, kontak_darurat_hubungan = ?
        WHERE id = ?
    ");
    
    if ($stmt->execute([
        $nama, $email, $tanggal_lahir, $jenis_kelamin, $pekerjaan, $no_telp,
        $alamat, $riwayat_medis, $kontak_darurat_nama, $kontak_darurat_telp,
        $kontak_darurat_hubungan, $userId
    ])) {
        $_SESSION['nama'] = $nama;
        setFlash('success', 'Profil berhasil diperbarui!');
        redirect(SITE_URL . '/user/profil.php');
    } else {
        setFlash('error', 'Gagal memperbarui profil.');
    }
}

// Ambil data user
$user = $db->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$userId]);
$userData = $user->fetch();

// Hitung umur
$umur = null;
if ($userData['tanggal_lahir']) {
    $birthDate = new DateTime($userData['tanggal_lahir']);
    $today = new DateTime();
    $umur = $today->diff($birthDate)->y;
}

$pageTitle = 'Profil Saya';
include '../includes/header.php';
?>

<div class="container py-4 fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <a href="<?= SITE_URL ?>/user/dashboard.php" class="btn btn-outline-secondary rounded-circle me-3">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h4 class="fw-bold mb-0"><i class="bi bi-person-circle me-2 text-primary"></i>Profil Saya</h4>
                    <p class="text-muted small mb-0">Kelola informasi pribadi Anda</p>
                </div>
            </div>

            <?php if ($flash = getFlash()): ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show">
                <?= sanitize($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <form method="POST">
                <!-- Informasi Dasar -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-person-fill me-2 text-primary"></i>Informasi Dasar
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-500">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" value="<?= sanitize($userData['nama']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-500">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="<?= sanitize($userData['email']) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-500">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="<?= $userData['tanggal_lahir'] ?>">
                                <?php if ($umur): ?>
                                <small class="text-muted">Umur: <?= $umur ?> tahun</small>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-500">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select">
                                    <option value="">Pilih...</option>
                                    <option value="L" <?= $userData['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="P" <?= $userData['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                                    <option value="Lainnya" <?= $userData['jenis_kelamin'] === 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-500">No. Telepon</label>
                                <input type="tel" name="no_telp" class="form-control" value="<?= sanitize($userData['no_telp']) ?>" placeholder="08xx-xxxx-xxxx">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-500">Pekerjaan</label>
                                <input type="text" name="pekerjaan" class="form-control" value="<?= sanitize($userData['pekerjaan']) ?>" placeholder="Mahasiswa, Karyawan, dll">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-500">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap (opsional)"><?= sanitize($userData['alamat']) ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Medis -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-clipboard2-pulse me-2 text-primary"></i>Riwayat Medis (Opsional)
                    </div>
                    <div class="card-body">
                        <label class="form-label fw-500">Riwayat Penyakit / Kondisi Kesehatan</label>
                        <textarea name="riwayat_medis" class="form-control" rows="3" placeholder="Contoh: Riwayat anxiety disorder, sedang konsumsi obat X, alergi Y, dll"><?= sanitize($userData['riwayat_medis']) ?></textarea>
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Informasi ini membantu memberikan rekomendasi yang lebih personal dan aman.
                        </small>
                    </div>
                </div>

                <!-- Kontak Darurat -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-telephone-fill me-2 text-danger"></i>Kontak Darurat
                    </div>
                    <div class="card-body">
                        <p class="small text-muted mb-3">
                            <i class="bi bi-shield-check me-1"></i>
                            Kontak yang dapat dihubungi dalam keadaan darurat atau jika kondisi mental memburuk.
                        </p>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-500">Nama</label>
                                <input type="text" name="kontak_darurat_nama" class="form-control" value="<?= sanitize($userData['kontak_darurat_nama']) ?>" placeholder="Nama lengkap">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-500">No. Telepon</label>
                                <input type="tel" name="kontak_darurat_telp" class="form-control" value="<?= sanitize($userData['kontak_darurat_telp']) ?>" placeholder="08xx-xxxx-xxxx">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-500">Hubungan</label>
                                <input type="text" name="kontak_darurat_hubungan" class="form-control" value="<?= sanitize($userData['kontak_darurat_hubungan']) ?>" placeholder="Orang tua, Pasangan, dll">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
                    </button>
                    <a href="<?= SITE_URL ?>/user/dashboard.php" class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>
            </form>

            <!-- Info Keamanan -->
            <div class="alert border-0 mt-4" style="background:#f0f9ff;border-radius:12px">
                <i class="bi bi-lock-fill text-primary me-2"></i>
                <strong>Privasi Terjamin:</strong>
                <p class="small mb-0 mt-1 text-muted">
                    Semua informasi pribadi Anda dienkripsi dan hanya digunakan untuk meningkatkan kualitas layanan konsultasi. 
                    Data tidak akan dibagikan kepada pihak ketiga tanpa izin Anda.
                </p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
