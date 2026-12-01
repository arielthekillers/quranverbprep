<?php
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$query = $conn->prepare("SELECT * FROM verbs WHERE id = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();
$data = $result->fetch_assoc();
?>

<?php if (!$data): ?>
    <div class="alert alert-danger rounded-3"><i class="bi bi-exclamation-circle me-2"></i>Data tidak ditemukan!</div>
<?php else: ?>
<div class="row justify-content-center py-2">
    <div class="col-lg-8">
        <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-pencil-square fs-3 text-success"></i>
                <h2 class="fw-bold mb-0">Edit Kata Kerja</h2>
            </div>
            <a href="?page=detail&id=<?= (int)$data['id'] ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <?php if (($_GET['msg'] ?? '') === 'empty'): ?>
            <div class="alert alert-warning rounded-3"><i class="bi bi-exclamation-triangle me-2"></i>Kata dan arti wajib diisi.</div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
            <form action="query/edit_kata.php" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$data['id'] ?>">

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="kata" class="form-label fw-semibold">Kata (Arab / transliterasi) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg" id="kata" name="kata" dir="rtl"
                            value="<?= htmlspecialchars($data['kata']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="arti" class="form-label fw-semibold">Arti Dasar <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg" id="arti" name="arti"
                            value="<?= htmlspecialchars($data['arti']) ?>" required>
                    </div>
                </div>

                <hr class="my-3">
                <p class="small fw-bold text-muted mb-3"><i class="bi bi-mortarboard me-1"></i>Informasi Linguistik (Opsional)</p>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="akar_kata" class="form-label fw-semibold">Akar Kata (Jidzru)</label>
                        <input type="text" class="form-control" id="akar_kata" name="akar_kata" dir="rtl"
                            value="<?= htmlspecialchars($data['akar_kata'] ?? '') ?>" placeholder="Contoh: ن - ع - م">
                    </div>
                    <div class="col-md-6">
                        <label for="wazan" class="form-label fw-semibold">Wazan</label>
                        <input type="text" class="form-control" id="wazan" name="wazan" dir="rtl"
                            value="<?= htmlspecialchars($data['wazan'] ?? '') ?>" placeholder="Contoh: أَفْعَلَ">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="madhi" class="form-label fw-semibold">Fi'il Madhi</label>
                        <input type="text" class="form-control" id="madhi" name="madhi" dir="rtl"
                            value="<?= htmlspecialchars($data['madhi'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="mudhari" class="form-label fw-semibold">Fi'il Mudhari'</label>
                        <input type="text" class="form-control" id="mudhari" name="mudhari" dir="rtl"
                            value="<?= htmlspecialchars($data['mudhari'] ?? '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="mashdar" class="form-label fw-semibold">Mashdar</label>
                        <input type="text" class="form-control" id="mashdar" name="mashdar" dir="rtl"
                            value="<?= htmlspecialchars($data['mashdar'] ?? '') ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="?page=detail&id=<?= (int)$data['id'] ?>" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-emerald px-4 rounded-pill">
                        <i class="bi bi-check2-circle me-1"></i>Update Kata
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
