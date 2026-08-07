-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Jul 2026 pada 14.24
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
-- Database: `laravelpenawarankelistrikan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penawarans`
--

CREATE TABLE `detail_penawarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penawaran_id` bigint(20) UNSIGNED NOT NULL,
  `nama_pekerjaan` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_penawarans`
--

INSERT INTO `detail_penawarans` (`id`, `penawaran_id`, `nama_pekerjaan`, `deskripsi`, `harga_satuan`, `jumlah`, `total_harga`, `created_at`, `updated_at`) VALUES
(1, 1, 'TT', 'Tester', 1000.00, 1, 1000.00, '2026-07-04 06:05:54', '2026-07-04 06:05:54'),
(2, 2, 'Tester', 'Ahmad', 5000.00, 1, 5000.00, '2026-07-04 07:58:32', '2026-07-04 07:58:32'),
(3, 2, 'AV', 'Sazli', 2000.00, 1, 2000.00, '2026-07-04 07:58:32', '2026-07-04 07:58:32');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penawaran_id` bigint(20) UNSIGNED NOT NULL,
  `nomor_invoice` varchar(255) NOT NULL,
  `tanggal_invoice` date NOT NULL,
  `total_tagihan` decimal(15,2) NOT NULL,
  `status` enum('Belum Dibayar','Lunas') NOT NULL DEFAULT 'Belum Dibayar',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `invoices`
--

INSERT INTO `invoices` (`id`, `penawaran_id`, `nomor_invoice`, `tanggal_invoice`, `total_tagihan`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'INV-20260704-0001', '2026-07-04', 1500.00, 'Lunas', '2026-07-04 06:09:51', '2026-07-04 06:29:01'),
(2, 2, 'INV-20260704-0002', '2026-07-04', 15000.00, 'Belum Dibayar', '2026-07-04 07:58:53', '2026-07-04 07:58:53');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `komentars`
--

CREATE TABLE `komentars` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengajuan_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `isi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `komentars`
--

INSERT INTO `komentars` (`id`, `pengajuan_id`, `user_id`, `isi`, `created_at`, `updated_at`) VALUES
(1, 1, 3, '-', '2026-07-03 08:47:55', '2026-07-03 08:47:55'),
(2, 2, 4, 'Coba-coba', '2026-07-04 06:26:31', '2026-07-04 06:26:31'),
(3, 3, 4, 'Tester', '2026-07-04 07:56:25', '2026-07-04 07:56:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanans`
--

