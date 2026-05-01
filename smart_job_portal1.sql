-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 23, 2026 at 05:14 AM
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
-- Database: `smart_job_portal1`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `job_id` int(11) DEFAULT NULL,
  `resume` varchar(255) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `user_id`, `job_id`, `resume`, `status`, `applied_at`) VALUES
(1, 1, 2, 'resume1.pdf', 'Pending', '2026-04-21 18:01:15'),
(2, 11, 2, 'java resume.txt', 'Approved', '2026-04-21 18:37:06'),
(3, 11, 2, '', 'Pending', '2026-04-21 18:37:08'),
(4, 12, 2, 'resume_sample_student8ea47e04a8fe67e6b7acff0000376a3b.pdf', 'Approved', '2026-04-22 05:41:06'),
(5, 12, 2, '', 'Pending', '2026-04-22 05:41:07'),
(6, 14, 4, 'java resume.txt', 'Approved', '2026-04-22 10:58:21'),
(7, 13, 4, 'java resume.txt', 'Pending', '2026-04-22 17:17:48'),
(8, 13, 5, 'resume1.pdf', 'Pending', '2026-04-22 17:18:04');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `title`, `company`, `skills`, `description`) VALUES
(2, 'Software Developer', 'TCS', 'PHP, HTML ,CSS', 'web Developer Job'),
(3, 'Backend Developer', 'Wipro', 'Php , MySql , api', 'Handle server-side logic and database operations.'),
(4, 'Java Developer', 'Capgemini', 'java, spring, sql', 'Develop enterprise applications using Java.'),
(5, 'Frontend Developer', 'Infosys', 'HTML, CSS, Javascript', 'Build responsive UI using modern frontend technologies.\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `role` varchar(20) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `skills`, `role`) VALUES
(1, 'snehal borde', 'snehal43@gmail.com', '$2y$10$orl6eOrMtvq2NLXQT7z2p.B7duqh7jXOos64xRz28UYSrlHojOHYe', 'php', 'admin'),
(7, 'vansh', 'vansh@gmail.com', 'vansh098', 'html css javascript', 'user'),
(8, 'nyra', 'nyra@gmail.com', 'nyra098', 'java', 'user'),
(9, 'nyra', 'nyra@gmail.com', 'nyra098', 'java', 'user'),
(10, 'v', 'v@gmail.com', 'v123', 'php', 'user'),
(11, 'ayan', 'ayan@gmail.com', '12345', 'php , html', 'user'),
(12, 'likhesh', 'likhesh@gmail.com', 'li12345', 'php ,java,html , css', 'user'),
(13, 'niruma borde', 'niruma@gmail.com', 'niruma43098', 'php , html, css, java, mongodb', 'admin'),
(14, 'asli', 'asli@gmail.com', 'asli098', 'php , html , java, css , javascript', 'user'),
(15, 'Ishita', 'ishita@gmail.com', '12345', 'html, java, php, css\r\n', 'user'),
(16, 'Nancy', 'nancy@gmail.com', 'nanct098', 'Php , java, html , css', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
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
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
