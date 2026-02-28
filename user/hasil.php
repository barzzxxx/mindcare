<?php
session_start();
require_once '../includes/config.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(SITE_URL . '/user/riwayat.php');

$db = getDB();

// Handle catatan pribadi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['catatan'])) {
    $catatan = trim($_POST['catatan']);
    
    // Cek apakah sudah ada catatan
    $checkCatatan = $db->prepare("SELECT id FROM konsultasi_catatan WHERE konsultasi_id = ?");
    $checkCatatan->execute([$id]);
    $existingCatatan = $checkCatatan->fetch();
    
    if ($existingCatatan) {
        // Update
        $updateCatatan = $db->prepare("UPDATE konsultasi_catatan SET catatan = ? WHERE konsultasi_id = ?");
        $updateCatatan->execute([$catatan, $id]);
    } else {
        // Insert
        $insertCatatan = $db->prepare("INSERT INTO konsultasi_catatan (konsultasi_id, catatan) VALUES (?, ?)");
        $insertCatatan->execute([$id, $catatan]);
    }
    
    setFlash('success', 'Catatan berhasil disimpan!');
    redirect(SITE_URL . '/user/hasil.php?id=' . $id);
}

// Ambil data konsultasi
$stmt = $db->prepare("
    SELECT k.*, p.nama as penyakit_nama, p.deskripsi as penyakit_deskripsi, p.saran as penyakit_saran
    FROM konsultasi k
    LEFT JOIN penyakit p ON k.hasil_penyakit_id = p.id
    WHERE k.id = ? AND k.user_id = ?
");
$stmt->execute([$id, $_SESSION['user_id']]);
$konsultasi = $stmt->fetch();

if (!$konsultasi) {
    setFlash('error', 'Data konsultasi tidak ditemukan!');
    redirect(SITE_URL . '/user/riwayat.php');
}

// Gejala yang dipilih
$detail = $db->prepare("
    SELECT kd.*, g.nama as gejala_nama, g.kode as gejala_kode,
           cf.cf_value as cf_pakar,
           (kd.cf_user * cf.cf_value) as cf_gejala
    FROM konsultasi_detail kd
    JOIN gejala g ON kd.gejala_id = g.id
    LEFT JOIN cf_pakar cf ON cf.gejala_id = kd.gejala_id AND cf.penyakit_id = ?
    WHERE kd.konsultasi_id = ?
    ORDER BY g.kode
");
$detail->execute([$konsultasi['hasil_penyakit_id'], $id]);
$detailList = $detail->fetchAll();

// Semua hasil CF per penyakit (dari session atau hitung ulang)
$hasilCF = $_SESSION['hasil_cf'] ?? [];
if (!empty($hasilCF)) unset($_SESSION['hasil_cf']);
// Jika tidak ada di session, ambil dari data tersimpan
if (empty($hasilCF) && $konsultasi['cf_hasil']) {
    $hasilCF[$konsultasi['hasil_penyakit_id']] = $konsultasi['cf_hasil'];
}

$cfHasil   = $konsultasi['cf_hasil'] ?? 0;
$interp    = interpretasiCF($cfHasil);
$cfPersen  = round($cfHasil * 100, 1);

// Ambil konsultasi sebelumnya untuk perbandingan
$prevConsult = $db->prepare("
    SELECT cf_hasil, p.nama as penyakit_nama
    FROM konsultasi k
    LEFT JOIN penyakit p ON k.hasil_penyakit_id = p.id
    WHERE k.user_id = ? AND k.id < ?
    ORDER BY k.tanggal DESC
    LIMIT 1
");
$prevConsult->execute([$_SESSION['user_id'], $id]);
$prevData = $prevConsult->fetch();

// Ambil catatan pribadi
$catatanStmt = $db->prepare("SELECT * FROM konsultasi_catatan WHERE konsultasi_id = ?");
$catatanStmt->execute([$id]);
$catatanData = $catatanStmt->fetch();

$pageTitle = 'Hasil Konsultasi';
include '../includes/header.php';
?>

<div class="container py-4 fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <?php if ($flash = getFlash()): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= sanitize($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Result Header -->
            <div class="result-header text-center mb-4">
                <div style="font-size: 3rem" class="mb-3">
                    <?php if ($cfHasil >= 0.6) echo '⚠️'; elseif ($cfHasil >= 0.4) echo '🔔'; else echo '✅'; ?>
                </div>
                <h2 class="fw-bold text-white mb-1">Hasil Diagnosis</h2>
                <p class="text-white-50 mb-3">Kode: <code class="text-info"><?= sanitize($konsultasi['kode_konsultasi']) ?></code>
                   · <?= date('d M Y H:i', strtotime($konsultasi['tanggal'])) ?></p>

                <?php if ($konsultasi['penyakit_nama']): ?>
                <div class="d-inline-block px-4 py-2 rounded-pill mb-3"
                     style="background: rgba(99,102,241,0.3); border: 1px solid rgba(99,102,241,0.5)">
                    <span class="text-white fw-bold fs-4"><?= sanitize($konsultasi['penyakit_nama']) ?></span>
                </div>
                <div class="mt-2">
                    <span class="badge bg-<?= $interp['color'] ?> fs-6 px-3 py-2">
                        <?= $interp['icon'] ?> <?= $interp['label'] ?> — CF: <?= round($cfHasil, 4) ?> (<?= $cfPersen ?>%)
                    </span>
                </div>
                <?php else: ?>
                <div class="d-inline-block px-4 py-2 rounded-pill mb-3"
                     style="background: rgba(16,185,129,0.3); border: 1px solid rgba(16,185,129,0.5)">
                    <span class="text-white fw-bold fs-5">✅ Tidak Ada Indikasi Signifikan</span>
                </div>
                <?php endif; ?>
            </div>

            <div class="row g-4">
                <!-- Kiri: Diagnosis -->
                <div class="col-lg-7">

                    <!-- CF Semua Penyakit -->
                    <?php if (!empty($hasilCF)):
                        $allPenyakit = $db->query("SELECT * FROM penyakit")->fetchAll();
                        arsort($hasilCF);
                    ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="bi bi-bar-chart-fill me-2 text-primary"></i>Nilai Certainty Factor per Gangguan
                        </div>
                        <div class="card-body">
                            <?php foreach ($allPenyakit as $p):
                                $cf = $hasilCF[$p['id']] ?? 0;
                                $persen = round($cf * 100, 1);
                                $isTop  = ($p['id'] == $konsultasi['hasil_penyakit_id']);
                            ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-500 <?= $isTop ? 'text-primary' : '' ?>">
                                        <?php if ($isTop): ?><i class="bi bi-star-fill text-warning me-1"></i><?php endif; ?>
                                        <?= sanitize($p['nama']) ?>
                                    </span>
                                    <span class="fw-bold <?= $isTop ? 'text-primary' : 'text-muted' ?> small">
                                        <?= $persen ?>%
                                    </span>
                                </div>
                                <div class="cf-progress">
                                    <div class="cf-progress-bar <?= $isTop ? '' : 'opacity-50' ?>"
                                         data-width="<?= $persen ?>" style="width:0%"></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Gejala yang dilaporkan -->
                    <div class="card">
                        <div class="card-header">
                            <i class="bi bi-list-check me-2 text-primary"></i>Gejala yang Dilaporkan (<?= count($detailList) ?>)
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th>Gejala</th>
                                            <th class="text-center">CF User</th>
                                            <th class="text-center">CF Pakar</th>
                                            <th class="text-center">CF Gejala</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($detailList as $d): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-light text-muted border me-1" style="font-size:0.7rem">
                                                    <?= sanitize($d['gejala_kode']) ?>
                                                </span>
                                                <?= sanitize($d['gejala_nama']) ?>
                                            </td>
                                            <td class="text-center"><code><?= number_format($d['cf_user'], 1) ?></code></td>
                                            <td class="text-center">
                                                <?php if ($d['cf_pakar']): ?>
                                                <code><?= number_format($d['cf_pakar'], 1) ?></code>
                                                <?php else: ?>
                                                <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($d['cf_gejala']): ?>
                                                <code class="text-primary"><?= number_format($d['cf_gejala'], 2) ?></code>
                                                <?php else: ?>
                                                <span class="text-muted">—</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-light">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                CF Gejala = CF User × CF Pakar | Kombinasi: CF1 + CF2 × (1 - CF1)
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Kanan: Saran & Kesimpulan -->
                <div class="col-lg-5">
                    <!-- Perbandingan dengan Konsultasi Sebelumnya -->
                    <?php if ($prevData): 
                        $prevCF = $prevData['cf_hasil'];
                        $prevPct = round($prevCF * 100, 1);
                        $diff = $cfPersen - $prevPct;
                        $diffAbs = abs($diff);
                    ?>
                    <div class="card mb-4 border-info">
                        <div class="card-header" style="background: #eff6ff;">
                            <i class="bi bi-arrow-left-right me-2 text-info"></i>Perbandingan Status
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6">
                                    <small class="text-muted d-block mb-1">Sebelumnya</small>
                                    <div class="fw-bold text-muted fs-5"><?= $prevPct ?>%</div>
                                    <small class="text-muted"><?= sanitize($prevData['penyakit_nama'] ?: 'Normal') ?></small>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block mb-1">Sekarang</small>
                                    <div class="fw-bold text-primary fs-5"><?= $cfPersen ?>%</div>
                                    <small class="text-primary"><?= sanitize($konsultasi['penyakit_nama'] ?: 'Normal') ?></small>
                                </div>
                            </div>
                            <hr>
                            <div class="text-center">
                                <?php if ($diff > 5): ?>
                                    <span class="badge bg-warning fs-6 px-3 py-2">
                                        📈 Naik <?= $diffAbs ?>% — Perlu Perhatian
                                    </span>
                                    <p class="small text-muted mt-2 mb-0">
                                        Kondisi mental menunjukkan peningkatan gejala. Disarankan untuk lebih memperhatikan kesehatan mental dan berkonsultasi dengan profesional.
                                    </p>
                                <?php elseif ($diff < -5): ?>
                                    <span class="badge bg-success fs-6 px-3 py-2">
                                        📉 Turun <?= $diffAbs ?>% — Membaik
                                    </span>
                                    <p class="small text-muted mt-2 mb-0">
                                        Kondisi mental menunjukkan perbaikan. Pertahankan pola hidup sehat dan terus jaga kesehatan mental Anda.
                                    </p>
                                <?php else: ?>
                                    <span class="badge bg-info fs-6 px-3 py-2">
                                        ➡️ Stabil — Tidak Ada Perubahan Signifikan
                                    </span>
                                    <p class="small text-muted mt-2 mb-0">
                                        Kondisi mental relatif stabil. Tetap monitor kondisi dan lakukan self-care secara rutin.
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Kesimpulan -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="bi bi-file-earmark-text me-2 text-primary"></i>Kesimpulan
                        </div>
                        <div class="card-body">
                            <p class="mb-0"><?= sanitize($konsultasi['kesimpulan']) ?></p>
                        </div>
                    </div>

                    <!-- Catatan Pribadi -->
                    <div class="card mb-4 border-info">
                        <div class="card-header" style="background: #eff6ff;">
                            <i class="bi bi-journal-text me-2 text-info"></i>Catatan Pribadi
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <label class="form-label small text-muted">
                                    <i class="bi bi-pencil me-1"></i>Apa yang Anda rasakan saat itu?
                                </label>
                                <textarea name="catatan" class="form-control mb-2" rows="3" 
                                          placeholder="Tulis catatan pribadi Anda tentang kondisi saat konsultasi ini..."><?= sanitize($catatanData['catatan'] ?? '') ?></textarea>
                                <button type="submit" class="btn btn-sm btn-info">
                                    <i class="bi bi-save me-1"></i>Simpan Catatan
                                </button>
                                <?php if ($catatanData): ?>
                                <small class="text-muted ms-2">
                                    Terakhir diupdate: <?= date('d M Y H:i', strtotime($catatanData['updated_at'])) ?>
                                </small>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>

                    <!-- Tentang Penyakit -->
                    <?php if ($konsultasi['penyakit_deskripsi']): ?>
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="bi bi-book me-2 text-primary"></i>Tentang <?= sanitize($konsultasi['penyakit_nama']) ?>
                        </div>
                        <div class="card-body">
                            <p class="small mb-0"><?= sanitize($konsultasi['penyakit_deskripsi']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Saran -->
                    <?php if ($konsultasi['penyakit_saran']): ?>
                    <div class="card mb-4 border-success">
                        <div class="card-header" style="background: #f0fdf4;">
                            <i class="bi bi-lightbulb-fill me-2 text-success"></i>Saran & Rekomendasi
                        </div>
                        <div class="card-body">
                            <p class="small mb-0"><?= nl2br(sanitize($konsultasi['penyakit_saran'])) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Disclaimer -->
                    <div class="alert border-0" style="background:#fef9c3;border-radius:12px">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
                        <strong class="text-warning-emphasis">Perhatian:</strong>
                        <p class="small mb-0 mt-1 text-muted">Hasil ini bukan diagnosis medis resmi. Konsultasikan dengan psikolog atau dokter profesional untuk penanganan lebih lanjut.</p>
                    </div>

                    <!-- Aksi -->
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?= SITE_URL ?>/user/konsultasi.php" class="btn btn-primary flex-fill">
                            <i class="bi bi-plus-circle me-1"></i>Konsultasi Baru
                        </a>
                        <a href="<?= SITE_URL ?>/user/riwayat.php" class="btn btn-outline-secondary flex-fill">
                            <i class="bi bi-clock-history me-1"></i>Riwayat
                        </a>
                        <button class="btn btn-outline-dark w-100 mt-1" id="printBtn">
                            <i class="bi bi-printer me-1"></i>Cetak Hasil
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
