<?php
include '../auth_check.php';
include '../config/koneksi.php';
include '../config/url_helper.php';
include '../config/quran_helper.php';

require_login(site_url('?page=login'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();

    $id        = (int) ($_POST['id'] ?? 0);
    $kata      = trim($_POST['kata'] ?? '');
    $arti      = trim($_POST['arti'] ?? '');
    $akar_kata = trim($_POST['akar_kata'] ?? '') ?: null;
    $wazan     = trim($_POST['wazan'] ?? '') ?: null;
    $madhi     = trim($_POST['madhi'] ?? '') ?: null;
    $mudhari   = trim($_POST['mudhari'] ?? '') ?: null;
    $mashdar   = trim($_POST['mashdar'] ?? '') ?: null;

    if ($kata === "" || $arti === "") {
        header("Location: " . site_url("?page=edit&id=$id&msg=empty"));
        exit;
    }

    $kata_plain = normalisasi_arab($kata);
    $huruf_raw  = mb_substr($kata, 0, 1, 'UTF-8');
    $huruf_awal = normalisasi_huruf_awal($huruf_raw);

    $stmt = $conn->prepare("
        UPDATE verbs
        SET kata = ?, kata_plain = ?, huruf_awal = ?, arti = ?, akar_kata = ?, wazan = ?, madhi = ?, mudhari = ?, mashdar = ?
        WHERE id = ?
    ");
    $stmt->bind_param("sssssssssi", $kata, $kata_plain, $huruf_awal, $arti, $akar_kata, $wazan, $madhi, $mudhari, $mashdar, $id);

    if ($stmt->execute()) {
        header("Location: " . site_url("?page=detail&id=$id&msg=updated"));
        exit;
    } else {
        echo "<div class='container mt-4'><div class='alert alert-danger'>❌ Gagal mengupdate data: " . htmlspecialchars($stmt->error) . "</div></div>";
    }

    $stmt->close();
    $conn->close();
}
