-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 01, 2026 at 06:41 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kas_himsi`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota_2023`
--

CREATE TABLE `anggota_2023` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `anggota_2023`
--

INSERT INTO `anggota_2023` (`id`, `nim`, `nama`) VALUES
(1, '230416001', 'Alfranus Wau'),
(2, '230416002', 'Junetty Sitorus'),
(3, '230416003', 'Putri Agustina Damanik'),
(4, '230416004', 'Eli Maslina Telaumbanua'),
(5, '230416005', 'Etty Destinawati Hura'),
(6, '230416006', 'Nite Kristiani Batee'),
(7, '230416007', 'Arzun Zebua'),
(8, '230416008', 'Siprianus Gibson Gohae'),
(9, '230416009', 'Angel Kristin Harefa'),
(10, '230416010', 'Angelica Destina Halawa'),
(11, '230416011', 'Devi Yenni Marbun'),
(12, '230416013', 'Syarif Halawa'),
(13, '230416015', 'Roy Faldi Sinaga'),
(14, '230416016', 'Dede Tambunan'),
(15, '230416017', 'Nany Florika Berutu'),
(16, '230416018', 'Rifay Besly Amanda Sipayung'),
(17, '230416019', 'Agustinus Arianti Gea'),
(18, '230416020', 'Rahma Lindu Tetonic Zega'),
(19, '230416022', 'Yeremia Laia'),
(20, '230416024', 'Emanuel Hulu'),
(21, '230416025', 'Wincel Susanti Loi'),
(22, '230416027', 'Iswal Lumban Tobing'),
(23, '230416028', 'Dedito K.B.L Tobing'),
(24, '230416029', 'Natanael Nainggolan'),
(25, '230416031', 'Usman Zamili'),
(26, '230416034', 'Pilipus Gulo'),
(27, '230416036', 'Dwinta Hulu'),
(28, '230416039', 'Efrata Amazihono'),
(29, '230416041', 'Prizal Sihombing'),
(30, '230416042', 'Rahma Tria Ginting'),
(31, '230416044', 'Syukur Abadi Laia'),
(32, '230416045', 'Mark Rian'),
(33, '230416048', 'Laurensia Telaumbanua'),
(34, '230416049', 'Meldayani Gea'),
(35, '230416050', 'Syukurman Giawa'),
(36, '230416051', 'Darius Dewantara Waruwu'),
(37, '230416054', 'Ajelius Suranu Bago');

-- --------------------------------------------------------

--
-- Table structure for table `iuran_kelas`
--

CREATE TABLE `iuran_kelas` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `nominal` decimal(15,0) NOT NULL DEFAULT 0,
  `tanggal` date NOT NULL,
  `bulan` tinyint(2) NOT NULL,
  `tahun` year(4) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `dicatat_oleh` varchar(100) DEFAULT 'bendahara_2023',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `iuran_kelas`
--

