-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Des 2024 pada 10.16
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Set encoding
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
 /*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
 /*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
 /*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Database: `dbgaji`
-- --------------------------------------------------------

-- Struktur dari tabel `admin`
CREATE TABLE `admin` (
  `idadmin` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(20) NOT NULL,
  `password` varchar(32) NOT NULL,
  `namalengkap` varchar(40) DEFAULT NULL,
  PRIMARY KEY (`idadmin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data untuk tabel `admin`
INSERT INTO `admin` (`idadmin`, `username`, `password`, `namalengkap`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'Dimas Agungs'),
(3, 'dimasah1945@gmail.co', '202cb962ac59075b964b07152d234b70', 'di');

-- --------------------------------------------------------

-- Struktur dari tabel `golongan`
CREATE TABLE `golongan` (
  `kode_golongan` varchar(3) NOT NULL,
  `nama_golongan` varchar(20) NOT NULL,
  `tunjangan_suami_istri` int(11) DEFAULT NULL,
  `tunjangan_anak` int(11) DEFAULT NULL,
  `uang_makan` int(11) DEFAULT NULL,
  `uang_lembur` int(11) DEFAULT NULL,
  `askes` int(11) DEFAULT NULL,
  PRIMARY KEY (`kode_golongan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `golongan` (`kode_golongan`, `nama_golongan`, `tunjangan_suami_istri`, `tunjangan_anak`, `uang_makan`, `uang_lembur`, `askes`) VALUES
('G01', 'Golongan 1', 300000, 200000, 450000, 50000, 200000),
('G02', 'Golongan 2', 400000, 500000, 600000, 100000, 250000),
('G03', 'Golongan 3', 500000, 600000, 750000, 150000, 300000);

-- --------------------------------------------------------

-- Struktur dari tabel `jabatan`
CREATE TABLE `jabatan` (
  `kode_jabatan` varchar(3) NOT NULL,
  `nama_jabatan` varchar(40) NOT NULL,
  `gapok` int(11) DEFAULT NULL,
  `tunjangan_jabatan` int(11) DEFAULT NULL,
  PRIMARY KEY (`kode_jabatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `jabatan` (`kode_jabatan`, `nama_jabatan`, `gapok`, `tunjangan_jabatan`) VALUES
('J01', 'Manager', 7500000, 200000),
('J02', 'Supervisor', 5000000, 150000),
('J03', 'Staff Admin', 3000000, 100000),
('J04', 'IT Support', 4500000, 130000);

-- --------------------------------------------------------

-- Struktur dari tabel `pegawai`
CREATE TABLE `pegawai` (
  `nip` varchar(20) NOT NULL,
  `nama_pegawai` varchar(40) NOT NULL,
  `kode_jabatan` varchar(3) DEFAULT NULL,
  `kode_golongan` varchar(3) DEFAULT NULL,
  `stat` varchar(15) DEFAULT NULL,
  `jumlah_anak` int(11) DEFAULT NULL,
  `hari_pertama` date DEFAULT NULL,
  PRIMARY KEY (`nip`),
  KEY `kode_jabatan` (`kode_jabatan`),
  KEY `kode_golongan` (`kode_golongan`),
  CONSTRAINT `pegawai_ibfk_1` FOREIGN KEY (`kode_jabatan`) REFERENCES `jabatan` (`kode_jabatan`),
  CONSTRAINT `pegawai_ibfk_2` FOREIGN KEY (`kode_golongan`) REFERENCES `golongan` (`kode_golongan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `pegawai` (`nip`, `nama_pegawai`, `kode_jabatan`, `kode_golongan`, `stat`, `jumlah_anak`, `hari_pertama`) VALUES
('11111', 'Eril', 'J03', 'G03', 'Menikah', 1, '2024-12-30'),
('12345678', 'Dimas Agung Subayu', 'J03', 'G03', 'Menikah', 2, '2026-06-18'),
('88888', 'dimasssss', 'J04', 'G02', 'Menikah', 1, '2024-12-24');

-- --------------------------------------------------------

-- Struktur dari tabel `master_gaji`
CREATE TABLE `master_gaji` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bulan` varchar(20) DEFAULT NULL,
  `nip` varchar(20) DEFAULT NULL,
  `masuk` int(11) DEFAULT NULL,
  `sakit` int(11) DEFAULT NULL,
  `izin` int(11) DEFAULT NULL,
  `alpha` int(11) DEFAULT NULL,
  `lembur` int(11) DEFAULT NULL,
  `potongan` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `nip` (`nip`),
  CONSTRAINT `master_gaji_ibfk_1` FOREIGN KEY (`nip`) REFERENCES `pegawai` (`nip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_gaji` (`bulan`, `nip`, `masuk`, `sakit`, `izin`, `alpha`, `lembur`, `potongan`) VALUES
('092024', '11111', 20, NULL, 10, 3, 50000, 200000),
('092024', '12345678', 20, NULL, 5, 4, 50000, 200000),
('112024', '11111', 24, NULL, 2, 0, 5, 200000),
('112024', '12345678', 26, NULL, 0, 0, 5, 200000),
('122024', '11111', 29, NULL, 1, 2, 4, 0),
('122024', '12345678', 5, NULL, 10, 7, 0, 0),
('122024', '88888', 27, NULL, 1, 4, 2, 0);

COMMIT;

 /*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
 /*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
 /*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
