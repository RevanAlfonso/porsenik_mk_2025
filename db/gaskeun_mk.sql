-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Des 2025 pada 17.31
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gaskeun_mk`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `konten` text NOT NULL,
  `kategori` enum('sop','tata_tertib','panduan_fasilitas','lainnya') DEFAULT 'lainnya',
  `thumbnail` varchar(255) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `status` enum('published','draft') DEFAULT 'published',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `artikel`
--

INSERT INTO `artikel` (`id`, `user_id`, `judul`, `konten`, `kategori`, `thumbnail`, `views`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Tata Tertib Sekolah', 'Berikut adalah tata tertib yang harus dipatuhi oleh seluruh warga sekolah:\n\n1. Hadir tepat waktu\n2. Berpakaian rapi dan sopan\n3. Menjaga kebersihan lingkungan\n4. Menghormati guru dan sesama siswa\n5. Tidak membawa barang berbahaya', 'tata_tertib', NULL, 2, 'published', '2025-12-15 14:02:16', '2025-12-15 16:08:32'),
(2, 1, 'Cara Menggunakan Laboratorium Komputer', 'Panduan penggunaan lab komputer:\n\n1. Login menggunakan akun siswa\n2. Jangan install software tanpa izin\n3. Matikan komputer setelah selesai\n4. Laporkan kerusakan ke petugas', 'panduan_fasilitas', NULL, 0, 'published', '2025-12-15 14:02:16', NULL),
(3, 2, 'Prosedur Peminjaman Buku Perpustakaan', 'SOP peminjaman buku:\n\n1. Daftar sebagai anggota perpustakaan\n2. Maksimal meminjam 3 buku\n3. Masa pinjam 7 hari\n4. Denda Rp 1.000/hari untuk keterlambatan', 'sop', NULL, 0, 'published', '2025-12-15 14:02:16', NULL),
(4, 7, 'sad', 'sad', 'lainnya', 'thumb_1765812931.jpeg', 2, 'published', '2025-12-15 15:35:31', '2025-12-15 16:08:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `aspirasi`
--

CREATE TABLE `aspirasi` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `judul` varchar(200) NOT NULL,
  `isi_aspirasi` text NOT NULL,
  `kategori` enum('akademik','fasilitas','ekstrakurikuler','lainnya') DEFAULT 'lainnya',
  `is_anonim` tinyint(1) DEFAULT 0,
  `status` enum('diterima','diproses','selesai') DEFAULT 'diterima',
  `tanggal_kirim` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `aspirasi`
--

INSERT INTO `aspirasi` (`id`, `user_id`, `judul`, `isi_aspirasi`, `kategori`, `is_anonim`, `status`, `tanggal_kirim`) VALUES
(3, 8, 'sad', 'asdsa', 'fasilitas', 0, 'diterima', '2025-12-15 23:28:32'),
(5, 8, 'asdas', 'asdsa', 'akademik', 0, 'diterima', '2025-12-15 23:31:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `aspirasi_votes`
--

CREATE TABLE `aspirasi_votes` (
  `id` int(11) NOT NULL,
  `aspirasi_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vote` enum('up','down') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `aspirasi_votes`
--

INSERT INTO `aspirasi_votes` (`id`, `aspirasi_id`, `user_id`, `vote`, `created_at`) VALUES
(7, 3, 8, 'down', '2025-12-15 16:30:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_laporan`
--

CREATE TABLE `kategori_laporan` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT 'fa-tools',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_laporan`
--

INSERT INTO `kategori_laporan` (`id`, `nama_kategori`, `deskripsi`, `icon`, `created_at`) VALUES
(1, 'Sarana & Prasarana', 'Kerusakan fasilitas fisik sekolah', 'fa-building', '2025-12-15 14:01:48'),
(2, 'Teknologi Informasi', 'Masalah komputer, jaringan, proyektor', 'fa-laptop', '2025-12-15 14:01:48'),
(3, 'Kebersihan', 'Masalah kebersihan lingkungan sekolah', 'fa-broom', '2025-12-15 14:01:48'),
(4, 'Administrasi', 'Masalah administrasi dan pelayanan', 'fa-file-alt', '2025-12-15 14:01:48'),
(5, 'Keamanan', 'Masalah keamanan dan ketertiban', 'fa-shield-alt', '2025-12-15 14:01:48'),
(6, 'Lainnya', 'Kategori lainnya', 'fa-question-circle', '2025-12-15 14:01:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `laporan`
--

CREATE TABLE `laporan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text NOT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `prioritas` enum('rendah','sedang','tinggi') DEFAULT 'sedang',
  `status` enum('pending','diproses','selesai','ditolak') DEFAULT 'pending',
  `foto_bukti` varchar(255) DEFAULT NULL,
  `tanggal_laporan` datetime DEFAULT current_timestamp(),
  `tanggal_update` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `laporan`
--

INSERT INTO `laporan` (`id`, `user_id`, `kategori_id`, `judul`, `deskripsi`, `lokasi`, `prioritas`, `status`, `foto_bukti`, `tanggal_laporan`, `tanggal_update`) VALUES
(1, 8, 1, 'AC KELAS XII RPL PANAS KALI', 'panas kali boi', 'RUANG XII RPL', 'sedang', 'selesai', '69402c415fa63_1765813313.jpeg', '2025-12-15 22:41:53', '2025-12-15 23:21:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `isi` text NOT NULL,
  `is_penting` tinyint(1) DEFAULT 0,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `user_id`, `judul`, `isi`, `is_penting`, `tanggal_mulai`, `tanggal_selesai`, `status`, `created_at`) VALUES
