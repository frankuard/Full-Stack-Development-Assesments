-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 22, 2026 at 02:54 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np02cs4a250084`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `SubjectID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `LEVEL` varchar(30) DEFAULT NULL,
  `DurationWeeks` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `SubjectID`, `Title`, `Description`, `LEVEL`, `DurationWeeks`) VALUES
(1, 1, 'Practise Maths', 'Short lessons and exercises that build confidence.', 'Beginner', 6),
(2, 2, 'Explore Science', 'Clear explanations of how the world works.', 'Intermediate', 5),
(3, 3, 'Write Better', 'Guides for clear, confident writing.', 'Beginner', 8);

-- --------------------------------------------------------

--
-- Stand-in structure for view `CourseDetails`
-- (See below for the actual view)
--
CREATE TABLE `CourseDetails` (
`CourseID` int(11)
,`CourseTitle` varchar(150)
,`SubjectName` varchar(100)
,`Level` varchar(30)
,`DurationWeeks` int(11)
);

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `ResourceType` varchar(50) DEFAULT NULL,
  `URL` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `CourseID`, `Title`, `ResourceType`, `URL`) VALUES
(1, 1, 'Khan Academy Maths', 'Website', 'https://www.khanacademy.org/'),
(2, 1, 'Maths Practice Video', 'Video', 'https://www.youtube.com/'),
(3, 2, 'Science Learning Guide', 'Article', 'https://www.wikipedia.org/'),
(4, 3, 'Purdue Writing Guide', 'Website', 'https://owl.purdue.edu/');

-- --------------------------------------------------------

--
-- Table structure for table `Subject`
--

CREATE TABLE `Subject` (
  `SubjectID` int(11) NOT NULL,
  `SubjectName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Subject`
--

INSERT INTO `Subject` (`SubjectID`, `SubjectName`, `Description`) VALUES
(1, 'Mathematics', 'Algebra, statistics and problem solving.'),
(2, 'Science', 'Physics, chemistry and biology.'),
(3, 'English', 'Writing, grammar and reading comprehension.'),
(4, 'Study Skills', 'Focus, planning and exam preparation.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `SubjectID` (`SubjectID`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- Indexes for table `Subject`
--
ALTER TABLE `Subject`
  ADD PRIMARY KEY (`SubjectID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Resource`
--
ALTER TABLE `Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Subject`
--
ALTER TABLE `Subject`
  MODIFY `SubjectID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `CourseDetails`
--
DROP TABLE IF EXISTS `CourseDetails`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np02cs4a250084`@`localhost` SQL SECURITY DEFINER VIEW `CourseDetails`  AS SELECT `Course`.`CourseID` AS `CourseID`, `Course`.`Title` AS `CourseTitle`, `Subject`.`SubjectName` AS `SubjectName`, `Course`.`LEVEL` AS `Level`, `Course`.`DurationWeeks` AS `DurationWeeks` FROM (`Course` join `Subject` on(`Course`.`SubjectID` = `Subject`.`SubjectID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `Course_ibfk_1` FOREIGN KEY (`SubjectID`) REFERENCES `Subject` (`SubjectID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
