<div class="row justify-content-center py-3">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, var(--emerald-900), var(--emerald-700));">
                <div class="mb-2"><i class="bi bi-shield-lock fs-1 text-warning"></i></div>
                <h3 class="fw-bold mb-1">Login Admin</h3>
                <p class="small text-white-50 mb-0">Linguazuban &bull; Kamus Kata Kerja Arab dalam Al-Qur’an</p>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($loginError)): ?>
                    <div class="alert alert-danger rounded-3"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($loginError) ?></div>
                <?php endif; ?>

                <form method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                    </div>
                    <button class="btn btn-emerald w-100 rounded-pill py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
