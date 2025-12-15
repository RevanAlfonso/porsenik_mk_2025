<?php
session_start();
require_once '../config/database.php';
check_role(['siswa']);
$user = get_user_data($pdo);

$id = $_GET['id'];
$data = $pdo->prepare("SELECT * FROM aspirasi WHERE id=? AND user_id=?");
$data->execute([$id, $user['id']]);
$a = $data->fetch();

if (!$a) die("Akses ditolak");

if ($_POST) {
    $pdo->prepare("
        UPDATE aspirasi SET judul=?, isi_aspirasi=?, kategori=?, is_anonim=?
        WHERE id=?
    ")->execute([
        $_POST['judul'],
        $_POST['isi'],
        $_POST['kategori'],
        isset($_POST['anonim']) ? 1 : 0,
        $id
    ]);
    header("Location: aspirasi.php");
}
?>
<form method="post">
<input name="judul" value="<?= $a['judul'] ?>" class="form-control mb-2">
<textarea name="isi" class="form-control mb-2"><?= $a['isi_aspirasi'] ?></textarea>
<button class="btn btn-warning">Update</button>
</form>
