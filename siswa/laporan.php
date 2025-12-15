<?php
session_start();
require_once '../config/database.php';

check_role(['siswa','guru']);
$user = get_user_data($pdo);

$success = '';
$error = '';

/* ======================
   SUBMIT LAPORAN
====================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_laporan'])) {

    $foto = null;
    if (!empty($_FILES['foto_bukti']['name'])) {
        $upload = upload_file($_FILES['foto_bukti'], 'reports');
        if ($upload['success']) {
            $foto = $upload['filename'];
        } else {
            $error = $upload['message'];
        }
    }

    if (!$error) {
        $stmt = $pdo->prepare("
            INSERT INTO laporan 
            (user_id,kategori_id,judul,deskripsi,lokasi,prioritas,foto_bukti)
            VALUES (?,?,?,?,?,?,?)
        ");
        $stmt->execute([
            $user['id'],
            $_POST['kategori_id'],
            $_POST['judul'],
            $_POST['deskripsi'],
            $_POST['lokasi'],
            $_POST['prioritas'],
            $foto
        ]);
        $success = "Laporan berhasil dikirim";
    }
}

/* ======================
   DATA KATEGORI
====================== */
$kategori = $pdo->query("SELECT * FROM kategori_laporan ORDER BY nama_kategori")->fetchAll();

