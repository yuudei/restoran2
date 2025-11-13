-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 13, 2025 at 05:13 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `restoran1`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` enum('makanan','minuman','dessert') NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `nama`, `kategori`, `harga`, `gambar`, `deskripsi`) VALUES
(1, 'Nasi Goreng Spesial', 'makanan', 25000.00, 'nasigorengspesial.jpg', 'Nasi goreng dengan telur, ayam, dan udang'),
(2, 'Mie Ayam Bakso', 'makanan', 22000.00, 'mieayam.jpg', 'Mie ayam dengan bakso urat dan pangsit'),
(3, 'Ayam Bakar Madu', 'makanan', 35000.00, 'ayambakar.jpg', 'Ayam bakar dengan saus madu khas'),
(4, 'Sate Ayam', 'makanan', 20000.00, 'sate.jpg', 'Sate ayam dengan bumbu kacang'),
(5, 'Rendang Padang', 'makanan', 40000.00, 'rendang.jpg', 'Rendang daging sapi khas Padang'),
(6, 'Es Teh Manis', 'minuman', 8000.00, 'esteh.jpg', 'Teh manis dingin segar'),
(7, 'Jus Alpukat', 'minuman', 15000.00, 'jusalpukat.jpg', 'Jus alpukat fresh dengan susu'),
(8, 'Kopi Hitam', 'minuman', 10000.00, 'kopi.jpg', 'Kopi hitam pilihan'),
(9, 'Lemon Tea', 'minuman', 12000.00, 'lemon.jpg', 'Teh lemon segar'),
(10, 'Cappuccino', 'minuman', 18000.00, 'cappuccino.jpg', 'Kopi cappuccino dengan foam'),
(11, 'Es Krim Vanilla', 'dessert', 12000.00, 'eskrim.jpg', 'Es krim vanilla lembut'),
(12, 'Pancake', 'dessert', 18000.00, 'pancake.jpg', 'Pancake dengan madu dan butter'),
(13, 'Brownies', 'dessert', 15000.00, 'brownies.jpg', 'Brownies coklat lezat'),
(14, 'Kue Tart', 'dessert', 35000.00, 'kue.jpg', 'Kue tart coklat dengan cream');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `meja` int(11) NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `status` enum('pending','proses','selesai') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `harga` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menu` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
