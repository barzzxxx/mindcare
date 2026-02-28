<?php
session_start();
require_once '../includes/config.php';
requireAdmin();

$db = getDB();

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Jangan bisa hapus diri sendiri
    if ($id != $_SESSION['user_id']) {
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt->execute([$id])) {
            setFlash('success', 'User berhasil dihapus!');
        } else {
            setFlash('error', 'Gagal menghapus user.');
        }
    } else {
        setFlash('error', 'Tidak bisa menghapus akun sendiri!');
    }
    redirect(SITE_URL . '/admin/users.php');
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $password = trim($_POST['password']);
    
    if ($id > 0) {
        // Update
        if ($password) {
            // Update dengan password baru
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $db->prepare("UPDATE users SET nama = ?, email = ?, role = ?, password = ? WHERE id = ?");
            $stmt->execute([$nama, $email, $role, $hashedPassword, $id]);
        } else {
            // Update tanpa ubah password
            $stmt = $db->prepare("UPDATE users SET nama = ?, email = ?, role = ? WHERE id = ?");
            $stmt->execute([$nama, $email, $role, $id]);
        }
        setFlash('success', 'User berhasil diupdate!');
    } else {
        // Insert
        if (!$password) {
            setFlash('error', 'Password wajib diisi untuk user baru!');
            redirect(SITE_URL . '/admin/users.php');
        }
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $db->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nama, $email, $hashedPassword, $role]);
        setFlash('success', 'User berhasil ditambahkan!');
    }
    redirect(SITE_URL . '/admin/users.php');
}

// Pagination & Search
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;
$search = trim($_GET['q'] ?? '');

$where = $search ? "WHERE (nama LIKE ? OR email LIKE ?)" : "";
$params = $search ? ["%$search%", "%$search%"] : [];

$totalQ = $db->prepare("SELECT COUNT(*) FROM users $where");
$totalQ->execute($params);
$totalRows = $totalQ->fetchColumn();
$totalPages = ceil($totalRows / $perPage);

$stmt = $db->prepare("
    SELECT u.*, 
           (SELECT COUNT(*) FROM konsultasi WHERE user_id = u.id) as total_konsultasi,
           (SELECT MAX(tanggal) FROM konsultasi WHERE user_id = u.id) as last_konsultasi
    FROM users u
    $where
    ORDER BY u.created_at DESC
    LIMIT $perPage OFFSET $offset
");
$stmt->execute($params);
$users = $stmt->fetchAll();

$pageTitle = 'Manajemen User';
include '../includes/header.php';
?>

<div class="page-wrapper">
<nav class="admin-sidebar d-none d-lg-block"><?php include '../includes/admin_sidebar.php'; ?></nav>
<div class="admin-content fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0"><i class="bi bi-people-fill me-2 text-primary"></i>Manajemen User</h4>
            <small class="text-muted"><?= $totalRows ?> total users</small>
        </div>
        <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#modalUser">
            <i class="bi bi-plus-circle me-1"></i>Tambah User
        </button>
    </div>

    <?php if ($flash = getFlash()): ?>
    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> alert-dismissible fade show">
        <?= sanitize($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Search -->
    <form method="GET" class="mb-3">
        <div class="input-group" style="max-width:400px">
            <input type="text" name="q" class="form-control" placeholder="🔍 Cari nama atau email..." value="<?= sanitize($search) ?>">
            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
            <?php if ($search): ?><a href="users.php" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a><?php endif; ?>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Total Konsultasi</th>
                            <th>Terakhir Konsultasi</th>
                            <th>Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data</td></tr>
                        <?php else: foreach ($users as $i => $u):
                            $no = $offset + $i + 1;
                        ?>
                        <tr>
                            <td class="text-muted small"><?= $no ?></td>
                            <td>
                                <div class="fw-500"><?= sanitize($u['nama']) ?></div>
                                <?php if ($u['id'] == $_SESSION['user_id']): ?>
                                <span class="badge bg-info small">You</span>
                                <?php endif; ?>
                            </td>
                            <td class="small"><?= sanitize($u['email']) ?></td>
                            <td>
                                <?php if ($u['role'] === 'admin'): ?>
                                <span class="badge bg-danger">Admin</span>
                                <?php else: ?>
                                <span class="badge bg-primary">User</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border"><?= $u['total_konsultasi'] ?></span>
                            </td>
                            <td class="small text-muted">
                                <?= $u['last_konsultasi'] ? date('d M Y', strtotime($u['last_konsultasi'])) : '-' ?>
                            </td>
                            <td class="small text-muted"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary rounded-pill" 
                                        onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                <a href="?delete=<?= $u['id'] ?>" 
                                   class="btn btn-sm btn-outline-danger rounded-pill"
                                   onclick="return confirm('Yakin hapus user ini? Semua data konsultasi akan ikut terhapus!')">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <?php endif; ?>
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

<!-- Modal Add/Edit User -->
<div class="modal fade" id="modalUser" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalTitle">
                        <i class="bi bi-person-plus me-2"></i>Tambah User
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="userId">
                    
                    <div class="mb-3">
                        <label class="form-label fw-500">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="userNama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-500">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="userEmail" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-500">Role <span class="text-danger">*</span></label>
                        <select name="role" id="userRole" class="form-select" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-500">Password</label>
                        <input type="password" name="password" id="userPassword" class="form-control">
                        <small class="text-muted" id="passwordHelp">
                            Kosongkan jika tidak ingin mengubah password
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editUser(user) {
    document.getElementById('userId').value = user.id;
    document.getElementById('userNama').value = user.nama;
    document.getElementById('userEmail').value = user.email;
    document.getElementById('userRole').value = user.role;
    document.getElementById('userPassword').value = '';
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil me-2"></i>Edit User';
    document.getElementById('passwordHelp').style.display = 'block';
    
    const modal = new bootstrap.Modal(document.getElementById('modalUser'));
    modal.show();
}

// Reset form saat modal ditutup
document.getElementById('modalUser').addEventListener('hidden.bs.modal', function () {
    document.getElementById('userId').value = '';
    document.getElementById('userNama').value = '';
    document.getElementById('userEmail').value = '';
    document.getElementById('userRole').value = 'user';
    document.getElementById('userPassword').value = '';
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-plus me-2"></i>Tambah User';
    document.getElementById('passwordHelp').style.display = 'none';
});
</script>

<?php include '../includes/footer.php'; ?>
