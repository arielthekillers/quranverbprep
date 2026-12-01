<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$msg = $_GET['msg'] ?? '';

// Query data kata kerja (prepared)
$stmtKata = $conn->prepare("SELECT * FROM verbs WHERE id = ?");
$stmtKata->bind_param("i", $id);
$stmtKata->execute();
$kata = $stmtKata->get_result()->fetch_assoc();
$stmtKata->close();

// Query daftar preposisi terkait (prepared)
$stmtPrep = $conn->prepare("
    SELECT p.*, s.nomor_surah, s.surah_arab, s.surah_latin
    FROM preposisi p
    JOIN master_surah s ON p.surat = s.nomor_surah
    WHERE p.id_kata = ?
    ORDER BY s.nomor_surah ASC, p.ayat ASC
");
$stmtPrep->bind_param("i", $id);
$stmtPrep->execute();
$resPrep = $stmtPrep->get_result();
$preposisiRows = [];
while ($row = $resPrep->fetch_assoc()) {
    // Jika belum ada cache ayat/audio di DB, ambil dari API lalu simpan ke DB
    if (empty($row['teks_ayat']) || empty($row['terjemahan_ayat']) || empty($row['audio_url'])) {
        $apiData = fetch_ayah_from_api((int)$row['surat'], (int)$row['ayat']);
        if ($apiData['text'] !== '-' || $apiData['translation'] !== '-') {
            $row['teks_ayat'] = $apiData['text'];
            $row['terjemahan_ayat'] = $apiData['translation'];
            $row['audio_url'] = $apiData['audio'];
            try {
                $updCache = $conn->prepare("UPDATE preposisi SET teks_ayat = ?, terjemahan_ayat = ?, audio_url = ? WHERE id = ?");
                $updCache->bind_param("sssi", $row['teks_ayat'], $row['terjemahan_ayat'], $row['audio_url'], $row['id']);
                $updCache->execute();
                $updCache->close();
            } catch (\Throwable $e) {
                error_log("Cache ayat skip: " . $e->getMessage());
            }
        }
    }
    $preposisiRows[] = $row;
}
$stmtPrep->close();
$jumlah_preposisi = count($preposisiRows);

// Ringkasan perbandingan makna antar-preposisi
$meaningMap = [];
foreach ($preposisiRows as $r) {
    if (!empty($r['preposisi'])) {
        $pKey = $r['preposisi'];
        if (!isset($meaningMap[$pKey])) {
            $meaningMap[$pKey] = [];
        }
        if (!empty($r['arti_preposisi']) && !in_array($r['arti_preposisi'], $meaningMap[$pKey], true)) {
            $meaningMap[$pKey][] = $r['arti_preposisi'];
        }
    }
}

// Query daftar surat dari master_surah
$query_surah = mysqli_query($conn, "SELECT * FROM master_surah ORDER BY nomor_surah ASC");
$surahCountsJson = json_encode(get_surah_ayah_counts());
?>

<div class="container-fluid px-0">
    <?php
    $alertMap = [
        'exists'       => ['warning', '⚠️ Kata yang kamu input sudah ada di database.'],
        'added'        => ['success', '✅ Data berhasil ditambahkan.'],
        'updated'      => ['success', '✅ Data berhasil diperbarui.'],
        'deleted'      => ['success', '✅ Data berhasil dihapus.'],
        'invalid'      => ['danger',  '❌ Data yang dikirim tidak lengkap atau tidak valid.'],
        'invalid_ayat' => ['danger',  '❌ Nomor ayat melebihi jumlah ayat pada surah yang dipilih.'],
        'notfound'     => ['warning', '⚠️ Data tidak ditemukan.'],
    ];
    if (isset($alertMap[$msg])):
        [$alertType, $alertText] = $alertMap[$msg];
    ?>
        <div class="alert alert-<?= $alertType ?> text-center rounded-3 mt-1">
            <?= $alertText ?>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="fw-bold mb-0"><i class="bi bi-card-text text-success me-2"></i>Detail Kata Kerja</h2>

        <?php if (is_logged_in() && $kata): ?>
            <div class="d-flex gap-2">
                <a href="?page=edit&id=<?= $id ?>" class="btn btn-primary rounded-pill px-3">
                    <i class="bi bi-pencil me-1"></i>Edit Kata
                </a>

                <form action="query/hapus_kata.php" method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin ingin menghapus kata ini beserta semua preposisinya?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <button type="submit" class="btn btn-danger rounded-pill px-3">
                        <i class="bi bi-trash me-1"></i>Hapus Kata
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($kata): ?>
        <!-- Kartu Utama Kata Kerja -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #f3faf6 0%, #ffffff 100%); border: 1px solid #d5e8dc !important;">
            <div class="card-body p-4">
                <div class="row align-items-center g-3">
                    <div class="col-md-7">
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                                Huruf Awal: <strong class="arabic-text fs-6"><?= htmlspecialchars($kata['huruf_awal'] ?? '-'); ?></strong>
                            </span>
                            <?php if (!empty($kata['akar_kata'])): ?>
                                <span class="badge bg-warning-subtle text-dark border border-warning-subtle rounded-pill px-3 py-1">
                                    Akar: <strong class="arabic-text fs-6" dir="rtl"><?= htmlspecialchars($kata['akar_kata']); ?></strong>
                                </span>
                            <?php endif; ?>
                            <?php if (!empty($kata['wazan'])): ?>
                                <span class="badge bg-light text-dark border rounded-pill px-3 py-1">
                                    Wazan: <strong class="arabic-text fs-6" dir="rtl"><?= htmlspecialchars($kata['wazan']); ?></strong>
                                </span>
                            <?php endif; ?>
                        </div>

                        <h4 class="fw-bold mb-2"><?= htmlspecialchars($kata['arti'] ?? '-'); ?></h4>

                        <?php if (!empty($kata['madhi']) || !empty($kata['mudhari']) || !empty($kata['mashdar'])): ?>
                            <div class="d-flex flex-wrap gap-3 my-2 small text-dark">
                                <?php if (!empty($kata['madhi'])): ?>
                                    <span><strong>Madhi:</strong> <span class="arabic-text fs-5" dir="rtl"><?= htmlspecialchars($kata['madhi']) ?></span></span>
                                <?php endif; ?>
                                <?php if (!empty($kata['mudhari'])): ?>
                                    <span><strong>Mudhari':</strong> <span class="arabic-text fs-5" dir="rtl"><?= htmlspecialchars($kata['mudhari']) ?></span></span>
                                <?php endif; ?>
                                <?php if (!empty($kata['mashdar'])): ?>
                                    <span><strong>Mashdar:</strong> <span class="arabic-text fs-5" dir="rtl"><?= htmlspecialchars($kata['mashdar']) ?></span></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="small text-muted">
                            <i class="bi bi-calendar3 me-1"></i>Ditambahkan pada: <?= htmlspecialchars($kata['created_at'] ?? '-'); ?>
                        </div>
                    </div>
                    <div class="col-md-5 text-md-end text-center">
                        <div class="arabic-word-lg" dir="rtl" lang="ar"><?= htmlspecialchars($kata['kata']); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Perbandingan Makna Antar-Preposisi -->
        <?php if (count($meaningMap) > 0): ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-2 text-success">
                        <i class="bi bi-diagram-3 me-1"></i>Perbandingan Makna Berdasarkan Preposisi
                    </h6>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($meaningMap as $prepKey => $meanings): ?>
                            <div class="px-3 py-2 bg-white border rounded-3 d-flex align-items-center gap-2">
                                <span class="prep-badge arabic-text fs-6" dir="rtl"><?= htmlspecialchars($prepKey) ?></span>
                                <span class="small fw-medium"><?= htmlspecialchars(implode(' / ', $meanings)) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0"><i class="bi bi-list-ul text-success me-2"></i>Preposisi & Contoh Ayat</h3>

            <?php if (is_logged_in()): ?>
                <button type="button" class="btn btn-emerald rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#tambahPreposisiModal">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Ayat
                </button>
            <?php endif; ?>
        </div>

        <?php if ($jumlah_preposisi > 0): ?>
            <div class="table-responsive table-quran">
                <table class="table table-hover align-middle mb-0" dir="rtl">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Preposisi</th>
                            <th>Arti</th>
                            <th>Surat - Ayat</th>
                            <th>Ayat, Terjemahan & Audio</th>
                            <th>Contoh Kalimat</th>
                            <?php if (is_logged_in()): ?>
                                <th class="text-center">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($preposisiRows as $p):
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td dir="rtl">
                                    <?php if (!empty($p['preposisi'])): ?>
                                        <span class="prep-badge fs-6"><?= htmlspecialchars($p['preposisi']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td dir="rtl"><?= htmlspecialchars($p['arti_preposisi'] ?? ''); ?></td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <?= htmlspecialchars($p['surah_arab'] ?? ''); ?> - <?= htmlspecialchars((string)$p['ayat']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="arabic-text fs-5 mb-1"><?= htmlspecialchars($p['teks_ayat'] ?? '-'); ?></div>
                                    <div class="small text-muted mb-2" dir="ltr"><em><?= htmlspecialchars($p['terjemahan_ayat'] ?? '-'); ?></em></div>
                                    <?php if (!empty($p['audio_url'])): ?>
                                        <audio controls preload="none" style="height: 32px; max-width: 240px;">
                                            <source src="<?= htmlspecialchars($p['audio_url'], ENT_QUOTES, 'UTF-8') ?>" type="audio/mpeg">
                                        </audio>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong class="arabic-text fs-6"><?= htmlspecialchars($p['contoh_kalimat'] ?? ''); ?></strong><br>
                                    <em class="small text-muted" dir="ltr"><?= htmlspecialchars($p['arti_kalimat'] ?? ''); ?></em>
                                </td>
                                <?php if (is_logged_in()): ?>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <button type="button" class="btn btn-warning btn-sm"
                                                onclick='openEditPreposisi(
                                                    <?= (int)$p["id"] ?>,
                                                    <?= htmlspecialchars(json_encode($p["preposisi"] ?? ""), ENT_QUOTES, "UTF-8") ?>,
                                                    <?= htmlspecialchars(json_encode($p["arti_preposisi"] ?? ""), ENT_QUOTES, "UTF-8") ?>,
                                                    <?= (int)$p["surat"] ?>,
                                                    <?= (int)$p["ayat"] ?>,
                                                    <?= htmlspecialchars(json_encode($p["contoh_kalimat"] ?? ""), ENT_QUOTES, "UTF-8") ?>,
                                                    <?= htmlspecialchars(json_encode($p["arti_kalimat"] ?? ""), ENT_QUOTES, "UTF-8") ?>
                                                )'>
                                                ✏ Edit
                                            </button>

                                            <form action="query/hapus_preposisi.php" method="POST" class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus preposisi ini?')">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                                <input type="hidden" name="id_kata" value="<?= $id ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">🗑 Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center rounded-3">
                Preposisi belum ditemukan untuk kata ini.
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="alert alert-danger text-center rounded-3">
            Data kata kerja tidak ditemukan.
        </div>
    <?php endif; ?>
</div>

<!-- Modal Tambah & Update Preposisi -->
<?php if (is_logged_in()): ?>
    <div class="modal fade" id="tambahPreposisiModal" tabindex="-1" aria-labelledby="tambahPreposisiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <form action="query/tambah_preposisi.php" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="tambahPreposisiLabel">Tambah ayat untuk kata kerja ini</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden" name="id_kata" value="<?= $id ?>">

                        <div class="mb-3">
                            <label for="surat" class="form-label">Surat</label>
                            <select name="surat" id="surat" class="form-select" required onchange="updateMaxAyat('surat', 'ayat', 'ayat_hint')">
                                <option value="">-- Pilih Surat --</option>
                                <?php
                                mysqli_data_seek($query_surah, 0);
                                while ($s = mysqli_fetch_assoc($query_surah)): ?>
                                    <option value="<?= (int)$s['nomor_surah']; ?>">
                                        <?= (int)$s['nomor_surah'] . '. ' . htmlspecialchars($s['surah_latin']); ?> (<?= htmlspecialchars($s['surah_arab']); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="ayat" class="form-label">No. Ayat <small id="ayat_hint" class="text-muted"></small></label>
                            <input type="number" min="1" class="form-control" name="ayat" id="ayat" placeholder="contoh: 7" required>
                        </div>

                        <div class="mb-3">
                            <label for="preposisi" class="form-label">Preposisi (Arab)</label>
                            <input type="text" class="form-control text-end" name="preposisi" id="preposisi" dir="rtl" placeholder="contoh: بِـ (kosongkan jika tanpa preposisi)">
                        </div>

                        <div class="mb-3">
                            <label for="arti_preposisi" class="form-label">Arti</label>
                            <input type="text" class="form-control" name="arti_preposisi" id="arti_preposisi" required>
                        </div>

                        <div class="mb-3">
                            <label for="contohKalimat" class="form-label">Contoh Kalimat</label>
                            <input type="text" class="form-control" name="contohKalimat" id="contohKalimat" dir="rtl" required>
                        </div>

                        <div class="mb-3">
                            <label for="arti_kalimat" class="form-label">Arti Kalimat</label>
                            <input type="text" class="form-control" name="arti_kalimat" id="arti_kalimat" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-emerald rounded-pill px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="updatePreposisiModal" tabindex="-1" aria-labelledby="updatePreposisiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <form action="query/update_preposisi.php" method="POST">
                    <?= csrf_field() ?>
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="updatePreposisiLabel">Edit ayat</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">
                        <input type="hidden" name="id_kata" value="<?= $id ?>">

                        <div class="mb-3">
                            <label class="form-label">Surat</label>
                            <select name="surat" id="edit_surat" class="form-select" required onchange="updateMaxAyat('edit_surat', 'edit_ayat', 'edit_ayat_hint')">
                                <option value="">-- Pilih Surat --</option>
                                <?php
                                mysqli_data_seek($query_surah, 0);
                                while ($s = mysqli_fetch_assoc($query_surah)): ?>
                                    <option value="<?= (int)$s['nomor_surah'] ?>">
                                        <?= (int)$s['nomor_surah'] . '. ' . htmlspecialchars($s['surah_latin']); ?> (<?= htmlspecialchars($s['surah_arab']); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. Ayat <small id="edit_ayat_hint" class="text-muted"></small></label>
                            <input type="number" min="1" class="form-control" name="ayat" id="edit_ayat" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Preposisi (Arab)</label>
                            <input type="text" class="form-control text-end" name="preposisi" id="edit_preposisi" dir="rtl">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Arti</label>
                            <input type="text" class="form-control" name="arti_preposisi" id="edit_arti_preposisi" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contoh Kalimat</label>
                            <input type="text" class="form-control" name="contohKalimat" id="edit_contohKalimat" dir="rtl" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Arti Kalimat</label>
                            <input type="text" class="form-control" name="arti_kalimat" id="edit_arti_kalimat" required>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    const SURAH_MAX_AYAT = <?= $surahCountsJson ?>;

    function updateMaxAyat(selectId, inputId, hintId) {
        const surah = document.getElementById(selectId).value;
        const input = document.getElementById(inputId);
        const hint = document.getElementById(hintId);
        const max = SURAH_MAX_AYAT[surah] || null;
        if (max) {
            input.max = max;
            hint.textContent = '(1 - ' + max + ')';
        } else {
            input.removeAttribute('max');
            hint.textContent = '';
        }
    }

    function openEditPreposisi(id, preposisi, arti_preposisi, surat, ayat, contoh, arti_kalimat) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_preposisi').value = preposisi;
        document.getElementById('edit_arti_preposisi').value = arti_preposisi;
        document.getElementById('edit_surat').value = surat;
        document.getElementById('edit_ayat').value = ayat;
        document.getElementById('edit_contohKalimat').value = contoh;
        document.getElementById('edit_arti_kalimat').value = arti_kalimat;
        updateMaxAyat('edit_surat', 'edit_ayat', 'edit_ayat_hint');

        var modal = new bootstrap.Modal(document.getElementById('updatePreposisiModal'));
        modal.show();
    }
</script>
