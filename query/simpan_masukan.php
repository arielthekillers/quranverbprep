<?php
include '../auth_check.php';
include '../config/koneksi.php';
include '../config/url_helper.php';

// Hanya proses jika POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();

    $nama    = trim($_POST['nama'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $pesan   = trim($_POST['pesan'] ?? '');
    $captcha = isset($_POST['captcha']) ? (int)$_POST['captcha'] : -1;

    // Pastikan session captcha tersedia
    $captcha_valid = isset($_SESSION['captcha_a'], $_SESSION['captcha_b'])
        && ($captcha === ((int)$_SESSION['captcha_a'] + (int)$_SESSION['captcha_b']));

    // Selalu buat captcha baru agar tidak bisa di-brute-force
    $_SESSION['captcha_a'] = rand(1, 9);
    $_SESSION['captcha_b'] = rand(1, 9);

    // Validasi minimal
    if ($nama === '' || $email === '' || $pesan === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: " . base_url("index.php?page=kirim-masukan&msg=empty"));
        exit;
    }

    // Validasi captcha
    if (!$captcha_valid) {
        header("Location: " . base_url("index.php?page=kirim-masukan&msg=captcha"));
        exit;
    }

    // Simpan ke database (prepared)
    $stmt = $conn->prepare("INSERT INTO masukan (nama, email, pesan, tanggal) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $nama, $email, $pesan);

    if ($stmt->execute()) {
        $msg = "success";
    } else {
        $msg = "error";
    }

    $stmt->close();

    // Redirect kembali ke halaman form
    header("Location: " . base_url("index.php?page=kirim-masukan&msg=$msg"));
    exit;
}
