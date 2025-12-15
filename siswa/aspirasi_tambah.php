<?php
session_start();
require_once '../config/database.php';
check_role(['siswa']);
$user = get_user_data($pdo);

if ($_POST) {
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
    header("Location: aspirasi.php");
}
?>
<form method="post">
<h3>Tulis Aspirasi</h3>
<input name="judul" class="form-control mb-2" placeholder="Judul" required>
<textarea name="isi" class="form-control mb-2" placeholder="Isi aspirasi" required></textarea>
<select name="kategori" class="form-control mb-2">
    <option>akademik</option>
    <option>fasilitas</option>
    <option>ekstrakurikuler</option>
    <option>lainnya</option>
</select>
<label><input type="checkbox" name="anonim"> Kirim sebagai anonim</label><br>
<button class="btn btn-primary mt-2">Kirim</button>
</form>
