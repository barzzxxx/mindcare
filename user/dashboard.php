<?php
session_start();
require_once '../includes/config.php';
requireLogin();
if (isAdmin()) redirect(SITE_URL . '/admin/dashboard.php');

$db = getDB();

// Stats
$totalKonsultasi = $db->prepare("SELECT COUNT(*) FROM konsultasi WHERE user_id = ?");
$totalKonsultasi->execute([$_SESSION['user_id']]);
$total = $totalKonsultasi->fetchColumn();

// Hitung hari sejak konsultasi terakhir
$lastConsultDate = $db->prepare("SELECT MAX(tanggal) FROM konsultasi WHERE user_id = ?");
$lastConsultDate->execute([$_SESSION['user_id']]);
$lastDate = $lastConsultDate->fetchColumn();
$daysSinceLastConsult = null;
if ($lastDate) {
    $lastDateTime = new DateTime($lastDate);
    $now = new DateTime();
    $daysSinceLastConsult = $now->diff($lastDateTime)->days;
}

// Riwayat terakhir
$riwayat = $db->prepare("
    SELECT k.*, p.nama as penyakit_nama 
    FROM konsultasi k 
    LEFT JOIN penyakit p ON k.hasil_penyakit_id = p.id
    WHERE k.user_id = ?
    ORDER BY k.tanggal DESC LIMIT 5
");
$riwayat->execute([$_SESSION['user_id']]);
$riwayatList = $riwayat->fetchAll();

$pageTitle = 'Dashboard';
include '../includes/header.php';
?>

<div class="container py-4 fade-in">
    <!-- Welcome -->
    <div class="row mb-4">
        <div class="col">
            <div class="p-4 rounded-4 text-white" style="background: linear-gradient(135deg, #0f172a, #1e1b4b);">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-1 fw-bold">Halo, <?= sanitize($_SESSION['nama']) ?>! 👋</h4>
                        <p class="text-white-50 mb-0">Bagaimana kondisi mental Anda hari ini? 
                            Sistem pakar ini membantu Anda melakukan konsultasi kesehatan mental ringan menggunakan metode Certainty Factor.
                        </p>
                    </div>
                    <div class="d-none d-md-block" style="font-size:4rem; opacity:0.3">🧠</div>
                </div>
                <div class="mt-4">
                    <a href="<?= SITE_URL ?>/user/konsultasi.php" class="btn btn-gradient me-2">
                        <i class="bi bi-chat-dots me-2"></i>Mulai Konsultasi Baru
                    </a>
                    <a href="<?= SITE_URL ?>/user/riwayat.php" class="btn btn-outline-light rounded-pill">
                        <i class="bi bi-clock-history me-2"></i>Lihat Riwayat
                    </a>
                </div>
                
                <!-- Reminder Badge -->
                <?php if ($daysSinceLastConsult !== null && $daysSinceLastConsult >= 14): ?>
                <div class="alert alert-warning mt-3 mb-0 border-0" style="background: rgba(251, 191, 36, 0.2);">
                    <i class="bi bi-bell-fill me-2"></i>
                    <strong>Reminder:</strong> Sudah <?= $daysSinceLastConsult ?> hari sejak konsultasi terakhir. 
                    Yuk cek kondisi mental Anda!
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card purple p-3">
                <div class="fw-bold fs-1" data-count="<?= $total ?>"><?= $total ?></div>
                <div class="opacity-75">Total Konsultasi</div>
                <i class="bi bi-clipboard-pulse stat-icon"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card teal p-3">
                <div class="fw-bold fs-1"><?= date('d') ?></div>
                <div class="opacity-75"><?= date('F Y') ?></div>
                <i class="bi bi-calendar3 stat-icon"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card pink p-3">
                <?php
                $lastCF = $riwayatList[0]['cf_hasil'] ?? null;
                $pct = $lastCF ? round($lastCF * 100) : 0;
                ?>
                <div class="fw-bold fs-1"><?= $pct ?>%</div>
                <div class="opacity-75">CF Terakhir</div>
                <i class="bi bi-graph-up stat-icon"></i>
            </div>
        </div>
    </div>

    <!-- Status Mental Terakhir & Grafik -->
    <?php if (!empty($riwayatList)): 
        $lastConsult = $riwayatList[0];
        $lastCF = $lastConsult['cf_hasil'];
        $lastInterp = interpretasiCF($lastCF);
        $lastPct = round($lastCF * 100);
        
        // Ambil data untuk grafik (10 konsultasi terakhir)
        $grafikData = $db->prepare("
            SELECT DATE_FORMAT(tanggal, '%d %b') as tanggal_label, 
                   cf_hasil, 
                   p.nama as penyakit_nama
            FROM konsultasi k
            LEFT JOIN penyakit p ON k.hasil_penyakit_id = p.id
            WHERE k.user_id = ?
            ORDER BY k.tanggal ASC
            LIMIT 10
        ");
        $grafikData->execute([$_SESSION['user_id']]);
        $chartData = $grafikData->fetchAll();
    ?>
    <div class="row g-3 mb-4">
        <!-- Status Mental Terakhir -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">
                    <i class="bi bi-heart-pulse-fill me-2 text-danger"></i>Status Mental Terakhir
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div style="font-size: 3rem">
                            <?php if ($lastCF >= 0.6) echo '⚠️'; elseif ($lastCF >= 0.4) echo '🔔'; else echo '✅'; ?>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-2"><?= sanitize($lastConsult['penyakit_nama'] ?: 'Normal') ?></h5>
                    <div class="mb-3">
                        <span class="badge bg-<?= $lastInterp['color'] ?> fs-6 px-3 py-2">
                            <?= $lastInterp['icon'] ?> <?= $lastPct ?>% (<?= $lastInterp['label'] ?>)
                        </span>
                    </div>
                    <div class="text-muted small">
                        <i class="bi bi-clock me-1"></i>
                        <?= date('d M Y, H:i', strtotime($lastConsult['tanggal'])) ?>
                    </div>
                    <hr>
                    <div class="text-start">
                        <small class="text-muted d-block mb-2"><strong>Interpretasi:</strong></small>
                        <small class="text-muted">
                            <?php if ($lastCF >= 0.8): ?>
                                Indikasi kuat terhadap gangguan. Sangat disarankan konsultasi dengan profesional.
                            <?php elseif ($lastCF >= 0.6): ?>
                                Terdapat indikasi gangguan. Disarankan untuk berkonsultasi dengan ahli.
                            <?php elseif ($lastCF >= 0.4): ?>
                                Indikasi ringan. Perhatikan kondisi mental dan lakukan self-care.
                            <?php else: ?>
                                Kondisi mental dalam batas normal. Tetap jaga kesehatan mental Anda.
                            <?php endif; ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Riwayat CF -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Grafik Riwayat CF</span>
                    <small class="text-muted"><?= count($chartData) ?> konsultasi terakhir</small>
                </div>
                <div class="card-body">
                    <canvas id="cfChart" style="max-height: 250px;"></canvas>
                </div>
                <div class="card-footer bg-light">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Grafik menunjukkan tren nilai Certainty Factor dari waktu ke waktu. Semakin tinggi nilai, semakin kuat indikasi gangguan.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
    // Data untuk Chart.js
    const chartLabels = <?= json_encode(array_column($chartData, 'tanggal_label')) ?>;
    const chartValues = <?= json_encode(array_map(function($d) { return round($d['cf_hasil'] * 100, 1); }, $chartData)) ?>;
    const chartPenyakit = <?= json_encode(array_column($chartData, 'penyakit_nama')) ?>;

    const ctx = document.getElementById('cfChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Nilai CF (%)',
                data: chartValues,
                borderColor: 'rgb(99, 102, 241)',
                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: 'rgb(99, 102, 241)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        title: function(context) {
                            return chartLabels[context[0].dataIndex];
                        },
                        label: function(context) {
                            const penyakit = chartPenyakit[context.dataIndex] || 'Normal';
                            return [
                                'CF: ' + context.parsed.y + '%',
                                'Diagnosis: ' + penyakit
                            ];
                        }
                    },
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: { size: 14, weight: 'bold' },
                    bodyFont: { size: 13 }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
    </script>
    <?php endif; ?>

    <!-- Quick Actions -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <a href="<?= SITE_URL ?>/user/mood_tracker.php" class="text-decoration-none">
                <div class="card hover-lift h-100 border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body text-white text-center">
                        <i class="bi bi-emoji-smile fs-1 d-block mb-2"></i>
                        <h6 class="fw-bold mb-1">Mood Tracker</h6>
                        <small class="opacity-75">Catat perasaan harian</small>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a href="<?= SITE_URL ?>/user/self_care.php" class="text-decoration-none">
                <div class="card hover-lift h-100 border-0" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body text-white text-center">
                        <i class="bi bi-lightbulb fs-1 d-block mb-2"></i>
                        <h6 class="fw-bold mb-1">Self-Care Tips</h6>
                        <small class="opacity-75">Panduan kesehatan mental</small>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a href="<?= SITE_URL ?>/user/profil.php" class="text-decoration-none">
                <div class="card hover-lift h-100 border-0" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="card-body text-white text-center">
                        <i class="bi bi-person-circle fs-1 d-block mb-2"></i>
                        <h6 class="fw-bold mb-1">Profil Saya</h6>
                        <small class="opacity-75">Kelola informasi pribadi</small>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-lg-3">
            <a href="<?= SITE_URL ?>/user/konsultasi.php" class="text-decoration-none">
                <div class="card hover-lift h-100 border-0" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                    <div class="card-body text-white text-center">
                        <i class="bi bi-chat-dots fs-1 d-block mb-2"></i>
                        <h6 class="fw-bold mb-1">Konsultasi</h6>
                        <small class="opacity-75">Mulai diagnosis baru</small>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Riwayat Terakhir -->
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <span><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Konsultasi Terakhir</span>
            <a href="<?= SITE_URL ?>/user/riwayat.php" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
        </div>
        <div class="card-body p-0">
            <?php if (empty($riwayatList)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                Belum ada riwayat konsultasi.<br>
                <a href="<?= SITE_URL ?>/user/konsultasi.php" class="btn btn-primary btn-sm mt-3 rounded-pill">
                    <i class="bi bi-plus me-1"></i>Mulai Sekarang
                </a>
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Diagnosis</th>
                            <th>CF Hasil</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayatList as $r): 
                            $cf    = $r['cf_hasil'];
                            $interp = interpretasiCF($cf);
                        ?>
                        <tr>
                            <td><code class="text-primary"><?= sanitize($r['kode_konsultasi']) ?></code></td>
                            <td><span class="text-muted small"><?= date('d M Y H:i', strtotime($r['tanggal'])) ?></span></td>
                            <td>
                                <?php if ($r['penyakit_nama']): ?>
                                <span class="badge bg-primary"><?= sanitize($r['penyakit_nama']) ?></span>
                                <?php else: ?>
                                <span class="badge bg-secondary">Tidak Terdeteksi</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= $interp['color'] ?>"><?= $interp['icon'] ?> <?= $cf ? round($cf * 100) . '%' : '-' ?></span>
                            </td>
                            <td>
                                <a href="<?= SITE_URL ?>/user/hasil.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
