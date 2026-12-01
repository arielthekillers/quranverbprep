<?php
$isBerpreposisi = ($searchMode ?? 'berpreposisi') === 'berpreposisi';
$pageSlug = $isBerpreposisi ? 'kata-kerja-berpreposisi' : 'kata-kerja-tidak-berpreposisi';

$selectedSurah = !empty($_GET['surah']) ? (int)$_GET['surah'] : 0;
$selectedHuruf = trim($_GET['huruf'] ?? '');
$selectedPrep  = $isBerpreposisi ? trim($_GET['prep'] ?? '') : '';
$keyword       = trim($_GET['q'] ?? '');
$hal           = max(1, (int)($_GET['hal'] ?? 1));
$perPage       = 20;
$offset        = ($hal - 1) * $perPage;

// Dropdown daftar surah
$surahOptions = "";
$resSurah = $conn->query("SELECT nomor_surah, surah_arab, surah_latin FROM master_surah ORDER BY nomor_surah ASC");
while ($row = $resSurah->fetch_assoc()) {
    $surahNum = (int)$row['nomor_surah'];
    $sel = ($selectedSurah === $surahNum) ? "selected" : "";
    $surahLatin = htmlspecialchars($row['surah_latin'], ENT_QUOTES, 'UTF-8');
    $surahArab  = htmlspecialchars($row['surah_arab'], ENT_QUOTES, 'UTF-8');
    $surahOptions .= "<option value='{$surahNum}' $sel>{$surahNum}. {$surahLatin} ({$surahArab})</option>";
}

// Dropdown daftar preposisi (khusus mode berpreposisi)
$prepOptions = "";
if ($isBerpreposisi) {
    $resPrepList = $conn->query("SELECT DISTINCT preposisi FROM preposisi WHERE preposisi IS NOT NULL AND preposisi != '' ORDER BY preposisi ASC");
    while ($pRow = $resPrepList->fetch_assoc()) {
        $pVal = $pRow['preposisi'];
        $sel = ($selectedPrep === $pVal) ? "selected" : "";
        $pEsc = htmlspecialchars($pVal, ENT_QUOTES, 'UTF-8');
        $prepOptions .= "<option value='{$pEsc}' $sel>{$pEsc}</option>";
    }
}

$hasFilter = ($selectedSurah > 0 || $selectedHuruf !== '' || $selectedPrep !== '' || $keyword !== '');
?>

<div class="container-fluid px-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom gap-2">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi <?= $isBerpreposisi ? 'bi-bookmark-check' : 'bi-book' ?> text-success me-2"></i>
                <?= $isBerpreposisi ? 'Kata Kerja Berpreposisi' : 'Kata Kerja Tidak Berpreposisi' ?>
            </h2>
            <p class="text-muted mb-0">
                <?= $isBerpreposisi
                    ? 'Telusuri kata kerja Al-Qur’an beserta pasangan preposisi dan pergeseran maknanya.'
                    : 'Telusuri kata kerja Al-Qur’an yang berdiri sendiri tanpa preposisi.' ?>
            </p>
        </div>
        <div class="d-flex gap-2">
            <?php if ($hasFilter): ?>
                <a href="?page=<?= $pageSlug ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filter
                </a>
            <?php endif; ?>
            <a href="?page=<?= $isBerpreposisi ? 'kata-kerja-tidak-berpreposisi' : 'kata-kerja-berpreposisi' ?>" class="btn btn-outline-success btn-sm rounded-pill px-3">
                <?= $isBerpreposisi ? 'Lihat Tak Berpreposisi' : 'Lihat Berpreposisi' ?> <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <!-- Form Filter Gabungan: Surah, Preposisi, & Keyword -->
    <form method="get" class="filter-card mb-3">
        <input type="hidden" name="page" value="<?= $pageSlug ?>">
        <?php if ($selectedHuruf !== ''): ?>
            <input type="hidden" name="huruf" value="<?= htmlspecialchars($selectedHuruf, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>

        <div class="row g-3 align-items-end">
            <div class="<?= $isBerpreposisi ? 'col-md-4' : 'col-md-5' ?>">
                <label class="form-label small fw-bold text-muted mb-1">
                    <i class="bi bi-journal-bookmark text-success me-1"></i>Filter Surah
                </label>
                <select name="surah" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Semua Surah --</option>
                    <?= $surahOptions ?>
                </select>
            </div>

            <?php if ($isBerpreposisi): ?>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-muted mb-1">
                        <i class="bi bi-tag text-success me-1"></i>Filter Preposisi
                    </label>
                    <select name="prep" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Semua Preposisi --</option>
                        <?= $prepOptions ?>
                    </select>
                </div>
            <?php endif; ?>

            <div class="<?= $isBerpreposisi ? 'col-md-5' : 'col-md-7' ?>">
                <label class="form-label small fw-bold text-muted mb-1">
                    <i class="bi bi-search text-success me-1"></i>Kata Kunci (Arab tanpa/dengan harakat atau Arti)
                </label>
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Contoh: أنعمت atau nikmat..."
                        value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
                    <button class="btn btn-emerald px-4" type="submit">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Filter Huruf Awal -->
    <div class="filter-card mb-4">
        <div class="row align-items-center g-3">
            <div class="col-md-3">
                <h6 class="fw-bold mb-1"><i class="bi bi-sort-alpha-down text-success me-1"></i> Huruf Awal</h6>
                <p class="small text-muted mb-0">Klik huruf untuk memfilter.</p>
            </div>
            <div class="col-md-9">
                <?php
                $resHuruf = $conn->query("SELECT DISTINCT huruf_awal FROM verbs ORDER BY huruf_awal ASC");
                echo "<div class='d-flex flex-wrap gap-2'>";
                if ($resHuruf && $resHuruf->num_rows > 0) {
                    while ($h = $resHuruf->fetch_assoc()) {
                        $huruf = $h['huruf_awal'];
                        $isActive = ($selectedHuruf === $huruf);
                        $activeCls = $isActive ? "btn-emerald text-white shadow-sm" : "btn-outline-success";
                        $qs = [
                            'page' => $pageSlug,
                            'huruf' => $isActive ? '' : $huruf,
                            'surah' => $selectedSurah ?: null,
                            'prep' => $selectedPrep ?: null,
                            'q' => $keyword ?: null,
                        ];
                        $href = '?' . http_build_query(array_filter($qs, static fn($v) => $v !== null && $v !== ''));
                        echo "<a href='" . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . "' class='btn huruf-btn $activeCls'>" . htmlspecialchars($huruf, ENT_QUOTES, 'UTF-8') . "</a>";
                    }
                } else {
                    echo "<span class='text-muted'>Belum ada data huruf.</span>";
                }
                echo "</div>";
                ?>
            </div>
        </div>
    </div>
