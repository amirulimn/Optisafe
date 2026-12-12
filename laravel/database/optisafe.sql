-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2025 at 07:30 AM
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
-- Database: `optisafe`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_Admin` int(11) NOT NULL,
  `nama_admin` varchar(100) NOT NULL DEFAULT 'Admin',
  `emel_admin` varchar(255) NOT NULL,
  `katalaluan_admin` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `eventmicrosleep`
--

CREATE TABLE `eventmicrosleep` (
  `id_Event` int(11) NOT NULL,
  `id_Pengguna` int(11) NOT NULL,
  `masa_dikesan` datetime NOT NULL,
  `ear_val` decimal(5,4) NOT NULL,
  `mar_val` decimal(5,4) DEFAULT 0.0000,
  `drowsiness_frames` int(11) NOT NULL,
  `status_amaran` varchar(50) NOT NULL,
  `buzzer_status` varchar(10) NOT NULL,
  `led_status` varchar(10) NOT NULL,
  `image_event` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemprosesanharian`
--

CREATE TABLE `pemprosesanharian` (
  `id_Harian` int(11) NOT NULL,
  `id_Pengguna` int(11) NOT NULL,
  `masa_log` datetime NOT NULL,
  `ear_avg` decimal(5,4) NOT NULL,
  `mar_avg` decimal(5,4) NOT NULL,
  `blink_rate_per_min` int(11) NOT NULL,
  `yawn_count_total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id_Pengguna` int(11) NOT NULL,
  `katalaluan` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `emel` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id_Pengguna`, `katalaluan`, `nama`, `emel`) VALUES
(4, 'dcddb75469b4b4875094e14561e573d8', 'Meol', 'amiruliman7474@gmail.com'),
(5, '827ccb0eea8a706c4c34a16891f84e7b', 'siti', 'siti@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `perantilog`
--

CREATE TABLE `perantilog` (
  `id_Log` int(11) NOT NULL,
  `masa_log` datetime NOT NULL,
  `id_Pengguna` int(11) DEFAULT NULL,
  `jenis_peranti` varchar(20) NOT NULL,
  `status_peranti` varchar(50) NOT NULL,
  `maklumat_lanjut` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `perantilog`
--

INSERT INTO `perantilog` (`id_Log`, `masa_log`, `id_Pengguna`, `jenis_peranti`, `status_peranti`, `maklumat_lanjut`) VALUES
(1, '2025-12-17 22:06:54', 4, 'Main System', 'Startup', 'System Booted'),
(2, '2025-12-17 22:20:10', 4, 'Main System', 'Startup', 'System Booted'),
(3, '2025-12-17 22:21:18', 4, 'Main System', 'Shutdown', 'Remote Logout'),
(4, '2025-12-17 22:27:11', 4, 'Main System', 'Startup', 'System Booted'),
(5, '2025-12-17 22:28:15', 4, 'Main System', 'Shutdown', 'Remote Logout'),
(6, '2025-12-17 22:36:36', 4, 'Main System', 'Startup', 'System Booted'),
(7, '2025-12-17 22:37:41', 4, 'Main System', 'Shutdown', 'Remote Logout'),
(8, '2025-12-17 22:44:10', 4, 'Main System', 'Startup', 'System Booted'),
(9, '2025-12-17 22:45:06', 4, 'Main System', 'Shutdown', 'Remote Logout'),
(10, '2025-12-17 23:13:26', 4, 'Main System', 'Startup', 'System Booted'),
(11, '2025-12-17 23:14:33', 4, 'Main System', 'Shutdown', 'Remote Logout'),
(12, '2025-12-17 23:21:17', 4, 'Main System', 'Startup', 'System Booted'),
(13, '2025-12-17 23:22:01', 4, 'Main System', 'Shutdown', 'Remote Logout'),
(14, '2025-12-18 23:14:57', 4, 'Main System', 'Startup', 'System Booted'),
(15, '2025-12-18 23:16:47', 4, 'Main System', 'Startup', 'System Booted'),
(16, '2025-12-18 23:19:33', 4, 'Main System', 'Startup', 'System Booted'),
(17, '2025-12-18 23:19:59', 4, 'Main System', 'Shutdown', 'Remote Logout'),
(18, '2025-12-18 23:21:26', 4, 'Main System', 'Startup', 'System Booted'),
(19, '2025-12-18 23:22:09', 4, 'Main System', 'Shutdown', 'Remote Logout'),
(20, '2025-12-18 23:32:10', 4, 'Main System', 'Startup', 'System Booted'),
(21, '2025-12-18 23:33:31', 4, 'Main System', 'Startup', 'System Booted'),
(22, '2025-12-18 23:36:00', 4, 'Main System', 'Startup', 'System Booted'),
(23, '2025-12-18 23:36:55', 4, 'Main System', 'Startup', 'System Booted'),
(24, '2025-12-18 23:40:58', 4, 'Main System', 'Startup', 'System Booted'),
(25, '2025-12-18 23:41:40', 4, 'Main System', 'Startup', 'System Booted'),
(26, '2025-12-18 23:50:35', 4, 'Main System', 'Startup', 'System Booted'),
(27, '2025-12-18 23:57:32', 4, 'Main System', 'Startup', 'System Booted'),
(28, '2025-12-19 11:17:51', 4, 'Main System', 'Startup', 'System Booted'),
(29, '2025-12-19 11:20:06', 4, 'Main System', 'Startup', 'System Booted'),
(30, '2025-12-19 11:22:44', 4, 'Main System', 'Startup', 'System Booted'),
(31, '2025-12-19 11:28:57', 4, 'Main System', 'Startup', 'System Booted'),
(32, '2025-12-19 11:30:13', 4, 'Main System', 'Startup', 'System Booted'),
(33, '2025-12-19 11:31:16', 4, 'Main System', 'Startup', 'System Booted'),
(34, '2025-12-19 11:32:26', 4, 'Main System', 'Startup', 'System Booted'),
(35, '2025-12-19 11:34:12', 4, 'Main System', 'Startup', 'System Booted'),
(36, '2025-12-19 11:34:39', 4, 'Main System', 'Startup', 'System Booted');

-- --------------------------------------------------------

--
-- Table structure for table `system_control`
--

CREATE TABLE `system_control` (
  `control_id` int(11) NOT NULL,
  `active_driver_id` int(11) DEFAULT NULL,
  `system_status` varchar(20) DEFAULT 'IDLE',
  `ear_threshold` float DEFAULT 0.25,
  `mar_threshold` float DEFAULT 0.5
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_control`
--

INSERT INTO `system_control` (`control_id`, `active_driver_id`, `system_status`, `ear_threshold`, `mar_threshold`) VALUES
(1, 4, 'READY', 0.25, 0.7);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_Admin`);

--
-- Indexes for table `eventmicrosleep`
--
ALTER TABLE `eventmicrosleep`
  ADD PRIMARY KEY (`id_Event`),
  ADD KEY `id_Pengguna` (`id_Pengguna`);

--
-- Indexes for table `pemprosesanharian`
--
ALTER TABLE `pemprosesanharian`
  ADD PRIMARY KEY (`id_Harian`),
  ADD KEY `id_Pengguna` (`id_Pengguna`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_Pengguna`);

