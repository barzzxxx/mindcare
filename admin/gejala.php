<?php
session_start();
require_once '../includes/config.php';
requireAdmin();

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'tambah' || $action === 'edit') {
        $kode      = trim($_POST['kode'] ?? '');
        $nama      = trim($_POST['nama'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');

        if (!$kode || !$nama) { setFlash('error', 'Kode dan nama wajib diisi!'); }
        elseif ($action === 'tambah') {
            try {
                $db->prepare("INSERT INTO gejala (kode,nama,deskripsi) VALUES (?,?,?)")->execute([$kode,$nama,$deskripsi]);
                setFlash('success', 'Gejala berhasil ditambahkan!');
            } catch (Exception $e) { setFlash('error', 'Kode sudah digunakan!'); }
        } else {
            $id = (int)$_POST['id'];
            $db->prepare("UPDATE gejala SET kode=?,nama=?,deskripsi=? WHERE id=?")->execute([$kode,$nama,$deskripsi,$id]);
            setFlash('success', 'Gejala berhasil diperbarui!');
        }
    } elseif ($action === 'hapus') {
        $db->prepare("DELETE FROM gejala WHERE id=?")->execute([(int)$_POST['id']]);
        setFlash('success', 'Gejala berhasil dihapus!');
    }
    redirect(SITE_URL . '/admin/gejala.php');
}

$list = $db->query("SELECT * FROM gejala ORDER BY kode")->fetchAll();
$pageTitle = 'Kelola Gejala';
include '../includes/header.php';
?>

<div class="page-wrapper">
<nav class="admin-sidebar d-none d-lg-block"><?php include '../includes/admin_sidebar.php'; ?></nav>
<div class="admin-content fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="bi bi-list-check me-2 text-primary"></i>Kelola Gejala</h4>
            <small class="text-muted"><?= count($list) ?> gejala terdaftar</small>
        </div>
        <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle me-1"></i>Tambah Gejala
        </button>
    </div>

    <div class="mb-3"><input type="text" id="tableSearch" class="form-control" placeholder="🔍 Cari gejala..."></div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Kode</th><th>Nama Gejala</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($list as $g): ?>
                        <tr>
                            <td><span class="badge bg-info text-dark fw-bold"><?= sanitize($g['kode']) ?></span></td>
                            <td class="fw-500"><?= sanitize($g['nama']) ?></td>
                            <td class="small text-muted"><?= sanitize(substr($g['deskripsi'] ?? '', 0, 80)) ?><?= strlen($g['deskripsi'] ?? '') > 80 ? '...' : '' ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1 rounded-pill"
                                        onclick="editGejala(<?= htmlspecialchars(json_encode($g)) ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="hapus">
                                    <input type="hidden" name="id" value="<?= $g['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"
                                            data-confirm="Hapus gejala '<?= sanitize($g['nama']) ?>'?">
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
            <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Gejala</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST"><input type="hidden" name="action" value="tambah">
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-500">Kode *</label>
                    <input type="text" name="kode" class="form-control" placeholder="G21" required maxlength="10">
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-500">Nama Gejala *</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama gejala" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-500">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2" placeholder="Penjelasan gejala..."></textarea>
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
            <h5 class="modal-title fw-bold"><i class="bi bi-pencil me-2"></i>Edit Gejala</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST"><input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editId">
            <div class="modal-body row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-500">Kode</label>
                    <input type="text" name="kode" id="editKode" class="form-control" required maxlength="10">
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-500">Nama Gejala</label>
                    <input type="text" name="nama" id="editNama" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-500">Deskripsi</label>
                    <textarea name="deskripsi" id="editDeskripsi" class="form-control" rows="2"></textarea>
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
function editGejala(d) {
    document.getElementById('editId').value = d.id;
    document.getElementById('editKode').value = d.kode;
    document.getElementById('editNama').value = d.nama;
    document.getElementById('editDeskripsi').value = d.deskripsi || '';
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}
</script>
<?php include '../includes/footer.php'; ?>
