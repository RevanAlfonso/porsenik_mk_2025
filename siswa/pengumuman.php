<?php
session_start();
require_once '../config/database.php';

check_role(['siswa']);
$user = get_user_data($pdo);

// Ambil pengumuman aktif
$stmt = $pdo->query("
    SELECT p.*, u.nama AS pembuat
    FROM pengumuman p
    JOIN users u ON p.user_id = u.id
    WHERE p.status = 'aktif'
    ORDER BY p.is_penting DESC, p.created_at DESC
");

$pengumuman = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengumuman Sekolah</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    background: #f8f9fa;
}

.pengumuman-card {
    border-left: 4px solid #4f46e5;
    margin-bottom: 15px;
}

.pengumuman-penting {
    border-left-color: #dc2626;
    background: #fef2f2;
}
</style>
</head>

<body>

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0">
                <i class="fas fa-bullhorn me-2"></i>Pengumuman Sekolah
            </h3>
            <small class="text-muted">Informasi resmi dari sekolah</small>
        </div>
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
        </a>
    </div>

    <!-- LIST PENGUMUMAN -->
    <?php if ($pengumuman): ?>
        <?php foreach ($pengumuman as $p): ?>
            <div class="card pengumuman-card <?= $p['is_penting'] ? 'pengumuman-penting' : '' ?>">
                <div class="card-body">

                    <?php if ($p['is_penting']): ?>
                        <span class="badge bg-danger mb-2">PENTING</span>
                    <?php endif; ?>

                    <h5 class="fw-bold"><?= htmlspecialchars($p['judul']) ?></h5>

                    <p class="text-muted small mb-2">
                        <i class="fas fa-user me-1"></i><?= $p['pembuat'] ?>
                        &nbsp;•&nbsp;
                        <i class="fas fa-calendar me-1"></i>
                        <?= date('d F Y', strtotime($p['tanggal_mulai'])) ?>
                    </p>

                    <p>
                        <?= nl2br(htmlspecialchars(substr($p['isi'], 0, 200))) ?>...
                    </p>

                    <button class="btn btn-sm btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#detail<?= $p['id'] ?>">
                        Baca Selengkapnya
                    </button>
                </div>
            </div>

            <!-- MODAL DETAIL -->
            <div class="modal fade" id="detail<?= $p['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title"><?= htmlspecialchars($p['judul']) ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <?php if ($p['is_penting']): ?>
                                <span class="badge bg-danger mb-2">PENGUMUMAN PENTING</span>
                            <?php endif; ?>

                            <p class="text-muted small">
                                Dibuat oleh <strong><?= $p['pembuat'] ?></strong><br>
                                Berlaku:
                                <?= date('d F Y', strtotime($p['tanggal_mulai'])) ?>
                                <?php if ($p['tanggal_selesai']): ?>
                                    s/d <?= date('d F Y', strtotime($p['tanggal_selesai'])) ?>
                                <?php endif; ?>
                            </p>

                            <hr>

                            <div>
                                <?= nl2br(htmlspecialchars($p['isi'])) ?>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>

                    </div>
                </div>
            </div>

        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-center text-muted py-5">
            <i class="fas fa-inbox fa-2x mb-2"></i>
            <p>Belum ada pengumuman aktif</p>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
