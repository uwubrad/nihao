-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 03, 2025 at 03:29 PM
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
-- Database: `noteit_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `archived` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `user_id`, `title`, `content`, `created_at`, `archived`) VALUES
(1, 1, 'Ni kaon naka love?', 'Kaon love basin ma sister ka', '2025-04-02 12:09:48', 0),
(3, 1, 'Perferendis sint ea', 'Itaque iusto saepe i', '2025-04-02 12:17:04', 0),
(4, 1, 'Et architecto laboru', 'Alias eos consectet', '2025-04-01 12:17:19', 0),
(5, 3, 'In cupidatat unde of', 'Est temporibus id na', '2025-04-03 12:19:05', 0),
(6, 3, 'Ut irure expedita ex', 'Nihil est est nostr', '2025-04-02 12:23:39', 0),
(7, 3, 'Nemo quia error nesc', 'Perferendis et dolor', '2025-04-01 12:23:42', 0),
(8, 3, 'Magnam voluptas volu', 'Ut id iusto aliquid ', '2025-04-03 12:23:46', 1),
(9, 3, 'Sapiente autem aliqu', 'Adipisicing deserunt', '2025-04-03 12:23:49', 0),
(10, 3, 'Ipsum corporis culpa', 'Fugiat aute dolores', '2025-04-01 12:23:56', 0),
(11, 3, 'Exercitation volupta', 'Deserunt quaerat sin', '2025-04-02 12:24:08', 0),
(12, 3, 'Exercitation volupta', 'Deserunt quaerat sin', '2025-04-02 12:27:07', 0),
(13, 3, 'Temporibus non cupid', 'Placeat et aut quis', '2025-04-03 12:47:21', 1),
(14, 3, 'Fugiat numquam quis ', 'Totam unde quis null', '2025-04-04 12:47:28', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `address`, `email`, `phone`, `username`, `password`, `created_at`) VALUES
(1, 'hejifonag', 'nawylibyx', 'pywone', 'rowuhikij@mailinator.com', '+1 (242) 778-4959', 'qivapubux', '$2y$10$DuH8uo2ODgWIr.DzALjWtOfZxKq8HmlmRJwfYxWcD3WhF07zQG5LS', '2025-03-27 15:06:34'),
(3, 'wyfarasum', 'bepugano', 'nufejisek', 'micy@mailinator.com', '+1 (414) 647-8904', 'bulupili', '$2y$10$oePqXxVL9tVkh6cSJtht6.XZabhRYVxTZEyyIiBocivetWh3Ar06m', '2025-03-28 15:13:26'),
(4, 'qybagoryga', 'gokucyr', 'zyqiqusyv', 'zymexy@mailinator.com', '+1 (293) 697-9029', 'jypine', '$2y$10$LMMo2iX55WrJQKImVmKNKu4uHZHw/XPP9KN3Hj/F4LAcjKhsxLdIO', '2025-03-28 15:15:03'),
(5, 'herepeku', 'pizobu', 'fuhyzoly', 'henut@mailinator.com', '+1 (698) 314-3085', 'hosima', '$2y$10$Rpm9V2Vnt6r43Viv0kqZ6.neEWWYXUdS/GvKgIcBJquVLpLnTmWlS', '2025-03-28 15:17:55'),
(6, 'mafygucy', 'pajika', 'nerup', 'zife@mailinator.com', '+1 (692) 431-1334', 'rivoxus', '$2y$10$iC6lKU2kWQsIDAkS5.xZ/eZVuuqfBH6heMI2q17fTrbFpN07NI.OO', '2025-03-28 15:25:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `notes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
