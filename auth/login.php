<?php
session_start();
require_once '../config/database.php';

/* =========================
   JIKA SUDAH LOGIN → REDIRECT
   ========================= */
if (is_logged_in()) {
    switch ($_SESSION['role']) {
        case 'admin':
            header("Location: ../admin/index.php");
            break;
        case 'guru':
            header("Location: ../guru/index.php");
            break;
        case 'siswa':
            header("Location: ../siswa/index.php");
            break;
    }
    exit();
}

$error = '';

/* =========================
   PROSES LOGIN
   ========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = clean_input($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'aktif'");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['email']   = $user['email'];
        $_SESSION['role']    = $user['role'];

        switch ($user['role']) {
            case 'admin':
                header("Location: ../admin/index.php");
                break;
            case 'guru':
                header("Location: ../guru/index.php");
                break;
            case 'siswa':
                header("Location: ../siswa/index.php");
                break;
        }
        exit();

    } else {
        $error = 'Email atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - GASKEUN MK</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{
    min-height:100vh;
    background:#F5F7FB;
    display:flex;
    align-items:center;
    justify-content:center;
}

.login-container{
    background:#fff;
    border-radius:16px;
    max-width:900px;
    width:100%;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
    overflow:hidden;
}

.login-left{
    background:#F8FAFF;
    padding:60px 45px;
    border-right:1px solid #E5E9F2;
}

.login-right{
    padding:60px 45px;
}

.form-control:focus{
    border-color:#4F6EF7;
    box-shadow:0 0 0 .15rem rgba(79,110,247,.25);
}

.btn-login{
    background:#4F6EF7;
    border:none;
    padding:12px;
    font-weight:600;
}

.btn-login:hover{
    background:#3F5AE0;
}

@media(max-width:768px){
    .login-left{display:none;}
}
</style>
</head>

<body>

<div class="container px-3">
<div class="row login-container">

    <!-- LEFT -->
    <div class="col-md-6 login-left">
        <div class="text-center mb-4">
            <i class="fas fa-school fa-3x text-primary mb-3"></i>
            <h3 class="fw-bold">GASKEUN MK</h3>
            <p class="text-muted small">Smart School Help & Aspiration System</p>
        </div>

        <ul class="list-unstyled small mt-4">
            <li class="mb-2"><i class="fas fa-check text-primary me-2"></i>Help Center Sekolah</li>
            <li class="mb-2"><i class="fas fa-check text-primary me-2"></i>Aspirasi & Saran</li>
            <li class="mb-2"><i class="fas fa-check text-primary me-2"></i>Pengumuman Resmi</li>
            <li class="mb-2"><i class="fas fa-check text-primary me-2"></i>Knowledge Base</li>
        </ul>
    </div>

    <!-- RIGHT -->
    <div class="col-md-6 login-right">
        <h4 class="fw-bold mb-2">Masuk Akun</h4>
        <p class="text-muted mb-4">Gunakan akun resmi sekolah</p>

        <form method="POST" id="loginForm">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-login w-100 text-white">
                <i class="fas fa-sign-in-alt me-2"></i>Masuk
            </button>
        </form>

        <div class="mt-4 small bg-light p-3 rounded">
            <strong>Akun Demo</strong><br>
            Admin: admin@gaskeun.sch.id / admin123<br>
            Guru: budi.guru@gaskeun.sch.id / guru123<br>
            Siswa: ahmad.siswa@gaskeun.sch.id / siswa123
        </div>

        <div class="text-center mt-4">
            <a href="../index.php" class="text-decoration-none text-primary">
                ← Kembali ke Beranda
            </a>
        </div>
    </div>

</div>
</div>

<!-- ======================
     SWEETALERT SCRIPT
     ====================== -->
<script>
// LOADING SAAT SUBMIT
document.getElementById('loginForm').addEventListener('submit', function () {
    Swal.fire({
        title: 'Memverifikasi akun...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => Swal.showLoading()
    });
});
</script>

<?php if ($error): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Login Gagal',
    text: <?= json_encode($error) ?>
});
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
