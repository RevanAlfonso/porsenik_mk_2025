<?php
session_start();
require_once '../config/database.php';

check_role(['siswa']);
$user = get_user_data($pdo);

/* ===== VOTE ===== */
if (isset($_POST['vote'])) {
    $pdo->prepare("
        INSERT INTO aspirasi_votes (aspirasi_id, user_id, vote)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE vote=VALUES(vote)
    ")->execute([
        $_POST['aspirasi_id'],
        $user['id'],
        $_POST['vote']
    ]);
    header("Location: aspirasi.php");
    exit;
}

/* ===== DATA ===== */
$data = $pdo->query("
    SELECT a.*,
    (SELECT COUNT(*) FROM aspirasi_votes v WHERE v.aspirasi_id=a.id AND v.vote='up') upvote,
    (SELECT COUNT(*) FROM aspirasi_votes v WHERE v.aspirasi_id=a.id AND v.vote='down') downvote
    FROM aspirasi a
    ORDER BY tanggal_kirim DESC
")->fetchAll();

if (isset($_POST['simpan_aspirasi'])) {
    $pdo->prepare("
        INSERT INTO aspirasi (user_id, judul, isi_aspirasi, kategori, is_anonim)
        VALUES (?, ?, ?, ?, ?)
    ")->execute([
        $user['id'],
        $_POST['judul'],
        $_POST['isi'],
        $_POST['kategori'],
        isset($_POST['anonim']) ? 1 : 0
    ]);

    header("Location: aspirasi.php?success=1");
    exit;
}


?>
<!DOCTYPE html>
<html>
<head>
<title>Aspirasi Siswa</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4>💡 Aspirasi Siswa</h4>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAspirasi">
    + Tulis Aspirasi
</button>

    </div>

    <!-- ===== MODAL TAMBAH ASPIRASI ===== -->
<div class="modal fade" id="modalAspirasi" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form method="post" action="aspirasi.php">
        <div class="modal-header">
          <h5 class="modal-title">💡 Tulis Aspirasi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Judul Aspirasi</label>
            <input type="text" name="judul" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Isi Aspirasi</label>
            <textarea name="isi" class="form-control" rows="4" required></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select">
              <option value="akademik">Akademik</option>
              <option value="fasilitas">Fasilitas</option>
              <option value="ekstrakurikuler">Ekstrakurikuler</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>

          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="anonim" id="anonim">
            <label class="form-check-label" for="anonim">
              Kirim sebagai anonim
            </label>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" name="simpan_aspirasi" class="btn btn-primary">
            Kirim Aspirasi
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php foreach($data as $a): ?>
<div class="card mb-3 shadow-sm">
    <div class="card-body">
        <span class="badge bg-info"><?= ucfirst($a['kategori']) ?></span>
        <span class="badge bg-secondary"><?= $a['status'] ?></span>

        <h5 class="mt-2"><?= htmlspecialchars($a['judul']) ?></h5>
        <p><?= nl2br(htmlspecialchars($a['isi_aspirasi'])) ?></p>

        <div class="d-flex gap-2">
            <form method="post">
                <input type="hidden" name="aspirasi_id" value="<?= $a['id'] ?>">
                <button name="vote" value="up" class="btn btn-sm btn-outline-success">
                    👍 <?= $a['upvote'] ?>
                </button>
            </form>

            <form method="post">
                <input type="hidden" name="aspirasi_id" value="<?= $a['id'] ?>">
                <button name="vote" value="down" class="btn btn-sm btn-outline-danger">
                    👎 <?= $a['downvote'] ?>
                </button>
            </form>

            <?php if ($a['user_id'] == $user['id']): ?>
                <a href="aspirasi_edit.php?id=<?= $a['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                <button onclick="hapusAspirasi(<?= $a['id'] ?>)"
        class="btn btn-sm btn-danger">
    Hapus
</button>

            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php if (isset($_GET['success'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Aspirasi terkirim!',
    text: 'Terima kasih sudah menyampaikan pendapatmu 🙌',
    timer: 2000,
    showConfirmButton: false
});
</script>
<script>
function hapusAspirasi(id) {
    Swal.fire({
        title: 'Hapus Aspirasi?',
        text: 'Aspirasi ini akan dihapus permanen',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = 'aspirasi_hapus.php?id=' + id;
        }
    });
}
</script>
<script>
const modal = document.getElementById('modalAspirasi');
if (modal) {
    modal.addEventListener('shown.bs.modal', () => {
        modal.querySelector('input[name="judul"]').focus();
    });
}
</script>

<?php endif ?>

</div>
</body>
</html>
