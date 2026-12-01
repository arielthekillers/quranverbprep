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

$id     = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

if ($id <= 0) {
    header("Location: " . base_url("?page=daftar-masukan&msg=invalid"));
    exit;
}

if ($action === 'dibaca') {
    $stmt = $conn->prepare("UPDATE masukan SET status = 'dibaca' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: " . base_url("?page=daftar-masukan&msg=read"));
    exit;
}

if ($action === 'hapus') {
    $stmt = $conn->prepare("DELETE FROM masukan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: " . base_url("?page=daftar-masukan&msg=deleted"));
    exit;
}

header("Location: " . base_url("?page=daftar-masukan"));
exit;
