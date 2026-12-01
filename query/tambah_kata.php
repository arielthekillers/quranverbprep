<?php
include '../auth_check.php';
include '../config/koneksi.php';
include '../config/url_helper.php';
include '../config/quran_helper.php';

require_login(site_url('?page=login'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();

    $kata      = trim($_POST['kata'] ?? '');
    $arti      = trim($_POST['arti'] ?? '');
    $akar_kata = trim($_POST['akar_kata'] ?? '') ?: null;
    $wazan     = trim($_POST['wazan'] ?? '') ?: null;
    $madhi     = trim($_POST['madhi'] ?? '') ?: null;
    $mudhari   = trim($_POST['mudhari'] ?? '') ?: null;
    $mashdar   = trim($_POST['mashdar'] ?? '') ?: null;

    if ($kata === "" || $arti === "") {
        header("Location: " . site_url("?page=add&msg=empty"));
        exit;
    }

    $kata_plain = normalisasi_arab($kata);
    $huruf_awal_raw = mb_substr($kata, 0, 1, 'UTF-8');
    $huruf_awal = normalisasi_huruf_awal($huruf_awal_raw);

    // Cek apakah kata sudah ada
    $check = $conn->prepare("SELECT id FROM verbs WHERE kata = ?");
    $check->bind_param("s", $kata);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->bind_result($existing_id);
        $check->fetch();
        $check->close();

        header("Location: " . site_url("?page=detail&id=$existing_id&msg=exists"));
        exit;
    }
    $check->close();

    $stmt = $conn->prepare("
        INSERT INTO verbs (kata, kata_plain, huruf_awal, arti, akar_kata, wazan, madhi, mudhari, mashdar)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssssssss", $kata, $kata_plain, $huruf_awal, $arti, $akar_kata, $wazan, $madhi, $mudhari, $mashdar);

    if ($stmt->execute()) {
        $last_id = $conn->insert_id;
        header("Location: " . site_url("?page=detail&id=$last_id&msg=added"));
        exit;
    } else {
        echo "<div class='container mt-4'><div class='alert alert-danger'>❌ Gagal menyimpan data: " . htmlspecialchars($stmt->error) . "</div></div>";
    }

    $stmt->close();
    $conn->close();
}
