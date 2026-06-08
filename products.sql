-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 08, 2026 at 10:58 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uas_ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(12,2) NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `stock`, `image`, `created_at`, `updated_at`) VALUES
(1, 1, 'Iphone 17 Pro Max', 'Update produk terbaru', '25000000.00', 10, 'products/gmQS7AzmpkGIbDz7an2FYSI4FItMBw6uwDlZ5su4.jpg', '2026-06-08 06:27:19', '2026-06-08 09:40:23'),
(2, 1, 'iPhone 15 Pro', 'Smartphone flagship Apple', '18000000.00', 15, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(3, 1, 'Samsung Galaxy S24', 'Smartphone flagship Samsung', '14000000.00', 20, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(4, 1, 'MacBook Air M2', 'Laptop tipis Apple M2', '22000000.00', 8, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(5, 1, 'Headphone Sony WH-1000XM5', 'Headphone noise cancelling', '4500000.00', 25, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(6, 1, 'Keyboard Mechanical Rexus', 'Keyboard gaming mechanical', '850000.00', 30, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(7, 2, 'Kaos Polos Cotton Combed', 'Kaos polos bahan premium', '85000.00', 100, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(8, 2, 'Kemeja Flannel Pria', 'Kemeja flannel casual', '150000.00', 50, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(9, 2, 'Celana Jeans Slim Fit', 'Celana jeans pria slim fit', '220000.00', 40, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(10, 2, 'Dress Wanita Casual', 'Dress casual wanita modern', '175000.00', 35, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(11, 2, 'Jaket Hoodie Unisex', 'Hoodie tebal bahan fleece', '280000.00', 45, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(12, 2, 'Sepatu Sneakers Pria', 'Sneakers casual pria', '450000.00', 30, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(13, 3, 'Kopi Arabika Flores 250gr', 'Kopi arabika single origin', '85000.00', 60, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(14, 3, 'Madu Hutan Asli 500ml', 'Madu hutan murni', '120000.00', 40, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(15, 3, 'Coklat Dark 72% 100gr', 'Dark chocolate premium', '45000.00', 80, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(16, 3, 'Granola Oat Sehat 500gr', 'Granola untuk sarapan sehat', '65000.00', 55, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(17, 3, 'Teh Hijau Organik 100gr', 'Teh hijau organik pilihan', '35000.00', 70, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(18, 3, 'Keripik Tempe Renyah 200gr', 'Camilan keripik tempe', '25000.00', 90, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(19, 4, 'Dumbbell Set 10kg', 'Set dumbbell untuk gym rumah', '350000.00', 20, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(20, 4, 'Matras Yoga Premium', 'Matras yoga anti slip', '280000.00', 25, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(21, 4, 'Sepatu Running Nike', 'Sepatu lari ringan', '1200000.00', 15, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(22, 4, 'Raket Badminton Yonex', 'Raket badminton profesional', '850000.00', 18, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(23, 4, 'Botol Minum Olahraga 1L', 'Botol minum anti bocor', '95000.00', 60, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(24, 4, 'Tali Skipping Speed', 'Tali skipping untuk cardio', '75000.00', 50, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(25, 5, 'Rice Cooker Cosmos 1.8L', 'Rice cooker kapasitas besar', '350000.00', 20, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(26, 5, 'Blender Philips 2L', 'Blender kuat dan tahan lama', '450000.00', 15, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(27, 5, 'Setrika Uap Panasonic', 'Setrika uap anti lengket', '280000.00', 22, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(28, 5, 'Rak Piring Stainless 3 Susun', 'Rak piring anti karat', '185000.00', 30, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(29, 5, 'Sapu Robot Otomatis', 'Robot vacuum cleaner pintar', '1500000.00', 10, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19'),
(30, 5, 'Dispenser Galon Bawah', 'Dispenser hot and cool', '650000.00', 12, NULL, '2026-06-08 06:27:19', '2026-06-08 06:27:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