INSERT INTO `iuran_kelas` (`id`, `nim`, `nama`, `nominal`, `tanggal`, `bulan`, `tahun`, `keterangan`, `dicatat_oleh`, `created_at`) VALUES
(1, '230416048', 'Laurensia Telaumbanua', '10000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:20:20'),
(2, '230416020', 'Rahma Lindu Tetonic Zega', '20000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:20:42'),
(3, '230416025', 'Wincel Susanti Loi', '10000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:21:39'),
(4, '230416049', 'Meldayani Gea', '10000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:21:57'),
(5, '230416002', 'Junetty Sitorus', '10000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:27:27'),
(6, '230416001', 'Alfranus Wau', '20000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:27:42'),
(7, '230416003', 'Putri Agustina Damanik', '20000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:27:58'),
(8, '230416010', 'Angelica Destina Halawa', '20000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:28:26'),
(9, '230416016', 'Dede Tambunan', '20000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:28:42'),
(10, '230416007', 'Arzun Zebua', '20000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:28:58'),
(11, '230416031', 'Usman Zamili', '20000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:30:09'),
(12, '230416024', 'Emanuel Hulu', '20000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:30:23'),
(13, '230416019', 'Agustinus Arianto Gea', '20000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:30:31'),
(14, '230416050', 'Syukurman Giawa', '10000', '2026-06-25', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-06-25 08:30:53'),
(16, '230416049', 'Meldayani Gea', '10000', '2026-06-26', 5, 2026, 'Iuran Mei 2026', 'bendahara_2023', '2026-06-26 12:01:15'),
(17, '230416048', 'Laurensia Telaumbanua', '10000', '2026-06-26', 5, 2026, 'Iuran Mei 2026', 'bendahara_2023', '2026-06-26 12:01:36'),
(18, '230416042', 'Rahma Tria Ginting', '10000', '2026-06-26', 5, 2026, 'Iuran Mei 2026', 'bendahara_2023', '2026-06-26 12:02:00'),
(19, '230416041', 'Prizal Sihombing', '20000', '2026-06-26', 5, 2026, 'Iuran Mei 2026', 'bendahara_2023', '2026-06-26 12:02:19'),
(20, '230416031', 'Usman Zamili', '10000', '2026-06-26', 5, 2026, 'Iuran Mei 2026', 'bendahara_2023', '2026-06-26 12:02:39'),
(21, '230416020', 'Rahma Lindu Tetonic Zega', '20000', '2026-06-26', 5, 2026, 'Iuran Mei 2026', 'bendahara_2023', '2026-06-26 12:02:56'),
(22, '230416024', 'Emanuel Hulu', '20000', '2026-06-26', 5, 2026, 'Iuran Mei 2026', 'bendahara_2023', '2026-06-26 12:03:08'),
(25, '230416048', 'Laurensia Telaumbanua', '20000', '2026-07-01', 7, 2026, 'Iuran Jul 2026', 'bendahara_2023', '2026-07-01 16:30:46'),
(26, '230416049', 'Meldayani Gea', '20000', '2026-07-01', 6, 2026, 'Iuran Jun 2026', 'bendahara_2023', '2026-07-01 16:31:07'),
(27, '230416049', 'Meldayani Gea', '20000', '2026-07-01', 7, 2026, 'Iuran Jul 2026', 'bendahara_2023', '2026-07-01 16:31:43');

-- --------------------------------------------------------

--
-- Table structure for table `setoran_kelas`
--

CREATE TABLE `setoran_kelas` (
  `id` int(11) NOT NULL,
  `dari_user` varchar(100) NOT NULL DEFAULT 'bendahara_2023',
  `angkatan` varchar(10) NOT NULL DEFAULT '2023',
  `nominal` decimal(15,0) NOT NULL DEFAULT 0,
  `bulan` tinyint(2) NOT NULL,
  `tahun` year(4) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `status` enum('Menunggu','Diterima') NOT NULL DEFAULT 'Menunggu',
  `tanggal_setor` datetime DEFAULT current_timestamp(),
  `tanggal_terima` datetime DEFAULT NULL,
  `diterima_oleh` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `setoran_kelas`
--

INSERT INTO `setoran_kelas` (`id`, `dari_user`, `angkatan`, `nominal`, `bulan`, `tahun`, `keterangan`, `status`, `tanggal_setor`, `tanggal_terima`, `diterima_oleh`) VALUES
(2, 'bendahara_2023', '2023', '230000', 6, 2026, 'Setoran iuran Angkatan 2023 - Jun 2026', 'Diterima', '2026-06-25 09:39:34', '2026-06-25 09:40:08', 'bendahara_himsi'),
(3, 'bendahara_2023', '2023', '100000', 5, 2026, 'Setoran iuran Angkatan 2023 - Mei 2026', 'Diterima', '2026-06-26 12:03:19', '2026-06-26 12:04:12', 'bendahara_himsi');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `tgl_transaksi` date NOT NULL,
  `tipe` enum('Masuk','Keluar') NOT NULL DEFAULT 'Keluar',
  `kategori` varchar(100) NOT NULL,
  `angkatan` varchar(10) DEFAULT NULL,
  `nominal` decimal(15,0) NOT NULL DEFAULT 0,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `tanggal`, `tgl_transaksi`, `tipe`, `kategori`, `angkatan`, `nominal`, `keterangan`, `created_at`) VALUES
(2, '2026-06-25', '2026-06-25', 'Keluar', 'konsumsi ', '', '50000', '(rapat)', '2026-06-25 08:25:40'),
(3, '2026-06-25', '2026-06-25', 'Masuk', 'Setoran Kelas', '2023', '230000', 'Setoran iuran Angkatan 2023 - Jun 2026', '2026-06-25 09:40:08'),
(4, '2026-06-26', '2026-06-26', 'Masuk', 'Setoran Kelas', '2023', '100000', 'Setoran iuran Angkatan 2023 - Mei 2026', '2026-06-26 12:04:12'),
(5, '2026-06-26', '2026-06-26', 'Masuk', 'Hadiah / Penghargaan', '', '200000', 'Lomba Futsal', '2026-06-26 12:05:03'),
(6, '2026-06-23', '2026-06-23', 'Keluar', 'Bola', '', '50000', 'Futsal ', '2026-06-26 12:05:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('bendahara_himsi','bendahara_2023') NOT NULL DEFAULT 'bendahara_himsi'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'bendahara_himsi', '827ccb0eea8a706c4c34a16891f84e7b', 'bendahara_himsi'),
(2, 'bendahara_2023', '827ccb0eea8a706c4c34a16891f84e7b', 'bendahara_2023');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota_2023`
--
ALTER TABLE `anggota_2023`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- Indexes for table `iuran_kelas`
--
ALTER TABLE `iuran_kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `setoran_kelas`
--
ALTER TABLE `setoran_kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota_2023`
--
ALTER TABLE `anggota_2023`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `iuran_kelas`
--
ALTER TABLE `iuran_kelas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `setoran_kelas`
--
ALTER TABLE `setoran_kelas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
