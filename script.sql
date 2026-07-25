-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql211.infinityfree.com
-- Generation Time: Jul 25, 2026 at 01:23 AM
-- Server version: 11.4.12-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_42433836_oceanwave_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Women\'s Swimwear', 'women'),
(2, 'Men\'s Swimwear', 'men'),
(3, 'Kids\' Swimwear', 'kids'),
(4, 'Accessories', 'adult'),
(5, 'Swimming Goggles', 'goggles'),
(6, 'Diving Masks', 'masks');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `fullname` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `username`, `fullname`, `phone`, `address`, `payment_method`, `total_price`, `created_at`, `status`) VALUES
(1, NULL, 'luong the long', '.30165165165', '96 van minh', 'COD', '13.50', '2026-07-04 15:00:39', 'Approved'),
(2, 'hieptk', 'hiep', '05646548985', '55 van minh', 'COD', '35.99', '2026-07-04 15:33:10', 'Approved'),
(3, 'hieptk', 'hiep', '03165465448', '35 duc dien', 'COD', '77.99', '2026-07-04 18:31:39', 'Approved'),
(4, 'hieptk', 'hiep', '3164684988', '38 tran dai nghĩa', 'COD', '108.49', '2026-07-04 18:52:18', 'Approved'),
(5, 'thails', 'chu tam thai', '0646489748', 'so 2 tam thanh , lang son', 'COD', '97.49', '2026-07-17 14:18:53', 'Approved'),
(6, 'hieptk', 'hiep thanh', '0161646787', '45 phan trong phung', 'COD', '8.49', '2026-07-17 16:39:55', 'Approved'),
(7, 'hieptk', 'thanh hiep', '05465489488', '45 vu trong phung', 'COD', '86.48', '2026-07-17 16:42:22', 'Approved'),
(11, 'lientk', 'lien', '0365465138', 'su pham lang son', 'COD', '73.99', '2026-07-17 20:13:14', 'Approved'),
(12, 'lientk', 'lien nong', '0316448986', 'su pham lang son', 'COD', '55.50', '2026-07-17 20:48:59', 'Approved'),
(13, 'lientk', 'lien thanh', '0261651653', 'lang son', 'COD', '35.99', '2026-07-17 21:36:52', 'Approved'),
(14, NULL, '1', '2', '3', 'Bank Transfer', '25.50', '2026-07-18 04:27:01', 'Approved'),
(15, NULL, 'Dizz Chuyen', '8918123123', 'Le Duan', 'Bank Transfer', '25.50', '2026-07-19 09:43:19', 'Approved'),
(16, 'lientk', 'lien thanh', '03212646466', 'lang son', 'COD', '25.49', '2026-07-22 01:49:18', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_title` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `product_title`, `price`, `quantity`) VALUES
(1, 1, 7, 'Kids Cartoon One-Piece Swimsuit / Sunsuit', '13.50', 1),
(2, 2, 4, 'Men\'s Professional Thermal Wetsuit Full Body', '35.99', 1),
(3, 3, 3, 'Speedo Women\'s Endurance+ Swim Top - SP3503', '42.00', 1),
(4, 3, 4, 'Men\'s Professional Thermal Wetsuit Full Body', '35.99', 1),
(5, 4, 2, 'Korean Style Slim Fit Swimsuit for Women', '24.50', 1),
(6, 4, 12, 'Anti-Leak Snorkel Mask Full Face 180 Degree', '38.99', 1),
(7, 4, 11, 'Professional Panoramic Scuba Diving Mask', '45.00', 1),
(8, 5, 0, 'Speedo Women\'s Endurance+ Swim Top - SP3503', '42.00', 1),
(9, 5, 0, 'Men\'s Professional Thermal Wetsuit Full Body', '35.99', 1),
(10, 5, 18, 'Zoggs Kids Cartoon Sunsuit', '19.50', 1),
(11, 6, 8, 'Waterproof Silicone Swim Cap Hair Protection', '4.50', 1),
(12, 6, 10, 'Safety Inflatable Arm Bands Floats for Toddlers', '3.99', 1),
(13, 7, 8, 'Waterproof Silicone Swim Cap Hair Protection', '4.50', 1),
(14, 7, 10, 'Safety Inflatable Arm Bands Floats for Toddlers', '3.99', 1),
(15, 7, 3, 'Speedo Women\'s Endurance+ Swim Top - SP3503', '42.00', 1),
(16, 7, 4, 'Men\'s Professional Thermal Wetsuit Full Body', '35.99', 1),
(18, 11, 0, 'Korean Style Slim Fit Swimsuit for Women', '24.50', 1),
(19, 11, 0, 'Men\'s Professional Thermal Wetsuit Full Body', '35.99', 1),
(20, 11, 0, 'Kids Cartoon One-Piece Swimsuit / Sunsuit', '13.50', 1),
(21, 12, 0, 'Speedo Women\'s Endurance+ Swim Top - SP3503', '42.00', 1),
(22, 12, 0, 'Kids Cartoon One-Piece Swimsuit / Sunsuit', '13.50', 1),
(23, 13, 4, 'Men\'s Professional Thermal Wetsuit Full Body', '35.99', 1),
(24, 14, 2, 'Korean Style Slim Fit Swimsuit for Women', '25.50', 1),
(25, 15, 0, 'Korean Style Slim Fit Swimsuit for Women', '25.50', 1),
(26, 16, 6, 'Men\'s Stretch Quick Dry Swim Trunks', '11.99', 1),
(27, 16, 7, 'Kids Cartoon One-Piece Swimsuit / Sunsuit', '13.50', 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `price_new` decimal(10,2) NOT NULL,
  `price_old` decimal(10,2) DEFAULT NULL,
  `discount` int(11) DEFAULT NULL,
  `image_url` text DEFAULT NULL,
  `rating_count` int(11) DEFAULT 0,
  `category_id` int(11) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `title`, `price_new`, `price_old`, `discount`, `image_url`, `rating_count`, `category_id`, `description`) VALUES
(1, 'Women\'s Long Sleeve UV Protection Rash Guard - QA076', '29.99', '54.99', 45, 'https://kinhboi.com/wp-content/themes/yootheme/cache/a4/O1CN01WER99m1idjcrExDay_936084436-0-cib-copy-a4ff7d06.webp', 0, 1, 'Professional long-sleeve rash guard with high-stretch fabric. Offers superior UPF 50+ UV protection, ideal for surfing, snorkeling, and water sports.'),
(2, 'Korean Style Slim Fit Swimsuit for Women', '25.50', '36.99', 34, 'https://img4.dhresource.com/webp/m/0x0/f3/albu/km/s/14/40388b0f-656c-4bee-874f-a49966bb115e.jpg', 0, 1, 'Elegant Korean-style slim-fit swimsuit with a trendy plaid pattern. Designed to flatter your silhouette while providing excellent comfort and mobility.'),
(3, 'Speedo Women\'s Endurance+ Swim Top - SP3503', '42.00', '59.00', 29, 'https://www.calunea.com/media/catalog/product/cache/1443ea1331529ec14c6e9d6f116a0fd8/f/k/fks045l_splat_spot_32.jpg', 0, 1, 'High-performance women\'s swim top by Speedo. Built with 100% chlorine-resistant Endurance+ fabric for maximum durability and color retention.'),
(4, 'Men\'s Professional Thermal Wetsuit Full Body', '35.99', '49.50', 27, 'https://m.media-amazon.com/images/I/61JnIA+mL5L._AC_SY300_SX300_QL70_FMwebp_.jpg', 0, 2, 'Men\'s professional full-body thermal wetsuit. Engineered with advanced insulating materials to provide optimal warmth and flexibility in cold-water conditions.'),
(5, 'Premium Anti-Fog Mirror Coating Swim Goggles', '15.00', '17.99', 15, 'https://down-vn.img.susercontent.com/file/vn-11134201-820l4-mestiih118uf16@resize_w900_nl.webp', 12, 4, 'Premium anti-fog swim goggles with advanced mirror coating. Provides a crystal-clear 180-degree field of view and maximum glare protection for outdoor swimming.'),
(6, 'Men\'s Stretch Quick Dry Swim Trunks', '11.99', '14.99', 20, 'https://m.media-amazon.com/images/I/71DrqkloINL._AC_SY741_.jpg', 5, 2, 'Stylish men\'s swim trunks featuring high-performance quick-dry fabric. Includes an athletic fit, adjustable waistband, and secure side pockets for convenience.'),
(7, 'Kids Cartoon One-Piece Swimsuit / Sunsuit', '13.50', '19.00', 30, 'https://img.kwcdn.com/product/fancy/5a0e1ff1-3a80-4b8b-8e7c-a818acbb2c8e.jpg?imageView2/2/w/800/q/70/format/avif', 18, 3, 'Adorable cartoon-print one-piece sunsuit for toddlers. Features integrated soft-foam floatation aids to ensure safety and build confidence in the water.'),
(8, 'Waterproof Silicone Swim Cap Hair Protection', '4.50', '5.00', 10, 'https://ke.jumia.is/unsafe/fit-in/680x680/filters:fill(white)/product/42/7014872/1.jpg?1585', 2, 4, 'Durable, high-elasticity waterproof silicone swim cap. Designed to protect hair from chlorine damage while maintaining a smooth, hydrodynamic shape.'),
(9, 'Sexy Two-Piece Bikini Set Beach Vacation Wear', '19.50', '29.99', 35, 'https://m.media-amazon.com/images/I/51ifHsEyKxL._AC_SX342_SY445_QL70_FMwebp_.jpg', 9, 1, 'Chic two-piece bikini set with adjustable straps for a customized fit. A must-have beach vacation essential that combines style and comfort.'),
(10, 'Safety Inflatable Arm Bands Floats for Toddlers', '3.99', '7.99', 50, 'https://m.media-amazon.com/images/I/71dkPrU6aEL._AC_SX679_.jpg', 15, 3, 'Safety-first inflatable arm bands for toddlers. Provides excellent stability and buoyancy to help young children learn to swim safely.'),
(11, 'Professional Panoramic Scuba Diving Mask', '45.00', '60.00', 25, 'https://i.ebayimg.com/images/g/GpYAAeSwDxNnqT5h/s-l960.webp', 8, 6, 'Professional panoramic scuba diving mask with ultra-clear tempered glass lenses. Offers a wide 180-degree view and a soft, leak-proof silicone skirt.'),
(12, 'Anti-Leak Snorkel Mask Full Face 180 Degree', '38.99', '49.99', 22, 'https://images.prom.ua/249281794_w640_h640_polnolitsevaya-maska-ots.jpg', 14, 6, 'Innovative full-face 180-degree snorkel mask. Features advanced anti-leak and anti-fog technology, allowing for natural nose and mouth breathing underwater.'),
(13, 'Premium Tempered Glass Diving Mask with Gopro Mount', '29.99', NULL, NULL, 'https://down-vn.img.susercontent.com/file/vn-11134201-7ras8-mdt4jcnwger0d1@resize_w900_nl.webp', 3, 6, 'High-grade tempered glass diving mask featuring a sturdy built-in universal GoPro mount. Perfect for capturing breathtaking underwater adventures hands-free.'),
(18, 'Zoggs Kids Cartoon Sunsuit', '19.50', NULL, NULL, 'https://swimweargalore.com/cdn/shop/files/ZOG463842CRSU.440-Zoggs-Boys-Crocodile-Surfer-Sunsuit.jpg?v=1712814137&width=960', 0, 4, 'Premium UV protection sunsuit for toddlers. Designed with high-quality, quick-drying fabric to keep your kids comfortable and safe all day long.\r\n\r\nFeatures:\r\n- Excellent UPF 50+ sun protection.\r\n- Soft and breathable fabric with max stretch.\r\n- Fun and colorful cartoon graphics that kids love.');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`) VALUES
(1, 'admin'),
(2, 'user');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `username`, `password`, `phone`, `created_at`) VALUES
(2, 'long@gmail.com', 'longtkls', '123Longtk@', '0559884384', '2026-07-02 12:06:16'),
(3, 'hiep@gmail.com', 'hieptk', '123Hiep@', '05646548985', '2026-07-02 12:07:27'),
(4, 'thaitk@gmail.com', 'thails', '123Thai@1', '03264984885', '2026-07-02 12:08:33'),
(5, 'phuong@gmail.com', 'phuongtk1', 'Phuong123@', '03165465448', '2026-07-04 13:14:21'),
(6, 'thanhtk@gmail.com', 'thanhtk123', 'Thanh123@', '0315649487', '2026-07-04 13:14:57'),
(7, 'lien@gmail.com', 'lientk', '123Lien@', '0361646787', '2026-07-17 17:48:31'),
(8, 'teest@gmail.com', 'a', 'Loan@123', '0975199987', '2026-07-22 00:44:33');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES
(2, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `order_id_2` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`user_id`,`role_id`),
  ADD KEY `role_id` (`role_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `role_id_2` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_categories` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `fk_user_roles_roles` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user_roles_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
