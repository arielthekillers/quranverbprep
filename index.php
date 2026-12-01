<?php
include "auth_check.php";
include "config/koneksi.php";
include "config/url_helper.php";
include "config/quran_helper.php";

ensure_linguazuban_schema($conn);

$page = $_GET['page'] ?? 'home';
$loginError = '';

if ($page === 'logout') {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

if ($page === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';

    if ($u === '' || $p === '') {
        $loginError = 'Masukkan username & password.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $u);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $row = $res->fetch_assoc();
            if (password_verify($p, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['logged_in'] = 1;
                header("Location: index.php");
                exit;
            }
        }
        $loginError = 'Login gagal — periksa username/password.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Linguazuban — Kamus Kata Kerja Arab dalam Al-Qur'an</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Scheherazade+New:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Top Menu -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-quran sticky-top">
        <div class="container" style="max-width: 1180px;">
            <a class="navbar-brand" href="index.php">
                <span class="brand-badge"><i class="bi bi-book-half"></i></span>
                <span>
                    Linguazuban
                    <small class="d-none d-sm-block fw-normal text-white-50" style="font-size: 0.72rem;">Kamus Kata Kerja Al-Qur'an</small>
                </span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1 mt-2 mt-lg-0">

                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'home' ? 'active' : '' ?>" href="?page=home">
                            <i class="bi bi-house-door me-1"></i>Beranda
                        </a>
                    </li>
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $page === 'add' ? 'active' : '' ?>" href="?page=add">
                                <i class="bi bi-plus-circle me-1"></i>Tambah Kata
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $page === 'daftar-masukan' ? 'active' : '' ?>" href="?page=daftar-masukan">
                                <i class="bi bi-inbox me-1"></i>Daftar Masukan
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $page === 'kirim-masukan' ? 'active' : '' ?>" href="?page=kirim-masukan">
                                <i class="bi bi-envelope-heart me-1"></i>Kirim Masukan
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'tentang' ? 'active' : '' ?>" href="?page=tentang">
                            <i class="bi bi-person-badge me-1"></i>Tentang
                        </a>
                    </li>

                    <?php if (is_logged_in()): ?>
                        <li class="nav-item ms-lg-2 my-2 my-lg-0">
                            <span class="user-pill d-inline-flex align-items-center gap-1">
                                <i class="bi bi-person-check-fill text-warning"></i>
                                <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="?page=logout">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-outline-light btn-sm rounded-pill px-3 <?= $page === 'login' ? 'active' : '' ?>" href="?page=login">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-shell">
        <div class="content-surface">
        <?php
        if ($page == 'login') {
            include "pages/login.php";
        } elseif ($page == 'add' && is_logged_in()) {
            include "pages/add.php";
        } elseif ($page == 'edit' && is_logged_in()) {
            include "pages/edit.php";
        } elseif ($page == 'tentang') {
            include "pages/tentang.php";
        } elseif ($page == 'daftar-masukan' && is_logged_in()) {
            include "pages/daftar_masukan.php";
        } elseif ($page == 'kirim-masukan') {
            include "pages/kirim_masukan.php";
        } elseif ($page == 'detail') {
            include "pages/detail.php";
        } elseif ($page == 'kata-kerja-berpreposisi') {
            include "pages/berpreposisi.php";
        } elseif ($page == 'kata-kerja-tidak-berpreposisi') {
            include "pages/tidak_berpreposisi.php";
        } else {
            include "pages/home.php";
        }
        ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-quran text-center">
        <div class="container">
            <img class="mb-2" src="https://bloguna.com/wp-content/uploads/2025/05/Logo-UIN-Malang-Format-AI-CDR-PNG-SVG-PSD-EPS-768x552.png"
                alt="Logo UIN Malang">
            <p class="mb-1 fw-semibold">Linguazuban &bull; Kamus Kata Kerja Arab dalam Al-Qur’an</p>
            <p class="mb-1 small text-white-50">Supported by UIN Maulana Malik Ibrahim Malang – Jurusan Pendidikan Bahasa Arab</p>
            <p class="mb-0 small text-white-50">Created by Hasanuddin Tosimpak &bull; <a href="https://linguazuban.com" class="text-warning text-decoration-none">linguazuban.com</a></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>