-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Bulan Mei 2026 pada 13.18
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pengaduan_masyarakat`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `isi_laporan` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('pending','proses','selesai') DEFAULT 'pending',
  `petugas_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaduan`
--

INSERT INTO `pengaduan` (`id`, `user_id`, `judul`, `alamat`, `isi_laporan`, `foto`, `status`, `petugas_id`, `created_at`) VALUES
(1, 2, 'Jalan Rusak Parah', 'Jl. Merdeka No. 12, RT 03/RW 01, Kec. Sukamaju', 'Jalanan berlubang besar sering mengakibatkan kecelakaan sepeda motor di malam hari.', NULL, 'pending', NULL, '2026-05-20 01:00:00'),
(2, 3, 'Lampu Jalan Padam', 'Jembatan Layang Kuning, Blok B', 'Sudah 3 minggu lampu merkuri di jembatan layang padam total, area menjadi rawan pembegalan.', NULL, 'proses', 10, '2026-05-21 02:30:00'),
(3, 4, 'Penumpukan Sampah Liar', 'Samping Pasar Pagi, Jl. Kenanga', 'Warga membuang sampah sembarangan di bahu jalan hingga menimbulkan bau busuk menyengat.', NULL, 'selesai', 10, '2026-05-22 03:15:00'),
(4, 5, 'Saluran Air Tersumbat', 'Perumahan Griya Indah, Blok C5', 'Setiap hujan deras selama 30 menit, komplek langsung banjir akibat selokan mampet total.', NULL, 'pending', NULL, '2026-05-23 07:00:00'),
(5, 2, 'Pohon Tumbang Menghalangi Jalan', 'Jl. Ahmad Yani KM 4 (Depan Bank)', 'Pohon peneduh tumbang akibat angin kencang siang tadi, lalu lintas macet total.', NULL, 'selesai', 11, '2026-05-24 08:45:00'),
(6, 7, 'Pipa Air PDAM Bocor', 'Depan Gang Kelinci Raya', 'Air bersih keluar terus-menerus dari dalam aspal yang retak, merusak struktur jalan.', NULL, 'proses', 11, '2026-05-25 00:10:00'),
(7, 8, 'Fasilitas Taman Rusak', 'Taman Ramah Anak Taman Sari', 'Ayunan anak dan bangku taman banyak yang patah serta berkarat tajam, membahayakan anak-anak.', NULL, 'pending', NULL, '2026-05-26 04:20:00'),
(8, 9, 'Pedagang Kaki Lima Menutup Trotoar', 'Jl. Jendral Sudirman (Depan Stasiun)', 'Pejalan kaki terpaksa turun ke badan jalan karena seluruh area trotoar dipakai berjualan permanen.', NULL, 'proses', 10, '2026-05-27 09:00:00'),
(9, 3, 'Kabel Listrik Menjuntai Rendah', 'RT 05 / RW 09, Kampung Baru', 'Kabel tegangan tinggi melorot hampir menyentuh atap mobil warga, sangat berbahaya jika hujan.', NULL, 'pending', NULL, '2026-05-28 06:40:00'),
(10, 4, 'Aktivitas Galian Liar', 'Kawasan Perbukitan Hijau, Sektor 4', 'Truk tanah keluar masuk tanpa izin lingkungan, merusak kualitas udara akibat debu tebal.', NULL, 'selesai', 1, '2026-05-29 03:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas','masyarakat') DEFAULT 'masyarakat',
  `is_blocked` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `is_blocked`, `created_at`) VALUES
(1, 'Admin Rawrrr', 'admin@mail.com', '$2y$10$6dQQHoNuaEWr5gRsmysg9eYuiEqiC7oYK7yH5xBvKmNZ4Rft6i7Xy', 'admin', 0, '2026-05-30 10:49:06'),
(2, 'Ahmad Subarjo', 'ahmad@gmail.com', '$2y$10$E2upv7vQJpW1S6lS1X1gIuS7OaX/kP1w896S2Y0eN5pG7v1u8p5DG', 'masyarakat', 0, '2026-05-30 10:52:07'),
(3, 'Siti Aminah', 'siti@gmail.com', '$2y$10$E2upv7vQJpW1S6lS1X1gIuS7OaX/kP1w896S2Y0eN5pG7v1u8p5DG', 'masyarakat', 0, '2026-05-30 10:52:07'),
(4, 'Budi Setiawan', 'budi@gmail.com', '$2y$10$E2upv7vQJpW1S6lS1X1gIuS7OaX/kP1w896S2Y0eN5pG7v1u8p5DG', 'masyarakat', 0, '2026-05-30 10:52:07'),
(5, 'Dewi Lestari', 'dewi@gmail.com', '$2y$10$E2upv7vQJpW1S6lS1X1gIuS7OaX/kP1w896S2Y0eN5pG7v1u8p5DG', 'masyarakat', 0, '2026-05-30 10:52:07'),
(6, 'Rian Hidayat', 'rian@gmail.com', '$2y$10$E2upv7vQJpW1S6lS1X1gIuS7OaX/kP1w896S2Y0eN5pG7v1u8p5DG', 'masyarakat', 1, '2026-05-30 10:52:07'),
(7, 'Eka Putri', 'eka@gmail.com', '$2y$10$E2upv7vQJpW1S6lS1X1gIuS7OaX/kP1w896S2Y0eN5pG7v1u8p5DG', 'masyarakat', 0, '2026-05-30 10:52:07'),
(8, 'Rizky Pratama', 'rizky@gmail.com', '$2y$10$E2upv7vQJpW1S6lS1X1gIuS7OaX/kP1w896S2Y0eN5pG7v1u8p5DG', 'masyarakat', 0, '2026-05-30 10:52:07'),
(9, 'Diana Rahmawati', 'diana@gmail.com', '$2y$10$E2upv7vQJpW1S6lS1X1gIuS7OaX/kP1w896S2Y0eN5pG7v1u8p5DG', 'masyarakat', 0, '2026-05-30 10:52:07'),
(10, 'Hendra Wijaya', 'hendra@petugas.com', '$2y$10$E2upv7vQJpW1S6lS1X1gIuS7OaX/kP1w896S2Y0eN5pG7v1u8p5DG', 'petugas', 0, '2026-05-30 10:52:07'),
(11, 'Gita Permata', 'gita@petugas.com', '$2y$10$E2upv7vQJpW1S6lS1X1gIuS7OaX/kP1w896S2Y0eN5pG7v1u8p5DG', 'petugas', 0, '2026-05-30 10:52:07'),
(17, 'Rahmad Bagus Setiawan', 'petugas@gmail.com', '$2y$10$txCfra6R6bXB684TJ.RBVOhhuGFbmt.wuBz1gtPBOe1nr48AT.wgC', 'petugas', 0, '2026-05-30 11:03:49'),
(22, 'Rahmad Bagus Setiawan', 'bukanbowo123@gmail.com', '$2y$10$9SGDFgzF398SYFETTn6uvuj2MX.cd99E8Z4DwytVQVPcuf9Drh8iW', 'masyarakat', 0, '2026-05-30 11:16:16');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `petugas_id` (`petugas_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD CONSTRAINT `pengaduan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengaduan_ibfk_2` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
