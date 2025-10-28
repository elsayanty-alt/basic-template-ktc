-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 26 Mar 2025 pada 12.46
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `elsa`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `nip` varchar(20) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `unit_kerja` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`id`, `nama`, `nip`, `jabatan`, `unit_kerja`) VALUES
(8, 'Habel Nitalessy, S.Tr.Stat.', '6378704998', 'Administrator', 'BPS Tomohon'),
(9, 'Farhan, S.Tr.Stat.', '5129294856', 'Programmer', 'BPS Bitung'),
(10, 'Arista Roza Belawan, SST', '7258288254', 'Programmer', 'BPS Minahasa'),
(11, 'Ni Putu Beliana Puspita Sari, S.Tr.Stat.', '4375879218', 'Programmer', 'BPS Kota Manado'),
(12, 'Vini Cristin, S.Tr.Stat.', '3482581903', 'Petugas Lapangan', 'BPS Bitung'),
(13, 'Defi Astuti Anggraeni, S.Tr.Stat.', '6484794754', 'Administrator', 'BPS Bitung'),
(14, 'Marthedy Mormin Tenggehi S.Si, M.Si.', '8320274094', 'Analis Data', 'BPS Tomohon'),
(15, 'Maskhur Solikhudin, S.Tr.Stat.', '7273085836', 'Analis Data', 'BPS Tomohon'),
(16, 'Natalia Ondang, S.Si', '8746296176', 'Petugas Lapangan', 'BPS Kota Manado'),
(17, 'Rahadita Nur Haida, S.Tr.Stat.', '4276336159', 'Statistisi', 'BPS Bitung'),
(18, 'Anis Karimah, S.Tr.Stat.', '5400937930', 'Analis Data', 'BPS Tomohon'),
(19, 'Santi Hayuning Putri S.Tr.Stat.', '1509899975', 'Petugas Lapangan', 'BPS Provinsi Sulut'),
(20, 'Munawir Kobis, SST', '2678128399', 'Analis Data', 'BPS Bitung'),
(21, 'Gaberiel, S.Tr.Stat.', '7589462367', 'Administrator', 'BPS Tomohon'),
(22, 'Weny Fitrah Anwari, S.Tr.Stat.', '8947926731', 'Statistisi', 'BPS Minahasa'),
(23, 'Fadila Ahmad, S.Tr.Stat.', '5174267591', 'Petugas Lapangan', 'BPS Provinsi Sulut'),
(24, 'Vonny Joice Lalujan, SE', '2983483275', 'Analis Data', 'BPS Kota Manado'),
(25, 'Elrini Diane Wuisan, S.E.', '8357289361', 'Administrator', 'BPS Bitung'),
(26, 'Deyvi Stella Rumangkang, S.E.', '2734593820', 'Programmer', 'BPS Bitung'),
(27, 'Sastadeferah Risab, S.Si', '6348794236', 'Analis Data', 'BPS Tomohon'),
(28, 'Julianti Hartanto', '2758623910', 'Statistisi', 'BPS Provinsi Sulut'),
(29, 'Nikmah', '9027461354', 'Petugas Lapangan', 'BPS Tomohon'),
(30, 'Ricky, A.Md', '6812947503', 'Administrator', 'BPS Kota Manado'),
(31, 'Rikky Marco Williem Jotam Rugian', '3548790265', 'Analis Data', 'BPS Minahasa'),
(32, 'Yanti Jane Ivonne Kaeng, S.Mn.', '4927638420', 'Statistisi', 'BPS Kota Manado'),
(33, 'Vivi Novita Sumampouw, SE', '6382748291', 'Programmer', 'BPS Tomohon'),
(34, 'Lazia Outenty Bimbangnaung', '1257839648', 'Petugas Lapangan', 'BPS Bitung'),
(35, 'Kennedy Umadji', '8359201462', 'Statistisi', 'BPS Provinsi Sulut'),
(36, 'Frisca Ully Hapsari Saragih, SST', '5382794631', 'Petugas Lapangan', 'BPS Tomohon'),
(37, 'Olivia Widyawaty Sahambangung', '7283940571', 'Administrator', 'BPS Minahasa'),
(38, 'Daniel Salu', '4092847516', 'Programmer', 'BPS Bitung');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kriteria`
--

CREATE TABLE `kriteria` (
  `id` int(11) NOT NULL,
  `nama_kriteria` varchar(100) DEFAULT NULL,
  `bobot` float DEFAULT NULL,
  `tipe` enum('benefit','cost') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kriteria`
