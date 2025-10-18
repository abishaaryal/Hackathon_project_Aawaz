-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 20, 2025 at 03:46 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aawaz`
--

-- --------------------------------------------------------

--
-- Table structure for table `campaigns`
--

CREATE TABLE `campaigns` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `creator_id` int(11) NOT NULL,
  `creator_name` varchar(100) NOT NULL,
  `duration_days` int(11) NOT NULL,
  `target_volunteers` int(11) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `start_date` date NOT NULL,
  `end_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campaigns`
--

INSERT INTO `campaigns` (`id`, `title`, `description`, `creator_id`, `creator_name`, `duration_days`, `target_volunteers`, `location`, `created_at`, `updated_at`, `start_date`, `end_date`) VALUES
(1, 'Tree Plantation ~ Lumbini ICT CLUB', 'Lumbini ICT Club is organizing a tree plantation campaign this week to promote greenery, protect nature, and encourage sustainable living.', 10, 'Samrat Paudel', 20, 35, 'Lumbini ICT College', '2025-09-03 04:48:43', '2025-09-03 04:48:43', '2025-09-03', '2025-09-23'),
(2, 'Community Cleaning Program', 'Join Community Cleaning Program this week to promote cleanliness, protect the environment, and create a healthier, greener neighborhood together.', 10, 'Samrat Paudel', 10, 20, 'Kalyanpur, Chitwan', '2025-09-03 04:50:16', '2025-09-03 04:50:16', '2025-09-03', '2025-09-13'),
(3, 'blood donation', 'Here is ogoing to be ...', 8, 'Dinjal Paudel', 15, 30, 'Lumbini ICT College', '2025-09-03 11:09:44', '2025-09-03 11:09:44', '2025-09-03', '2025-09-18');

-- --------------------------------------------------------

--
-- Table structure for table `campaign_volunteers`
--

CREATE TABLE `campaign_volunteers` (
  `id` int(11) NOT NULL,
  `campaign_id` int(11) NOT NULL,
  `volunteer_id` int(11) NOT NULL,
  `volunteer_name` varchar(100) NOT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` enum('announcement','event','alert','service','meeting') NOT NULL,
  `priority` enum('high','medium','low') NOT NULL,
  `content` text NOT NULL,
  `admin_id` int(11) DEFAULT 1,
  `views` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `depart` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `title`, `category`, `priority`, `content`, `admin_id`, `views`, `status`, `depart`, `created_at`, `updated_at`) VALUES
(1, 'djbfdf', '', 'high', 'dfdfdf', 1, 0, 'active', 'Water', '2025-09-02 09:11:22', '2025-09-02 09:11:22');

-- --------------------------------------------------------

--
-- Table structure for table `problem_categories`
--

CREATE TABLE `problem_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon_url` varchar(255) DEFAULT NULL,
  `color_code` varchar(7) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `problem_comments`
--

