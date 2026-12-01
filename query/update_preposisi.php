<?php
include '../auth_check.php';
include '../config/koneksi.php';
include '../config/url_helper.php';
include '../config/quran_helper.php';

require_login(base_url('?page=login'));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();

    $id             = (int) ($_POST['id'] ?? 0);
    $id_kata        = (int) ($_POST['id_kata'] ?? 0);
    $preposisi      = empty($_POST['preposisi']) ? null : trim($_POST['preposisi']);
    $arti_preposisi = trim($_POST['arti_preposisi'] ?? '');
    $surat          = (int) ($_POST['surat'] ?? 0);
    $ayat           = (int) ($_POST['ayat'] ?? 0);
    $contoh         = trim($_POST['contohKalimat'] ?? '');
    $arti_kalimat   = trim($_POST['arti_kalimat'] ?? '');

    if ($arti_preposisi === '' || $surat <= 0 || $ayat <= 0) {
        header("Location: " . base_url("?page=detail&id=$id_kata&msg=invalid"));
        exit;
    }

    if (!is_valid_surah_ayah($surat, $ayat)) {
        header("Location: " . base_url("?page=detail&id=$id_kata&msg=invalid_ayat"));
        exit;
    }

    // Perbarui cache teks ayat + terjemahan + audio sesuai surat & ayat terbaru
    $ayahData = fetch_ayah_from_api($surat, $ayat);
    $teksAyat = $ayahData['text'] !== '-' ? $ayahData['text'] : null;
    $terjemahAyat = $ayahData['translation'] !== '-' ? $ayahData['translation'] : null;
    $audioUrl = $ayahData['audio'] !== '' ? $ayahData['audio'] : null;

    $stmt = $conn->prepare("
        UPDATE preposisi
        SET preposisi = ?, arti_preposisi = ?, surat = ?, ayat = ?, contoh_kalimat = ?, arti_kalimat = ?,
            teks_ayat = ?, terjemahan_ayat = ?, audio_url = ?
        WHERE id = ?
    ");
    $stmt->bind_param("ssiisssssi", $preposisi, $arti_preposisi, $surat, $ayat, $contoh, $arti_kalimat, $teksAyat, $terjemahAyat, $audioUrl, $id);

    if ($stmt->execute()) {
        header("Location: " . base_url("?page=detail&id=$id_kata&msg=updated"));
        exit;
    } else {
        echo "Gagal update: " . htmlspecialchars($stmt->error);
    }

    $stmt->close();
    $conn->close();
}
