<?php
session_start();
require_once '../config/database.php';

// Cek role admin
check_role(['admin']);

$user = get_user_data($pdo);
$stats = get_dashboard_stats($pdo, 'admin');

// Ambil laporan terbaru (5 terakhir)
$stmt = $pdo->query("
    SELECT l.*, k.nama_kategori, u.nama as pelapor_nama, u.role as pelapor_role
    FROM laporan l
    JOIN kategori_laporan k ON l.kategori_id = k.id
    JOIN users u ON l.user_id = u.id
    ORDER BY l.tanggal_laporan DESC
    LIMIT 5
");
$laporan_terbaru = $stmt->fetchAll();

// Ambil aspirasi terbaru (5 terakhir)
$stmt = $pdo->query("
    SELECT a.*, u.nama as pengirim_nama
    FROM aspirasi a
    LEFT JOIN users u ON a.user_id = u.id
    ORDER BY a.tanggal_kirim DESC
    LIMIT 5
");
$aspirasi_terbaru = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - GASKEUN MK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    opacity: 0.2;
}

/* ===== BADGE STATUS ===== */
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

.status-diterima {
    background: #eef2ff;
    color: #4338ca;
}

/* ===== CARD ===== */
.card {
    border-radius: 12px;
    border: 1px solid #e5e7eb;
}

.card-header {
    border-bottom: 1px solid #e5e7eb;
    font-weight: 600;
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
                <small class="text-uppercase">ADMINISTRATOR</small>
            </div>
            
            <nav class="nav flex-column">
                <a href="index.php" class="nav-link active"><i class="fas fa-home me-2"></i>Dashboard</a>
                <a href="laporan.php" class="nav-link"><i class="fas fa-tools me-2"></i>Kelola Laporan</a>
                <a href="aspirasi.php" class="nav-link"><i class="fas fa-lightbulb me-2"></i>Kelola Aspirasi</a>
                <a href="pengumuman.php" class="nav-link"><i class="fas fa-bullhorn me-2"></i>Pengumuman</a>
                <a href="artikel.php" class="nav-link"><i class="fas fa-book me-2"></i>Artikel</a>
                <hr class="bg-white">
                <a href="../auth/logout.php" class="nav-link"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="flex-grow-1 p-4" style="background: #f5f6fa;">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="fw-bold mb-1">Dashboard Admin</h2>
                        <p class="text-muted mb-0">Selamat datang, <?php echo $user['nama']; ?>!</p>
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
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo $stats['total_laporan']; ?></h3>
                                    <p class="mb-0">Total Laporan</p>
                                </div>
                                <i class="fas fa-clipboard-list fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo $stats['laporan_pending']; ?></h3>
                                    <p class="mb-0">Laporan Pending</p>
                                </div>
                                <i class="fas fa-clock fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo $stats['laporan_selesai']; ?></h3>
                                    <p class="mb-0">Laporan Selesai</p>
                                </div>
                                <i class="fas fa-check-circle fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo $stats['total_aspirasi']; ?></h3>
                                    <p class="mb-0">Total Aspirasi</p>
                                </div>
                                <i class="fas fa-lightbulb fa-3x opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Grafik Laporan per Kategori -->
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Laporan per Kategori</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="kategoriChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Status Laporan</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="statusChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Laporan Terbaru -->
                <div class="row">
                    <div class="col-md-7 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Laporan Terbaru</h5>
                                <a href="laporan.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                            </div>
                            <div class="card-body">
                                <?php if (count($laporan_terbaru) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Pelapor</th>
                                                    <th>Judul</th>
                                                    <th>Kategori</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($laporan_terbaru as $lap): ?>
                                                    <tr>
                                                        <td>
                                                            <?php echo $lap['pelapor_nama']; ?><br>
                                                            <small class="text-muted"><?php echo ucfirst($lap['pelapor_role']); ?></small>
                                                        </td>
                                                        <td><?php echo substr($lap['judul'], 0, 40) . '...'; ?></td>
                                                        <td><?php echo $lap['nama_kategori']; ?></td>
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
                                <?php else: ?>
                                    <div class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>Belum ada laporan</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Aspirasi Terbaru -->
                    <div class="col-md-5 mb-3">
                        <div class="card shadow-sm">
                            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Aspirasi Terbaru</h5>
                                <a href="aspirasi.php" class="btn btn-sm btn-primary">Lihat Semua</a>
                            </div>
                            <div class="card-body">
                                <?php if (count($aspirasi_terbaru) > 0): ?>
                                    <?php foreach ($aspirasi_terbaru as $asp): ?>
                                        <div class="border-bottom pb-2 mb-2">
                                            <strong><?php echo substr($asp['judul'], 0, 40); ?></strong><br>
                                            <small class="text-muted">
                                                <?php echo $asp['is_anonim'] ? 'Anonim' : $asp['pengirim_nama']; ?> - 
                                                <?php echo date('d/m/Y', strtotime($asp['tanggal_kirim'])); ?>
                                            </small>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <p>Belum ada aspirasi</p>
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
    <script>
        // Data untuk grafik kategori
        const kategoriLabels = <?php echo json_encode(array_column($stats['laporan_per_kategori'], 'nama_kategori')); ?>;
        const kategoriData = <?php echo json_encode(array_column($stats['laporan_per_kategori'], 'jumlah')); ?>;
        
        // Grafik Kategori
        new Chart(document.getElementById('kategoriChart'), {
            type: 'bar',
            data: {
                labels: kategoriLabels,
                datasets: [{
    label: 'Jumlah Laporan',
    data: kategoriData,
    backgroundColor: 'rgba(79, 70, 229, 0.7)'
}]

            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
        
        // Grafik Status
        new Chart(document.getElementById('statusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Diproses', 'Selesai'],
                datasets: [{
                    data: [
                        <?php echo $stats['laporan_pending']; ?>,
                        <?php echo $stats['total_laporan'] - $stats['laporan_pending'] - $stats['laporan_selesai']; ?>,
                        <?php echo $stats['laporan_selesai']; ?>
                    ],
                    backgroundColor: [
    'rgba(79, 70, 229, 0.6)',
    'rgba(79, 70, 229, 0.3)',
    'rgba(79, 70, 229, 0.15)'
]

                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
</body>
</html>