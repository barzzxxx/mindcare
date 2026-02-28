<?php
session_start();
require_once '../includes/config.php';
requireAdmin();

$db = getDB();
$totalUser     = $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalKons     = $db->query("SELECT COUNT(*) FROM konsultasi")->fetchColumn();
$totalPenyakit = $db->query("SELECT COUNT(*) FROM penyakit")->fetchColumn();
$totalGejala   = $db->query("SELECT COUNT(*) FROM gejala")->fetchColumn();

// Distribusi diagnosis
$distribusi = $db->query("
    SELECT p.nama, COUNT(k.id) as total
    FROM penyakit p
    LEFT JOIN konsultasi k ON k.hasil_penyakit_id = p.id
    GROUP BY p.id
    ORDER BY total DESC
")->fetchAll();

// Konsultasi terbaru
$recent = $db->query("
    SELECT k.*, u.nama as user_nama, p.nama as penyakit_nama
    FROM konsultasi k
    JOIN users u ON k.user_id = u.id
    LEFT JOIN penyakit p ON k.hasil_penyakit_id = p.id
    ORDER BY k.tanggal DESC LIMIT 8
")->fetchAll();

// Grafik Tren Konsultasi (30 hari terakhir)
$trendKonsultasi = $db->query("
    SELECT DATE_FORMAT(tanggal, '%d %b') as label, COUNT(*) as total
    FROM konsultasi
    WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY DATE(tanggal)
    ORDER BY tanggal ASC
")->fetchAll();

// Top 10 Gejala Paling Sering Muncul
$topGejala = $db->query("
    SELECT g.nama, g.kode, COUNT(kd.id) as total
    FROM gejala g
    LEFT JOIN konsultasi_detail kd ON kd.gejala_id = g.id
    GROUP BY g.id
    ORDER BY total DESC
    LIMIT 10
")->fetchAll();

// Statistik CF Rata-rata per Penyakit
$avgCFPerPenyakit = $db->query("
    SELECT p.nama, AVG(k.cf_hasil) as avg_cf, COUNT(k.id) as total
    FROM penyakit p
    LEFT JOIN konsultasi k ON k.hasil_penyakit_id = p.id
    WHERE k.cf_hasil IS NOT NULL
    GROUP BY p.id
    ORDER BY avg_cf DESC
")->fetchAll();

// User Aktif (konsultasi dalam 30 hari terakhir)
$activeUsers = $db->query("
    SELECT COUNT(DISTINCT user_id) 
    FROM konsultasi 
    WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
")->fetchColumn();

// Konsultasi Hari Ini
$todayConsultations = $db->query("
    SELECT COUNT(*) 
    FROM konsultasi 
    WHERE DATE(tanggal) = CURDATE()
")->fetchColumn();

$pageTitle = 'Dashboard Admin';
include '../includes/header.php';
?>

<div class="page-wrapper">
<!-- Sidebar -->
<nav class="admin-sidebar d-none d-lg-block">
    <?php include '../includes/admin_sidebar.php'; ?>
</nav>

<div class="admin-content">
    <div class="fade-in">
        <h4 class="fw-bold mb-1">Dashboard Admin</h4>
        <p class="text-muted mb-4">Selamat datang, <?= sanitize($_SESSION['nama']) ?>! 👋</p>

        <!-- Stats -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card purple p-3">
                    <div class="fw-bold fs-1" data-count="<?= $totalUser ?>"><?= $totalUser ?></div>
                    <div class="opacity-75">Total Pengguna</div>
                    <i class="bi bi-people-fill stat-icon"></i>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card pink p-3">
                    <div class="fw-bold fs-1" data-count="<?= $totalKons ?>"><?= $totalKons ?></div>
                    <div class="opacity-75">Total Konsultasi</div>
                    <i class="bi bi-clipboard-pulse stat-icon"></i>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card teal p-3">
                    <div class="fw-bold fs-1" data-count="<?= $activeUsers ?>"><?= $activeUsers ?></div>
                    <div class="opacity-75">User Aktif (30 Hari)</div>
                    <i class="bi bi-person-check-fill stat-icon"></i>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="stat-card orange p-3">
                    <div class="fw-bold fs-1" data-count="<?= $todayConsultations ?>"><?= $todayConsultations ?></div>
                    <div class="opacity-75">Konsultasi Hari Ini</div>
                    <i class="bi bi-calendar-check stat-icon"></i>
                </div>
            </div>
        </div>

        <!-- Grafik Tren Konsultasi -->
        <?php if (!empty($trendKonsultasi)): ?>
        <div class="card mb-4">
            <div class="card-header">
                <i class="bi bi-graph-up-arrow me-2 text-primary"></i>Tren Konsultasi 30 Hari Terakhir
            </div>
            <div class="card-body">
                <canvas id="trendChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
        <?php endif; ?>

        <div class="row g-4 mb-4">
            <!-- Top 10 Gejala -->
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="bi bi-bar-chart-fill me-2 text-primary"></i>Top 10 Gejala Paling Sering
                    </div>
                    <div class="card-body">
                        <?php if (empty($topGejala)): ?>
                        <p class="text-muted text-center py-3 small">Belum ada data</p>
                        <?php else: ?>
                        <?php 
                        $maxTotal = $topGejala[0]['total'];
                        foreach ($topGejala as $i => $g): 
                            $pct = $maxTotal > 0 ? round($g['total'] / $maxTotal * 100) : 0;
                        ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div>
                                    <span class="badge bg-light text-dark border me-2" style="font-size:0.7rem">
                                        <?= sanitize($g['kode']) ?>
                                    </span>
                                    <span class="small fw-500"><?= sanitize($g['nama']) ?></span>
                                </div>
                                <span class="small text-muted fw-bold"><?= $g['total'] ?>x</span>
                            </div>
                            <div class="cf-progress">
                                <div class="cf-progress-bar" data-width="<?= $pct ?>" style="width:0%; background: linear-gradient(90deg, #6366f1, #8b5cf6);"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Rata-rata CF per Penyakit -->
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="bi bi-percent me-2 text-primary"></i>Rata-rata CF per Gangguan
                    </div>
                    <div class="card-body">
                        <?php if (empty($avgCFPerPenyakit)): ?>
                        <p class="text-muted text-center py-3 small">Belum ada data</p>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr>
                                        <th>Gangguan</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-center">Avg CF</th>
                                        <th class="text-center">Level</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($avgCFPerPenyakit as $a): 
                                        $avgPct = round($a['avg_cf'] * 100, 1);
                                        $interp = interpretasiCF($a['avg_cf']);
                                    ?>
                                    <tr>
                                        <td class="small"><?= sanitize($a['nama']) ?></td>
                                        <td class="text-center"><span class="badge bg-light text-dark border"><?= $a['total'] ?></span></td>
                                        <td class="text-center"><code><?= $avgPct ?>%</code></td>
                                        <td class="text-center">
                                            <span class="badge bg-<?= $interp['color'] ?> small"><?= $interp['icon'] ?></span>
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
        </div>

        <div class="row g-4">
            <!-- Distribusi Diagnosis -->
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header"><i class="bi bi-pie-chart me-2 text-primary"></i>Distribusi Diagnosis</div>
                    <div class="card-body">
                        <?php foreach ($distribusi as $d): 
                            $pct = $totalKons > 0 ? round($d['total'] / $totalKons * 100) : 0;
                        ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small fw-500"><?= sanitize($d['nama']) ?></span>
                                <span class="small text-muted"><?= $d['total'] ?> (<?= $pct ?>%)</span>
                            </div>
                            <div class="cf-progress">
                                <div class="cf-progress-bar" data-width="<?= $pct ?>" style="width:0%"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if ($totalKons == 0): ?>
                        <p class="text-muted text-center py-3 small">Belum ada data konsultasi</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Konsultasi Terbaru -->
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <span><i class="bi bi-clock-history me-2 text-primary"></i>Konsultasi Terbaru</span>
                        <a href="konsultasi.php" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead><tr><th>Pengguna</th><th>Diagnosis</th><th>CF</th><th>Waktu</th></tr></thead>
                                <tbody>
                                    <?php if (empty($recent)): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada konsultasi</td></tr>
                                    <?php else: ?>
                                    <?php foreach ($recent as $r):
                                        $interp = interpretasiCF($r['cf_hasil']);
                                    ?>
                                    <tr>
                                        <td class="small"><?= sanitize($r['user_nama']) ?></td>
                                        <td>
                                            <?php if ($r['penyakit_nama']): ?>
                                            <span class="badge bg-primary small"><?= sanitize($r['penyakit_nama']) ?></span>
                                            <?php else: ?>
                                            <span class="badge bg-secondary small">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge bg-<?= $interp['color'] ?> small"><?= $r['cf_hasil'] ? round($r['cf_hasil']*100).'%' : '-' ?></span></td>
                                        <td class="small text-muted"><?= date('d/m H:i', strtotime($r['tanggal'])) ?></td>
                                    </tr>
                                    <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<?php if (!empty($trendKonsultasi)): ?>
<script>
// Grafik Tren Konsultasi
const trendLabels = <?= json_encode(array_column($trendKonsultasi, 'label')) ?>;
const trendValues = <?= json_encode(array_column($trendKonsultasi, 'total')) ?>;

const trendCtx = document.getElementById('trendChart').getContext('2d');
new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: trendLabels,
        datasets: [{
            label: 'Jumlah Konsultasi',
            data: trendValues,
            borderColor: 'rgb(99, 102, 241)',
            backgroundColor: function(context) {
                const ctx = context.chart.ctx;
                const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                gradient.addColorStop(0, 'rgba(99, 102, 241, 0.3)');
                gradient.addColorStop(1, 'rgba(99, 102, 241, 0.0)');
                return gradient;
            },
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
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Konsultasi: ' + context.parsed.y;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});
</script>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
