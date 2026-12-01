<?php
include '../auth_check.php';
include '../config/koneksi.php';
include '../config/quran_helper.php';

$mode          = ($_GET['mode'] ?? 'berpreposisi') === 'tidak_berpreposisi' ? 'tidak_berpreposisi' : 'berpreposisi';
$isBerprep     = ($mode === 'berpreposisi');
$selectedSurah = !empty($_GET['surah']) ? (int)$_GET['surah'] : 0;
$selectedHuruf = trim($_GET['huruf'] ?? '');
$selectedPrep  = $isBerprep ? trim($_GET['prep'] ?? '') : '';
$keyword       = trim($_GET['q'] ?? '');

$where  = [];
$params = [];
$types  = "";

if ($selectedSurah > 0) {
    $where[]  = "p.surat = ?";
    $params[] = $selectedSurah;
    $types   .= "i";
}
if ($selectedHuruf !== '') {
    $where[]  = "v.huruf_awal = ?";
    $params[] = $selectedHuruf;
    $types   .= "s";
}
if ($isBerprep && $selectedPrep !== '') {
    $where[]  = "p.preposisi = ?";
    $params[] = $selectedPrep;
    $types   .= "s";
}
if ($keyword !== '') {
    $where[]   = "(v.kata LIKE ? OR v.kata_plain LIKE ? OR v.arti LIKE ?)";
    $likeRaw   = "%" . $keyword . "%";
    $likePlain = "%" . normalisasi_arab($keyword) . "%";
    $params[]  = $likeRaw;
    $params[]  = $likePlain;
    $params[]  = $likeRaw;
    $types    .= "sss";
}

$where[] = $isBerprep ? "p.preposisi IS NOT NULL" : "p.preposisi IS NULL";
$whereClause = "WHERE " . implode(" AND ", $where);

$sql = "
    SELECT v.kata, v.arti, v.akar_kata, v.wazan, p.preposisi, p.arti_preposisi,
           s.nomor_surah, s.surah_latin, s.surah_arab, p.ayat, p.contoh_kalimat, p.arti_kalimat
    FROM verbs v
    JOIN preposisi p ON v.id = p.id_kata
    LEFT JOIN master_surah s ON p.surat = s.nomor_surah
    $whereClause
    ORDER BY v.kata ASC, s.nomor_surah ASC, p.ayat ASC
";

$stmt = $conn->prepare($sql);
if ($types !== "") {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$res = $stmt->get_result();

$filename = "linguazuban_" . $mode . "_" . date('Ymd_His') . ".csv";
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$out = fopen('php://output', 'w');
// UTF-8 BOM agar Excel membaca huruf Arab dengan benar
fwrite($out, "\xEF\xBB\xBF");

fputcsv($out, [
    'Kata Kerja', 'Arti Kata', 'Akar Kata', 'Wazan',
    'Preposisi', 'Arti Setelah Preposisi', 'No. Surah', 'Surah (Latin)', 'Surah (Arab)', 'Ayat',
    'Contoh Kalimat', 'Arti Kalimat'
]);

while ($r = $res->fetch_assoc()) {
    fputcsv($out, [
        $r['kata'],
        $r['arti'],
        $r['akar_kata'] ?? '',
        $r['wazan'] ?? '',
        $r['preposisi'] ?? '',
        $r['arti_preposisi'] ?? '',
        $r['nomor_surah'],
        $r['surah_latin'] ?? '',
        $r['surah_arab'] ?? '',
        $r['ayat'],
        $r['contoh_kalimat'] ?? '',
        $r['arti_kalimat'] ?? '',
    ]);
}

fclose($out);
$stmt->close();
$conn->close();
