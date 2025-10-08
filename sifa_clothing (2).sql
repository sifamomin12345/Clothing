-- phpMyAdmin SQL Dump
-- version 4.1.12
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Oct 08, 2025 at 09:34 AM
-- Server version: 5.6.16
-- PHP Version: 5.5.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `sifa_clothing`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_tbl`
--

CREATE TABLE IF NOT EXISTS `admin_tbl` (
  `Id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin_tbl`
--

INSERT INTO `admin_tbl` (`Id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE IF NOT EXISTS `attributes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`id`, `name`) VALUES
(1, 'size'),
(2, 'color');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE IF NOT EXISTS `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) DEFAULT '1',
  `added_on` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=10 ;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `product_name`, `price`, `quantity`, `added_on`) VALUES
(6, 6, 15, '', '0.00', 1, '2025-06-12 10:21:53'),
(8, 11, 6, '', '0.00', 1, '2025-06-12 10:56:49'),
(9, 12, 12, '', '0.00', 1, '2025-06-13 07:12:50');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `filepath` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_name` (`category_name`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=10 ;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `description`, `slug`, `filepath`) VALUES
(1, 'Trouser', 'Versatile lower-body garments suitable for casual, formal, or business wear. Available in various styles like chinos, dress pants, joggers, and jeans.', 'trousers', 'uploads/T1.webp'),
(2, 'Kurti', 'comfortble ethnic kurti', 'kurti', 'uploads/6836b4f8d44da_k1.jpg'),
(4, 'Lehenga_Choli', 'Lehenga_Choli', 'Lehenga_Choli', 'uploads/683d7cdf258d5_Lehengacholi.jpg'),
(5, 'Leggings', 'Leggings', 'Leggings', 'uploads/683d836a92091_leggings.jpg'),
(6, 'T-Shirts', 'T-Shirts', 'T-Shirts', 'uploads/683d8b876fab1_tshirt1.png'),
(7, 'Kurta_Set', 'Kurta_Set', 'Kurta_Set', 'uploads/683d8dc8bccb0_kurtasetcat1242424.jpg'),
(9, 'Sari', 'Sari', 'sari', 'uploads/684a886ad1745_sari.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE IF NOT EXISTS `contact_us` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(255) NOT NULL,
  `Message` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `Message` (`Message`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=35 ;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `first_name`, `last_name`, `email`, `phone_number`, `Message`) VALUES
(1, 'manasi', 'singhania', 'manasisinghania@gmail.com', '7867564678', 'Thanks you for such nice collection!'),
(9, 'manasi', 'singhania', 'manasisinghania@gmail.com', '7867564678', 'sdsef'),
(10, 'sita', 'mahajan', 'sita@gmail.com', '8898989889', 'Thank you for such nice collection!'),
(29, 'siya', 'mahan', 'siya@gmail.com', '8878798909', 'dfghdff'),
(30, 'hfgh', 'fhfh', 'hfhfh@gmail.com', '8898989889', 'ghjgj'),
(33, 'rere', 'mahan', 'rere@gmail.cm', '8878798909', 'sdfdes'),
(34, 'rere', 'mahajan', 'rere@gmail.cm', '8898989889', 'rytreergrer');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `amount` decimal(10,2) DEFAULT NULL,
  `status` enum('Pending','Paid','Failed') DEFAULT 'Pending',
  `payment_id` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `fullname`, `email`, `phone`, `address`, `amount`, `status`, `payment_id`, `created_at`) VALUES
(7, 11, 'rere', 'rere@gmail.cm', '8878798909', 'vvv', '1.00', 'Pending', NULL, '2025-06-13 06:49:23'),
(8, 12, 'sifa', 'sifaecs1234@gmail.com', '8878798909', 'karad', '1.00', 'Pending', NULL, '2025-06-13 07:12:56');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE IF NOT EXISTS `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `txnid` varchar(100) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `firstname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `productinfo` text,
  `status` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) DEFAULT NULL,
  `published` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted` tinyint(1) DEFAULT '0',
  `category` varchar(255) DEFAULT NULL,
  `filepath` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=16 ;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `published`, `created_at`, `updated_at`, `deleted`, `category`, `filepath`) VALUES
