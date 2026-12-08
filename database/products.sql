-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 06:11 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `welljal`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `details` varchar(500) NOT NULL,
  `price` int(100) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `details`, `price`, `image`) VALUES
(5, 'water pump', 'Water Pump', 'Reliable water pump designed for efficient water transfer and dependable performance.', 35000, 'product_6aa22457952cc0.11318119.jpg'),
(7, ' V4 Submersible Pump Set', 'Submersible Pumps Sets', 'Reliable V4 submersible pump set designed for efficient water supply and dependable performance.', 20000, 'product_6aae13e0252793.72292016.jpg'),
(8, 'v6_pump.jpg', 'Submersible Pumps Sets', 'very fast', 25000, 'product_6aae143b9b2c35.51897153.jpg'),
(9, 'v8_pump.jpg', 'Submersible Pumps Sets', 'reefref', 30000, 'product_6aae145e0fda57.90846501.jpg'),
(10, '5 hp', 'Open Well Sets', 'hige cnnjcn', 150000, 'product_6aae682d64d594.83861082.jpg'),
(11, '7.5 hp', 'Open Well Sets', 'best qulity set', 20000, 'product_6aae6a325e2a54.34972537.jpg'),
(12, '10 hp', 'Open Well Sets', 'best reult', 9000, 'product_6aae6a69b81874.67907162.jpg'),
(13, '15 hp', 'Open Well Sets', 'best and quality powerfull', 13000, 'product_6aae6ac413b520.55336569.jpg'),
(14, 'brake_motor', 'Induction Motor', 'it Quick stopping & control.', 80000, 'product_6aafc979c1f603.35371687.jpg'),
(15, 'high_speed', 'Induction Motor', 'Industrial & agriculture — Fast operation.', 9000, 'product_6aafc9e1548341.39612666.jpg'),
(16, '1 HP – 2 HP Centrifugal Monoblock Pump', 'Centrifugal Monoblock Pump', 'Reliable centrifugal monoblock pump suitable for residential water supply and agricultural applications.', 14000, 'product_6aafca51c72541.25426223.jpg'),
(17, 'self priming', 'Pressure Pump', 'Easy suction & water lifting.', 22000, 'product_6aafcad968f836.23258348.jpg'),
(18, ' Water Pressure Booster Pump', 'Pressure Pump', 'Efficient booster pump designed to improve water pressure for residential and commercial water supply systems.', 21000, 'product_6ab09c66119093.09740887.jpg'),
(19, ' Diaphragm Pressure Pump', 'Pressure Pump', 'Reliable diaphragm pump designed for dependable water transfer and pressure applications.', 33000, 'product_6ab09cef7856d8.58729755.jpg'),
(20, '0.5 HP – 1 HP Centrifugal Monoblock Pump', 'Centrifugal Monoblock Pump', 'Compact and efficient pump suitable for domestic water supply and small agricultural applications.', 5000, 'product_6ab200249f9eb1.42627315.jpg'),
(21, '7.5 HP – 10 HP Centrifugal Monoblock Pump', 'Centrifugal Monoblock Pump', 'Powerful pump designed for agricultural and industrial water supply applications.', 90000, 'product_6ab2004d890db9.87983485.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