--

INSERT INTO `kriteria` (`id`, `nama_kriteria`, `bobot`, `tipe`) VALUES
(13, 'CKP (50%)', 0.5, 'benefit'),
(14, 'BerAKHLAK (50%)', 0.5, 'benefit');

-- --------------------------------------------------------

--
-- Struktur dari tabel `nilai`
--

CREATE TABLE `nilai` (
  `id` int(11) NOT NULL,
  `id_karyawan` int(11) DEFAULT NULL,
  `id_kriteria` int(11) DEFAULT NULL,
  `nilai` decimal(10,4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `nilai`
--

INSERT INTO `nilai` (`id`, `id_karyawan`, `id_kriteria`, `nilai`) VALUES
(44, 8, 13, 0.9970),
(45, 8, 14, 0.8543),
(46, 9, 13, 0.9970),
(47, 9, 14, 0.8505),
(48, 10, 13, 0.9970),
(49, 10, 14, 0.8462),
(50, 11, 13, 0.9970),
(51, 11, 14, 0.8410),
(52, 12, 13, 0.9970),
(53, 12, 14, 0.8410),
(54, 13, 13, 0.9970),
(55, 13, 14, 0.8391),
(56, 14, 13, 0.9970),
(57, 14, 14, 0.8376),
(58, 15, 13, 0.9910),
(59, 15, 14, 0.8419),
(60, 16, 13, 0.9970),
(61, 16, 14, 0.8348),
(62, 17, 13, 0.9950),
(63, 17, 14, 0.8362),
(64, 18, 13, 0.9970),
(65, 18, 14, 0.8333),
(66, 19, 13, 0.9970),
(67, 19, 14, 0.8329),
(68, 20, 13, 0.9970),
(69, 20, 14, 0.8324),
(70, 21, 13, 0.9950),
(71, 21, 14, 0.8314),
(72, 22, 13, 0.9950),
(73, 22, 14, 0.8300),
(74, 23, 13, 0.9970),
(75, 23, 14, 0.8276),
(76, 24, 13, 0.9970),
(77, 24, 14, 0.8262),
(78, 25, 13, 0.9930),
(79, 25, 14, 0.8295),
(80, 26, 13, 0.9970),
(81, 26, 14, 0.8238),
(82, 27, 13, 0.9890),
(83, 27, 14, 0.8314),
(84, 28, 13, 0.9870),
(85, 28, 14, 0.8333),
(86, 29, 13, 0.9970),
(87, 29, 14, 0.8229),
(88, 30, 13, 0.9930),
(89, 30, 14, 0.8262),
(90, 31, 13, 0.9970),
(91, 31, 14, 0.8200),
(92, 32, 13, 0.9870),
(93, 32, 14, 0.8300),
(94, 33, 13, 0.9890),
(95, 33, 14, 0.8248),
(96, 34, 13, 0.9870),
(97, 34, 14, 0.8243),
(98, 35, 13, 0.9910),
(99, 35, 14, 0.8167),
(100, 36, 13, 0.9830),
(101, 36, 14, 0.8186),
(102, 37, 13, 0.9950),
(103, 37, 14, 0.8057),
(104, 38, 13, 0.9830),
(105, 38, 14, 0.8157);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','penilai') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'onal', '$2y$10$ZzSUjE7utHwnG.x5s8/Lh./iDs/do0Vip.QZqHSTxU1DaYvb8kBrS', 'admin'),
(2, 'anjas', '$2y$10$0DQ6lzkIUFtJnsD3cY2oy.dtpZutDcxmX5BAlZo4mi17JqCUhALJy', 'penilai'),
(3, 'ab', '$2y$10$D6t/dqiVwm4mMBDIWeDhuOwYUrzH0ZqtVcfGdT5.N2xf14ILdCYEa', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_karyawan` (`id_karyawan`),
  ADD KEY `id_kriteria` (`id_kriteria`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=106;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `nilai`
--
ALTER TABLE `nilai`
  ADD CONSTRAINT `nilai_ibfk_1` FOREIGN KEY (`id_karyawan`) REFERENCES `karyawan` (`id`),
  ADD CONSTRAINT `nilai_ibfk_2` FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
