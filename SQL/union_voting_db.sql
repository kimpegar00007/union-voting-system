-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 08, 2025 at 04:48 PM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 7.1.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `union_voting_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int(11) NOT NULL,
  `position_id` int(11) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `platform` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `position_id`, `full_name`, `photo`, `platform`, `created_at`) VALUES
(1, 1, 'Robert Garcia', NULL, 'Striving to create a more inclusive and diverse workplace environment.', '2025-04-06 04:17:26'),
(2, 1, 'David Garcia', NULL, 'Focused on modernizing union operations and enhancing communication between management and workers.', '2025-04-06 04:17:26'),
(3, 1, 'Maria Davis', NULL, 'Dedicated to promoting workplace safety and professional development opportunities.', '2025-04-06 04:17:26'),
(4, 2, 'Lisa Smith', NULL, 'Dedicated to promoting workplace safety and professional development opportunities.', '2025-04-06 04:17:26'),
(5, 2, 'Maria Williams', NULL, 'Committed to improving working conditions and ensuring fair compensation for all members.', '2025-04-06 04:17:26'),
(6, 2, 'James Rodriguez', NULL, 'Striving to create a more inclusive and diverse workplace environment.', '2025-04-06 04:17:26'),
(7, 3, 'Jennifer Brown', NULL, 'Working to strengthen our union\'s position in industry negotiations.', '2025-04-06 04:17:26'),
(8, 3, 'Sarah Williams', NULL, 'Focused on modernizing union operations and enhancing communication between management and workers.', '2025-04-06 04:17:26'),
(9, 3, 'James Martinez', NULL, 'Advocating for better healthcare benefits and retirement plans for all union members.', '2025-04-06 04:17:26'),
(10, 4, 'Michael Martinez', NULL, 'Working to strengthen our union\'s position in industry negotiations.', '2025-04-06 04:17:26'),
(11, 4, 'Maria Davis', NULL, 'Committed to improving working conditions and ensuring fair compensation for all members.', '2025-04-06 04:17:26'),
(12, 4, 'Robert Williams', NULL, 'Committed to improving working conditions and ensuring fair compensation for all members.', '2025-04-06 04:17:26'),
(13, 5, 'Michael Rodriguez', NULL, 'Advocating for better healthcare benefits and retirement plans for all union members.', '2025-04-06 04:17:26'),
(14, 5, 'James Johnson', NULL, 'Dedicated to promoting workplace safety and professional development opportunities.', '2025-04-06 04:17:26'),
(15, 5, 'Jennifer Jones', NULL, 'Striving to create a more inclusive and diverse workplace environment.', '2025-04-06 04:17:26'),
(16, 6, 'Robert Johnson', NULL, 'Focused on modernizing union operations and enhancing communication between management and workers.', '2025-04-06 04:17:26'),
(17, 6, 'Sarah Jones', NULL, 'Committed to improving working conditions and ensuring fair compensation for all members.', '2025-04-06 04:17:26'),
(18, 6, 'Robert Miller', NULL, 'Dedicated to promoting workplace safety and professional development opportunities.', '2025-04-06 04:17:26'),
(19, 7, 'Maria Williams', NULL, 'Striving to create a more inclusive and diverse workplace environment.', '2025-04-06 04:17:26'),
(20, 7, 'Maria Miller', NULL, 'Committed to improving working conditions and ensuring fair compensation for all members.', '2025-04-06 04:17:26'),
(21, 7, 'Jennifer Smith', NULL, 'Committed to improving working conditions and ensuring fair compensation for all members.', '2025-04-06 04:17:26'),
(22, 8, 'Robert Martinez', NULL, 'Focused on modernizing union operations and enhancing communication between management and workers.', '2025-04-06 04:17:26'),
(23, 8, 'John Smith', NULL, 'Advocating for better healthcare benefits and retirement plans for all union members.', '2025-04-06 04:17:26'),
(24, 8, 'Jennifer Brown', NULL, 'Advocating for better healthcare benefits and retirement plans for all union members.', '2025-04-06 04:17:26'),
(25, 9, 'Maria Miller', NULL, 'Dedicated to promoting workplace safety and professional development opportunities.', '2025-04-06 04:17:26'),
(26, 9, 'Sarah Brown', NULL, 'Advocating for better healthcare benefits and retirement plans for all union members.', '2025-04-06 04:17:26'),
(27, 9, 'Lisa Williams', NULL, 'Striving to create a more inclusive and diverse workplace environment.', '2025-04-06 04:17:26'),
(28, 10, 'James Williams', NULL, 'Working to strengthen our union\'s position in industry negotiations.', '2025-04-06 04:17:26'),
(29, 10, 'Michael Johnson', NULL, 'Striving to create a more inclusive and diverse workplace environment.', '2025-04-06 04:17:26'),
(30, 10, 'Lisa Jones', NULL, 'Dedicated to promoting workplace safety and professional development opportunities.', '2025-04-06 04:17:26'),
(31, 11, 'Maria Smith', NULL, 'Working to strengthen our union\'s position in industry negotiations.', '2025-04-06 04:17:26'),
(32, 11, 'Lisa Garcia', NULL, 'Advocating for better healthcare benefits and retirement plans for all union members.', '2025-04-06 04:17:26'),
(33, 11, 'Robert Johnson', NULL, 'Striving to create a more inclusive and diverse workplace environment.', '2025-04-06 04:17:26');

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `id` int(11) NOT NULL,
  `position_name` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `positions`
--

INSERT INTO `positions` (`id`, `position_name`, `description`, `created_at`) VALUES
(1, 'President', 'Lead the union and represent members in high-level negotiations and decision-making.', '2025-04-06 04:05:28'),
(2, 'Vice President', 'Support the president and act as leader in their absence.', '2025-04-06 04:05:28'),
(3, 'Secretary', 'Maintain records, handle correspondence, and manage administrative duties.', '2025-04-06 04:05:28'),
(4, 'Treasurer', 'Manage union finances, budgets, and financial reporting.', '2025-04-06 04:05:28'),
(5, 'Business Manager/Organizer', 'Coordinate union activities and manage day-to-day operations.', '2025-04-06 04:05:28'),
(6, 'Union Steward/Representative', 'Represent members in workplace issues and ensure contract compliance.', '2025-04-06 04:05:28'),
(7, 'Union Learning Representative', 'Promote and coordinate learning and development opportunities for members.', '2025-04-06 04:05:28'),
(8, 'Communication Officer', 'Manage internal and external communications, including newsletters and social media.', '2025-04-06 04:05:28'),
(9, 'Equality Representative', 'Promote equality, diversity, and inclusion within the union.', '2025-04-06 04:05:28'),
(10, 'Equipment and Safety Officer', 'Oversee workplace safety and equipment maintenance standards.', '2025-04-06 04:05:28'),
(11, 'Union Affairs Officer', 'Handle internal union matters and member relations.', '2025-04-06 04:05:28');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `voter_id` varchar(50) NOT NULL,
  `is_admin` tinyint(1) DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `voter_id`, `is_admin`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'ADMIN001', 1, '2025-04-06 03:50:05'),
(2, 'voter', '$2y$10$C5qF7r1yZyOSFI9PaNGXx.K2A9kYyVpXbX6se57VHwYx78WU5vqHK', 'John Doe', 'VOTER001', 0, '2025-04-06 03:50:05'),
(3, 'mikoy', '$2y$10$2.F5.U28B.mUh93d2rzANuz5lD3mKrfvX4NdraTPWYW4F1E.u/4ju', 'Elziakim Pegar', 'ebp0001', 0, '2025-04-06 03:53:46'),
(4, 'sham01', '$2y$10$8KIBb/CTm0GpYw9wVdYfN.7QyaFkZvETi5E1PDovXxM0tBnCoisKy', 'Shammel Batayola', 'SGB001', 0, '2025-04-06 04:27:48'),
(5, 'SNKS01', '$2y$10$0Nu7QPbViA0/uPbUUj3sxunP.5KQ/R0Qjnxlz/ydThAgiiuZRAA5y', 'Shyra Nhice K Salinas', 'SNKS01', 0, '2025-04-06 04:31:24'),
(8, 'admin2', '$2y$10$FJ44cSoqJBBhXkw5eUdOm.FAXgdBtlp/xRXXGbRfnQaGce1uoIu.i', 'Second Administrator', 'ADMIN002', 1, '2025-04-08 14:46:39'),
(9, 'voter2', '$2y$10$s1p8gqzbCiUhZEpq111hQezSs7LLZumgjOSFkYkRq1N6U75/IO5qC', 'Jane Smith', 'VOTER002', 0, '2025-04-08 14:46:39');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `voter_id` int(11) DEFAULT NULL,
  `candidate_id` int(11) DEFAULT NULL,
  `position_id` int(11) DEFAULT NULL,
  `voted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `voter_id`, `candidate_id`, `position_id`, `voted_at`) VALUES
