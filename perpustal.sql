-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Des 2024 pada 05.29
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpustal`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `created_at`, `updated_at`) VALUES
(30, 3, 'login', 'User logged in successfully.', '2024-11-24 11:17:25', '2024-11-24 11:17:25'),
(31, 3, 'logout', 'User logged out.', '2024-11-24 11:20:41', '2024-11-24 11:20:41'),
(32, 2, 'login', 'User logged in successfully.', '2024-11-26 23:22:16', '2024-11-26 23:22:16'),
(33, 2, 'logout', 'User logged out.', '2024-11-26 23:25:39', '2024-11-26 23:25:39'),
(34, 2, 'login', 'User logged in successfully.', '2024-11-28 00:44:58', '2024-11-28 00:44:58'),
(35, 2, 'logout', 'User logged out.', '2024-11-28 00:52:31', '2024-11-28 00:52:31'),
(36, 3, 'login', 'User logged in successfully.', '2024-11-28 00:52:41', '2024-11-28 00:52:41'),
(37, 3, 'logout', 'User logged out.', '2024-11-28 00:58:11', '2024-11-28 00:58:11'),
(38, 2, 'login', 'User logged in successfully.', '2024-11-28 00:58:20', '2024-11-28 00:58:20'),
(39, 2, 'logout', 'User logged out.', '2024-11-28 01:18:36', '2024-11-28 01:18:36'),
(40, 3, 'login', 'User logged in successfully.', '2024-11-28 01:18:46', '2024-11-28 01:18:46'),
(41, 3, 'login', 'User logged in successfully.', '2024-11-28 01:18:57', '2024-11-28 01:18:57'),
(42, 3, 'logout', 'User logged out.', '2024-11-28 02:39:47', '2024-11-28 02:39:47'),
(43, 2, 'login', 'User logged in successfully.', '2024-11-28 02:39:58', '2024-11-28 02:39:58'),
(44, 2, 'logout', 'User logged out.', '2024-11-28 03:00:19', '2024-11-28 03:00:19'),
(45, 3, 'login', 'User logged in successfully.', '2024-11-28 03:00:29', '2024-11-28 03:00:29'),
(46, 3, 'logout', 'User logged out.', '2024-11-28 03:15:38', '2024-11-28 03:15:38'),
(47, 2, 'login', 'User logged in successfully.', '2024-11-28 03:15:46', '2024-11-28 03:15:46'),
(48, 2, 'logout', 'User logged out.', '2024-11-28 03:17:54', '2024-11-28 03:17:54'),
(49, 3, 'login', 'User logged in successfully.', '2024-11-28 03:18:02', '2024-11-28 03:18:02'),
(50, 3, 'login', 'User logged in successfully.', '2024-11-28 03:18:15', '2024-11-28 03:18:15'),
(51, 3, 'logout', 'User logged out.', '2024-11-28 03:45:22', '2024-11-28 03:45:22'),
(52, 2, 'login', 'User logged in successfully.', '2024-11-28 03:45:33', '2024-11-28 03:45:33'),
(53, 3, 'login', 'User logged in successfully.', '2024-11-29 02:13:04', '2024-11-29 02:13:04'),
(54, 3, 'login', 'User logged in successfully.', '2024-11-29 02:13:19', '2024-11-29 02:13:19'),
(55, 3, 'logout', 'User logged out.', '2024-11-29 02:16:15', '2024-11-29 02:16:15'),
(56, 2, 'login', 'User logged in successfully.', '2024-11-29 02:16:25', '2024-11-29 02:16:25'),
(57, 2, 'logout', 'User logged out.', '2024-11-29 02:40:56', '2024-11-29 02:40:56'),
(58, 3, 'login', 'User logged in successfully.', '2024-11-29 02:41:09', '2024-11-29 02:41:09'),
(59, 3, 'logout', 'User logged out.', '2024-11-29 02:47:41', '2024-11-29 02:47:41'),
(60, 2, 'login', 'User logged in successfully.', '2024-12-11 00:04:00', '2024-12-11 00:04:00'),
(61, 2, 'logout', 'User logged out.', '2024-12-11 00:28:30', '2024-12-11 00:28:30'),
(62, 3, 'login', 'User logged in successfully.', '2024-12-11 00:28:41', '2024-12-11 00:28:41'),
(63, 3, 'logout', 'User logged out.', '2024-12-11 00:51:09', '2024-12-11 00:51:09'),
(64, 2, 'login', 'User logged in successfully.', '2024-12-11 00:51:19', '2024-12-11 00:51:19'),
(65, 2, 'logout', 'User logged out.', '2024-12-11 02:29:01', '2024-12-11 02:29:01'),
(66, 2, 'login', 'User logged in successfully.', '2024-12-11 02:29:22', '2024-12-11 02:29:22'),
(67, 3, 'login', 'User logged in successfully.', '2024-12-11 02:30:45', '2024-12-11 02:30:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id_buku` bigint(20) UNSIGNED NOT NULL,
  `img_buku` varchar(255) NOT NULL,
  `judul_buku` varchar(255) NOT NULL,
  `id_kategori` bigint(20) UNSIGNED DEFAULT NULL,
  `id_penerbit` bigint(20) UNSIGNED NOT NULL,
  `pengarang` varchar(255) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `tgl_ditambahkan` date DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `file` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id_buku`, `img_buku`, `judul_buku`, `id_kategori`, `id_penerbit`, `pengarang`, `tahun_terbit`, `tgl_ditambahkan`, `status`, `file`, `created_at`, `updated_at`) VALUES
(9, 'img_buku//JBqpiAELSvKY1AbPNrPfgsX2EV5xopiIHtp7rj66.jpg', 'Sejarah Belanda', NULL, 3, 'bopak', '2002', '2024-11-21', 'enable', 'SejarahBelanda.pdf', '2024-11-21 04:57:50', '2024-12-11 04:21:59'),
(15, 'img_buku//vWGimON251czWkWkuxrglvQC4XxvJfJMRWi3ac27.jpg', 'Sejarah Indenesia XII', NULL, 5, 'Pahri', '2001', '2024-12-11', 'enable', 'file//Kl8XKUiRN7yygGQHnVR7x66JlHGDbDknfOYgP9tA.pdf', '2024-12-11 01:59:19', '2024-12-11 03:24:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku_kategori`
--

