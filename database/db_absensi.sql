-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 06, 2026 at 05:28 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_absensi`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensi`
--

CREATE TABLE `absensi` (
  `id_absensi` int NOT NULL,
  `id_karyawan` int NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_keluar` time DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Hadir',
  `keterangan` text,
  `lokasi_masuk` text,
  `foto_masuk` varchar(255) DEFAULT NULL,
  `bukti_foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `absensi`
--

INSERT INTO `absensi` (`id_absensi`, `id_karyawan`, `tanggal`, `jam_masuk`, `jam_keluar`, `status`, `keterangan`, `lokasi_masuk`, `foto_masuk`, `bukti_foto`) VALUES
(1, 3, '2026-04-10', '09:36:37', '11:00:33', 'Hadir', NULL, NULL, NULL, NULL),
(2, 3, '2026-04-11', NULL, NULL, 'Izin', 'demam', NULL, NULL, 'BUKTI_3_1775879256.jpg'),
(3, 4, '2026-04-10', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(4, 4, '2026-04-11', '10:59:41', '11:46:15', 'Hadir', NULL, NULL, NULL, NULL),
(5, 5, '2026-04-10', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(7, 5, '2026-04-11', '11:46:47', NULL, 'Hadir', NULL, NULL, NULL, NULL),
(8, 2, '2026-04-10', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(11, 2, '2026-04-01', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(12, 3, '2026-04-01', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(13, 4, '2026-04-01', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(14, 5, '2026-04-01', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(17, 2, '2026-04-02', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(18, 3, '2026-04-02', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(19, 4, '2026-04-02', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(20, 5, '2026-04-02', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(23, 2, '2026-04-03', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(24, 3, '2026-04-03', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(25, 4, '2026-04-03', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(26, 5, '2026-04-03', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(29, 2, '2026-04-04', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(30, 3, '2026-04-04', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(31, 4, '2026-04-04', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(32, 5, '2026-04-04', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(35, 2, '2026-04-05', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(36, 3, '2026-04-05', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(37, 4, '2026-04-05', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(38, 5, '2026-04-05', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(41, 2, '2026-04-06', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(42, 3, '2026-04-06', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(43, 4, '2026-04-06', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(44, 5, '2026-04-06', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(47, 2, '2026-04-07', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(48, 3, '2026-04-07', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(49, 4, '2026-04-07', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(50, 5, '2026-04-07', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(53, 2, '2026-04-08', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(54, 3, '2026-04-08', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(55, 4, '2026-04-08', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(56, 5, '2026-04-08', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(59, 2, '2026-04-09', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(60, 3, '2026-04-09', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(61, 4, '2026-04-09', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(62, 5, '2026-04-09', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(65, 3, '2026-04-13', '13:09:24', '13:09:28', 'Hadir', NULL, 'Lokasi tidak ditemukan', '', NULL),
(66, 4, '2026-04-13', '13:13:44', '13:13:49', 'Hadir', NULL, '-7.4281528598904965,112.72172623655763', 'MASUK_4_1776060824.jpg', NULL),
(67, 2, '2026-04-11', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(69, 2, '2026-04-12', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(70, 3, '2026-04-12', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(71, 4, '2026-04-12', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(72, 5, '2026-04-12', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(75, 5, '2026-04-13', NULL, NULL, 'Sakit', 'demam', NULL, NULL, 'BUKTI_5_1776060892.png'),
(117, 2, '2026-04-13', NULL, NULL, 'Alpa', 'Tanpa Keterangan (Sistem)', NULL, NULL, NULL),
(118, 3, '2026-04-14', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(119, 4, '2026-04-14', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(120, 5, '2026-04-14', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(126, 16, '2026-04-14', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(127, 4, '2026-04-15', '20:53:25', '20:53:29', 'Hadir', NULL, '-7.428154056029554,112.72168994185944', 'MASUK_4_1776261205.jpg', NULL),
(128, 3, '2026-04-15', '20:58:28', '20:58:29', 'Hadir', NULL, '-7.428154056029554,112.72168994185944', 'MASUK_3_1776261508.jpg', NULL),
(129, 5, '2026-04-15', NULL, NULL, 'Sakit', 'sakit', NULL, NULL, 'IZIN_5_1776265425.jpg'),
(130, 16, '2026-04-15', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(131, 3, '2026-04-16', '20:01:12', '20:01:19', 'Hadir', NULL, '-7.428154056029554,112.72168994185944', 'MASUK_3_1776344472.jpg', NULL),
(132, 4, '2026-04-16', NULL, NULL, 'Sakit', 'ttd', NULL, NULL, 'IZIN_4_1776344509.png'),
(133, 5, '2026-04-16', NULL, NULL, 'Izin', 'meting', NULL, NULL, 'IZIN_5_1776344536.png'),
(134, 17, '2026-04-15', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(135, 16, '2026-04-16', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(136, 17, '2026-04-16', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(137, 3, '2026-04-20', '11:09:09', '11:09:18', 'Hadir', NULL, '-7.428154056029554,112.72168994185944', 'MASUK_3_1776658149.jpg', NULL),
(138, 4, '2026-04-20', NULL, NULL, 'Sakit', 'melahirkan', NULL, NULL, 'IZIN_4_1776658194.jpeg'),
(139, 5, '2026-04-20', NULL, NULL, 'Izin', 'mengurus sim', NULL, NULL, 'IZIN_5_1776658230.jpeg'),
(140, 16, '2026-04-20', '11:10:51', '11:10:54', 'Hadir', NULL, '-7.428154056029554,112.72168994185944', 'MASUK_16_1776658251.jpg', NULL),
(141, 3, '2026-05-04', NULL, NULL, 'Sakit', 'sakit', NULL, NULL, 'IZIN_3_1777861110.jpeg'),
(142, 4, '2026-05-04', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(143, 5, '2026-05-04', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(144, 16, '2026-05-04', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(145, 17, '2026-05-04', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(146, 3, '2026-05-08', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(147, 4, '2026-05-08', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(148, 5, '2026-05-08', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(149, 16, '2026-05-08', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(150, 17, '2026-05-08', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(151, 3, '2026-05-09', '12:42:47', '12:42:50', 'Hadir', NULL, '-7.4280738662530785,112.72163606349332', 'MASUK_3_1778305367.jpg', NULL),
(152, 4, '2026-05-09', NULL, NULL, 'Sakit', 'sakit parah', NULL, NULL, 'IZIN_4_1778305401.jpeg'),
(153, 5, '2026-05-09', NULL, NULL, 'Izin', 'urus sim', NULL, NULL, 'IZIN_5_1778305427.jpeg'),
(154, 16, '2026-05-09', '12:44:23', '12:44:24', 'Hadir', NULL, '-7.4280738662530785,112.72163606349332', 'MASUK_16_1778305463.jpg', NULL),
(155, 3, '2026-06-16', '15:56:29', '15:56:32', 'Hadir', NULL, '-7.428128300375751,112.7215619136166', 'MASUK_3_1781600189.jpg', NULL),
(156, 3, '2026-06-15', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(157, 4, '2026-06-15', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(158, 5, '2026-06-15', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(159, 16, '2026-06-15', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(160, 17, '2026-06-15', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(162, 3, '2026-07-22', '11:48:36', '11:48:39', 'Hadir', NULL, '-7.428598,112.7219', 'MASUK_3_1784695716.jpg', NULL),
(163, 3, '2026-07-21', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(164, 4, '2026-07-21', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(165, 5, '2026-07-21', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(166, 16, '2026-07-21', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(167, 17, '2026-07-21', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(168, 22, '2026-07-21', NULL, NULL, 'Alpa', 'Sistem: Tanpa Keterangan', NULL, NULL, NULL),
(169, 4, '2026-07-22', NULL, NULL, 'Sakit', 'sakittt', NULL, NULL, 'IZIN_4_1784695831.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `cuti`
--

CREATE TABLE `cuti` (
  `id_cuti` int NOT NULL,
  `id_karyawan` int NOT NULL,
  `tgl_pengajuan` datetime DEFAULT CURRENT_TIMESTAMP,
  `tgl_mulai` date NOT NULL,
  `tgl_selesai` date NOT NULL,
  `lama_cuti` int DEFAULT NULL,
  `alasan` text,
  `status_approval` enum('Pending','Approved','Rejected') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cuti`
--

INSERT INTO `cuti` (`id_cuti`, `id_karyawan`, `tgl_pengajuan`, `tgl_mulai`, `tgl_selesai`, `lama_cuti`, `alasan`, `status_approval`) VALUES
(1, 3, '2026-04-10 09:22:49', '2026-04-11', '2026-04-12', 2, 'liburan', 'Approved'),
(2, 3, '2026-04-13 13:04:03', '2026-04-14', '2026-04-15', 2, 'liburan', 'Approved'),
(6, 16, '2026-04-16 20:52:19', '2026-04-18', '2026-04-21', 4, 'touring', 'Approved'),
(7, 16, '2026-04-20 11:12:08', '2026-04-22', '2026-04-30', 9, 'nikah', 'Approved'),
(8, 3, '2026-05-05 05:33:36', '2026-05-07', '2026-05-10', 4, 'cuti bersama keluarga', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `id_karyawan` int NOT NULL,
  `nik` varchar(20) NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `nama_lengkap` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_role` int DEFAULT NULL,
  `id_atasan` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`id_karyawan`, `nik`, `email`, `no_hp`, `nama_lengkap`, `username`, `password`, `id_role`, `id_atasan`) VALUES
(1, '35151508030001', 'admin@gmail,com', '083212314', 'M Tengku', 'admin', '$2y$10$L.i276ipmAqVWujGcS1cu.m5UOi4P1wpdmOloPiVXZH4XKHmWNaOy', 1, NULL),
(2, '35151508030002', 'manager@gmail.com', '0813214235', 'M Tengku 2', 'manager', '$2y$10$90O7q1sJVAbmnRFlXXvyI.iaaPmZw2QV9nMgSicsgJ1GLY1cH7J1y', 2, NULL),
(3, '35151508030003', 'karyawan1@gmail.com', '0812314324732', 'karyawan 1', 'karyawan1', '$2y$10$NOQ.R97naBSrOHS6ElNAROe3riT/UUsEOfVGgIXZAe2.Wjh3c35c2', 3, NULL),
(4, '35151508030004', 'evan@gmail.com', '043242353421', 'evan', 'evan', '$2y$10$SHS5rjA4.jr7Vyhz9tpEe.8NZJAp5N521j//MT/Qzm7cPFx8Sq36S', 3, NULL),
(5, '35151508030005', 'bary@gmail.com', '043242486751', 'Bary', 'bary', '$2y$10$uYUE3bedl59SU9iLEaMlo.8UN4rfp0su7Yn6HC.xycBYpgKZySTZi', 3, NULL),
(16, '35151508030006', 'andre@gmail.com', '08123176543', 'andre', 'andre', '$2y$10$MzfRl1tK5/TjAO6rRApsH.WKOXBMK5BFHTjELnwfY5yfbdPwTrmCW', 3, NULL),
(17, '35151508030007', 'rio@gmail.com', '0813214345456', 'rio', 'rio', '$2y$10$gbsKQ/JbTkJ4mHNhfsU7ae/PAIrAvTm7IDHNVwLzecbtnMtgk7j2i', 3, NULL),
(22, '35151508030041', 'faris@gmail.com', '08123456785', 'faris', 'faris', '$2y$10$ZCa2O9gz/pmcIGUB7I1Giuc9EJB04i8DkvUrsxP/4vKpd3ayU7tbm', 3, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lembur`
--

CREATE TABLE `lembur` (
  `id_lembur` int NOT NULL,
  `id_karyawan` int NOT NULL,
  `tgl_lembur` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `keterangan` text,
  `status_approval` enum('Pending','Approved','Rejected') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `lembur`
--

INSERT INTO `lembur` (`id_lembur`, `id_karyawan`, `tgl_lembur`, `jam_mulai`, `jam_selesai`, `keterangan`, `status_approval`) VALUES
(1, 3, '2026-04-10', '12:00:00', '13:00:00', 'jumatan', 'Rejected'),
(2, 3, '2026-04-13', '15:04:00', '17:04:00', 'semen', 'Approved'),
(3, 4, '2026-04-13', '15:29:00', '16:29:00', 'kerja\r\n', 'Approved'),
(4, 4, '2026-04-13', '15:29:00', '16:29:00', 'kerja\r\n', 'Rejected'),
(7, 3, '2026-04-17', '21:59:00', '22:59:00', 'lembur', 'Approved'),
(8, 3, '2026-04-20', '12:11:00', '14:11:00', 'menyelesaikan', 'Approved'),
(9, 4, '2026-05-04', '08:00:00', '11:00:00', 'lembur pagi', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id_role` int NOT NULL,
  `nama_role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id_role`, `nama_role`) VALUES
(1, 'Admin'),
(2, 'Manager'),
(3, 'Karyawan');

-- --------------------------------------------------------

--
-- Table structure for table `system_logs`
--

CREATE TABLE `system_logs` (
  `id_log` int NOT NULL,
  `id_karyawan` int DEFAULT NULL,
  `aktivitas` varchar(255) NOT NULL,
  `waktu_log` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_address` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `system_logs`
--

INSERT INTO `system_logs` (`id_log`, `id_karyawan`, `aktivitas`, `waktu_log`, `ip_address`) VALUES
(1, 1, 'Berhasil Login', '2026-04-10 01:43:28', '::1'),
(2, 3, 'Berhasil Login', '2026-04-10 01:46:26', '::1'),
(3, 2, 'Berhasil Login', '2026-04-10 02:23:07', '::1'),
(4, 2, 'Berhasil Login', '2026-04-10 02:23:40', '::1'),
(5, 3, 'Berhasil Login', '2026-04-10 02:35:49', '::1'),
(6, 1, 'Berhasil Login', '2026-04-10 02:38:37', '::1'),
(7, 4, 'Berhasil Login', '2026-04-10 04:00:24', '::1'),
(8, 3, 'Berhasil Login', '2026-04-10 04:00:32', '::1'),
(9, 2, 'Berhasil Login', '2026-04-10 04:00:59', '::1'),
(10, 1, 'Berhasil Login', '2026-04-11 03:15:36', '::1'),
(11, 3, 'Berhasil Login', '2026-04-11 03:19:46', '::1'),
(12, 1, 'Berhasil Login', '2026-04-11 03:22:39', '::1'),
(13, 3, 'Berhasil Login', '2026-04-11 03:37:37', '::1'),
(14, 3, 'Berhasil Login', '2026-04-11 03:47:18', '::1'),
(15, 1, 'Berhasil Login', '2026-04-11 03:47:50', '::1'),
(16, 2, 'Berhasil Login', '2026-04-11 03:48:12', '::1'),
(17, 4, 'Berhasil Login', '2026-04-11 03:59:40', '::1'),
(18, 5, 'Berhasil Login', '2026-04-11 04:00:21', '::1'),
(19, 2, 'Berhasil Login', '2026-04-11 04:00:33', '::1'),
(20, 1, 'Berhasil Login', '2026-04-11 04:13:57', '::1'),
(21, 2, 'Berhasil Login', '2026-04-11 04:37:08', '::1'),
(22, 1, 'Berhasil Login', '2026-04-11 04:37:36', '::1'),
(23, 1, 'Berhasil Login', '2026-04-11 04:39:41', '::1'),
(24, 2, 'Berhasil Login', '2026-04-11 04:45:41', '::1'),
(25, 4, 'Berhasil Login', '2026-04-11 04:46:14', '::1'),
(26, 5, 'Berhasil Login', '2026-04-11 04:46:44', '::1'),
(27, 2, 'Berhasil Login', '2026-04-11 04:46:55', '::1'),
(28, 1, 'Berhasil Login', '2026-04-11 04:47:39', '::1'),
(29, 6, 'Berhasil Login', '2026-04-11 04:57:04', '::1'),
(30, 1, 'Berhasil Login', '2026-04-11 04:57:11', '::1'),
(31, 2, 'Berhasil Login', '2026-04-11 05:01:49', '::1'),
(32, 1, 'Berhasil Login', '2026-04-11 05:08:27', '::1'),
(33, 2, 'Berhasil Login', '2026-04-11 05:08:46', '::1'),
(34, 1, 'Berhasil Login', '2026-04-11 05:09:00', '::1'),
(35, 2, 'Berhasil Login', '2026-04-11 05:19:46', '::1'),
(36, 1, 'Berhasil Login', '2026-04-11 05:21:36', '::1'),
(37, 2, 'Berhasil Login', '2026-04-11 05:21:54', '::1'),
(38, 1, 'Berhasil Login', '2026-04-11 05:23:07', '::1'),
(39, 2, 'Berhasil Login', '2026-04-11 05:23:23', '::1'),
(40, 3, 'Berhasil Login', '2026-04-11 05:23:37', '::1'),
(41, 2, 'Berhasil Login', '2026-04-11 05:27:17', '::1'),
(42, 1, 'Berhasil Login', '2026-04-13 05:31:17', '::1'),
(43, 2, 'Berhasil Login', '2026-04-13 05:31:46', '::1'),
(44, 1, 'Berhasil Login', '2026-04-13 05:31:56', '::1'),
(45, 2, 'Berhasil Login', '2026-04-13 05:33:31', '::1'),
(46, 1, 'Berhasil Login', '2026-04-13 05:33:50', '::1'),
(47, 2, 'Berhasil Login', '2026-04-13 05:34:38', '::1'),
(48, 2, 'Berhasil Login', '2026-04-13 05:47:39', '::1'),
(49, 3, 'Berhasil Login', '2026-04-13 05:55:30', '::1'),
(50, 4, 'Berhasil Login', '2026-04-13 06:09:37', '::1'),
(51, 4, 'Berhasil Login', '2026-04-13 06:10:42', '::1'),
(52, 4, 'Berhasil Login', '2026-04-13 06:13:40', '::1'),
(53, 2, 'Berhasil Login', '2026-04-13 06:14:02', '::1'),
(54, 1, 'Berhasil Login', '2026-04-13 06:14:14', '::1'),
(55, 5, 'Berhasil Login', '2026-04-13 06:14:36', '::1'),
(56, 2, 'Berhasil Login', '2026-04-13 06:16:34', '::1'),
(57, 6, 'Berhasil Login', '2026-04-13 06:18:03', '::1'),
(58, 2, 'Berhasil Login', '2026-04-13 06:18:23', '::1'),
(59, 4, 'Berhasil Login', '2026-04-13 06:23:43', '::1'),
(60, 5, 'Berhasil Login', '2026-04-13 06:23:53', '::1'),
(61, 3, 'Berhasil Login', '2026-04-13 06:24:03', '::1'),
(62, 4, 'Berhasil Login', '2026-04-13 06:25:46', '::1'),
(63, 5, 'Berhasil Login', '2026-04-13 06:25:54', '::1'),
(64, 2, 'Berhasil Login', '2026-04-13 06:26:06', '::1'),
(65, 4, 'Berhasil Login', '2026-04-13 06:26:46', '::1'),
(66, 5, 'Berhasil Login', '2026-04-13 06:26:56', '::1'),
(67, 6, 'Berhasil Login', '2026-04-13 06:27:03', '::1'),
(68, 7, 'Berhasil Login', '2026-04-13 06:27:18', '::1'),
(69, 4, 'Berhasil Login', '2026-04-13 06:29:16', '::1'),
(70, 2, 'Berhasil Login', '2026-04-13 06:38:38', '::1'),
(71, 4, 'Berhasil Login', '2026-04-13 06:38:54', '::1'),
(72, 8, 'Berhasil Login', '2026-04-13 06:39:42', '::1'),
(73, 7, 'Berhasil Login', '2026-04-13 06:43:26', '::1'),
(74, 2, 'Berhasil Login', '2026-04-13 06:43:43', '::1'),
(75, 1, 'Berhasil Login', '2026-04-13 06:44:07', '::1'),
(76, 7, 'Berhasil Login', '2026-04-13 06:45:11', '::1'),
(77, 7, 'Berhasil Login', '2026-04-13 06:45:23', '::1'),
(78, 2, 'Berhasil Login', '2026-04-13 06:45:32', '::1'),
(79, 8, 'Berhasil Login', '2026-04-13 06:45:47', '::1'),
(80, 2, 'Berhasil Login', '2026-04-13 06:46:20', '::1'),
(81, 1, 'Berhasil Login', '2026-04-13 06:46:27', '::1'),
(82, 8, 'Berhasil Login', '2026-04-13 06:46:55', '::1'),
(83, 8, 'Berhasil Login', '2026-04-13 06:49:03', '::1'),
(84, 1, 'Berhasil Login', '2026-04-13 06:51:31', '::1'),
(85, 8, 'Berhasil Login', '2026-04-13 06:51:47', '::1'),
(86, 2, 'Berhasil Login', '2026-04-13 06:58:43', '::1'),
(87, 8, 'Berhasil Login', '2026-04-13 06:59:04', '::1'),
(88, 2, 'Berhasil Login', '2026-04-13 07:07:10', '::1'),
(89, 8, 'Berhasil Login', '2026-04-13 07:07:44', '::1'),
(90, 2, 'Berhasil Login', '2026-04-13 07:10:27', '::1'),
(91, 1, 'Berhasil Login', '2026-04-13 07:14:04', '::1'),
(92, 13, 'Berhasil Login', '2026-04-13 07:16:16', '::1'),
(93, 1, 'Berhasil Login', '2026-04-13 07:16:57', '::1'),
(94, 1, 'Berhasil Login', '2026-04-14 03:25:48', '::1'),
(95, 3, 'Berhasil Login', '2026-04-14 03:40:35', '::1'),
(96, 1, 'Berhasil Login', '2026-04-14 04:02:19', '::1'),
(97, 1, 'Berhasil Login', '2026-04-15 12:22:50', '::1'),
(98, 4, 'Berhasil Login', '2026-04-15 13:53:14', '::1'),
(99, 1, 'Berhasil Login', '2026-04-15 13:55:51', '::1'),
(100, 3, 'Berhasil Login', '2026-04-15 13:58:22', '::1'),
(101, 1, 'Berhasil Login', '2026-04-15 14:21:46', '::1'),
(102, 3, 'Berhasil Login', '2026-04-15 14:24:13', '::1'),
(103, 4, 'Berhasil Login', '2026-04-15 14:59:08', '::1'),
(104, 5, 'Berhasil Login', '2026-04-15 14:59:17', '::1'),
(105, 2, 'Berhasil Login', '2026-04-15 15:06:45', '::1'),
(106, 5, 'Berhasil Login', '2026-04-15 15:06:53', '::1'),
(107, 1, 'Berhasil Login', '2026-04-15 15:08:09', '::1'),
(108, 1, 'Berhasil Login', '2026-04-15 15:17:36', '::1'),
(109, 1, 'Berhasil Login', '2026-04-15 15:21:09', '::1'),
(110, 5, 'Berhasil Login', '2026-04-15 15:37:20', '::1'),
(111, 5, 'Berhasil Login', '2026-04-15 15:39:28', '::1'),
(112, 1, 'Berhasil Login', '2026-04-15 15:39:38', '::1'),
(113, 2, 'Berhasil Login', '2026-04-15 15:45:48', '::1'),
(114, 1, 'Berhasil Login', '2026-04-15 16:41:48', '::1'),
(115, 2, 'Berhasil Login', '2026-04-15 16:42:37', '::1'),
(116, 1, 'Berhasil Login', '2026-04-15 16:43:08', '::1'),
(117, 1, 'Berhasil Login', '2026-04-16 12:40:53', '::1'),
(118, 2, 'Berhasil Login', '2026-04-16 13:00:08', '::1'),
(119, 3, 'Berhasil Login', '2026-04-16 13:00:19', '::1'),
(120, 3, 'Berhasil Login', '2026-04-16 13:01:07', '::1'),
(121, 4, 'Berhasil Login', '2026-04-16 13:01:30', '::1'),
(122, 5, 'Berhasil Login', '2026-04-16 13:01:57', '::1'),
(123, 2, 'Berhasil Login', '2026-04-16 13:02:26', '::1'),
(124, 1, 'Berhasil Login', '2026-04-16 13:03:22', '::1'),
(125, 2, 'Berhasil Login', '2026-04-16 13:08:28', '::1'),
(126, 1, 'Berhasil Login', '2026-04-16 13:08:51', '::1'),
(127, 3, 'Berhasil Login', '2026-04-16 13:10:15', '::1'),
(128, 2, 'Berhasil Login', '2026-04-16 13:10:23', '::1'),
(129, 1, 'Berhasil Login', '2026-04-16 13:10:32', '::1'),
(130, 1, 'Berhasil Login', '2026-04-16 13:21:15', '::1'),
(131, 1, 'Berhasil Login', '2026-04-16 13:23:05', '::1'),
(132, 17, 'Berhasil Login', '2026-04-16 13:23:56', '::1'),
(133, 1, 'Berhasil Login', '2026-04-16 13:24:23', '::1'),
(134, 2, 'Berhasil Login', '2026-04-16 13:24:43', '::1'),
(135, 2, 'Berhasil Login', '2026-04-16 13:31:42', '::1'),
(136, 1, 'Berhasil Login', '2026-04-16 13:32:34', '::1'),
(137, 2, 'Berhasil Login', '2026-04-16 13:32:42', '::1'),
(138, 3, 'Berhasil Login', '2026-04-16 13:33:35', '::1'),
(139, 16, 'Berhasil Login', '2026-04-16 13:51:57', '::1'),
(140, 1, 'Berhasil Login', '2026-04-16 13:53:37', '::1'),
(141, 17, 'Berhasil Login', '2026-04-16 13:57:39', '::1'),
(142, 1, 'Berhasil Login', '2026-04-16 13:57:57', '::1'),
(143, 3, 'Berhasil Login', '2026-04-16 13:58:51', '::1'),
(144, 2, 'Berhasil Login', '2026-04-16 13:59:20', '::1'),
(145, 1, 'Berhasil Login', '2026-04-16 14:00:18', '::1'),
(146, 3, 'Berhasil Login', '2026-04-16 14:00:56', '::1'),
(147, 1, 'Berhasil Login', '2026-04-16 14:01:22', '::1'),
(148, 1, 'Berhasil Login', '2026-04-17 03:51:35', '::1'),
(149, 1, 'Berhasil Login', '2026-04-17 03:56:10', '::1'),
(150, 2, 'Berhasil Login', '2026-04-17 03:56:51', '::1'),
(151, 3, 'Berhasil Login', '2026-04-17 03:57:05', '::1'),
(152, 1, 'Berhasil Login', '2026-04-17 03:57:28', '::1'),
(153, 1, 'Berhasil Login', '2026-04-17 03:58:56', '::1'),
(154, 3, 'Berhasil Login', '2026-04-17 04:00:29', '::1'),
(155, 1, 'Berhasil Login', '2026-04-17 04:00:58', '::1'),
(156, 1, 'Berhasil Login', '2026-04-20 03:14:01', '::1'),
(157, 1, 'Berhasil Login', '2026-04-20 03:24:39', '::1'),
(158, 20, 'Berhasil Login', '2026-04-20 04:06:01', '::1'),
(159, 2, 'Berhasil Login', '2026-04-20 04:06:19', '::1'),
(160, 19, 'Berhasil Login', '2026-04-20 04:06:29', '::1'),
(161, 20, 'Berhasil Login', '2026-04-20 04:06:34', '::1'),
(162, 3, 'Berhasil Login', '2026-04-20 04:08:10', '::1'),
(163, 4, 'Berhasil Login', '2026-04-20 04:09:27', '::1'),
(164, 5, 'Berhasil Login', '2026-04-20 04:10:04', '::1'),
(165, 16, 'Berhasil Login', '2026-04-20 04:10:41', '::1'),
(166, 3, 'Berhasil Login', '2026-04-20 04:11:05', '::1'),
(167, 16, 'Berhasil Login', '2026-04-20 04:11:47', '::1'),
(168, 20, 'Berhasil Login', '2026-04-20 04:12:20', '::1'),
(169, 2, 'Berhasil Login', '2026-04-20 04:12:57', '::1'),
(170, 19, 'Berhasil Login', '2026-04-20 04:13:40', '::1'),
(171, 20, 'Berhasil Login', '2026-04-20 04:14:31', '::1'),
(172, 3, 'Berhasil Login', '2026-05-04 02:18:14', '::1'),
(173, 2, 'Berhasil Login', '2026-05-04 02:18:49', '::1'),
(174, 1, 'Berhasil Login', '2026-05-04 03:17:29', '::1'),
(175, 3, 'Berhasil Login', '2026-05-04 03:48:58', '::1'),
(176, 4, 'Berhasil Login', '2026-05-04 03:49:08', '::1'),
(177, 2, 'Berhasil Login', '2026-05-04 04:00:31', '::1'),
(178, 3, 'Berhasil Login', '2026-05-04 22:31:02', '::1'),
(179, 2, 'Berhasil Login', '2026-05-04 22:32:15', '::1'),
(180, 3, 'Berhasil Login', '2026-05-04 22:32:33', '::1'),
(181, 4, 'Berhasil Login', '2026-05-04 22:33:49', '::1'),
(182, 2, 'Berhasil Login', '2026-05-04 22:34:50', '::1'),
(183, 1, 'Berhasil Login', '2026-05-04 22:38:00', '::1'),
(184, 1, 'Berhasil Login', '2026-05-09 05:42:13', '::1'),
(185, 3, 'Berhasil Login', '2026-05-09 05:42:38', '::1'),
(186, 4, 'Berhasil Login', '2026-05-09 05:42:57', '::1'),
(187, 5, 'Berhasil Login', '2026-05-09 05:43:30', '::1'),
(188, 1, 'Berhasil Login', '2026-05-09 05:43:55', '::1'),
(189, 16, 'Berhasil Login', '2026-05-09 05:44:18', '::1'),
(190, 1, 'Berhasil Login', '2026-05-09 05:44:32', '::1'),
(191, 3, 'Berhasil Login', '2026-06-16 08:54:35', '::1'),
(192, 1, 'Berhasil Login', '2026-06-16 08:56:45', '::1'),
(193, 1, 'Berhasil Login', '2026-06-16 08:59:10', '::1'),
(194, 3, 'Berhasil Login', '2026-07-22 04:47:31', '::1'),
(195, 1, 'Berhasil Login', '2026-07-22 04:48:56', '::1'),
(196, 1, 'Berhasil Login', '2026-07-22 04:49:18', '::1'),
(197, 2, 'Berhasil Login', '2026-07-22 04:50:00', '::1'),
(198, 4, 'Berhasil Login', '2026-07-22 04:50:15', '::1'),
(199, 2, 'Berhasil Login', '2026-07-22 04:50:47', '::1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id_absensi`),
  ADD KEY `id_karyawan` (`id_karyawan`);

--
-- Indexes for table `cuti`
--
ALTER TABLE `cuti`
  ADD PRIMARY KEY (`id_cuti`),
  ADD KEY `id_karyawan` (`id_karyawan`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id_karyawan`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `id_role` (`id_role`),
  ADD KEY `id_atasan` (`id_atasan`);

--
-- Indexes for table `lembur`
--
ALTER TABLE `lembur`
  ADD PRIMARY KEY (`id_lembur`),
  ADD KEY `id_karyawan` (`id_karyawan`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_role`);

--
-- Indexes for table `system_logs`
--
ALTER TABLE `system_logs`
  ADD PRIMARY KEY (`id_log`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id_absensi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=170;

--
-- AUTO_INCREMENT for table `cuti`
--
ALTER TABLE `cuti`
  MODIFY `id_cuti` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id_karyawan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `lembur`
--
ALTER TABLE `lembur`
  MODIFY `id_lembur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id_role` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `system_logs`
--
ALTER TABLE `system_logs`
  MODIFY `id_log` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=200;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `absensi_ibfk_1` FOREIGN KEY (`id_karyawan`) REFERENCES `karyawan` (`id_karyawan`) ON DELETE CASCADE;

--
-- Constraints for table `cuti`
--
ALTER TABLE `cuti`
  ADD CONSTRAINT `cuti_ibfk_1` FOREIGN KEY (`id_karyawan`) REFERENCES `karyawan` (`id_karyawan`) ON DELETE CASCADE;

--
-- Constraints for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `karyawan_ibfk_1` FOREIGN KEY (`id_role`) REFERENCES `roles` (`id_role`),
  ADD CONSTRAINT `karyawan_ibfk_2` FOREIGN KEY (`id_atasan`) REFERENCES `karyawan` (`id_karyawan`);

--
-- Constraints for table `lembur`
--
ALTER TABLE `lembur`
  ADD CONSTRAINT `lembur_ibfk_1` FOREIGN KEY (`id_karyawan`) REFERENCES `karyawan` (`id_karyawan`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
