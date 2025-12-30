-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2025 at 03:39 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sip_warga`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_pribadi`
--

CREATE TABLE `data_pribadi` (
  `nik` int(10) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `alamat` varchar(30) NOT NULL,
  `pekerjaan` varchar(30) NOT NULL,
  `tempat tanggal lahir` varchar(50) NOT NULL,
  `jenis kelamin` varchar(30) NOT NULL,
  `agama` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ketua_rt/rw`
--

CREATE TABLE `ketua_rt/rw` (
  `nik` int(10) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `alamat` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `laporan_rekap_data`
--

CREATE TABLE `laporan_rekap_data` (
  `nik` int(10) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `no.rt` char(30) NOT NULL,
  `alamat` varchar(30) NOT NULL,
  `umur` int(30) NOT NULL,
  `agama` varchar(30) NOT NULL,
  `jenis kelamin` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_administrasi`
--

CREATE TABLE `riwayat_administrasi` (
  `nik` int(10) NOT NULL,
  `surat domisili` varchar(30) NOT NULL,
  `surat pernikahan` varchar(30) NOT NULL,
  `surat kelahiran` varchar(50) NOT NULL,
  `surat kematian` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `username` varchar(50) NOT NULL,
  `nik` varchar(50) NOT NULL,
  `password` varchar(60) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `role` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`username`, `nik`, `password`, `alamat`, `role`) VALUES
('Muhammad Fikri', '4342511040', '$2y$10$wfoagKHsPv8z3Fi/6qBTkuK2efcso51AqEwF0lGNHvDb2lj2gTuIe', 'polibatam', ''),
('admin', '4342511043', '$2y$10$390kWvYUcF1EK5mDTBIyteZbaO3WpCzWv6SHCvwQK3Tb8GQwSn.Tq', 'polibatam', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `warga`
--

CREATE TABLE `warga` (
  `nik` int(10) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `alamat` varchar(30) NOT NULL,
  `umur` int(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_pribadi`
--
ALTER TABLE `data_pribadi`
  ADD PRIMARY KEY (`nik`);

--
-- Indexes for table `ketua_rt/rw`
--
ALTER TABLE `ketua_rt/rw`
  ADD PRIMARY KEY (`nik`);

--
-- Indexes for table `laporan_rekap_data`
--
ALTER TABLE `laporan_rekap_data`
  ADD PRIMARY KEY (`nik`);

--
-- Indexes for table `riwayat_administrasi`
--
ALTER TABLE `riwayat_administrasi`
  ADD PRIMARY KEY (`nik`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`nik`);

--
-- Indexes for table `warga`
--
ALTER TABLE `warga`
  ADD PRIMARY KEY (`nik`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `data_pribadi`
--
ALTER TABLE `data_pribadi`
  ADD CONSTRAINT `data_pribadi_ibfk_1` FOREIGN KEY (`nik`) REFERENCES `warga` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `riwayat_administrasi`
--
ALTER TABLE `riwayat_administrasi`
  ADD CONSTRAINT `riwayat_administrasi_ibfk_1` FOREIGN KEY (`nik`) REFERENCES `warga` (`nik`) ON UPDATE CASCADE;

--
-- Constraints for table `warga`
--
ALTER TABLE `warga`
  ADD CONSTRAINT `warga_ibfk_1` FOREIGN KEY (`nik`) REFERENCES `riwayat_administrasi` (`nik`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
