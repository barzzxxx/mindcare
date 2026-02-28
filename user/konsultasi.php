<?php
session_start();
require_once '../includes/config.php';
requireLogin();

$db = getDB();

// ── PROSES KONSULTASI ──────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gejalaIds  = $_POST['gejala'] ?? [];
    $cfUsers    = $_POST['cf_user'] ?? [];

    if (empty($gejalaIds)) {
        setFlash('warning', 'Harap pilih minimal 1 gejala!');
        redirect(SITE_URL . '/user/konsultasi.php');
    }

    // Ambil semua penyakit
    $penyakits = $db->query("SELECT * FROM penyakit")->fetchAll();

    $hasilCF = []; // [penyakit_id => cf_combine]

    foreach ($penyakits as $p) {
        $pid = $p['id'];
        $cfCombine = null;

        foreach ($gejalaIds as $gid) {
            // Ambil CF Pakar untuk kombinasi ini
            $stmt = $db->prepare("SELECT cf_value FROM cf_pakar WHERE penyakit_id = ? AND gejala_id = ?");
            $stmt->execute([$pid, $gid]);
            $cfPakar = $stmt->fetchColumn();

            if ($cfPakar === false) continue; // gejala ini tidak relevan untuk penyakit ini

            $cfUser = (float)($cfUsers[$gid] ?? 0.5);
            $cfGejala = $cfUser * $cfPakar;

            if ($cfCombine === null) {
                $cfCombine = $cfGejala;
            } else {
                $cfCombine = combineCF($cfCombine, $cfGejala);
            }
        }

        if ($cfCombine !== null && $cfCombine > 0) {
            $hasilCF[$pid] = $cfCombine;
        }
    }

    // Tentukan penyakit dengan CF tertinggi
    $topPenyakitId = null;
    $topCF = 0;

    foreach ($hasilCF as $pid => $cf) {
        if ($cf > $topCF) {
            $topCF = $cf;
            $topPenyakitId = $pid;
        }
    }

    // Simpan ke database
    $kode = generateKodeKonsultasi();
    $kesimpulan = $topCF > 0.2
        ? 'Berdasarkan gejala yang Anda laporkan, sistem mendeteksi kemungkinan ' . (function() use ($db, $topPenyakitId) {
              $s = $db->prepare("SELECT nama FROM penyakit WHERE id = ?");
              $s->execute([$topPenyakitId]);
              return $s->fetchColumn();
          })() . '.'
        : 'Tidak ditemukan indikasi gangguan mental yang signifikan.';

    $db->prepare("INSERT INTO konsultasi (user_id, kode_konsultasi, hasil_penyakit_id, cf_hasil, kesimpulan) VALUES (?,?,?,?,?)")
       ->execute([$_SESSION['user_id'], $kode, $topPenyakitId ?: null, round($topCF, 4), $kesimpulan]);

    $konsultasiId = $db->lastInsertId();

    // Simpan detail
    foreach ($gejalaIds as $gid) {
        $cfUser = (float)($cfUsers[$gid] ?? 0.5);
        $db->prepare("INSERT INTO konsultasi_detail (konsultasi_id, gejala_id, cf_user) VALUES (?,?,?)")
           ->execute([$konsultasiId, $gid, $cfUser]);
    }

    // Simpan semua hasil CF per penyakit ke session untuk halaman hasil
    $_SESSION['hasil_cf'] = $hasilCF;

    redirect(SITE_URL . '/user/hasil.php?id=' . $konsultasiId);
}

// ── TAMPILKAN FORM ─────────────────────────────────────────────
$gejalaList = $db->query("SELECT * FROM gejala ORDER BY kode")->fetchAll();

$pageTitle = 'Konsultasi';
include '../includes/header.php';
?>

