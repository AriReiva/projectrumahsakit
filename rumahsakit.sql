-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Sep 2025 pada 02.38
-- Versi server: 10.4.28-MariaDB
-- Versi PHP: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rumahsakit`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokters`
--

CREATE TABLE `dokters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `idDokter` char(255) NOT NULL,
  `namaDokter` text NOT NULL,
  `tanggalLahir` date NOT NULL,
  `spesialisasi` text NOT NULL,
  `lokasiPraktik` text NOT NULL,
  `jamPraktik` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `ruangan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `dokters`
--

INSERT INTO `dokters` (`id`, `idDokter`, `namaDokter`, `tanggalLahir`, `spesialisasi`, `lokasiPraktik`, `jamPraktik`, `created_at`, `updated_at`, `ruangan_id`, `user_id`) VALUES
(7, '987658', 'Radit', '2007-12-12', 'Poli Penyakit Dalam', 'Munjul', '00:30', '2025-08-19 21:39:07', '2025-08-28 18:13:33', 6, 7),
(10, '90909090', 'Ari Reivansyah', '2025-12-31', 'Poli Umum', 'Jatiwaringin', '12:59', '2025-08-20 00:12:05', '2025-08-28 18:13:46', 6, 6),
(11, '12345678', 'Arii', '2025-12-31', 'Poli Gigi', 'Jatiwaringin', '12:59', '2025-08-20 00:25:10', '2025-08-21 17:42:21', 8, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kunjungan`
--

CREATE TABLE `kunjungan` (
  `id` int(11) NOT NULL,
  `pasien_id` int(11) NOT NULL,
  `keluhan` text DEFAULT NULL,
  `penyakit` varchar(200) DEFAULT NULL,
  `request_tanggal` date DEFAULT NULL,
  `status` enum('pending','diterima','dibatalkan','selesai','dirawat','rawat_inap','rawat_jalan') DEFAULT 'pending',
  `dokter_id` int(11) DEFAULT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `tanggal_keluar` date DEFAULT NULL,
  `ruangan_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kunjungan`
--

INSERT INTO `kunjungan` (`id`, `pasien_id`, `keluhan`, `penyakit`, `request_tanggal`, `status`, `dokter_id`, `tanggal_masuk`, `tanggal_keluar`, `ruangan_id`, `created_at`, `updated_at`) VALUES
(1, 9, 'Sakit Gigi\r\n', 'Poli Gigi', '2025-08-29', 'selesai', 11, '2025-08-27', '2025-08-27', 8, '2025-08-26 21:42:00', '2025-08-28 13:29:33'),
(2, 9, 'Sakit Gigi', 'Poli Gigi', '2025-08-27', 'selesai', 11, '2025-08-27', '2025-08-29', 6, '2025-08-27 02:17:46', '2025-08-28 19:06:27'),
(3, 14, 'Pala Pusing,Batuk,Pilik', 'Poli Umum', '2025-08-29', 'selesai', 10, '2025-08-29', '2025-08-29', 8, '2025-08-28 19:10:27', '2025-08-28 19:12:56'),
(4, 9, 'mual', 'Poli Umum', '2025-09-02', 'selesai', 10, '2025-09-02', '2025-09-02', 6, '2025-09-01 18:14:06', '2025-09-01 18:22:24'),
(5, 9, 'sakitt gigi', 'Poli Gigi', '2025-09-02', 'selesai', 11, '2025-09-02', '2025-09-02', 6, '2025-09-01 23:45:14', '2025-09-03 00:20:26'),
(7, 9, 'Sakit Gigi', 'Poli Gigi', '2025-09-03', 'selesai', 11, '2025-09-03', '2025-09-03', 8, '2025-09-02 16:44:05', '2025-09-02 17:14:26'),
(8, 9, 'Sakit Gigi', 'Poli Gigi', '2025-09-03', 'selesai', 11, '2025-09-03', '2025-09-03', 8, '2025-09-02 17:15:36', '2025-09-03 00:25:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_08_013318_create_dokters_table', 1),
(5, '2025_08_06_064703_create_otp_codes_table', 2),
(6, '2025_08_20_061021_create_ruangan_table', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pasiens`
--

CREATE TABLE `pasiens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `namaPasien` varchar(255) NOT NULL,
  `tanggalLahir` date NOT NULL,
  `jenisKelamin` enum('L','P') NOT NULL,
  `alamat` text NOT NULL,
  `kota` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pasiens`
--

INSERT INTO `pasiens` (`id`, `namaPasien`, `tanggalLahir`, `jenisKelamin`, `alamat`, `kota`, `created_at`, `updated_at`, `user_id`) VALUES
(9, 'Ari Reivansyah', '1990-12-01', 'L', 'hhuhuhu', 'huhuhu', '2025-08-21 19:37:09', '2025-08-21 19:37:23', 1),
(13, 'Ahmad Akmal', '2010-08-28', 'P', 'ciracas', 'JAKTIM', '2025-08-28 06:08:39', '2025-08-28 18:17:50', 5),
(14, 'Zaky Mubarok', '2025-08-29', 'P', 'ciracas', NULL, '2025-08-28 18:38:34', '2025-08-28 18:38:34', 8);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemeriksaan`
--

CREATE TABLE `pemeriksaan` (
  `id` int(11) UNSIGNED NOT NULL,
  `kunjungan_id` int(11) UNSIGNED NOT NULL,
  `dokter_id` int(11) UNSIGNED NOT NULL,
  `diagnosa` text NOT NULL,
  `tindakan` text NOT NULL,
  `obat` varchar(255) DEFAULT NULL,
  `dosis` varchar(255) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pemeriksaan`
--

INSERT INTO `pemeriksaan` (`id`, `kunjungan_id`, `dokter_id`, `diagnosa`, `tindakan`, `obat`, `dosis`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, 11, 'NKNnjnk', 'mkmkmkm', 'PIL', '90', 'NJNJNJ', '2025-08-27 00:05:41', '2025-08-27 00:05:41'),
(4, 2, 11, 'Gigi Berlubang', 'Penambalan Gigi', 'Pereda Nyeri', '3/Hari', 'Pagi dan Malam', '2025-08-28 19:03:11', '2025-08-28 19:06:01'),
(5, 3, 10, 'Demam biasa', 'Istirahat Yang cukup aja', 'Batuk, Pilek', '3/Hari', 'Pagi Siang dan Malem setelah makan', '2025-08-28 19:12:44', '2025-08-28 19:12:44'),
(6, 4, 10, 'BANGG', 'NJNJNJNJN', 'Bingung', '3/hari', 'Pagi Malam Siang', '2025-09-01 18:19:42', '2025-09-01 18:19:42'),
(7, 5, 11, 'Gigi Bolong', 'Tambal', 'Pereda Nyeri', '3/Hari', 'Pagi,Siang,Malem', '2025-09-01 23:50:46', '2025-09-01 23:50:46'),
(8, 7, 11, 'Gigi Bolong', 'Tambal', 'Pereda Nyeri', '3/hari', 'Pagi Siang Malam', '2025-09-02 16:45:56', '2025-09-02 16:45:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ruangan`
--

CREATE TABLE `ruangan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kodeRuangan` varchar(255) NOT NULL,
  `namaRuangan` varchar(255) NOT NULL,
  `dayaTampung` int(11) NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ruangan`
--

INSERT INTO `ruangan` (`id`, `kodeRuangan`, `namaRuangan`, `dayaTampung`, `lokasi`, `created_at`, `updated_at`) VALUES
(6, '12348', 'Bungalow', 10, 'Jatiwaringin', '2025-08-20 00:35:37', '2025-09-02 17:23:43'),
(8, '12344', 'Melati', 10, 'Jatiwaringin', '2025-08-21 17:42:03', '2025-09-02 17:02:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('fWeYXQnvbQs93Hd1yO1dkvn9LQR5Wwopw0iUq0Ts', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiMG1DdmNaOTdRRGxWMEJFTnh2UzEyblZscjc5ZUlCQ1RnNmtUTFBRYiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9maWxlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1756804325),
('lGMVP3K8RTKGvAt5lVzVCzxmbrw8POR8jDcK4nqp', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiNkZYTUh6Rlg2SmQ3QzVrV3lReFpQdEZ6ZkpndmN4VVdZdVVDT3ZQVyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1756856558),
('Qqvhrf1zsYg6zef43ZGb655B3gOHFPnxHDWznMu1', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoibVVDRHB4TGZ6WEVxMFc3VkxOS3FFeEdEUlJnbmszZXZ6a1B0QUxRVSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rdW5qdW5nYW4iO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozO30=', 1756859116);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('user','operator','dokter') DEFAULT NULL,
  `foto` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `foto`) VALUES
(1, 'Ari Reivansyah', 'rrardi013@gmail.com', NULL, '$2y$12$IVnFO5clmgtHx6GnXT3OBeHeRaOoonrRJ9wD/2CDveMBw.8B0.GrK', NULL, '2025-08-12 23:10:51', '2025-08-19 23:28:10', 'user', '554798ab080460e56dff022914ab1668.jpg'),
(2, 'Reivan', 'rrardi0303@gmail.com', NULL, '$2y$12$uo.F.LK3EUvJuO7svcOEA.ZbnppEbdLLUL7w1UX7N6Qr.23NDKvcO', NULL, '2025-08-13 00:06:30', '2025-08-26 21:31:00', 'operator', 'bukuTulis.PNG'),
(3, 'Arii', 'rrardi0606@gmail.com', NULL, '$2y$12$0slIY6ueoWZB1QxDWy.xaerk2WFyC9kG9w5aur5GcFlEbkS2JlrTS', NULL, '2025-08-19 21:34:55', '2025-08-26 22:00:54', 'dokter', 'WhatsApp Image 2025-08-20 at 11.30.08.jpeg'),
(5, 'Ahmad Akmal', 'rrardi0707@gmail.com', NULL, '$2y$12$JZixI4WuQkTt.OHz184LQ.vm3wael4iDjg4hW7qT/Ejs/NLIVqLBy', NULL, '2025-08-28 06:08:39', '2025-08-28 06:08:39', 'user', NULL),
(6, 'Ari Reivansyah', 'doker1@gmail.com', NULL, '$2y$12$OsfFGSkFQt8zp8BrF3bjteSQoFw1zIXaF3RuzoPLLYYF4U69IeISy', NULL, '2025-08-28 17:51:49', '2025-08-28 17:51:49', 'dokter', NULL),
(7, 'Radit', 'doker2@gmail.com', NULL, '$2y$12$.5OUShhpAVf/aZ54nxDZlOk9jQY1J2MrtqqeZHy6M7Y0rIp0yMfNO', NULL, '2025-08-28 18:04:22', '2025-08-28 18:04:22', 'dokter', NULL),
(8, 'Zaky Mubarok', 'pasien1@gmail.com', NULL, '$2y$12$.vttZWQB/2wc5vkqGOhJy.mWlF4pj25MsO9cSk6XdjB7FhHb6cfd6', NULL, '2025-08-28 18:38:34', '2025-08-28 18:38:34', 'user', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `dokters`
--
ALTER TABLE `dokters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idDokter` (`idDokter`) USING BTREE,
  ADD KEY `dokters_ibfk_1` (`ruangan_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pasiens`
--
ALTER TABLE `pasiens`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ruangan_koderuangan_unique` (`kodeRuangan`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `dokters`
--
ALTER TABLE `dokters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pasiens`
--
ALTER TABLE `pasiens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `ruangan`
--
ALTER TABLE `ruangan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `dokters`
--
ALTER TABLE `dokters`
  ADD CONSTRAINT `dokters_ibfk_1` FOREIGN KEY (`ruangan_id`) REFERENCES `ruangan` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
