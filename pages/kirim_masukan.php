<?php
// Pastikan session dimulai sebelum captcha
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generate captcha jika belum ada
if (!isset($_SESSION['captcha_a']) || !isset($_SESSION['captcha_b'])) {
    $_SESSION['captcha_a'] = rand(1, 9);
    $_SESSION['captcha_b'] = rand(1, 9);
}
?>

<!-- ====================================== -->
<!--            TAMPILKAN ALERT             -->
<!-- ====================================== -->
<?php if (isset($_GET['msg'])): ?>
    <div class="alert 
        <?php
        if ($_GET['msg'] === 'success') echo 'alert-success';
        elseif ($_GET['msg'] === 'captcha') echo 'alert-warning';
        elseif ($_GET['msg'] === 'empty') echo 'alert-warning';
        else echo 'alert-danger';
        ?>">
        <?php
        switch ($_GET['msg']) {
            case 'success':
                echo "Terima kasih! Masukan Anda telah terkirim.";
                break;
            case 'captcha':
                echo "Jawaban captcha salah. Silakan coba lagi.";
                break;
            case 'empty':
                echo "Harap isi semua kolom.";
                break;
            default:
                echo "Terjadi kesalahan. Coba lagi.";
                break;
        }
        ?>
    </div>
<?php endif; ?>


<!-- ====================================== -->
<!--                FORM INPUT              -->
<!-- ====================================== -->
<div class="row justify-content-center py-2">
    <div class="col-lg-8">
        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
            <i class="bi bi-envelope-paper-heart fs-3 text-success"></i>
            <h2 class="fw-bold mb-0">Kirim Masukan</h2>
        </div>
        <p class="text-muted">
            Kami sangat menghargai setiap saran, kritik, atau masukan Anda untuk pengembangan aplikasi
            <strong>Linguazuban — Kamus Kata Kerja Arab dalam Al-Qur’an</strong>.
        </p>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-light mt-3">
            <form action="<?= base_url("query/simpan_masukan.php"); ?>" method="post">
                <?= csrf_field() ?>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama</label>
                        <input type="text" name="nama" class="form-control" placeholder="Nama lengkap" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pesan / Masukan</label>
                    <textarea name="pesan" class="form-control" rows="5" placeholder="Tuliskan saran atau masukan Anda..." required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Verifikasi Captcha:
                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-6 ms-1">
                            <?= $_SESSION['captcha_a'] . " + " . $_SESSION['captcha_b']; ?> = ?
                        </span>
                    </label>
                    <input type="number" name="captcha" class="form-control" style="max-width: 160px;" placeholder="Jawaban" required>
                </div>

                <button type="submit" class="btn btn-emerald rounded-pill px-4">
                    <i class="bi bi-send me-1"></i>Kirim Masukan
                </button>
            </form>
        </div>
    </div>
</div>