-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Des 2026 pada 07.59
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
-- Database: `jaya-store`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id` int(10) UNSIGNED NOT NULL,
  `transaksi_id` int(10) UNSIGNED NOT NULL,
  `produk_id` int(10) UNSIGNED NOT NULL,
  `jumlah` int(10) UNSIGNED NOT NULL,
  `harga_satuan` decimal(10,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `produk_id`, `jumlah`, `harga_satuan`, `subtotal`) VALUES
(1, 1, 1, 1, 68000.00, 68000.00),
(2, 2, 4, 1, 29000.00, 29000.00),
(3, 3, 4, 1, 29000.00, 29000.00),
(4, 4, 6, 1, 15000.00, 15000.00),
(5, 5, 6, 2, 15000.00, 30000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-12-02-084707', 'App\\Database\\Migrations\\CreateUsers', 'default', 'App', 1796202045, 1),
(2, '2026-12-02-101541', 'App\\Database\\Migrations\\CreateProduk', 'default', 'App', 1796206726, 2),
(3, '2026-12-05-210234', 'App\\Database\\Migrations\\CreateTransaksi', 'default', 'App', 1796506319, 3),
(4, '2026-12-05-212706', 'App\\Database\\Migrations\\CreateDetailTransaksi', 'default', 'App', 1796506319, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(10) UNSIGNED NOT NULL,
  `kode` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `kode`, `nama`, `satuan`, `harga`, `stok`, `created_at`) VALUES
(1, 'BRS-5', 'Beras 5 kg', 'karung', 68000.00, 40, '2026-12-06 13:31:59'),
(2, 'MNY-2', 'Minyak Goreng 2 L', 'pouch', 38000.00, 25, '2026-12-06 13:31:59'),
(3, 'GLA-1', 'Gula Pasir 1 kg', 'kg', 16000.00, 0, '2026-12-06 13:31:59'),
(4, 'TLR-1', 'Telur Ayam 1 kg', 'kg', 29000.00, 18, '2026-12-06 13:31:59'),
(5, 'TPG-1', 'Tepung Terigu 1 kg', 'kg', 13000.00, 30, '2026-12-06 13:31:59'),
(6, 'KPI-200', 'Kopi Bubuk 200 g', 'bungkus', 15000.00, 20, '2026-12-06 13:31:59'),
(7, 'MIE-1', 'Mie Instan Goreng', 'pcs', 3500.00, 100, '2026-12-06 13:31:59'),
(8, 'SUS-1', 'Susu Kental Manis', 'kaleng', 12000.00, 35, '2026-12-06 13:31:59');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(10) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(30) NOT NULL,
  `pelanggan_id` int(10) UNSIGNED DEFAULT NULL,
  `kasir_id` int(10) UNSIGNED DEFAULT NULL,
  `tanggal` datetime NOT NULL,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('dipesan','selesai','batal') NOT NULL DEFAULT 'dipesan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `kode_transaksi`, `pelanggan_id`, `kasir_id`, `tanggal`, `total`, `status`) VALUES
(1, 'TRX-26120613591167', 4, NULL, '2026-12-06 13:59:11', 68000.00, 'dipesan'),
(2, 'TRX-26120614040385', 4, NULL, '2026-12-06 14:04:03', 29000.00, 'dipesan'),
(3, 'TRX-26120614045882', 4, NULL, '2026-12-06 14:04:58', 29000.00, 'dipesan'),
(4, 'TRX-26120614081935', 4, NULL, '2026-12-06 14:08:19', 15000.00, 'dipesan'),
(5, 'TRX-26120614100018', 4, 5, '2026-12-06 14:10:00', 30000.00, 'selesai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir','pelanggan') NOT NULL DEFAULT 'pelanggan',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin Toko', 'admin@jaya.test', '$2y$10$2Igp44S2KaiUq7rfmpiprehrdthyQvu0AOd0HoJx16w/cvd1bWfce', 'admin', '2026-12-02 09:03:24'),
(2, 'Dika', 'dikatest@gmail.com', '$2y$10$Ys786uI3h1FXMXzN6bS3YOse7yyX1hROQGWDDK3bQIY4MEAY6sDk2', 'pelanggan', '2026-12-02 10:09:25'),
(3, 'DDD', 'dikadika@gmail.com', '$2y$10$NAuhct6q93c3RuZvtXmMtu1jqbPleEneOvstCYxfZougKyL5I6MG.', 'pelanggan', '2026-12-05 21:18:01'),
(4, 'Ujang', 'pelanggan@jaya.test', '$2y$10$d4uY02/0F3Y41B1xMjunl.7OERLW5W97xC1DAOtoXPeIwd3naV5xC', 'pelanggan', '2026-12-06 13:54:19'),
(5, 'KASIR', 'kasir@jaya.test', '$2y$10$QJKnMWJDYdhDz1Yn5InTO.SA5ypauhPXSQM1j6XtCybN7SKJ691B.', 'kasir', '2026-12-06 14:14:51');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `detail_transaksi_transaksi_id_foreign` (`transaksi_id`),
  ADD KEY `detail_transaksi_produk_id_foreign` (`produk_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `transaksi_pelanggan_id_foreign` (`pelanggan_id`),
  ADD KEY `transaksi_kasir_id_foreign` (`kasir_id`);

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
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_transaksi_transaksi_id_foreign` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_kasir_id_foreign` FOREIGN KEY (`kasir_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `transaksi_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
