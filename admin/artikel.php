<?php
session_start();
require_once '../config/database.php';

// Admin & Guru
check_role(['admin','guru']);

$user = get_user_data($pdo);

/* ======================
   HANDLE CREATE / UPDATE
====================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul    = $_POST['judul'];
    $konten   = $_POST['konten'];
    $kategori = $_POST['kategori'];
    $status   = $_POST['status'];

    /* ==== UPLOAD THUMBNAIL ==== */
    $thumbnail = null;
    if (!empty($_FILES['thumbnail']['name'])) {
        $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $thumbnail = 'thumb_' . time() . '.' . $ext;
        move_uploaded_file(
            $_FILES['thumbnail']['tmp_name'],
            '../uploads/artikel/' . $thumbnail
        );
    }

    if (!empty($_POST['id'])) {
        // UPDATE
        $sql = "
            UPDATE artikel 
            SET judul=?, konten=?, kategori=?, status=?"
            . ($thumbnail ? ", thumbnail=?" : "") .
            " WHERE id=?
        ";

        $params = [$judul, $konten, $kategori, $status];
        if ($thumbnail) $params[] = $thumbnail;
        $params[] = $_POST['id'];

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else {
        // INSERT
        $stmt = $pdo->prepare("
            INSERT INTO artikel (user_id, judul, konten, kategori, thumbnail, status)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $user['id'], $judul, $konten,
            $kategori, $thumbnail, $status
        ]);
    }

    header("Location: artikel.php?success=1");
    exit;
}

/* ======================
   AMBIL ARTIKEL
====================== */
$stmt = $pdo->query("
    SELECT a.*, u.nama AS penulis
    FROM artikel a
    JOIN users u ON a.user_id = u.id
    ORDER BY a.created_at DESC
");
$artikel = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Artikel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body { background:#f5f6fa; }
.thumb { width:60px;height:40px;object-fit:cover;border-radius:6px }
.badge-pub { background:#ecfdf5;color:#047857 }
.badge-draft { background:#fef2f2;color:#b91c1c }
</style>
</head>

<body>
<div class="container-fluid p-4">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">
        <i class="fas fa-book me-2"></i>Artikel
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
<div class="alert alert-success">Artikel berhasil disimpan</div>
<?php endif; ?>

<div class="card shadow-sm">
<div class="card-body table-responsive">
<table class="table table-hover align-middle">
<thead>
<tr>
    <th>Thumbnail</th>
    <th>Judul</th>
    <th>Kategori</th>
    <th>Status</th>
    <th>Penulis</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php foreach ($artikel as $a): ?>
<tr>
    <td>
        <?php if ($a['thumbnail']): ?>
            <img src="../uploads/artikel/<?= $a['thumbnail'] ?>" class="thumb">
        <?php else: ?>
            <span class="text-muted">-</span>
        <?php endif; ?>
    </td>
    <td><?= htmlspecialchars($a['judul']) ?></td>
    <td><?= ucfirst(str_replace('_',' ',$a['kategori'])) ?></td>
    <td>
        <span class="badge <?= $a['status']=='published'?'badge-pub':'badge-draft' ?>">
            <?= ucfirst($a['status']) ?>
        </span>
    </td>
    <td><?= $a['penulis'] ?></td>
    <td>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#edit<?= $a['id'] ?>">
            Edit
        </button>
    </td>
</tr>

<!-- MODAL EDIT -->
<div class="modal fade" id="edit<?= $a['id'] ?>">
<div class="modal-dialog modal-lg">
<form method="POST" enctype="multipart/form-data" class="modal-content">
<div class="modal-header">
    <h5 class="modal-title">Edit Artikel</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">

<input type="hidden" name="id" value="<?= $a['id'] ?>">

<div class="mb-3">
    <label>Judul</label>
    <input type="text" name="judul" class="form-control" value="<?= $a['judul'] ?>" required>
</div>

<div class="mb-3">
    <label>Konten</label>
    <textarea name="konten" rows="6" class="form-control" required><?= $a['konten'] ?></textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Kategori</label>
        <select name="kategori" class="form-select">
            <option value="sop">SOP</option>
            <option value="tata_tertib">Tata Tertib</option>
            <option value="panduan_fasilitas">Panduan Fasilitas</option>
            <option value="lainnya">Lainnya</option>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="published">Published</option>
            <option value="draft">Draft</option>
        </select>
    </div>
</div>

<div class="mb-3">
    <label>Thumbnail</label>
    <input type="file" name="thumbnail" class="form-control">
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
<form method="POST" enctype="multipart/form-data" class="modal-content">
<div class="modal-header">
    <h5 class="modal-title">Tambah Artikel</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">

<div class="mb-3">
    <label>Judul</label>
    <input type="text" name="judul" class="form-control" required>
</div>

<div class="mb-3">
    <label>Konten</label>
    <textarea name="konten" rows="6" class="form-control" required></textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Kategori</label>
        <select name="kategori" class="form-select">
            <option value="sop">SOP</option>
            <option value="tata_tertib">Tata Tertib</option>
            <option value="panduan_fasilitas">Panduan Fasilitas</option>
            <option value="lainnya">Lainnya</option>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="published">Published</option>
            <option value="draft">Draft</option>
        </select>
    </div>
</div>

<div class="mb-3">
    <label>Thumbnail</label>
    <input type="file" name="thumbnail" class="form-control">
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