CREATE TABLE `buku_kategori` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_buku` bigint(20) UNSIGNED NOT NULL,
  `id_kategori` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `buku_kategori`
--

INSERT INTO `buku_kategori` (`id`, `id_buku`, `id_kategori`) VALUES
(13, 9, 1),
(14, 9, 2),
(16, 9, 3),
(21, 15, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cart`
--

CREATE TABLE `cart` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `contact`
--

CREATE TABLE `contact` (
  `id_contact` bigint(20) UNSIGNED NOT NULL,
  `nama_perpus` varchar(255) NOT NULL,
  `alamat_perpus` text NOT NULL,
  `email_perpus` varchar(255) NOT NULL,
  `no_tlp` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `contact`
--

INSERT INTO `contact` (`id_contact`, `nama_perpus`, `alamat_perpus`, `email_perpus`, `no_tlp`, `created_at`, `updated_at`) VALUES
(1, 'Perpustal', 'Jl. Margonda No.54, Depok, Kec. Pancoran Mas, Kota Depok, Jawa Barat 16431', 'perpust@gmail.com', '+62 896-5360-9139', '2024-11-18 05:27:58', '2024-12-11 01:33:19');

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
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` bigint(20) UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(1, 'Horor', '2024-11-18 00:35:13', '2024-11-20 20:46:01'),
(2, 'Romance', '2024-11-20 20:45:55', '2024-11-20 20:45:55'),
(3, 'Action', '2024-11-20 20:46:08', '2024-11-20 20:46:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `library`
--

CREATE TABLE `library` (
  `id_library` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `book_id` bigint(20) UNSIGNED NOT NULL,
  `id_peminjaman` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2024_11_11_034154_create_buku_table', 1),
(6, '2024_11_11_034254_create_kategori_table', 1),
(7, '2024_11_11_034337_create_peminjaman_table', 1),
(8, '2024_11_11_034407_create_contact_table', 1),
(9, '2024_11_16_070859_create_penerbit_table', 1),
(10, '2024_11_21_102747_create_buku_kategori_table', 2),
(11, '2024_11_21_104855_create_buku_kategori_table', 3),
(12, '2024_11_22_124255_create_cart_table', 4),
(13, '2024_11_24_084343_create_login_history_table', 5),
(14, '2024_11_24_092825_create_activity_log_table', 6),
(15, '2024_11_24_092826_add_event_column_to_activity_log_table', 6),
(16, '2024_11_24_092827_add_batch_uuid_column_to_activity_log_table', 6),
(17, '2024_11_24_105008_create_activity_logs_table', 6);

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
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_peminjaman` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `id_buku` bigint(20) UNSIGNED NOT NULL,
  `tanggal_peminjaman` date NOT NULL,
  `tanggal_pengembalian` date DEFAULT NULL,
  `status_buku` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id_peminjaman`, `user_id`, `id_buku`, `tanggal_peminjaman`, `tanggal_pengembalian`, `status_buku`, `created_at`, `updated_at`) VALUES
(38, 3, 15, '2024-12-11', '2024-12-11', 'Sudah Dikembalikan', '2024-12-11 04:24:53', '2024-12-11 04:25:15'),
(39, 3, 9, '2024-12-11', '2024-12-30', 'Belum Dikembalikan', '2024-12-11 04:24:53', '2024-12-11 04:24:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penerbit`
--

CREATE TABLE `penerbit` (
  `id_penerbit` bigint(20) UNSIGNED NOT NULL,
  `kode_penerbit` varchar(255) NOT NULL,
  `nama_penerbit` varchar(255) NOT NULL,
  `verif_penerbit` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penerbit`
--

INSERT INTO `penerbit` (`id_penerbit`, `kode_penerbit`, `nama_penerbit`, `verif_penerbit`, `created_at`, `updated_at`) VALUES
(1, 'P001', 'Gramedia', '1', '2024-11-17 08:05:36', '2024-11-21 04:39:44'),
(3, 'P002', 'Mizan Group', '1', '2024-11-21 04:40:23', '2024-11-21 04:40:23'),
(4, 'P003', 'Pustaka Jaya', '1', '2024-11-21 04:40:36', '2024-11-21 04:40:36'),
(5, 'P004', 'Scholastic', '1', '2024-11-21 04:40:57', '2024-11-21 04:40:57');

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_member` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `nik` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `no_tlp` varchar(255) DEFAULT NULL,
  `jenis_kelamin` varchar(255) DEFAULT NULL,
  `terakhir_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `kode_member`, `name`, `username`, `password`, `role`, `nik`, `alamat`, `no_tlp`, `jenis_kelamin`, `terakhir_login`, `created_at`, `updated_at`) VALUES
(2, '-', 'Fachri', 'admin', '$2y$12$IvXQiTjWIB/GocEadvWge.Ond3APg5YBMis3IDjJku.O0iUZ4Ghs.', 'admin', '-', '-', '-', '-', '2024-12-11 02:29:23', '2024-11-16 03:36:16', '2024-12-11 02:29:23'),
(3, 'AP001', 'Noviani', 'novi', '$2y$12$r8/7zQYB51t8HBn5hhEXM.dYAIpZoLcXPQWTL2q2LJxx3cqWXOC.2', 'customer', '1909810928987632', 'jln. Bersama', '0871-7287-2172', 'Perempuan', '2024-12-11 02:30:45', '2024-11-16 03:39:49', '2024-12-11 02:30:45'),
(5, 'AP002', 'asep surya', 'asep', '$2y$12$bQj6RKhFbSrobvTwXdI9S.qmfljaeMvA/ucL0jJ7R5gWvshGlMkya', 'customer', '12345678', 'jln .mekar', '0871-7287-2171', 'Laki-laki', '2024-11-23 05:35:06', '2024-11-17 04:10:19', '2024-11-22 22:35:06'),
(9, NULL, 'Nugroho', 'petugas', '$2y$12$y4YpF4qwq33BNy5r9W1pde8.BEUZCQoj1DDjJ6baNgHljdXgKSvW.', 'admin', NULL, NULL, NULL, NULL, NULL, '2024-11-17 16:06:58', '2024-11-17 16:09:31');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `id_kategori` (`id_kategori`),
  ADD KEY `id_penerbit` (`id_penerbit`);

--
-- Indeks untuk tabel `buku_kategori`
--
ALTER TABLE `buku_kategori`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buku_kategori_id_buku_foreign` (`id_buku`),
  ADD KEY `buku_kategori_id_kategori_foreign` (`id_kategori`);

--
-- Indeks untuk tabel `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_user_id_foreign` (`user_id`),
  ADD KEY `cart_book_id_foreign` (`book_id`);

--
-- Indeks untuk tabel `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id_contact`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `library`
--
ALTER TABLE `library`
  ADD PRIMARY KEY (`id_library`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `id_peminjaman` (`id_peminjaman`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_peminjaman`),
  ADD KEY `id` (`user_id`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indeks untuk tabel `penerbit`
--
ALTER TABLE `penerbit`
  ADD PRIMARY KEY (`id_penerbit`),
  ADD UNIQUE KEY `penerbit_kode_penerbit_unique` (`kode_penerbit`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_nik_unique` (`nik`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `buku_kategori`
--
ALTER TABLE `buku_kategori`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `cart`
--
ALTER TABLE `cart`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT untuk tabel `contact`
--
ALTER TABLE `contact`
  MODIFY `id_contact` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `library`
--
ALTER TABLE `library`
  MODIFY `id_library` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_peminjaman` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `penerbit`
--
ALTER TABLE `penerbit`
  MODIFY `id_penerbit` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`),
  ADD CONSTRAINT `buku_ibfk_2` FOREIGN KEY (`id_penerbit`) REFERENCES `penerbit` (`id_penerbit`);

--
-- Ketidakleluasaan untuk tabel `buku_kategori`
--
ALTER TABLE `buku_kategori`
  ADD CONSTRAINT `buku_kategori_id_buku_foreign` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE,
  ADD CONSTRAINT `buku_kategori_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `library`
--
ALTER TABLE `library`
  ADD CONSTRAINT `library_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `library_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `buku` (`id_buku`),
  ADD CONSTRAINT `library_ibfk_3` FOREIGN KEY (`id_peminjaman`) REFERENCES `peminjaman` (`id_peminjaman`);

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
