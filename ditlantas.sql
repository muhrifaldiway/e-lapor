-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2021 at 09:48 AM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 8.0.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ditlantas`
--

-- --------------------------------------------------------

--
-- Table structure for table `insiden`
--

CREATE TABLE `insiden` (
  `id_insiden` int(11) NOT NULL,
  `nama_stnk` varchar(256) NOT NULL,
  `nomor_surat` varchar(10) NOT NULL,
  `tanggal_lapor` int(11) NOT NULL,
  `jam_lapor` varchar(100) NOT NULL,
  `hari_lapor` varchar(50) NOT NULL,
  `jenis_kasus` varchar(100) NOT NULL,
  `nomor_polisi` varchar(100) NOT NULL,
  `tahun_kendaraan` varchar(4) NOT NULL,
  `nomor_rangka` varchar(100) NOT NULL,
  `nomor_mesin` varchar(100) NOT NULL,
  `warna_kendaraan` varchar(100) NOT NULL,
  `merek_kendaraan` varchar(100) NOT NULL,
  `tanggal_insiden` date NOT NULL,
  `jam_insiden` varchar(50) NOT NULL,
  `hari_insiden` varchar(50) NOT NULL,
  `tempat_insiden` varchar(255) NOT NULL,
  `nomor_bpkb` varchar(100) NOT NULL,
  `id_jeniskendaraan` int(11) NOT NULL,
  `pelapor` varchar(25) NOT NULL,
  `status` int(1) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `keterangan` longtext NOT NULL,
  `nama_petugas` varchar(255) NOT NULL,
  `is_active` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `insiden`
--

INSERT INTO `insiden` (`id_insiden`, `nama_stnk`, `nomor_surat`, `tanggal_lapor`, `jam_lapor`, `hari_lapor`, `jenis_kasus`, `nomor_polisi`, `tahun_kendaraan`, `nomor_rangka`, `nomor_mesin`, `warna_kendaraan`, `merek_kendaraan`, `tanggal_insiden`, `jam_insiden`, `hari_insiden`, `tempat_insiden`, `nomor_bpkb`, `id_jeniskendaraan`, `pelapor`, `status`, `gambar`, `keterangan`, `nama_petugas`, `is_active`) VALUES
(20, 'Laode Rahmat', '001', 1614785585, '10:33:05pm', 'Wednesday', 'Pencurian', 'DN 717 EH', '2013', 'A123B123', 'AB21CD12', 'Hitam', 'Avanza Veloz', '2021-03-01', '22:20', 'Senin', 'Jl Jati Nunu Palu Barat', 'ABCD1234', 2, '7271021706980002', 3, 'hero_11.jpg', '-', 'Moh Chaesar Budi Agung', 0),
(21, 'Laode Rahmat Putra Utama', '002', 1615776445, '09:47:25am', 'Monday', 'Pencurian', 'DN 5563 FG', '2018', '5563ABGH', '7463DFGH', 'ABU ABU', 'YAMAHA', '2021-03-14', '20:20 WITA', 'Senin', 'Jalan Juanda', '-', 1, '7271021902970002', 1, 'default.jpg', '', 'Moh Chaesar Budi Agung', 1),
(22, 'Yuliarti AS', '003', 1615777291, '10:01:31am', 'Monday', 'Pencurian', 'DN 562 AP', '2010', '5563ABGH', '7463DFGH', 'ABU ABU', 'Avanza', '2021-03-13', '08:00 WITA', 'Sabtu', 'Sekitaran Walikota', '-', 2, '7271021706980001', 1, 'default.jpg', '', 'Moh Chaesar Budi Agung', 1),
(23, 'herman', '004', 1615802783, '05:06:23pm', 'Monday', 'PENCURIAN', 'DN 3854 YG', '2007', 'MH1HB32127K241961', 'HB32E-1233024', 'HITAMMERAH', 'HONDA NF  SL', '2021-03-10', '17:30', 'Rabu', 'JlBali Koko Bakery', '87668', 1, '7202194209980001', 3, '0b4e429e17353af264a21c159af1fc24.jpg', 'fgyyt', 'Moh Chaesar', 0),
(24, 'WIRDAN', '005', 1615953059, '10:50:59am', 'Wednesday', 'PENCURIAN', 'DN 3854 YG', '2007', 'MH1HB32127K241961', 'HB32E-1233024', 'HITAMMERAH', 'HONDA NF  SL', '2009-12-12', '17:30', 'Sabtu', 'JlBali Koko Bakery', '87668', 1, '7202194209980007', 3, '2.jpg', 'RYYY', 'Moh Chaesar', 0),
(25, 'WIRDAN', '006', 1615953572, '10:59:32am', 'Wednesday', 'PENCURIAN', 'DN 3854 YG', '2007', 'MH1HB32127K241961', 'HB32E-1233024', 'HITAMMERAH', 'HONDA NF  SL', '2021-03-16', '17:30', 'Selasa', 'JlBali Koko Bakery', '87668', 1, '7202194209980004', 3, '21.jpg', 'SELESAI', 'Moh Chaesar', 1);

-- --------------------------------------------------------

--
-- Table structure for table `jenis_kendaraan`
--

CREATE TABLE `jenis_kendaraan` (
  `id_jeniskendaraan` int(11) NOT NULL,
  `jenis_kendaraan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `jenis_kendaraan`
