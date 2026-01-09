-- ============================================
-- Database: asiap_warga - Complete Schema
-- Version: 2.0
-- Created: 2026-01-09
-- ============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- ============================================
-- Drop tables if exists
-- ============================================
DROP TABLE IF EXISTS `pengajuan_surat`;
DROP TABLE IF EXISTS `data_keluarga`;
DROP TABLE IF EXISTS `riwayat_administrasi`;
DROP TABLE IF EXISTS `laporan_rekap_data`;
DROP TABLE IF EXISTS `data_pribadi`;
DROP TABLE IF EXISTS `ketua_rt_rw`;
DROP TABLE IF EXISTS `warga`;

-- ============================================
-- Table: warga (Main User Table)
-- ============================================
CREATE TABLE `warga` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `nik` varchar(16) NOT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `alamat` varchar(200) NOT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `kelurahan` varchar(50) DEFAULT NULL,
  `kecamatan` varchar(50) DEFAULT NULL,
  `umur` int(11) DEFAULT 0,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `status` enum('active','inactive','pending') NOT NULL DEFAULT 'pending',
  `foto_profil` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uk_warga_nik` (`nik`),
  KEY `idx_role` (`role`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- Table: data_pribadi
-- ============================================
CREATE TABLE `data_pribadi` (
  `id_pribadi` int(11) NOT NULL AUTO_INCREMENT,
  `nik` varchar(16) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `agama` enum('Islam','Kristen','Katolik','Hindu','Buddha','Konghucu') NOT NULL,
  `status_perkawinan` enum('Belum Kawin','Kawin','Cerai Hidup','Cerai Mati') DEFAULT 'Belum Kawin',
  `pekerjaan` varchar(100) DEFAULT NULL,
  `pendidikan_terakhir` varchar(50) DEFAULT NULL,
  `kewarganegaraan` varchar(20) DEFAULT 'WNI',
  `golongan_darah` enum('A','B','AB','O','-') DEFAULT '-',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_pribadi`),
  UNIQUE KEY `uk_pribadi_nik` (`nik`),
  CONSTRAINT `fk_dp_warga` FOREIGN KEY (`nik`) REFERENCES `warga` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- Table: data_keluarga
-- ============================================
CREATE TABLE `data_keluarga` (
  `id_keluarga` int(11) NOT NULL AUTO_INCREMENT,
  `nik_kepala` varchar(16) NOT NULL,
  `no_kk` varchar(16) NOT NULL,
  `nik_anggota` varchar(16) NOT NULL,
  `nama_anggota` varchar(100) NOT NULL,
  `hubungan_keluarga` enum('Kepala Keluarga','Istri','Suami','Anak','Menantu','Cucu','Orang Tua','Mertua','Famili Lain','Pembantu') NOT NULL,
  `tempat_lahir` varchar(50) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `agama` enum('Islam','Kristen','Katolik','Hindu','Buddha','Konghucu') NOT NULL,
  `pekerjaan` varchar(100) DEFAULT NULL,
  `pendidikan` varchar(50) DEFAULT NULL,
  `status_perkawinan` enum('Belum Kawin','Kawin','Cerai Hidup','Cerai Mati') DEFAULT 'Belum Kawin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_keluarga`),
  KEY `idx_kk` (`no_kk`),
  KEY `idx_kepala` (`nik_kepala`),
  KEY `idx_anggota` (`nik_anggota`),
  CONSTRAINT `fk_keluarga_kepala` FOREIGN KEY (`nik_kepala`) REFERENCES `warga` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- Table: pengajuan_surat
-- ============================================
CREATE TABLE `pengajuan_surat` (
  `id_pengajuan` int(11) NOT NULL AUTO_INCREMENT,
  `nik` varchar(16) NOT NULL,
  `jenis_surat` enum('Surat Keterangan Domisili','Surat Pengantar KTP','Surat Pengantar KK','Surat Keterangan Tidak Mampu','Surat Keterangan Usaha','Surat Keterangan Kelahiran','Surat Keterangan Kematian','Surat Keterangan Pindah','Lainnya') NOT NULL,
  `keperluan` text NOT NULL,
  `keterangan` text DEFAULT NULL,
  `file_pendukung` varchar(255) DEFAULT NULL,
  `status` enum('pending','diproses','disetujui','ditolak') NOT NULL DEFAULT 'pending',
  `catatan_admin` text DEFAULT NULL,
  `file_hasil` varchar(255) DEFAULT NULL,
  `tanggal_pengajuan` timestamp NOT NULL DEFAULT current_timestamp(),
  `tanggal_proses` timestamp NULL DEFAULT NULL,
  `tanggal_selesai` timestamp NULL DEFAULT NULL,
  `diproses_oleh` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_pengajuan`),
  KEY `idx_nik` (`nik`),
  KEY `idx_status` (`status`),
  KEY `idx_jenis` (`jenis_surat`),
  KEY `fk_pengajuan_admin` (`diproses_oleh`),
  CONSTRAINT `fk_pengajuan_warga` FOREIGN KEY (`nik`) REFERENCES `warga` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_pengajuan_admin` FOREIGN KEY (`diproses_oleh`) REFERENCES `warga` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- Table: ketua_rt_rw
-- ============================================
CREATE TABLE `ketua_rt_rw` (
  `id_ketua` int(11) NOT NULL AUTO_INCREMENT,
  `nik` varchar(16) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` enum('Ketua RT','Sekretaris RT','Bendahara RT','Ketua RW','Sekretaris RW','Bendahara RW') NOT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `alamat` varchar(200) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `periode_mulai` date DEFAULT NULL,
  `periode_selesai` date DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_ketua`),
  UNIQUE KEY `uk_ketua_nik` (`nik`),
  CONSTRAINT `fk_ketua_warga` FOREIGN KEY (`nik`) REFERENCES `warga` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- Table: riwayat_administrasi
-- ============================================
CREATE TABLE `riwayat_administrasi` (
  `id_riwayat` int(11) NOT NULL AUTO_INCREMENT,
  `nik` varchar(16) NOT NULL,
  `jenis_kegiatan` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal_kegiatan` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_riwayat`),
  KEY `idx_nik` (`nik`),
  CONSTRAINT `fk_ra_warga` FOREIGN KEY (`nik`) REFERENCES `warga` (`nik`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- Table: laporan_rekap_data
-- ============================================
CREATE TABLE `laporan_rekap_data` (
  `id_laporan` int(11) NOT NULL AUTO_INCREMENT,
  `periode` varchar(20) NOT NULL,
  `jumlah_warga` int(11) DEFAULT 0,
  `jumlah_kk` int(11) DEFAULT 0,
  `jumlah_pengajuan` int(11) DEFAULT 0,
  `keterangan` text DEFAULT NULL,
  `dibuat_oleh` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_laporan`),
  KEY `fk_laporan_admin` (`dibuat_oleh`),
  CONSTRAINT `fk_laporan_admin` FOREIGN KEY (`dibuat_oleh`) REFERENCES `warga` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================
-- Insert Default Admin
-- ============================================
INSERT INTO `warga` (`nik`, `username`, `password`, `email`, `no_hp`, `alamat`, `rt`, `rw`, `kelurahan`, `kecamatan`, `umur`, `role`, `status`) VALUES
('1234567890123456', 'Admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@sipwarga.com', '081234567890', 'Kantor RT/RW', '001', '001', 'Kelurahan Contoh', 'Kecamatan Contoh', 30, 'admin', 'active');

-- Default password: admin123

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
