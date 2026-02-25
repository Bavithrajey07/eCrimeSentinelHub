-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 25, 2026 at 03:27 PM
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
-- Database: `crime_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `evidence`
--

CREATE TABLE `evidence` (
  `id` int(11) NOT NULL,
  `crime_type` varchar(100) NOT NULL,
  `evidence_type` varchar(100) NOT NULL,
  `lab_technician` varchar(100) NOT NULL,
  `technician_id` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `evidence`
--

INSERT INTO `evidence` (`id`, `crime_type`, `evidence_type`, `lab_technician`, `technician_id`, `created_at`) VALUES
(1, 'Robbery', 'Clothing', 'Ravi', 'LT-1', '2025-09-15 15:50:09'),
(2, 'Kidnapping', 'Blood Sample', 'Krish', 'LT-2', '2025-09-15 15:51:26'),
(3, 'Vehicle Theft', 'Fingerprint', 'Ved', 'LT-3', '2025-09-18 04:42:18'),
(4, 'Vehicle Theft', 'Fingerprint', 'Arun', 'LT-4', '2025-09-19 04:35:47'),
(5, 'Vehicle Theft', 'Fingerprint', 'Aadhi', 'LT-5', '2025-09-28 22:44:51'),
(6, 'Kidnapping', 'Weapon', 'Prabha', 'LT-6', '2025-10-08 01:44:49');

-- --------------------------------------------------------

--
-- Table structure for table `firr`
--

CREATE TABLE `firr` (
  `id` int(11) NOT NULL,
  `fir_no` varchar(6) NOT NULL,
  `fir_date` date NOT NULL,
  `fir_time` time NOT NULL,
  `complainant_name` varchar(100) NOT NULL,
  `complainant_contact` varchar(10) NOT NULL,
  `crime_type` varchar(50) NOT NULL,
  `location` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `officer_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `firr`
--

INSERT INTO `firr` (`id`, `fir_no`, `fir_date`, `fir_time`, `complainant_name`, `complainant_contact`, `crime_type`, `location`, `description`, `officer_name`, `created_at`) VALUES
(2, '435666', '2025-09-10', '10:30:00', 'Ravi', '9575734201', 'Theft', 'Near pasuvai road,Madurai', 'A group of 5 members sneak into a house and robbed  gold coins and jewels', 'Arun', '2025-09-07 06:45:52'),
(3, '320107', '2025-08-29', '15:05:00', 'Deva', '8225210410', 'Cyber Crime', 'Chennai', 'Random hacker has hacked my mobile phone and try to misuse the data', 'Ved', '2025-09-07 12:30:35'),
(4, '743638', '2025-09-19', '12:50:00', 'Gayu', '9791746488', 'Cyber Crime', 'Ambai', 'Hacker has hacked my phone and abduct all amount for gapy', 'Krish', '2025-09-16 01:50:00'),
(5, '858599', '2025-09-16', '19:06:00', 'pavithra', '7685595995', 'Theft', 'Near kk nagar, Chennai', 'Group of 2 members had stolen my mobile phone', 'Amar', '2025-09-19 05:04:57'),
(6, '868868', '2025-09-20', '17:05:00', 'ravi', '9795768575', 'Cyber Crime', 'Adayar', 'Someone had stolen his bike ', 'Eshwar', '2025-09-22 00:33:44'),
(7, '764884', '2025-09-17', '16:30:00', 'Priya', '9695875754', 'Theft', 'KK nagar', 'Some one had stolen my mobile phone', 'Ramesh', '2025-09-26 03:54:52'),
(8, '857593', '2025-10-06', '12:40:00', 'Haritha', '8575648394', 'Theft', 'VKP', 'My dog has been theft at night around 9.00pm', 'Officer Ram', '2025-10-06 01:32:26'),
(9, '749494', '2025-10-08', '20:30:00', 'Gayu', '7846466378', 'Theft', 'Ambasamudram', 'My jewels had been theft when im out of town', 'Officer Ram', '2025-10-06 01:34:48'),
(10, '564849', '2025-10-03', '10:30:00', 'pavi', '7846488484', 'Murder', 'Agp', 'An old man was brutally murdered', 'Aadhi', '2025-10-06 01:37:06'),
(11, '769393', '2026-02-10', '17:00:00', 'Hari', '7997346647', 'Theft', 'madurai', 'Theft happened at madurai locality several times', 'Ragul', '2026-02-25 14:20:32');

-- --------------------------------------------------------

--
-- Table structure for table `records`
--

