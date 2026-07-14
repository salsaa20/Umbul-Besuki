-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Jul 2026 pada 10.48
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `umbul_besuki`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `link` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `artikel`
--

INSERT INTO `artikel` (`id`, `judul`, `link`, `created_at`) VALUES
(1, 'Ayo Piknik', 'https://share.google/GaBDgSgfzifs5WKpd', '2026-06-16 11:26:41'),
(2, 'Umbul Besuki : Pesona Alam Klaten yang Menyegarkan', 'https://share.google/n8Jj8h8apG6KI23I9', '2026-06-16 11:35:33'),
(3, 'Atraksi Umbul Besuki', 'https://share.google/hcepIWLyUoXYqiiOU', '2026-06-16 11:36:16'),
(4, 'Destinasi Wisata', 'https://share.google/DrB1i8q06uenqA6zH', '2026-06-16 11:37:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tiket_id` int(11) NOT NULL,
  `qty` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `bukti` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Menunggu Verifikasi',
  `tanggal_kunjungan` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `booking`
--

INSERT INTO `booking` (`id`, `user_id`, `tiket_id`, `qty`, `total`, `bukti`, `status`, `tanggal_kunjungan`) VALUES
(15, 8, 4, 1, 10000, '6228776016541323596.jpg', 'Menunggu Verifikasi', '2026-07-08'),
(16, 8, 5, 1, 40000, 'ERD.drawio (2).png', 'Menunggu Verifikasi', '2026-07-14');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `nama_gambar` varchar(100) DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `galeri`
--

INSERT INTO `galeri` (`id`, `nama_gambar`, `file`) VALUES
(1, NULL, 'g.png'),
(2, NULL, 's.png'),
(3, NULL, 'o.png'),
(4, NULL, '6118583150184175137.jpg'),
(5, NULL, 'snaptik_7636793282768473364_9_v2.jpeg'),
(6, NULL, 'snaptik_7636793282768473364_8_v2.jpeg'),
(7, NULL, 'snaptik_7636793282768473364_7_v2.jpeg'),
(8, NULL, 'snaptik_7636793282768473364_6_v2.jpeg'),
(9, NULL, 'snaptik_7636793282768473364_5_v2.jpeg'),
(10, NULL, 'snaptik_7636793282768473364_4_v2.jpeg'),
(11, NULL, 'snaptik_7636793282768473364_3_v2.jpeg'),
(12, NULL, 'snaptik_7636793282768473364_2_v2.jpeg'),
(13, NULL, 'snaptik_7636793282768473364_1_v2.jpeg'),
(14, NULL, 'snaptik_7636793282768473364_0_v2.jpeg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tiket`
--

CREATE TABLE `tiket` (
  `id` int(11) NOT NULL,
  `nama_tiket` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tiket`
--

INSERT INTO `tiket` (`id`, `nama_tiket`, `harga`, `deskripsi`, `gambar`) VALUES
(4, 'Kolam Renang', 10000, 'Berenang atau berendam di tiga kolam alami dengan kedalaman bervariasi (0,8-1,7 meter), di mana air mineralnya memberikan sensasi terapi kulit alami—banyak pengunjung merasakan kulit lebih halus setelah berendam. Untuk petualangan ringan, coba snorkeling sederhana, visibilitas air hingga 100% memungkinkan melihat ikan kecil dan batu dasar tanpa alat mahal.', 'umbul1.jpg'),
(5, 'Camping', 40000, '1 Tiket 1 Orang, Paket 1 malam 1 hari, Tiket masuk, Free Berenang, Perlengkapan (Toilet, listrik, gazebo / pendopo, sound system), tadabur alam', 's.png'),
(6, 'Outbound Kids', 85000, '1 Tiket 1 Orang, Welcome Drink, Trainer, Games & Ice Breaking, Snack dan Makan 1x, Perlengkapan Outbound, Soft File Dokumentasi (Opsional)', '6118583150184175137.jpg'),
(7, 'Outbound Dewasa', 100000, '1 Tiket 1 Orang, Welcome Drink, Trainer, Fun Games (Kompetisi, Ketangkasan, Motorik), Snack dan Makan 1x, Perlengkapan Fun Game, Soft File Dokumentasi (Opsional)', '6118583150184175137.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(8, 'ima', 'ima2026@gmail.com', '$2y$10$lzVTwOSZ95xrzcZ2ZQQ2peQa3OtWtlJBncV7/EmONSr1wweUYfZVm');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_booking_user` (`user_id`),
  ADD KEY `fk_booking_tiket` (`tiket_id`);

--
-- Indeks untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tiket`
--
ALTER TABLE `tiket`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `tiket`
--
ALTER TABLE `tiket`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `fk_booking_tiket` FOREIGN KEY (`tiket_id`) REFERENCES `tiket` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_booking_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
