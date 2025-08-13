-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 26, 2025 at 02:04 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ta_andrianto`
--

-- --------------------------------------------------------

--
-- Table structure for table `profil`
--

CREATE TABLE `profil` (
  `foto` varchar(50) NOT NULL,
  `nip` int(11) NOT NULL,
  `nama` varchar(25) NOT NULL,
  `tempatlahir` varchar(20) NOT NULL,
  `tanggallahir` date NOT NULL,
  `jeniskelamin` varchar(15) NOT NULL,
  `jabatan` varchar(15) NOT NULL,
  `alamatrumah` varchar(50) NOT NULL,
  `kota` varchar(20) NOT NULL,
  `provinsi` varchar(20) NOT NULL,
  `nohp` varchar(12) NOT NULL,
  `email` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil`
--

INSERT INTO `profil` (`foto`, `nip`, `nama`, `tempatlahir`, `tanggallahir`, `jeniskelamin`, `jabatan`, `alamatrumah`, `kota`, `provinsi`, `nohp`, `email`) VALUES
('680afbf1555df.png', 123455, 'Andrianto', 'Cirebon', '1998-06-09', 'Laki-Laki', 'Kepala Sekolah', 'Jl. Beruang Galak 03', 'Jakarta', 'DKI', '089237678649', 'andriantoann@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `tb_buktispp`
--

CREATE TABLE `tb_buktispp` (
  `id_buktispp` int(7) NOT NULL,
  `id_pembayaranspp` int(7) NOT NULL,
  `id_walisiswa` int(7) NOT NULL,
  `nm_walisiswa` varchar(20) NOT NULL,
  `nm_siswa` varchar(20) NOT NULL,
  `kelas` varchar(5) NOT NULL,
  `tanggal_bayarspp` date NOT NULL,
  `jumlah_bayarspp` double NOT NULL,
  `metode_bayarspp` varchar(15) NOT NULL,
  `bukti_bayarspp` varchar(15) NOT NULL,
  `statusspp` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_buktiug`
--

CREATE TABLE `tb_buktiug` (
  `id_buktiug` int(7) NOT NULL,
  `id_pembayaranug` int(7) NOT NULL,
  `id_walisiswa` int(7) NOT NULL,
  `nm_walisiswa` varchar(20) NOT NULL,
  `nm_siswa` varchar(20) NOT NULL,
  `tanggal_bayarpug` date NOT NULL,
  `jumlah_bayarpug` double NOT NULL,
  `metode_bayarpug` varchar(15) NOT NULL,
  `bukti_bayarpug` varchar(15) NOT NULL,
  `statuspug` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_buktiug`
--

INSERT INTO `tb_buktiug` (`id_buktiug`, `id_pembayaranug`, `id_walisiswa`, `nm_walisiswa`, `nm_siswa`, `tanggal_bayarpug`, `jumlah_bayarpug`, `metode_bayarpug`, `bukti_bayarpug`, `statuspug`) VALUES
(123, 111, 112, 'Joko', 'Dani', '2025-04-08', 500000, 'Transfer', '', ''),
(7162, 213, 131, 'Joko', 'Dani', '2025-04-01', 500000, 'Transfer', '', 'valid'),
(2121, 123, 133, 'Ahmad', 'Suri', '2025-04-15', 1000000, 'Cash', '', 'valid');

-- --------------------------------------------------------

--
-- Table structure for table `tb_informasipembayaran`
--

CREATE TABLE `tb_informasipembayaran` (
  `id_informasi` int(7) NOT NULL,
  `id_walisiswa` int(7) NOT NULL,
  `judul_informasi` varchar(30) NOT NULL,
  `nm_pembuat` varchar(20) NOT NULL,
  `isi_informasi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_laporan`
--

CREATE TABLE `tb_laporan` (
  `id_laporan` int(7) NOT NULL,
  `id_pembayaranug` int(7) NOT NULL,
  `id_pembayaranspp` int(7) NOT NULL,
  `tanggal_transaksi` date NOT NULL,
  `deskripsi` text NOT NULL,
  `debit` double NOT NULL,
  `kredit` double NOT NULL,
  `saldo` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_pembayaranspp`
--

CREATE TABLE `tb_pembayaranspp` (
  `id_pembayaranspp` int(7) NOT NULL,
  `id_buktispp` int(7) NOT NULL,
  `id_walisiswa` int(7) NOT NULL,
  `nm_walisiswa` varchar(20) NOT NULL,
  `nm_siswa` varchar(20) NOT NULL,
  `kelas` varchar(3) NOT NULL,
  `tanggal_bayarspp` date NOT NULL,
  `jumlah_bayarspp` double NOT NULL,
  `metode_bayarspp` varchar(15) NOT NULL,
  `bukti_bayarspp` varchar(15) NOT NULL,
  `statusspp` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_pembayaranug`
--

CREATE TABLE `tb_pembayaranug` (
  `id_pembayaranug` int(7) NOT NULL,
  `id_buktiug` int(7) NOT NULL,
  `id_walisiswa` int(7) NOT NULL,
  `nm_walisiswa` varchar(20) NOT NULL,
  `nm_siswa` varchar(20) NOT NULL,
  `tanggal_bayarug` date NOT NULL,
  `jumlah_bayarug` double NOT NULL,
  `metode_bayarug` varchar(15) NOT NULL,
  `bukti_bayarpug` varchar(15) NOT NULL,
  `statusug` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_walisiswa`
--

CREATE TABLE `tb_walisiswa` (
  `id_walisiswa` int(7) NOT NULL,
  `nama` varchar(20) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` varchar(10) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `nohp` varchar(13) NOT NULL,
  `pekerjaan` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `level` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `nama`, `level`) VALUES
(1, 'bendahara', '12345', 'Admin_1', 1),
(2, 'walisiswa', '12345', 'wali1', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `profil`
--
ALTER TABLE `profil`
  ADD PRIMARY KEY (`nip`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `profil`
--
ALTER TABLE `profil`
  MODIFY `nip` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123456;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
