-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 29, 2025 at 09:03 PM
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
-- Database: `onlinestationeryshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `tblproducts`
--

CREATE TABLE `tblproducts` (
  `pid` int(11) NOT NULL,
  `pname` varchar(1000) NOT NULL,
  `b_id` varchar(50) NOT NULL,
  `c_id` int(50) NOT NULL,
  `sub_id` varchar(50) NOT NULL,
  `color` varchar(20) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `saleprice` int(11) NOT NULL,
  `description` varchar(200) NOT NULL,
  `image` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblproducts`
--

INSERT INTO `tblproducts` (`pid`, `pname`, `b_id`, `c_id`, `sub_id`, `color`, `qty`, `price`, `saleprice`, `description`, `image`) VALUES
(39, 'Eraser', '5', 7, '17', 'ANY', 10, 20, 15, 'This Is Eraser', '1758125340_eraser14.jpeg'),
(47, 'Pencil', '13', 4, '15', 'ANY', 12, 30, 20, 'This Is Color Pencil', '1758983124_color_pencil3.jpeg'),
(48, 'Pen', '10', 9, '13', 'ANY', 12, 30, 20, 'This Is black Pen', '1758983181_black_pen5.jpeg'),
(49, 'Bag', '13', 6, '18', 'ANY', 12, 3000, 2000, 'This is Bag For Student', '1758983220_bag8.jpg'),
(50, 'Eraser', '5', 7, '10', 'ANY', 12, 150, 100, 'This Is Electric Eraser', '1758983307_electric_eraser5.jpeg'),
(51, 'Note Book', '13', 10, '18', 'ANY', 12, 30, 20, 'This Is Note Book For Student', '1758983687_n15.jpg'),
(52, 'Pencil', '13', 10, '18', 'ANY', 12, 30, 20, 'THis Is Nip Pencil', '1758983918_nip_pencil16.jpeg'),
(53, 'Highlighters', '4', 9, '18', 'ANY', 12, 30, 20, 'This Is Highlighters Use For Student', '1758984380_highlighters18.jpeg'),
(54, 'Pencil', '5', 4, '16', 'ANY', 12, 30, 20, 'This Is Normal Pencil', '1758984628_pencil.jpeg'),
(55, 'Color Tray', '13', 10, '18', 'ANY', 12, 300, 200, 'This Is Color Tray', '1758984702_colortray18.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_brand`
--

CREATE TABLE `tbl_brand` (
  `b_id` int(11) NOT NULL,
  `b_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_brand`
--

INSERT INTO `tbl_brand` (`b_id`, `b_name`) VALUES
(4, 'Classmate'),
(5, 'Apsara'),
(6, 'Doms'),
(7, 'Camlin'),
(8, 'Navneet'),
(9, 'Flair'),
(10, 'Cello'),
(11, 'Reynolds'),
(12, 'Kokuyo'),
(13, 'Any');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `c_id` int(11) NOT NULL,
  `c_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`c_id`, `c_name`) VALUES
(4, 'PENCIL'),
(5, 'NOTE BOOKS'),
(6, 'BAG'),
(7, 'ERASER'),
(8, 'STICY NOTES'),
(9, 'PEN'),
(10, 'ANY');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_discount`
--

CREATE TABLE `tbl_discount` (
  `did` int(11) NOT NULL,
  `dname` varchar(100) NOT NULL,
  `dvalue` decimal(10,0) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_discount`
--

INSERT INTO `tbl_discount` (`did`, `dname`, `dvalue`, `start_date`, `end_date`) VALUES
(1, 'Diwali Offers', 5, '2025-09-03', '2025-10-04');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `fid` int(11) NOT NULL,
  `uid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `feedback` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `report_flag` tinyint(1) NOT NULL,
  `rating` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_feedback`
--

INSERT INTO `tbl_feedback` (`fid`, `uid`, `pid`, `feedback`, `created_at`, `report_flag`, `rating`) VALUES
(10, 1, 49, 'This Is Very Use full Product', '2025-09-29 14:59:04', 1, 4);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order`
--

CREATE TABLE `tbl_order` (
  `o_id` int(11) NOT NULL,
  `uid` int(11) NOT NULL,
  `pname` varchar(1000) NOT NULL,
  `shipping_order` varchar(200) NOT NULL,
  `final_price` int(11) NOT NULL,
  `alt_mobile` varchar(20) NOT NULL,
  `status` varchar(50) NOT NULL,
  `payment_card` varchar(50) NOT NULL,
  `order_date` datetime NOT NULL,
  `delivery_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_order`
--

INSERT INTO `tbl_order` (`o_id`, `uid`, `pname`, `shipping_order`, `final_price`, `alt_mobile`, `status`, `payment_card`, `order_date`, `delivery_date`) VALUES
(37, 2, 'Pen5 (Sale: ₹20.00, Reg: ₹30.00) => ₹100.00 \nPencil3 (Sale: ₹20.00, Reg: ₹30.00) => ₹60.00', 'Bhagal, Surat - 395003', 160, '978695869', 'Pending', 'Card', '2025-09-29 22:49:39', '2025-10-06 19:19:39'),
(38, 2, 'Pen 5 (Sale: ₹20.00, Reg: ₹30.00) => ₹100.00', 'Bhagal, Surat - 395003', 100, '978695869', 'Pending', 'Card', '2025-09-29 22:51:12', '2025-10-06 19:21:12'),
(39, 10, 'Pencil x7 (Sale: ₹20.00, Reg: ₹30.00) => ₹140.00\nPencil x8 (Sale: ₹20.00, Reg: ₹30.00) => ₹160.00', 'Bhagal, Surat - 395003', 300, '6578493845', 'Pending', 'Card', '2025-09-29 23:32:09', '2025-10-06 20:02:09'),
(40, 8, 'Pencil x2 (Sale: ₹20.00, Reg: ₹30.00) => ₹40.00', 'Katargam, Surat - 395007', 40, '6748938472', 'Pending', 'UPI', '2025-09-29 23:38:45', '2025-10-06 20:08:45');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_reports`
--

CREATE TABLE `tbl_reports` (
  `rid` int(11) NOT NULL,
  `uid` int(11) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `sub_id` int(11) NOT NULL,
  `c_id` int(11) NOT NULL,
  `sub_name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`sub_id`, `c_id`, `sub_name`) VALUES
(9, 4, 'Nip Pencil'),
(10, 7, 'Electric Eraser'),
(11, 9, 'Red Pen'),
(12, 9, 'Blue Pen'),
(13, 9, 'Black Pen'),
(14, 9, 'Color Pen'),
(15, 4, 'Color Pencil'),
(16, 4, 'Normal Pencil'),
(17, 7, 'Normal Eraser'),
(18, 10, 'Any');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subscriber`
--

CREATE TABLE `tbl_subscriber` (
  `subscriber_id` int(11) NOT NULL,
  `email` varchar(200) NOT NULL,
  `subscribe_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subscriber`
--

INSERT INTO `tbl_subscriber` (`subscriber_id`, `email`, `subscribe_date`) VALUES
(8, 'roshni1@gmail.com', '2025-09-15 18:28:46'),
(9, 'roshnichapadiya557@gmail.com', '2025-09-15 18:42:19'),
(10, 'roshni@example.com', '2025-09-16 07:27:51');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `uid` int(11) NOT NULL,
  `uname` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pass` varchar(50) NOT NULL,
  `phone_no` varchar(10) NOT NULL,
  `u_address` varchar(200) NOT NULL,
  `last_login` date NOT NULL,
  `role` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`uid`, `uname`, `email`, `pass`, `phone_no`, `u_address`, `last_login`, `role`) VALUES
(1, 'Roshni', 'roshni@gmail.com', 'roshni@123', '9483627156', 'Surat', '2025-08-26', 'admin'),
(2, 'Roshni', 'roshni1@gmail.com', 'roshni123', '9483627156', 'Surat', '2025-08-26', 'user'),
(4, 'Nupur', 'nupur@gmail.com', 'nupur@123', '9485736273', 'Surat', '2025-09-26', 'admin'),
(8, 'Yashvi', 'yashvi@gmail.com', 'yashvi@123', '9857483645', 'Surat', '2025-09-26', 'admin'),
(10, 'Nupur', 'nupur1@gmail.com', 'nupur123', '7685948576', 'Surat', '2025-09-29', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `wid` int(11) NOT NULL,
  `uid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`wid`, `uid`, `pid`, `created_at`) VALUES
(1, 2, 12, '0000-00-00'),
(2, 2, 13, '0000-00-00'),
(3, 2, 20, '0000-00-00'),
(5, 2, 41, '0000-00-00'),
(7, 2, 52, '0000-00-00'),
(8, 2, 51, '0000-00-00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tblproducts`
--
ALTER TABLE `tblproducts`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  ADD PRIMARY KEY (`b_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `tbl_discount`
--
ALTER TABLE `tbl_discount`
  ADD PRIMARY KEY (`did`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`fid`),
  ADD KEY `Foreign` (`uid`);

--
-- Indexes for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD PRIMARY KEY (`o_id`),
  ADD KEY `Foreign key constraint` (`uid`);

--
-- Indexes for table `tbl_reports`
--
ALTER TABLE `tbl_reports`
  ADD PRIMARY KEY (`rid`),
  ADD KEY `Foreign key` (`uid`) USING BTREE;

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`sub_id`),
  ADD KEY `Foreign key` (`c_id`);

--
-- Indexes for table `tbl_subscriber`
--
ALTER TABLE `tbl_subscriber`
  ADD PRIMARY KEY (`subscriber_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`uid`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`wid`),
  ADD KEY `Foreign key` (`pid`) USING BTREE,
  ADD KEY `Foreign key constraint` (`uid`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tblproducts`
--
ALTER TABLE `tblproducts`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `tbl_brand`
--
ALTER TABLE `tbl_brand`
  MODIFY `b_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_discount`
--
ALTER TABLE `tbl_discount`
  MODIFY `did` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `fid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `o_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `tbl_reports`
--
ALTER TABLE `tbl_reports`
  MODIFY `rid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `sub_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_subscriber`
--
ALTER TABLE `tbl_subscriber`
  MODIFY `subscriber_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `uid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `wid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD CONSTRAINT `Foreign` FOREIGN KEY (`uid`) REFERENCES `tbl_user` (`uid`);

--
-- Constraints for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD CONSTRAINT `Foreign key constraint` FOREIGN KEY (`uid`) REFERENCES `tbl_user` (`uid`);

--
-- Constraints for table `tbl_reports`
--
ALTER TABLE `tbl_reports`
  ADD CONSTRAINT `tbl_reports_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `tbl_user` (`uid`);

--
-- Constraints for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD CONSTRAINT `Foreign key` FOREIGN KEY (`c_id`) REFERENCES `tbl_category` (`c_id`);

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `tbl_user` (`uid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
