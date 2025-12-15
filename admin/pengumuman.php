<?php
session_start();
require_once '../config/database.php';

// Admin & Guru boleh akses
check_role(['admin', 'guru']);

$user = get_user_data($pdo);

/* ======================
   HANDLE CREATE / UPDATE
====================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul           = $_POST['judul'];
    $isi             = $_POST['isi'];
    $tanggal_mulai   = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'] ?: null;
    $is_penting      = isset($_POST['is_penting']) ? 1 : 0;
    $status          = $_POST['status'];

    if (!empty($_POST['id'])) {
        // UPDATE
        $stmt = $pdo->prepare("
            UPDATE pengumuman 
            SET judul=?, isi=?, is_penting=?, tanggal_mulai=?, tanggal_selesai=?, status=?
            WHERE id=?
        ");
        $stmt->execute([
            $judul, $isi, $is_penting,
            $tanggal_mulai, $tanggal_selesai,
            $status, $_POST['id']
        ]);
    } else {
        // INSERT
        $stmt = $pdo->prepare("
            INSERT INTO pengumuman (user_id, judul, isi, is_penting, tanggal_mulai, tanggal_selesai, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $user['id'], $judul, $isi,
            $is_penting, $tanggal_mulai,
            $tanggal_selesai, $status
        ]);
    }

    header("Location: pengumuman.php?success=1");
    exit;
}

/* ======================
   AMBIL DATA
====================== */
$stmt = $pdo->query("
    SELECT p.*, u.nama AS pembuat
    FROM pengumuman p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
");
$pengumuman = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengumuman</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body { background:#f5f6fa; }
.badge-penting { background:#fee2e2;color:#b91c1c }
.badge-aktif { background:#ecfdf5;color:#047857 }
.badge-nonaktif { background:#fef2f2;color:#991b1b }
</style>
</head>

<body>
<div class="container-fluid p-4">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">
        <i class="fas fa-bullhorn me-2"></i>Pengumuman
    </h3>
    <div>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-1"></i>Tambah
        </button>
        <a href="index.php" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i>Dashboard
        </a>
    </div>
</div>

<?php if (isset($_GET['success'])): ?>
<div class="alert alert-success">Pengumuman berhasil disimpan</div>
<?php endif; ?>

<div class="card shadow-sm">
<div class="card-body table-responsive">
<table class="table table-hover align-middle">
<thead>
<tr>
    <th>Judul</th>
    <th>Pembuat</th>
    <th>Tanggal</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php foreach ($pengumuman as $p): ?>
<tr>
    <td>
        <strong><?= htmlspecialchars($p['judul']) ?></strong><br>
        <?php if ($p['is_penting']): ?>
            <span class="badge badge-penting">PENTING</span>
        <?php endif; ?>
    </td>
    <td><?= $p['pembuat'] ?></td>
    <td>
        <?= date('d/m/Y', strtotime($p['tanggal_mulai'])) ?>
        <?= $p['tanggal_selesai'] ? ' - '.date('d/m/Y', strtotime($p['tanggal_selesai'])) : '' ?>
    </td>
    <td>
        <span class="badge <?= $p['status']=='aktif'?'badge-aktif':'badge-nonaktif' ?>">
            <?= ucfirst($p['status']) ?>
        </span>
    </td>
    <td>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#edit<?= $p['id'] ?>">
            Edit
        </button>
    </td>
</tr>

<!-- MODAL EDIT -->
<div class="modal fade" id="edit<?= $p['id'] ?>">
<div class="modal-dialog modal-lg">
<form method="POST" class="modal-content">
<div class="modal-header">
    <h5 class="modal-title">Edit Pengumuman</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">

<input type="hidden" name="id" value="<?= $p['id'] ?>">

<div class="mb-3">
    <label>Judul</label>
    <input type="text" name="judul" class="form-control" value="<?= $p['judul'] ?>" required>
</div>

<div class="mb-3">
    <label>Isi</label>
    <textarea name="isi" class="form-control" rows="4" required><?= $p['isi'] ?></textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" class="form-control" value="<?= $p['tanggal_mulai'] ?>" required>
    </div>
    <div class="col-md-6 mb-3">
        <label>Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" class="form-control" value="<?= $p['tanggal_selesai'] ?>">
    </div>
</div>

<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-select">
        <option value="aktif" <?= $p['status']=='aktif'?'selected':'' ?>>Aktif</option>
        <option value="nonaktif" <?= $p['status']=='nonaktif'?'selected':'' ?>>Nonaktif</option>
    </select>
</div>

<div class="form-check mb-3">
    <input type="checkbox" name="is_penting" class="form-check-input" <?= $p['is_penting']?'checked':'' ?>>
    <label class="form-check-label">Tandai sebagai penting</label>
</div>

</div>
<div class="modal-footer">
    <button class="btn btn-primary">Simpan</button>
</div>
</form>
</div>
</div>

<?php endforeach; ?>

</tbody>
</table>
</div>
</div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah">
<div class="modal-dialog modal-lg">
<form method="POST" class="modal-content">
<div class="modal-header">
    <h5 class="modal-title">Tambah Pengumuman</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">

<div class="mb-3">
    <label>Judul</label>
    <input type="text" name="judul" class="form-control" required>
</div>

<div class="mb-3">
    <label>Isi</label>
    <textarea name="isi" class="form-control" rows="4" required></textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" class="form-control" required>
    </div>
    <div class="col-md-6 mb-3">
        <label>Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" class="form-control">
    </div>
</div>

<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-select">
        <option value="aktif">Aktif</option>
        <option value="nonaktif">Nonaktif</option>
    </select>
</div>

<div class="form-check mb-3">
    <input type="checkbox" name="is_penting" class="form-check-input">
    <label class="form-check-label">Tandai sebagai penting</label>
</div>

</div>
<div class="modal-footer">
    <button class="btn btn-primary">Simpan</button>
</div>
</form>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
