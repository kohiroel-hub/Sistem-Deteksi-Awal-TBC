-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 04, 2024 at 09:07 PM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `koko`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(25) NOT NULL,
  `nohp_admin` varchar(20) NOT NULL,
  `password` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama_admin`, `nohp_admin`, `password`) VALUES
(1, 'Teni Wijayanti', '08123456789', '21232f297a57a5a743894a0e4a801fc3');

-- --------------------------------------------------------

--
-- Table structure for table `bobot`
--

CREATE TABLE `bobot` (
  `id_bobot` int(11) NOT NULL,
  `pilihan` varchar(20) NOT NULL,
  `bobot` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bobot`
--

INSERT INTO `bobot` (`id_bobot`, `pilihan`, `bobot`) VALUES
(1, 'TIDAK', 0),
(2, 'TIDAK TAHU', 0.2),
(3, 'MUNGKIN', 0.4),
(4, 'KEMUNGKINAN BESAR', 0.6),
(5, 'HAMPIR PASTI', 0.8),
(6, 'PASTI', 1);

-- --------------------------------------------------------

--
-- Table structure for table `detail_diagnosis`
--

CREATE TABLE `detail_diagnosis` (
  `id_detail` int(11) NOT NULL,
  `pilihan_gejala` int(11) NOT NULL,
  `pilihan_bobot` int(11) NOT NULL,
  `id_diagnosis` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `detail_diagnosis`
--

INSERT INTO `detail_diagnosis` (`id_detail`, `pilihan_gejala`, `pilihan_bobot`, `id_diagnosis`) VALUES
(1, 1, 5, 1),
(2, 2, 3, 1),
(3, 3, 3, 1),
(4, 4, 4, 1),
(5, 5, 1, 1),
(6, 6, 6, 1),
(7, 1, 5, 2),
(8, 2, 3, 2),
(9, 3, 3, 2),
(10, 4, 4, 2),
(11, 5, 1, 2),
(12, 6, 6, 2),
(13, 1, 1, 3),
(14, 2, 1, 3),
(15, 3, 1, 3),
(16, 4, 1, 3),
(17, 5, 1, 3),
(18, 6, 6, 3),
(19, 1, 6, 4),
(20, 2, 1, 4),
(21, 3, 1, 4),
(22, 4, 1, 4),
(23, 5, 1, 4),
(24, 6, 1, 4),
(25, 1, 6, 5),
(26, 2, 4, 5),
(27, 3, 4, 5),
(28, 4, 2, 5),
(29, 5, 2, 5),
(30, 6, 6, 5);

-- --------------------------------------------------------

--
-- Table structure for table `diagnosis`
--

CREATE TABLE `diagnosis` (
  `id_diagnosis` int(11) NOT NULL,
  `tgl_diagnosis` date NOT NULL,
  `id_hipotesa` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `diagnosis`
--

INSERT INTO `diagnosis` (`id_diagnosis`, `tgl_diagnosis`, `id_hipotesa`, `id_pasien`) VALUES
(1, '2024-07-07', 3, 3),
(2, '2024-06-07', 3, 3),
(3, '2024-01-07', 2, 3),
(4, '2024-10-07', 2, 3),
(5, '2024-04-05', 3, 4);

-- --------------------------------------------------------

--
-- Table structure for table `gejala`
--

CREATE TABLE `gejala` (
  `id_gejala` int(11) NOT NULL,
  `kode` varchar(5) NOT NULL,
  `nama_gejala` text NOT NULL,
  `bobot_hipotesa` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `gejala`
--

INSERT INTO `gejala` (`id_gejala`, `kode`, `nama_gejala`, `bobot_hipotesa`) VALUES
(1, 'G1', 'Apakah anda sedang mengalami Demam (Suhu Diatas 38 Derajat Celcius) ?', 0.8),
(2, 'G2', 'Apakah anda sedang mengalami Nyeri Saat Menelan ?', 0.6),
(3, 'G3', 'Apakah anda sedang mengalami Batuk Kering ?', 0.4),
(4, 'G4', 'Apakah anda sedang mengalami Sesak Nafas ?', 1),
(5, 'G5', 'Apakah anda belum lama ini Pernah Kontak Dengan Pasien Covid-19 ?', 0.8),
(6, 'G6', 'Apakah anda belum lama ini Berkerumun di Keramaian ?', 0.6);

-- --------------------------------------------------------

--
-- Table structure for table `hipotesa`
--

CREATE TABLE `hipotesa` (
  `id_hipotesa` int(11) NOT NULL,
  `nama_hipotesa` varchar(25) NOT NULL,
  `persentase` int(11) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `hipotesa`
--

INSERT INTO `hipotesa` (`id_hipotesa`, `nama_hipotesa`, `persentase`, `keterangan`) VALUES
(1, 'NEGATIF', 40, 'Dari hasil pengolahan data mengatakan anda NEGATIF dari Covid-19'),
(2, 'KEMUNGKINAN POSITIF', 85, 'Data menunjukan bahwa anda kemungkinan besar terjangkit Covid-19. Silahkan merujuk ke Rumah Sakit Rujukan Covid-19 terdekat'),
(3, 'POSITIF', 100, 'Anda dinyatakan Positif Covid-19 dari hasil investigasi. Silahkan merujuk ke Rumah Sakit Rujukan Covid-19 terdekat');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id_pasien` int(11) NOT NULL,
  `nama` varchar(25) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `gender` varchar(9) NOT NULL,
  `umur` varchar(3) NOT NULL,
  `password` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id_pasien`, `nama`, `no_hp`, `gender`, `umur`, `password`) VALUES
(3, 'Russter Vera Jesmy', '081213604869', 'LAKI-LAKI', '28', 'e8c6698601da41da393f63ced13d4161'),
(4, 'Ujang Bustomi', '087878877109', 'LAKI-LAKI', '30', 'c959810f01adc10791f46e1b3ecab45a');

-- --------------------------------------------------------

--
-- Table structure for table `rumah_sakit`
--

CREATE TABLE `rumah_sakit` (
  `id_rs` int(11) NOT NULL,
  `nama_rs` varchar(50) NOT NULL,
  `alamat_rs` text NOT NULL,
  `no_rs` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `rumah_sakit`
--

INSERT INTO `rumah_sakit` (`id_rs`, `nama_rs`, `alamat_rs`, `no_rs`) VALUES
(1, 'Rumah Sakit Mayapada Tangerang', 'Modernland, Jl. Honoris Raya No.6 Kelapa Indah Tangerang Banten 15117', '082114123910'),
(3, 'Rumah Sakit Umum Daerah Kota Tangerang', 'Jl. Masjid Al-Hidayah Kelapa Indah Tangerang Banten 15117', '02129720202');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `no_hp` (`nohp_admin`);

--
-- Indexes for table `bobot`
--
ALTER TABLE `bobot`
  ADD PRIMARY KEY (`id_bobot`),
  ADD UNIQUE KEY `pilihan` (`pilihan`);

--
-- Indexes for table `detail_diagnosis`
--
ALTER TABLE `detail_diagnosis`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_diagnosis` (`id_diagnosis`);

--
-- Indexes for table `diagnosis`
--
ALTER TABLE `diagnosis`
  ADD PRIMARY KEY (`id_diagnosis`),
  ADD KEY `id_hipotesa` (`id_hipotesa`),
  ADD KEY `id_pasien` (`id_pasien`);

--
-- Indexes for table `gejala`
--
ALTER TABLE `gejala`
  ADD PRIMARY KEY (`id_gejala`);

--
-- Indexes for table `hipotesa`
--
ALTER TABLE `hipotesa`
  ADD PRIMARY KEY (`id_hipotesa`),
  ADD UNIQUE KEY `nama_hipotesa` (`nama_hipotesa`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id_pasien`),
  ADD UNIQUE KEY `no_hp` (`no_hp`);

--
-- Indexes for table `rumah_sakit`
--
ALTER TABLE `rumah_sakit`
  ADD PRIMARY KEY (`id_rs`),
  ADD UNIQUE KEY `no_rs` (`no_rs`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bobot`
--
ALTER TABLE `bobot`
  MODIFY `id_bobot` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `detail_diagnosis`
--
ALTER TABLE `detail_diagnosis`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `diagnosis`
--
ALTER TABLE `diagnosis`
  MODIFY `id_diagnosis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `gejala`
--
ALTER TABLE `gejala`
  MODIFY `id_gejala` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `hipotesa`
--
ALTER TABLE `hipotesa`
  MODIFY `id_hipotesa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id_pasien` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `rumah_sakit`
--
ALTER TABLE `rumah_sakit`
  MODIFY `id_rs` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
