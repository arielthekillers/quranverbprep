<?php
$stats = [
    'total_kata' => 0,
    'berpreposisi' => 0,
    'tak_berpreposisi' => 0,
    'total_ayat' => 0,
];
if ($resStat = $conn->query("SELECT COUNT(*) FROM verbs")) {
    $stats['total_kata'] = (int)$resStat->fetch_row()[0];
}
if ($resStat = $conn->query("SELECT COUNT(*) FROM preposisi")) {
    $stats['total_ayat'] = (int)$resStat->fetch_row()[0];
}
if ($resStat = $conn->query("SELECT COUNT(DISTINCT id_kata) FROM preposisi WHERE preposisi IS NOT NULL")) {
    $stats['berpreposisi'] = (int)$resStat->fetch_row()[0];
}
if ($resStat = $conn->query("SELECT COUNT(DISTINCT id_kata) FROM preposisi WHERE preposisi IS NULL")) {
    $stats['tak_berpreposisi'] = (int)$resStat->fetch_row()[0];
}
?>
<div class="container-fluid px-0">
    <?php if (($_GET['msg'] ?? '') === 'deleted'): ?>
        <div class="alert alert-success rounded-3"><i class="bi bi-check-circle me-2"></i>Kata kerja berhasil dihapus.</div>
    <?php elseif (($_GET['msg'] ?? '') === 'notfound'): ?>
        <div class="alert alert-warning rounded-3"><i class="bi bi-exclamation-triangle me-2"></i>Data kata kerja tidak ditemukan.</div>
    <?php endif; ?>

    <!-- Hero Section -->
    <div class="hero-banner text-center mb-4">
        <div class="arabic-hero mb-2" dir="rtl" lang="ar">مُعْجَمُ الأَفْعَالِ القُرْآنِيَّةِ</div>
        <h1 class="fw-bold mb-2">Linguazuban</h1>
        <p class="fs-5 text-warning mb-3 fw-medium">Kamus Kata Kerja Arab dalam Al-Qur’an</p>
        <p class="lead mx-auto mb-4 text-white-50" style="max-width: 720px; font-size: 1.05rem;">
            Telusuri daftar <em>fi’il</em> (kata kerja) yang <strong>berpreposisi</strong> maupun
            <strong>tanpa preposisi</strong>, lengkap dengan perubahan makna serta contoh ayat Al-Qur’an
            secara kontekstual, analitis, dan terstruktur.
        </p>

        <!-- Quick Search Bar -->
        <form method="get" class="mx-auto mb-4" style="max-width: 660px;">
            <div class="input-group input-group-lg shadow-sm">
                <select name="page" class="form-select bg-light fw-semibold" style="max-width: 210px; font-size: 0.92rem;">
                    <option value="kata-kerja-berpreposisi">Berpreposisi</option>
                    <option value="kata-kerja-tidak-berpreposisi">Tak Berpreposisi</option>
                </select>
                <input type="text" name="q" class="form-control" placeholder="Cari kata Arab (tanpa/dengan harakat) atau arti..." required>
                <button class="btn btn-warning fw-semibold px-4" type="submit">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
            </div>
        </form>

        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="?page=kata-kerja-berpreposisi" class="btn btn-outline-light rounded-pill px-4 py-2">
                <i class="bi bi-bookmark-check me-1"></i> Kata Kerja Berpreposisi
            </a>
            <a href="?page=kata-kerja-tidak-berpreposisi" class="btn btn-outline-light rounded-pill px-4 py-2">
                <i class="bi bi-book me-1"></i> Tak Berpreposisi
            </a>
        </div>
    </div>

    <!-- Statistik Koleksi -->
    <div class="row g-3 mb-5 text-center">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 border bg-light h-100">
                <div class="fs-3 fw-bold text-success"><?= $stats['total_kata'] ?></div>
                <div class="small text-muted fw-medium">Total Kata Kerja</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 border bg-light h-100">
                <div class="fs-3 fw-bold text-success"><?= $stats['berpreposisi'] ?></div>
                <div class="small text-muted fw-medium">Kata Berpreposisi</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 border bg-light h-100">
                <div class="fs-3 fw-bold text-success"><?= $stats['tak_berpreposisi'] ?></div>
                <div class="small text-muted fw-medium">Tak Berpreposisi</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-4 border bg-light h-100">
                <div class="fs-3 fw-bold text-success"><?= $stats['total_ayat'] ?></div>
                <div class="small text-muted fw-medium">Referensi Ayat</div>
            </div>
        </div>
    </div>

    <!-- Menu Kategori -->
    <div class="row g-4 justify-content-center mb-5">
        <div class="col-md-6">
            <a href="?page=kata-kerja-berpreposisi" class="text-decoration-none text-dark">
                <div class="category-card">
                    <div class="icon-circle">
                        <i class="bi bi-bookmark-check"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Kata Kerja Berpreposisi</h4>
                    <p class="text-muted mb-3">
                        Eksplorasi kata kerja Arab yang berpasangan dengan huruf jar/preposisi beserta pergeseran maknanya dalam ayat.
                    </p>
                    <span class="btn btn-sm btn-outline-success rounded-pill px-3 mt-auto">
                        Mulai Telusuri <i class="bi bi-arrow-right ms-1"></i>
                    </span>
                </div>
            </a>
        </div>

        <div class="col-md-6">
            <a href="?page=kata-kerja-tidak-berpreposisi" class="text-decoration-none text-dark">
                <div class="category-card">
                    <div class="icon-circle">
                        <i class="bi bi-book"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Kata Kerja Tak Berpreposisi</h4>
                    <p class="text-muted mb-3">
                        Pelajari kata kerja yang berdiri sendiri tanpa preposisi beserta surah dan ayat kemunculannya di Al-Qur’an.
                    </p>
                    <span class="btn btn-sm btn-outline-success rounded-pill px-3 mt-auto">
                        Mulai Telusuri <i class="bi bi-arrow-right ms-1"></i>
                    </span>
                </div>
            </a>
        </div>
    </div>

    <!-- Fitur Unggulan -->
    <div class="mb-5">
        <h5 class="fw-bold text-center mb-4">Fitur Pencarian Tersedia</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="feature-card d-flex align-items-start gap-3">
                    <i class="bi bi-journal-bookmark-fill fs-3 text-success"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Filter Surah & Preposisi</h6>
                        <p class="small text-muted mb-0">Filter daftar kata kerja berdasarkan surah atau pasangan huruf jar tertentu.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card d-flex align-items-start gap-3">
                    <i class="bi bi-sort-alpha-down fs-3 text-success"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Indeks Huruf Awal</h6>
                        <p class="small text-muted mb-0">Telusuri kata kerja secara cepat melalui indeks huruf hijaiyah.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card d-flex align-items-start gap-3">
                    <i class="bi bi-search fs-3 text-success"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Cari Tanpa Harakat</h6>
                        <p class="small text-muted mb-0">Cari kata Arab dengan atau tanpa harakat, maupun melalui arti Indonesia.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Masukan -->
    <div class="p-4 rounded-4 border bg-light text-center">
        <h5 class="fw-bold mb-2">Punya Saran atau Koreksi?</h5>
        <p class="text-muted mx-auto mb-3" style="max-width: 680px;">
            Kami sangat terbuka terhadap masukan konstruktif terkait pengembangan fitur, tampilan, maupun penyempurnaan konten kata kerja dan contoh ayat.
        </p>
        <a href="?page=kirim-masukan" class="btn btn-emerald rounded-pill px-4 py-2">
            <i class="bi bi-envelope-paper-heart me-1"></i> Kirim Masukan
        </a>
    </div>
</div>
