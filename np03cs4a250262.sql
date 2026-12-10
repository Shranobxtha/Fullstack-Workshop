-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 09, 2026 at 05:45 PM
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
-- Database: `np03cs4a250262`
--

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhones`
--

CREATE TABLE `CustomerPhones` (
  `CustomerID` varchar(10) NOT NULL,
  `Phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhones`
--

INSERT INTO `CustomerPhones` (`CustomerID`, `Phone`) VALUES
('C01', '9841000001'),
('C01', '9841000009'),
('C02', '9862000002'),
('C03', '9803000004');

-- --------------------------------------------------------

--
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerID` varchar(10) NOT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `CustomerCity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customers`
--

INSERT INTO `Customers` (`CustomerID`, `CustomerName`, `CustomerCity`) VALUES
('C01', 'Sunita Rai', 'Kathmandu'),
('C02', 'Rajan Thapa', 'Pokhara'),
('C03', 'Anisha Gurung', 'Lalitpur');

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` varchar(10) NOT NULL,
  `ProductID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderID`, `CustomerID`, `ProductID`) VALUES
(101, 'C01', 'P01'),
(102, 'C01', 'P02'),
(103, 'C02', 'P01');

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` varchar(10) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`) VALUES
('P01', 'Wireless Mouse', 850.00),
('P02', 'USB-C Cable', 350.00);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_KathmanduOrders`
-- (See below for the actual view)
--
CREATE TABLE `vw_KathmanduOrders` (
`CustomerName` varchar(100)
,`CustomerCity` varchar(50)
,`OrderID` int(11)
,`PRoductName` varchar(100)
,`Price` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `wp_Category`
--

CREATE TABLE `wp_Category` (
  `cat_id` int(11) NOT NULL,
  `cat_level` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_Category`
--

INSERT INTO `wp_Category` (`cat_id`, `cat_level`) VALUES
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `wp_Course`
--

CREATE TABLE `wp_Course` (
  `c_id` int(11) NOT NULL,
  `c_title` varchar(100) NOT NULL,
  `c_readMore` varchar(255) DEFAULT NULL,
  `c_question` varchar(255) NOT NULL,
  `c_description` text NOT NULL,
  `c_length` int(11) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `res_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_Course`
--

INSERT INTO `wp_Course` (`c_id`, `c_title`, `c_readMore`, `c_question`, `c_description`, `c_length`, `cat_id`, `res_id`) VALUES
(1, 'PHP / MYSQL', '#', 'Wanna Become a Backend Web Developer?', 'This course helps you with the basics of PHP and MYSQL so that you can make your website dynamic and alive.', 3, 2, 1),
(2, 'Java', '#', 'Wanna create an android app?', 'This is a beginner course in Java for app development for android systems. You learn the basics first then create your own app.', 4, 2, 2),
(3, 'HTML5 / CSS3', '#', 'Wanna create a website?', 'This course helps you to create any website and implement styling of your choosing. You will learn the basics of HTML5 and CSS3 and learn to make a resonsive site.', 7, 1, 3),
(4, 'Python', '#', 'Become a data Scientist', 'In this course you begin with the basics of Python and then learn to use the Numpy library and implement different models to analyze data.', 12, 1, 4),
(5, 'Unity', '#', 'Create a game with Unity', 'This course offers you a comprehensive guidance on creating games in the Unity Engine.', 1, 2, 5);

-- --------------------------------------------------------

--
-- Table structure for table `wp_Enrollment`
--

CREATE TABLE `wp_Enrollment` (
  `e_id` int(11) NOT NULL,
  `std_id` int(11) NOT NULL,
  `c_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_Enrollment`
--

INSERT INTO `wp_Enrollment` (`e_id`, `std_id`, `c_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 2, 2),
(4, 3, 3);

-- --------------------------------------------------------

--
-- Table structure for table `wp_Resource`
--

CREATE TABLE `wp_Resource` (
  `res_id` int(11) NOT NULL,
  `img_src` varchar(255) DEFAULT NULL,
  `img_alt` varchar(50) NOT NULL,
  `card_type` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_Resource`
--

INSERT INTO `wp_Resource` (`res_id`, `img_src`, `img_alt`, `card_type`) VALUES
(1, 'https://miro.medium.com/v2/resize:fit:828/format:webp/0*yQiGbHGeV0tko6EW.png', 'PHP/MYSQL logo', 'card feature'),
(2, 'https://static.vecteezy.com/system/resources/thumbnails/048/332/150/small/java-programming-language-java-logo-free-png.png', 'Java logo', 'card'),
(3, 'https://play-lh.googleusercontent.com/EeM4ZGle00SEQIaYV0cRcI7ieGeoub_1DkeC4sxXrg87_URoL6E-kQzYZyCbrWS4s9TdQZut3w-UlqfClqljuLo', 'HTML5/CSS3 logo', 'card'),
(4, 'https://thumb.wikimedia.org/wikipedia/commons/thumb/c/c3/Python-logo-notext.svg/3840px-Python-logo-notext.svg.png?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=thumbnail', 'Python logo', 'card'),
(5, 'https://cdn.icon-icons.com/icons2/233/PNG/512/Unity_26208.png', 'Unity logo', 'card');

-- --------------------------------------------------------

--
-- Table structure for table `wp_Student`
--

CREATE TABLE `wp_Student` (
  `std_id` int(11) NOT NULL,
  `std_name` varchar(50) NOT NULL,
  `std_pass` varchar(255) NOT NULL,
  `std_address` varchar(255) NOT NULL,
  `std_phone_no` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_Student`
--

INSERT INTO `wp_Student` (`std_id`, `std_name`, `std_pass`, `std_address`, `std_phone_no`) VALUES
(1, 'Raju Pandey', 'rajumaster123', 'New Road, Kathmandu', '9871236540'),
(2, 'Himal Dhakal', 'password', 'Naxal, Kathmandu', '9879876542'),
(3, 'Ankit Sharma', '123456789', 'New Baneshwor, Kathmandu', '9879632581');

-- --------------------------------------------------------

--
-- Stand-in structure for view `wp_student_course_enrollments`
-- (See below for the actual view)
--
CREATE TABLE `wp_student_course_enrollments` (
`std_name` varchar(50)
,`c_title` varchar(100)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD PRIMARY KEY (`CustomerID`,`Phone`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `wp_Category`
--
ALTER TABLE `wp_Category`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `wp_Course`
--
ALTER TABLE `wp_Course`
  ADD PRIMARY KEY (`c_id`),
  ADD KEY `cat_id` (`cat_id`),
  ADD KEY `res_id` (`res_id`);

--
-- Indexes for table `wp_Enrollment`
--
ALTER TABLE `wp_Enrollment`
  ADD PRIMARY KEY (`e_id`),
  ADD KEY `c_id` (`c_id`),
  ADD KEY `std_id` (`std_id`);

--
-- Indexes for table `wp_Resource`
--
ALTER TABLE `wp_Resource`
  ADD PRIMARY KEY (`res_id`);

--
-- Indexes for table `wp_Student`
--
ALTER TABLE `wp_Student`
  ADD PRIMARY KEY (`std_id`);

-- --------------------------------------------------------

--
-- Structure for view `vw_KathmanduOrders`
--
DROP TABLE IF EXISTS `vw_KathmanduOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250262`@`localhost` SQL SECURITY DEFINER VIEW `vw_KathmanduOrders`  AS SELECT `c`.`CustomerName` AS `CustomerName`, `c`.`CustomerCity` AS `CustomerCity`, `o`.`OrderID` AS `OrderID`, `p`.`ProductName` AS `PRoductName`, `p`.`Price` AS `Price` FROM ((`Customers` `c` join `Orders` `o` on(`o`.`CustomerID` = `c`.`CustomerID`)) join `Products` `p` on(`p`.`ProductID` = `o`.`ProductID`)) WHERE `c`.`CustomerCity` = 'Kathmandu' ;

-- --------------------------------------------------------

--
-- Structure for view `wp_student_course_enrollments`
--
DROP TABLE IF EXISTS `wp_student_course_enrollments`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250262`@`localhost` SQL SECURITY DEFINER VIEW `wp_student_course_enrollments`  AS SELECT `s`.`std_name` AS `std_name`, `c`.`c_title` AS `c_title` FROM ((`wp_Student` `s` join `wp_Enrollment` `e` on(`s`.`std_id` = `e`.`std_id`)) join `wp_Course` `c` on(`e`.`c_id` = `c`.`c_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD CONSTRAINT `CustomerPhones_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`);

--
-- Constraints for table `wp_Course`
--
ALTER TABLE `wp_Course`
  ADD CONSTRAINT `cat_id` FOREIGN KEY (`cat_id`) REFERENCES `wp_Category` (`cat_id`),
  ADD CONSTRAINT `res_id` FOREIGN KEY (`res_id`) REFERENCES `wp_Resource` (`res_id`);

--
-- Constraints for table `wp_Enrollment`
--
ALTER TABLE `wp_Enrollment`
  ADD CONSTRAINT `c_id` FOREIGN KEY (`c_id`) REFERENCES `wp_Course` (`c_id`),
  ADD CONSTRAINT `std_id` FOREIGN KEY (`std_id`) REFERENCES `wp_Student` (`std_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
