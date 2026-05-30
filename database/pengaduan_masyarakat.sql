-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 30, 2026 at 03:49 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pengaduan_masyarakat`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `username`, `password`, `no_hp`, `email`) VALUES
(1, 'Bagas admin', 'admin', 'admin123', '0812345678922', 'bagasadmin@sipesat.com'),
(2, 'rizal admin', 'rizal_admin', 'admin123', '0881038756732', 'rizaladmin@sipesat.com'),
(4, 'Sekar admin', 'sekar_admin', 'admin123', '081781839191', 'sekaradmin@sipesat.com');

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `id_laporan` int(11) NOT NULL,
  `id_masyarakat` int(11) NOT NULL,
  `id_petugas` int(11) DEFAULT NULL,
  `judul_laporan` varchar(200) NOT NULL,
  `isi_laporan` text NOT NULL,
  `foto_laporan` varchar(255) DEFAULT NULL,
  `tanggal_laporan` datetime DEFAULT current_timestamp(),
  `status_laporan` enum('Menunggu','Diproses','Selesai','ditolak') DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`id_laporan`, `id_masyarakat`, `id_petugas`, `judul_laporan`, `isi_laporan`, `foto_laporan`, `tanggal_laporan`, `status_laporan`) VALUES
(7, 4, 2, 'Jalan berlubang', 'Mohon segera di aspal, lokasi Jl Krajan, Rt 11 Rw 02', '1779936816_947.jpg', '2026-05-28 09:53:36', 'Selesai'),
(8, 4, 2, 'ada pengemis', 'meresahkannn', '', '2026-05-28 10:15:53', 'ditolak'),
(9, 5, 2, 'Sampah menumpuk', 'Bau sangat menyengat, mohon di bersihkan, Lokasi Jl Dongbang, Rt 09, Rw 04', '1779939125_858.jpg', '2026-05-28 10:32:05', 'Diproses'),
(10, 6, NULL, 'jembatan ambles', 'jembatan penghubung perbatasan  langlang 2 putus, mohon segera diperbaiki', '1779978004_312.jpg', '2026-05-28 21:20:04', 'Menunggu'),
(11, 3, NULL, 'longsor', 'menutup  Jl gunung langlang 4, tolong ditangani', '1780009078_891.jpg', '2026-05-29 05:57:58', 'Menunggu');

-- --------------------------------------------------------

--
-- Table structure for table `masyarakat`
--

CREATE TABLE `masyarakat` (
  `id_masyarakat` int(11) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `masyarakat`
--

INSERT INTO `masyarakat` (`id_masyarakat`, `nik`, `nama`, `username`, `password`, `alamat`, `no_hp`, `email`) VALUES
(3, '3507240406050005', 'Fahrizal Bagas', 'bagas', 'bagas123', 'Jl Kandangan, Rt 05, Rw 03 , Langlang', '082244001561', 'rizalbagas10@gmail.com'),
(4, '3507241509050006', 'Sekar Fadilah', 'sekar', 'sekar123', 'Jl Krajan, Rt 12, Rw 02, Langlang', '08165310872', 'sekarfadilah15@gmail.com'),
(5, '3507242007050007', 'Rian Firdaus', 'rian', 'rian123', 'Jl Dongbang, Rt 09, Rw 04,  Langlang', '081471422922', 'rianfirdaus07@gmail.com'),
(6, '3507241106030001', 'Varis Afdholin', 'varis', 'varis123', 'Jl Kaliserek, Rt 07, Rw 01,  Langlang', '081391849182', 'varisafd01@gmail.com'),
(8, '3507241108080008', 'Bagus Candra', 'bagus', 'bagus123', 'Jl Pesantren, Rt 04, Rw 02, Langlang', '082746281831', 'baguscan20@gmail.com'),
(9, '3507241837920005', 'Hifzhuddin Rashif', 'rashif', 'rashif123', 'Jl Umbulan, Rt 12, Rw 01,  Langlang', '082829471919', 'rasyifhifz01@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `petugas`
--

CREATE TABLE `petugas` (
  `id_petugas` int(11) NOT NULL,
  `nama_petugas` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `petugas`
--

INSERT INTO `petugas` (`id_petugas`, `nama_petugas`, `username`, `password`, `no_hp`, `email`) VALUES
(1, 'Fahrizal petugas', 'bagas_petugas', 'petugas123', '081234567890', 'admin@sipesat.com'),
(2, 'Petugas Lapangan', 'petugas', 'petugas123', '081234567891', 'petugas@sipesat.com'),
(5, 'Yuda petugas', 'Yuda_petugas', 'petugas123', '082492942719', 'yudaaa68@sipesat.com');

-- --------------------------------------------------------

--
-- Table structure for table `tanggapan`
--

CREATE TABLE `tanggapan` (
  `id_tanggapan` int(11) NOT NULL,
  `id_laporan` int(11) NOT NULL,
  `id_petugas` int(11) NOT NULL,
  `isi_tanggapan` text NOT NULL,
  `tanggal_tanggapan` datetime DEFAULT current_timestamp(),
  `status_tanggapan` enum('Menunggu','Diproses','Selesai','ditolak') DEFAULT 'Menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tanggapan`
--

INSERT INTO `tanggapan` (`id_tanggapan`, `id_laporan`, `id_petugas`, `isi_tanggapan`, `tanggal_tanggapan`, `status_tanggapan`) VALUES
(5, 7, 2, 'jalan sudah diperbaiki. terimakasih laporannya', '2026-05-29 06:01:20', 'Selesai'),
(6, 8, 2, 'tidak ada bukti', '2026-05-28 10:16:33', 'ditolak'),
(7, 9, 2, 'Truk sampah akan menuju lokasi', '2026-05-28 10:34:57', 'Diproses');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`id_laporan`),
  ADD KEY `id_masyarakat` (`id_masyarakat`),
  ADD KEY `id_petugas` (`id_petugas`);

--
-- Indexes for table `masyarakat`
--
ALTER TABLE `masyarakat`
  ADD PRIMARY KEY (`id_masyarakat`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `petugas`
--
ALTER TABLE `petugas`
  ADD PRIMARY KEY (`id_petugas`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD PRIMARY KEY (`id_tanggapan`),
  ADD KEY `id_laporan` (`id_laporan`),
  ADD KEY `id_petugas` (`id_petugas`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `laporan`
--
ALTER TABLE `laporan`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `masyarakat`
--
ALTER TABLE `masyarakat`
  MODIFY `id_masyarakat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `petugas`
--
ALTER TABLE `petugas`
  MODIFY `id_petugas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tanggapan`
--
ALTER TABLE `tanggapan`
  MODIFY `id_tanggapan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `laporan`
--
ALTER TABLE `laporan`
  ADD CONSTRAINT `laporan_ibfk_1` FOREIGN KEY (`id_masyarakat`) REFERENCES `masyarakat` (`id_masyarakat`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `laporan_ibfk_2` FOREIGN KEY (`id_petugas`) REFERENCES `petugas` (`id_petugas`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD CONSTRAINT `tanggapan_ibfk_1` FOREIGN KEY (`id_laporan`) REFERENCES `laporan` (`id_laporan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tanggapan_ibfk_2` FOREIGN KEY (`id_petugas`) REFERENCES `petugas` (`id_petugas`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
