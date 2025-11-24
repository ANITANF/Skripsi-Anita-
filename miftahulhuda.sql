-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Jul 2025 pada 20.43
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `miftahulhuda`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran_syariah`
--

CREATE TABLE `pembayaran_syariah` (
  `id` int(11) NOT NULL,
  `nama_santri` varchar(100) DEFAULT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `bulan_pembayaran` varchar(20) DEFAULT NULL,
  `jumlah_pembayaran` int(11) DEFAULT NULL,
  `metode` varchar(50) DEFAULT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran_syariah`
--

INSERT INTO `pembayaran_syariah` (`id`, `nama_santri`, `kelas`, `bulan_pembayaran`, `jumlah_pembayaran`, `metode`, `tanggal_bayar`, `bukti_pembayaran`, `created_at`) VALUES
(1, 'sss', '6', 'Maret', 12, 'QRIS', '2025-06-26', 'bukti_685ca148e6966.png', '2025-06-26 01:24:24'),
(3, 'lalal', '21', 'Mei', 12, 'QRIS', '2025-07-04', 'bukti_685ca40f27632.png', '2025-06-26 01:36:15'),
(5, 'ss', '333', 'Mei', 3, 'QRIS', '2025-06-18', 'bukti_685ca4edf36df.jpg', '2025-06-26 01:39:58'),
(6, 'santri', '12', 'April', 1000000, 'QRIS', '2025-06-26', 'bukti_685ca5a9d20be.png', '2025-06-26 01:43:05'),
(8, 'sss', '6', 'April', 12, 'QRIS', '2025-06-23', 'bukti_685ca65617961.png', '2025-06-26 01:45:58'),
(9, 'sss', '21', 'Juli', 12, 'QRIS', '2025-06-25', 'bukti_685ca751ba367.png', '2025-06-26 01:50:09'),
(10, 'Fulan', '12', 'Januari', 55000, 'QRIS', '2025-06-26', 'bukti_685caf4d51b97.jpg', '2025-06-26 02:24:13'),
(11, 'Bulan', '12', 'April', 55000, 'QRIS', '2025-06-26', 'bukti_685cb076b283d.jpg', '2025-06-26 02:29:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pendaftaran_santri`
--

CREATE TABLE `pendaftaran_santri` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` varchar(10) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `pendidikan_terakhir` varchar(50) DEFAULT NULL,
  `wali_santri` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pendaftaran_santri`
--

INSERT INTO `pendaftaran_santri` (`id`, `nama_lengkap`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `pendidikan_terakhir`, `wali_santri`, `no_hp`, `tanggal_daftar`) VALUES
(1, 'joko', 'a', '2025-06-26', 'Perempuan', 'papapappa', 'ass', 'hahaha', '0293939', '2025-06-26 00:49:19'),
(2, 'aaaa', 'aaa', '2025-06-13', 'Laki-laki', 'aaa', 'aaa', 'aaa', '123', '2025-06-26 00:54:43'),
(3, 'wulan', 'Jakarta ', '2025-06-26', 'Perempuan', 'Jalan miftahul huda', 'SD', 'Fulan', '123', '2025-06-26 02:20:36'),
(4, 'Bulan', 'Bandung', '2003-03-12', 'Perempuan', 'Jalan Pemuda Pancasila', 'SMP', 'Fulan', '123456789', '2025-06-26 02:28:19');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `pembayaran_syariah`
--
ALTER TABLE `pembayaran_syariah`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pendaftaran_santri`
--
ALTER TABLE `pendaftaran_santri`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pembayaran_syariah`
--
ALTER TABLE `pembayaran_syariah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `pendaftaran_santri`
--
ALTER TABLE `pendaftaran_santri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