<div class="container py-4 fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <!-- Header -->
            <div class="text-center mb-4">
                <h2 class="fw-bold">Formulir Konsultasi</h2>
                <p class="text-muted">Pilih gejala yang Anda rasakan, lalu atur tingkat keyakinan Anda</p>
            </div>

            <!-- Step Indicator -->
            <div class="step-indicator mb-4">
                <div class="step-dot done"><i class="bi bi-check"></i></div>
                <div class="step-line done"></div>
                <div class="step-dot active">1</div>
                <div class="step-line"></div>
                <div class="step-dot">2</div>
            </div>

            <!-- Info -->
            <div class="alert alert-info d-flex align-items-start mb-4 border-0" style="background:#eff6ff;border-radius:12px">
                <i class="bi bi-info-circle-fill me-3 mt-1 text-primary fs-5"></i>
                <div>
                    <strong>Cara Pengisian:</strong>
                    <ul class="mb-0 mt-1 small">
                        <li>Centang gejala yang <strong>benar-benar Anda rasakan</strong></li>
                        <li>Geser slider untuk menentukan seberapa yakin Anda dengan gejala tersebut</li>
                        <li><b>0.2</b> = Sedikit yakin | <b>0.4</b> = Cukup yakin | <b>0.6</b> = Yakin | <b>0.8</b> = Sangat yakin | <b>1.0</b> = Pasti</li>
                    </ul>
                </div>
            </div>

            <form method="POST" id="konsultasiForm">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="bi bi-list-check me-2 text-primary"></i>Daftar Gejala
                        <span class="badge bg-primary ms-2" id="selectedCount">0</span> dipilih
                    </div>
                    <div class="card-body p-3">
                        <?php foreach ($gejalaList as $g): ?>
                        <div class="gejala-item" id="item-<?= $g['id'] ?>">
                            <div class="d-flex align-items-center gap-3">
                                <input type="checkbox" name="gejala[]" value="<?= $g['id'] ?>"
                                       id="gejala-<?= $g['id'] ?>" class="gejala-checkbox"
                                       onclick="updateCounter()">
                                <label for="gejala-<?= $g['id'] ?>" class="mb-0 flex-grow-1 cursor-pointer" style="cursor:pointer">
                                    <div class="fw-500"><?= sanitize($g['nama']) ?></div>
                                    <?php if ($g['deskripsi']): ?>
                                    <div class="text-muted small mt-0"><?= sanitize($g['deskripsi']) ?></div>
                                    <?php endif; ?>
                                </label>
                                <span class="badge bg-light text-muted border small"><?= sanitize($g['kode']) ?></span>
                            </div>

                            <div class="cf-slider-wrapper">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="small text-muted" style="min-width:80px">Keyakinan:</span>
                                    <input type="range" class="cf-slider flex-grow-1"
                                           name="cf_user[<?= $g['id'] ?>]"
                                           min="0.2" max="1.0" step="0.2" value="0.6">
                                    <span class="cf-value-display badge bg-primary">0.6</span>
                                </div>
                                <div class="text-center mt-1">
                                    <span class="cf-label-text small text-primary fw-500">Yakin</span>
                                </div>
                                <div class="d-flex justify-content-between mt-1">
                                    <span class="text-muted" style="font-size:0.7rem">Sedikit yakin (0.2)</span>
                                    <span class="text-muted" style="font-size:0.7rem">Pasti (1.0)</span>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-gradient btn-lg px-5" id="submitBtn">
                        <i class="bi bi-cpu me-2"></i>Proses Diagnosis
                    </button>
                    <p class="text-muted small mt-2">Hasil akan dihitung menggunakan metode Certainty Factor</p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateCounter() {
    const count = document.querySelectorAll('.gejala-checkbox:checked').length;
    document.getElementById('selectedCount').textContent = count;
}

// Slider label mapping
const cfLabels = { '0.2': 'Sedikit yakin', '0.4': 'Cukup yakin', '0.6': 'Yakin', '0.8': 'Sangat yakin', '1.0': 'Pasti' };
document.querySelectorAll('.cf-slider').forEach(slider => {
    slider.addEventListener('input', function () {
        const val = parseFloat(this.value).toFixed(1);
        const wrapper = this.closest('.cf-slider-wrapper');
        wrapper.querySelector('.cf-value-display').textContent = val;
        wrapper.querySelector('.cf-label-text').textContent = cfLabels[val] || val;
        // Color gradient
        const pct = ((parseFloat(val) - 0.2) / 0.8) * 100;
        this.style.background = `linear-gradient(to right, #6366f1 ${pct}%, #e2e8f0 ${pct}%)`;
    });
    // Init gradient
    const val = parseFloat(slider.value);
    const pct = ((val - 0.2) / 0.8) * 100;
    slider.style.background = `linear-gradient(to right, #6366f1 ${pct}%, #e2e8f0 ${pct}%)`;
});
</script>

<?php include '../includes/footer.php'; ?>
