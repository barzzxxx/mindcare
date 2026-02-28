<?php
session_start();
require_once '../includes/config.php';
requireAdmin();

$db = getDB();

// Proses CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'tambah' || $action === 'edit') {
        $kode     = trim($_POST['kode'] ?? '');
        $nama     = trim($_POST['nama'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');
        $saran    = trim($_POST['saran'] ?? '');

        if (!$kode || !$nama) {
            setFlash('error', 'Kode dan nama wajib diisi!');
        } elseif ($action === 'tambah') {
            try {
                $db->prepare("INSERT INTO penyakit (kode,nama,deskripsi,saran) VALUES (?,?,?,?)")
                   ->execute([$kode, $nama, $deskripsi, $saran]);
                setFlash('success', 'Penyakit berhasil ditambahkan!');
            } catch (Exception $e) {
                setFlash('error', 'Kode sudah digunakan!');
            }
        } else {
            $id = (int)$_POST['id'];
            $db->prepare("UPDATE penyakit SET kode=?,nama=?,deskripsi=?,saran=? WHERE id=?")
               ->execute([$kode, $nama, $deskripsi, $saran, $id]);
            setFlash('success', 'Penyakit berhasil diperbarui!');
        }
    } elseif ($action === 'hapus') {
        $id = (int)$_POST['id'];
        $db->prepare("DELETE FROM penyakit WHERE id=?")->execute([$id]);
        setFlash('success', 'Penyakit berhasil dihapus!');
    }
    redirect(SITE_URL . '/admin/penyakit.php');
}

$list = $db->query("SELECT * FROM penyakit ORDER BY kode")->fetchAll();

$pageTitle = 'Kelola Penyakit';
include '../includes/header.php';
?>

<div class="page-wrapper">
<nav class="admin-sidebar d-none d-lg-block"><?php include '../includes/admin_sidebar.php'; ?></nav>
<div class="admin-content fade-in">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="bi bi-heart-pulse me-2 text-primary"></i>Kelola Penyakit</h4>
            <small class="text-muted">Manajemen data gangguan mental</small>
        </div>
        <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i>Tambah Penyakit
        </button>
    </div>

    <div class="mb-3"><input type="text" id="tableSearch" class="form-control" placeholder="🔍 Cari penyakit..."></div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr><th>Kode</th><th>Nama</th><th>Deskripsi</th><th>Gejala Terkait</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($list as $p):
                            $jmlGejala = $db->prepare("SELECT COUNT(*) FROM cf_pakar WHERE penyakit_id=?");
                            $jmlGejala->execute([$p['id']]);
                            $cntGejala = $jmlGejala->fetchColumn();
                        ?>
                        <tr>
                            <td><span class="badge bg-light text-dark border fw-bold"><?= sanitize($p['kode']) ?></span></td>
                            <td class="fw-500"><?= sanitize($p['nama']) ?></td>
                            <td class="small text-muted" style="max-width:250px">
                                <?= strlen($p['deskripsi']) > 80 ? sanitize(substr($p['deskripsi'], 0, 80)) . '...' : sanitize($p['deskripsi']) ?>
                            </td>
                            <td><span class="badge bg-primary"><?= $cntGejala ?> gejala</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1 rounded-pill"
                                        onclick="editPenyakit(<?= htmlspecialchars(json_encode($p)) ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="hapus">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"
                                            data-confirm="Hapus penyakit '<?= sanitize($p['nama']) ?>'?">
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Penyakit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="tambah">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-500 small">Kode <span class="text-danger">*</span></label>
                            <input type="text" name="kode" class="form-control" placeholder="P006" required maxlength="10">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-500 small">Nama Penyakit <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" placeholder="Nama gangguan mental" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500 small">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Penjelasan tentang gangguan ini..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500 small">Saran & Rekomendasi</label>
                            <textarea name="saran" class="form-control" rows="4" placeholder="Saran penanganan untuk pengguna..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil me-2"></i>Edit Penyakit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editId">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-500 small">Kode</label>
                            <input type="text" name="kode" id="editKode" class="form-control" required maxlength="10">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-500 small">Nama Penyakit</label>
                            <input type="text" name="nama" id="editNama" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500 small">Deskripsi</label>
                            <textarea name="deskripsi" id="editDeskripsi" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500 small">Saran</label>
                            <textarea name="saran" id="editSaran" class="form-control" rows="4"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editPenyakit(data) {
    document.getElementById('editId').value = data.id;
    document.getElementById('editKode').value = data.kode;
    document.getElementById('editNama').value = data.nama;
    document.getElementById('editDeskripsi').value = data.deskripsi || '';
    document.getElementById('editSaran').value = data.saran || '';
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>

<?php include '../includes/footer.php'; ?>
