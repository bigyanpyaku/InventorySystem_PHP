-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 03:07 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `inventory_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(3, 'Accessories '),
(4, 'Clothing'),
(5, 'Kitchen Items'),
(1, 'sports item'),
(8, 'Stationery Items');

-- --------------------------------------------------------

--
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` int(11) UNSIGNED NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `media`
--

INSERT INTO `media` (`id`, `file_name`, `file_type`) VALUES
(12, 'trimmer.jpg', 'image/jpeg'),
(13, 'plate.jpeg', 'image/jpeg'),
(14, 'pant.jpeg', 'image/jpeg'),
(15, 'jersey.jpg', 'image/jpeg'),
(16, 'glass.jpeg', 'image/jpeg'),
(17, 'earphone.jpeg', 'image/jpeg'),
(18, 'cricket bat.jpg', 'image/jpeg'),
(19, 'copy.jpg', 'image/jpeg'),
(20, 'book.jpeg', 'image/jpeg'),
(21, 'badminton.jpeg', 'image/jpeg'),
(22, 'marker.jpeg', 'image/jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `quantity` int(11) DEFAULT NULL,
  `buy_price` decimal(25,2) DEFAULT NULL,
  `sale_price` decimal(25,2) NOT NULL,
  `categorie_id` int(11) UNSIGNED NOT NULL,
  `media_id` int(11) DEFAULT 0,
  `date` datetime NOT NULL,
  `average_daily_usage` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `quantity`, `buy_price`, `sale_price`, `categorie_id`, `media_id`, `date`, `average_daily_usage`) VALUES
(22, 'Book', 9, 100.00, 300.00, 8, 20, '2025-10-29 21:10:52', 1.00),
(23, 'Jersey', 20, 200.00, 500.00, 4, 15, '2025-10-29 21:11:18', 1.00),
(24, 'Pant', 75, 300.00, 600.00, 4, 14, '2025-10-29 21:11:35', 1.00),
(25, 'Earphone', 61, 50.00, 150.00, 3, 17, '2025-10-29 21:11:58', 2.00),
(26, 'Trimmer', 70, 100.00, 300.00, 3, 12, '2025-10-29 21:12:23', 1.00),
(27, 'Cricket Bat', 5, 100.00, 500.00, 1, 18, '2025-10-29 21:12:55', 6.00),
(28, 'Badminton', 83, 100.00, 400.00, 8, 21, '2025-10-29 21:13:20', 6.00),
(29, 'Plate', 4, 50.00, 150.00, 5, 13, '2025-10-29 21:13:35', 1.00),
(30, 'Glass', 67, 30.00, 60.00, 5, 16, '2025-10-29 21:13:54', 1.00),
(31, 'Marker', 57, 20.00, 50.00, 8, 22, '2025-10-29 21:20:43', 2.00);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) UNSIGNED NOT NULL,
  `product_id` int(11) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(25,2) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `product_id`, `qty`, `price`, `date`) VALUES
(48, 27, 10, 5000.00, '2025-11-02'),
(49, 30, 20, 1200.00, '2025-11-02'),
(50, 23, 5, 2500.00, '2025-11-02'),
(51, 26, 1, 300.00, '2025-11-02'),
(52, 25, 1, 150.00, '2025-11-02'),
(53, 31, 6, 300.00, '2025-11-02'),
(54, 23, 2, 1000.00, '2025-11-03'),
(55, 25, 3, 450.00, '2025-11-03'),
(56, 25, 2, 300.00, '2025-11-03'),
(57, 23, 1, 500.00, '2025-11-05'),
(61, 24, 3, 1800.00, '2025-11-13'),
(62, 22, 10, 3000.00, '2025-11-14'),
(63, 28, 90, 36000.00, '2025-11-16'),
(64, 27, 79, 39500.00, '2025-11-16'),
(65, 26, 10, 3000.00, '2025-11-18'),
(66, 24, 10, 6000.00, '2025-11-18'),
(67, 25, 10, 1500.00, '2025-11-18'),
(68, 23, 10, 5000.00, '2025-11-18'),
(69, 31, 10, 500.00, '2025-11-18'),
(70, 29, 10, 1500.00, '2025-11-18'),
(71, 25, 10, 1500.00, '2025-11-18'),
(72, 29, 10, 1500.00, '2025-11-18'),
(73, 31, 10, 500.00, '2025-11-18'),
(74, 22, 7, 2100.00, '2025-11-19'),
(75, 23, 1, 500.00, '2025-11-19'),
(76, 24, 2, 1200.00, '2025-11-19'),
(77, 29, 5, 750.00, '2025-11-21'),
(78, 23, 10, 5000.00, '2025-11-21'),
(79, 30, 7, 420.00, '2025-11-21'),
(80, 31, 8, 400.00, '2025-11-21'),
(81, 27, 1, 500.00, '2025-11-21'),
(82, 25, 15, 2250.00, '2025-11-23'),
(83, 26, 17, 5100.00, '2025-11-23'),
(84, 30, 6, 360.00, '2025-11-23'),
(85, 31, 9, 450.00, '2025-11-23'),
(86, 23, 1, 500.00, '2025-11-23'),
(87, 23, 1, 500.00, '2025-11-23'),
(88, 29, 15, 2250.00, '2025-11-23'),
(89, 22, 1, 300.00, '2025-11-23'),
(90, 28, 2, 800.00, '2025-11-23'),
(91, 27, 5, 2500.00, '2025-11-23'),
(95, 24, 10, 6000.00, '2025-11-26'),
(96, 28, 5, 2000.00, '2025-11-26'),
(97, 22, 12, 3600.00, '2025-11-26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(60) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_level` int(11) NOT NULL,
  `image` varchar(255) DEFAULT 'no_image.jpg',
  `status` int(1) NOT NULL,
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `password`, `user_level`, `image`, `status`, `last_login`) VALUES
(1, 'Bigyan Pyakurel', 'Admin', 'd033e22ae348aeb5660fc2140aec35850c4da997', 1, 'aoo805nv1.jpg', 1, '2025-11-26 19:13:17'),
(2, 'Hari Prasad', 'Hari', '4170ac2a2782a1516fe9e13d7322ae482c1bd594', 2, 'no_image.png', 1, '2025-11-26 08:58:18'),
(5, 'Sonam', 'Sonam', 'c1a28a1e3c1c33eb85b77f586401803656617a60', 3, 'no_image.png', 1, '2025-11-26 19:13:03');

-- --------------------------------------------------------

--
-- Table structure for table `user_groups`
--

CREATE TABLE `user_groups` (
  `id` int(11) NOT NULL,
  `group_name` varchar(150) NOT NULL,
  `group_level` int(11) NOT NULL,
  `group_status` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_groups`
--

INSERT INTO `user_groups` (`id`, `group_name`, `group_level`, `group_status`) VALUES
(1, 'Admin', 1, 1),
(2, 'Special', 2, 1),
(3, 'User', 3, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD KEY `categorie_id` (`categorie_id`),
  ADD KEY `media_id` (`media_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_level` (`user_level`);

--
-- Indexes for table `user_groups`
--
ALTER TABLE `user_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `group_level` (`group_level`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user_groups`
--
ALTER TABLE `user_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `FK_products` FOREIGN KEY (`categorie_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `SK` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `FK_user` FOREIGN KEY (`user_level`) REFERENCES `user_groups` (`group_level`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
