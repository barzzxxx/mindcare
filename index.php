<?php
session_start();
require_once 'includes/config.php';
$pageTitle = 'Beranda';
if (isLoggedIn()) {
    redirect(isAdmin() ? SITE_URL . '/admin/dashboard.php' : SITE_URL . '/user/dashboard.php');
}
include 'includes/header.php';
?>

<!-- HERO -->
<section class="hero-section">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="hero-badge">
                    <i class="bi bi-stars"></i> Berbasis Metode Certainty Factor
                </div>
                <h1 class="display-4 fw-bold mb-3" style="line-height:1.2">
                    Kenali Kondisi<br>
                    <span style="background: var(--gradient); -webkit-background-clip:text; -webkit-text-fill-color:transparent">
                        Kesehatan Mental
                    </span><br>
                    Anda
                </h1>
                <p class="lead text-white-50 mb-4">
                    Sistem pakar cerdas yang membantu mengidentifikasi tanda-tanda gangguan
                    kesehatan mental ringan menggunakan algoritma Certainty Factor.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?= SITE_URL ?>/register.php" class="btn btn-gradient btn-lg">
                        <i class="bi bi-rocket-takeoff me-2"></i>Mulai Konsultasi
                    </a>
                    <a href="#cara-kerja" class="btn btn-outline-light btn-lg rounded-pill">
                        <i class="bi bi-play-circle me-2"></i>Cara Kerja
                    </a>
                </div>

                <!-- Stats mini -->
                <div class="row mt-5 g-3">
                    <div class="col-auto">
                        <div class="text-white">
                            <span class="h3 fw-bold">5</span>
                            <span class="text-white-50 ms-1 small">Gangguan Mental</span>
                        </div>
                    </div>
                    <div class="col-auto px-3" style="border-left: 1px solid rgba(255,255,255,0.2)">
                        <div class="text-white">
                            <span class="h3 fw-bold">20</span>
                            <span class="text-white-50 ms-1 small">Gejala</span>
                        </div>
                    </div>
                    <div class="col-auto px-3" style="border-left: 1px solid rgba(255,255,255,0.2)">
                        <div class="text-white">
                            <span class="h3 fw-bold">CF</span>
                            <span class="text-white-50 ms-1 small">Metode</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <div style="font-size: 12rem; opacity: 0.15; line-height:1">🧠</div>
            </div>
        </div>
    </div>
</section>

<!-- GANGGUAN -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Gangguan Mental yang Dideteksi</h2>
            <p class="text-muted">Sistem dapat mengenali 5 jenis gangguan kesehatan mental ringan</p>
        </div>
        <div class="row g-4">
            <?php
            $penyakits = [
                ['icon' => '😤', 'nama' => 'Stres', 'desc' => 'Respons berlebihan terhadap tekanan dan tuntutan kehidupan sehari-hari', 'color' => '#f59e0b'],
                ['icon' => '😰', 'nama' => 'Kecemasan', 'desc' => 'Perasaan khawatir dan takut berlebihan yang sulit dikendalikan', 'color' => '#6366f1'],
                ['icon' => '😔', 'nama' => 'Depresi Ringan', 'desc' => 'Perasaan sedih berkepanjangan dan kehilangan minat pada aktivitas', 'color' => '#8b5cf6'],
                ['icon' => '🌙', 'nama' => 'Insomnia', 'desc' => 'Gangguan tidur yang mengganggu kualitas hidup dan aktivitas harian', 'color' => '#0ea5e9'],
                ['icon' => '🔥', 'nama' => 'Burnout', 'desc' => 'Kelelahan ekstrem akibat tekanan kerja atau tanggung jawab berkepanjangan', 'color' => '#ef4444'],
            ];
            foreach ($penyakits as $p): ?>
            <div class="col-md-4 col-lg">
                <div class="feature-card h-100">
                    <div class="feature-icon" style="background: <?= $p['color'] ?>22; font-size: 2rem; width: 64px; height: 64px;">
                        <?= $p['icon'] ?>
                    </div>
                    <h5 class="fw-bold mb-2"><?= $p['nama'] ?></h5>
                    <p class="text-muted small mb-0"><?= $p['desc'] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CARA KERJA -->
<section class="py-5 bg-light" id="cara-kerja">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Cara Kerja Sistem</h2>
            <p class="text-muted">3 langkah mudah untuk mengetahui kondisi kesehatan mental Anda</p>
        </div>
        <div class="row g-4 align-items-center">
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle fw-bold text-white fs-4"
                         style="width:72px;height:72px;background:linear-gradient(135deg,#6366f1,#8b5cf6)">1</div>
                    <h5 class="fw-bold">Pilih Gejala</h5>
                    <p class="text-muted">Centang gejala yang Anda rasakan saat ini dengan jujur</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle fw-bold text-white fs-4"
                         style="width:72px;height:72px;background:linear-gradient(135deg,#8b5cf6,#ec4899)">2</div>
                    <h5 class="fw-bold">Tentukan Keyakinan</h5>
                    <p class="text-muted">Atur tingkat keyakinan (CF User) untuk setiap gejala yang dipilih</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle fw-bold text-white fs-4"
                         style="width:72px;height:72px;background:linear-gradient(135deg,#ec4899,#f43f5e)">3</div>
                    <h5 class="fw-bold">Lihat Hasil</h5>
                    <p class="text-muted">Sistem menghitung CF dan menampilkan diagnosis beserta saran</p>
                </div>
            </div>
        </div>

        <!-- Formula Box -->
        <div class="row justify-content-center mt-3">
            <div class="col-lg-8">
                <div class="card border-0" style="background: linear-gradient(135deg, #0f172a, #1e1b4b); color: white;">
                    <div class="card-body p-4">
                        <h6 class="text-white-50 mb-3 text-uppercase small fw-bold"><i class="bi bi-calculator me-2"></i>Formula Certainty Factor</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-3 rounded-3" style="background: rgba(99,102,241,0.2);">
                                    <div class="small text-white-50 mb-1">CF Gejala</div>
                                    <code class="text-info fs-6">CF = CF<sub>user</sub> × CF<sub>pakar</sub></code>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-3" style="background: rgba(236,72,153,0.2);">
                                    <div class="small text-white-50 mb-1">Kombinasi CF</div>
                                    <code class="text-pink fs-6">CF<sub>combine</sub> = CF1 + CF2 × (1 - CF1)</code>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5" style="background: linear-gradient(135deg, #6366f1, #8b5cf6, #ec4899);">
    <div class="container text-center">
        <h2 class="fw-bold text-white mb-3">Siap Memulai Konsultasi?</h2>
        <p class="text-white mb-4 opacity-80">Daftar gratis dan mulai kenali kondisi kesehatan mental Anda sekarang</p>
        <a href="<?= SITE_URL ?>/register.php" class="btn btn-light btn-lg rounded-pill px-4 fw-bold">
            <i class="bi bi-person-plus me-2"></i>Daftar Sekarang — Gratis
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
