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

if (!isset($_POST['id']) || !isset($_POST['id_kata'])) {
    die("Invalid request.");
}

$id = (int) $_POST['id'];            // id preposisi
$id_kata = (int) $_POST['id_kata'];  // id kata induk (untuk redirect)

// 1. Cek apakah preposisi ada
$check = $conn->prepare("SELECT id FROM preposisi WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    $check->close();
    header("Location: " . base_url("?page=detail&id=$id_kata&msg=notfound"));
    exit;
}
$check->close();

// 2. Hapus preposisi
$delete = $conn->prepare("DELETE FROM preposisi WHERE id = ?");
$delete->bind_param("i", $id);

if ($delete->execute()) {
    $delete->close();
    header("Location: " . base_url("?page=detail&id=$id_kata&msg=deleted"));
    exit;
} else {
    echo "Gagal menghapus data: " . $delete->error;
}

$delete->close();
$conn->close();
