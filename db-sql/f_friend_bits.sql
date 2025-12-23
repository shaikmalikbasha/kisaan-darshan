-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 27, 2018 at 08:05 AM
-- Server version: 10.1.28-MariaDB
-- PHP Version: 5.6.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `f_friend_bits`
--

-- --------------------------------------------------------

--
-- Table structure for table `bits_admin`
--

CREATE TABLE `bits_admin` (
  `member_id` int(250) NOT NULL,
  `UserName` varchar(250) NOT NULL,
  `Password` varchar(250) NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bits_admin`
--

INSERT INTO `bits_admin` (`member_id`, `UserName`, `Password`, `created_date`) VALUES
(1, 'admin', 'admin', '2017-03-13 05:14:25'),
(2, 'malik', 'malik', '2018-01-04 14:25:27');

-- --------------------------------------------------------

--
-- Table structure for table `main_categories`
--

CREATE TABLE `main_categories` (
  `soil_id` int(50) NOT NULL,
  `soil_title` varchar(150) NOT NULL,
  `soil_image` varchar(150) NOT NULL,
  `soil_time_stamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `main_categories`
--

INSERT INTO `main_categories` (`soil_id`, `soil_title`, `soil_image`, `soil_time_stamp`) VALUES
(1, 'Black Soil', 'blacksoil.jpg', '2017-03-12 21:41:10'),
(2, 'Red Soil', 'redsoil.jpg', '2017-03-13 01:04:25'),
(3, 'Laterite', 'lateritesoil.jpg', '2017-03-13 00:39:18'),
(4, 'Alluvial', 'alluvialsoil.jpg', '2017-03-12 23:55:11'),
(5, 'Mountain Soil', 'mountainsoils.jpg', '2017-03-13 02:53:23'),
(6, 'Desert Soil', 'desertsoil.jpg', '2017-03-13 07:53:32'),
(7, 'Other', 'other.jpg', '2017-03-14 03:00:17'),
(8, '', 'main_cat/', '2017-03-29 14:32:50');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `news_id` int(250) NOT NULL,
  `news_title` varchar(150) NOT NULL,
  `news_decs` varchar(200) NOT NULL,
  `news_time_stamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `sub_categories`
--

CREATE TABLE `sub_categories` (
  `crop_id` int(200) NOT NULL,
  `crop_title` varchar(150) NOT NULL,
  `crop_image` varchar(150) NOT NULL,
  `crop_catagories` varchar(150) NOT NULL,
  `crop_time_stamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sub_categories`
--

INSERT INTO `sub_categories` (`crop_id`, `crop_title`, `crop_image`, `crop_catagories`, `crop_time_stamp`) VALUES
(1, 'Rice', 'sub_cat/rice.jpg', 'alluvial_soil', '2017-03-14 22:46:03'),
(2, 'Wheat', 'sub_cat/wheat.jpg', 'alluvial_soil', '2017-03-14 22:46:06'),
(3, 'Pulses', 'sub_cat/pulses.jpg', 'alluvial_soil', '2017-03-15 02:09:23'),
(4, 'Cerelas', 'sub_cat/cerelas.jpg', 'alluvial_soil', '2017-03-15 07:33:12'),
(5, 'Cron', 'sub_cat/corn.jpg', 'alluvial_soil', '2017-03-15 05:33:24'),
(6, 'Rubber', 'sub_cat/rubber.jpg', 'alluvial_soil', '2017-03-15 03:20:41'),
(7, 'Milltes', 'sub_cat/millets.jpg', 'alluvial_soil', '2017-03-15 04:29:20'),
(8, 'Jute', 'sub_cat/jute.jpg', 'alluvial_soil', '2017-03-15 05:33:23'),
(9, 'Sugar', 'sub_cat/corn.jpg', 'alluvial_soil', '2017-03-15 05:25:09'),
(10, 'Rice', 'sub_cat/rice.jpg', 'red_soil', '2017-03-15 01:04:19'),
(11, 'Ragi', 'sub_cat/ragi.jpg', 'red_soil', '2017-03-15 12:05:27'),
(12, 'Tobacco', 'sub_cat/tobacco.jpg', 'red_soil', '2017-03-15 05:15:08'),
(13, 'Pulses', 'sub_cat/pulses.jpg', 'red_soil', '2017-03-15 09:41:28'),
(14, 'Cotton', 'sub_cat/cotton.jpg', 'red_soil', '2017-03-15 10:48:43'),
(15, 'Cotton', 'sub_cat/cotton.jpg', 'black_soil', '2017-03-15 08:56:19'),
(16, 'Wheat', 'sub_cat/wheat.jpg', 'black_soil', '2017-03-15 04:05:41'),
(17, 'Linseeds', 'sub_cat/linseeds.jpg', 'black_soil', '2017-03-15 06:48:46'),
(18, 'Millets', 'sub_cat/millets.jpg', 'black_soil', '2017-03-15 14:09:24'),
(19, 'Tobacco', 'sub_cat/tobacco.jpg', 'black_soil', '2017-03-15 05:41:30'),
(20, 'Oilseeds', 'sub_cat/oilseeds.jpg', 'black_soil', '2017-03-15 12:03:22'),
(21, 'Tea', 'sub_cat/tea.jpg', 'laterite_soil', '2017-03-15 13:55:35'),
(22, 'Coffee', 'sub_cat/coffee.jpg', 'laterite_soil', '2017-03-15 12:03:22'),
(23, 'Friuts', 'sub_cat/fruits.jpg', 'laterite_soil', '2017-03-15 14:00:11'),
(24, 'Vegetables', 'sub_cat/vegetables.jpg', 'laterite_soil', '2017-03-15 14:07:22'),
(25, 'Rubber', 'sub_cat/rubber.jpg', 'laterite_soil', '2017-03-15 12:58:38'),
(26, 'Ragi', 'sub_cat/ragi.jpg', 'laterite_soil', '2017-03-14 22:58:17'),
(27, 'Timmber', 'sub_cat/timber.jpg', 'mountain_soil', '2017-03-15 07:00:45'),
(28, 'Tropical fruits', 'sub_cat/tropical_fruits.jpg', 'mountain_soil', '2017-03-15 12:02:29'),
(29, 'Tea', 'sub_cat/tea.jpg', 'mountain_soil', '2017-03-15 15:02:36'),
(30, 'Coffe', 'sub_cat/coffee.jpg', 'mountain_soil', '2017-03-15 07:10:37'),
(31, 'Wheat', 'sub_cat/wheat.jpg', 'mountain_soil', '2017-03-15 07:09:43'),
(32, 'Maize', 'sub_cat/maize.jpg', 'mountain_soil', '2017-03-15 10:52:43'),
(33, 'Maize', 'sub_cat/maize.jpg', 'desert_soil', '2017-03-15 10:56:46'),
(34, 'Pulses', 'sub_cat/pulses.jpg', 'desert_soil', '2017-03-15 10:53:41'),
(35, 'Cotton', 'sub_cat/cotton.jpg', 'desert_soil', '2017-03-15 10:47:50'),
(36, 'Tobacco', 'sub_cat/tobacco.jpg', 'desert_soil', '2017-03-15 05:47:27'),
(37, 'Millets', 'sub_cat/millets.jpg', 'desert_soil', '2017-03-15 07:53:52'),
(38, 'Wheat', 'sub_cat/', 'wheat', '2017-03-26 13:51:55');

-- --------------------------------------------------------

--
-- Table structure for table `video_links`
--

CREATE TABLE `video_links` (
  `video_id` int(250) NOT NULL,
  `video_title` varchar(250) NOT NULL,
  `categories` varchar(150) NOT NULL,
  `video_link` varchar(150) NOT NULL,
  `video_views` varchar(150) DEFAULT '1',
  `video_status` varchar(150) NOT NULL,
  `video_link_image` varchar(250) DEFAULT NULL,
  `video_link_description` longtext,
  `video_links_published` timestamp NULL DEFAULT NULL,
  `soil_cat` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `video_links`
--

INSERT INTO `video_links` (`video_id`, `video_title`, `categories`, `video_link`, `video_views`, `video_status`, `video_link_image`, `video_link_description`, `video_links_published`, `soil_cat`) VALUES
(2, 'Wheat', 'wheat', 'HBnzaXTZWo4', '1', 'active', 'sub_cat/wheat.jpg', '', '2017-03-26 01:46:13', 'black_soil'),
(6, 'Understanding The Cotton Plant', 'cotton', '_6Y4jPf9W88', '1', 'active', 'sub_cat/cotton.jpg', 'What does a cotton plant look like? A look as harvest nears on a cotton farm in the Missouri Bootheel. Showing blooms, bolls and fiber up close', NULL, 'black_soil'),
(7, 'Cotton Crop Is Coming In After Wet Growing Season', 'cotton', 'Etw8gg18XwM', '1', 'active', 'sub_cat/cotton_2.jpg', 'What does a cotton plant look like? A look as harvest nears on a cotton farm in the Missouri Bootheel. Showing blooms, bolls and fiber up close', NULL, 'black_soil'),
(8, 'Cotton Cultivation', 'cotton', 'Zd8Roc2zcIU', '1', 'active', 'sub_cat/cotton3.jpg', NULL, '2017-03-27 06:44:21', 'black_soil'),
(9, 'Wheat', 'cotton', 'tRLConvNTYg', '1', '', 'sub_cat/', '.skdmfklsdlfksldkfjlk', NULL, 'black_soil'),
(10, '', '', '', '1', '', 'sub_cat/', '', NULL, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bits_admin`
--
ALTER TABLE `bits_admin`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `UserName` (`UserName`);

--
-- Indexes for table `main_categories`
--
ALTER TABLE `main_categories`
  ADD PRIMARY KEY (`soil_id`),
  ADD UNIQUE KEY `soil_title` (`soil_title`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`news_id`),
  ADD UNIQUE KEY `news_title` (`news_title`);

--
-- Indexes for table `sub_categories`
--
ALTER TABLE `sub_categories`
  ADD PRIMARY KEY (`crop_id`);

--
-- Indexes for table `video_links`
--
ALTER TABLE `video_links`
  ADD PRIMARY KEY (`video_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bits_admin`
--
ALTER TABLE `bits_admin`
  MODIFY `member_id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `main_categories`
--
ALTER TABLE `main_categories`
  MODIFY `soil_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `news_id` int(250) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sub_categories`
--
ALTER TABLE `sub_categories`
  MODIFY `crop_id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `video_links`
--
ALTER TABLE `video_links`
  MODIFY `video_id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
