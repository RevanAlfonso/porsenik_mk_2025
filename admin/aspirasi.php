<?php
session_start();
require_once '../config/database.php';

// Hanya admin
check_role(['admin']);

$user = get_user_data($pdo);

/* ======================
   SIMPAN TANGGAPAN
====================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aspirasi_id = $_POST['aspirasi_id'];
    $tanggapan   = $_POST['tanggapan'];
    $status      = $_POST['status'];

    // Update status aspirasi
    $stmt = $pdo->prepare("UPDATE aspirasi SET status=? WHERE id=?");
    $stmt->execute([$status, $aspirasi_id]);

    // Simpan tanggapan admin
    $stmt = $pdo->prepare("
        INSERT INTO tanggapan_aspirasi (aspirasi_id, admin_id, tanggapan)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$aspirasi_id, $user['id'], $tanggapan]);

    header("Location: aspirasi.php?success=1");
    exit;
}

/* ======================
   AMBIL DATA ASPIRASI
====================== */
$status   = $_GET['status'] ?? '';
$kategori = $_GET['kategori'] ?? '';

$query = "
    SELECT a.*, u.nama AS pengirim
    FROM aspirasi a
    LEFT JOIN users u ON a.user_id = u.id
";

$where = [];

if ($status)   $where[] = "a.status = :status";
if ($kategori) $where[] = "a.kategori = :kategori";

if ($where) {
    $query .= " WHERE " . implode(" AND ", $where);
}

$query .= " ORDER BY a.tanggal_kirim DESC";

$stmt = $pdo->prepare($query);

if ($status)   $stmt->bindParam(':status', $status);
if ($kategori) $stmt->bindParam(':kategori', $kategori);

$stmt->execute();
$aspirasi = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Aspirasi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body { background:#f5f6fa; }
.status-diterima { background:#eef2ff;color:#4338ca;padding:4px 12px;border-radius:12px }
.status-diproses { background:#eff6ff;color:#1d4ed8;padding:4px 12px;border-radius:12px }
.status-selesai { background:#ecfdf5;color:#047857;padding:4px 12px;border-radius:12px }
</style>
</head>

<body>
<div class="container-fluid p-4">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">
        <i class="fas fa-lightbulb me-2"></i>Kelola Aspirasi
    </h3>
    <a href="index.php" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left me-1"></i>Dashboard
    </a>
</div>

<?php if (isset($_GET['success'])): ?>
<div class="alert alert-success">Tanggapan berhasil dikirim</div>
<?php endif; ?>

<!-- FILTER -->
<form method="GET" class="d-flex gap-2 mb-3">
    <select name="kategori" class="form-select w-auto">
        <option value="">Semua Kategori</option>
        <option value="akademik">Akademik</option>
        <option value="fasilitas">Fasilitas</option>
        <option value="ekstrakurikuler">Ekstrakurikuler</option>
        <option value="lainnya">Lainnya</option>
    </select>

    <select name="status" class="form-select w-auto">
        <option value="">Semua Status</option>
        <option value="diterima">Diterima</option>
        <option value="diproses">Diproses</option>
        <option value="selesai">Selesai</option>
    </select>

    <button class="btn btn-primary">Filter</button>
</form>

<!-- TABEL ASPIRASI -->
<div class="card shadow-sm">
<div class="card-body table-responsive">
<table class="table table-hover align-middle">
<thead>
<tr>
    <th>Pengirim</th>
    <th>Judul</th>
    <th>Kategori</th>
    <th>Status</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php foreach ($aspirasi as $a): ?>
<tr>
    <td>
        <?= $a['is_anonim'] ? '<em>Anonim</em>' : $a['pengirim'] ?>
    </td>
    <td><?= htmlspecialchars($a['judul']) ?></td>
    <td><?= ucfirst($a['kategori']) ?></td>
    <td>
        <span class="status-<?= $a['status'] ?>">
            <?= ucfirst($a['status']) ?>
        </span>
    </td>
    <td><?= date('d/m/Y', strtotime($a['tanggal_kirim'])) ?></td>
    <td>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal<?= $a['id'] ?>">
            Detail
        </button>
    </td>
</tr>

<!-- MODAL DETAIL -->
<div class="modal fade" id="modal<?= $a['id'] ?>">
<div class="modal-dialog modal-lg">
<form method="POST" class="modal-content">
<div class="modal-header">
    <h5 class="modal-title">Detail Aspirasi</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <input type="hidden" name="aspirasi_id" value="<?= $a['id'] ?>">

    <p><strong>Isi Aspirasi:</strong><br><?= nl2br($a['isi_aspirasi']) ?></p>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="diterima">Diterima</option>
            <option value="diproses">Diproses</option>
            <option value="selesai">Selesai</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Tanggapan Admin</label>
        <textarea name="tanggapan" class="form-control" rows="4" required></textarea>
    </div>
</div>

<div class="modal-footer">
    <button class="btn btn-primary">Kirim Tanggapan</button>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
