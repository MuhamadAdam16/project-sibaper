-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 16, 2024 at 02:36 PM
-- Server version: 10.4.6-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sibaper`
--

-- --------------------------------------------------------

--
-- Table structure for table `jenis_barang`
--

CREATE TABLE `jenis_barang` (
  `id_jenis` varchar(50) NOT NULL,
  `jenis_brg` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `jenis_barang`
--

INSERT INTO `jenis_barang` (`id_jenis`, `jenis_brg`) VALUES
('1', 'ATK'),
('2', 'ALAT KEBERSIHAN'),
('3', 'PERLENGKAPAN LAINNYA');

-- --------------------------------------------------------

--
-- Table structure for table `pemasukan`
--

CREATE TABLE `pemasukan` (
  `id` int(11) NOT NULL,
  `unit` varchar(30) NOT NULL,
  `kode_brg` varchar(7) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tgl_masuk` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pemasukan`
--

INSERT INTO `pemasukan` (`id`, `unit`, `kode_brg`, `jumlah`, `tgl_masuk`) VALUES
(18, 'Siti Rusdah', '111.002', 100, '2020-11-12'),
(19, 'Siti Rusdah', '111.001', 12, '2020-11-13'),
(20, 'Siti Rusdah', '111.001', 10, '2020-11-13'),
(21, 'Siti Rusdah', '111.002', 10, '2020-11-13'),
(22, 'Siti Rusdah', '111.003', 10, '2020-11-13'),
(23, 'Siti Rusdah', '111.001', 10, '2020-11-19'),
(24, 'Siti Rusdah', '112.002', 10, '2020-11-19'),
(25, 'bendahara', '111.004', 20, '2022-11-16'),
(26, 'Mamang', '111.008', 1, '2024-06-12'),
(27, 'Mamang', '112.006', 1, '2024-06-12'),
(28, 'Mamang', '111.014', 1, '2024-06-12'),
(29, 'Mamang', '112.010', 1, '2024-06-12'),
(30, 'Mamang', '113.002', 1, '2024-06-12'),
(31, 'Mamang', '111.011', 1, '2024-06-12'),
(32, 'Mamang', '111.012', 1, '2024-06-12'),
(33, 'Mamang', '111.007', 5, '2024-06-14'),
(34, 'Mamang', '113.003', 1, '2024-06-14'),
(35, 'Mamang', '112.006', 2, '2024-06-14'),
(36, 'Mamang', '113.001', 2, '2024-06-15');

--
-- Triggers `pemasukan`
--
DELIMITER $$
CREATE TRIGGER `MASUK` AFTER INSERT ON `pemasukan` FOR EACH ROW BEGIN
  update stokbarang SET stok=stok + NEW.jumlah 
  WHERE kode_brg = NEW.kode_brg;
  
  update stokbarang SET sisa=sisa + NEW.jumlah 
  WHERE kode_brg = NEW.kode_brg;
  
	update pengajuan SET status=1 WHERE kode_brg=NEW.kode_brg AND 
	unit=NEW.unit;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `pembelian_barang`
--

CREATE TABLE `pembelian_barang` (
  `id` int(11) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `nama_toko` varchar(255) DEFAULT NULL,
  `kode_brg` varchar(255) DEFAULT NULL,
  `kuantitas` int(11) DEFAULT NULL,
  `created_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `nama_penjual` varchar(255) DEFAULT NULL,
  `bon` varchar(255) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `penerima` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pembelian_barang`
--

INSERT INTO `pembelian_barang` (`id`, `tanggal`, `nama_toko`, `kode_brg`, `kuantitas`, `created_by`, `created_at`, `updated_by`, `updated_at`, `nama_penjual`, `bon`, `bukti`, `penerima`) VALUES
(5, '0011-11-11', 'sdfdsf', '113.003', 3, 'Admin', '2024-07-22 13:27:55', NULL, '2024-07-22 13:27:55', 'sdfsvs', '../assets/uploads/20240722152755Laporan Pra Scp Asep Teguh Hidayat.pdf', '../assets/uploads/20240722152755310-Article Text-381-1-10-20181116.pdf', 'dsfds'),
(6, '1232-11-11', 'dsfds', '113.003', 3, 'Admin', '2024-07-22 13:28:53', NULL, '2024-07-22 13:28:53', 'sdfsf', '../assets/uploads/20240722152853310-Article Text-381-1-10-20181116.pdf', '../assets/uploads/20240722152853UNDANGAN CHARACTER BUILDING MAHASISWA BEASISWA.pdf', 'wefd'),
(7, '0011-11-11', 'wqew', '112.002', 3, 'Admin', '2024-07-25 13:02:51', NULL, '2024-07-25 13:02:51', 'asdsa', '../assets/uploads/2024072515025196956c70069befc10f2d5ce2726ccb04 (1).pdf', '../assets/uploads/20240725150251ASEP TEGUH HIDAYAT Resume.pdf', 'eds');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan`
--

