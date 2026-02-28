<?php
session_start();
require_once '../includes/config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) die('Invalid');

$db = getDB();

$stmt = $db->prepare("
    SELECT k.*, u.nama as user_nama, u.email as user_email, p.nama as penyakit_nama, p.saran
    FROM konsultasi k
    JOIN users u ON k.user_id = u.id
    LEFT JOIN penyakit p ON k.hasil_penyakit_id = p.id
    WHERE k.id = ?
");
$stmt->execute([$id]);
$k = $stmt->fetch();

if (!$k) die('Not found');

$detail = $db->prepare("
    SELECT kd.cf_user, g.kode, g.nama,
           cf.cf_value as cf_pakar,
           (kd.cf_user * COALESCE(cf.cf_value, 0)) as cf_gejala
    FROM konsultasi_detail kd
    JOIN gejala g ON kd.gejala_id = g.id
    LEFT JOIN cf_pakar cf ON cf.gejala_id = kd.gejala_id AND cf.penyakit_id = ?
    WHERE kd.konsultasi_id = ?
    ORDER BY g.kode
");
$detail->execute([$k['hasil_penyakit_id'], $id]);
$details = $detail->fetchAll();

$interp = interpretasiCF($k['cf_hasil']);
?>
<div>
    <div class="row g-2 mb-3">
        <div class="col-6">
            <div class="p-2 rounded-3 bg-light"><small class="text-muted d-block">Kode</small><code class="text-primary"><?= sanitize($k['kode_konsultasi']) ?></code></div>
        </div>
        <div class="col-6">
            <div class="p-2 rounded-3 bg-light"><small class="text-muted d-block">Tanggal</small><span class="small"><?= date('d M Y H:i', strtotime($k['tanggal'])) ?></span></div>
        </div>
        <div class="col-6">
            <div class="p-2 rounded-3 bg-light"><small class="text-muted d-block">Pengguna</small><span class="fw-500"><?= sanitize($k['user_nama']) ?></span></div>
        </div>
        <div class="col-6">
            <div class="p-2 rounded-3 bg-light"><small class="text-muted d-block">Email</small><span class="small text-muted"><?= sanitize($k['user_email']) ?></span></div>
        </div>
    </div>

    <div class="p-3 rounded-3 mb-3 text-center" style="background: linear-gradient(135deg, #0f172a, #1e1b4b);">
        <div class="text-white fw-bold fs-5"><?= $k['penyakit_nama'] ? sanitize($k['penyakit_nama']) : 'Tidak Terdeteksi' ?></div>
        <span class="badge bg-<?= $interp['color'] ?> mt-1">
            <?= $interp['icon'] ?> CF: <?= $k['cf_hasil'] ? round($k['cf_hasil'], 4) . ' (' . round($k['cf_hasil']*100,1) . '%)' : '-' ?>
        </span>
    </div>

    <h6 class="fw-bold mb-2"><i class="bi bi-list-check me-1"></i>Gejala yang Dilaporkan</h6>
    <div class="table-responsive">
        <table class="table table-sm table-bordered">
            <thead class="table-light">
                <tr><th>Kode</th><th>Gejala</th><th class="text-center">CF User</th><th class="text-center">CF Pakar</th><th class="text-center">CF Gejala</th></tr>
            </thead>
            <tbody>
                <?php foreach ($details as $d): ?>
                <tr>
                    <td><span class="badge bg-info text-dark"><?= sanitize($d['kode']) ?></span></td>
                    <td class="small"><?= sanitize($d['nama']) ?></td>
                    <td class="text-center"><code><?= number_format($d['cf_user'], 1) ?></code></td>
                    <td class="text-center"><?= $d['cf_pakar'] ? '<code>'.number_format($d['cf_pakar'], 1).'</code>' : '<span class="text-muted">—</span>' ?></td>
                    <td class="text-center"><code class="text-primary"><?= $d['cf_gejala'] ? number_format($d['cf_gejala'], 2) : '—' ?></code></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($k['kesimpulan']): ?>
    <div class="alert alert-info small mb-0 mt-2">
        <strong>Kesimpulan:</strong> <?= sanitize($k['kesimpulan']) ?>
    </div>
    <?php endif; ?>
</div>
