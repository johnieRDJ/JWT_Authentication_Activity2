-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2026 at 07:37 AM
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
-- Database: `jwt_auth_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `blacklist_tokens`
--

CREATE TABLE `blacklist_tokens` (
  `id` int(11) NOT NULL,
  `token` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blacklist_tokens`
--

INSERT INTO `blacklist_tokens` (`id`, `token`, `created_at`) VALUES
(1, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L2p3dF9hdXRoX2FwaSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Qvand0X2F1dGhfYXBpIiwiaWF0IjoxNzc2NDAyNDYwLCJleHAiOjE3NzY0MDYwNjAsImRhdGEiOnsiaWQiOjMsImZ1bGxuYW1lIjoiSnVhbiBEZWxhIENydXoiLCJlbWFpbCI6Imp1YW43NDQ4NjJAZXhhbXBsZS5jb20ifX0.E3j9yMxxXlvBeMUfm-435XBVj4MSA5KcGbEhZZOsU_8', '2026-04-17 05:07:40'),
(2, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L2p3dF9hdXRoX2FwaSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Qvand0X2F1dGhfYXBpIiwiaWF0IjoxNzc2NDAzNDY5LCJleHAiOjE3NzY0MDcwNjksImRhdGEiOnsiaWQiOjQsImZ1bGxuYW1lIjoiSnVhbiBEZWxhIENydXoiLCJlbWFpbCI6Imp1YW4xNzc2NDAyNzc0Mzc1QGV4YW1wbGUuY29tIn19.wVTrrQ4rTCr2spBZMOXip6QG_l1QgyihNHav8bpn-lk', '2026-04-17 05:31:05');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `created_at`) VALUES
(1, 'John Doe', 'john@example.com', '$2y$10$/ay8cfUyjWs82TD4//pfnuh/nrSZ1wfPNUmV/g22fLJkXg85T73xS', '2026-04-15 14:34:46'),
(2, 'Test User', 'test@example.com', '$2y$10$l6ndEstWVYfUqA7bmKolMO7Ds5rRs1nxlRQw5P/USnJuJoZY1DCYC', '2026-04-15 14:59:54'),
(3, 'Juan Dela Cruz', 'juan744862@example.com', '$2y$10$5APl//Dqs4Tz7k21Nm7k8uWCSYhGGUrXgs63xMn6.knutw6TJfrA6', '2026-04-17 05:07:40'),
(4, 'Juan Dela Cruz', 'juan1776402774375@example.com', '$2y$10$NMDgvqf5Oc6sK5C8FsUWXOW3/6p/7VbT4ClI.HGad2bXA1BNH/3lO', '2026-04-17 05:12:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blacklist_tokens`
--
ALTER TABLE `blacklist_tokens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blacklist_tokens`
--
ALTER TABLE `blacklist_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
