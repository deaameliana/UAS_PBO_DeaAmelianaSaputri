-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 26, 2026 at 02:21 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_uas_pbo_trpl1a_deaamelianasaputri`
--

-- --------------------------------------------------------

--
-- Table structure for table `tabel_mahasiswa`
--

CREATE TABLE `tabel_mahasiswa` (
  `id_mahasiswa` int NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `semester` int NOT NULL,
  `tarif_ukt_nominal` decimal(12,2) NOT NULL,
  `jenis_pembayaran` enum('Mandiri','Bidikmisi','Prestasi') NOT NULL,
  `golongan_ukt` int DEFAULT NULL,
  `nama_wali` varchar(100) DEFAULT NULL,
  `nomor_kip_kuliah` varchar(50) DEFAULT NULL,
  `dana_saku_subsidi` decimal(12,2) DEFAULT NULL,
  `nama_instansi_beasiswa` varchar(100) DEFAULT NULL,
  `minimal_ipk_syarat` decimal(3,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_mahasiswa`
--

INSERT INTO `tabel_mahasiswa` (`id_mahasiswa`, `nama_mahasiswa`, `nim`, `semester`, `tarif_ukt_nominal`, `jenis_pembayaran`, `golongan_ukt`, `nama_wali`, `nomor_kip_kuliah`, `dana_saku_subsidi`, `nama_instansi_beasiswa`, `minimal_ipk_syarat`) VALUES
(1, 'Andi Susanto', 'TRPL1A001', 1, '4500000.00', 'Mandiri', 4, 'Budi Susanto', NULL, NULL, NULL, NULL),
(2, 'Siti Aminah', 'TRPL1A002', 3, '5500000.00', 'Mandiri', 5, 'Rahman Hasyim', NULL, NULL, NULL, NULL),
(3, 'Reza Pratama', 'TRPL1A003', 1, '3500000.00', 'Mandiri', 3, 'Joko Pratama', NULL, NULL, NULL, NULL),
(4, 'Nisa Salsabila', 'TRPL1A004', 5, '6500000.00', 'Mandiri', 6, 'Hendra', NULL, NULL, NULL, NULL),
(5, 'Bagas Setiawan', 'TRPL1A005', 7, '4500000.00', 'Mandiri', 4, 'Setiawan Agung', NULL, NULL, NULL, NULL),
(6, 'Citra Lestari', 'TRPL1A006', 1, '2500000.00', 'Mandiri', 2, 'Ahmad Yani', NULL, NULL, NULL, NULL),
(7, 'Deni Saputra', 'TRPL1A007', 3, '5500000.00', 'Mandiri', 5, 'Surya Saputra', NULL, NULL, NULL, NULL),
(8, 'Rina Gunawan', 'TRPL1A008', 5, '4500000.00', 'Mandiri', 4, 'Gunawan Wibisono', NULL, NULL, NULL, NULL),
(9, 'Wahyu Hidayat', 'TRPL1A009', 7, '7500000.00', 'Mandiri', 7, 'Hidayatullah', NULL, NULL, NULL, NULL),
(10, 'Fitri Ramadhani', 'TRPL1A010', 1, '2400000.00', 'Bidikmisi', NULL, 'Karyo', 'KIP2023001', '950000.00', NULL, NULL),
(11, 'Ahmad Fauzi', 'TRPL1A011', 3, '2400000.00', 'Bidikmisi', NULL, 'Sunarto', 'KIP2022045', '950000.00', NULL, NULL),
(12, 'Dewi Sartika', 'TRPL1A012', 5, '2400000.00', 'Bidikmisi', NULL, 'Sugeng', 'KIP2021088', '950000.00', NULL, NULL),
(13, 'Fajar Nugroho', 'TRPL1A013', 7, '2400000.00', 'Bidikmisi', NULL, 'Sukirman', 'KIP2020102', '950000.00', NULL, NULL),
(14, 'Lina Marlina', 'TRPL1A014', 1, '2400000.00', 'Bidikmisi', NULL, 'Paryono', 'KIP2023077', '950000.00', NULL, NULL),
(15, 'Eko Prasetyo', 'TRPL1A015', 3, '2400000.00', 'Bidikmisi', NULL, 'Mulyadi', 'KIP2022099', '950000.00', NULL, NULL),
(16, 'Rini Wulandari', 'TRPL1A016', 5, '2400000.00', 'Bidikmisi', NULL, 'Hasanudin', 'KIP2021111', '950000.00', NULL, NULL),
(17, 'Bambang Pamungkas', 'TRPL1A017', 7, '2400000.00', 'Bidikmisi', NULL, 'Supriyanto', 'KIP2020023', '950000.00', NULL, NULL),
(18, 'Putri Tanjung', 'TRPL1A018', 3, '0.00', 'Prestasi', NULL, NULL, NULL, NULL, 'Djarum Foundation', '3.50'),
(19, 'Kevin Sanjaya', 'TRPL1A019', 5, '0.00', 'Prestasi', NULL, NULL, NULL, NULL, 'BCA Finance', '3.25'),
(20, 'Maudy Ayunda', 'TRPL1A020', 7, '0.00', 'Prestasi', NULL, NULL, NULL, NULL, 'Beasiswa Unggulan', '3.50'),
(21, 'Iqbaal Ramadhan', 'TRPL1A021', 3, '0.00', 'Prestasi', NULL, NULL, NULL, NULL, 'Tanoto Foundation', '3.40'),
(22, 'Chelsea Islan', 'TRPL1A022', 5, '0.00', 'Prestasi', NULL, NULL, NULL, NULL, 'CIMB Niaga', '3.25'),
(23, 'Nicholas Saputra', 'TRPL1A023', 7, '0.00', 'Prestasi', NULL, NULL, NULL, NULL, 'Pertamina Sobat Bumi', '3.30'),
(24, 'Dian Sastrowardoyo', 'TRPL1A024', 3, '0.00', 'Prestasi', NULL, NULL, NULL, NULL, 'Bank Indonesia', '3.50'),
(25, 'Reza Rahadian', 'TRPL1A025', 5, '0.00', 'Prestasi', NULL, NULL, NULL, NULL, 'Djarum Foundation', '3.50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tabel_mahasiswa`
--
ALTER TABLE `tabel_mahasiswa`
  ADD PRIMARY KEY (`id_mahasiswa`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tabel_mahasiswa`
--
ALTER TABLE `tabel_mahasiswa`
  MODIFY `id_mahasiswa` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
