<?php
session_start();
require_once '../includes/config.php';
requireLogin();

$db = getDB();

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$total = $db->prepare("SELECT COUNT(*) FROM konsultasi WHERE user_id = ?");
$total->execute([$_SESSION['user_id']]);
$totalRows = $total->fetchColumn();
$totalPages = ceil($totalRows / $perPage);

$stmt = $db->prepare("
    SELECT k.*, p.nama as penyakit_nama
    FROM konsultasi k
    LEFT JOIN penyakit p ON k.hasil_penyakit_id = p.id
    WHERE k.user_id = ?
    ORDER BY k.tanggal DESC
    LIMIT ? OFFSET ?
");
$stmt->execute([$_SESSION['user_id'], $perPage, $offset]);
$list = $stmt->fetchAll();

$pageTitle = 'Riwayat Konsultasi';
include '../includes/header.php';
?>

<div class="container py-4 fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Konsultasi</h4>
            <p class="text-muted small mb-0">Total <?= $totalRows ?> konsultasi tercatat</p>
        </div>
        <a href="<?= SITE_URL ?>/user/konsultasi.php" class="btn btn-primary rounded-pill">
            <i class="bi bi-plus-circle me-1"></i>Konsultasi Baru
        </a>
    </div>

    <!-- Grafik Tren CF -->
    <?php if ($totalRows > 0):
        // Ambil semua data untuk grafik lengkap
        $allData = $db->prepare("
            SELECT DATE_FORMAT(tanggal, '%d %b') as tanggal_label,
                   DATE_FORMAT(tanggal, '%Y-%m-%d') as tanggal_sort,
                   cf_hasil,
                   p.nama as penyakit_nama
            FROM konsultasi k
            LEFT JOIN penyakit p ON k.hasil_penyakit_id = p.id
            WHERE k.user_id = ?
            ORDER BY k.tanggal ASC
        ");
        $allData->execute([$_SESSION['user_id']]);
        $allChartData = $allData->fetchAll();
    ?>
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Tren Nilai Certainty Factor</span>
            <small class="text-muted"><?= count($allChartData) ?> data point</small>
        </div>
        <div class="card-body">
            <canvas id="cfTrendChart" style="max-height: 300px;"></canvas>
        </div>
        <div class="card-footer bg-light">
            <div class="row text-center">
                <div class="col-md-3">
                    <small class="text-muted d-block">Rata-rata CF</small>
                    <strong class="text-primary">
                        <?php 
                        $avgCF = array_sum(array_column($allChartData, 'cf_hasil')) / count($allChartData);
                        echo round($avgCF * 100, 1);
                        ?>%
                    </strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">CF Tertinggi</small>
                    <strong class="text-danger">
                        <?php 
                        $maxCF = max(array_column($allChartData, 'cf_hasil'));
                        echo round($maxCF * 100, 1);
                        ?>%
                    </strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">CF Terendah</small>
                    <strong class="text-success">
                        <?php 
                        $minCF = min(array_column($allChartData, 'cf_hasil'));
                        echo round($minCF * 100, 1);
                        ?>%
                    </strong>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block">Tren</small>
                    <strong>
                        <?php
                        $firstCF = $allChartData[0]['cf_hasil'];
                        $lastCF = end($allChartData)['cf_hasil'];
                        $trend = $lastCF - $firstCF;
                        if ($trend > 0.1) {
                            echo '<span class="text-warning">📈 Naik</span>';
                        } elseif ($trend < -0.1) {
                            echo '<span class="text-success">📉 Turun</span>';
                        } else {
                            echo '<span class="text-info">➡️ Stabil</span>';
                        }
                        ?>
                    </strong>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
    const trendLabels = <?= json_encode(array_column($allChartData, 'tanggal_label')) ?>;
    const trendValues = <?= json_encode(array_map(function($d) { return round($d['cf_hasil'] * 100, 1); }, $allChartData)) ?>;
    const trendPenyakit = <?= json_encode(array_column($allChartData, 'penyakit_nama')) ?>;

    const trendCtx = document.getElementById('cfTrendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Nilai CF (%)',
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
                pointRadius: 6,
                pointHoverRadius: 8,
                pointBackgroundColor: function(context) {
                    const value = context.parsed.y;
                    if (value >= 80) return 'rgb(239, 68, 68)';
                    if (value >= 60) return 'rgb(251, 146, 60)';
                    if (value >= 40) return 'rgb(59, 130, 246)';
                    return 'rgb(34, 197, 94)';
                },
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
                            return trendLabels[context[0].dataIndex];
                        },
                        label: function(context) {
                            const penyakit = trendPenyakit[context.dataIndex] || 'Normal';
                            const value = context.parsed.y;
                            let level = '';
                            if (value >= 80) level = 'Sangat Yakin';
                            else if (value >= 60) level = 'Yakin';
                            else if (value >= 40) level = 'Cukup Yakin';
                            else if (value >= 20) level = 'Sedikit Yakin';
                            else level = 'Tidak Terindikasi';
                            
                            return [
                                'CF: ' + value + '%',
                                'Level: ' + level,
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

    <!-- Search -->
    <div class="mb-3">
        <input type="text" id="tableSearch" class="form-control" placeholder="🔍 Cari kode atau penyakit...">
    </div>

    <div class="card">
        <div class="card-body p-0">
            <?php if (empty($list)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                Belum ada riwayat konsultasi.
            </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Diagnosis</th>
                            <th>CF Hasil</th>
                            <th>Interpretasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($list as $i => $r):
                            $interp = interpretasiCF($r['cf_hasil']);
                            $no = $offset + $i + 1;
                        ?>
                        <tr>
                            <td class="text-muted small"><?= $no ?></td>
                            <td><code class="text-primary"><?= sanitize($r['kode_konsultasi']) ?></code></td>
                            <td class="small text-muted"><?= date('d M Y H:i', strtotime($r['tanggal'])) ?></td>
                            <td>
                                <?php if ($r['penyakit_nama']): ?>
                                <span class="badge bg-primary"><?= sanitize($r['penyakit_nama']) ?></span>
                                <?php else: ?>
                                <span class="badge bg-light text-muted border">Tidak Terdeteksi</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <code><?= $r['cf_hasil'] ? number_format($r['cf_hasil'], 4) : '-' ?></code>
                            </td>
                            <td>
                                <span class="badge bg-<?= $interp['color'] ?>">
                                    <?= $interp['icon'] ?> <?= $interp['label'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= SITE_URL ?>/user/hasil.php?id=<?= $r['id'] ?>"
                                   class="btn btn-sm btn-outline-primary rounded-pill">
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

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <small class="text-muted">Halaman <?= $page ?> dari <?= $totalPages ?></small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <li class="page-item <?= $p == $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $p ?>"><?= $p ?></a>
                    </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