--

INSERT INTO `jenis_kendaraan` (`id_jeniskendaraan`, `jenis_kendaraan`) VALUES
(1, 'Sepeda Motor'),
(2, 'Mobil Penumpang'),
(3, 'Mobil Bus'),
(4, 'Mobil Barang'),
(5, 'Kendaraan Khusus');

-- --------------------------------------------------------

--
-- Table structure for table `laporan`
--

CREATE TABLE `laporan` (
  `no_mesin` varchar(128) NOT NULL,
  `no_rangka` varchar(128) NOT NULL,
  `merek` varchar(128) NOT NULL,
  `warna` varchar(128) NOT NULL,
  `foto` varchar(128) NOT NULL,
  `tahun` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `laporan`
--

INSERT INTO `laporan` (`no_mesin`, `no_rangka`, `merek`, `warna`, `foto`, `tahun`) VALUES
('MS1122', 'MR3344', 'yamaha', 'abu-abu', 'pTbiX6k6NmBSWcWy4CDV.png', '2021-04-22'),
('MS121212', 'MR79869', 'yamaha', 'hitam', '2019120409193199367X7338.png', '2021-04-24'),
('MS12345', 'MR67788', 'Honda', 'merah', '584243412.jpg', '2021-04-14'),
('MS6798698', 'MR79869', 'yamaha', 'biru', '2020010716032844370Z88235.png', '2021-04-15');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `name` varchar(128) NOT NULL,
  `email` varchar(128) NOT NULL,
  `password` varchar(128) NOT NULL,
  `role_id` int(11) NOT NULL,
  `is_active` int(2) NOT NULL,
  `date_create` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `name`, `email`, `password`, `role_id`, `is_active`, `date_create`) VALUES
(13, 'rifaldi', 'rifaldiaway@gmail.com', '12345', 1, 1, 0),
(15, 'RifaldiAWay', 'mohrifaldiway@gmail.com', '$2y$10$tJcgAymj2mwzQ2hNaxR9oeJU5iwjjIQSp9/.ieD.BCK4Jj5Y9GUly', 1, 1, 1618910955),
(16, 'iqra', 'iniziqra@gmail.com', '$2y$10$W4Kr6yCTfITEUPrOKMPtIekwq6EWd66ZC1700Q1MyxhmUuu3hW5pq', 2, 1, 1618911131),
(17, 'andrilaridja', 'andrilaridja@yahoo.com', '$2y$10$RB75Q3cV0yzrJsRhdCwGzuuvESwYKCrsxjHtso/0BO2T4nfS8Wd/m', 1, 0, 1618911517),
(18, 'indralaridja', 'indralaridja@gmail.com', '$2y$10$XBKu8fp35UyBq.sMSG89qe3Aziy5QfLEKxbgKOYGTAOTNsH.zXOFq', 1, 1, 1619344412);

-- --------------------------------------------------------

--
-- Table structure for table `pelapor`
--