CREATE TABLE `layanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_layanan` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `harga_mulai` decimal(15,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `layanans`
--

INSERT INTO `layanans` (`id`, `nama_layanan`, `deskripsi`, `foto`, `harga_mulai`, `created_at`, `updated_at`) VALUES
(1, 'Instalasi Listrik Rumah & Gedung', 'Pemasangan instalasi listrik baru untuk rumah tinggal, ruko, hingga gedung bertingkat sesuai standar PUIL.', NULL, 2500000.00, '2026-07-03 08:40:41', '2026-07-03 08:40:41'),
(2, 'Perawatan & Perbaikan Panel Listrik', 'Pemeriksaan, perawatan berkala, dan perbaikan panel listrik (MDP/SDP) untuk menjaga keandalan sistem kelistrikan.', NULL, 1500000.00, '2026-07-03 08:40:41', '2026-07-03 08:40:41'),
(3, 'Supplier Material & Komponen Kelistrikan', 'Penyediaan kabel, MCB, panel, lampu, dan komponen kelistrikan lainnya dengan kualitas terjamin.', NULL, 500000.00, '2026-07-03 08:40:41', '2026-07-03 08:40:41'),
(4, 'Instalasi Genset & Panel ATS/AMF', 'Pemasangan genset beserta panel ATS/AMF untuk kebutuhan sumber daya cadangan bangunan.', NULL, 5000000.00, '2026-07-03 08:40:41', '2026-07-03 08:40:41'),
(5, 'Pemasangan Penangkal Petir', 'Perencanaan dan instalasi sistem penangkal petir untuk melindungi bangunan dari sambaran petir.', NULL, 3000000.00, '2026-07-03 08:40:41', '2026-07-03 08:40:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_07_03_135401_create_layanans_table', 1),
(5, '2026_07_03_135402_create_pengajuans_table', 1),
(6, '2026_07_03_135403_create_penawarans_table', 1),
(7, '2026_07_03_135404_create_detail_penawarans_table', 1),
(8, '2026_07_03_135405_create_negosiasis_table', 1),
(9, '2026_07_03_135406_create_invoices_table', 1),
(10, '2026_07_03_135407_create_pembayarans_table', 1),
(11, '2026_07_03_135408_create_komentars_table', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `negosiasis`
--

CREATE TABLE `negosiasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `penawaran_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `harga_usulan` decimal(15,2) NOT NULL,
  `catatan` text DEFAULT NULL,
  `is_kesepakatan` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `negosiasis`
--

INSERT INTO `negosiasis` (`id`, `penawaran_id`, `user_id`, `harga_usulan`, `catatan`, `is_kesepakatan`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 1500.00, NULL, 1, '2026-07-04 06:07:48', '2026-07-04 06:09:51'),
(2, 2, 1, 15000.00, NULL, 1, '2026-07-04 07:58:44', '2026-07-04 07:58:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayarans`
--

CREATE TABLE `pembayarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `bukti_transfer` varchar(255) NOT NULL,
  `nama_pengirim` varchar(255) DEFAULT NULL,
  `bank_pengirim` varchar(255) DEFAULT NULL,
  `tanggal_bayar` date NOT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL,
  `status` enum('Menunggu Konfirmasi','Dikonfirmasi','Ditolak') NOT NULL DEFAULT 'Menunggu Konfirmasi',
  `catatan_admin` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayarans`
--

INSERT INTO `pembayarans` (`id`, `invoice_id`, `bukti_transfer`, `nama_pengirim`, `bank_pengirim`, `tanggal_bayar`, `jumlah_bayar`, `status`, `catatan_admin`, `created_at`, `updated_at`) VALUES
(1, 1, 'd6XFuGPqAJ2EifPnoYzXbrogTD9Q1uU1AF9hhlZG.jpg', 'Tester', 'BCA', '2026-07-04', 1500.00, 'Dikonfirmasi', NULL, '2026-07-04 06:15:51', '2026-07-04 06:29:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penawarans`
--

CREATE TABLE `penawarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pengajuan_id` bigint(20) UNSIGNED NOT NULL,
  `nomor_penawaran` varchar(255) NOT NULL,
  `tanggal_penawaran` date NOT NULL,
  `catatan` text DEFAULT NULL,
  `total_harga` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_disepakati` decimal(15,2) DEFAULT NULL,
  `status` enum('Menunggu Respon','Negosiasi','Disepakati','Ditolak') NOT NULL DEFAULT 'Menunggu Respon',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penawarans`
--

INSERT INTO `penawarans` (`id`, `pengajuan_id`, `nomor_penawaran`, `tanggal_penawaran`, `catatan`, `total_harga`, `total_disepakati`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'PNW-20260704-0002', '2026-07-04', NULL, 1000.00, 1500.00, 'Disepakati', '2026-07-04 06:05:54', '2026-07-04 06:09:51'),
(2, 3, 'PNW-20260704-0003', '2026-07-04', NULL, 7000.00, 15000.00, 'Disepakati', '2026-07-04 07:58:32', '2026-07-04 07:58:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuans`
--

CREATE TABLE `pengajuans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `layanan_id` bigint(20) UNSIGNED NOT NULL,
  `deskripsi_kebutuhan` text NOT NULL,
  `alamat_lokasi` varchar(255) NOT NULL,
  `tanggal_pengajuan` date NOT NULL,
  `no_hp` varchar(255) NOT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `status` enum('Menunggu Konfirmasi','Diproses','Selesai','Ditolak') NOT NULL DEFAULT 'Menunggu Konfirmasi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengajuans`
--

INSERT INTO `pengajuans` (`id`, `user_id`, `layanan_id`, `deskripsi_kebutuhan`, `alamat_lokasi`, `tanggal_pengajuan`, `no_hp`, `lampiran`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 4, '-', 'Jl Palembang', '2026-07-03', '085091285021', 'guGLFZGzSv7mVgZJAU7EAx73mWXQy0LWMmLshp01.jpg', 'Menunggu Konfirmasi', '2026-07-03 08:47:21', '2026-07-03 08:47:21'),
(2, 4, 4, 'Tester', 'tester', '2026-07-04', '081234567890', NULL, 'Selesai', '2026-07-04 04:48:18', '2026-07-04 06:29:01'),
(3, 4, 4, 'Tester', 'Tester', '2026-07-04', '081234567890', NULL, 'Diproses', '2026-07-04 07:56:10', '2026-07-04 07:58:32');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0IPiZh75W9t8LSxgrLoWxSdliePwQ3XXkfyhbPGu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWnBzS3g5Zm9DcE82eUp1NDVuamNxdWJIM1JqTElvM1NHVGJWaWQ4RSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1783427040);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `nohp` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `nohp`, `alamat`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', 'admin@cahayafitrimandiri.co.id', NULL, '$2y$12$.aQ5tG1a027AaVmoIIWq6e1hEnbJe2iqnFxwpvFgADFMBiP3umBfK', '081234567890', 'Kantor PT Cahaya Fitri Mandiri Energi', 'admin', NULL, '2026-07-03 08:40:41', '2026-07-07 12:23:36'),
(2, 'Pelanggan Contoh', 'customer', 'customer@example.com', NULL, '$2y$12$ejdKRpK9zMnVKYWWLA/8sulEWftTiNxyTJeRWdKR40vG.zDrCKhZa', '081234567891', 'Jl. Contoh No. 1', 'customer', NULL, '2026-07-03 08:40:41', '2026-07-03 08:40:41'),
(3, 'Sugeng', 'sugeng', 'sugeng@gmail.com', NULL, '$2y$12$8sX3OfLkkiDPLskOxiqUjOIHOuy3EZAiVqSFfb/QdaWiIv3I573Z.', '085091285021', 'Jl. Palembang', 'customer', NULL, '2026-07-03 08:46:34', '2026-07-03 08:46:34'),
(4, 'Tester', 'tester', 'tester@gmail.com', NULL, '$2y$12$0yT/WSSCHA8NT2vj.dOTwObRJ5cqqcIkeKVd3l4NC7WBQuNxV4zI2', '081234567890', 'Jl. Saya', 'customer', NULL, '2026-07-04 04:39:29', '2026-07-04 04:39:29');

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
-- Indeks untuk tabel `detail_penawarans`
--
ALTER TABLE `detail_penawarans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_penawarans_penawaran_id_foreign` (`penawaran_id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_penawaran_id_unique` (`penawaran_id`),
  ADD UNIQUE KEY `invoices_nomor_invoice_unique` (`nomor_invoice`);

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
-- Indeks untuk tabel `komentars`
--
ALTER TABLE `komentars`
  ADD PRIMARY KEY (`id`),
  ADD KEY `komentars_pengajuan_id_foreign` (`pengajuan_id`),
  ADD KEY `komentars_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `layanans`
--
ALTER TABLE `layanans`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `negosiasis`
--
ALTER TABLE `negosiasis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `negosiasis_penawaran_id_foreign` (`penawaran_id`),
  ADD KEY `negosiasis_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pembayarans`
--
ALTER TABLE `pembayarans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pembayarans_invoice_id_unique` (`invoice_id`);

--
-- Indeks untuk tabel `penawarans`
--
ALTER TABLE `penawarans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `penawarans_pengajuan_id_unique` (`pengajuan_id`),
  ADD UNIQUE KEY `penawarans_nomor_penawaran_unique` (`nomor_penawaran`);

--
-- Indeks untuk tabel `pengajuans`
--
ALTER TABLE `pengajuans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengajuans_user_id_foreign` (`user_id`),
  ADD KEY `pengajuans_layanan_id_foreign` (`layanan_id`);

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
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_penawarans`
--
ALTER TABLE `detail_penawarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `komentars`
--
ALTER TABLE `komentars`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `layanans`
--
ALTER TABLE `layanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `negosiasis`
--
ALTER TABLE `negosiasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pembayarans`
--
ALTER TABLE `pembayarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `penawarans`
--
ALTER TABLE `penawarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pengajuans`
--
ALTER TABLE `pengajuans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_penawarans`
--
ALTER TABLE `detail_penawarans`
  ADD CONSTRAINT `detail_penawarans_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `penawarans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `penawarans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `komentars`
--
ALTER TABLE `komentars`
  ADD CONSTRAINT `komentars_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `komentars_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `negosiasis`
--
ALTER TABLE `negosiasis`
  ADD CONSTRAINT `negosiasis_penawaran_id_foreign` FOREIGN KEY (`penawaran_id`) REFERENCES `penawarans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `negosiasis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `pembayarans`
--
ALTER TABLE `pembayarans`
  ADD CONSTRAINT `pembayarans_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penawarans`
--
ALTER TABLE `penawarans`
  ADD CONSTRAINT `penawarans_pengajuan_id_foreign` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuans` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengajuans`
--
ALTER TABLE `pengajuans`
  ADD CONSTRAINT `pengajuans_layanan_id_foreign` FOREIGN KEY (`layanan_id`) REFERENCES `layanans` (`id`),
  ADD CONSTRAINT `pengajuans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