</div>

<?php
if ($hasFilter) {
    $where  = [];
    $params = [];
    $types  = "";

    if ($selectedSurah > 0) {
        $where[]  = "preposisi.surat = ?";
        $params[] = $selectedSurah;
        $types   .= "i";
    }
    if ($selectedHuruf !== '') {
        $where[]  = "verbs.huruf_awal = ?";
        $params[] = $selectedHuruf;
        $types   .= "s";
    }
    if ($isBerpreposisi && $selectedPrep !== '') {
        $where[]  = "preposisi.preposisi = ?";
        $params[] = $selectedPrep;
        $types   .= "s";
    }
    if ($keyword !== '') {
        $where[]  = "(verbs.kata LIKE ? OR verbs.kata_plain LIKE ? OR verbs.arti LIKE ?)";
        $likeRaw  = "%" . $keyword . "%";
        $likePlain = "%" . normalisasi_arab($keyword) . "%";
        $params[] = $likeRaw;
        $params[] = $likePlain;
        $params[] = $likeRaw;
        $types   .= "sss";
    }

    $where[] = $isBerpreposisi ? "preposisi.preposisi IS NOT NULL" : "preposisi.preposisi IS NULL";
    $whereClause = "WHERE " . implode(" AND ", $where);

    $groupCols = $isBerpreposisi
        ? "verbs.id, verbs.kata, verbs.arti, preposisi.preposisi, preposisi.surat, master_surah.surah_latin, master_surah.surah_arab"
        : "verbs.id, verbs.kata, verbs.arti, preposisi.surat, master_surah.surah_latin, master_surah.surah_arab";

    // Hitung total grup untuk pagination
    $countSql = "
        SELECT COUNT(*) FROM (
            SELECT verbs.id
            FROM verbs
            JOIN preposisi ON verbs.id = preposisi.id_kata
            LEFT JOIN master_surah ON preposisi.surat = master_surah.nomor_surah
            $whereClause
            GROUP BY $groupCols
        ) AS sub
    ";
    $stmtCnt = $conn->prepare($countSql);
    if ($types !== "") {
        $stmtCnt->bind_param($types, ...$params);
    }
    $stmtCnt->execute();
    $totalRows = (int)$stmtCnt->get_result()->fetch_row()[0];
    $stmtCnt->close();

    $totalPages = max(1, (int)ceil($totalRows / $perPage));
    if ($hal > $totalPages) {
        $hal = $totalPages;
        $offset = ($hal - 1) * $perPage;
    }

    $selectPrep = $isBerpreposisi
        ? "preposisi.preposisi, GROUP_CONCAT(DISTINCT preposisi.arti_preposisi SEPARATOR ', ') AS arti_preposisi,"
        : "";

    $sql = "
        SELECT 
            verbs.id,
            verbs.kata,
            verbs.arti AS artikata,
            $selectPrep
            preposisi.surat AS nomor_surah,
            GROUP_CONCAT(preposisi.ayat ORDER BY preposisi.ayat ASC SEPARATOR ', ') AS ayats,
            master_surah.surah_latin,
            master_surah.surah_arab
        FROM verbs
        JOIN preposisi ON verbs.id = preposisi.id_kata
        LEFT JOIN master_surah ON preposisi.surat = master_surah.nomor_surah
        $whereClause
        GROUP BY $groupCols
        ORDER BY verbs.kata ASC
        LIMIT ? OFFSET ?
    ";

    $stmt = $conn->prepare($sql);
    $queryTypes  = $types . "ii";
    $queryParams = array_merge($params, [$perPage, $offset]);
    $stmt->bind_param($queryTypes, ...$queryParams);
    $stmt->execute();
    $res = $stmt->get_result();

    $exportQs = http_build_query(array_filter([
        'mode'  => $isBerpreposisi ? 'berpreposisi' : 'tidak_berpreposisi',
        'surah' => $selectedSurah ?: null,
        'huruf' => $selectedHuruf ?: null,
        'prep'  => $selectedPrep ?: null,
        'q'     => $keyword ?: null,
    ], static fn($v) => $v !== null && $v !== ''));
?>
    <div class="mt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <h4 class="fw-bold mb-0">Hasil Pencarian</h4>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2">
                    Ditemukan <?= $totalRows ?> entri
                </span>
                <?php if ($totalRows > 0): ?>
                    <a href="query/export_csv.php?<?= htmlspecialchars($exportQs, ENT_QUOTES, 'UTF-8') ?>"
                       class="btn btn-outline-success btn-sm rounded-pill px-3">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($res && $res->num_rows > 0): ?>
            <div class="table-responsive table-quran">
                <table class="table table-hover align-middle text-center mb-0" dir="rtl">
                    <thead>
                        <tr>
                            <th>Kata</th>
                            <?php if ($isBerpreposisi): ?>
                                <th>Arti Kata</th>
                                <th>Surat:Ayat</th>
                                <th>Preposisi</th>
                                <th>Arti Setelah Preposisi</th>
                            <?php else: ?>
                                <th>Surat:Ayat</th>
                                <th>Arti</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($r = $res->fetch_assoc()):
                            $surahName    = htmlspecialchars($r['surah_arab'] ?? '', ENT_QUOTES, 'UTF-8');
                            $kataHtml     = htmlspecialchars($r['kata'] ?? '', ENT_QUOTES, 'UTF-8');
                            $artiKataHtml = htmlspecialchars($r['artikata'] ?? '', ENT_QUOTES, 'UTF-8');
                            $ayatsHtml    = htmlspecialchars($r['ayats'] ?? '', ENT_QUOTES, 'UTF-8');
                            $link         = "?page=detail&id=" . (int)$r['id'];
                        ?>
                            <tr style="cursor:pointer" onclick="window.location='<?= $link ?>'">
                                <td dir="rtl" class="fs-5 fw-bold text-success"><?= $kataHtml ?></td>
                                <?php if ($isBerpreposisi):
                                    $prepHtml     = htmlspecialchars($r['preposisi'] ?? '', ENT_QUOTES, 'UTF-8');
                                    $artiPrepHtml = htmlspecialchars($r['arti_preposisi'] ?? '', ENT_QUOTES, 'UTF-8');
                                ?>
                                    <td><?= $artiKataHtml ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= $surahName ?>: <?= $ayatsHtml ?></span></td>
                                    <td dir="rtl"><span class="prep-badge fs-6"><?= $prepHtml ?></span></td>
                                    <td><?= $artiPrepHtml ?></td>
                                <?php else: ?>
                                    <td><span class="badge bg-light text-dark border"><?= $surahName ?>: <?= $ayatsHtml ?></span></td>
                                    <td><?= $artiKataHtml ?></td>
                                <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav class="mt-4" aria-label="Navigasi halaman">
                    <ul class="pagination justify-content-center mb-0">
                        <?php for ($p = 1; $p <= $totalPages; $p++):
                            $pQs = http_build_query(array_filter([
                                'page'  => $pageSlug,
                                'surah' => $selectedSurah ?: null,
                                'huruf' => $selectedHuruf ?: null,
                                'prep'  => $selectedPrep ?: null,
                                'q'     => $keyword ?: null,
                                'hal'   => $p,
                            ], static fn($v) => $v !== null && $v !== ''));
                        ?>
                            <li class="page-item <?= $p === $hal ? 'active' : '' ?>">
                                <a class="page-link" href="?<?= htmlspecialchars($pQs, ENT_QUOTES, 'UTF-8') ?>"><?= $p ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-warning text-center rounded-3">Belum tersedia / tidak ditemukan.</div>
        <?php endif; ?>
    </div>
<?php
    $stmt->close();
}
?>
