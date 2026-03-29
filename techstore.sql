-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 29, 2026 at 10:11 PM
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
-- Database: `techstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `session_id`, `product_id`, `quantity`) VALUES
(21, '08rstrdk3eqo2g8a36lb650400', 1, 1),
(22, '08rstrdk3eqo2g8a36lb650400', 3, 1),
(23, '08rstrdk3eqo2g8a36lb650400', 4, 1),
(28, 'u9oat8152rsgpnihp9839c94es', 5, 1),
(41, '', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`items`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `email`, `phone`, `address`, `total`, `items`, `created_at`) VALUES
(1, 'Nada Hosni', 'nadahosnic4@gmail.com', '01148425857', 'بني سويف مركز اهناسيا', 1494.99, '[{\"id\":6,\"session_id\":\"08rstrdk3eqo2g8a36lb650400\",\"product_id\":6,\"quantity\":1,\"name\":\"Mac Mini M2 Pro\",\"price\":\"1299.99\",\"image\":\"macmini.jpg\"}]', '2026-03-26 14:44:43'),
(2, 'Nada Hosni', 'nadahosnic4@gmail.com', '01148425857', 'بني سويف\r\n', 3909.97, '[{\"id\":8,\"session_id\":\"08rstrdk3eqo2g8a36lb650400\",\"product_id\":5,\"quantity\":1,\"name\":\"Apple Watch Ultra 2\",\"price\":\"799.99\",\"image\":\"watch.jpg\"},{\"id\":9,\"session_id\":\"08rstrdk3eqo2g8a36lb650400\",\"product_id\":6,\"quantity\":1,\"name\":\"Mac Mini M2 Pro\",\"price\":\"1299.99\",\"image\":\"macmini.jpg\"},{\"id\":10,\"session_id\":\"08rstrdk3eqo2g8a36lb650400\",\"product_id\":1,\"quantity\":1,\"name\":\"iPhone 15 Pro Max\",\"price\":\"1299.99\",\"image\":\"iphone.jpg\"}]', '2026-03-26 14:50:18'),
(3, 'Nada Hosni', 'nadahosnic4@gmail.com', '01148425857', 'bns', 2989.98, '[{\"id\":11,\"session_id\":\"08rstrdk3eqo2g8a36lb650400\",\"product_id\":1,\"quantity\":2,\"name\":\"iPhone 15 Pro Max\",\"price\":\"1299.99\",\"image\":\"iphone.jpg\"}]', '2026-03-26 14:56:07'),
(4, 'Nada Hosni', 'nadahosnic4@gmail.com', '01148425857', 'بنس', 21792.28, '[{\"id\":15,\"session_id\":\"08rstrdk3eqo2g8a36lb650400\",\"product_id\":4,\"quantity\":1,\"name\":\"AirPods Pro 2\",\"price\":\"249.99\",\"category\":\"Accessories\",\"image\":\"airpods.jpg\",\"full_image\":\"\\/uploads\\/airpods.jpg\"},{\"id\":14,\"session_id\":\"08rstrdk3eqo2g8a36lb650400\",\"product_id\":5,\"quantity\":13,\"name\":\"Apple Watch Ultra 2\",\"price\":\"799.99\",\"category\":\"Wearables\",\"image\":\"watch.jpg\",\"full_image\":\"\\/uploads\\/watch.jpg\"},{\"id\":13,\"session_id\":\"08rstrdk3eqo2g8a36lb650400\",\"product_id\":3,\"quantity\":3,\"name\":\"iPad Pro M4\",\"price\":\"1099.99\",\"category\":\"Tablet\",\"image\":\"ipad.jpg\",\"full_image\":\"\\/uploads\\/ipad.jpg\"},{\"id\":12,\"session_id\":\"08rstrdk3eqo2g8a36lb650400\",\"product_id\":2,\"quantity\":2,\"name\":\"MacBook Pro M3\",\"price\":\"2499.99\",\"category\":\"Laptop\",\"image\":\"macbook.jpg\",\"full_image\":\"\\/uploads\\/macbook.jpg\"}]', '2026-03-27 00:31:32'),
(5, 'Nada Hosni', 'nadahosnic4@gmail.com', '01148425857', 'بنسسسسسسسسسسسسسسسسسس', 4427.47, '[{\"id\":20,\"session_id\":\"08rstrdk3eqo2g8a36lb650400\",\"product_id\":2,\"quantity\":1,\"name\":\"MacBook Pro M3\",\"price\":\"2499.99\",\"image\":\"macbook.jpg\",\"category\":\"Laptop\",\"full_image\":\"assets\\/images\\/macbook.jpg\"},{\"id\":19,\"session_id\":\"08rstrdk3eqo2g8a36lb650400\",\"product_id\":4,\"quantity\":1,\"name\":\"AirPods Pro 2\",\"price\":\"249.99\",\"image\":\"airpods.jpg\",\"category\":\"Accessories\",\"full_image\":\"assets\\/images\\/airpods.jpg\"},{\"id\":18,\"session_id\":\"08rstrdk3eqo2g8a36lb650400\",\"product_id\":3,\"quantity\":1,\"name\":\"iPad Pro M4\",\"price\":\"1099.99\",\"image\":\"ipad.jpg\",\"category\":\"Tablet\",\"full_image\":\"assets\\/images\\/ipad.jpg\"}]', '2026-03-27 00:45:28'),
(6, 'Nada Hosni', 'nadahosnic4@gmail.com', '01148425857', 'بنس', 2472.47, '[{\"id\":27,\"session_id\":\"u9oat8152rsgpnihp9839c94es\",\"product_id\":5,\"quantity\":1,\"name\":\"Apple Watch Ultra 2\",\"price\":\"799.99\",\"image\":\"watch.jpg\",\"category\":\"Wearables\",\"full_image\":\"assets\\/images\\/watch.jpg\"},{\"id\":26,\"session_id\":\"u9oat8152rsgpnihp9839c94es\",\"product_id\":3,\"quantity\":1,\"name\":\"iPad Pro M4\",\"price\":\"1099.99\",\"image\":\"ipad.jpg\",\"category\":\"Tablet\",\"full_image\":\"assets\\/images\\/ipad.jpg\"},{\"id\":25,\"session_id\":\"u9oat8152rsgpnihp9839c94es\",\"product_id\":4,\"quantity\":1,\"name\":\"AirPods Pro 2\",\"price\":\"249.99\",\"image\":\"airpods.jpg\",\"category\":\"Accessories\",\"full_image\":\"assets\\/images\\/airpods.jpg\"}]', '2026-03-28 11:31:26'),
(7, 'Nada Hosni', 'nadahosnic4@gmail.com', '01148425857', 'bns', 2127.47, '[{\"id\":30,\"session_id\":\"\",\"product_id\":4,\"quantity\":1,\"name\":\"AirPods Pro 2\",\"price\":\"249.99\",\"image\":\"airpods.jpg\",\"category\":\"Accessories\",\"full_image\":\"assets\\/images\\/airpods.jpg\"},{\"id\":29,\"session_id\":\"\",\"product_id\":5,\"quantity\":2,\"name\":\"Apple Watch Ultra 2\",\"price\":\"799.99\",\"image\":\"watch.jpg\",\"category\":\"Wearables\",\"full_image\":\"assets\\/images\\/watch.jpg\"}]', '2026-03-28 18:07:50'),
(8, 'Nada Hosni', 'nadahosnic4@gmail.com', '01148425857', 'bns', 4139.98, '[{\"id\":32,\"session_id\":\"\",\"product_id\":3,\"quantity\":1,\"name\":\"iPad Pro M4\",\"price\":\"1099.99\",\"image\":\"ipad.jpg\",\"category\":\"Tablet\",\"full_image\":\"assets\\/images\\/ipad.jpg\"},{\"id\":31,\"session_id\":\"\",\"product_id\":2,\"quantity\":1,\"name\":\"MacBook Pro M3\",\"price\":\"2499.99\",\"image\":\"macbook.jpg\",\"category\":\"Laptop\",\"full_image\":\"assets\\/images\\/macbook.jpg\"}]', '2026-03-28 18:50:26'),
(9, 'Nada Hosni', 'nadahosnic4@gmail.com', '01148425857', ',kkkkkk', 1782.48, '[{\"id\":34,\"session_id\":\"\",\"product_id\":4,\"quantity\":1,\"name\":\"AirPods Pro 2\",\"price\":\"249.99\",\"image\":\"airpods.jpg\",\"category\":\"Accessories\",\"full_image\":\"assets\\/images\\/airpods.jpg\"},{\"id\":33,\"session_id\":\"\",\"product_id\":1,\"quantity\":1,\"name\":\"iPhone 15 Pro Max\",\"price\":\"1299.99\",\"image\":\"iphone.jpg\",\"category\":\"Mobile\",\"full_image\":\"assets\\/images\\/iphone.jpg\"}]', '2026-03-28 19:46:49'),
(10, 'Nada Hosni', 'nadahosnic4@gmail.com', 'ddddddddddddd', 'rrrrrrrrrrrrrr', 1494.99, '[{\"id\":35,\"session_id\":\"\",\"product_id\":1,\"quantity\":1,\"name\":\"iPhone 15 Pro Max\",\"price\":\"1299.99\",\"image\":\"iphone.jpg\",\"category\":\"Mobile\",\"full_image\":\"assets\\/images\\/iphone.jpg\"}]', '2026-03-28 20:57:48'),
(11, 'Nada Hosni', 'nadahosnic4@gmail.com', '011125444484', 'BNS', 287.49, '[{\"id\":37,\"session_id\":\"\",\"product_id\":4,\"quantity\":1,\"name\":\"AirPods Pro 2\",\"price\":\"249.99\",\"image\":\"airpods.jpg\",\"category\":\"Accessories\",\"full_image\":\"assets\\/images\\/airpods.jpg\"}]', '2026-03-28 21:06:39'),
(12, 'Nada Hosni', 'nadahosnic4@gmail.com', '011125444484', 'BNS', 1782.48, '[{\"id\":40,\"session_id\":\"\",\"product_id\":1,\"quantity\":1,\"name\":\"iPhone 15 Pro Max\",\"price\":\"1299.99\",\"image\":\"iphone.jpg\",\"category\":\"Mobile\",\"full_image\":\"assets\\/images\\/iphone.jpg\"},{\"id\":39,\"session_id\":\"\",\"product_id\":4,\"quantity\":1,\"name\":\"AirPods Pro 2\",\"price\":\"249.99\",\"image\":\"airpods.jpg\",\"category\":\"Accessories\",\"full_image\":\"assets\\/images\\/airpods.jpg\"}]', '2026-03-28 21:57:05');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `stock` int(11) DEFAULT 10
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `description`, `category`, `stock`) VALUES
(1, 'iPhone 15 Pro Max', 1299.99, 'iphone.jpg', 'أحدث آيفون مع A17 Pro', 'Mobile', 50),
(2, 'MacBook Pro M3', 2499.99, 'macbook.jpg', '16\" M3 Max أداء فائق', 'Laptop', 25),
(3, 'iPad Pro M4', 1099.99, 'ipad.jpg', '12.9\" OLED ممتازة', 'Tablet', 30),
(4, 'AirPods Pro 2', 249.99, 'airpods.jpg', 'إلغاء ضوضاء نشط', 'Accessories', 100),
(5, 'Apple Watch Ultra 2', 799.99, 'watch.jpg', 'GPS ورياضية متينة', 'Wearables', 40),
(6, 'Mac Mini M2 Pro', 1299.99, 'macmini.jpg', 'حاسوب صغير قوي', 'Desktop', 20);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
