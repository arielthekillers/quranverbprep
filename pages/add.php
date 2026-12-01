<div class="row justify-content-center py-2">
    <div class="col-lg-8">
        <div class="d-flex align-items-center gap-2 mb-4 pb-2 border-bottom">
            <i class="bi bi-plus-circle-fill fs-3 text-success"></i>
            <h2 class="fw-bold mb-0">Tambah Kata Kerja</h2>
        </div>

        <?php if (($_GET['msg'] ?? '') === 'empty'): ?>
            <div class="alert alert-warning rounded-3"><i class="bi bi-exclamation-triangle me-2"></i>Kata dan arti wajib diisi.</div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
            <form action="query/tambah_kata.php" method="POST">
                <?= csrf_field() ?>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="kata" class="form-label fw-semibold">Kata (Arab / transliterasi) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg" id="kata" name="kata" dir="rtl" placeholder="Contoh: أَنْعَمْتَ" required>
                    </div>
                    <div class="col-md-6">
                        <label for="arti" class="form-label fw-semibold">Arti Dasar <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg" id="arti" name="arti" placeholder="Contoh: Engkau telah memberi nikmat" required>
                    </div>
                </div>

                <hr class="my-3">
                <p class="small fw-bold text-muted mb-3"><i class="bi bi-mortarboard me-1"></i>Informasi Linguistik (Opsional)</p>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="akar_kata" class="form-label fw-semibold">Akar Kata (Jidzru)</label>
                        <input type="text" class="form-control" id="akar_kata" name="akar_kata" dir="rtl" placeholder="Contoh: ن - ع - م">
                    </div>
                    <div class="col-md-6">
                        <label for="wazan" class="form-label fw-semibold">Wazan</label>
                        <input type="text" class="form-control" id="wazan" name="wazan" dir="rtl" placeholder="Contoh: أَفْعَلَ">
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label for="madhi" class="form-label fw-semibold">Fi'il Madhi</label>
                        <input type="text" class="form-control" id="madhi" name="madhi" dir="rtl" placeholder="أَنْعَمَ">
                    </div>
                    <div class="col-md-4">
                        <label for="mudhari" class="form-label fw-semibold">Fi'il Mudhari'</label>
                        <input type="text" class="form-control" id="mudhari" name="mudhari" dir="rtl" placeholder="يُنْعِمُ">
                    </div>
                    <div class="col-md-4">
                        <label for="mashdar" class="form-label fw-semibold">Mashdar</label>
                        <input type="text" class="form-control" id="mashdar" name="mashdar" dir="rtl" placeholder="إِنْعَامٌ">
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-emerald px-4 rounded-pill">
                        <i class="bi bi-save me-1"></i>Simpan Kata
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