(1, 3, 2, 1, '2025-04-06 04:23:54'),
(2, 3, 6, 2, '2025-04-06 04:23:54'),
(3, 3, 7, 3, '2025-04-06 04:23:54'),
(4, 3, 11, 4, '2025-04-06 04:23:54'),
(5, 3, 15, 5, '2025-04-06 04:23:54'),
(6, 3, 16, 6, '2025-04-06 04:23:54'),
(7, 3, 20, 7, '2025-04-06 04:23:54'),
(8, 3, 24, 8, '2025-04-06 04:23:54'),
(9, 3, 25, 9, '2025-04-06 04:23:54'),
(10, 3, 30, 10, '2025-04-06 04:23:54'),
(11, 3, 31, 11, '2025-04-06 04:23:54'),
(12, 4, 2, 1, '2025-04-06 04:28:19'),
(13, 4, 4, 2, '2025-04-06 04:28:19'),
(14, 4, 8, 3, '2025-04-06 04:28:19'),
(15, 4, 12, 4, '2025-04-06 04:28:19'),
(16, 4, 14, 5, '2025-04-06 04:28:19'),
(17, 4, 18, 6, '2025-04-06 04:28:19'),
(18, 4, 19, 7, '2025-04-06 04:28:19'),
(19, 4, 23, 8, '2025-04-06 04:28:19'),
(20, 4, 27, 9, '2025-04-06 04:28:19'),
(21, 4, 28, 10, '2025-04-06 04:28:19'),
(22, 4, 33, 11, '2025-04-06 04:28:19'),
(23, 5, 3, 1, '2025-04-06 04:31:47'),
(24, 5, 5, 2, '2025-04-06 04:31:47'),
(25, 5, 9, 3, '2025-04-06 04:31:47'),
(26, 5, 11, 4, '2025-04-06 04:31:47'),
(27, 5, 15, 5, '2025-04-06 04:31:47'),
(28, 5, 17, 6, '2025-04-06 04:31:47'),
(29, 5, 21, 7, '2025-04-06 04:31:47'),
(30, 5, 23, 8, '2025-04-06 04:31:47'),
(31, 5, 27, 9, '2025-04-06 04:31:47'),
(32, 5, 29, 10, '2025-04-06 04:31:47'),
(33, 5, 33, 11, '2025-04-06 04:31:47'),
(34, 1, 3, 1, '2025-04-08 14:21:47'),
(35, 1, 5, 2, '2025-04-08 14:21:47'),
(36, 1, 7, 3, '2025-04-08 14:21:47'),
(37, 1, 11, 4, '2025-04-08 14:21:47'),
(38, 1, 15, 5, '2025-04-08 14:21:47'),
(39, 1, 16, 6, '2025-04-08 14:21:47'),
(40, 1, 19, 7, '2025-04-08 14:21:47'),
(41, 1, 24, 8, '2025-04-08 14:21:47'),
(42, 1, 26, 9, '2025-04-08 14:21:47'),
(43, 1, 28, 10, '2025-04-08 14:21:47'),
(44, 1, 32, 11, '2025-04-08 14:21:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `position_id` (`position_id`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `voter_id` (`voter_id`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `voter_id` (`voter_id`),
  ADD KEY `candidate_id` (`candidate_id`),
  ADD KEY `position_id` (`position_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `positions`
--
ALTER TABLE `positions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `candidates`
--
ALTER TABLE `candidates`
  ADD CONSTRAINT `candidates_ibfk_1` FOREIGN KEY (`position_id`) REFERENCES `positions` (`id`);

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`voter_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`id`),
  ADD CONSTRAINT `votes_ibfk_3` FOREIGN KEY (`position_id`) REFERENCES `positions` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