(1, 1, 'Selamat Datang di GASKEUN MK!', 'Sistem Help & Aspiration sudah aktif. Silakan laporkan masalah atau sampaikan aspirasi Anda dengan mudah.', 1, '2024-01-01', '2024-12-31', 'aktif', '2025-12-15 14:02:06'),
(2, 2, 'Pemeliharaan Jaringan Internet', 'Akan ada pemeliharaan jaringan pada hari Sabtu, 20 Januari 2024. Mohon maaf atas ketidaknyamanannya.', 0, '2024-01-15', '2024-01-20', 'aktif', '2025-12-15 14:02:06'),
(3, 7, 'asdsa', 'asdas', 1, '0000-00-00', '0000-00-00', 'aktif', '2025-12-15 15:59:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `respon_laporan`
--

CREATE TABLE `respon_laporan` (
  `id` int(11) NOT NULL,
  `laporan_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `pesan` text NOT NULL,
  `status_baru` enum('pending','diproses','selesai','ditolak') NOT NULL,
  `tanggal_respon` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `respon_laporan`
--

INSERT INTO `respon_laporan` (`id`, `laporan_id`, `admin_id`, `pesan`, `status_baru`, `tanggal_respon`) VALUES
(1, 1, 7, 'baik akan di selesain ya boy', 'selesai', '2025-12-15 23:21:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tanggapan_aspirasi`
--

CREATE TABLE `tanggapan_aspirasi` (
  `id` int(11) NOT NULL,
  `aspirasi_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `tanggapan` text NOT NULL,
  `tanggal_tanggapan` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guru','siswa') NOT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `nip` varchar(50) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.jpg',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `kelas`, `nip`, `foto_profil`, `status`, `created_at`) VALUES
(1, 'Administrator', 'admin@gaskeun.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, NULL, 'default.jpg', 'aktif', '2025-12-15 14:01:54'),
(2, 'Budi Santoso', 'budi.guru@gaskeun.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', NULL, '198501012010011001', 'default.jpg', 'aktif', '2025-12-15 14:01:54'),
(3, 'Siti Rahayu', 'siti.guru@gaskeun.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', NULL, '199002152015012001', 'default.jpg', 'aktif', '2025-12-15 14:01:54'),
(4, 'Ahmad Fauzi', 'ahmad.siswa@gaskeun.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 'XII RPL 1', NULL, 'default.jpg', 'aktif', '2025-12-15 14:01:54'),
(5, 'Dewi Lestari', 'dewi.siswa@gaskeun.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 'XII RPL 1', NULL, 'default.jpg', 'aktif', '2025-12-15 14:01:54'),
(6, 'Admin ini boy', 'admin@pler.com', 'admin123', 'admin', NULL, NULL, 'default.jpg', 'aktif', '2025-12-15 14:34:35'),
(7, 'Revan Junior Wardana', 'repan@gaskeun.sch.id', '$2y$10$46cDFJ.tIvYalFpe2zobZu22N4mOQAxJeuC/3TPxFHCurrv/TFjdS', 'admin', NULL, NULL, 'default.jpg', 'aktif', '2025-12-15 15:14:12'),
(8, 'gwe murid', 'murid@gaskeun.sch.id', '$2y$10$.P4Mv2TcMd4R2fBYj2sw1.oIPbmPb/T6AB0dkSiSl9ywF0uXlWoDa', 'siswa', 'XII RPL', NULL, 'default.jpg', 'aktif', '2025-12-15 15:36:31');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `aspirasi`
--
ALTER TABLE `aspirasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `aspirasi_votes`
--
ALTER TABLE `aspirasi_votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_vote` (`aspirasi_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `kategori_laporan`
--
ALTER TABLE `kategori_laporan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `kategori_id` (`kategori_id`);

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `respon_laporan`
--
ALTER TABLE `respon_laporan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laporan_id` (`laporan_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indeks untuk tabel `tanggapan_aspirasi`
--
ALTER TABLE `tanggapan_aspirasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `aspirasi_id` (`aspirasi_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `aspirasi`
--
ALTER TABLE `aspirasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `aspirasi_votes`
--
ALTER TABLE `aspirasi_votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `kategori_laporan`
--
ALTER TABLE `kategori_laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `respon_laporan`
--
ALTER TABLE `respon_laporan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `tanggapan_aspirasi`
--
ALTER TABLE `tanggapan_aspirasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `artikel`
--
ALTER TABLE `artikel`
  ADD CONSTRAINT `artikel_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `aspirasi`
--
ALTER TABLE `aspirasi`
  ADD CONSTRAINT `aspirasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `aspirasi_votes`
--
ALTER TABLE `aspirasi_votes`
  ADD CONSTRAINT `aspirasi_votes_ibfk_1` FOREIGN KEY (`aspirasi_id`) REFERENCES `aspirasi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aspirasi_votes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `laporan_ibfk_2` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_laporan` (`id`);

--
-- Ketidakleluasaan untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD CONSTRAINT `pengumuman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `respon_laporan`
--
ALTER TABLE `respon_laporan`
  ADD CONSTRAINT `respon_laporan_ibfk_1` FOREIGN KEY (`laporan_id`) REFERENCES `laporan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `respon_laporan_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `tanggapan_aspirasi`
--
ALTER TABLE `tanggapan_aspirasi`
  ADD CONSTRAINT `tanggapan_aspirasi_ibfk_1` FOREIGN KEY (`aspirasi_id`) REFERENCES `aspirasi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tanggapan_aspirasi_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
