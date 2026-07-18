-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 14, 2026 at 02:32 PM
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
-- Database: `smart_event_campus`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama`, `email`, `password`, `created_at`) VALUES
(1, 'Rama', 'admin@gmail.com', 'admin123', '2026-07-12 19:24:53'),
(2, 'ramaa', 'oke@gmail.com', 'oke123', '2026-07-13 16:18:10');

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `id_event` int NOT NULL,
  `nama_event` varchar(150) NOT NULL,
  `id_kategori` int NOT NULL,
  `deskripsi` text,
  `tanggal_mulai` datetime NOT NULL,
  `tanggal_selesai` datetime DEFAULT NULL,
  `lokasi` varchar(150) NOT NULL,
  `status` enum('akan_datang','berlangsung','selesai') DEFAULT 'akan_datang',
  `poster` varchar(255) DEFAULT NULL,
  `id_admin` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`id_event`, `nama_event`, `id_kategori`, `deskripsi`, `tanggal_mulai`, `tanggal_selesai`, `lokasi`, `status`, `poster`, `id_admin`, `created_at`, `updated_at`) VALUES
(1, 'Seminar Nasional AI & Etika', 1, 'Seminar membahas perkembangan AI dan isu etika terkini.', '2026-07-14 09:00:00', '2026-07-14 12:00:00', 'Aula Fakultas Teknik', 'akan_datang', NULL, 1, '2026-07-12 19:24:53', '2026-07-12 19:24:53'),
(2, 'Workshop Flutter & Firebase', 2, 'Pelatihan pengembangan aplikasi mobile menggunakan Flutter dan Firebase.', '2026-07-20 13:00:00', '2026-07-20 17:00:00', 'Lab Komputer 3', 'akan_datang', NULL, 1, '2026-07-12 19:24:53', '2026-07-12 19:24:53'),
(3, 'Lomba Karya Tulis Ilmiah', 3, 'Kompetisi karya tulis ilmiah tingkat mahasiswa.', '2026-07-25 08:00:00', '2026-07-25 16:00:00', 'Gedung Rektorat', 'akan_datang', NULL, 1, '2026-07-12 19:24:53', '2026-07-12 19:24:53'),
(4, 'Pelatihan IoT & Arduino', 4, 'Pelatihan dasar pemrograman IoT menggunakan Arduino.', '2026-08-02 09:00:00', '2026-08-02 15:00:00', 'Lab Elektro', 'akan_datang', NULL, 1, '2026-07-12 19:24:53', '2026-07-12 19:24:53'),
(5, 'Workshop UI/UX untuk Mahasiswa', 2, 'Workshop dasar-dasar desain UI/UX.', '2026-07-03 09:00:00', '2026-07-03 12:00:00', 'Ruang Multimedia', 'selesai', NULL, 1, '2026-07-12 19:24:53', '2026-07-12 19:24:53'),
(6, 'Seminar Kesehatan Mental Mahasiswa', 1, 'Seminar tentang kesehatan mental di lingkungan kampus.', '2026-07-09 09:00:00', '2026-07-09 11:00:00', 'Aula Serbaguna', 'berlangsung', NULL, 1, '2026-07-12 19:24:53', '2026-07-12 19:24:53');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(3, 'Lomba'),
(4, 'Pelatihan'),
(1, 'Seminar'),
(2, 'Workshop');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`id_event`),
  ADD KEY `id_kategori` (`id_kategori`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `id_event` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `event`
--
ALTER TABLE `event`
  ADD CONSTRAINT `event_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `event_ibfk_2` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
