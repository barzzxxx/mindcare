<?php
session_start();
require_once '../includes/config.php';
requireAdmin();

$db = getDB();

$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset  = ($page - 1) * $perPage;
$search  = trim($_GET['q'] ?? '');

$where = $search ? "WHERE (u.nama LIKE ? OR k.kode_konsultasi LIKE ? OR p.nama LIKE ?)" : "";
$params = $search ? ["%$search%", "%$search%", "%$search%"] : [];

$totalQ = $db->prepare("SELECT COUNT(*) FROM konsultasi k JOIN users u ON k.user_id=u.id LEFT JOIN penyakit p ON k.hasil_penyakit_id=p.id $where");
$totalQ->execute($params);
$totalRows  = $totalQ->fetchColumn();
$totalPages = ceil($totalRows / $perPage);

$stmt = $db->prepare("
    SELECT k.*, u.nama as user_nama, u.email as user_email, p.nama as penyakit_nama,
           (SELECT COUNT(*) FROM konsultasi_detail WHERE konsultasi_id=k.id) as jml_gejala
    FROM konsultasi k
    JOIN users u ON k.user_id = u.id
    LEFT JOIN penyakit p ON k.hasil_penyakit_id = p.id
    $where
    ORDER BY k.tanggal DESC
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$list = $stmt->fetchAll();

$pageTitle = 'Data Konsultasi';
include '../includes/header.php';
?>

<div class="page-wrapper">
<nav class="admin-sidebar d-none d-lg-block"><?php include '../includes/admin_sidebar.php'; ?></nav>
<div class="admin-content fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Data Konsultasi</h4>
            <small class="text-muted"><?= $totalRows ?> total konsultasi</small>
        </div>
    </div>

    <!-- Search -->
    <form method="GET" class="mb-3">
        <div class="input-group" style="max-width:400px">
            <input type="text" name="q" class="form-control" placeholder="🔍 Cari nama, kode, atau diagnosis..." value="<?= sanitize($search) ?>">
            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
            <?php if ($search): ?><a href="konsultasi.php" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a><?php endif; ?>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr><th>#</th><th>Kode</th><th>Pengguna</th><th>Tanggal</th><th>Diagnosis</th><th>CF Hasil</th><th>Gejala</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($list)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data</td></tr>
                        <?php else: foreach ($list as $i => $r):
                            $interp = interpretasiCF($r['cf_hasil']);
                            $no = $offset + $i + 1;
                        ?>
                        <tr>
                            <td class="text-muted small"><?= $no ?></td>
                            <td><code class="text-primary small"><?= sanitize($r['kode_konsultasi']) ?></code></td>
                            <td>
                                <div class="fw-500 small"><?= sanitize($r['user_nama']) ?></div>
                                <div class="text-muted" style="font-size:0.75rem"><?= sanitize($r['user_email']) ?></div>
                            </td>
                            <td class="small text-muted"><?= date('d M Y', strtotime($r['tanggal'])) ?><br><span style="font-size:0.75rem"><?= date('H:i', strtotime($r['tanggal'])) ?></span></td>
                            <td>
                                <?php if ($r['penyakit_nama']): ?>
                                <span class="badge bg-primary"><?= sanitize($r['penyakit_nama']) ?></span>
                                <?php else: ?>
                                <span class="badge bg-light text-muted border">Tidak terdeteksi</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= $interp['color'] ?>">
                                    <?= $interp['icon'] ?> <?= $r['cf_hasil'] ? round($r['cf_hasil']*100,1).'%' : '-' ?>
                                </span>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?= $r['jml_gejala'] ?></span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary rounded-pill"
                                        onclick="lihatDetail(<?= $r['id'] ?>)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($totalPages > 1): ?>
        <div class="card-footer d-flex justify-content-between align-items-center">
            <small class="text-muted">Halaman <?= $page ?> dari <?= $totalPages ?></small>
            <nav><ul class="pagination pagination-sm mb-0">
                <?php for ($p = 1; $p <= min($totalPages, 10); $p++): ?>
                <li class="page-item <?= $p == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $p ?>&q=<?= urlencode($search) ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>
            </ul></nav>
        </div>
        <?php endif; ?>
    </div>
</div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg"><div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title fw-bold"><i class="bi bi-file-earmark-text me-2"></i>Detail Konsultasi</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="detailContent">
            <div class="text-center py-4"><div class="spinner-border text-primary"></div></div>
        </div>
    </div></div>
</div>

<script>
function lihatDetail(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetail'));
    document.getElementById('detailContent').innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';
    modal.show();
    fetch('<?= SITE_URL ?>/admin/api_detail.php?id=' + id)
        .then(r => r.text())
        .then(html => { document.getElementById('detailContent').innerHTML = html; });
}
</script>
<?php include '../includes/footer.php'; ?>
