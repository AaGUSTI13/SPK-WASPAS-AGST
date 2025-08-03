-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 03, 2025 at 10:47 AM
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
-- Database: `m_bantuan_2020`
--

-- --------------------------------------------------------

--
-- Table structure for table `login_log`
--

CREATE TABLE `login_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `login_time` datetime NOT NULL,
  `ip_address` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_log`
--

INSERT INTO `login_log` (`id`, `user_id`, `username`, `login_time`, `ip_address`) VALUES
(1, 1, 'admin', '2025-08-03 08:41:09', '::1'),
(2, 6, 'Lurah', '2025-08-03 08:41:44', '::1'),
(3, 1, 'admin', '2025-08-03 13:46:45', '::1'),
(4, 1, 'admin', '2025-08-03 14:04:37', '::1');

-- --------------------------------------------------------

--
-- Table structure for table `tb_alternatif`
--

CREATE TABLE `tb_alternatif` (
  `id_umkm` int(11) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `ju` int(11) NOT NULL,
  `alamat` text NOT NULL,
  `notelp` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_alternatif`
--

INSERT INTO `tb_alternatif` (`id_umkm`, `nik`, `nama`, `ju`, `alamat`, `notelp`) VALUES
(1, '33290702xxxxxxxxx', 'Rujak Buah', 1, 'Kalipucang', '08xxxxxxxx'),
(2, '33290703xxxxxxxxx', 'Bakso Mas Janudin', 1, 'Kalipucang', '08xxxxxxxx'),
(3, '33290704xxxxxxxxx', 'Bakso Rudal ', 1, 'Kalipucang', '08xxxxxxxx'),
(4, '33290705xxxxxxxxx', 'Martabak Rembulan', 1, 'Kalipucang', '08xxxxxxxx'),
(5, '33290706xxxxxxxxx', 'Martabak Mini', 1, 'Kalipucang', '08xxxxxxxx'),
(6, '33290707xxxxxxxxx', 'Otak-Otak Rizki', 1, 'Kalipucang', '08xxxxxxxx'),
(7, '33290708xxxxxxxxx', 'Sempolan Ayam', 1, 'Kalipucang', '08xxxxxxxx'),
(8, '33290709xxxxxxxxx', 'Rujak Bu Sutri', 1, 'Kalipucang', '08xxxxxxxx'),
(9, '332907010xxxxxxxxx', 'Es The Jumbo Putra', 1, 'Kalipucang', '08xxxxxxxx'),
(10, '332907011xxxxxxxxx', 'Es The Jumbo Daun', 1, 'Kalipucang', '08xxxxxxxx'),
(11, '332907012xxxxxxxxx', 'Es The Jumbo Salsa', 1, 'Kalipucang', '08xxxxxxxx'),
(12, '33290713xxxxxxxxx', 'Es The Jumbo Nadia', 1, 'Kalipucang', '08xxxxxxxx'),
(13, '33290714xxxxxxxxx', 'Es The Jumbo Putri', 1, 'Kalipucang', '08xxxxxxxx'),
(14, '33290715xxxxxxxxx', 'Es The Daun', 1, 'Kalipucang', '08xxxxxxxx'),
(15, '33290716xxxxxxxxx', 'Teh Kota', 1, 'Kalipucang', '08xxxxxxxx'),
(16, '332907017xxxxxxxxx', 'The Desa', 1, 'Kalipucang', '08xxxxxxxx'),
(17, '332907018xxxxxxxxx', 'Tahu Aci Banjaran', 1, 'Kalipucang', '08xxxxxxxx'),
(18, '33290719xxxxxxxxx', 'Tahu Aci Banjaran', 1, 'Kalipucang', '08xxxxxxxx'),
(19, '33290720xxxxxxxxx', 'Tahu Aci Banjaran', 1, 'Kalipucang', '08xxxxxxxx'),
(20, '33290721xxxxxxxxx', 'Tahu Aci Banjaran', 1, 'Kalipucang', '08xxxxxxxx'),
(21, '33290722xxxxxxxxx', 'Tahu Aci Banjaran', 1, 'Kalipucang', '08xxxxxxxx'),
(22, '33290723xxxxxxxxx', 'Tahu Aci Banjaran', 1, 'Kalipucang', '08xxxxxxxx'),
(23, '33290724xxxxxxxxx', 'Pecel Lele Mas Boy', 1, 'Kalipucang', '08xxxxxxxx'),
(24, '33290725xxxxxxxxx', 'Pecel Lele Mas Roy', 1, 'Kalipucang', '08xxxxxxxx'),
(25, '33290726xxxxxxxxx', 'Pecel Lele Mba Eka', 1, 'Kalipucang', '08xxxxxxxx'),
(26, '33290727xxxxxxxxx', 'Pecel Lele Mas Anis', 1, 'Kalipucang', '08xxxxxxxx'),
(27, '33290728xxxxxxxxx', 'Pecel Lele Mas Wildan', 1, 'Kalipucang', '08xxxxxxxx'),
(28, '33290729xxxxxxxxx', 'Pecel Lele Mas Bewok', 1, 'Kalipucang', '08xxxxxxxx'),
(29, '33290730xxxxxxxxx', 'Ikan Bakar Bulan', 1, 'Kalipucang', '08xxxxxxxx'),
(30, '33290731xxxxxxxxx', 'Ikan Bakar Manis', 1, 'Kalipucang', '08xxxxxxxx'),
(31, '332907311xxxxxxxxx', 'Ikan Bakar Mas Budi', 1, 'Kalipucang', '08xxxxxxxx'),
(32, '332907312xxxxxxxxx', 'Bolem Lumer', 1, 'Kalipucang', '08xxxxxxxx'),
(33, '332907110xxxxxxxxx', 'Olos Mba Ipung', 1, 'Kalipucang', '08xxxxxxxx'),
(34, '33290801xxxxxxxxx', 'Olos Mba Nur', 1, 'Kalipucang', '08xxxxxxxx'),
(35, '33290802xxxxxxxxx', 'Es Campur Mba Ipung', 1, 'Kalipucang', '08xxxxxxxx'),
(36, '33290803xxxxxxxxx', 'Es Campur Mba Nur', 1, 'Kalipucang', '08xxxxxxxx'),
(37, '33290804xxxxxxxxx', 'Es Kelapa Rizki', 1, 'Kalipucang', '08xxxxxxxx'),
(38, '33290805xxxxxxxxx', 'Es Kelapa Muda Putra', 1, 'Kalipucang', '08xxxxxxxx'),
(39, '33290806xxxxxxxxx', 'Es Kelapa Muda Heru', 1, 'Kalipucang', '08xxxxxxxx'),
(40, '33290807xxxxxxxxx', 'Es Buah Manis', 1, 'Kalipucang', '08xxxxxxxx'),
(41, '33290808xxxxxxxxx', 'Es Oyen Meriah', 1, 'Kalipucang', '08xxxxxxxx'),
(42, '33290809xxxxxxxxx', 'Es Oyen Campur', 1, 'Kalipucang', '08xxxxxxxx'),
(43, '332908010xxxxxxxxx', 'Olos Isi Ayam', 1, 'Kalipucang', '08xxxxxxxx'),
(44, '332908051xxxxxxxxx', 'Olos Kocok Campur', 1, 'Kalipucang', '08xxxxxxxx'),
(45, '33290812xxxxxxxxx', 'Rizki Fried Chiken', 1, 'Kalipucang', '08xxxxxxxx'),
(46, '33290813xxxxxxxxx', 'Putra Fried Chiken', 1, 'Kalipucang', '08xxxxxxxx'),
(47, '33290814xxxxxxxxx', 'Ayam Bumbu Hitam', 1, 'Kalipucang', '08xxxxxxxx'),
(48, '33290815xxxxxxxxx', 'Ayam Bakar Madu', 1, 'Kalipucang', '08xxxxxxxx'),
(49, '33290816xxxxxxxxx', 'Bakso Idola', 1, 'Kalipucang', '08xxxxxxxx'),
(50, '33290817xxxxxxxxx', 'Piscok Lumer ', 1, 'Kalipucang', '08xxxxxxxx'),
(51, '33290818xxxxxxxxx', 'Martabak Mini', 1, 'Kalipucang', '08xxxxxxxx'),
(52, '33290819xxxxxxxxx', 'Makroni Telor', 1, 'Kalipucang', '08xxxxxxxx'),
(53, '3329020xxxxxxxxx', 'Telur Gulung', 1, 'Kalipucang', '08xxxxxxxx'),
(54, '33290821xxxxxxxxx', 'Es Cincau', 1, 'Kalipucang', '08xxxxxxxx'),
(55, '33290822xxxxxxxxx', 'Toko Atun', 1, 'Kalipucang', '08xxxxxxxx'),
(56, '3329023xxxxxxxxx', 'Toko Baliroh', 1, 'Kalipucang', '08xxxxxxxx'),
(57, '3329024xxxxxxxxx', 'Toko Nabila', 1, 'Kalipucang', '08xxxxxxxx'),
(58, '33290825xxxxxxxxx', 'Toko Salsa', 1, 'Kalipucang', '08xxxxxxxx'),
(59, '33290826xxxxxxxxx', 'Toko Subekhi', 1, 'Kalipucang', '08xxxxxxxx'),
(60, '33290827xxxxxxxxx', 'Bengkel Arafiq', 2, 'Kalipucang', '08xxxxxxxx'),
(61, '33290828xxxxxxxxx', 'Bengkel Bodin', 2, 'Kalipucang', '08xxxxxxxx'),
(62, '33290829xxxxxxxxx', 'Bengkel Cunong', 2, 'Kalipucang', '08xxxxxxxx'),
(63, '33290830xxxxxxxxx', 'Bengkel Motor', 2, 'Kalipucang', '08xxxxxxxx'),
(64, '33290831xxxxxxxxx', 'Mingkuang Photocopy', 2, 'Kalipucang', '08xxxxxxxx'),
(65, '3329070511xxxxxxxxx', 'Anis Photo', 2, 'Kalipucang', '08xxxxxxxx'),
(66, '3329070512xxxxxxxxx', 'Haqueen Tailor', 2, 'Kalipucang', '08xxxxxxxx'),
(67, '3329070513xxxxxxxxx', 'Sugeng Haircut', 2, 'Kalipucang', '08xxxxxxxx'),
(68, '3329070514xxxxxxxxx', 'Madura Haircut', 2, 'Kalipucang', '08xxxxxxxx'),
(69, '3329070515xxxxxxxxx', 'Cuci Motor Salju', 2, 'Kalipucang', '08xxxxxxxx'),
(70, '332906xxxxxxxxx', 'Cuci Motor Bagus', 2, 'Kalipucang', '08xxxxxxxx'),
(71, '332907xxxxxxxxx', 'Cuci Motor Bersih', 2, 'Kalipucang', '08xxxxxxxx'),
(72, '33290805xxxxxxxxx', 'Cuci Motor Jaya', 2, 'Kalipucang', '08xxxxxxxx'),
(73, '33290405xxxxxxxxx', 'Cuci Motor Subur', 2, 'Kalipucang', '08xxxxxxxx'),
(74, '33291705xxxxxxxxx', 'Tv Servis', 2, 'Kalipucang', '08xxxxxxxx'),
(75, '3329012705xxxxxxxxx', 'Servis Elektronik', 2, 'Kalipucang', '08xxxxxxxx'),
(76, '3329019705xxxxxxxxx', 'Servis Handphone', 2, 'Kalipucang', '08xxxxxxxx'),
(77, '3329072905xxxxxxxxx', 'Servis Kipas Angin', 2, 'Kalipucang', '08xxxxxxxx'),
(78, '33290705xxxxxxxxx', 'Aish Makeup', 2, 'Kalipucang', '08xxxxxxxx'),
(79, '3329070005xxxxxxxxx', 'Salon Erliz', 2, 'Kalipucang', '08xxxxxxxx'),
(80, '33290705545xxxxxxxxx', 'Salon Niken', 2, 'Kalipucang', '08xxxxxxxx'),
(81, '3329076905xxxxxxxxx', 'Salon Eti', 2, 'Kalipucang', '08xxxxxxxx'),
(82, '33290214705xxxxxxxxx', 'Pemotongan Ayam', 2, 'Kalipucang', '08xxxxxxxx'),
(83, '3329075305xxxxxxxxx', 'Salsa Photocopy', 2, 'Kalipucang', '08xxxxxxxx'),
(84, '3329070435xxxxxxxxx', 'Haiz Fashion', 1, 'Kalipucang', '08xxxxxxxx'),
(85, '3329032705xxxxxxxxx', 'Niken Bordir', 2, 'Kalipucang', '08xxxxxxxx'),
(86, '3321290705xxxxxxxxx', 'Vicky Tailor', 2, 'Kalipucang', '08xxxxxxxx'),
(87, '3329210705xxxxxxxxx', 'Nurma Makeup', 2, 'Kalipucang', '08xxxxxxxx'),
(88, '3329210705xxxxxxxxx', 'Pemotongan Ayam Nur', 2, 'Kalipucang', '08xxxxxxxx'),
(89, '33290705xxxxxxxxx', 'Cahaya Visual', 2, 'Kalipucang', '08xxxxxxxx'),
(90, '3329070905xxxxxxxxx', 'Rizal Studio', 2, 'Kalipucang', '08xxxxxxxx'),
(91, '3329070705xxxxxxxxx', 'Studio Sentra', 2, 'Kalipucang', '08xxxxxxxx'),
(92, '3329070405xxxxxxxxx', 'Fadilah Butik', 1, 'Kalipucang', '08xxxxxxxx'),
(93, '3329076505xxxxxxxxx', 'Soil Trevel', 2, 'Kalipucang', '08xxxxxxxx'),
(94, '332907081305xxxxxxx', 'Butik Indah', 1, 'Kalipucang', '08xxxxxxxx'),
(95, '3329054405xxxxxxxxx', 'Haji Kamis Photocopy', 2, 'Kalipucang', '08xxxxxxxx'),
(96, '3329023705xxxxxxxxx', 'Subur Trevel', 2, 'Kalipucang', '08xxxxxxxx'),
(97, '3329043705xxxxxxxxx', 'Butik Bunga', 1, 'Kalipucang', '08xxxxxxxx'),
(98, '3329070345xxxxxxxxx', 'Akbar Travel', 2, 'Kalipucang', '08xxxxxxxx'),
(99, '3329074305xxxxxxxxx', 'Pemotongan Ayam', 2, 'Kalipucang', '08xxxxxxxx'),
(100, '33290701xxxxxxxxx', 'Bakso Wonogiri', 2, 'Kalipucang', '08xxxxxxxx');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kriteria`
--

CREATE TABLE `tb_kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `kd_kriteria` varchar(10) NOT NULL,
  `nama_kriteria` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_kriteria`
--

INSERT INTO `tb_kriteria` (`id_kriteria`, `kd_kriteria`, `nama_kriteria`) VALUES
(1, 'C1', 'Omset / Bulan'),
(2, 'C2', 'Menerima Bantuan'),
(3, 'C3', 'Lama Usaha Didirikan'),
(4, 'C4', 'Jangkauan Pasar'),
(5, 'C5', 'Jumlah Karyawan'),
(6, 'C6', 'Jenis Lahan'),
(7, 'C7', 'Legalitas Usaha');

-- --------------------------------------------------------

--
-- Table structure for table `tb_nilai_kriteria`
--

CREATE TABLE `tb_nilai_kriteria` (
  `id_nilai_kriteria` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `pilihan` varchar(50) NOT NULL,
  `nilai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_nilai_kriteria`
--

INSERT INTO `tb_nilai_kriteria` (`id_nilai_kriteria`, `id_kriteria`, `pilihan`, `nilai`) VALUES
(5, 1, '<2.000.000', 100),
(6, 1, '2.000.000 - 3.000.000', 90),
(7, 1, '3.000.000 - 4.000.000', 80),
(8, 1, '4.000.000 - 5.000.000', 70),
(9, 1, '>5.000.000', 60),
(10, 2, 'Menerima Bantuan', 90),
(11, 2, 'Tidak Menerima Bantuan', 100),
(12, 3, '< 1 tahun', 100),
(13, 3, '2 - 4 Tahun', 90),
(14, 3, '4 - 6 Tahun', 80),
(15, 3, '6 - 10 Tahun', 70),
(16, 3, '> 10 Tahun', 60),
(17, 4, 'Nasional', 80),
(18, 4, 'Regional', 90),
(19, 4, 'Lokal', 100),
(20, 5, '>5 Karyawan', 60),
(21, 5, '3 - 5 Karyawan', 70),
(22, 5, '2 - 3 Karyawan', 80),
(23, 5, '1 - 2 Karyawan', 90),
(24, 5, 'Tidak Memiliki', 100),
(25, 6, 'Tetap', 60),
(26, 6, 'Semi Tetap', 70),
(27, 6, 'Menyewa', 80),
(28, 6, 'Toko', 90),
(29, 6, 'Di Rumah', 100),
(30, 7, 'Belum Terdaftar', 100),
(31, 7, 'Terdaftar', 90),
(32, 7, 'Usaha Informal', 80);

-- --------------------------------------------------------

--
-- Table structure for table `tb_umkm`
--

CREATE TABLE `tb_umkm` (
  `id_umkm_nilai` int(11) NOT NULL,
  `id_umkm` varchar(50) NOT NULL,
  `C1` int(11) NOT NULL,
  `C2` int(11) NOT NULL,
  `C3` int(11) NOT NULL,
  `C4` int(11) NOT NULL,
  `C5` int(11) NOT NULL,
  `C6` int(11) NOT NULL,
  `C7` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_umkm`
--

INSERT INTO `tb_umkm` (`id_umkm_nilai`, `id_umkm`, `C1`, `C2`, `C3`, `C4`, `C5`, `C6`, `C7`) VALUES
(84, '100', 9, 11, 12, 18, 20, 29, 31),
(86, '2', 6, 11, 12, 19, 23, 29, 30),
(87, '3', 8, 11, 12, 19, 24, 26, 30),
(88, '4', 5, 11, 12, 18, 23, 27, 30),
(89, '5', 7, 11, 13, 19, 23, 27, 30),
(90, '6', 7, 11, 13, 19, 23, 27, 30),
(91, '7', 6, 11, 13, 19, 24, 27, 30),
(92, '8', 9, 11, 13, 19, 23, 27, 30),
(93, '9', 9, 11, 13, 19, 23, 27, 30),
(94, '10', 9, 11, 14, 19, 20, 27, 30),
(95, '11', 9, 11, 14, 18, 23, 25, 30),
(96, '12', 9, 11, 14, 18, 23, 25, 30),
(97, '13', 8, 11, 14, 18, 23, 25, 30),
(98, '14', 8, 11, 14, 18, 23, 25, 30),
(99, '15', 9, 10, 13, 19, 24, 25, 30),
(100, '16', 8, 10, 13, 19, 23, 27, 30),
(101, '17', 9, 10, 14, 19, 23, 27, 30),
(102, '18', 8, 10, 14, 19, 24, 27, 30),
(103, '19', 9, 10, 13, 19, 23, 26, 30),
(104, '20', 8, 11, 13, 19, 23, 26, 30),
(105, '21', 7, 11, 13, 19, 23, 26, 30),
(106, '22', 8, 11, 13, 19, 23, 27, 30),
(107, '23', 9, 11, 13, 19, 23, 27, 30),
(108, '24', 7, 11, 12, 19, 21, 27, 30),
(109, '25', 8, 11, 12, 19, 21, 27, 30),
(110, '26', 7, 11, 12, 19, 20, 27, 30),
(111, '27', 8, 10, 12, 19, 23, 27, 30),
(112, '28', 8, 10, 13, 19, 23, 27, 30),
(113, '29', 8, 10, 13, 19, 23, 27, 30),
(114, '30', 7, 10, 13, 19, 23, 27, 30),
(115, '31', 7, 11, 13, 19, 23, 27, 30),
(116, '32', 7, 11, 13, 19, 24, 27, 30),
(117, '33', 8, 11, 13, 19, 20, 27, 30),
(118, '34', 8, 11, 14, 18, 23, 27, 30),
(119, '35', 9, 11, 14, 18, 21, 27, 30),
(120, '36', 9, 10, 14, 18, 23, 27, 30),
(121, '37', 9, 10, 14, 19, 24, 27, 30),
(122, '38', 9, 10, 14, 19, 23, 27, 30),
(123, '39', 8, 11, 14, 19, 23, 27, 30),
(124, '40', 8, 11, 14, 19, 20, 27, 30),
(125, '41', 8, 11, 14, 19, 20, 27, 30),
(126, '42', 8, 11, 14, 19, 20, 27, 30),
(127, '43', 8, 11, 13, 19, 23, 27, 30),
(128, '44', 8, 11, 13, 19, 23, 27, 30),
(129, '45', 9, 11, 13, 19, 23, 27, 30),
(130, '46', 9, 11, 13, 19, 23, 27, 30),
(131, '47', 9, 11, 13, 19, 21, 27, 30),
(132, '48', 9, 11, 13, 19, 21, 27, 30),
(133, '49', 8, 11, 13, 19, 21, 27, 30),
(134, '1', 6, 11, 12, 19, 24, 26, 30);

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `status` int(11) NOT NULL,
  `level` int(11) NOT NULL COMMENT '1=admin,2=lurah'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id`, `username`, `password`, `nama`, `status`, `level`) VALUES
(1, 'admin', 'admin', 'Kesra', 2, 1),
(6, 'Lurah', 'Lurah', 'Lurah', 1, 2),
(7, 'Carik', 'Carik', 'Carik', 1, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login_log`
--
ALTER TABLE `login_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tb_alternatif`
--
ALTER TABLE `tb_alternatif`
  ADD PRIMARY KEY (`id_umkm`);

--
-- Indexes for table `tb_kriteria`
--
ALTER TABLE `tb_kriteria`
  ADD PRIMARY KEY (`id_kriteria`);

--
-- Indexes for table `tb_nilai_kriteria`
--
ALTER TABLE `tb_nilai_kriteria`
  ADD PRIMARY KEY (`id_nilai_kriteria`);

--
-- Indexes for table `tb_umkm`
--
ALTER TABLE `tb_umkm`
  ADD PRIMARY KEY (`id_umkm_nilai`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login_log`
--
ALTER TABLE `login_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_alternatif`
--
ALTER TABLE `tb_alternatif`
  MODIFY `id_umkm` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `tb_kriteria`
--
ALTER TABLE `tb_kriteria`
  MODIFY `id_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tb_nilai_kriteria`
--
ALTER TABLE `tb_nilai_kriteria`
  MODIFY `id_nilai_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `tb_umkm`
--
ALTER TABLE `tb_umkm`
  MODIFY `id_umkm_nilai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
