-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 11, 2025 at 05:49 AM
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
-- Database: `operasi`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `alamat` text,
  `bio` text,
  `images` varchar(255) NOT NULL,
  `phone` int NOT NULL,
  `level` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `nama`, `email`, `password`, `alamat`, `bio`, `images`, `phone`, `level`) VALUES
(1, 'Karina Linette Smith', 'admin@mail.com', '$2y$10$5yBv.34CVQgCzI7BCBejOOuI.MD3JJ0maODrbbReuy0HQ9sgtMxUi', '', '', 'jini2.jpg', 8489, 100);

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` int NOT NULL,
  `image` varchar(255) NOT NULL,
  `title_banner` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `image`, `title_banner`, `description`) VALUES
(4, 'livingroom.jpg', 'Daily Cleaning Service', 'Let\'s Clean Under a Days'),
(5, 'room-cleaning4.jpg', 'Carpentry Service Super', 'A Profesional Carpentry Work'),
(6, 'ac.jpg', 'AC Engineering ', 'Professional AC Clean & Dry');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `category` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category`, `image`, `status`) VALUES
(14, 'AC Service', 'zaky-sigit-OknAQDVCKAY-unsplash.jpg', 1),
(15, 'Cleaner Supplies', 'pexels-greta-hoffman-9475737.jpg', 1),
(16, 'AC Repaired', 'harga-servis-ac.png', 1),
(17, 'Carpentry', 'julie-molliver-Z3vFp7szCAY-unsplash.jpg', 1),
(18, 'Daily Cleaning', 'jess-zoerb-FCSzfjEB87k-unsplash.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int NOT NULL,
  `price` int NOT NULL,
  `complete_estimated` int NOT NULL,
  `unit` int NOT NULL,
  `image` varchar(255) NOT NULL,
  `type` int NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `name`, `category_id`, `price`, `complete_estimated`, `unit`, `image`, `type`, `description`) VALUES
(4, 'Daily Cleaning Standart', 18, 120000, 1, 2, '5.jpg', 1, 'lorem sisinfasm sagajk sga smgnasignaskg as gaksngaisb galks gaskgaoisgbasg am,s oaksngujas , oiaskgnasg ams gioasghams gm, goiasga sg,lmaosikg as g,'),
(5, 'Installasi AC Standar', 14, 60000, 3, 1, 'zaky-sigit-OknAQDVCKAY-unsplash.jpg', 1, 'LASORTMOSTNAS  OASTMOTJAS OMTOASMTO OMASOTMOASNT AOSLMOAS G OASMFOASNIOG S'),
(6, 'Clorox Premium Wipes', 15, 200000, 0, 1, 'images_(1).jpeg', 2, 'xfasfasfasfsf'),
(7, 'Clorox Cleaner', 15, 250000, 0, 1, 'ee6fc045729a0309e9dd248930e9a994.jpeg', 2, 'sadasdaasdas'),
(8, 'Purple Power Cleaning', 15, 120000, 0, 2, '71qd3B98KbL.jpg', 2, 'asdasdasd'),
(9, 'Carpentry Standart', 17, 20000, 2, 2, 'julie-molliver-Z3vFp7szCAY-unsplash.jpg', 1, 'sfasfasff');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `alamat` text,
  `bio` varchar(255) DEFAULT NULL,
  `images` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `level` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `alamat`, `bio`, `images`, `phone`, `level`) VALUES
(7, 'Jordan Fish', 'fish@mail.com', '$2y$10$vkBRBXcsFKtuJQfQUK2lYO0Owah.Yz5vpLTlSC0dq9hSVq8Xip8gS', NULL, NULL, '1741486675.png', '93838', 1),
(8, 'Json Mraz', 'json@mail.com', '$2y$10$vCZnrWHXFo1FepP.p6gu6OYiZFhMZMmH0pOJRkhDdj3sBv6HpJ0i.', NULL, NULL, 'default.jpg', '9388389', 1),
(9, 'Aeri Uchinaga', 'gisele@mail.com', '$2y$10$5YBdrQwYYJvdmbSEx/W0XOn6g/blTVf8ozrlW/pgQs9.xT6fvF2x.', NULL, NULL, '1741486934.jpg', '837827', 1),
(10, 'Lifanna Edelia', 'lifana@mail.com', '$2y$10$YIaWIM6vgS/yGBvUhh/dK.U89hHuAUhZfAIHqNkXVy8iU3ioFiezC', NULL, NULL, '1741486966.jpg', '39828092', 1),
(11, 'Sandra Irene Vanessa', 'tesla@mail.com', '$2y$10$OJ7gCvwj.ty64YAZUBkSeeA9QQ0HACMe36Vh7wCA//RxN11sryMLa', NULL, NULL, '1741487094.jpg', '08373788', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
