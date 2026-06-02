-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 02 Jun 2026 pada 16.14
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
-- Database: `db_mini_soccer`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking`
--

CREATE TABLE `booking` (
  `id_booking` int(11) NOT NULL,
  `kode_booking` varchar(30) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_lapangan` int(11) NOT NULL,
  `id_jadwal` int(11) NOT NULL,
  `id_promo` int(11) DEFAULT NULL,
  `tanggal_booking` timestamp NOT NULL DEFAULT current_timestamp(),
  `durasi_jam` int(11) NOT NULL,
  `total_harga` decimal(12,2) NOT NULL,
  `jumlah_diskon` decimal(12,2) DEFAULT 0.00,
  `total_bayar` decimal(12,2) NOT NULL,
  `status_booking` enum('menunggu_pembayaran','menunggu_verifikasi','lunas','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
  `catatan` text DEFAULT NULL,
  `bukti_bayar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `booking`
--

INSERT INTO `booking` (`id_booking`, `kode_booking`, `id_user`, `id_lapangan`, `id_jadwal`, `id_promo`, `tanggal_booking`, `durasi_jam`, `total_harga`, `jumlah_diskon`, `total_bayar`, `status_booking`, `catatan`, `bukti_bayar`) VALUES
(1, 'BK-001', 2, 1, 2, 1, '2026-05-06 02:28:33', 1, 200000.00, 20000.00, 180000.00, '', 'Booking pagi', ''),
(2, 'BK-002', 3, 2, 10, NULL, '2026-05-06 02:28:33', 1, 180000.00, 0.00, 180000.00, 'menunggu_verifikasi', 'Menunggu validasi bukti pembayaran', ''),
(3, 'BK-003', 4, 1, 5, 2, '2026-05-06 02:28:33', 1, 200000.00, 30000.00, 170000.00, '', 'Selesai bermain', ''),
(4, 'BK-004', 5, 2, 13, 3, '2026-05-06 02:28:33', 1, 180000.00, 9000.00, 171000.00, 'dibatalkan', 'Dibatalkan oleh penyewa', ''),
(5, 'BK-005', 6, 1, 7, NULL, '2026-05-06 02:28:33', 1, 200000.00, 0.00, 200000.00, 'menunggu_pembayaran', 'Belum melakukan pembayaran', ''),
(6, 'BK-1780396897-1', 7, 1, 24, NULL, '2026-06-02 10:41:37', 1, 250000.00, 0.00, 250000.00, '', 'Pembooking: S1 24 | WA: 081284180949 | Catatan: team UNNES', ''),
(7, 'BK-1780396897-2', 7, 1, 25, NULL, '2026-06-02 10:41:37', 1, 250000.00, 0.00, 250000.00, '', 'Pembooking: S1 24 | WA: 081284180949 | Catatan: team UNNES', ''),
(8, 'BK-1780397116-1', 7, 1, 26, NULL, '2026-06-02 10:45:16', 1, 350000.00, 0.00, 350000.00, 'menunggu_pembayaran', 'Pembooking: UNNES FIK | WA: 0812841804949', ''),
(9, 'BK-1780397116-2', 7, 1, 27, NULL, '2026-06-02 10:45:16', 1, 350000.00, 0.00, 350000.00, 'menunggu_pembayaran', 'Pembooking: UNNES FIK | WA: 0812841804949', ''),
(10, 'BK-1780401235-1', 7, 1, 28, NULL, '2026-06-02 11:53:55', 1, 250000.00, 0.00, 250000.00, 'lunas', 'Pembooking: si 25 | WA: -23993993333', ''),
(11, 'BK-1780401235-2', 7, 1, 29, NULL, '2026-06-02 11:53:55', 1, 250000.00, 0.00, 250000.00, 'lunas', 'Pembooking: si 25 | WA: -23993993333', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `id_jadwal` int(11) NOT NULL,
  `id_lapangan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `status` enum('tersedia','dibooking','selesai','maintenance') NOT NULL DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal`
--

INSERT INTO `jadwal` (`id_jadwal`, `id_lapangan`, `tanggal`, `jam_mulai`, `jam_selesai`, `status`) VALUES
(1, 1, '2026-02-01', '08:00:00', '09:00:00', 'tersedia'),
(2, 1, '2026-02-01', '09:00:00', '10:00:00', 'dibooking'),
(3, 1, '2026-02-01', '10:00:00', '11:00:00', 'tersedia'),
(4, 1, '2026-02-01', '11:00:00', '12:00:00', 'tersedia'),
(5, 1, '2026-02-01', '15:00:00', '16:00:00', 'dibooking'),
(6, 1, '2026-02-01', '16:00:00', '17:00:00', 'tersedia'),
(7, 1, '2026-02-01', '19:00:00', '20:00:00', 'dibooking'),
(8, 2, '2026-02-01', '08:00:00', '09:00:00', 'tersedia'),
(9, 2, '2026-02-01', '09:00:00', '10:00:00', 'tersedia'),
(10, 2, '2026-02-01', '10:00:00', '11:00:00', 'dibooking'),
(11, 2, '2026-02-01', '11:00:00', '12:00:00', 'tersedia'),
(12, 2, '2026-02-01', '15:00:00', '16:00:00', 'tersedia'),
(13, 2, '2026-02-01', '16:00:00', '17:00:00', 'dibooking'),
(14, 2, '2026-02-01', '19:00:00', '20:00:00', 'tersedia'),
(15, 3, '2026-02-01', '08:00:00', '09:00:00', 'maintenance'),
(16, 3, '2026-02-01', '09:00:00', '10:00:00', 'maintenance'),
(17, 3, '2026-02-01', '10:00:00', '11:00:00', 'maintenance'),
(18, 1, '2026-02-02', '08:00:00', '09:00:00', 'tersedia'),
(19, 1, '2026-02-02', '09:00:00', '10:00:00', 'tersedia'),
(20, 1, '2026-02-02', '10:00:00', '11:00:00', 'tersedia'),
(21, 2, '2026-02-02', '08:00:00', '09:00:00', 'tersedia'),
(22, 2, '2026-02-02', '09:00:00', '10:00:00', 'tersedia'),
(23, 2, '2026-02-02', '10:00:00', '11:00:00', 'tersedia'),
(24, 1, '2026-06-02', '07:00:00', '08:00:00', 'dibooking'),
(25, 1, '2026-06-02', '08:00:00', '09:00:00', 'dibooking'),
(26, 1, '2026-06-02', '22:00:00', '23:00:00', 'dibooking'),
(27, 1, '2026-06-02', '23:00:00', '24:00:00', 'dibooking'),
(28, 1, '2026-06-02', '11:00:00', '12:00:00', 'dibooking'),
(29, 1, '2026-06-02', '12:00:00', '13:00:00', 'dibooking');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lapangan`
--

CREATE TABLE `lapangan` (
  `id_lapangan` int(11) NOT NULL,
  `nama_lapangan` varchar(100) NOT NULL,
  `harga_per_jam` decimal(12,2) NOT NULL,
  `status` enum('tersedia','maintenance','tidak_aktif') NOT NULL DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `lapangan`
--

INSERT INTO `lapangan` (`id_lapangan`, `nama_lapangan`, `harga_per_jam`, `status`) VALUES
(1, 'Lapangan A', 200000.00, 'tersedia'),
(2, 'Lapangan B', 180000.00, 'tersedia'),
(3, 'Lapangan C', 150000.00, 'maintenance');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembatalan`
--

CREATE TABLE `pembatalan` (
  `id_pembatalan` int(11) NOT NULL,
  `id_booking` int(11) NOT NULL,
  `alasan` text NOT NULL,
  `status_refund` enum('belum_diproses','diproses','selesai','tidak_refund') NOT NULL DEFAULT 'belum_diproses',
  `tanggal_pembatalan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembatalan`
--

INSERT INTO `pembatalan` (`id_pembatalan`, `id_booking`, `alasan`, `status_refund`, `tanggal_pembatalan`) VALUES
(1, 4, 'Tim tidak jadi bermain karena hujan.', 'diproses', '2026-05-06 02:28:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `id_booking` int(11) NOT NULL,
  `metode_pembayaran` enum('transfer_bank','qris','cash') NOT NULL,
  `jenis_pembayaran` enum('dp','lunas') NOT NULL,
  `jumlah_bayar` decimal(12,2) NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `tanggal_pembayaran` timestamp NOT NULL DEFAULT current_timestamp(),
  `status_pembayaran` enum('menunggu_verifikasi','valid','tidak_valid') NOT NULL DEFAULT 'menunggu_verifikasi'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_booking`, `metode_pembayaran`, `jenis_pembayaran`, `jumlah_bayar`, `bukti_pembayaran`, `tanggal_pembayaran`, `status_pembayaran`) VALUES
(1, 1, 'qris', 'lunas', 180000.00, 'bukti_bk001.jpg', '2026-05-06 02:28:33', 'valid'),
(2, 2, 'transfer_bank', 'dp', 90000.00, 'bukti_bk002.jpg', '2026-05-06 02:28:33', 'menunggu_verifikasi'),
(3, 3, 'qris', 'lunas', 170000.00, 'bukti_bk003.jpg', '2026-05-06 02:28:33', 'valid'),
(4, 4, 'transfer_bank', 'dp', 85000.00, 'bukti_bk004.jpg', '2026-05-06 02:28:33', 'valid');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rating`
--

CREATE TABLE `rating` (
  `id_rating` int(11) NOT NULL,
  `id_booking` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nilai_rating` int(11) NOT NULL CHECK (`nilai_rating` between 1 and 5),
  `ulasan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rating`
--

INSERT INTO `rating` (`id_rating`, `id_booking`, `id_user`, `nilai_rating`, `ulasan`, `created_at`) VALUES
(1, 1, 2, 5, 'Lapangan bagus dan jadwal sesuai.', '2026-05-06 02:28:33'),
(2, 3, 4, 4, 'Pelayanan baik, tetapi parkiran agak penuh.', '2026-05-06 02:28:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `role` enum('admin','penyewa') NOT NULL DEFAULT 'penyewa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `no_hp`, `role`) VALUES
(1, 'Admin Mini Soccer', 'admin@minisoccer.com', 'admin123', '081234567890', 'admin'),
(2, 'Andi Pratama', 'andi@gmail.com', 'andi123', '081111111111', 'penyewa'),
(3, 'Budi Santoso', 'budi@gmail.com', 'budi123', '082222222222', 'penyewa'),
(4, 'Citra Lestari', 'citra@gmail.com', 'citra123', '083333333333', 'penyewa'),
(5, 'Dimas Saputra', 'dimas@gmail.com', 'dimas123', '084444444444', 'penyewa'),
(6, 'Eka Ramadhan', 'eka@gmail.com', 'eka123', '085555555555', 'penyewa'),
(7, 'Herdi Rizky', 'herdirizky84@gmail.com', '$2y$10$hTA4siDT/AXGZlzRUMVHgerz434KFGghHMqEMZlyCjhdROH2RHJ7O', '-', 'penyewa'),
(8, 'herdi admin', 'admin@gmail.com', '$2y$10$1dJjaFRvenaQEg33dIV/iOhZzYUixBXtjwceOmiB1uUa5wgMhEoJ.', '0812841848', 'penyewa');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id_booking`),
  ADD UNIQUE KEY `kode_booking` (`kode_booking`),
  ADD KEY `fk_booking_user` (`id_user`),
  ADD KEY `fk_booking_lapangan` (`id_lapangan`),
  ADD KEY `fk_booking_jadwal` (`id_jadwal`),
  ADD KEY `fk_booking_promo` (`id_promo`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD UNIQUE KEY `unik_jadwal_lapangan` (`id_lapangan`,`tanggal`,`jam_mulai`,`jam_selesai`);

--
-- Indeks untuk tabel `lapangan`
--
ALTER TABLE `lapangan`
  ADD PRIMARY KEY (`id_lapangan`);

--
-- Indeks untuk tabel `pembatalan`
--
ALTER TABLE `pembatalan`
  ADD PRIMARY KEY (`id_pembatalan`),
  ADD KEY `fk_pembatalan_booking` (`id_booking`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `fk_pembayaran_booking` (`id_booking`);

--
-- Indeks untuk tabel `rating`
--
ALTER TABLE `rating`
  ADD PRIMARY KEY (`id_rating`),
  ADD KEY `fk_rating_booking` (`id_booking`),
  ADD KEY `fk_rating_user` (`id_user`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `booking`
--
ALTER TABLE `booking`
  MODIFY `id_booking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `lapangan`
--
ALTER TABLE `lapangan`
  MODIFY `id_lapangan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pembatalan`
--
ALTER TABLE `pembatalan`
  MODIFY `id_pembatalan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `rating`
--
ALTER TABLE `rating`
  MODIFY `id_rating` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `fk_booking_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal` (`id_jadwal`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_booking_lapangan` FOREIGN KEY (`id_lapangan`) REFERENCES `lapangan` (`id_lapangan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_booking_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `fk_jadwal_lapangan` FOREIGN KEY (`id_lapangan`) REFERENCES `lapangan` (`id_lapangan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembatalan`
--
ALTER TABLE `pembatalan`
  ADD CONSTRAINT `fk_pembatalan_booking` FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_booking` FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `rating`
--
ALTER TABLE `rating`
  ADD CONSTRAINT `fk_rating_booking` FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rating_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