--
-- Indexes for table `perantilog`
--
ALTER TABLE `perantilog`
  ADD PRIMARY KEY (`id_Log`),
  ADD KEY `id_Pengguna` (`id_Pengguna`);

--
-- Indexes for table `system_control`
--
ALTER TABLE `system_control`
  ADD PRIMARY KEY (`control_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_Admin` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `eventmicrosleep`
--
ALTER TABLE `eventmicrosleep`
  MODIFY `id_Event` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=90;

--
-- AUTO_INCREMENT for table `pemprosesanharian`
--
ALTER TABLE `pemprosesanharian`
  MODIFY `id_Harian` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_Pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `perantilog`
--
ALTER TABLE `perantilog`
  MODIFY `id_Log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `eventmicrosleep`
--
ALTER TABLE `eventmicrosleep`
  ADD CONSTRAINT `eventmicrosleep_ibfk_1` FOREIGN KEY (`id_Pengguna`) REFERENCES `pengguna` (`id_Pengguna`) ON DELETE CASCADE;

--
-- Constraints for table `pemprosesanharian`
--
ALTER TABLE `pemprosesanharian`
  ADD CONSTRAINT `pemprosesanharian_ibfk_1` FOREIGN KEY (`id_Pengguna`) REFERENCES `pengguna` (`id_Pengguna`) ON DELETE CASCADE;

--
-- Constraints for table `perantilog`
--
ALTER TABLE `perantilog`
  ADD CONSTRAINT `perantilog_ibfk_1` FOREIGN KEY (`id_Pengguna`) REFERENCES `pengguna` (`id_Pengguna`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