(1, 'dfgdffd', 'gjgfj', '234.00', 0, '2025-05-30 10:57:59', '2025-06-08 17:38:25', 1, NULL, NULL),
(2, 'Tokyo Women Slim Fit Pleated Trousers', 'Women Slim Fit Pleated Trousers', '70.00', 0, '2025-05-30 12:06:28', '2025-06-04 17:33:56', 0, 'Trousers', 'tokyo trouser.jpg'),
(3, 'Libas Trouser', 'Elegant Office look Trouser', '11.00', 1, '2025-05-30 16:03:12', '2025-05-30 19:28:46', 0, 'Trousers', 'Libas Trouser.png'),
(4, 'blue kurti', 'nice elegant kurti', '111.00', 1, '2025-05-30 19:07:21', '2025-05-30 19:07:24', 0, 'Kurti', 'bluekurti.png'),
(5, 'anouk kurti', 'elegant kurti', '11.00', 1, '2025-05-30 19:08:31', '2025-05-30 19:23:24', 0, 'Kurti', 'anouk printed kurta.jpg'),
(6, 'Aayu Women Relaxed High-Rise Trousers', 'Women Relaxed High-Rise Trousers', '1.00', 1, '2025-05-31 13:27:16', '2025-06-02 17:17:56', 0, 'Trousers', 'aayu women high rise trouser.png'),
(7, 'kundans lehenga', 'kundans lehenga', '1.00', 1, '2025-06-02 15:56:49', '2025-06-08 17:19:57', 0, 'Lehenga_Choli', 'Lehengacholi.jpg'),
(8, 'Bunaai Baby Pink Handpainted Lehenga Set', 'Bunaai Baby Pink Handpainted Lehenga Set', '1.00', 1, '2025-06-02 16:00:15', '2025-06-02 16:58:45', 0, 'Lehenga_Choli', 'bunaai handpainted floral lehenga.png'),
(9, 'shirt', 'shirt', '1.00', 0, '2025-06-02 16:12:44', '2025-06-08 17:38:10', 0, 'T_shirts', 'tshirt1.png'),
(10, 'Leggings', 'white Leggings', '1.00', 1, '2025-06-02 16:27:07', '2025-06-08 17:38:59', 0, 'Leggings', 'leggings.jpg'),
(11, 'Maroon Paisley Zari Embroidered Velvet Bridal Lehenga', 'Maroon Paisley Zari Embroidered Velvet Bridal Lehenga', '1.00', 1, '2025-06-02 16:57:03', '2025-06-02 16:57:06', 0, 'Lehenga_Choli', 'lehenga2.png'),
(12, 'printed t-shirt', 'printed t-shirt', '1.00', 1, '2025-06-02 17:01:53', '2025-06-02 17:12:15', 0, 'T-shirts', 'tshirt1.png'),
(13, 'Straight Blue Kurta & Pant', 'Embroidered Linen Cotton Striped Straight Blue Kurta & Pant', '1.00', 1, '2025-06-02 17:11:14', '2025-06-08 17:38:45', 0, 'Kurta_Set', 'kurtasetcat1242424.jpg'),
(14, 'Embroidered Natural Cotton Solid Straight Kurta Set', 'Embroidered Natural Cotton Solid Straight Kurta Set', '2.00', 1, '2025-06-02 17:20:26', '2025-06-02 17:25:40', 0, 'Kurta_Set', 'kurtaset7.png'),
(15, 'Bunaai Vibrant Green Handpainted Organza Suit', 'Bunaai Vibrant Green Handpainted Organza Suit', '1.00', 1, '2025-06-08 17:17:18', '2025-06-08 17:17:30', 0, 'Kurta_Set', 'Bunaai Vibrant Green Handpainted Organza Suit.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user_tbl`
--

CREATE TABLE IF NOT EXISTS `user_tbl` (
  `userid` int(11) NOT NULL AUTO_INCREMENT,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `emailid` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `address` text,
  `joining_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`userid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=13 ;

--
-- Dumping data for table `user_tbl`
--

INSERT INTO `user_tbl` (`userid`, `firstname`, `lastname`, `emailid`, `password`, `phone_number`, `address`, `joining_date`) VALUES
(1, 'manasi', 'mehra1', 'manasimehra@gmail.com', '$2y$10$eOBBMpih2cUSiG0Fx/qvZecGdvxeGjFvnx1H2XkgG4arPPhRHNVry', NULL, NULL, '2025-05-23 15:27:55'),
(2, 'sita', 'mahajan', 'sita@gmail.com', '$2y$10$ozrtdrh7T56xiA0tFfGdge6lUywp1kedr96G/5ALkeVYo.xf.YrRW', NULL, NULL, '2025-05-23 15:29:00'),
(3, 'kiara', 'mahani', 'kiaramahani@gmail.com', '$2y$10$cmaTEIHYvkRaRS4Vx/qtx.RO/yqjvdDIFN4iHnCRkHoyYX7naa6Ea', NULL, NULL, '2025-05-23 15:33:48'),
(4, 'tanushree', 'mahajan', 'tanushree@gmail.com', '$2y$10$fdW0LhAxxl9Nz0Duffjtx.Dsiea9XbMYqpGWZZQ763Z8tS4Vzrbdm', NULL, NULL, '2025-05-23 15:37:28'),
(6, 'siya', 'mahan', 'siya@gmail.com', '$2y$10$2Y4CuZlPw8eTiw5bN30KAuejCQoBpItc8elFuHFo9DzEg06FtKSva', '6677993313', NULL, '2025-05-23 16:41:07'),
(7, 'gjdj', 'htrghr', 'eedgfd@gmail.com', '$2y$10$vc0Ej2xNl/W32Q7Ds.Hkge1N15HrlJWjloa.kJzw4UHsoKv4c./d6', NULL, NULL, '2025-05-23 17:02:33'),
(8, 'ghjj', 'yyyyy', 'iytyury@gmail.com', '$2y$10$ynKSnzBszvm1gW3j00IreepoREPiJjDLupZBnA3q61v51ic9IPk4i', NULL, NULL, '2025-05-23 17:10:52'),
(10, 'tanushrii', 'mahajani', 'tanushreemahajanii@gmail.com', '$2y$10$xaKimUvC4B2PyRAAzv4ILOtex1jih04KB6A4RxKcCj2xEP29eZaOe', '8898989889', NULL, '2025-05-23 18:15:25'),
(11, 'rere', 'yrey', 'rere@gmail.cm', '$2y$10$fW0kL4fTwm7SHZifqmXMQee1bXE.R1BBMoocIvqjf5mtU1mXvMCmK', '8878798909', NULL, '2025-06-12 16:26:23'),
(12, 'sifa', 'mahajan', 'sifaecs1234@gmail.com', '$2y$10$DqmcYS26bomgqykk8DZfKuO8slwvUAEroH23VBeAMZ.KCU4HDabme', '8878798909', NULL, '2025-06-13 12:42:36');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `description` text,
  `price` decimal(10,2) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=29 ;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `product_name`, `description`, `price`, `image_url`) VALUES
(13, 10, 12, 'printed t-shirt', 'printed t-shirt', '1.00', 'http://localhost:8080/Sifa_Clothing/uploads/tshirt1.png'),
(24, 6, 14, 'Embroidered Natural Cotton Solid Straight Kurta Set', 'Embroidered Natural Cotton Solid Straight Kurta Set', '2.00', 'http://localhost:8080/Sifa_Clothing/uploads/kurtaset7.png'),
(27, 6, 13, 'Straight Blue Kurta & Pant', 'Embroidered Linen Cotton Striped Straight Blue Kurta & Pant', '1.00', 'http://localhost:8080/Sifa_Clothing/uploads/kurtasetcat1242424.jpg'),
(28, 6, 11, 'Maroon Paisley Zari Embroidered Velvet Bridal Lehenga', 'Maroon Paisley Zari Embroidered Velvet Bridal Lehenga', '1.00', 'http://localhost:8080/Sifa_Clothing/uploads/lehenga2.png');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_tbl` (`userid`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
