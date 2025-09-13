-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 12, 2025 at 09:19 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bakery`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `order_item` varchar(255) NOT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `address`, `contact`, `order_item`, `status`) VALUES
(6, 'Rezanul', 'uttora', '0147856985', 'Cake', 'Pending'),
(7, 'Nirob', 'Kuril', '01759854126', 'Biscuits', 'Delivered'),
(8, 'Hamim', 'Kuril, AIUB gate', '0170000000', 'Sweets', 'Pending'),
(9, 'Nobony', 'Basabo', '01511405405', 'Cake', 'On the way');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(128) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password`, `role`) VALUES
(31, 'ss', 'ss', 'ss@gmail.com', '$2y$10$vSjNv7yauypHJ9XcYa9PmuAZIKhN0LDRXvuld86WCCh30SGZ5E9I2', 'delivery'),
(32, 'aa', 'aa', 'aa@gmail.com', '$2y$10$KztyUNw8E4CtWxzhJDveruYhG8IGBfFyRmJk1ws4P1ySvynsE8l7W', 'delivery'),
(33, 'Mahatab', 'mahatab', 'mahatab@gmail.com', '$2y$10$XfMg5F3FRnEwy3VvUGf.IueHFlzvivwgg0.So0bQlmZUkbGrZ6RDC', 'delivery'),
(34, 'Mahatab', 'mahatab', 'mahatab@gmail.com', '$2y$10$56IUjSu2P9Nt6RLSBwkFge0gtSbei3rel1uj6WBiDsAFsH7Rmfkxq', 'delivery'),
(35, 'adsf', 'adsf', 'adf@sdfgh.dfg', '$2y$10$LQQabdrLhpO1/jcSPf.qfeAlyd1DTYYmFfNvbwc6vu/a0p0OXsxJ.', 'delivery'),
(36, 'mahataf', '45hhf', '123@gmail.com', '$2y$10$2f/04IfKGUDZug4z9VNQ5eJbg47E1H55K8ysry7bWJGT7LuY8xCG6', 'delivery'),
(37, 'messi', 'messi', 'messi@gmail.com', '$2y$10$zYDL9a3pYeCskGxbobjHaOG44ENNM6c334hu1r/b57irhH0lyifTy', 'delivery');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
