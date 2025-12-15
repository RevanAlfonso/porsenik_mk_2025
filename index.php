<?php
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    switch ($_SESSION['role']) {
        case 'admin':
            header("Location: admin/index.php");
            break;
        case 'guru':
            header("Location: guru/index.php");
            break;
        case 'siswa':
            header("Location: siswa/index.php");
            break;
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GASKEUN MK - Smart School Help & Aspiration System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #F5F7FB;
        color: #1F2937;
    }

    /* HERO */
    .hero-section {
        background: #FFFFFF;
        min-height: 100vh;
        display: flex;
        align-items: center;
        border-bottom: 1px solid #E5E9F2;
    }

    .hero-section h1 {
        color: #1F2937;
    }

    .hero-section h5 {
        color: #6B7280;
    }

    .hero-section p {
        color: #4B5563;
    }

    /* BUTTON */
    .btn-main {
        background: #4F6EF7;
        border: none;
        padding: 14px 36px;
        font-size: 1rem;
        border-radius: 10px;
        color: #fff;
        font-weight: 600;
        transition: .2s ease;
    }

    .btn-main:hover {
        background: #3F5AE0;
        box-shadow: 0 8px 20px rgba(79,110,247,.3);
    }

    /* FEATURE */
    .feature-card {
        background: #FFFFFF;
        border-radius: 14px;
        padding: 30px 25px;
        height: 100%;
        border: 1px solid #E5E9F2;
        transition: .25s ease;
    }

    .feature-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0,0,0,.06);
    }

    .feature-icon {
        width: 70px;
        height: 70px;
        border-radius: 12px;
        background: #EEF2FF;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: #4F6EF7;
        margin: 0 auto 20px;
    }

    /* STATS */
    .stats-icon {
        color: #4F6EF7;
    }

    /* CTA */
    .cta-section {
        background: #4F6EF7;
        color: #fff;
    }

    .cta-section p {
        color: #E0E7FF;
    }

    /* FOOTER */
    footer {
        background: #111827;
    }
</style>

</head>
<body>
<!-- Hero Section -->
<section class="hero-section py-5">
    <div class="container">
        <div class="row align-items-center min-vh-100">
            
            <!-- Left Content -->
            <div class="col-lg-6 text-center text-lg-start">
                <!-- <img src="./assets/img/logo.png" alt="Logo GASKEUN MK" class="mb-4" style="max-width:120px;"> -->
                
                <h1 class="fw-bold display-4 mb-3">
                    GASKEUN MK
                </h1>
                
                <h5 class="text-muted mb-4">
                    Smart School Help & Aspiration System
                </h5>
                
                <p class="lead mb-4">
                    Platform terpadu untuk <strong>pelaporan masalah sekolah</strong>, 
                    <strong>penyampaian aspirasi</strong>, <strong>pengumuman resmi</strong>, 
                    dan <strong>panduan sekolah</strong> dalam satu sistem yang cepat dan terorganisir.
                </p>
                
                <div class="d-flex justify-content-center justify-content-lg-start">
                    <a href="auth/login.php" class="btn btn-main btn-lg px-4">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Masuk Sekarang
                    </a>
                </div>
            </div>

            <!-- Right Icon -->
            <div class="col-lg-6 d-none d-lg-block text-center">
            <i class="fas fa-laptop fa-8x text-muted opacity-50"></i>
            </div>

        </div>
    </div>
</section>

    
    <!-- Features Section -->
    <section class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Fitur Unggulan</h2>
                <p class="text-muted">Solusi lengkap untuk kebutuhan sekolah modern</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon icon-1">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h5 class="text-center fw-bold mb-3">Help Center</h5>
                        <p class="text-center text-muted">
                            Laporkan masalah fasilitas, IT, kebersihan, dan lainnya dengan mudah dan cepat.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon icon-2">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h5 class="text-center fw-bold mb-3">Aspirasi & Saran</h5>
                        <p class="text-center text-muted">
                            Sampaikan aspirasi dan saran untuk kemajuan sekolah. Bisa anonim!
                        </p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon icon-3">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h5 class="text-center fw-bold mb-3">Pengumuman</h5>
                        <p class="text-center text-muted">
                            Dapatkan informasi pengumuman sekolah secara real-time dan terorganisir.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon icon-4">
                            <i class="fas fa-book"></i>
                        </div>
                        <h5 class="text-center fw-bold mb-3">Knowledge Base</h5>
                        <p class="text-center text-muted">
                            Akses panduan, SOP, tata tertib, dan informasi penting sekolah.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Stats Section -->
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="p-4">
                    <i class="fas fa-users fa-3x stats-icon mb-3"></i>
                    <h2 class="fw-bold">3 Role</h2>
                        <p class="text-muted">Admin, Guru, Siswa</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="p-4">
                        <i class="fas fa-clipboard-check fa-3x text-success mb-3"></i>
                        <h2 class="fw-bold">6 Kategori</h2>
                        <p class="text-muted">Laporan Terorganisir</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="p-4">
                        <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                        <h2 class="fw-bold">Real-time</h2>
                        <p class="text-muted">Tracking & Dashboard</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="py-5 cta-section" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <div class="container py-5 text-center">
            <h2 class="fw-bold mb-4">Siap Menggunakan GASKEUN MK?</h2>
            <p class="lead mb-4">Bergabunglah dengan sistem manajemen sekolah yang modern dan efisien</p>
            <a href="auth/login.php" class="btn btn-light btn-lg px-5">
                <i class="fas fa-rocket me-2"></i>Mulai Sekarang
            </a>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-0">
                <i class="fas fa-school me-2"></i>
                &copy; 2024 GASKEUN MK - Smart School Help & Aspiration System
            </p>
            <small class="text-muted">Dibuat untuk Lomba Pemrograman Web Tingkat Sekolah</small>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>