/* ======================
   DATA LAPORAN SAYA
====================== */
$stmt = $pdo->prepare("
    SELECT l.*, k.nama_kategori
    FROM laporan l
    JOIN kategori_laporan k ON l.kategori_id = k.id
    WHERE l.user_id = ?
    ORDER BY l.tanggal_laporan DESC
");
$stmt->execute([$user['id']]);
$laporan = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Saya</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f5f6fa; }
.status-pending{background:#fff7ed;color:#c2410c;padding:4px 10px;border-radius:12px}
.status-diproses{background:#eff6ff;color:#1d4ed8;padding:4px 10px;border-radius:12px}
.status-selesai{background:#ecfdf5;color:#047857;padding:4px 10px;border-radius:12px}

.prio-rendah{background:#e5e7eb;color:#374151;padding:3px 10px;border-radius:12px}
.prio-sedang{background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:12px}
.prio-tinggi{background:#fee2e2;color:#991b1b;padding:3px 10px;border-radius:12px}

.thumb {
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
    border:1px solid #ddd;
}

/* ===== FEED STYLE ===== */
.feed-card {
    background:#fff;
    border-radius:16px;
    padding:16px;
    margin-bottom:16px;
    box-shadow:0 8px 20px rgba(0,0,0,.05);
    transition:.2s;
}
.feed-card:hover {
    transform:translateY(-2px);
}

.feed-header {
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.feed-title {
    font-weight:600;
    font-size:16px;
}

.feed-meta {
    font-size:13px;
    color:#6b7280;
}

.feed-body {
    margin-top:10px;
    font-size:14px;
    color:#374151;
}

.feed-footer {
    margin-top:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.feed-badges span {
    margin-right:6px;
}

/* ===== MODAL STYLE ===== */
.modal-content {
    border-radius:18px;
}

.modal-header {
    border-bottom:none;
}

.modal-body {
    max-height:70vh;
    overflow-y:auto;
}

.img-proof {
    max-height:260px;
    object-fit:cover;
    border-radius:14px;
}

</style>
</head>

<body>
<div class="container-fluid p-4">

<h3 class="fw-bold mb-4">Laporan Masalah</h3>

<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<!-- FORM LAPORAN -->
<div class="card shadow-sm mb-4">
<div class="card-body">
<h5 class="fw-semibold mb-3">Buat Laporan</h5>

<form method="POST" enctype="multipart/form-data">
<div class="row">
    <div class="col-md-6 mb-3">
        <label>Kategori</label>
        <select name="kategori_id" class="form-select" required>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
            <?php endforeach ?>
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label>Prioritas</label>
        <select name="prioritas" class="form-select">
            <option value="rendah">Rendah</option>
            <option value="sedang" selected>Sedang</option>
            <option value="tinggi">Tinggi</option>
        </select>
    </div>
</div>

<div class="mb-3">
    <label>Judul</label>
    <input type="text" name="judul" class="form-control" required>
</div>

<div class="mb-3">
    <label>Lokasi</label>
    <input type="text" name="lokasi" class="form-control">
</div>

<div class="mb-3">
    <label>Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
</div>

<div class="mb-3">
    <label>Foto Bukti</label>
    <input type="file" name="foto_bukti" class="form-control">
</div>

<button name="submit_laporan" class="btn btn-primary">Kirim Laporan</button>
</form>
</div>
</div>

<!-- TABEL LAPORAN -->
<div class="card shadow-sm">
<div class="card-body table-responsive">
<table class="table table-hover align-middle">
<thead>
<tr>
    <th>Foto</th>
    <th>Tanggal</th>
    <th>Judul</th>
    <th>Kategori</th>
    <th>Prioritas</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php foreach ($laporan as $lap): ?>
<tr>
    <td>
        <?php if ($lap['foto_bukti']): ?>
            <img src="../assets/uploads/reports/<?= $lap['foto_bukti'] ?>" class="thumb">
        <?php else: ?>
            <span class="text-muted">-</span>
        <?php endif ?>
    </td>
    <td><?= date('d/m/Y',strtotime($lap['tanggal_laporan'])) ?></td>
    <td><?= htmlspecialchars($lap['judul']) ?></td>
    <td><?= $lap['nama_kategori'] ?></td>
    <td><span class="prio-<?= $lap['prioritas'] ?>"><?= ucfirst($lap['prioritas']) ?></span></td>
    <td><span class="status-<?= $lap['status'] ?>"><?= ucfirst($lap['status']) ?></span></td>
    <td>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
            data-bs-target="#detail<?= $lap['id'] ?>">Detail</button>
    </td>
</tr>

<!-- MODAL -->
<div class="modal fade" id="detail<?= $lap['id'] ?>">
<div class="modal-dialog modal-lg">
<div class="modal-content">
<div class="modal-header">
    <h5>Detail Laporan</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">

<!-- INFO UTAMA -->
<div class="row mb-3">
    <div class="col-md-6">
        <strong>Tanggal Laporan</strong><br>
        <?= date('d F Y H:i', strtotime($lap['tanggal_laporan'])) ?>
    </div>
    <div class="col-md-6">
        <strong>Status Saat Ini</strong><br>
        <span class="status-<?= $lap['status'] ?>">
            <?= ucfirst($lap['status']) ?>
        </span>
    </div>
</div>

<hr>

<div class="row mb-3">
    <div class="col-md-6">
        <strong>Kategori</strong><br>
        <?= $lap['nama_kategori'] ?>
    </div>
    <div class="col-md-6">
        <strong>Prioritas</strong><br>
        <span class="prio-<?= $lap['prioritas'] ?>">
            <?= ucfirst($lap['prioritas']) ?>
        </span>
    </div>
</div>

<hr>

<!-- JUDUL -->
<div class="mb-3">
    <strong>Judul Laporan</strong><br>
    <?= htmlspecialchars($lap['judul']) ?>
</div>

<!-- DESKRIPSI -->
<div class="mb-3">
    <strong>Deskripsi Lengkap</strong><br>
    <?= nl2br(htmlspecialchars($lap['deskripsi'])) ?>
</div>

<!-- LOKASI -->
<div class="mb-3">
    <strong>Lokasi</strong><br>
    <?= $lap['lokasi'] ?: '-' ?>
</div>

<hr>

<!-- FOTO BUKTI -->
<div class="mb-3">
    <strong>Foto Bukti</strong><br>
    <?php if ($lap['foto_bukti']): ?>
        <img 
            src="../assets/uploads/reports/<?= $lap['foto_bukti'] ?>" 
            class="img-fluid rounded shadow-sm"
            style="max-height:300px"
        >
    <?php else: ?>
        <span class="text-muted">Tidak ada foto</span>
    <?php endif ?>
</div>

<?php
/* ======================
   RIWAYAT RESPON ADMIN
====================== */
$stmt = $pdo->prepare("
    SELECT r.*, u.nama AS admin_nama
    FROM respon_laporan r
    JOIN users u ON r.admin_id = u.id
    WHERE r.laporan_id = ?
    ORDER BY r.tanggal_respon ASC
");
$stmt->execute([$lap['id']]);
$respon = $stmt->fetchAll();
?>

<?php if ($respon): ?>
<hr>
<strong>Riwayat Tanggapan Admin</strong>

<?php foreach ($respon as $r): ?>
    <div class="alert alert-info mt-2">
        <div class="d-flex justify-content-between">
            <strong><?= $r['admin_nama'] ?></strong>
            <small class="text-muted">
                <?= date('d/m/Y H:i', strtotime($r['tanggal_respon'])) ?>
            </small>
        </div>
        <div class="mt-1">
            <?= nl2br(htmlspecialchars($r['pesan'])) ?>
        </div>

        <?php if (!empty($r['status_baru'])): ?>
            <small class="text-muted">
                Status diubah menjadi:
                <span class="status-<?= $r['status_baru'] ?>">
                    <?= ucfirst($r['status_baru']) ?>
                </span>
            </small>
        <?php endif ?>
    </div>
<?php endforeach ?>

<?php else: ?>
<hr>
<p class="text-muted">Belum ada tanggapan dari admin.</p>
<?php endif ?>

</div>


</div>
</div>
</div>
</div>

<?php endforeach ?>
</tbody>
</table>
</div>
</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
