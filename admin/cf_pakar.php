<?php
session_start();
require_once '../includes/config.php';
requireAdmin();

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'tambah' || $action === 'edit') {
        $penyakitId = (int)$_POST['penyakit_id'];
        $gejalaId   = (int)$_POST['gejala_id'];
        $cfValue    = (float)$_POST['cf_value'];

        if (!$penyakitId || !$gejalaId || $cfValue <= 0) {
            setFlash('error', 'Harap isi semua field dengan benar!');
        } elseif ($action === 'tambah') {
            try {
                $db->prepare("INSERT INTO cf_pakar (penyakit_id,gejala_id,cf_value) VALUES (?,?,?)")
                   ->execute([$penyakitId, $gejalaId, $cfValue]);
                setFlash('success', 'Nilai CF Pakar berhasil ditambahkan!');
            } catch (Exception $e) { setFlash('error', 'Kombinasi penyakit-gejala sudah ada!'); }
        } else {
            $id = (int)$_POST['id'];
            $db->prepare("UPDATE cf_pakar SET penyakit_id=?,gejala_id=?,cf_value=? WHERE id=?")
               ->execute([$penyakitId, $gejalaId, $cfValue, $id]);
            setFlash('success', 'Nilai CF Pakar berhasil diperbarui!');
        }
    } elseif ($action === 'hapus') {
        $db->prepare("DELETE FROM cf_pakar WHERE id=?")->execute([(int)$_POST['id']]);
        setFlash('success', 'Data CF berhasil dihapus!');
    }
    redirect(SITE_URL . '/admin/cf_pakar.php');
}

$filterPenyakit = (int)($_GET['penyakit'] ?? 0);

$query = "
    SELECT cf.*, p.nama as penyakit_nama, p.kode as penyakit_kode,
           g.nama as gejala_nama, g.kode as gejala_kode
    FROM cf_pakar cf
    JOIN penyakit p ON cf.penyakit_id = p.id
    JOIN gejala g ON cf.gejala_id = g.id
";
if ($filterPenyakit) $query .= " WHERE cf.penyakit_id = $filterPenyakit";
$query .= " ORDER BY p.kode, g.kode";

$list = $db->query($query)->fetchAll();

$penyakits = $db->query("SELECT * FROM penyakit ORDER BY kode")->fetchAll();
$gejalas   = $db->query("SELECT * FROM gejala ORDER BY kode")->fetchAll();

$pageTitle = 'CF Pakar';
include '../includes/header.php';
?>

<div class="page-wrapper">
<nav class="admin-sidebar d-none d-lg-block"><?php include '../includes/admin_sidebar.php'; ?></nav>
<div class="admin-content fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="bi bi-percent me-2 text-primary"></i>Nilai CF Pakar</h4>
            <small class="text-muted"><?= count($list) ?> relasi gejala-penyakit</small>
        </div>
        <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i>Tambah CF
        </button>
    </div>

    <!-- Filter -->
    <div class="row g-2 mb-3">
        <div class="col-md-4">
            <form method="GET">
                <div class="input-group">
                    <select name="penyakit" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Penyakit</option>
                        <?php foreach ($penyakits as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= $filterPenyakit == $p['id'] ? 'selected' : '' ?>>
                            <?= sanitize($p['nama']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($filterPenyakit): ?>
                    <a href="cf_pakar.php" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        <div class="col-md-4">
            <input type="text" id="tableSearch" class="form-control" placeholder="🔍 Cari...">
        </div>
    </div>

    <!-- CF Scale Reference -->
    <div class="alert border-0 mb-3 d-flex align-items-center gap-3 flex-wrap" style="background:#f0f4ff;border-radius:12px">
        <span class="small fw-bold text-muted">Skala CF:</span>
        <span class="badge bg-secondary">0.2 = Sedikit yakin</span>
        <span class="badge bg-info text-dark">0.4 = Cukup yakin</span>
        <span class="badge bg-primary">0.6 = Yakin</span>
        <span class="badge bg-warning text-dark">0.8 = Sangat yakin</span>
        <span class="badge bg-danger">1.0 = Pasti</span>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Penyakit</th><th>Gejala</th><th>CF Pakar</th><th>Interpretasi</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($list as $cf): 
                            $interp = interpretasiCF($cf['cf_value']);
                        ?>
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark border me-1"><?= sanitize($cf['penyakit_kode']) ?></span>
                                <?= sanitize($cf['penyakit_nama']) ?>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark me-1"><?= sanitize($cf['gejala_kode']) ?></span>
                                <?= sanitize($cf['gejala_nama']) ?>
                            </td>
                            <td>
                                <span class="fw-bold fs-6 text-primary"><?= number_format($cf['cf_value'], 1) ?></span>
                            </td>
                            <td>
                                <span class="badge bg-<?= $interp['color'] ?>"><?= $interp['icon'] ?> <?= $interp['label'] ?></span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1 rounded-pill"
                                        onclick="editCF(<?= htmlspecialchars(json_encode($cf)) ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="hapus">
                                    <input type="hidden" name="id" value="<?= $cf['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"
                                            data-confirm="Hapus CF ini?">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah CF Pakar</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST"><input type="hidden" name="action" value="tambah">
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label small fw-500">Penyakit *</label>
                    <select name="penyakit_id" class="form-select" required>
                        <option value="">-- Pilih Penyakit --</option>
                        <?php foreach ($penyakits as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= sanitize($p['kode']) ?> - <?= sanitize($p['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-500">Gejala *</label>
                    <select name="gejala_id" class="form-select" required>
                        <option value="">-- Pilih Gejala --</option>
                        <?php foreach ($gejalas as $g): ?>
                        <option value="<?= $g['id'] ?>"><?= sanitize($g['kode']) ?> - <?= sanitize($g['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-500">Nilai CF Pakar *</label>
                    <input type="number" name="cf_value" class="form-control" min="0.1" max="1.0" step="0.1" value="0.6" required>
                    <div class="form-text">Rentang 0.1 sampai 1.0</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
            </div>
        </form>
    </div></div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title fw-bold"><i class="bi bi-pencil me-2"></i>Edit CF Pakar</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST"><input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editId">
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label small fw-500">Penyakit</label>
                    <select name="penyakit_id" id="editPenyakit" class="form-select" required>
                        <?php foreach ($penyakits as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= sanitize($p['kode']) ?> - <?= sanitize($p['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-500">Gejala</label>
                    <select name="gejala_id" id="editGejala" class="form-select" required>
                        <?php foreach ($gejalas as $g): ?>
                        <option value="<?= $g['id'] ?>"><?= sanitize($g['kode']) ?> - <?= sanitize($g['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-500">Nilai CF Pakar</label>
                    <input type="number" name="cf_value" id="editCFValue" class="form-control" min="0.1" max="1.0" step="0.1" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Update</button>
            </div>
        </form>
    </div></div>
</div>

<script>
function editCF(d) {
    document.getElementById('editId').value = d.id;
    document.getElementById('editPenyakit').value = d.penyakit_id;
    document.getElementById('editGejala').value = d.gejala_id;
    document.getElementById('editCFValue').value = d.cf_value;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>
<?php include '../includes/footer.php'; ?>