CREATE TABLE `pengajuan` (
  `id_pengajuan` int(11) NOT NULL,
  `uuid_pengajuan` varchar(100) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updatedBy` varchar(100) DEFAULT NULL,
  `tanggal` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pengajuan`
--

INSERT INTO `pengajuan` (`id_pengajuan`, `uuid_pengajuan`, `user_id`, `created_at`, `updated_at`, `updatedBy`, `tanggal`) VALUES
(163, 'jdfj', 3, '2024-07-25 17:31:37', '2024-07-25 17:31:37', NULL, '2024-07-26'),
(164, '3b2b064c-ec5d-44dc-89d8-8ef1d11771b3', 1, '2024-07-25 17:39:44', '2024-07-25 17:39:44', NULL, '2024-07-26'),
(165, '0ef48d0e-0370-4516-b340-cb63ca6585b9', 1, '2024-07-25 17:40:27', '2024-07-25 17:40:27', NULL, '2024-07-26'),
(166, '84d02a42-5da4-4a74-b5f1-6d7a36c488dd', 2, '2024-07-25 17:45:15', '2024-07-25 17:45:15', NULL, '2024-07-26'),
(167, '21dc35f4-f69b-4839-bd7a-1e0a315041e9', 21, '2024-07-25 18:44:21', '2024-07-25 18:44:21', NULL, '2024-07-26'),
(168, '8aed17f1-0b71-4e00-bb9f-03027cfd0ed4', 21, '2024-07-25 18:45:51', '2024-07-25 18:45:51', NULL, '2024-07-26'),
(169, '95dab981-c35a-4da2-b39c-196a9c318132', 21, '2024-07-25 18:49:05', '2024-07-25 18:49:05', NULL, '2024-07-26'),
(170, '118365a0-9e00-46f2-aa38-3686c5863bca', 21, '2024-07-25 18:49:13', '2024-07-25 18:49:13', NULL, '2024-07-26'),
(171, '48474c03-78ea-4e63-adac-77840e3be784', 21, '2024-07-25 18:49:49', '2024-07-25 18:49:49', NULL, '2024-07-26'),
(172, 'dce0579b-fcd8-4b57-a52d-d486034c4d23', 21, '2024-07-25 19:00:39', '2024-07-25 19:00:39', NULL, '2024-07-26'),
(173, 'e103e20e-1291-405e-9d12-daf50492c6cd', 21, '2024-07-25 19:02:08', '2024-07-25 19:02:08', NULL, '2024-07-26'),
(174, '1d558e47-02f8-4906-b74a-b44118f64072', 21, '2024-07-25 19:03:21', '2024-07-25 19:03:21', NULL, '2024-07-26'),
(175, 'c6b6e35e-8edb-43fd-8b34-7a8e535f4bc8', 21, '2024-07-25 19:03:24', '2024-07-25 19:03:24', NULL, '2024-07-26'),
(176, 'ff8d95e4-b0f3-4491-902a-4305d674e6d3', 21, '2024-07-25 19:05:43', '2024-07-25 19:05:43', NULL, '2024-07-26'),
(177, '8c6ca4ff-7596-4f24-b088-1357f4211090', 21, '2024-07-25 19:06:17', '2024-07-25 19:06:17', NULL, '2024-07-26'),
(178, '99a5ee2f-c7b6-4d21-94be-51417e93a6cc', 21, '2024-07-25 19:06:18', '2024-07-25 19:06:18', NULL, '2024-07-26'),
(179, '8e13c631-6882-441d-8eec-35ae2815774e', 21, '2024-07-25 19:06:38', '2024-07-25 19:06:38', NULL, '2024-07-26'),
(180, '4a0b1467-20f9-4fa0-814d-94d4c5d61c94', 21, '2024-07-25 19:07:16', '2024-07-25 19:07:16', NULL, '2024-07-26'),
(181, 'e8451fd7-bbbb-4df1-9f1f-6a14d82b5e6d', 21, '2024-07-25 19:07:23', '2024-07-25 19:07:23', NULL, '2024-07-26'),
(182, '0e3535d3-ae92-4f9a-98b4-15fc8472e6d3', 21, '2024-07-25 19:07:31', '2024-07-25 19:07:31', NULL, '2024-07-26'),
(183, '715cc869-4b80-45bd-a480-ef50ca989273', 21, '2024-07-25 19:07:47', '2024-07-25 19:07:47', NULL, '2024-07-26'),
(184, '715cc869-4b80-45bd-a480-ef50ca989273', 21, '2024-07-25 19:07:47', '2024-07-25 19:07:47', NULL, '2024-07-26'),
(185, '459e8e9b-c728-43dc-b553-af1eabaea6c9', 21, '2024-07-25 19:09:24', '2024-07-25 19:09:24', NULL, '2024-07-26'),
(186, '459e8e9b-c728-43dc-b553-af1eabaea6c9', 21, '2024-07-25 19:09:24', '2024-07-25 19:09:24', NULL, '2024-07-26'),
(187, '904673ba-44f1-44f0-8eba-b2ed95f7a2cc', 21, '2024-07-25 19:09:25', '2024-07-25 19:09:25', NULL, '2024-07-26'),
(188, '904673ba-44f1-44f0-8eba-b2ed95f7a2cc', 21, '2024-07-25 19:09:25', '2024-07-25 19:09:25', NULL, '2024-07-26'),
(189, 'a4490522-c2e3-446b-bfd9-ed44d01ce2be', 21, '2024-07-25 19:09:25', '2024-07-25 19:09:25', NULL, '2024-07-26'),
(190, 'a4490522-c2e3-446b-bfd9-ed44d01ce2be', 21, '2024-07-25 19:09:25', '2024-07-25 19:09:25', NULL, '2024-07-26'),
(191, '90858062-e2d0-4da1-92e4-9694c86586d2', 21, '2024-07-25 19:09:25', '2024-07-25 19:09:25', NULL, '2024-07-26'),
(192, '90858062-e2d0-4da1-92e4-9694c86586d2', 21, '2024-07-25 19:09:25', '2024-07-25 19:09:25', NULL, '2024-07-26'),
(193, '5c5d02a7-a45f-4481-ba9e-73c0433ef9b4', 21, '2024-07-25 19:10:25', '2024-07-25 19:10:25', NULL, '2024-07-26'),
(194, '4950b01f-9e91-4cc8-a00a-31fe526338a7', 21, '2024-07-25 19:10:52', '2024-07-25 19:10:52', NULL, '2024-07-26'),
(195, '0bd59e54-0a81-4b2a-abf8-086e59fee482', 21, '2024-07-25 19:11:04', '2024-07-25 19:11:04', NULL, '2024-07-26'),
(196, '07c04403-a6ad-4f57-ab3b-8cb66182b37c', 21, '2024-07-25 19:11:14', '2024-07-25 19:11:14', NULL, '2024-07-26'),
(197, 'ef9a0666-f824-4ee7-a67c-8de111e46f84', 21, '2024-07-25 19:12:34', '2024-07-25 19:12:34', NULL, '2024-07-26'),
(198, '613c7e79-3f2a-4e86-a060-fe02a95a6cae', 21, '2024-07-25 19:14:37', '2024-07-25 19:14:37', NULL, '2024-07-26'),
(199, 'cb44b1f9-d552-4ea4-a56a-49e03a8ff26f', 21, '2024-07-26 06:10:45', '2024-07-26 06:10:45', NULL, '2024-07-26'),
(200, 'd29c062d-880f-4f45-a544-3eb10135b06e', 21, '2024-07-26 06:12:00', '2024-07-26 06:12:00', NULL, '2024-07-26'),
(201, '1399743d-f6b8-4913-ae6d-1a51954d3b20', 21, '2024-07-26 06:12:25', '2024-07-26 06:12:25', NULL, '2024-07-26'),
(202, '090eb64b-bae6-4fd1-baff-5cd917dab644', 21, '2024-07-26 17:38:06', '2024-07-26 17:38:06', NULL, '2024-07-27'),
(203, '3b255b8e-1f1e-4e6c-83a3-cd2f821aaeaa', 21, '2024-07-26 17:39:50', '2024-07-26 17:39:50', NULL, '2024-07-27'),
(204, '1d29d337-836b-4a71-8534-812feb9fec06', 21, '2024-07-27 13:30:33', '2024-07-27 13:30:33', NULL, '2024-07-27'),
(205, '1c20dbac-19ad-49e3-ab25-e79dd6a07bdf', 21, '2024-07-27 13:31:42', '2024-07-27 13:31:42', NULL, '2024-07-27'),
(206, 'f35b5c5f-62cd-47aa-83be-2d2141a4602e', 21, '2024-08-15 00:50:24', '2024-08-15 00:50:24', NULL, '2024-08-15'),
(207, 'cd2e2de8-15d9-485d-bee2-8d9022c6cadf', 21, '2024-08-15 00:50:56', '2024-08-15 00:50:56', NULL, '2024-08-15'),
(208, 'b031e21a-2d20-452f-8b74-aa3f22177456', 21, '2024-08-15 12:26:56', '2024-08-15 12:26:56', NULL, '2024-08-15');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_detail`
--

CREATE TABLE `pengajuan_detail` (
  `id_pengajuan` int(11) NOT NULL,
  `unit` varchar(20) NOT NULL,
  `nama_brg` varchar(255) NOT NULL,
  `id_jenis` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `satuan` varchar(11) NOT NULL,
  `hargabarang` double NOT NULL,
  `total` double NOT NULL,
  `tgl_pengajuan` date NOT NULL DEFAULT curdate(),
  `status` varchar(255) NOT NULL,
  `id_user` bigint(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updatedBy` varchar(100) DEFAULT NULL,
  `uuid_pengajuan` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pengajuan_detail`
--

INSERT INTO `pengajuan_detail` (`id_pengajuan`, `unit`, `nama_brg`, `id_jenis`, `jumlah`, `satuan`, `hargabarang`, `total`, `tgl_pengajuan`, `status`, `id_user`, `created_at`, `updated_at`, `updatedBy`, `uuid_pengajuan`) VALUES
(144, 'Mamang', '112.006', 2, 2, 'SATUAN', 24000, 0, '2024-06-14', '1', 0, '2024-07-24 05:27:42', '2024-07-24 05:27:42', NULL, NULL),
(146, 'Mamang', '113.001', 3, 2, 'SATUAN', 45000, 0, '2024-06-15', '1', 0, '2024-07-24 05:27:42', '2024-07-24 05:27:42', NULL, NULL),
(147, 'Unit A', 'BRG001', 1, 10, 'pcs', 100.5, 1005, '2024-07-23', '1', 0, '2024-07-24 05:27:42', '2024-07-24 05:27:42', NULL, NULL),
(148, 'Unit A', 'BRG001', 1, 10, 'pcs', 100.5, 1005, '2024-07-23', 'waiting', 0, '2024-07-24 05:27:42', '2024-07-24 05:27:42', NULL, NULL),
(149, 'Unit A', 'BRG001', 1, 10, 'pcs', 100.5, 1005, '2024-07-23', 'waiting', 0, '2024-07-24 05:27:42', '2024-07-24 05:27:42', NULL, NULL),
(150, 'udin', 'naruto', 2, 5, 'piciis', 0, 160, '2024-07-24', 'waiting', 0, '2024-07-24 05:27:42', '2024-07-24 05:27:42', NULL, NULL),
(151, 'udin', 'bebatuan', 1, 4, 'Pack', 0, 12, '2024-07-24', 'waiting', 0, '2024-07-24 05:27:42', '2024-07-24 05:27:42', NULL, NULL),
(152, 'udin', 'df', 2, 3, 'manusai', 0, 9, '2024-07-24', 'waiting', 0, '2024-07-24 05:27:42', '2024-07-24 05:27:42', NULL, NULL),
(153, 'udin', 'sads', 2, 4, 'Manusia', 0, 8, '2024-07-24', 'waiting', 0, '2024-07-24 05:27:42', '2024-07-24 05:27:42', NULL, NULL),
(154, 'udin', 'Pena warna', 2, 3, '3', 0, 135, '2024-07-24', 'waiting', 0, '2024-07-24 05:27:42', '2024-07-24 05:27:42', NULL, NULL),
(155, 'udin', '32', 2, 3, 'e33', 3, 9, '2024-07-24', 'waiting', 0, '2024-07-24 05:27:42', '2024-07-24 05:27:42', NULL, NULL),
(156, 'udin', 'BUKU TULIS FOLIOo', 1, 34, 'PACK', 2, 68, '2024-07-24', 'Ditolak', 24, '2024-07-24 05:27:42', '2024-07-24 05:27:42', NULL, NULL),
(157, 'udin', 'Buku gambar', 3, 444, 'PACK', 50, 22200000, '2024-07-24', 'Disetujui', 24, '2024-07-24 05:28:33', '2024-07-24 05:39:38', NULL, NULL),
(158, 'udin', 'Buku Binder', 2, 2, 'DUS', 500000, 1000000, '2024-07-24', 'Disetujui', 24, '2024-07-24 05:31:59', '2024-08-12 18:03:22', NULL, NULL),
(159, 'Mamang', 'maung', 1, 3, 'miang', 33, 99, '2024-07-25', 'Disetujui', 21, '2024-07-25 13:41:43', '2024-08-15 00:46:28', NULL, NULL),
(160, 'Admin', 'maung', 1, 3, 'miang', 33, 99, '2024-07-25', 'Waiting', 1, '2024-07-25 13:42:28', '2024-07-25 13:42:28', NULL, NULL),
(161, 'Admin', 'maung', 1, 3, 'miang', 33, 99, '2024-07-25', 'Waiting', 1, '2024-07-25 13:43:22', '2024-07-25 13:43:22', NULL, NULL),
(162, 'Admin', 'Laptop Asuss', 2, 5, 'Unit', 9000000, 45000000, '2024-07-25', 'Disetujui', 1, '2024-07-25 13:43:33', '2024-08-16 12:28:59', '0', NULL),
(163, 'Mamang', 'v', 1, 3, 'fdg', 0, 9, '0000-00-00', 'Waiting', 21, '2024-07-25 19:11:14', '2024-07-25 19:11:14', NULL, '07c04403-a6ad-4f57-ab3b-8cb66182b37c'),
(164, 'Mamang', 'v', 1, 3, 'fdg', 0, 9, '0000-00-00', 'Waiting', 21, '2024-07-25 19:12:34', '2024-07-25 19:12:34', NULL, 'ef9a0666-f824-4ee7-a67c-8de111e46f84'),
(165, 'Mamang', 'ty', 2, 5, 'ty', 0, 20, '0000-00-00', 'Waiting', 21, '2024-07-25 19:12:34', '2024-07-25 19:12:34', NULL, 'ef9a0666-f824-4ee7-a67c-8de111e46f84'),
(166, 'Mamang', 'v', 1, 3, 'fdg', 3, 9, '0000-00-00', 'Waiting', 21, '2024-07-25 19:14:37', '2024-07-25 19:14:37', NULL, '613c7e79-3f2a-4e86-a060-fe02a95a6cae'),
(167, 'Mamang', 'ty', 2, 5, 'ty', 4, 20, '0000-00-00', 'Waiting', 21, '2024-07-25 19:14:37', '2024-07-25 19:14:37', NULL, '613c7e79-3f2a-4e86-a060-fe02a95a6cae'),
(168, 'Mamang', 'dgf', 1, 3, 'fgd', 343, 1029, '0000-00-00', 'Waiting', 21, '2024-07-26 06:10:45', '2024-07-26 06:10:45', NULL, 'cb44b1f9-d552-4ea4-a56a-49e03a8ff26f'),
(169, 'Mamang', 'fdg', 2, 6, '45', 4, 24, '0000-00-00', 'Waiting', 21, '2024-07-26 06:12:00', '2024-07-26 06:12:00', NULL, 'd29c062d-880f-4f45-a544-3eb10135b06e'),
(170, 'Mamang', 'agus', 2, 5, 'agas', 4, 20, '0000-00-00', 'Waiting', 21, '2024-07-26 06:12:25', '2024-07-26 06:12:25', NULL, '1399743d-f6b8-4913-ae6d-1a51954d3b20'),
(171, 'Mamang', '536', 1, 4, 'retw', 3, 12, '0000-00-00', 'Waiting', 21, '2024-07-26 17:38:06', '2024-07-26 17:38:06', NULL, '090eb64b-bae6-4fd1-baff-5cd917dab644'),
(172, 'Mamang', 'SANGUAN', 1, 5, '324', 34, 170, '2024-07-27', 'Ditolak', 21, '2024-07-26 17:39:50', '2024-08-12 18:19:18', NULL, '3b255b8e-1f1e-4e6c-83a3-cd2f821aaeaa'),
(173, 'Mamang', 'Pena warna biru', 1, 4, 'dasawarsa', 600000, 2400000, '2024-07-27', 'Disetujui', 21, '2024-07-27 13:30:33', '2024-08-12 18:19:16', NULL, '1d29d337-836b-4a71-8534-812feb9fec06'),
(174, 'Mamang', 'buku bahasa', 3, 666666, 'tidak terde', 33, 21999978, '2024-07-27', 'Disetujui', 21, '2024-07-27 13:31:42', '2024-08-12 18:16:37', NULL, '1c20dbac-19ad-49e3-ab25-e79dd6a07bdf'),
(175, 'Mamang', 'gjhghjgjhk', 2, 687678, 'gukgjhgghjg', 88, 60515664, '2024-07-27', 'Disetujui', 21, '2024-07-27 13:31:42', '2024-08-12 18:19:10', NULL, '1c20dbac-19ad-49e3-ab25-e79dd6a07bdf'),
(176, 'Mamang', 'Hp nokia', 2, 1, 'satuan', 44444, 44444, '2024-08-15', 'Ditolak', 21, '2024-08-15 00:50:24', '2024-08-15 12:26:13', NULL, 'f35b5c5f-62cd-47aa-83be-2d2141a4602e'),
(177, 'Mamang', 'hp samsang', 3, 3, 'BUAH', 9000000, 27000000, '2024-08-15', 'Disetujui', 21, '2024-08-15 00:50:56', '2024-08-15 00:51:29', NULL, 'cd2e2de8-15d9-485d-bee2-8d9022c6cadf'),
(178, 'Mamang', 'Hp siomai', 3, 1, 'BUAH', 9000000, 9000000, '2024-08-15', 'Disetujui', 21, '2024-08-15 12:26:56', '2024-08-15 12:27:17', NULL, 'b031e21a-2d20-452f-8b74-aa3f22177456');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_sementara`
--

CREATE TABLE `pengajuan_sementara` (
  `id_pengajuan_sementara` int(11) NOT NULL,
  `unit` varchar(20) NOT NULL,
  `kode_brg` varchar(7) NOT NULL,
  `id_jenis` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `hargabarang` double NOT NULL,
  `total` double NOT NULL,
  `tgl_pengajuan` date NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pengajuan_sementara`
--

INSERT INTO `pengajuan_sementara` (`id_pengajuan_sementara`, `unit`, `kode_brg`, `id_jenis`, `jumlah`, `satuan`, `hargabarang`, `total`, `tgl_pengajuan`, `status`) VALUES
(148, '<br /><b>Notice</b>:', '111.006', 1, 34, 'PACK', 15500, 527000, '2024-07-06', 0),
(149, 'Mamang', '111.007', 1, 44, 'BUAH', 10000, 440000, '2024-07-06', 0),
(150, 'Mamang', '111.013', 1, 2, 'SATUAN', 9000, 18000, '2024-07-23', 0),
(151, 'Mamang', '112.002', 2, 1, 'BUAH', 15000, 15000, '2024-07-23', 0),
(152, 'Mamang', '111.008', 1, 4, 'BUAH', 5000, 20000, '2024-07-23', 0);

-- --------------------------------------------------------

--
-- Table structure for table `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `id` int(11) NOT NULL,
  `unit` varchar(20) NOT NULL,
  `kode_brg` varchar(7) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tgl_keluar` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pengeluaran`
--

INSERT INTO `pengeluaran` (`id`, `unit`, `kode_brg`, `jumlah`, `tgl_keluar`) VALUES
(77, 'Mamang', '111.007', 2, '2024-06-14'),
(78, 'Mamang', '112.001', 15, '2024-06-15'),
(79, 'Mamang', '112.002', 4, '2024-06-15'),
(80, 'Mamang', '112.006', 3, '2024-06-15'),
(81, 'Mamang', '112.006', 1, '2024-06-15'),
(82, 'Mamang', '111.007', 22, '2024-07-06'),
(83, 'Mamang', '111.008', 1, '2024-07-06'),
(84, 'Mamang', '111.006', 1, '2024-07-14'),
(85, 'Mamang', '111.006', 1, '2024-07-23'),
(86, 'Mamang', '112.002', 1, '2024-07-23'),
(87, 'Mamang', '112.001', 1, '2024-07-23'),
(88, 'Mamang', '112.007', 1, '2024-07-23'),
(89, 'Mamang', '113.002', 1, '2024-07-25'),
(90, 'udin', '112.002', 1, '2024-07-25'),
(91, 'udin', '111.006', 1, '2024-07-25'),
(92, 'udin', '112.006', 1, '2024-07-27'),
(93, 'Mamang', '111.006', 50, '2024-07-27'),
(94, 'Mamang', '111.007', 1, '2024-08-11'),
(95, 'udin', '111.007', 1, '2024-08-11'),
(96, 'udin', '112.002', 1, '2024-08-11'),
(97, 'udin', '113.001', 1, '2024-08-11'),
(98, 'udin', '111.006', 1, '2024-08-11'),
(99, 'Mamang', '112.001', 1, '2024-08-11'),
(100, 'Mamang', '111.006', 1, '2024-08-11'),
(101, 'udin', '112.001', 1, '2024-08-11');

--
-- Triggers `pengeluaran`
--
DELIMITER $$
CREATE TRIGGER `TG_STOK_UPDATE` AFTER INSERT ON `pengeluaran` FOR EACH ROW BEGIN
	update stokbarang SET keluar=keluar + NEW.jumlah, 
	sisa=stok-keluar WHERE 
	kode_brg = NEW.kode_brg;

	update permintaan SET status=1 WHERE kode_brg=NEW.kode_brg AND 
	unit=NEW.unit;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `permintaan`
--

CREATE TABLE `permintaan` (
  `id_permintaan` int(100) NOT NULL,
  `unit` varchar(20) NOT NULL,
  `instansi` varchar(20) NOT NULL,
  `kode_brg` varchar(7) NOT NULL,
  `id_jenis` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tgl_permintaan` date NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `permintaan`
--

INSERT INTO `permintaan` (`id_permintaan`, `unit`, `instansi`, `kode_brg`, `id_jenis`, `jumlah`, `tgl_permintaan`, `status`) VALUES
(133, 'Mamang', 'User', '112.006', 2, 1, '2024-06-15', 1),
(131, 'Mamang', 'User', '112.006', 2, 3, '2024-06-15', 1),
(132, 'Mamang', 'User', '112.002', 2, 4, '2024-06-15', 1),
(130, 'Mamang', 'User', '112.001', 2, 15, '2024-06-15', 1),
(129, 'Mamang', 'User', '111.007', 1, 2, '2024-06-14', 1),
(134, 'Mamang', 'User', '111.007', 1, 22, '2024-07-06', 1),
(135, 'Mamang', 'User', '111.008', 1, 1, '2024-07-06', 1),
(136, 'Mamang', 'User', '111.006', 1, 1, '2024-07-14', 1),
(137, 'Mamang', 'User', '111.006', 1, 1, '2024-07-23', 1),
(139, 'Mamang', 'User', '112.002', 2, 1, '2024-07-23', 1),
(138, 'Mamang', 'User', '111.006', 1, 1, '2024-07-23', 1),
(141, 'Mamang', 'User', '112.007', 2, 1, '2024-07-23', 1),
(140, 'Mamang', 'User', '112.001', 2, 1, '2024-07-23', 1),
(142, 'Mamang', 'User', '113.002', 3, 1, '2024-07-23', 1),
(144, 'udin', 'user', '112.002', 2, 1, '2024-07-24', 1),
(143, 'udin', 'user', '111.006', 1, 1, '2024-07-24', 1),
(145, 'udin', 'user', '112.006', 2, 1, '2024-07-25', 1),
(146, 'Mamang', 'User', '111.007', 1, 445, '2024-07-26', 1),
(147, 'Mamang', 'User', '111.006', 1, 50, '2024-07-26', 1),
(148, 'Mamang', 'User', '111.007', 1, 14, '2024-07-27', 1),
(150, 'Mamang', 'User', '111.007', 1, 1, '2024-08-11', 1),
(151, 'udin', 'user', '111.007', 1, 1, '2024-08-11', 1),
(152, 'Mamang', 'User', '111.007', 1, 14, '2024-07-27', 1),
(153, 'udin', 'user', '112.002', 2, 1, '2024-08-11', 1),
(154, 'udin', 'user', '113.001', 3, 1, '2024-08-11', 1),
(155, 'udin', 'user', '111.006', 1, 1, '2024-08-11', 1),
(156, 'Mamang', 'User', '112.001', 2, 1, '2024-08-11', 1),
(157, 'Mamang', 'User', '111.006', 1, 1, '2024-08-11', 1),
(158, 'udin', 'user', '112.001', 2, 1, '2024-08-11', 1),
(159, 'Mamang', 'User', '112.001', 2, 1, '2024-08-11', 1),
(160, 'Mamang', 'User', '111.006', 1, 1, '2024-08-12', 0);

-- --------------------------------------------------------

--
-- Table structure for table `sementara`
--

CREATE TABLE `sementara` (
  `id_sementara` int(100) NOT NULL,
  `unit` varchar(50) NOT NULL,
  `instansi` varchar(20) NOT NULL,
  `kode_brg` varchar(7) NOT NULL,
  `id_jenis` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tgl_permintaan` date NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sementara`
--

INSERT INTO `sementara` (`id_sementara`, `unit`, `instansi`, `kode_brg`, `id_jenis`, `jumlah`, `tgl_permintaan`, `status`) VALUES
(148, 'Mamang', 'User', '111.007', 1, 14, '2024-07-27', 0);

-- --------------------------------------------------------

--
-- Table structure for table `stokbarang`
--

CREATE TABLE `stokbarang` (
  `id_kode_brg` int(2) NOT NULL,
  `kode_brg` varchar(7) CHARACTER SET latin1 NOT NULL,
  `id_jenis` int(2) NOT NULL,
  `nama_brg` varchar(50) CHARACTER SET latin1 NOT NULL,
  `hargabarang` varchar(50) CHARACTER SET latin1 NOT NULL,
  `satuan` varchar(50) CHARACTER SET latin1 NOT NULL,
  `stok` int(11) NOT NULL,
  `keluar` int(11) NOT NULL,
  `sisa` int(11) NOT NULL,
  `keterangan` varchar(50) CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `stokbarang`
--

INSERT INTO `stokbarang` (`id_kode_brg`, `kode_brg`, `id_jenis`, `nama_brg`, `hargabarang`, `satuan`, `stok`, `keluar`, `sisa`, `keterangan`) VALUES
(28, '111.006', 1, 'BUKU TULIS FOLIO', '15500', 'PACK', 698, 55, 643, ''),
(29, '111.007', 1, 'PENSIL', '10000', 'BUAH', 1007, 37, 970, ''),
(30, '111.008', 1, 'ISI CUTTOR', '5000', 'BUAH', 1, 1, 0, ''),
(31, '111.009', 1, 'LAKBAN BENING GOLD TAPE', '12000', 'BUAH', 0, 0, 0, ''),
(32, '111.010', 1, 'DOUBLE TAPE', '15000', 'PACK', 100, 0, 0, ''),
(33, '111.011', 1, 'SELOTIP', '8000', 'PACK', 1, 0, 1, ''),
(34, '111.012', 1, 'LEM KERTAS', '2500', 'SATUAN', 1, 0, 1, ''),
(35, '111.013', 1, 'REMOVER STAPLER', '9000', 'SATUAN', 0, 0, 0, ''),
(36, '112.001', 2, 'LAP PEL', '15000', 'BUAH', 100, 29, 71, ''),
(37, '112.002', 2, 'EMBER', '15000', 'BUAH', 13, 14, -1, ''),
(40, '112.004', 2, 'KANEBO', '10000', 'SATUAN', 0, 2, -2, ''),
(41, '112.005', 2, 'PEMBERSIH KACA', '15000', 'SATUAN', 0, 0, 0, ''),
(42, '112.006', 2, 'SABUN CUCI TANGAN', '24000', 'SATUAN', 3, 5, -2, ''),
(43, '112.007', 2, 'PEWANGI LANTAI', '5000', 'SATUAN', 0, 1, -1, ''),
(44, '112.008', 2, 'TISSUE', '10000', 'SATUAN', 0, 0, 0, ''),
(45, '112.009', 2, 'PROSTEX', '15000', 'SATUAN', 0, 5, 0, ''),
(46, '112.010', 2, 'SABUN CUCI PIRING', '10000', 'SATUAN', 1, 0, 1, ''),
(47, '112.011', 2, 'SAPU LIDI', '12500', 'UNIT', 0, 0, 0, ''),
(52, '113.001', 3, 'LAMPU HEMAT ENERGI', '45000', 'SATUAN', 102, 6, 96, ''),
(53, '113.002', 3, 'LAMPU TEMBAK', '85000', 'SATUAN', 1, 1, 0, 'STOK ABIS'),
(54, '113.003', 3, 'BATTERAI', '15000', 'PACK', 4368, 0, 4368, ''),
(64, '111.014', 1, 'Pena warna', '10000', 'PACK', 2, 0, 2, ''),
(68, '112.012', 2, 'Sapu Lidi', '', 'BUAH', 0, 0, 0, ''),
(69, '112.013', 2, 'sapu terbang', '', 'BUAH', 0, 0, 0, ''),
(70, '113.004', 3, 'Mouse', '', 'BUAH', 0, 0, 0, ''),
(71, '', 0, 'maung', '33', 'miang', 0, 0, 0, ''),
(72, '113.005', 3, 'hp samsang', '9000000', 'BUAH', 0, 0, 0, ''),
(73, '113.006', 3, 'Hp siomai', '9000000', 'BUAH', 2, 0, 0, ''),
(74, '112.014', 2, 'Laptop Asuss', '9000000', 'Unit', 5, 0, 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `transfer_barang`
--

CREATE TABLE `transfer_barang` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `satker_pengirim` varchar(255) DEFAULT NULL,
  `kode_brg` varchar(255) DEFAULT NULL,
  `kuantitas` int(11) DEFAULT NULL,
  `bon` varchar(255) DEFAULT NULL,
  `bast` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` varchar(255) DEFAULT NULL,
  `tipe_transfer` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `kontak` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transfer_barang`
--

INSERT INTO `transfer_barang` (`id`, `tanggal`, `satker_pengirim`, `kode_brg`, `kuantitas`, `bon`, `bast`, `created_at`, `created_by`, `updated_at`, `updated_by`, `tipe_transfer`, `alamat`, `kontak`) VALUES
(19, '1212-12-12', 'sdfsdfsdf', '113.003', 2, 'Template_Laporan_Akhir_Magang_Studi_Independen_Bersertifikat_Nama.docx', 'Laporan_Akhir_Magang_Bersertifikat_Tarikh Badar Alfarizi_1601213375.pdf', '2024-07-13 09:18:35', NULL, '2024-07-13 09:18:35', NULL, 'masuk', 'sdfsddffd', '23123123'),
(20, '0323-02-11', 'wseqewq', '112.002', 2341, 'SURAT PERMINTAAN BARANG (1).docx', 'SURAT PERMINTAAN BARANG.docx', '2024-07-13 09:21:45', NULL, '2024-07-13 09:21:45', NULL, 'masuk', 'afdsasdfs', '32423434'),
(21, '2024-07-13', 'reteg', '113.002', 3, '../assets/uploads/20240713160112Template_Laporan_Akhir_Magang_Studi_Independen_Bersertifikat_Nama.docx', '../assets/uploads/20240713160112SURAT PERMINTAAN BARANG.docx', '2024-07-13 14:01:12', NULL, '2024-07-13 14:01:12', NULL, 'masuk', '324ef', '2443424324'),
(22, '2024-07-13', 'teguh', '113.003', 5, '../assets/uploads/20240713162204Template_Laporan_Akhir_Magang_Studi_Independen_Bersertifikat_Nama.docx', '../assets/uploads/20240713162204Template_Laporan_Akhir_Magang_Studi_Independen_Bersertifikat_Nama.docx', '2024-07-13 14:22:04', NULL, '2024-07-13 14:22:04', NULL, 'masuk', 'kp mekarwangi', '087682823773'),
(23, '2024-07-13', 'sdfdsf', '113.003', 3, '../assets/uploads/20240713162302SURAT PERMINTAAN BARANG (1).docx', '../assets/uploads/2024071316230220240713112145SURAT PERMINTAAN BARANG (1).docx', '2024-07-13 14:23:02', NULL, '2024-07-13 14:23:02', NULL, 'masuk', 'dfsfadsa', '12334'),
(24, '2024-07-13', 'gatau', '113.003', 5, '../assets/uploads/20240713162610Template_Laporan_Akhir_Magang_Studi_Independen_Bersertifikat_Nama.docx', '../assets/uploads/20240713162610Template_Laporan_Akhir_Magang_Studi_Independen_Bersertifikat_Nama.docx', '2024-07-13 14:26:10', NULL, '2024-07-13 14:26:10', NULL, 'masuk', 'alamat siapa ya', '3453543543'),
(25, '2024-07-13', 'nama satpol', '113.003', 5, '../assets/uploads/20240713162808Template_Laporan_Akhir_Magang_Studi_Independen_Bersertifikat_Nama.docx', '../assets/uploads/20240713162808Template_Laporan_Akhir_Magang_Studi_Independen_Bersertifikat_Nama.docx', '2024-07-13 14:28:08', NULL, '2024-07-13 14:28:08', NULL, 'masuk', 'nama saya adalah asep teguh hidayat', '79979797'),
(26, '2024-07-11', 'udin', '113.003', 6, '../assets/uploads/20240714045414Template_Laporan_Akhir_Magang_Studi_Independen_Bersertifikat_Nama.docx', '../assets/uploads/20240714045414Laporan_Akhir_Magang_Bersertifikat_Tarikh Badar Alfarizi_1601213375.pdf', '2024-07-14 02:54:14', NULL, '2024-07-14 02:54:14', NULL, 'keluar', 'kp mekarwangi', '085724983396'),
(27, '0434-03-01', '3erds', '111.006', 334, '../assets/uploads/20240722115241Laporan Pra_internship_AnggaMaulanaYusup.pdf', '../assets/uploads/20240722115241UNDANGAN CHARACTER BUILDING MAHASISWA BEASISWA.pdf', '2024-07-22 09:52:41', NULL, '2024-07-22 09:52:41', NULL, 'keluar', 'sdfgds', '3e43'),
(28, '4444-04-04', 'gyiui', '113.003', 6, '../assets/uploads/20240727152130bukti_permintaan_dan_pengeluaran_barang.pdf', '../assets/uploads/20240727152130UNDANGAN CHARACTER BUILDING MAHASISWA BEASISWA.pdf', '2024-07-27 13:21:30', NULL, '2024-07-27 13:21:30', NULL, 'masuk', 'uggygyjg', '988768687678678');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('instansi','bendahara','it') NOT NULL,
  `jabatan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `level`, `jabatan`) VALUES
(1, 'Admin', '21232f297a57a5a743894a0e4a801fc3', 'bendahara', 'Admin'),
(21, 'Mamang', '3bd3feb3f927d7c1dace62e7997bcd94', 'instansi', 'User'),
(22, 'teguh', 'f5cd3a020bc94866049206a7cf14e266', 'bendahara', 'ADmin'),
(23, 'ftyhgf', '889fd626acd5e3e2c9a2611259c36975', 'bendahara', 'dfgfdg'),
(24, 'udin', '6bec9c852847242e384a4d5ac0962ba0', 'instansi', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jenis_barang`
--
ALTER TABLE `jenis_barang`
  ADD PRIMARY KEY (`id_jenis`);

--
-- Indexes for table `pemasukan`
--
ALTER TABLE `pemasukan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembelian_barang`
--
ALTER TABLE `pembelian_barang`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengajuan`
--
ALTER TABLE `pengajuan`
  ADD PRIMARY KEY (`id_pengajuan`);

--
-- Indexes for table `pengajuan_detail`
--
ALTER TABLE `pengajuan_detail`
  ADD PRIMARY KEY (`id_pengajuan`);

--
-- Indexes for table `pengajuan_sementara`
--
ALTER TABLE `pengajuan_sementara`
  ADD PRIMARY KEY (`id_pengajuan_sementara`);

--
-- Indexes for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `permintaan`
--
ALTER TABLE `permintaan`
  ADD PRIMARY KEY (`id_permintaan`);

--
-- Indexes for table `sementara`
--
ALTER TABLE `sementara`
  ADD PRIMARY KEY (`id_sementara`);

--
-- Indexes for table `stokbarang`
--
ALTER TABLE `stokbarang`
  ADD PRIMARY KEY (`id_kode_brg`);

--
-- Indexes for table `transfer_barang`
--
ALTER TABLE `transfer_barang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pemasukan`
--
ALTER TABLE `pemasukan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `pembelian_barang`
--
ALTER TABLE `pembelian_barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pengajuan`
--
ALTER TABLE `pengajuan`
  MODIFY `id_pengajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `pengajuan_detail`
--
ALTER TABLE `pengajuan_detail`
  MODIFY `id_pengajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=179;

--
-- AUTO_INCREMENT for table `pengajuan_sementara`
--
ALTER TABLE `pengajuan_sementara`
  MODIFY `id_pengajuan_sementara` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT for table `pengeluaran`
--
ALTER TABLE `pengeluaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `permintaan`
--
ALTER TABLE `permintaan`
  MODIFY `id_permintaan` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=161;

--
-- AUTO_INCREMENT for table `sementara`
--
ALTER TABLE `sementara`
  MODIFY `id_sementara` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=161;

--
-- AUTO_INCREMENT for table `stokbarang`
--
ALTER TABLE `stokbarang`
  MODIFY `id_kode_brg` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `transfer_barang`
--
ALTER TABLE `transfer_barang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
