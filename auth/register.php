<?php
session_start();
require_once '../config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama     = clean_input($_POST['nama']);
    $email    = clean_input($_POST['email']);
    $password = $_POST['password'];
    $role     = $_POST['role'];
    $kelas    = clean_input($_POST['kelas'] ?? null);
    $nip      = clean_input($_POST['nip'] ?? null);

    // ===== VALIDASI UMUM =====
    if (empty($nama) || empty($email) || empty($password) || empty($role)) {
        $error = 'Semua field wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } elseif (!in_array($role, ['admin', 'guru', 'siswa'])) {
        $error = 'Role tidak valid!';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter!';
    }

    // ===== VALIDASI ROLE =====
    elseif ($role === 'siswa' && empty($kelas)) {
        $error = 'Kelas wajib diisi untuk siswa!';
    } elseif ($role === 'guru' && empty($nip)) {
        $error = 'NIP wajib diisi untuk guru!';
    }

    else {
        // Cek email unik
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $error = 'Email sudah terdaftar!';
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users 
                (nama, email, password, role, kelas, nip, status, created_at)
                VALUES 
                (:nama, :email, :password, :role, :kelas, :nip, 'aktif', NOW())
            ");

            $stmt->execute([
                ':nama'     => $nama,
                ':email'    => $email,
                ':password' => $hashed_password,
                ':role'     => $role,
                ':kelas'    => $role === 'siswa' ? $kelas : null,
                ':nip'      => $role === 'guru'  ? $nip   : null
            ]);

            $success = 'Registrasi berhasil! Silakan login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register - GASKEUN MK</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow-sm p-4 rounded-4">
    <h4 class="fw-bold text-center mb-3">Registrasi Akun</h4>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?= $success ?> <br>
            <a href="login.php">Login sekarang</a>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" id="role" required>
                <option value="">-- Pilih Role --</option>
                <option value="siswa">Siswa</option>
                <option value="guru">Guru</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <!-- KHUSUS SISWA -->
        <div class="mb-3 d-none" id="kelasField">
            <label class="form-label">Kelas</label>
            <input type="text" name="kelas" class="form-control" placeholder="Contoh: X RPL 1">
        </div>

        <!-- KHUSUS GURU -->
        <div class="mb-3 d-none" id="nipField">
            <label class="form-label">NIP</label>
            <input type="text" name="nip" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Daftar
        </button>
    </form>
</div>

</div>
</div>
</div>

<script>
const roleSelect = document.getElementById('role');
const kelasField = document.getElementById('kelasField');
const nipField   = document.getElementById('nipField');

roleSelect.addEventListener('change', function () {
    kelasField.classList.add('d-none');
    nipField.classList.add('d-none');

    if (this.value === 'siswa') {
        kelasField.classList.remove('d-none');
    } else if (this.value === 'guru') {
        nipField.classList.remove('d-none');
    }
});
</script>

</body>
</html>
