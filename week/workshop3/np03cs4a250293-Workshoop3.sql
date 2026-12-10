-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 12:21 PM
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
-- Database: `np03cs4a250293`
--

-- --------------------------------------------------------

--
-- Table structure for table `Announcement`
--

CREATE TABLE `Announcement` (
  `AnnouncementID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text NOT NULL,
  `PublishedDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Announcement`
--

INSERT INTO `Announcement` (`AnnouncementID`, `Title`, `Description`, `PublishedDate`) VALUES
(1, 'Welcome to Week 1!', 'Explore the platform and start your learning journey.', '2026-01-05'),
(2, 'New Learning Resources', 'Check out our latest educational resources.', '2026-01-10');

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `CategoryID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `AltText` varchar(255) DEFAULT NULL,
  `Link` varchar(500) DEFAULT NULL,
  `Level` varchar(50) NOT NULL,
  `DurationWeeks` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `CategoryID`, `Title`, `Description`, `Image`, `AltText`, `Link`, `Level`, `DurationWeeks`) VALUES
(1, 1, 'Programming', 'Learn programming fundamentals, coding logic and problem-solving skills.', 'Images/image2.jpg', 'Programming and coding on a computer', 'https://developer.mozilla.org/en-US/docs/Learn', 'Beginner', 6),
(2, 2, 'Study Skills', 'Improve your learning techniques, research skills and time management.', 'Images/image3.jpg', 'Student studying and reading notes', 'https://owl.purdue.edu/', 'Intermediate', 8),
(3, 3, 'Graphic Design', 'Discover creativity, typography, colors and modern design techniques.', 'Images/image4.jpg', 'Graphic design and creative artwork', 'https://www.canva.com/learn/', 'Beginner', 5);

-- --------------------------------------------------------

--
-- Table structure for table `CourseCategory`
--

CREATE TABLE `CourseCategory` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CourseCategory`
--

INSERT INTO `CourseCategory` (`CategoryID`, `CategoryName`) VALUES
(3, 'Creativity'),
(2, 'Documentation'),
(1, 'Language');

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`CourseID` int(11)
,`CourseName` varchar(150)
,`Level` varchar(50)
,`DurationWeeks` int(11)
,`ResourceName` varchar(150)
,`ResourceType` varchar(50)
,`ResourceURL` varchar(500)
);

-- --------------------------------------------------------

--
-- Table structure for table `LearningResource`
--

CREATE TABLE `LearningResource` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) DEFAULT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` text DEFAULT NULL,
  `ResourceType` varchar(50) DEFAULT NULL,
  `ResourceURL` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `LearningResource`
--

INSERT INTO `LearningResource` (`ResourceID`, `CourseID`, `Title`, `Description`, `ResourceType`, `ResourceURL`) VALUES
(1, 1, 'Study Notes', 'Read notes and prepare for examinations.', 'Notes', 'https://openstax.org/'),
(2, 1, 'Video Tutorials', 'Learn different topics through video lessons.', 'Video', 'https://www.khanacademy.org/'),
(3, 1, 'Coding Resources', 'Practice programming and web development.', 'Coding', 'https://developer.mozilla.org/'),
(4, NULL, 'Writing Guides', 'Improve academic writing and communication.', 'Guide', 'https://owl.purdue.edu/');

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`, `ProductImage`) VALUES
(1, 'Wireless Mouse', 850.00, NULL),
(2, 'USB-C Cable', 350.00, NULL),
(3, 'Notebook', 120.00, NULL),
(4, 'Water Bottle', 450.00, NULL),
(5, 'Desk Lamp', 1200.00, NULL),
(6, 'Mechanical Keyboard', 4500.00, NULL),
(7, 'Laptop Stand', 1800.00, NULL),
(8, 'Ballpoint Pens (Pack of 10)', 150.00, NULL),
(9, 'Sticky Notes', 90.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Announcement`
--
ALTER TABLE `Announcement`
  ADD PRIMARY KEY (`AnnouncementID`);

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `fk_course_category` (`CategoryID`);

--
-- Indexes for table `CourseCategory`
--
ALTER TABLE `CourseCategory`
  ADD PRIMARY KEY (`CategoryID`),
  ADD UNIQUE KEY `CategoryName` (`CategoryName`);

--
-- Indexes for table `LearningResource`
--
ALTER TABLE `LearningResource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `fk_resource_course` (`CourseID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Announcement`
--
ALTER TABLE `Announcement`
  MODIFY `AnnouncementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `CourseCategory`
--
ALTER TABLE `CourseCategory`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `LearningResource`
--
ALTER TABLE `LearningResource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250293`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `Course`.`CourseID` AS `CourseID`, `Course`.`Title` AS `CourseName`, `Course`.`Level` AS `Level`, `Course`.`DurationWeeks` AS `DurationWeeks`, `LearningResource`.`Title` AS `ResourceName`, `LearningResource`.`ResourceType` AS `ResourceType`, `LearningResource`.`ResourceURL` AS `ResourceURL` FROM (`Course` left join `LearningResource` on(`Course`.`CourseID` = `LearningResource`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `fk_course_category` FOREIGN KEY (`CategoryID`) REFERENCES `CourseCategory` (`CategoryID`);

--
-- Constraints for table `LearningResource`
--
ALTER TABLE `LearningResource`
  ADD CONSTRAINT `fk_resource_course` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
