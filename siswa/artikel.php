<?php
session_start();
require_once '../config/database.php';

check_role(['siswa']);

$user = get_user_data($pdo);

/* ======================
   FILTER KATEGORI
====================== */
$kategori = $_GET['kategori'] ?? '';

$query = "
    SELECT a.*, u.nama AS penulis
    FROM artikel a
    JOIN users u ON a.user_id = u.id
    WHERE a.status = 'published'
";

if ($kategori) {
    $query .= " AND a.kategori = :kategori ";
}

$query .= " ORDER BY a.created_at DESC";

$stmt = $pdo->prepare($query);

if ($kategori) {
    $stmt->bindParam(':kategori', $kategori);
}

$stmt->execute();
$artikel = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Artikel & Panduan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f8f9fa; }

.card {
    border-radius: 12px;
    border: 1px solid #e5e7eb;
}

.thumb {
    height: 160px;
    object-fit: cover;
    border-radius: 10px;
}

.kategori {
    background:#eef2ff;
    color:#4f46e5;
    padding:4px 10px;
    border-radius:12px;
    font-size:12px;
}
</style>
</head>

<body>
<div class="container-fluid p-4">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="fas fa-book me-2"></i>Artikel & Panduan</h3>
    <a href="index.php" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Dashboard
    </a>
</div>

<!-- FILTER -->
<form class="mb-4">
    <div class="d-flex gap-2">
        <select name="kategori" class="form-select w-auto">
            <option value="">Semua Kategori</option>
            <option value="sop">SOP</option>
            <option value="tata_tertib">Tata Tertib</option>
            <option value="panduan_fasilitas">Panduan Fasilitas</option>
            <option value="lainnya">Lainnya</option>
        </select>
        <button class="btn btn-primary">Filter</button>
    </div>
</form>

<div class="row g-4">
<?php if ($artikel): ?>
<?php foreach ($artikel as $a): ?>
    <div class="col-md-4">
        <div class="card h-100 shadow-sm">
            <?php if ($a['thumbnail']): ?>
                <img src="../assets/uploads/artikel/<?= $a['thumbnail'] ?>" class="thumb w-100">
            <?php endif; ?>

            <div class="card-body">
                <span class="kategori"><?= strtoupper($a['kategori']) ?></span>
                <h5 class="fw-bold mt-2"><?= htmlspecialchars($a['judul']) ?></h5>
                <p class="text-muted small">
                    <?= substr(strip_tags($a['konten']),0,100) ?>...
                </p>
            </div>

            <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <?= date('d M Y', strtotime($a['created_at'])) ?>
                </small>
                <button 
                    class="btn btn-sm btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#detail<?= $a['id'] ?>">
                    Baca
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL DETAIL ARTIKEL -->
    <div class="modal fade" id="detail<?= $a['id'] ?>">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?= htmlspecialchars($a['judul']) ?></h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <?php if ($a['thumbnail']): ?>
                        <img src="../assets/uploads/artikel/<?= $a['thumbnail'] ?>"
                             class="img-fluid rounded mb-3">
                    <?php endif; ?>

                    <div class="mb-2 text-muted small">
                        <i class="fas fa-user me-1"></i><?= $a['penulis'] ?> •
                        <i class="fas fa-calendar me-1"></i><?= date('d F Y', strtotime($a['created_at'])) ?>
                    </div>

                    <hr>

                    <div>
                        <?= nl2br($a['konten']) ?>
                    </div>

                </div>
            </div>
        </div>
    </div>

<?php endforeach; ?>
<?php else: ?>
    <div class="text-center text-muted py-5">
        <i class="fas fa-book-open fa-3x mb-3"></i>
        <p>Belum ada artikel.</p>
    </div>
<?php endif; ?>
</div>

</div>
<script>
document.querySelectorAll('[id^="detail"]').forEach(modal => {
  modal.addEventListener('shown.bs.modal', function () {
    const id = this.id.replace('detail', '');
    fetch('artikel_view.php?id=' + id);
  });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
