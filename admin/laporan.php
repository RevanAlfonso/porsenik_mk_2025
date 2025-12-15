<?php
session_start();
require_once '../config/database.php';

// Cek role admin
check_role(['admin']);

$user = get_user_data($pdo);

/* ======================
   HANDLE UPDATE STATUS
====================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['laporan_id'])) {

    $laporan_id  = (int) $_POST['laporan_id'];
    $status_baru = $_POST['status_baru']; // ✅ FIX
    $pesan       = trim($_POST['pesan']);

    // Update status laporan
    $stmt = $pdo->prepare(
        "UPDATE laporan SET status = ? WHERE id = ?"
    );
    $stmt->execute([$status_baru, $laporan_id]);

    // Simpan respon admin
    $stmt = $pdo->prepare("
        INSERT INTO respon_laporan (laporan_id, admin_id, pesan, status_baru)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([
        $laporan_id,
        $user['id'],
        $pesan,
        $status_baru
    ]);

    header("Location: laporan.php?success=1");
    exit;
}

/* ======================
   AMBIL DATA LAPORAN
====================== */
$status_filter = $_GET['status'] ?? '';

$query = "
    SELECT l.*, 
           k.nama_kategori,
           u.nama AS pelapor_nama,
           u.role AS pelapor_role
    FROM laporan l
    JOIN kategori_laporan k ON l.kategori_id = k.id
    JOIN users u ON l.user_id = u.id
";

if ($status_filter) {
    $query .= " WHERE l.status = :status ";
}

$query .= " ORDER BY l.tanggal_laporan DESC";

$stmt = $pdo->prepare($query);

if ($status_filter) {
    $stmt->bindParam(':status', $status_filter);
}

$stmt->execute();
$laporan = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Laporan - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body { background:#f5f6fa; }
.status-pending { background:#fff7ed;color:#c2410c;padding:4px 10px;border-radius:12px }
.status-diproses { background:#eff6ff;color:#1d4ed8;padding:4px 10px;border-radius:12px }
.status-selesai { background:#ecfdf5;color:#047857;padding:4px 10px;border-radius:12px }
.status-ditolak { background:#fef2f2;color:#b91c1c;padding:4px 10px;border-radius:12px }
</style>
</head>

<body>
<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="fas fa-tools me-2"></i>Kelola Laporan</h3>
        <a href="index.php" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Status laporan berhasil diperbarui</div>
    <?php endif; ?>

    <!-- FILTER -->
    <div class="mb-3">
        <form method="GET" class="d-flex gap-2">
            <select name="status" class="form-select w-auto">
                <option value="">Semua Status</option>
                <option value="pending">Pending</option>
                <option value="diproses">Diproses</option>
                <option value="selesai">Selesai</option>
                <option value="ditolak">Ditolak</option>
            </select>
            <button class="btn btn-primary">Filter</button>
        </form>
    </div>

    <!-- TABEL LAPORAN -->
    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Pelapor</th>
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
    <!-- Pelapor -->
    <td>
        <?= htmlspecialchars($lap['pelapor_nama']) ?><br>
        <small class="text-muted"><?= ucfirst($lap['pelapor_role']) ?></small>
    </td>

    <!-- Judul -->
    <td><?= htmlspecialchars($lap['judul']) ?></td>

    <!-- Kategori -->
    <td><?= htmlspecialchars($lap['nama_kategori']) ?></td>

    <!-- PRIORITAS -->
    <td>
        <?php
            $badge = match($lap['prioritas']) {
                'tinggi' => 'danger',
                'sedang' => 'warning',
                default  => 'secondary'
            };
        ?>
        <span class="badge bg-<?= $badge ?>">
            <?= ucfirst($lap['prioritas']) ?>
        </span>
    </td>

    <!-- STATUS -->
    <td>
        <span class="status-<?= $lap['status'] ?>">
            <?= ucfirst($lap['status']) ?>
        </span>
    </td>

    <!-- AKSI -->
    <td>
        <button 
            class="btn btn-sm btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#modal<?= $lap['id'] ?>">
            Detail
        </button>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
            

            </table>
            <?php foreach ($laporan as $lap): ?>
<div class="modal fade" id="modal<?= $lap['id'] ?>" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Laporan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input type="hidden" name="laporan_id" value="<?= $lap['id'] ?>">

        <p><strong>Deskripsi:</strong><br><?= nl2br($lap['deskripsi']) ?></p>

        <div class="mb-3">
          <label>Status Baru</label>
          <select name="status_baru" class="form-select" required>
            <option value="pending">Pending</option>
            <option value="diproses">Diproses</option>
            <option value="selesai">Selesai</option>
            <option value="ditolak">Ditolak</option>
          </select>
        </div>

        <div class="mb-3">
          <label>Pesan Admin</label>
          <textarea name="pesan" class="form-control" required></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary" type="submit">
          Simpan
        </button>
      </div>
    </form>
  </div>
</div>
<?php endforeach; ?>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
