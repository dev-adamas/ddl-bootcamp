-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 08, 2026 at 11:03 PM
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
-- Database: `destiny_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('USER','ADMIN','','') NOT NULL DEFAULT 'USER',
  `otp_code` int(7) UNSIGNED NOT NULL,
  `referral` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `role`, `otp_code`, `referral`, `created_at`, `updated_at`) VALUES
(1, 'okeke jerry', 'judy@austin.com', '$2y$10$UVLCugE7WoMKreAVZCJ4huxLgmp5MdBii6fyIjaEOa5', 'USER', 465199, '', '2026-08-06 00:24:14', '2026-08-06 00:24:14'),
(2, 'Ebere Okereke', 'okereke2014@yahoo.com', '$2y$10$9NCtJ/2gR.iZEjJMbf7/Iuc0RTAFPUjkFNxNtBJ1f0A', 'USER', 235755, '', '2026-08-06 00:29:13', '2026-08-06 00:29:13'),
(3, 'john doe', 'judy@austin.co', '$2y$10$bpS4ay8eKQkT0iYPDQPeGebmUljB1pOfewNU2cUm823', 'USER', 423272, '', '2026-08-06 00:40:37', '2026-08-06 00:40:37'),
(4, 'MELODY FIDELIS', 'botler@gmail.com', '$2y$10$8ljN64GUTpLQQxwKNFfRhuM1miqocKDeISj0CQ9tj0Q', 'USER', 181903, '', '2026-08-06 00:48:12', '2026-08-06 00:48:12'),
(5, 'Ebere Okereke', 'arinze@gmail.com', '$2y$10$DLsadzMemY5EpiXF.FDHhOBVhctKoTuebeEh8Mtyqkj', 'USER', 310805, '', '2026-08-06 00:50:58', '2026-08-06 00:50:58'),
(6, 'Gabriel gabriel', 'gabriel@gmail.com', '$2y$10$Tjtp6HvoRNUBqY0y0WzPYOjtTFpkg6jZIdyNxNTZpcr', 'USER', 876251, '', '2026-08-06 00:52:25', '2026-08-06 00:52:25'),
(7, 'okeke jerry', 'judy@austin.co.uk', '$2y$10$g/voKVJf24SGLPmxtOBnIOCbYAtrGOkx2pW2IGuet6m', 'USER', 201925, '', '2026-08-06 19:49:16', '2026-08-06 19:49:16'),
(11, 'Okoli Marvellous', 'c0652330@gmail.com', '$2y$10$2oTvr5SNMQBVYylRXYoRTexRmz7mjuNwW0tNb5QXzZS', 'USER', 695221, '', '2026-08-06 23:25:36', '2026-08-06 23:25:36'),
(15, 'Kings Adamas', 'andresmart695@gmail.com', '$2y$10$TUgAgXutiuIEB9kwoZLGxu08hegmi5DQ2EKm3skZySL', 'USER', 279102, '', '2026-08-06 23:35:14', '2026-08-06 23:35:14'),
(16, 'okeke jerry', 'judy@austin.com.ml', '$2y$10$uiyb3Bb/eu1doIAVwjH.NOHRwrYvRr4mdbD9C9mR9GJ', 'USER', 132737, '', '2026-08-06 23:37:06', '2026-08-06 23:37:06'),
(17, 'adamas ol', 'greg@gmail.com', '$2y$10$39GohQqAAk6ePxcvQYSXl.Cywhej/4LJifsCiX9vQBT', 'USER', 638621, '', '2026-08-07 23:01:23', '2026-08-07 23:01:23'),
(18, 'judith', 'judith@gmail.com', '$2y$10$jBfpiSsIgn5smVSlqMJ2lO7e5.xZAQwa3oJKSS6CUSp', 'USER', 722788, '', '2026-08-07 23:09:32', '2026-08-07 23:09:32'),
(19, 'okeke jerry', 'jj@gmail.com', '$2y$10$rrul4T1iTvDJcbtxJ5cYa.ZmvvjNA/BhdMii/ldDfOB', 'USER', 909292, '', '2026-08-07 23:31:46', '2026-08-07 23:31:46'),
(20, 'jane doe', 'jane@gmail.com', '$2y$10$khgAqw6mRCWgme95ommBuulEhgc.me.SqS4.3SJYlRb', 'USER', 512889, '', '2026-08-07 23:33:31', '2026-08-07 23:33:31'),
(21, 'modesta', 'modesta14@gmail.com', '$2y$10$rEi/JXZY/cl83GsguxgnnOwyEg9abrRGviDEX4HPnkY', 'USER', 954798, '', '2026-08-07 23:35:35', '2026-08-07 23:35:35'),
(22, 'okeke jerry', 'judy@austin.com.uk', '$2y$10$vYVPOj0rb.UXOT2U.am2PuCWbzOh2SikGzU0REz1xEc', 'USER', 966876, '', '2026-08-08 20:57:22', '2026-08-08 20:57:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
