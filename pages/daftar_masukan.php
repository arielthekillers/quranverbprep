<div class="container-fluid px-0">
    <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-inbox-fill fs-3 text-success"></i>
            <h2 class="fw-bold mb-0">Daftar Masukan Pengguna</h2>
        </div>
    </div>

    <?php
    $msg = $_GET['msg'] ?? '';
    if ($msg === 'read'): ?>
        <div class="alert alert-success rounded-3">Masukan ditandai sudah dibaca.</div>
    <?php elseif ($msg === 'deleted'): ?>
        <div class="alert alert-success rounded-3">Masukan berhasil dihapus.</div>
    <?php endif; ?>

    <?php
    $result = $conn->query("SELECT * FROM masukan ORDER BY status ASC, tanggal DESC");

    if ($result && $result->num_rows > 0):
    ?>
        <div class="table-responsive table-quran">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Status</th>
                        <th width="160">Tanggal</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = $result->fetch_assoc()):
                        $isNew = ($row['status'] ?? 'baru') === 'baru';
                    ?>
                        <tr>
                            <td class="text-center fw-semibold"><?= $no++; ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($row['nama']); ?></td>
                            <td><a href="mailto:<?= htmlspecialchars($row['email']); ?>" class="text-decoration-none"><?= htmlspecialchars($row['email']); ?></a></td>
                            <td><?= nl2br(htmlspecialchars($row['pesan'])); ?></td>
                            <td>
                                <span class="badge rounded-pill <?= $isNew ? 'bg-warning text-dark' : 'bg-success-subtle text-success border border-success-subtle' ?>">
                                    <?= $isNew ? 'Baru' : 'Dibaca' ?>
                                </span>
                            </td>
                            <td class="small text-muted"><?= date('d M Y H:i', strtotime($row['tanggal'])); ?></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <?php if ($isNew): ?>
                                        <form action="query/kelola_masukan.php" method="POST" class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                            <input type="hidden" name="action" value="dibaca">
                                            <button type="submit" class="btn btn-outline-success btn-sm" title="Tandai sudah dibaca">
                                                <i class="bi bi-check2-all"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <form action="query/kelola_masukan.php" method="POST" class="d-inline"
                                        onsubmit="return confirm('Hapus masukan ini?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                        <input type="hidden" name="action" value="hapus">
                                        <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus masukan">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php
    else:
        echo "<div class='alert alert-info rounded-3'><i class='bi bi-info-circle me-2'></i>Belum ada masukan yang dikirim.</div>";
    endif;
    ?>
</div>