CREATE TABLE `records` (
  `caseId` varchar(20) NOT NULL,
  `caseType` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL,
  `location` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `timeline` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `records`
--

INSERT INTO `records` (`caseId`, `caseType`, `status`, `location`, `description`, `timeline`, `created_at`) VALUES
('c-120', 'Theft', 'Closed', 'Trichy', 'Theft at a grocery shop', '20-02-2025 - fir filed\r\n25-02-2025 - found the theif', '2026-02-22 13:59:56'),
('cr-10', 'kidnap', 'Open', 'Chennai', 'A school going student was kidnapped', 'Case registered', '2025-10-08 01:41:42'),
('cr-11', 'theft', 'Open', 'CHennai', 'temple jewels were stolen', 'Case filed-29.9.2025\r\nAccust was found-30.9.2025', '2025-10-14 01:06:55'),
('CR-200', 'Kidnap', 'Closed', 'Tirunelveli', 'A school kid has been kidnapped on her way to school to home', 'Fir filed- 28.8.2025\r\nFound the girl-29.8.2025\r\nArrested the respective person involved-29.8.2025', '2025-09-29 00:10:33'),
('CR-202', 'Theft', 'Under Review', 'Thanjavur', 'Group of 4 members had robbed jewels at the street of Thanjavur', '20.08.2025 - Fir filed\r\n22.08.2025 - Found one of the group members and taken into custody\r\n29.08.2025 - Retrieve the jewels and handover to the respective owner', '2025-09-19 04:49:41'),
('CR-2027', 'Theft', 'Open', 'Chennai', 'A group of members had stolen the jewels in the streets of Chennai', 'fir filed\r\ninvestigation begins', '2025-09-15 12:48:51'),
('CR-205', 'Eveteasing', 'Open', 'Near SRM College road,Chennai', 'A group of boys had teased a college going girl', '20.09.2025-Fir Filed\r\n22.09.2025-Found the boys and put behind bars ', '2025-09-28 22:53:00'),
('CR-207', 'Assualt', 'Priority', 'Near Tamirabarani River', 'An old man has been assualted and murdered on river', 'Fir filed-10.9.2025\r\nFound the body-12.9.2025', '2025-09-29 00:13:26'),
('cr-250', 'Theft', 'Closed', 'Trichy', 'Theft happened at a grocery shop', '20-02-2026 Fir filed\r\n25-02-2026 Found the culprit', '2026-02-25 12:33:39');

-- --------------------------------------------------------

--
-- Table structure for table `suspects`
--

CREATE TABLE `suspects` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `history` text DEFAULT NULL,
  `details` text DEFAULT NULL,
  `legal` varchar(255) DEFAULT NULL,
  `psycho` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suspects`
--

INSERT INTO `suspects` (`id`, `name`, `gender`, `age`, `history`, `details`, `legal`, `psycho`) VALUES
(4, 'Maddy', 'Male', 28, 'Involved in multiple cases', 'He involved in a murder case and found as a guilty', 'Adv. Praba', 'Dr. Pavithra'),
(5, 'Laxmi', 'Female', 35, 'No records found', 'Had stolen amount at a super market', 'none', 'Aggressive'),
(6, 'Chirag', 'Male', 32, 'Had involved in multiple murder cases', 'He had shot the police officer', 'Adv.Ram', 'Mental trauma');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` int(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `designation` enum('Inspector','Sub Inspector','Commissioner','Constable') NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `email`, `designation`, `username`, `password`, `created_at`) VALUES
(1, 'ram', 637910034, 'pavi@gmail.com', 'Commissioner', 'admin104', 'admin07', '2025-09-01 16:07:03'),
(4, 'ram', 2147483647, 'ram072@gmail.com', 'Inspector', 'admin123', 'qwery12', '2025-09-01 16:09:05'),
(5, 'sri', 2147483647, 'sri@gmail.com', '', 'admin124', 'sri07', '2025-09-01 16:28:13'),
(6, 'jeyasri', 2147483647, 'jeyasri22@gmail.com', '', 'officer12', 'officer12', '2025-09-01 16:41:37'),
(7, 'ranbir', 2147483647, 'ranbir32@gmail.com', '', 'ranbir12', 'ranbir90', '2025-09-01 17:01:55'),
(8, 'rama', 2147483647, 'rama31@gmail.com', 'Inspector', 'admin003', 'rama03', '2025-09-02 01:15:37'),
(9, 'arul praba', 2147483647, 'praba23@gmail.com', 'Inspector', 'arul123', '12345', '2025-09-03 22:18:05'),
(10, 'vidhya', 2147483647, 'vidhya12@gmail.com', '', 'vidhya21', 'admin1', '2025-09-09 02:33:35'),
(11, 'praba', 2147483647, 'praba21@gmail.com', 'Inspector', 'admin23', 'admin23', '2025-09-19 04:32:16'),
(13, 'pavithra', 2147483647, 'pavithra8@gmail.com', 'Inspector', 'admin22', 'admin22', '2025-09-19 04:34:34'),
(14, 'pravi', 2147483647, 'pravi07@gmail.com', '', 'admin132', 'admin132', '2025-09-21 22:10:10'),
(15, 'haritha', 2147483647, 'haritha10@gmail.com', 'Inspector', 'admin10', '$2y$10$s4O/L8.nnOthFWwuLy.8YuCBQ6Hjwx8//jWqa6m0onrxMcHUMnkAi', '2025-10-06 01:24:28'),
(16, 'Shri', 2147483647, 'shri78@gmail.com', '', 'admin78', '$2y$10$9X6T.fpKUj6kJetreX2nCeC2eu7dHJxsVICs3SCfYH.by7aJHArfq', '2025-10-06 01:28:07'),
(17, 'pravin', 2147483647, 'pravin@gmail.com', 'Inspector', 'admin1', '$2y$10$7aHPSjT3PTXIdfRee1OC8eobHW1gJ2Nu.luIFFMbIgYhpK5cLrytW', '2025-10-08 01:21:12'),
(18, 'prabha', 2147483647, 'prabha@gmail.com', 'Inspector', 'admin14', '$2y$10$hb8HCNEpsOpC/jjw7umqeuOHuMZLvhYTxd4p9DwKzjaCsTrQYPmrC', '2025-10-08 01:35:13'),
(19, 'aara', 2147483647, 'aara@gmail.com', '', 'aara14', '$2y$10$YxV0ZY53pNs5t9HxPH1VdeADg3SlwW8i6Dx7YZrTOuduH1VvfiPDe', '2025-10-14 00:49:27'),
(20, 'pavi', 2147483647, 'paviiii@gmail.com', '', 'pavi22', '$2y$10$zM3/vDCsMf.0RrpdS2FVRubo3kXrZtrAY7PU6vxgN1klf4I2T.l3K', '2026-02-25 14:24:09'),
(21, 'pavi', 2147483647, 'pavii72@gmail.com', '', 'pavi76', '$2y$10$iyt.EMvCY0KLUJQf0xkkJ.KUSZoJFiXdJJouZ/BRXvB3Q3i7B9uFy', '2026-02-25 14:25:42');

-- --------------------------------------------------------

--
-- Table structure for table `victims`
--

CREATE TABLE `victims` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `age` varchar(10) DEFAULT NULL,
  `history` text DEFAULT NULL,
  `details` text DEFAULT NULL,
  `legal` varchar(255) DEFAULT NULL,
  `psycho` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `victims`
--

INSERT INTO `victims` (`id`, `name`, `gender`, `age`, `history`, `details`, `legal`, `psycho`) VALUES
(1, 'ramu', 'Male', '37', 'had injured while saving a man from group of theives', 'ex army', 'Advocate. Shiva', 'resilence'),
(2, 'Mary', 'Female', '42', 'Had lost her jewels ', 'Home maker. She went to a function while returning back she found something was suspicious and found her jewels were stolen', 'Adv. Seetha', 'Grief'),
(3, 'Joe', 'Male', '27', 'Had lost his mobile phone', 'IT employee. Had lost his phone during travel to his hometown', 'Adv. Suji', 'Dr. Mithra'),
(4, 'Sruthi', 'Female', '25', 'Had been kidnapped', 'College going girl.She was kidnapped by a group of 4 members', 'Adv Shyam', 'Mental trauma');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `evidence`
--
ALTER TABLE `evidence`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `firr`
--
ALTER TABLE `firr`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `fir_no` (`fir_no`);

--
-- Indexes for table `records`
--
ALTER TABLE `records`
  ADD PRIMARY KEY (`caseId`);

--
-- Indexes for table `suspects`
--
ALTER TABLE `suspects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `victims`
--
ALTER TABLE `victims`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `evidence`
--
ALTER TABLE `evidence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `firr`
--
ALTER TABLE `firr`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `suspects`
--
ALTER TABLE `suspects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `victims`
--
ALTER TABLE `victims`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
