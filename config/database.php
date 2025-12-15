<?php
// Konfigurasi Database
// define('DB_HOST', 'localhost');
// define('DB_NAME', 'gaskeun_mk');
// define('DB_USER', 'root');
// define('DB_PASS', ''); // Kosongkan jika pakai XAMPP default

// $koneksi = mysqli_connect('localhost', 'root', '', 'gaskeun_mk');

define('DB_HOST', 'localhost');
define('DB_NAME', 'gaskeun_mk');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Koneksi menggunakan PDO (lebih aman dan modern)
// try {
//     $pdo = new PDO(
//         "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
//         DB_USER,
//         DB_PASS,
//         [
//             PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//             PDO::ATTR_EMULATE_PREPARES => false
//         ]
//     );
// } catch (PDOException $e) {
//     die("Koneksi database gagal: " . $e->getMessage());
// }

// Fungsi untuk mencegah SQL Injection
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi untuk mendapatkan data user dari session
function get_user_data($pdo) {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Fungsi untuk cek apakah user sudah login
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

// Fungsi untuk cek role user
function check_role($allowed_roles) {
    if (!is_logged_in()) {
        header("Location: ../auth/login.php");
        exit();
    }
    
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: ../index.php");
        exit();
    }
}

// Fungsi untuk format tanggal Indonesia
function format_tanggal($date) {
    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $timestamp = strtotime($date);
    $hari = date('d', $timestamp);
    $bulan_idx = date('n', $timestamp);
    $tahun = date('Y', $timestamp);
    $jam = date('H:i', $timestamp);
    
    return $hari . ' ' . $bulan[$bulan_idx] . ' ' . $tahun . ' ' . $jam;
}

// Fungsi untuk upload file
function upload_file($file, $folder = 'reports') {
    $target_dir = "../assets/uploads/" . $folder . "/";
    
    // Buat folder jika belum ada
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    // Generate nama file unik
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Validasi tipe file
    $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
    if (!in_array($file_extension, $allowed_types)) {
        return array('success' => false, 'message' => 'Hanya file gambar yang diperbolehkan (JPG, JPEG, PNG, GIF)');
    }
    
    // Validasi ukuran file (max 5MB)
    if ($file["size"] > 5000000) {
        return array('success' => false, 'message' => 'Ukuran file terlalu besar (maksimal 5MB)');
    }
    
    // Upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return array('success' => true, 'filename' => $new_filename);
    } else {
        return array('success' => false, 'message' => 'Gagal mengupload file');
    }
}

// Fungsi untuk menghitung statistik dashboard
function get_dashboard_stats($pdo, $role, $user_id = null) {
    $stats = array();
    
    if ($role == 'admin') {
        // Total laporan
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM laporan");
        $stats['total_laporan'] = $stmt->fetch()['total'];
        
        // Laporan pending
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'pending'");
        $stats['laporan_pending'] = $stmt->fetch()['total'];
        
        // Laporan selesai
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM laporan WHERE status = 'selesai'");
        $stats['laporan_selesai'] = $stmt->fetch()['total'];
        
        // Total aspirasi
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM aspirasi");
        $stats['total_aspirasi'] = $stmt->fetch()['total'];
        
        // Laporan per kategori
        $stmt = $pdo->query("
            SELECT k.nama_kategori, COUNT(l.id) as jumlah 
            FROM kategori_laporan k 
            LEFT JOIN laporan l ON k.id = l.kategori_id 
            GROUP BY k.id
        ");
        $stats['laporan_per_kategori'] = $stmt->fetchAll();
        
    } else if ($role == 'guru' || $role == 'siswa') {
        // Laporan saya
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM laporan WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $stats['laporan_saya'] = $stmt->fetch()['total'];
        
        // Aspirasi saya
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM aspirasi WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $stats['aspirasi_saya'] = $stmt->fetch()['total'];
        
        // Pengumuman aktif
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM pengumuman WHERE status = 'aktif' AND tanggal_mulai <= CURDATE()");
        $stats['pengumuman_aktif'] = $stmt->fetch()['total'];
    }
    
    return $stats;
    
}
?>