CREATE TABLE `pelapor` (
  `id` int(11) NOT NULL,
  `nomor_identitas` varchar(25) NOT NULL,
  `nama_pelapor` varchar(255) NOT NULL,
  `nomor_telepon` varchar(12) NOT NULL,
  `tempat_lahir` varchar(128) NOT NULL,
  `tanggal_lahir` date NOT NULL DEFAULT '2021-02-11',
  `jenis_kelamin` tinyint(1) NOT NULL,
  `pekerjaan` varchar(128) NOT NULL,
  `kewarganegaraan` varchar(10) NOT NULL,
  `alamat` varchar(256) NOT NULL,
  `foto_identitas` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pelapor`
--

INSERT INTO `pelapor` (`id`, `nomor_identitas`, `nama_pelapor`, `nomor_telepon`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `pekerjaan`, `kewarganegaraan`, `alamat`, `foto_identitas`) VALUES
(15, '7271021902970002', 'Laode Rahmat Putra Utama', '082255418830', 'Palu', '1997-02-19', 1, 'Mahasiswa', 'WNI', 'Jl. Jati No 38', 'person_5.jpg'),
(16, '7271021706980001', 'Moh Chaesar Budi Agung', '082292371825', 'Palu', '1998-06-17', 1, 'Mahasiswa', 'WNI', 'Jalan Sungai Sausu No 21 A', 'person_2.jpg'),
(19, '7202194209980004', 'SUPARDI NGARENG', '082190164339', 'LUWUK', '2021-03-17', 1, 'STAFF', 'WNI', 'Jl.Bali Apotik Sejahtera N0.27', '0b4e429e17353af264a21c159af1fc241.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(128) NOT NULL,
  `email` varchar(128) NOT NULL,
  `image` varchar(128) NOT NULL,
  `password` varchar(256) NOT NULL,
  `role_id` int(11) NOT NULL,
  `is_active` int(1) NOT NULL,
  `date_created` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `image`, `password`, `role_id`, `is_active`, `date_created`) VALUES
(13, 'LuluJesti', 'admin@gmail.com', 'person_1.jpg', '$2y$10$U7EthFYdSMXFIfq.c7HeteDBbb3UgfhNXtQbbK73V6Nr7hI6oquQS', 1, 1, 1608736383),
(14, 'Moh Chaesar', 'admin2@admin.com', 'person_4.jpg', '$2y$10$LELYYhbjhNVwfrtJjdpmguh3nFYROI/IYtAhuD6keo4/L.ipldD2m', 2, 1, 1611997632),
(15, 'RifaldiAWay', 'rifaldiaway@gmail.com', 'default.jpg', '$2y$10$GDe0Cc7QGimTwIT.lFFz7..CDjPlGXs3IKtSr.1KR6xvXCLqkIFny', 1, 1, 1618901072);

-- --------------------------------------------------------

--
-- Table structure for table `user_access`
--

CREATE TABLE `user_access` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_access`
--

INSERT INTO `user_access` (`id`, `role_id`, `menu_id`) VALUES
(1, 1, 1),
(3, 2, 2),
(8, 1, 2),
(13, 2, 5),
(15, 1, 6);

-- --------------------------------------------------------

--
-- Table structure for table `user_menu`
--

CREATE TABLE `user_menu` (
  `id` int(11) NOT NULL,
  `menu` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_menu`
--

INSERT INTO `user_menu` (`id`, `menu`) VALUES
(1, 'Admin'),
(2, 'User'),
(3, 'Menu'),
(5, 'Manage'),
(6, 'Laporan');

-- --------------------------------------------------------

--
-- Table structure for table `user_role`
--

CREATE TABLE `user_role` (
  `id` int(11) NOT NULL,
  `role` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_role`
--

INSERT INTO `user_role` (`id`, `role`) VALUES
(1, 'Administrator'),
(2, 'Member');

-- --------------------------------------------------------

--
-- Table structure for table `user_sub_menu`
--

CREATE TABLE `user_sub_menu` (
  `id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `title` varchar(128) NOT NULL,
  `url` varchar(128) NOT NULL,
  `icon` varchar(128) NOT NULL,
  `is_active` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_sub_menu`
--

INSERT INTO `user_sub_menu` (`id`, `menu_id`, `title`, `url`, `icon`, `is_active`) VALUES
(1, 1, 'Dashboard', 'admin', 'fas fa-fw fa-tachometer-alt', 1),
(2, 2, 'My Profile', 'user', 'fas fa-fw fa-user', 1),
(3, 2, 'Edit Profile', 'user/edit', 'fas fa-fw fa-user-edit', 1),
(4, 3, 'Menu Management', 'menu', 'fas fa-fw fa-folder', 1),
(5, 3, 'Submenu Management', 'menu/submenu', 'fas fa-fw fa-folder-open', 1),
(7, 1, 'Role', 'admin/role', 'fas fa-fw fa-user-tie', 1),
(8, 2, 'Change Password', 'user/changepassword', 'fas fa-fw fa-key', 1),
(9, 5, 'Data Pelapor', 'manage/datapelapor', 'fas fa-fw fa-users', 1),
(10, 5, 'Data Insiden', 'manage/datainsiden', 'fas fa-fw fa-database', 1),
(11, 1, 'User Management', 'admin/usermanagement', 'fas fa-fw fa-users', 1),
(12, 6, 'Statistik Insiden', 'laporan/insiden', 'fas fa-fw fa-file', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `insiden`
--
ALTER TABLE `insiden`
  ADD PRIMARY KEY (`id_insiden`),
  ADD KEY `jenis_kendaraan` (`id_jeniskendaraan`),
  ADD KEY `pelapor` (`pelapor`);

--
-- Indexes for table `jenis_kendaraan`
--
ALTER TABLE `jenis_kendaraan`
  ADD PRIMARY KEY (`id_jeniskendaraan`);

--
-- Indexes for table `laporan`
--
ALTER TABLE `laporan`
  ADD PRIMARY KEY (`no_mesin`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pelapor`
--
ALTER TABLE `pelapor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_access`
--
ALTER TABLE `user_access`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_menu`
--
ALTER TABLE `user_menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_role`
--
ALTER TABLE `user_role`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_sub_menu`
--
ALTER TABLE `user_sub_menu`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `insiden`
--
ALTER TABLE `insiden`
  MODIFY `id_insiden` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `jenis_kendaraan`
--
ALTER TABLE `jenis_kendaraan`
  MODIFY `id_jeniskendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pelapor`
--
ALTER TABLE `pelapor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user_access`
--
ALTER TABLE `user_access`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user_menu`
--
ALTER TABLE `user_menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_role`
--
ALTER TABLE `user_role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_sub_menu`
--
ALTER TABLE `user_sub_menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `insiden`
--
ALTER TABLE `insiden`
  ADD CONSTRAINT `jenis_kendaraan` FOREIGN KEY (`id_jeniskendaraan`) REFERENCES `jenis_kendaraan` (`id_jeniskendaraan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
