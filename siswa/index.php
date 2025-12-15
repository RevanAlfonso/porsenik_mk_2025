<?php
session_start();
require_once '../config/database.php';

check_role(['siswa']);

$user = get_user_data($pdo);
$stats = get_dashboard_stats($pdo, 'siswa', $user['id']);

// Ambil pengumuman aktif
$stmt = $pdo->query("
    SELECT * FROM pengumuman 
    WHERE status = 'aktif' 
    AND tanggal_mulai <= CURDATE()
    AND (tanggal_selesai IS NULL OR tanggal_selesai >= CURDATE())
    ORDER BY is_penting DESC, tanggal_mulai DESC
    LIMIT 5
");
$pengumuman_list = $stmt->fetchAll();

// Ambil laporan terbaru siswa
$stmt = $pdo->prepare("
    SELECT l.*, k.nama_kategori, k.icon 
    FROM laporan l
    JOIN kategori_laporan k ON l.kategori_id = k.id
    WHERE l.user_id = ?
    ORDER BY l.tanggal_laporan DESC
    LIMIT 5
");
$stmt->execute([$user['id']]);
$laporan_terbaru = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - GASKEUN MK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
body {
    background: #f8f9fa;
}

/* ===== SIDEBAR ===== */
.sidebar {
    min-height: 100vh;
    background: #ffffff;
    border-right: 1px solid #e5e7eb;
    color: #212529;
}

.sidebar h5,
.sidebar p,
.sidebar small {
    color: #212529;
}

.sidebar .nav-link {
    color: #6c757d;
    padding: 12px 16px;
    border-radius: 6px;
    margin: 4px 0;
    font-weight: 500;
}

.sidebar .nav-link:hover,
.sidebar .nav-link.active {
    background: #eef2ff;
    color: #4f46e5;
}

/* ===== STAT CARD ===== */
.stat-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #e5e7eb;
    color: #212529;
}

.stat-card i {
    color: #4f46e5;
    opacity: 0.25;
}

/* ===== CARD ===== */
.card {
    border-radius: 12px;
    border: 1px solid #e5e7eb;
}

.card-header {
    background: #ffffff;
    border-bottom: 1px solid #e5e7eb;
    font-weight: 600;
}

/* ===== PENGUMUMAN ===== */
.pengumuman-card {
    border-left: 3px solid #4f46e5;
    margin-bottom: 12px;
}

.pengumuman-penting {
    border-left-color: #dc2626;
    background: #fef2f2;
}

/* ===== STATUS BADGE ===== */
.status-badge {
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 500;
}

.status-pending {
    background: #fff7ed;
    color: #c2410c;
}

.status-diproses {
    background: #eff6ff;
    color: #1d4ed8;
}

.status-selesai {
    background: #ecfdf5;
    color: #047857;
}

    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3" style="width: 250px;">
            <div class="text-center mb-4">
            <i class="fas fa-school fa-lg mb-2 text-primary"></i>
            <h5 class="fw-bold">GASKEUN MK</h5>
                <p class="small mb-0"><?php echo $user['nama']; ?></p>
                <small><?php echo $user['kelas']; ?></small>
            </div>
            
            <nav class="nav flex-column">
                <a href="index.php" class="nav-link active"><i class="fas fa-home me-2"></i>Dashboard</a>
                <a href="laporan.php" class="nav-link"><i class="fas fa-tools me-2"></i>Laporan</a>
                <a href="aspirasi.php" class="nav-link"><i class="fas fa-lightbulb me-2"></i>Aspirasi</a>
                <a href="pengumuman.php" class="nav-link"><i class="fas fa-bullhorn me-2"></i>Pengumuman</a>
                <a href="artikel.php" class="nav-link"><i class="fas fa-book me-2"></i>Artikel</a>
                <hr class="bg-white">
                <a href="../auth/logout.php" class="nav-link"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="flex-grow-1 p-4" style="background: #f8f9fa;">
        <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Selamat Datang, <?php echo $user['nama']; ?>!</h2>
                        <p class="text-muted mb-0">Kelola laporan dan aspirasi Anda dengan mudah</p>
                    </div>
                    <div class="text-end">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>
                            <?php echo date('d F Y'); ?>
                        </small>
                    </div>
                </div>
                
                <!-- Statistik Cards -->
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo $stats['laporan_saya']; ?></h3>
                                    <p class="mb-0">Laporan Saya</p>
                                </div>
                                <i class="fas fa-clipboard-list fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo $stats['aspirasi_saya']; ?></h3>
                                    <p class="mb-0">Aspirasi Saya</p>
                                </div>
                                <i class="fas fa-lightbulb fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo $stats['pengumuman_aktif']; ?></h3>
                                    <p class="mb-0">Pengumuman Aktif</p>
                                </div>
                                <i class="fas fa-bullhorn fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h5>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="laporan.php" class="btn btn-primary w-100">
                                    <i class="fas fa-plus-circle me-2"></i>Buat Laporan
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="aspirasi.php" class="btn btn-success w-100">
                                    <i class="fas fa-lightbulb me-2"></i>Kirim Aspirasi
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="pengumuman.php" class="btn btn-info w-100">
                                    <i class="fas fa-bullhorn me-2"></i>Lihat Pengumuman
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="panduan.php" class="btn btn-warning w-100">
                                    <i class="fas fa-book me-2"></i>Baca Panduan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Pengumuman Terbaru -->
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fas fa-bullhorn me-2"></i>Pengumuman Terbaru</h5>
                            </div>
                            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                                <?php if (count($pengumuman_list) > 0): ?>
                                    <?php foreach ($pengumuman_list as $peng): ?>
                                        <div class="card pengumuman-card <?php echo $peng['is_penting'] ? 'pengumuman-penting' : ''; ?>">
                                            <div class="card-body">
                                                <?php if ($peng['is_penting']): ?>
                                                    <span class="badge bg-danger mb-2">PENTING</span>
                                                <?php endif; ?>
                                                <h6 class="fw-bold mb-2"><?php echo $peng['judul']; ?></h6>
                                                <p class="mb-2 small"><?php echo substr($peng['isi'], 0, 100) . '...'; ?></p>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    <?php echo date('d/m/Y', strtotime($peng['tanggal_mulai'])); ?>
                                                </small>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>Belum ada pengumuman</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Laporan Terbaru -->
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Laporan Terbaru Saya</h5>
                            </div>
                            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                                <?php if (count($laporan_terbaru) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Judul</th>
                                                    <th>Kategori</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($laporan_terbaru as $lap): ?>
                                                    <tr>
                                                        <td><?php echo substr($lap['judul'], 0, 30) . '...'; ?></td>
                                                        <td>
                                                            <i class="fas <?php echo $lap['icon']; ?> me-1"></i>
                                                            <?php echo $lap['nama_kategori']; ?>
                                                        </td>
                                                        <td>
                                                            <span class="status-badge status-<?php echo $lap['status']; ?>">
                                                                <?php echo ucfirst($lap['status']); ?>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="text-center mt-2">
                                        <a href="laporan.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>Belum ada laporan</p>
                                        <a href="laporan.php" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus me-1"></i>Buat Laporan
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>