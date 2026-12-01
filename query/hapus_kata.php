<?php
include '../auth_check.php';
include '../config/koneksi.php';
include '../config/url_helper.php';

require_login(base_url('?page=login'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die("Method not allowed.");
}

require_valid_csrf();

if (!isset($_POST['id'])) {
    die("Invalid request.");
}

$id_kata = (int) $_POST['id'];   // id kata utama

// 1. Pastikan kata ada
$check = $conn->prepare("SELECT id FROM verbs WHERE id = ?");
$check->bind_param("i", $id_kata);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    $check->close();
    header("Location: " . base_url("?page=home&msg=notfound"));
    exit;
}
$check->close();

// 2. Hapus preposisi terkait
$delPrep = $conn->prepare("DELETE FROM preposisi WHERE id_kata = ?");
$delPrep->bind_param("i", $id_kata);
$delPrep->execute();
$delPrep->close();

// 3. Hapus kata utama
$deleteKata = $conn->prepare("DELETE FROM verbs WHERE id = ?");
$deleteKata->bind_param("i", $id_kata);

if ($deleteKata->execute()) {
    $deleteKata->close();
    header("Location: " . base_url("?page=home&msg=deleted"));
    exit;
} else {
    echo "Gagal menghapus kata: " . $deleteKata->error;
}

$deleteKata->close();
$conn->close();