CREATE TABLE `problem_comments` (
  `id` int(11) NOT NULL,
  `problem_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `problem_comments`
--

INSERT INTO `problem_comments` (`id`, `problem_id`, `user_id`, `comment`, `created_at`, `updated_at`) VALUES
(2, 3, 8, 'ok bro', '2025-09-03 09:39:13', '2025-09-03 09:39:13'),
(3, 6, 1, 'we will help :))', '2025-09-03 11:11:50', '2025-09-03 11:11:50');

-- --------------------------------------------------------

--
-- Table structure for table `problem_dislikes`
--

CREATE TABLE `problem_dislikes` (
  `id` int(11) NOT NULL,
  `problem_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `problem_dislikes`
--

INSERT INTO `problem_dislikes` (`id`, `problem_id`, `user_id`, `created_at`) VALUES
(1, 6, 1, '2025-09-07 01:48:55');

-- --------------------------------------------------------

--
-- Table structure for table `problem_likes`
--

CREATE TABLE `problem_likes` (
  `id` int(11) NOT NULL,
  `problem_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `problem_likes`
--

INSERT INTO `problem_likes` (`id`, `problem_id`, `user_id`, `created_at`) VALUES
(1, 6, 8, '2025-09-03 11:06:57'),
(3, 3, 1, '2025-09-07 01:48:56');

-- --------------------------------------------------------

--
-- Table structure for table `problem_posts`
--

CREATE TABLE `problem_posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(100) NOT NULL,
  `photo_url` varchar(500) DEFAULT NULL,
  `location_name` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `priority` enum('low','medium','high','critical') DEFAULT 'medium',
  `views_count` int(11) DEFAULT 0,
  `likes_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `identity` varchar(20) NOT NULL,
  `comments_count` int(11) DEFAULT 0,
  `completion_message` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `problem_posts`
--

INSERT INTO `problem_posts` (`id`, `user_id`, `title`, `description`, `category`, `photo_url`, `location_name`, `latitude`, `longitude`, `status`, `priority`, `views_count`, `likes_count`, `created_at`, `updated_at`, `identity`, `comments_count`, `completion_message`) VALUES
(3, 9, '  Severe Road Damage Needs Urgent Repair Now', 'This road damage has become dangerous for drivers and pedestrians, causing daily risks. Authorities must act quickly to repair immediately.', 'Roads', 'img_68b7e8c0b1664.png', 'Pulchock', 27.70080371, 84.41813195, 'working', 'medium', 0, 0, '2025-09-03 07:05:36', '2025-09-03 08:21:09', '', 0, ''),
(6, 8, 'Leakage in Water Pipe', 'Hey there here is leaked can you come here and solve it.', 'Water', 'img_68b81bb0a38a4.png', 'Lumbini ICT College', 27.70528499, 84.40637008, 'completed', 'medium', 0, 0, '2025-09-03 10:42:56', '2025-09-03 11:11:19', '', 0, 'Your problem has been solved'),
(7, 8, 'Damaged Transmitter In Electric Pole', 'The transformer near Lotus Apartments, Sector 14, appears to be leaking oil and making loud humming noises. Residents are worried it could fail or catch fire.', 'Electricity', 'img_68b81c316339d.png', 'Tikauli', 27.65751082, 84.45667310, 'active', 'medium', 0, 0, '2025-09-03 10:45:05', '2025-09-03 10:45:05', '', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `user_type` enum('normal','admin') NOT NULL DEFAULT 'normal',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `admin_con` varchar(255) NOT NULL,
  `lon` decimal(20,10) NOT NULL,
  `lat` decimal(20,10) NOT NULL,
  `trust_member` varchar(255) NOT NULL,
  `trust_to` varchar(255) NOT NULL,
  `kyc_front` varchar(255) NOT NULL,
  `kyc_back` varchar(255) NOT NULL,
  `verified` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `phone`, `password`, `image`, `user_type`, `created_at`, `updated_at`, `admin_con`, `lon`, `lat`, `trust_member`, `trust_to`, `kyc_front`, `kyc_back`, `verified`, `status`) VALUES
(1, 'Sargam', 'Kandel', 'sargam@gmail.com', '9845622333', '$2y$10$2gO5EfAsW0Sl40H.PXtVOeNCNHwSODt1jxD0KFbvbg0f73qzdbJ9a', '5b0bafbd-6ade-438d-8a3b-4676de7d2b6a.jpg', 'admin', '2025-09-02 11:48:05', '2025-09-20 01:44:47', 'Water', 84.4063841000, 27.7051866000, '', 'Water', '', '', 'yes', 'active'),
(3, 'Abisha', 'Aryal', 'abisha@gmail.com', '9845622345', '$2y$10$GjQGuoUwXeWk5BL0hIz5..NdiWDUO7Mydyxoq1nWl.ZS.N/Rr7O1G', 'Screenshot 2025-08-31 205428.png', 'admin', '2025-09-02 13:09:43', '2025-09-03 11:10:18', 'all', 84.4063905319, 27.7051410834, '', '', '', '', 'yes', 'active'),
(4, 'Dipesh', 'Kunwar', 'dipesh@gmail.com', '9845677345', '$2y$10$lIBS3PD.5HadzMRnEGt.2.gPHjT.BS078IvJ6B7fkVXgX9kdHlxB.', 'd9eb0536-087a-424b-aee0-bb46205b674a.jpg', 'admin', '2025-09-02 22:28:59', '2025-09-03 09:17:06', 'Roads', 84.4063850812, 27.7052440638, '', '', '', '', 'yes', 'active'),
(6, 'Anuska', 'Paudel', 'anuska@gmail.com', '9845633444', '$2y$10$V7n2CNGNVSzWBsl98K.eJec985Ljrf9C6IOMAKt3soMGIlS/vfJ.G', '399687240_345726541482182_6512200941609386608_n.jpg', 'admin', '2025-09-03 04:22:45', '2025-09-03 09:17:06', 'Electricity', 84.4063702217, 27.7052725325, '', '', '', '', 'yes', 'active'),
(8, 'Dinjal', 'Paudel', 'dinjal@gmail.com', '9845633456', '$2y$10$4AX0LrWfhgLDJ.iWysUnr.4LOt7NZ6MFjXAxDzXasWY7X2JzOhCYW', '9246572b-2214-4423-afb5-764b620bb882.jpg', 'normal', '2025-09-03 04:25:15', '2025-09-03 11:06:31', '', 84.4063670654, 27.7052938813, 'yes', 'Water', '', '', 'yes', 'active'),
(9, 'Ankit', 'Tiwari', 'ankit@gmail.com', '9845633678', '$2y$10$NMS5AgN9hMXqkyRHl3Kn4uon/Tg4lrQytJhk8ez4AMiSJ1Yp9sxua', 'dc0bccba-9beb-4bdd-8216-ded9886e3bad.jpg', 'normal', '2025-09-03 04:31:34', '2025-09-03 10:39:43', '', 84.4063683591, 27.7052914557, '', '', '', '', 'yes', 'active'),
(10, 'Samrat', 'Paudel', 'samrat@gmail.com', '9845633456', '$2y$10$pXz4X9oHj8/xJz7O8Ma/.OtYgVbPyw2elBo9XXMATRrUyQ7uAWxD.', 'ae748495-bb95-4e4b-9c7b-c55a2dbf28df.jpg', 'normal', '2025-09-03 04:45:59', '2025-09-03 10:17:09', '', 84.4063700765, 27.7052849933, '', '', '', '', 'no', 'active'),
(11, 'Sajjan', 'Karki', 'sajjan@gmail.com', '9845633456', '$2y$10$bsVINfb.pPbzDUuE7KGkN.VQCriwBlQWTQ478WqsQFOV3oQ4sBZF.', 'pipe_brust.png', 'normal', '2025-09-03 07:30:52', '2025-09-03 09:17:06', '', 84.4063646667, 27.7053828333, '', '', 'water.png', 'electric.png', 'yes', 'active'),
(12, 'hbdf', 'gdg', 'anusha@gmail.com', 'anuska@gmail.com', '$2y$10$mvSuPi0XC8VMSlOuevNk.uxTMmFrgLUrSOtbn29UzawM0moBtCDta', 'electric.png', 'normal', '2025-09-03 07:49:28', '2025-09-04 14:14:23', '', 84.4063664302, 27.7053363248, 'yes', '', 'kyc_front_1756885768_68b7f308adf46.jpg', 'kyc_back_1756885768_68b7f308ae46d.jpg', 'yes', 'active'),
(13, 'shivom', 'oky', 'shivom@gmail.com', '9845666788', '$2y$10$ghJCgl/GxAfDd/8J.bMuTe.xtSgDBV2Z73osl9M1rugHotahln1QC', 'profile_1756886825_68b7f729ee40b.jpg', 'normal', '2025-09-03 08:07:06', '2025-09-03 10:01:03', '', 84.4063664302, 27.7053363248, '', '', 'kyc_front_1756886825_68b7f729ee8e2.jpg', 'kyc_back_1756886825_68b7f729ef079.jpg', 'no', 'active'),
(14, 'bdhfdf', 'hdghfg', 'dipesh111@gmail.com', '9845677344', '$2y$10$ZOyfKgoKp7WOoOSupJoMmuwJQf8eunYKQvmqGYijAFFSe4OiqjfvK', 'profile_1756887422_68b7f97e06775.jpg', 'normal', '2025-09-03 08:17:02', '2025-09-03 10:14:30', '', 84.4063670000, 27.7053840000, '', '', 'kyc_front_1756887422_68b7f97e06c71.jpg', 'kyc_back_1756887422_68b7f97e07080.jpg', 'no', 'active'),
(15, 'aavash', 'adk', 'a@gmail.com', '911', '$2y$10$F0hLvw0AMlOgV0l354wEYO0o.f8rLv8JGqqppztI3J8xDQ.ZOSIzq', 'profile_1756892220_68b80c3c54246.jpg', 'normal', '2025-09-03 09:37:00', '2025-09-03 09:37:00', '', 84.4063689090, 27.7053081690, '', '', 'kyc_front_1756892220_68b80c3c54c58.jpg', 'kyc_back_1756892220_68b80c3c5576d.jpg', '', 'active'),
(16, 'Helll', 'Hi', 'hellohi@gmail.com', '9845622345', '$2y$10$6i1O9rm6nt04.vtSX5VZb.9wa1f028wfRHhp5qxaVeIOXP0QGwwsu', 'profile_1756893579_68b8118b2fe8c.jpg', 'normal', '2025-09-03 09:59:39', '2025-09-03 09:59:39', '', 84.4063757516, 27.7052753300, '', '', 'kyc_front_1756893579_68b8118b3032a.jpg', 'kyc_back_1756893579_68b8118b30836.jpg', '', 'active'),
(17, 'Hello', 'World', 'hellohiaavash@gmail.com', '9845622344', '$2y$10$QP9vQjjXX9.9MAZXWfW00.PUMiZwNjVplmhQIzW6hNrpyOV83Woc.', 'profile_1756894345_68b81489c1e6e.jpg', 'normal', '2025-09-03 10:12:25', '2025-09-03 10:12:25', '', 84.4063702217, 27.7052725325, '', '', 'kyc_front_1756894345_68b81489c274b.jpg', 'kyc_back_1756894345_68b81489c3220.jpg', '', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_creator_id` (`creator_id`),
  ADD KEY `idx_start_date` (`start_date`),
  ADD KEY `idx_end_date` (`end_date`),
  ADD KEY `idx_location` (`location`);

--
-- Indexes for table `campaign_volunteers`
--
ALTER TABLE `campaign_volunteers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_volunteer_campaign` (`campaign_id`,`volunteer_id`),
  ADD KEY `idx_campaign_id` (`campaign_id`),
  ADD KEY `idx_volunteer_id` (`volunteer_id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `problem_categories`
--
ALTER TABLE `problem_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `problem_comments`
--
ALTER TABLE `problem_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_comments_user` (`user_id`),
  ADD KEY `idx_problem_id` (`problem_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `problem_dislikes`
--
ALTER TABLE `problem_dislikes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_dislike` (`problem_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `problem_likes`
--
ALTER TABLE `problem_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_problem_like` (`user_id`,`problem_id`),
  ADD KEY `idx_problem_id` (`problem_id`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indexes for table `problem_posts`
--
ALTER TABLE `problem_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_location` (`latitude`,`longitude`);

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
-- AUTO_INCREMENT for table `campaigns`
--
ALTER TABLE `campaigns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `campaign_volunteers`
--
ALTER TABLE `campaign_volunteers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `problem_categories`
--
ALTER TABLE `problem_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `problem_comments`
--
ALTER TABLE `problem_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `problem_dislikes`
--
ALTER TABLE `problem_dislikes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `problem_likes`
--
ALTER TABLE `problem_likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `problem_posts`
--
ALTER TABLE `problem_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD CONSTRAINT `campaigns_ibfk_1` FOREIGN KEY (`creator_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `campaign_volunteers`
--
ALTER TABLE `campaign_volunteers`
  ADD CONSTRAINT `campaign_volunteers_ibfk_1` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `campaign_volunteers_ibfk_2` FOREIGN KEY (`volunteer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `problem_comments`
--
ALTER TABLE `problem_comments`
  ADD CONSTRAINT `fk_comments_problem` FOREIGN KEY (`problem_id`) REFERENCES `problem_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `problem_dislikes`
--
ALTER TABLE `problem_dislikes`
  ADD CONSTRAINT `problem_dislikes_ibfk_1` FOREIGN KEY (`problem_id`) REFERENCES `problem_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `problem_dislikes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `problem_posts`
--
ALTER TABLE `problem_posts`
  ADD CONSTRAINT `fk_problem_posts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
