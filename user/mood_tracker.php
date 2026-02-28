<?php
session_start();
require_once '../includes/config.php';
requireLogin();

$db = getDB();
$userId = $_SESSION['user_id'];

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = $_POST['tanggal'];
    $mood_level = (int)$_POST['mood_level'];
    $catatan = trim($_POST['catatan']) ?: null;
    $aktivitas = trim($_POST['aktivitas']) ?: null;
    
    // Insert or update
    $stmt = $db->prepare("
        INSERT INTO mood_tracker (user_id, tanggal, mood_level, catatan, aktivitas)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE 
            mood_level = VALUES(mood_level),
            catatan = VALUES(catatan),
            aktivitas = VALUES(aktivitas)
    ");
    
    if ($stmt->execute([$userId, $tanggal, $mood_level, $catatan, $aktivitas])) {
        setFlash('success', 'Mood berhasil dicatat! 🎉');
        redirect(SITE_URL . '/user/mood_tracker.php');
    }
}

// Ambil data mood 30 hari terakhir
$moods = $db->prepare("
    SELECT * FROM mood_tracker 
    WHERE user_id = ? 
    ORDER BY tanggal DESC 
    LIMIT 30
");
$moods->execute([$userId]);
$moodList = $moods->fetchAll();

// Data untuk grafik (30 hari terakhir)
$chartData = $db->prepare("
    SELECT DATE_FORMAT(tanggal, '%d %b') as label, mood_level
    FROM mood_tracker
    WHERE user_id = ?
    ORDER BY tanggal ASC
    LIMIT 30
");
$chartData->execute([$userId]);
$chartMoods = $chartData->fetchAll();

// Statistik
$stats = $db->prepare("
    SELECT 
        AVG(mood_level) as avg_mood,
        MAX(mood_level) as max_mood,
        MIN(mood_level) as min_mood,
        COUNT(*) as total_entries
    FROM mood_tracker
    WHERE user_id = ?
");
$stats->execute([$userId]);
$statistics = $stats->fetch();

// Mood hari ini
$today = date('Y-m-d');
$todayMood = $db->prepare("SELECT * FROM mood_tracker WHERE user_id = ? AND tanggal = ?");
$todayMood->execute([$userId, $today]);
$moodToday = $todayMood->fetch();

$pageTitle = 'Mood Tracker';
include '../includes/header.php';
?>

<div class="container py-4 fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1"><i class="bi bi-emoji-smile me-2 text-primary"></i>Mood Tracker</h4>
            <p class="text-muted small mb-0">Catat perasaan Anda setiap hari</p>
        </div>
        <a href="<?= SITE_URL ?>/user/dashboard.php" class="btn btn-outline-secondary rounded-pill">
            <i class="bi bi-house me-1"></i>Dashboard
        </a>
    </div>

    <?php if ($flash = getFlash()): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= sanitize($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Form Input Mood -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header">
                    <i class="bi bi-pencil-square me-2 text-primary"></i>
                    <?= $moodToday ? 'Edit Mood Hari Ini' : 'Catat Mood Hari Ini' ?>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="tanggal" value="<?= $today ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-500">Bagaimana perasaan Anda hari ini?</label>
                            <div class="text-center mb-3">
                                <div id="moodEmoji" style="font-size: 4rem;">😊</div>
                                <div id="moodLabel" class="fw-bold text-primary fs-5">Baik</div>
                            </div>
                            <input type="range" class="form-range" name="mood_level" id="moodSlider" 
                                   min="1" max="10" value="<?= $moodToday['mood_level'] ?? 7 ?>" step="1">
                            <div class="d-flex justify-content-between small text-muted">
                                <span>😢 Buruk</span>
                                <span>😊 Baik</span>
                                <span>🤩 Luar Biasa</span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-500">Aktivitas Hari Ini</label>
                            <input type="text" name="aktivitas" class="form-control" 
                                   value="<?= sanitize($moodToday['aktivitas'] ?? '') ?>"
                                   placeholder="Olahraga, kerja, nonton film, dll">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-500">Catatan (Opsional)</label>
                            <textarea name="catatan" class="form-control" rows="3" 
                                      placeholder="Apa yang membuat Anda merasa seperti ini?"><?= sanitize($moodToday['catatan'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle me-1"></i>
                            <?= $moodToday ? 'Update Mood' : 'Simpan Mood' ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Grafik & Riwayat -->
        <div class="col-lg-8">
            <!-- Statistik -->
            <?php if ($statistics['total_entries'] > 0): ?>
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="stat-card purple p-3 text-center">
                        <div class="fw-bold fs-3"><?= round($statistics['avg_mood'], 1) ?></div>
                        <div class="opacity-75 small">Rata-rata</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card teal p-3 text-center">
                        <div class="fw-bold fs-3"><?= $statistics['max_mood'] ?></div>
                        <div class="opacity-75 small">Tertinggi</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card pink p-3 text-center">
                        <div class="fw-bold fs-3"><?= $statistics['min_mood'] ?></div>
                        <div class="opacity-75 small">Terendah</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card orange p-3 text-center">
                        <div class="fw-bold fs-3"><?= $statistics['total_entries'] ?></div>
                        <div class="opacity-75 small">Hari Tercatat</div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Grafik Mood -->
            <?php if (!empty($chartMoods)): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-graph-up me-2 text-primary"></i>Grafik Mood 30 Hari Terakhir
                </div>
                <div class="card-body">
                    <canvas id="moodChart" style="max-height: 300px;"></canvas>
                </div>
            </div>

            <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
            <script>
            const moodLabels = <?= json_encode(array_column($chartMoods, 'label')) ?>;
            const moodValues = <?= json_encode(array_column($chartMoods, 'mood_level')) ?>;

            const ctx = document.getElementById('moodChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: moodLabels,
                    datasets: [{
                        label: 'Mood Level',
                        data: moodValues,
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
                        pointBackgroundColor: function(context) {
                            const value = context.parsed.y;
                            if (value >= 8) return 'rgb(34, 197, 94)';
                            if (value >= 6) return 'rgb(59, 130, 246)';
                            if (value >= 4) return 'rgb(251, 146, 60)';
                            return 'rgb(239, 68, 68)';
                        },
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
                                    const value = context.parsed.y;
                                    let emoji = '';
                                    if (value >= 9) emoji = '🤩';
                                    else if (value >= 7) emoji = '😊';
                                    else if (value >= 5) emoji = '😐';
                                    else if (value >= 3) emoji = '😔';
                                    else emoji = '😢';
                                    return emoji + ' Mood: ' + value + '/10';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 10,
                            ticks: { stepSize: 1 }
                        }
                    }
                }
            });
            </script>
            <?php endif; ?>

            <!-- Riwayat Mood -->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-calendar3 me-2 text-primary"></i>Riwayat Mood
                </div>
                <div class="card-body p-0">
                    <?php if (empty($moodList)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-emoji-neutral fs-1 d-block mb-2 opacity-50"></i>
                        Belum ada catatan mood.<br>
                        <small>Mulai catat mood Anda hari ini!</small>
                    </div>
                    <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($moodList as $m): 
                            $emoji = '';
                            if ($m['mood_level'] >= 9) $emoji = '🤩';
                            elseif ($m['mood_level'] >= 7) $emoji = '😊';
                            elseif ($m['mood_level'] >= 5) $emoji = '😐';
                            elseif ($m['mood_level'] >= 3) $emoji = '😔';
                            else $emoji = '😢';
                        ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="d-flex align-items-center">
                                    <div style="font-size: 2rem" class="me-3"><?= $emoji ?></div>
                                    <div>
                                        <div class="fw-500"><?= date('d M Y', strtotime($m['tanggal'])) ?></div>
                                        <div class="small text-muted">Mood: <?= $m['mood_level'] ?>/10</div>
                                        <?php if ($m['aktivitas']): ?>
                                        <div class="small"><span class="badge bg-light text-dark border mt-1"><?= sanitize($m['aktivitas']) ?></span></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php if ($m['catatan']): ?>
                            <div class="mt-2 small text-muted" style="padding-left: 3.5rem">
                                <i class="bi bi-chat-quote me-1"></i><?= sanitize($m['catatan']) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Mood slider interactivity
const slider = document.getElementById('moodSlider');
const emoji = document.getElementById('moodEmoji');
const label = document.getElementById('moodLabel');

const moodData = {
    1: { emoji: '😢', label: 'Sangat Buruk', color: '#ef4444' },
    2: { emoji: '😔', label: 'Buruk', color: '#f97316' },
    3: { emoji: '😕', label: 'Kurang Baik', color: '#f59e0b' },
    4: { emoji: '😐', label: 'Biasa Saja', color: '#eab308' },
    5: { emoji: '😶', label: 'Netral', color: '#84cc16' },
    6: { emoji: '🙂', label: 'Lumayan', color: '#22c55e' },
    7: { emoji: '😊', label: 'Baik', color: '#10b981' },
    8: { emoji: '😄', label: 'Sangat Baik', color: '#06b6d4' },
    9: { emoji: '😁', label: 'Luar Biasa', color: '#3b82f6' },
    10: { emoji: '🤩', label: 'Sempurna!', color: '#6366f1' }
};

function updateMood() {
    const value = slider.value;
    const data = moodData[value];
    emoji.textContent = data.emoji;
    label.textContent = data.label;
    label.style.color = data.color;
}

slider.addEventListener('input', updateMood);
updateMood(); // Initial
</script>

<?php include '../includes/footer.php'; ?>
